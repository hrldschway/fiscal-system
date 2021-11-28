<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Optix\Media\HasMedia;
use App\Traits\RunningDay;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use App\Scopes\YearRecordScope;

class Card extends Model
{
    use HasFactory, HasMedia;

    protected $fillable = [
        'payeeable_type',
        'payeeable_id',
        'function_program_project_id',
        'chart_of_account_id',
        'responsibility_center_id',
        'remarks',
        'amount',
        'obligation_number',
        'accounting_user_id',
        'treasury_user_id',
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

    public function chartOfAccount()
    {
        return $this->belongsTo(ChartOfAccount::class);
    }

    public function responsibilityCenter()
    {
        return $this->belongsTo(ResponsibilityCenter::class);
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
        return CompletedChecklist::select('checklist_id as id')->where('card_id', $this->id)->whereIn('checklist_id', $checklist_ids)->where('task_id', $task->id)->get();
    }

    public function images()
    {
        return $this->getMedia('images');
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
		$totalChecklist = CompletedChecklist::where('card_id', $this->id)->where('task_id', $task->id)->count();

        return $totalChecklist == $task->checklists->count() && $task->checklists->count() > 0;
    }

    public function cardBoardRunningDay(Board $board)
    {
        return CardBoardRunningDay::where('board_id', $board->id)->where('card_id', $this->id)->first();
    }

    public function cardTaskRunningDay(Task $task)
    {
        return CardTaskRunningDay::where('task_id', $task->id)->where('card_id', $this->id)->first();
    }

    public function runningDiffInDays($startsAt, $endsAt)
    {
        $startsAt = Carbon::parse($startsAt);
        $endsAt = Carbon::parse($endsAt);

        $numberofDays = $startsAt->diffInDays($endsAt);

        $text = " days";

        if ($numberofDays == 1) {
            $text = "day";
        }
        

        return [
            "days" => $numberofDays,
            "text" => $text
        ];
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
}
