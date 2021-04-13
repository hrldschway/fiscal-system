<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Optix\Media\HasMedia;
use App\Traits\RunningDay;
use Carbon\Carbon;

class Card extends Model
{
    use HasFactory, HasMedia;

    protected $fillable = [
        'payeeable_type',
        'payeeable_id',
        'office',
        'address',
        'function_program_project_id',
        'account_code_id',
        'responsibility_center_id',
        'remarks',
        'amount',
        'obligation_number',
    ];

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
        $totalChecklist = 0;
        foreach ($this->checklists as $checklist) {
            $totalChecklist += $checklist->task()->where('id', $task->id)->first() ? 1 : 0;
        }
        return $totalChecklist == $task->checklists->count();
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

    public function scopeFilterByDate($query, $filter = null)
    {
        switch($filter) {
            case "today":
                $query->whereDate('created_at', Carbon::now());
                break;
            case "yesterday":
                $query->whereDate('created_at', Carbon::yesterday());
                break;
            case "last7days":
                $query->whereDate('created_at', '>=', Carbon::now()->subDays(7));
                break;
            case "thismonth":
                $query->whereMonth('created_at', Carbon::now()->month)
                      ->whereYear('created_at', Carbon::now()->year);
                break;
            case "lastmonth":
                $query->whereMonth('created_at', Carbon::now()->subMonth(1)->month)
                      ->whereYear('created_at', Carbon::now()->subMonth(1)->year);
                break;
            case "range":
                $query->whereDate('created_at', '>=' , request()->start)
                      ->whereDate('created_at', '<=' , request()->end);
                break;
            default:
                $query->whereDate('created_at', Carbon::now());
                break;
        }
    }
}
