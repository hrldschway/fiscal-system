<?php

namespace App\Http\Livewire\AllotmentReleaseOrder;

use App\Enums\AppropriationSourceType;
use App\Models\AllotmentReleaseOrder;
use BenSampo\Enum\Rules\EnumValue;
use Livewire\Component;

class AllotmentReleaseOrderForm extends Component
{
    public AllotmentReleaseOrder $allotmentReleaseOrder;

    public $allotmentReleaseOrderItems;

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

    public function getAllotmentReleaseOrderItems()
    {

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
        return view(
            'livewire.allotment-release-order.allotment-release-order-form',
            compact('appropriationSourceTypes')
        );
    }
}
