<?php

namespace App\Http\Livewire\AllotmentReleaseOrder;

use App\Enums\AppropriationSourceType;
use App\Models\AllotmentReleaseOrder;
use App\Models\ChartOfAccount;
use BenSampo\Enum\Rules\EnumValue;
use Livewire\Component;

class AllotmentReleaseOrderForm extends Component
{
    public AllotmentReleaseOrder $allotmentReleaseOrder;

    public $allotmentReleaseOrderItems, $chartOfAccountId, $appropriationAdjustmentId, $totalAppropriation;

    public $reserved, $netProgram, $priorRelease, $presentRelease, $totalRelease, $balanceAppropriation;

    public $updateMode = false;

    public $inputs = [];

    public $inputNo = 0;

    protected function rules()
    {
        return [
            'allotmentReleaseOrder.function_program_project_id' => ['required', 'exists:function_program_projects,id'],
            'allotmentReleaseOrder.responsibility_center_id' => ['required', 'exists:responsibility_centers,id'],
            'allotmentReleaseOrder.appropriation_source_type' => ['required', new EnumValue(AppropriationSourceType::class)],
            'allotmentReleaseOrder.date_of_issue' => ['required', 'date'],
            'allotmentReleaseOrder.purpose' => ['nullable'],
            'allotmentReleaseOrder.notes' => ['nullable'],

            'chartOfAccountId.0' => ['required'],
            'totalAppropriation.0' => ['required'],
            'reserved.0' => ['required'],
            'netProgram.0' => ['required'],
            'priorRelease.0' => ['required'],
            'presentRelease.0' => ['required'],
            'totalRelease.0' => ['required'],
            'balanceAppropriation.0' => ['required'],

            'chartOfAccountId.*' => ['required'],
            'totalAppropriation.*' => ['required'],
            'reserved.*' => ['required'],
            'netProgram.*' => ['required'],
            'priorRelease.*' => ['required'],
            'presentRelease.*' => ['required'],
            'totalRelease.*' => ['required'],
            'balanceAppropriation.*' => ['required'],
        ];
    }

    protected function messages()
    {
        return [
            'allotmentReleaseOrder.function_program_project_id.required' => 'Please select a function program project.',
            'allotmentReleaseOrder.function_program_project_id.exists' => 'Please select a valid function program project.',
            'allotmentReleaseOrder.responsibility_center_id.required' => 'Please select a responsibility center.',
            'allotmentReleaseOrder.responsibility_center_id.exists' => 'Please select a valid responsibility center.',
            'allotmentReleaseOrder.appropriation_source_type.required' => 'Please select an appropriation source type.',
            'allotmentReleaseOrder.appropriation_source_type.exists' => 'Please select a valid appropriation source type.',

            'chartOfAccountId.0.required' => 'Please enter a chart of account.',
            'totalAppropriation.0.required' => 'Please enter the total appropriation.',
            'reserved.0.required' => 'Please enter the reserved.',
            'netProgram.0.required' => 'Please enter the net program.',
            'priorRelease.0.required' => 'Please enter the prior release.',
            'presentRelease.0.required' => 'Please enter the present release.',
            'totalRelease.0.required' => 'Please enter the total release.',
            'balanceAppropriation.0.required' => 'Please enter the balance appropriation.',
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

        $this->totalAppropriation[$input] = 0;
        $this->reserved[$input] = 0;
        $this->netProgram[$input] = 0;
        $this->priorRelease[$input] = 0;
        $this->presentRelease[$input] = 0;
        $this->totalRelease[$input] = 0;
        $this->balanceAppropriation[$input] = 0;

        $this->dispatchBrowserEvent('render-select', ['inputIndex' => $input]);
    }

    public function removeInput($input)
    {
        unset($this->inputs[$input]);
    }

    public function setChartOfAccount($inputIndex, $chartOfAccountId) {
        $chartOfAccount = ChartOfAccount::find($chartOfAccountId);
        $this->totalAppropriation[$inputIndex] = object_get($chartOfAccount, 'totalAppropriationAdjustmentAmount', 0);
        $this->netProgram[$inputIndex] = $this->totalAppropriation[$inputIndex] - $this->reserved[$inputIndex];
    }

    public function updatedReserved()
    {
        for ($i=0; $i <= $this->inputNo; $i++) {
            $this->netProgram[$i] = $this->totalAppropriation[$i] - $this->reserved[$i];
        }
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

    public function initializeFirstAllotmentReleaseOrderItem()
    {
        $this->totalAppropriation[0] = 0;
        $this->reserved[0] = 0;
        $this->netProgram[0] = 0;
        $this->priorRelease[0] = 0;
        $this->presentRelease[0] = 0;
        $this->totalRelease[0] = 0;
        $this->balanceAppropriation[0] = 0;
    }

    public function save()
    {
        $this->validate();
        $this->allotmentReleaseOrder->save();

        if ($this->allotmentReleaseOrder->id) {
            session()->flash('status', 'The allotment release order was updated.');
        } else {
            session()->flash('status', 'The allotment release order was created.');
        }

        return redirect()->route('allotmentReleaseOrders.index');
    }

    public function mount($allotmentReleaseOrderId = null)
    {
        $this->allotmentReleaseOrder = $this->initializeAllotmentReleaseOrder($allotmentReleaseOrderId);
        $this->initializeFirstAllotmentReleaseOrderItem();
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
