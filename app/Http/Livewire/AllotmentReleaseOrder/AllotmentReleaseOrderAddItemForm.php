<?php

namespace App\Http\Livewire\AllotmentReleaseOrder;

use App\Enums\AroState;
use App\Models\AllotmentReleaseOrder;
use App\Models\AllotmentReleaseOrderItem;
use App\Models\ChartOfAccount;
use App\Traits\AllotmentReleaseOrders\AllotmentReleaseOrderItemable;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class AllotmentReleaseOrderAddItemForm extends Component
{
    use AllotmentReleaseOrderItemable;

    public AllotmentReleaseOrder $allotmentReleaseOrder;
    public $allotmentReleaseOrderItems, $chartOfAccountId, $appropriationAdjustmentId, $totalAppropriation;
    public $reserved, $netProgram, $priorRelease, $presentRelease, $totalRelease, $balanceAppropriation;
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
        $defaultValidationMessages = [
            'chartOfAccountId.0.required' => 'Please select a chart of account.',
            'totalAppropriation.0.required' => 'Please enter the total appropriation.',
            'reserved.0.required' => 'Please enter the reserved.',
            'netProgram.0.required' => 'Please enter the net program.',
            'priorRelease.0.required' => 'Please enter the prior release.',
            'presentRelease.0.required' => 'Please enter the present release.',
            'presentRelease.0.gt' => 'Present release must be greater than 0.',
            'totalRelease.0.required' => 'Please enter the total release.',
            'balanceAppropriation.0.required' => 'Please enter the balance appropriation.',
        ];
        return array_merge($defaultValidationMessages, [
            'chartOfAccountId.*.required' => 'Please select a chart of account.',
            'totalAppropriation.*.required' => 'Please enter the total appropriation.',
            'reserved.*.required' => 'Please enter the reserved.',
            'netProgram.*.required' => 'Please enter the net program.',
            'priorRelease.*.required' => 'Please enter the prior release.',
            'presentRelease.*.required' => 'Please enter the present release.',
            'presentRelease.*.gt' => 'Present release must be greater than 0.',
            'totalRelease.*.required' => 'Please enter the total release.',
            'balanceAppropriation.*.required' => 'Please enter the balance appropriation.',
        ]);
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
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
        $priorRelease = DB::table('allotment_release_order_items as aroi')
            ->select('aroi.total_release as prior_release')
            ->join('allotment_release_orders as aro', 'aro.id', 'aroi.allotment_release_order_id')
            ->where('aroi.chart_of_account_id', $chartOfAccount->id)
            ->where('aroi.state', AroState::APPROVED)
            ->where('aro.date_of_issue', '<', $this->allotmentReleaseOrder->date_of_issue)
            ->where('aro.responsibility_center_id', $this->allotmentReleaseOrder->responsibility_center_id)
            ->where('aro.year', $this->allotmentReleaseOrder->year)
            ->orderByDesc('aroi.allotment_release_order_id')
            ->limit(1)->pluck('prior_release')->first();
        return floatval($priorRelease);
    }

    public function getPresentRelease(ChartOfAccount $chartOfAccount, $priorRelease)
    {
        if ($allotmentReleaseOrderItem = AllotmentReleaseOrderItem::select('prior_release', 'present_release', 'total_release')
            ->where('allotment_release_order_id', $this->allotmentReleaseOrder->id)
            ->where('chart_of_account_id', $chartOfAccount->id)->first()
        ) {
            if (!$priorRelease) {
                return (float) $allotmentReleaseOrderItem->prior_release + $allotmentReleaseOrderItem->present_release;
            }
            return $allotmentReleaseOrderItem->present_release;
        }
        return 0;
    }

    public function setChartOfAccount($inputIndex, $chartOfAccountId)
    {
        $chartOfAccount = ChartOfAccount::find($chartOfAccountId);
        $this->totalAppropriation[$inputIndex] = $chartOfAccount->getResponsibilityCenterTotalAppropriationAmount($this->allotmentReleaseOrder->responsibility_center_id);
        $this->netProgram[$inputIndex] = floatval($this->totalAppropriation[$inputIndex]) - floatval($this->reserved[$inputIndex]);
        $this->priorRelease[$inputIndex] = $this->getPriorRelease($chartOfAccount);
        $this->presentRelease[$inputIndex] = $this->getPresentRelease($chartOfAccount, $this->priorRelease[$inputIndex]);
        $this->totalRelease[$inputIndex] = floatval($this->priorRelease[$inputIndex]) + floatval($this->presentRelease[$inputIndex]);
        $this->balanceAppropriation[$inputIndex] = floatval($this->totalAppropriation[$inputIndex]) - floatval($this->totalRelease[$inputIndex]);
    }

    public function save()
    {
        $this->validate();
        $message = 'The allotment release order items was added to allotment release order.';

        $allotmentReleaseOrderItem = AllotmentReleaseOrderItem::firstOrNew([
            'allotment_release_order_id' => $this->allotmentReleaseOrder->id,
            'chart_of_account_id' => $this->chartOfAccountId[0],
        ]);

        $allotmentReleaseOrderItem->fill([
            'total_appropriation' => $this->totalAppropriation[0],
            'reserved' => $this->reserved[0],
            'net_program' => $this->netProgram[0],
            'prior_release' => $this->priorRelease[0],
            'present_release' => $this->presentRelease[0],
            'total_release' => $this->totalRelease[0],
            'balance_appropriation' => $this->balanceAppropriation[0],
        ]);

        $allotmentReleaseOrderItem->save();
        $this->updateAroItemAmounts($allotmentReleaseOrderItem);

        foreach ($this->inputs as $input) {
            $allotmentReleaseOrderItem = AllotmentReleaseOrderItem::firstOrNew([
                'allotment_release_order_id' => $this->allotmentReleaseOrder->id,
                'chart_of_account_id' => $this->chartOfAccountId[$input],
            ]);

            $allotmentReleaseOrderItem->fill([
                'total_appropriation' => $this->totalAppropriation[$input],
                'reserved' => $this->reserved[$input],
                'net_program' => $this->netProgram[$input],
                'prior_release' => $this->priorRelease[$input],
                'present_release' => $this->presentRelease[$input],
                'total_release' => $this->totalRelease[$input],
                'balance_appropriation' => $this->balanceAppropriation[$input],
            ]);

            $allotmentReleaseOrderItem->save();
            $this->updateAroItemAmounts($allotmentReleaseOrderItem);
        }

        session()->flash('status', $message);
        return redirect()->route('allotmentReleaseOrders.show', $this->allotmentReleaseOrder->id);
    }

    public function mount(AllotmentReleaseOrder $allotmentReleaseOrder)
    {
        $this->allotmentReleaseOrder = $allotmentReleaseOrder;
        $this->initializeFirstAllotmentReleaseOrderItem();
    }

    public function render()
    {
        return view('livewire.allotment-release-order.allotment-release-order-add-item-form');
    }
}
