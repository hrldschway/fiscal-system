<?php

namespace App\Models;

use App\Enums\AroState;
use App\Enums\Department;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Optix\Media\HasMedia;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use App\Scopes\YearRecordScope;
use Illuminate\Support\Facades\DB;

class Card extends Model
{
    use HasFactory, HasMedia;

    protected $fillable = [
        'payeeable_type',
        'payeeable_id',
        'function_program_project_id',
        'responsibility_center_id',
        'remarks',
        'amount',
        'obligation_number',
        'accounting_user_id',
        'treasury_user_id',
        'voucher_id'
    ];

    protected $appends = [
        'reviewer',
        'approver',
        'fund_account',
        'accounting_forwarded_date',
    ];

    protected static function booted()
    {
        static::addGlobalScope(new YearRecordScope);
    }

    public function payeeable()
    {
        return $this->morphTo();
    }

    public function accountCode()
    {
        return $this->belongsTo(AccountCode::class);
    }

    public function responsibilityCenter()
    {
        return $this->belongsTo(ResponsibilityCenter::class);
    }

    public function voucher()
    {
        return $this->belongsTo(Voucher::class);
    }

    public function functionProgramProject()
    {
        return $this->belongsTo(FunctionProgramProject::class);
    }

    public function boards()
    {
        return $this->belongsToMany(Board::class)->withTimestamps();
    }

    public function tasks()
    {
        return $this->belongsToMany(Task::class)->withTimestamps();
    }

    public function checklists()
    {
        return $this->belongsToMany(Checklist::class)->withTimestamps();
    }

    public function completedChecklist($checklist_ids, Task $task)
    {
        return CompletedChecklist::select('checklist_id as id')
            ->whereIn('checklist_id', $checklist_ids)
            ->where('card_id', $this->id)
            ->where(function ($query) use ($task) {
                $query
                    ->where('task_id', $task->id)
                    ->orWhere('task_id', '!=', $task->id);
            })->get();
    }

    public function images()
    {
        return $this->getMedia('images');
    }

    public function modeOfPayment()
    {
        return $this->hasOne(ModeOfPayment::class);
    }

    public function comments()
    {
        return $this->morphMany(Comment::class, 'commentable')->orderByDesc('id');
    }

    public function histories()
    {
        return $this->hasMany(History::class);
    }

    public function isChecklistCompleted(Task $task)
    {
        return DB::table('checklist_task as ct')
            ->selectRaw('IF(cc.id IS NOT NULL, true, false) as is_checked')
            ->leftJoin('completed_checklists as cc', function ($leftJoin) {
                $leftJoin->on('cc.chart_of_account_id', 'ct.chart_of_account_id')
                    ->whereRaw('cc.checklist_id = ct.checklist_id')
                    ->where('cc.card_id', $this->id);
            })
            ->where('ct.task_id', $task->id)
            ->whereIn(
                'ct.chart_of_account_id',
                $this->cardItems()
                    ->select('chart_of_account_id')
                    ->pluck('chart_of_account_id')
            )->havingRaw('is_checked = false')
            ->doesntExist();
    }

    public function getNextTaskAttribute()
    {
        if ($this->progress_percentage == 100) {
            return null;
        } else {
            if ($cardTask = DB::table('card_task as ct')
                ->select('ct.card_id', 'ct.task_id')
                ->where('ct.card_id', $this->id)
                ->first()
            ) {
                $currentTask = Task::select('id', 'board_id')
                    ->where('id', $cardTask->task_id)
                    ->first();

                return Task::select('id')
                    ->where('board_id', $currentTask->board_id)
                    ->where('id', '>', $currentTask->id)
                    ->pluck('id')->first();
            }
        }
    }

    public function getProgressPercentageAttribute(): float
    {
        $totalChecklist = DB::table('checklist_task as ct')
            ->selectRaw('COUNT(*) AS total_checklist')
            ->whereIn(
                'ct.chart_of_account_id',
                DB::table('card_items as ci')
                    ->select('ci.chart_of_account_id')
                    ->where('ci.card_id', $this->id)
                    ->pluck('chart_of_account_id')
            )->pluck('total_checklist')->first();
        $progressPercentage = DB::table('checklist_task as ct')
            ->selectRaw('IF(cc.id IS NOT NULL, true, false) as is_checked')
            ->selectRaw('((COUNT(*) / ' . $totalChecklist . ') * 100) AS progress_percentage')
            ->leftJoin('completed_checklists  as cc', function ($leftJoin) {
                $leftJoin->on('cc.chart_of_account_id', 'ct.chart_of_account_id')
                    ->whereRaw('cc.checklist_id = ct.checklist_id')
                    ->whereRaw('cc.task_id = ct.task_id')
                    ->where('cc.card_id', $this->id);
            })->whereIn(
                'ct.chart_of_account_id',
                CardItem::select('chart_of_account_id')
                    ->where('card_id', $this->id)->pluck('chart_of_account_id')
            )->groupBy('is_checked')
            ->havingRaw('is_checked = true')
            ->pluck('progress_percentage')
            ->first();
        return number_format($progressPercentage ?? 0, 2);
    }

