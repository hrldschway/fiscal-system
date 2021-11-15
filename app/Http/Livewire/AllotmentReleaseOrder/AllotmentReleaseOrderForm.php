<?php

namespace App\Http\Livewire\AllotmentReleaseOrder;

use App\Enums\AppropriationSourceType;
use App\Models\AllotmentReleaseOrder;
use BenSampo\Enum\Rules\EnumValue;
use Livewire\Component;

class AllotmentReleaseOrderForm extends Component
{
    public AllotmentReleaseOrder $allotmentReleaseOrder;

    public $allotmentReleaseOrderItems, $chartOfAccountId, $appropriationAdjustmentId, $totalAppropriation;

    public $reserved, $netProgram, $priorRelease, $presentRelease, $totalRelease, $balanceAppropriation;

    public $updateMode = false;

    public $inputs = [];

    public $inputNo = 1;

    protected function rules()
    {
        return [
            'allotmentReleaseOrder.function_program_project_id' => ['required', 'exists:function_program_projects,id'],
            'allotmentReleaseOrder.responsibility_center_id' => ['required', 'exists:responsibility_centers,id'],
            'allotmentReleaseOrder.appropriation_source_type' => ['required', new EnumValue(AppropriationSourceType::class)],
            'allotmentReleaseOrder.date_of_issue' => ['required', 'date'],
            'allotmentReleaseOrder.purpose' => ['nullable'],
            'allotmentReleaseOrder.notes' => ['nullable']
        ];
    }

    protected function messages()
    {
        return [
            'allotmentReleaseOrder.function_program_project_id.required' => 'Please select a function program project.',
            'allotmentReleaseOrder.function_program_project_id.exists' => 'Please select a valid function program project.',
            'allotmentReleaseOrder.responsibility_center_id.required' => 'Please select a responsibility center.',
            'allotmentReleaseOrder.responsibility_center_id.exists' => 'Please select a valid responsibility center.',
            'allotmentReleaseOrder.appropriation_source_type.exists' => 'Please select a appropriation source type.',
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function initializeAllotmentReleaseOrder($allotmentReleaseOrderId = null)
    {
        $allotmentReleaseOrder = AllotmentReleaseOrder::firstOrNew(['id' => $allotmentReleaseOrderId]);
        $allotmentReleaseOrder->date_of_issue = object_get($allotmentReleaseOrder, 'date_of_issue', date('Y-m-d'));
        return $allotmentReleaseOrder;
    }

    public function addInput($input)
    {
        $input += 1;
        $this->inputNo = $input;
        array_push($this->inputs, $input);
    }

    public function removeInput($input)
    {
        unset($this->inputs[$input]);
    }

    private function resetInputFields()
    {
        $this->reset([
            'chartOfAccountId', 'appropriationAdjustmentId', 'totalAppropriation', 'reserved',
            'netProgram', 'priorRelease', 'presentRelease', 'totalRelease', 'balanceAppropriation'
        ]);
    }

    private function allotmentReleaseOrderItemsValidation()
    {
        $this->validate([
            'chartOfAccountId.0' => ['required'],
            'appropriationAdjustmentId.0' => ['required'],
            'totalAppropriation.0' => ['required'],
            'reserved.0' => ['required'],
            'netProgram.0' => ['required'],
            'priorRelease.0' => ['required'],
            'presentRelease.0' => ['required'],
            'totalRelease.0' => ['required'],
            'balanceAppropriation.0' => ['required'],

            'chartOfAccountId.*' => ['required'],
            'appropriationAdjustmentId.*' => ['required'],
            'totalAppropriation.*' => ['required'],
            'reserved.*' => ['required'],
            'netProgram.*' => ['required'],
            'priorRelease.*' => ['required'],
            'presentRelease.*' => ['required'],
            'totalRelease.*' => ['required'],
            'balanceAppropriation.*' => ['required'],
        ]);
    }

    public function getAllotmentReleaseOrderItems()
    {
        $this->allotmentReleaseOrderItems = $this->allotmentReleaseOrder
            ->allotmentReleaseOrderItems()->get();
    }

    public function getAppropriationSourceTypes()
    {
        return AppropriationSourceType::getValues();
    }

    public function save()
    {
        $this->validate();
        dump($this->allotmentReleaseOrder);
    }

    public function mount($allotmentReleaseOrder = null)
    {
        $this->allotmentReleaseOrder = $this->initializeAllotmentReleaseOrder($allotmentReleaseOrder);
    }

    public function render()
    {
        $appropriationSourceTypes = $this->getAppropriationSourceTypes();
        $this->getAllotmentReleaseOrderItems();
        return view(
            'livewire.allotment-release-order.allotment-release-order-form',
            compact('appropriationSourceTypes')
        );
    }
}
