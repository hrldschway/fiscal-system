<?php

namespace App\Models;

use App\Enums\AroState;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AllotmentReleaseOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'aro_no',
        'fund_account_id',
        'function_program_project_id',
        'responsibility_center_id',
        'appropriation_source_type',
        'date_of_issue',
        'purpose',
        'notes',
        'type',
    ];

    protected $casts = [
        'date_of_issue' => 'date:Y-m-d',
    ];

    public function getApprovedAllotmentReleaseOrderItemAmountAttribute()
    {
        $this->allotmentReleaseOrderItems()->where('state', AroState::APPROVED)->sum('present_release');
    }

    public function getHasUnapprovedItemAttribute()
    {
        return $this->allotmentReleaseOrderItems()
            ->where('allotment_release_order_items.state', '!=', AroState::APPROVED)
            ->where('allotment_release_order_items.present_release', '>', 0)
            ->exists();
    }

    public function getHasApprovedItemAttribute()
    {
        return $this->allotmentReleaseOrderItems()
            ->where('allotment_release_order_items.state', AroState::APPROVED)
            ->where('allotment_release_order_items.present_release', '>', 0)
            ->exists();
    }

    public function functionProgramProject()
    {
        return $this->belongsTo(FunctionProgramProject::class);
    }

    public function responsibilityCenter()
    {
        return $this->belongsTo(ResponsibilityCenter::class);
    }

    public function allotmentReleaseOrderItems()
    {
        return $this->hasMany(AllotmentReleaseOrderItem::class);
    }

    public function allotmentReleaseOrderItemUnapproved()
    {
        return $this->allotmentReleaseOrderItems()->where('state', AroState::FOR_APPROVAL);
    }

    public function scopeSearchAllotmentReleaseOrders($query, $search = '')
    {
        $query->where(function ($query) use ($search) {
            $query->Where('type', 'LIKE', '%' . $search . '%')
                ->orwhere('id', 'LIKE', '%' . $search . '%')
                ->orWhere('appropriation_source_type', 'LIKE', '%' . $search . '%')
                ->orWhereHas('functionProgramProject', function ($query) use ($search) {
                    $query->where('name', 'LIKE', '%' . $search . '%');
                })->orWhereHas('responsibilityCenter', function ($query) use ($search) {
                    $query->where('code', 'LIKE', '%' . $search . '%')
                        ->orWhere('title', 'LIKE', '%' . $search . '%');
                });
        });
    }

    public function fundAccount()
    {
        return $this->belongsTo(FundAccount::class);
    }
}
