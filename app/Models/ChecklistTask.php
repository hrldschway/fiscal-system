<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChecklistTask extends Model
{
    use HasFactory;

	protected $table = "checklist_task";

    protected $fillable = [
        'checklist_id',
        'task_id',
        'chart_of_account_id',
        'user_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function checklist()
    {
        return $this->belongsTo(Checklist::class);
    }

    public function task()
    {
        return $this->belongsTo(Task::class);
    }

    public function chartOfAccount()
    {
        return $this->belongsTo(ChartOfAccount::class);
    }
}
