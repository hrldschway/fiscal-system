<?php

namespace App\Http\Livewire\AllotmentReleaseOrder;

use App\Enums\AllotmentReleaseOrderType;
use App\Enums\AppropriationSourceType;
use App\Enums\AroState;
use App\Models\AllotmentReleaseOrder;
use App\Models\AllotmentReleaseOrderItem;
use App\Models\AppropriationAdjustment;
use App\Models\ChartOfAccount;
use BenSampo\Enum\Rules\EnumValue;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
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
        $validations = [];
        foreach ($this->inputs as $input) {
            $validations = array_merge([
                'chartOfAccountId.' . $input => ['required'],
                'totalAppropriation.' . $input => ['required'],
                'reserved.' . $input => ['required', function ($attribute, $value, $fail) use ($input) {
                    $deduction = Arr::get($this->priorRelease, $input, 0) + Arr::get($this->presentRelease, $input, 0) + $value;
                    $balanceAppropriation = Arr::get($this->totalAppropriation, $input, 0) - $deduction;
                    if ($balanceAppropriation < 0) {
                        $fail('The reserved amount exceeded the balance appropriation amount.');
                    }
                }],
                'netProgram.' . $input => ['required'],
                'priorRelease.' . $input => ['required'],
                'presentRelease.' . $input => ['required', 'gt:0', function ($attribute, $value, $fail) use ($input) {
                    $deduction = Arr::get($this->priorRelease, $input, 0) + Arr::get($this->reserved, $input, 0) + $value;
                    $balanceAppropriation = Arr::get($this->totalAppropriation, $input, 0) - $deduction;
                    if ($balanceAppropriation < 0) {
                        $fail('The present release exceeded the balance appropriation amount.');
                    }
                }],
                'totalRelease.' . $input => ['required'],
                'balanceAppropriation.' . $input => ['required'],
            ], $validations);
        }

        return array_merge([
            'allotmentReleaseOrder.function_program_project_id' => ['required', 'exists:function_program_projects,id'],
            'allotmentReleaseOrder.responsibility_center_id' => ['required', 'exists:responsibility_centers,id'],
            'allotmentReleaseOrder.appropriation_source_type' => ['required', new EnumValue(AppropriationSourceType::class)],
            'allotmentReleaseOrder.date_of_issue' => ['required', 'date'],
            'allotmentReleaseOrder.purpose' => ['required'],
            'allotmentReleaseOrder.notes' => ['nullable'],
            'allotmentReleaseOrder.type' => ['required', new EnumValue(AllotmentReleaseOrderType::class)],
            'allotmentReleaseOrder.fund_account_id' => ['required', 'exists:fund_accounts,id'],

            'chartOfAccountId.0' => ['required'],
            'totalAppropriation.0' => ['required'],
            'reserved.0' => ['required', function ($attribute, $value, $fail) {
                $deduction = Arr::get($this->priorRelease, 0, 0) + Arr::get($this->presentRelease, 0, 0) + $value;
                $balanceAppropriation = Arr::get($this->totalAppropriation, 0, 0) - $deduction;
                if ($balanceAppropriation < 0) {
                    $fail('The reserved amount exceeded the balance appropriation amount.');
                }
            }],
            'netProgram.0' => ['required'],
            'priorRelease.0' => ['required'],
            'presentRelease.0' => ['required', 'gt:0', function ($attribute, $value, $fail) {
                $deduction = Arr::get($this->priorRelease, 0, 0) + Arr::get($this->reserved, 0, 0) + $value;
                $balanceAppropriation = Arr::get($this->totalAppropriation, 0, 0) - $deduction;
                if ($balanceAppropriation < 0) {
                    $fail('The present release exceeded the balance appropriation amount.');
                }
            }],
            'totalRelease.0' => ['required'],
            'balanceAppropriation.0' => ['required'],
        ], $validations);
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
            'allotmentReleaseOrder.purpose.required' => 'Please enter the purpose.',
            'allotmentReleaseOrder.type.required' => 'Please select a type.',
            'allotmentReleaseOrder.type.exists' => 'Please select a valid type.',
            'allotmentReleaseOrder.fund_account_id.required' => 'Please select a fund account.',
            'allotmentReleaseOrder.fund_account_id.exists' => 'Please select a valid fund account.',

            'chartOfAccountId.*.required' => 'Please select a chart of account.',
            'totalAppropriation.*.required' => 'Please enter the total appropriation.',
            'reserved.*.required' => 'Please enter the reserved.',
            'netProgram.*.required' => 'Please enter the net program.',
            'priorRelease.*.required' => 'Please enter the prior release.',
            'presentRelease.*.required' => 'Please enter the present release.',
            'totalRelease.*.required' => 'Please enter the total release.',
            'balanceAppropriation.*.required' => 'Please enter the balance appropriation.',
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function updatedAllotmentReleaseOrderResponsibilityCenterId()
    {
        $responsiblityCenterChartOfAccounts = AppropriationAdjustment::select('chart_of_account_id')
            ->where('responsibility_center_id', $this->allotmentReleaseOrder->responsibility_center_id)
            ->distinct()->pluck('chart_of_account_id')->toArray();

        if (is_array($this->chartOfAccountId) && array_key_exists(0, $this->chartOfAccountId)) {
            if (in_array($this->chartOfAccountId[0], $responsiblityCenterChartOfAccounts)) {
                $this->setChartOfAccount(0, $this->chartOfAccountId[0]);
            } else {
                $this->initializeFirstAllotmentReleaseOrderItem();
                $shiftedInput = array_shift($this->inputs);
                $this->chartOfAccountId[0] = $this->chartOfAccountId[$shiftedInput];
                $this->setChartOfAccount(0, $this->chartOfAccountId[$shiftedInput]);
                $chartOfAccount = ChartOfAccount::find($this->chartOfAccountId[0]);
                $selectedChartOfAccount = $chartOfAccount->code . ' (' . $chartOfAccount->name . ')';
                $this->removeInput(0, $selectedChartOfAccount);
            }
        }
        foreach ($this->inputs as $input) {
            if (in_array($this->chartOfAccountId[$input], $responsiblityCenterChartOfAccounts)) {
                $this->setChartOfAccount($input, $this->chartOfAccountId[$input]);
            } else {
                $this->removeInput($input);
            }
        }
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

    public function removeInput($input, $selectedChartOfAccount = null)
    {
        $inputKey = array_search($input, $this->inputs);
        if ($inputKey !== false) {
            unset(
                $this->chartOfAccountId[$input],
                $this->totalAppropriation[$input],
                $this->reserved[$input],
                $this->netProgram[$input],
                $this->priorRelease[$input],
                $this->presentRelease[$input],
                $this->totalRelease[$input],
                $this->balanceAppropriation[$input],
                $this->inputs[$inputKey]
            );
        }
        $this->dispatchBrowserEvent('reset-select', ['inputIndex' => $input, 'selectedChartOfAccount' => $selectedChartOfAccount]);
    }

    public function getPriorRelease(ChartOfAccount $chartOfAccount)
    {
        $allotmentReleaseOrderItems = $chartOfAccount->allotmentReleaseOrderItems()
            ->whereHas('allotmentReleaseOrder', function ($query) {
                $query->where('responsibility_center_id', $this->allotmentReleaseOrder->responsibility_center_id);
            })->where('state', AroState::APPROVED)
            ->get();

        return $allotmentReleaseOrderItems->sum('present_release');
    }

    public function setChartOfAccount($inputIndex, $chartOfAccountId)
    {
        $chartOfAccount = ChartOfAccount::find($chartOfAccountId);
        $this->totalAppropriation[$inputIndex] = $chartOfAccount->getResponsibilityCenterTotalAppropriationAmount($this->allotmentReleaseOrder->responsibility_center_id);
        $this->netProgram[$inputIndex] = floatval($this->totalAppropriation[$inputIndex]) - floatval($this->reserved[$inputIndex]);
        $this->priorRelease[$inputIndex] = $this->getPriorRelease($chartOfAccount);
        $this->totalRelease[$inputIndex] = floatval($this->priorRelease[$inputIndex]) + floatval($this->presentRelease[$inputIndex]);
        $this->balanceAppropriation[$inputIndex] = floatval($this->totalAppropriation[$inputIndex]) - floatval($this->totalRelease[$inputIndex]);
    }

    public function updatedReserved()
    {
        $this->netProgram[0] = floatval($this->totalAppropriation[0]) - floatval($this->reserved[0]);
        foreach ($this->inputs as $input) {
            $this->netProgram[$input] = floatval($this->totalAppropriation[$input]) - floatval($this->reserved[$input]);
        }
    }

    public function updatedPresentRelease()
    {
        $this->totalRelease[0] = floatval($this->priorRelease[0]) + floatval($this->presentRelease[0]);
        $this->balanceAppropriation[0] = floatval($this->totalAppropriation[0]) - floatval($this->totalRelease[0]);
        foreach ($this->inputs as $input) {
            $this->totalRelease[$input] = floatval($this->priorRelease[$input]) + floatval($this->presentRelease[$input]);
            $this->balanceAppropriation[$input] = floatval($this->totalAppropriation[$input]) - floatval($this->totalRelease[$input]);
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

    public function getAllotmentReleaseOrderTypes()
    {
        return AllotmentReleaseOrderType::getValues();
    }

    public function initializeFirstAllotmentReleaseOrderItem()
    {
        unset($this->chartOfAccountId[0]);
        $this->totalAppropriation[0] = 0;
        $this->reserved[0] = 0;
        $this->netProgram[0] = 0;
        $this->priorRelease[0] = 0;
        $this->presentRelease[0] = 0;
        $this->totalRelease[0] = 0;
        $this->balanceAppropriation[0] = 0;
        $this->dispatchBrowserEvent('reset-select', ['inputIndex' => 0]);
    }

    public function save()
    {
        $this->validate();

        $message = 'The allotment release order was created.';
        if ($this->allotmentReleaseOrder->id) {
            $message = 'The allotment release order was updated.';
        }

        $this->allotmentReleaseOrder->year = getSelectedYear();
        if (!$this->allotmentReleaseOrder->id) {
            $this->allotmentReleaseOrder->aro_no = AllotmentReleaseOrder::selectRaw('COUNT(1) + 1 as aro_no')
                ->where('year', getSelectedYear())->pluck('aro_no')->first();
        }
        $this->allotmentReleaseOrder->save();

        $allotmentReleaseOrderItem = AllotmentReleaseOrderItem::firstOrNew([
            'allotment_release_order_id' => $this->allotmentReleaseOrder->id,
            'chart_of_account_id' => $this->chartOfAccountId[0],
            'total_appropriation' => $this->totalAppropriation[0],
            'reserved' => $this->reserved[0],
            'net_program' => $this->netProgram[0],
            'prior_release' => $this->priorRelease[0],
            'present_release' => $this->presentRelease[0],
            'total_release' => $this->totalRelease[0],
            'balance_appropriation' => $this->balanceAppropriation[0],
        ]);
        $allotmentReleaseOrderItem->save();

        foreach ($this->inputs as $input) {
            $allotmentReleaseOrderItem = AllotmentReleaseOrderItem::firstOrNew([
                'allotment_release_order_id' => $this->allotmentReleaseOrder->id,
                'chart_of_account_id' => $this->chartOfAccountId[$input],
                'total_appropriation' => $this->totalAppropriation[$input],
                'reserved' => $this->reserved[$input],
                'net_program' => $this->netProgram[$input],
                'prior_release' => $this->priorRelease[$input],
                'present_release' => $this->presentRelease[$input],
                'total_release' => $this->totalRelease[$input],
                'balance_appropriation' => $this->balanceAppropriation[$input],
            ]);

            $allotmentReleaseOrderItem->save();
        }

        $allotmentReleaseOrderItemIds = $this->allotmentReleaseOrder->allotmentReleaseOrderItems()->pluck('chart_of_account_id');

        $previousAllotmentReleaseOrderDateOfIssue = Carbon::parse($this->allotmentReleaseOrder->date_of_issue);

        $previousAllotmentReleaseOrder = AllotmentReleaseOrder::where('responsibility_center_id', $this->allotmentReleaseOrder->responsibility_center_id)
            ->whereMonth('date_of_issue', $previousAllotmentReleaseOrderDateOfIssue->subMonth()->month)
            ->whereYear('date_of_issue',  $previousAllotmentReleaseOrderDateOfIssue->year)->first();

        if ($previousAllotmentReleaseOrder) {
            $previousAllotmentReleaseOrderItems = $previousAllotmentReleaseOrder->allotmentReleaseOrderItems()
                ->whereNotIn('chart_of_account_id', $allotmentReleaseOrderItemIds)->get();

            foreach ($previousAllotmentReleaseOrderItems as $previousAllotmentReleaseOrderItem) {
                $allotmentReleaseOrderItem = AllotmentReleaseOrderItem::firstOrNew([
                    'allotment_release_order_id' => $this->allotmentReleaseOrder->id,
                    'chart_of_account_id' => $previousAllotmentReleaseOrderItem->chart_of_account_id,
                    'total_appropriation' => $previousAllotmentReleaseOrderItem->total_appropriation,
                    'reserved' => 0,
                    'net_program' => $previousAllotmentReleaseOrderItem->total_appropriation,
                    'prior_release' => $previousAllotmentReleaseOrderItem->total_release,
                    'present_release' => 0,
                    'total_release' => $previousAllotmentReleaseOrderItem->total_release,
                    'balance_appropriation' => $previousAllotmentReleaseOrderItem->balance_appropriation,
                ]);

                $allotmentReleaseOrderItem->save();
            }
        }

        session()->flash('status', $message);
        return redirect()->route('allotmentReleaseOrders.show', $this->allotmentReleaseOrder->id);
    }

    public function mount($allotmentReleaseOrderId = null)
    {
        $this->allotmentReleaseOrder = $this->initializeAllotmentReleaseOrder($allotmentReleaseOrderId);
        $this->initializeFirstAllotmentReleaseOrderItem();
        $this->getAllotmentReleaseOrderItems();
    }

    public function render()
    {
        $appropriationSourceTypes = $this->getAppropriationSourceTypes();
        $allotmentReleaseOrderTypes = $this->getAllotmentReleaseOrderTypes();
        return view('livewire.allotment-release-order.allotment-release-order-form', compact(
            'appropriationSourceTypes',
            'allotmentReleaseOrderTypes'
        ));
    }
}