    public function totalChecklistOfCard(Task $task)
    {
        return ChecklistTask::selectRaw('COUNT(id) as total_checklist')
            ->whereIn(
                'chart_of_account_id',
                CardItem::select('chart_of_account_id')
                    ->where('card_id', $this->id)->pluck('chart_of_account_id')
            )->where('task_id', $task->id)->pluck('total_checklist')->first();
    }

    public function cardRunningDaysInBoard(Board $board)
    {
        return CardBoardRunningDay::selectRaw("
            IF(DATEDIFF(IFNULL(ends_at, NOW()), starts_at) > 0, 
                CONCAT( DATEDIFF(IFNULL(ends_at, NOW()), starts_at), ' ', 
                IF(DATEDIFF(IFNULL(ends_at, NOW()), starts_at ) > 1, 'days', 'day'))
            , NULL) as running_days
        ")->where('board_id', $board->id)
            ->where('card_id', $this->id)
            ->pluck('running_days')->first();
    }

    public function cardRunningDaysInTask(Task $task)
    {
        return CardTaskRunningDay::selectRaw("
            IF(DATEDIFF(IFNULL(ends_at, NOW()), starts_at) > 0, 
                CONCAT( DATEDIFF(IFNULL(ends_at, NOW()), starts_at), ' ', 
                IF(DATEDIFF(IFNULL(ends_at, NOW()), starts_at ) > 1, 'days', 'day'))
            , NULL) as running_days
        ")->where('task_id', $task->id)
            ->where('card_id', $this->id)
            ->pluck('running_days')->first();
    }

    /**
     * Get user that reviews the cards
     * ? What about multiple reviewers per task?
     *
     * @return void
     */
    public function getReviewerAttribute()
    {
        $reviewer = '';

        if ($this->accountingUser && !$this->treasuryUser) {
            $reviewer = $this->accountingUser->name;
        } elseif ($this->treasuryUser) {
            $reviewer = $this->treasuryUser->name;
        } else {
            $task = $this->tasks()->first();

            if ($task->users->isNotEmpty()) {
                $user = $task->users()->first();

                $reviewer = $user->name;
            }
        }

        return $reviewer;
    }

    /**
     * Get user that approves cards before sending to another board
     *
     * @return void
     */
    public function getApproverAttribute()
    {
        $approver = '';

        $board = $this->boards()->first();

        if ($board->department != Department::BUDGET && $board->department != Department::ACCOUNTING) {
            $history = $this->histories()->whereHas('board', function ($query) {
                $query->where('department', Department::ACCOUNTING);
            })->latest()->first();

            if ($history && $history->task->users->isNotEmpty()) {
                $user = $history->task->users()->first();

                $approver = $user->name;
            }
        }

        if ($board->department == Department::ACCOUNTING) {
            $accountingBoard = Board::where('department', Department::ACCOUNTING)->first();

            $task = $accountingBoard->tasks()->latest()->first();

            if ($task->users->isNotEmpty()) {
                $user = $task->users()->first();

                $approver = $user->name;
            }
        }

        return $approver;
    }

    /**
     * Get fund account used
     * * Check Fund Account relationship to Card
     *
     * @return void
     */
    public function getFundAccountAttribute()
    {
        $fundAccountItem = FundAccountItem::where('responsibility_center_id', $this->responsibility_center_id)->first();
        $fundAccount = $fundAccountItem->fundAccount;
        return $fundAccount ? $fundAccount->code . ' (' . $fundAccount->name . ')' : null;
    }

    /**
     * Get date card was forwarded from accounting board
     *
     * @return void
     */
    public function getAccountingForwardedDateAttribute()
    {
        $forwardedDate = '';

        $history = $this->histories()->whereHas('board', function ($query) {
            $query->where('department', Department::TREASURY);
        })->first();

        if ($history) {
            $forwardedDate = Carbon::parse($history->created_at)->format('F j, Y');
        }

        return $forwardedDate;
    }

    public function getPayeeableLinkAttribute()
    {
        switch ($this->payeeable_type) {
            case Creditor::class:
                return route('creditors.show', $this->payeeable_id);
                break;
            case Employee::class:
                return route('employees.show', $this->payeeable_id);
                break;
        }
    }

    public function getPayeeableNameAttribute()
    {
        return object_get($this->payeeable, 'name', null);
    }

    public function accountingUser()
    {
        return $this->belongsTo(User::class, 'accounting_user_id');
    }

    public function treasuryUser()
    {
        return $this->belongsTo(User::class, 'treasury_user_id');
    }

    public function cardCompletedChecklists()
    {
        return $this->hasMany(CompletedChecklist::class, 'card_id');
    }

    public function cardItems()
    {
        return $this->hasMany(CardItem::class);
    }
}
