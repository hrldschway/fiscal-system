<?php

namespace App\Http\Livewire\Scbaa;

use App\Enums\ScbaaSupplementalAmountType;
use App\Models\Scbaa;
use App\Models\ScbaaSupplemental;
use App\Models\ScbaaSupplementalAmount;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class ScbaaEditForm extends Component
{
    public $scbaaParticularId, $isUpdate;

    public $name, $original, $final, $actualAmount, $originalFinalDifference, $finalActualAmountDifference;

    public $supplementalBudgets = [];

    protected function rules()
    {
        return [
            'name' => ['required'],
            'original' => ['required', 'numeric', 'gt:0'],
            'final' => ['required', 'numeric', 'gt:0'],
            'actualAmount' => ['required', 'numeric', 'gt:0']
        ];
    }

    protected function getListeners()
    {
        return [
            'refresh'
        ];
    }

    protected function getScbaaSupplementalBudgets()
    {
        $scbaaSupplementalIds = $this->getScbaaSupplementalIds();
        $supplementalBudgets = [];
        foreach ($scbaaSupplementalIds as $scbaaSupplementalId) {
            $scbaaSupplementalDeductionAmount = ScbaaSupplementalAmount::select('amount')
                ->where('type', ScbaaSupplementalAmountType::DEDUCT)
                ->where('scbaa_id', $this->scbaaParticularId)
                ->where('scbaa_supplemental_id', $scbaaSupplementalId)
                ->pluck('amount')->first() ?? 0;
            $scbaaSupplementalAddAmount = ScbaaSupplementalAmount::select('amount')
                ->where('type', ScbaaSupplementalAmountType::ADD)
                ->where('scbaa_id', $this->scbaaParticularId)
                ->where('scbaa_supplemental_id', $scbaaSupplementalId)
                ->pluck('amount')->first() ?? 0;
            $supplementalBudgets[$scbaaSupplementalId][ScbaaSupplementalAmountType::DEDUCT] = $scbaaSupplementalDeductionAmount;
            $supplementalBudgets[$scbaaSupplementalId][ScbaaSupplementalAmountType::ADD] = $scbaaSupplementalAddAmount;
        }
        $this->supplementalBudgets = $supplementalBudgets;
    }

    protected function getScbaaParticular()
    {
        return Scbaa::find($this->scbaaParticularId);
    }

    protected function getScbaaSupplementalIds()
    {
        return ScbaaSupplemental::select('id')
            ->where('year', getSelectedYear())->pluck('id');
    }

    protected function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    protected function updatedOriginal()
    {
        $this->originalFinalDifference = $this->final - $this->original;
    }

    protected function updatedSupplementalBudgets()
    {
        $deducted = collect($this->supplementalBudgets)->pluck(ScbaaSupplementalAmountType::DEDUCT)->sum();
        $add = collect($this->supplementalBudgets)->pluck(ScbaaSupplementalAmountType::ADD)->sum();
        $this->final = $this->original + ($add - $deducted);
        $this->originalFinalDifference = $this->final - $this->original;
        $this->finalActualAmountDifference = $this->final - $this->actualAmount;
    }

    protected function updatedActualAmount()
    {
        $this->finalActualAmountDifference = $this->final - $this->actualAmount;
    }

    public function refresh()
    {
        $scbaaParticular = $this->getScbaaParticular();
        $this->name = object_get($scbaaParticular, 'name');
        $this->original = object_get($scbaaParticular->scbaaAmount, 'original');
        $this->final = object_get($scbaaParticular->scbaaAmount, 'final');
        $this->originalFinalDifference = $this->final - $this->original;
        $this->actualAmount = object_get($scbaaParticular->scbaaAmount, 'actual_amount');
        $this->finalActualAmountDifference = $this->final - $this->actualAmount;
        $this->getScbaaSupplementalBudgets();
    }

    public function getScbaaSupplementalAmounts(int $scbaaId, int $scbaaSupplementalId)
    {
        $supplementalAmounts = ScbaaSupplementalAmount::select('amount')->where('scbaa_id', $scbaaId)
            ->where('scbaa_supplemental_id', $scbaaSupplementalId)
            ->orderByDesc('type')->get();
        return $supplementalAmounts->isNotEmpty() ? $supplementalAmounts : collect([['amount' => 0], ['amount' => 0]]);
    }

    public function editParticular()
    {
        $this->isUpdate = true;
    }

    public function cancel()
    {
        $this->refresh();
        $this->isUpdate = false;
    }

    public function save()
    {
        $this->validate();

        DB::transaction(function () {
            $scbaaParticular = $this->getScbaaParticular();
            $scbaaParticular->name = $this->name;
            $scbaaParticular->save();

            $scbaaParticularAmount = $scbaaParticular->scbaaAmount;
            $scbaaParticularAmount->original = $this->original;
            $scbaaParticularAmount->final = $this->final;
            $scbaaParticularAmount->original_final_difference = $this->originalFinalDifference;
            $scbaaParticularAmount->actual_amount = $this->actualAmount;
            $scbaaParticularAmount->final_actual_amount_difference = $this->finalActualAmountDifference;
            $scbaaParticularAmount->save();

            foreach ($this->supplementalBudgets as $scbaaSupplementalId => $supplementalBudget) {
                foreach ($supplementalBudget as $type => $amount) {
                    $scbaaSupplementalAmount = ScbaaSupplementalAmount::firstOrCreate([
                        'scbaa_id' => $scbaaParticular->id,
                        'scbaa_supplemental_id' => $scbaaSupplementalId,
                        'type' => $type,
                    ]);
                    $scbaaSupplementalAmount->amount = $amount;
                    $scbaaSupplementalAmount->save();
                }
            }
        });

        $this->isUpdate = false;
    }

    public function mount($scbaaParticularId)
    {
        $this->scbaaParticularId = $scbaaParticularId;
        $this->isUpdate = false;
        $scbaaParticular = $this->getScbaaParticular();
        $this->name = object_get($scbaaParticular, 'name');
        $this->original = object_get($scbaaParticular->scbaaAmount, 'original');
        $this->final = object_get($scbaaParticular->scbaaAmount, 'final');
        $this->originalFinalDifference = $this->final - $this->original;
        $this->actualAmount = object_get($scbaaParticular->scbaaAmount, 'actual_amount');
        $this->finalActualAmountDifference = $this->final - $this->actualAmount;
        $this->getScbaaSupplementalBudgets();
    }

    public function render()
    {
        $scbaaParticular = $this->getScbaaParticular();
        return view('livewire.scbaa.scbaa-edit-form', compact('scbaaParticular'));
    }
}
