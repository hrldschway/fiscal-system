<?php

namespace App\Http\Livewire\Scbaa;

use App\Models\Scbaa;
use App\Models\ScbaaSupplemental;
use App\Models\ScbaaSupplementalAmount;
use Livewire\Component;

class ScbaaEditForm extends Component
{
    public $scbaaParticularId, $isUpdate;

    public $name, $original, $final, $actualAmount, $originalFinalDifference, $finalActualAmountDifference;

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

    protected function getScbaaParticular()
    {
        return Scbaa::find($this->scbaaParticularId);
    }

    protected function getScbaaSupplementals()
    {
        return ScbaaSupplemental::where('year', getSelectedYear())->get();
    }

    protected function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    protected function updatedOriginal()
    {
        $this->originalFinalDifference = $this->final - $this->original;
    }

    protected function updatedFinal()
    {
        $this->originalFinalDifference = $this->final - $this->original;
        $this->finalActualAmountDifference = $this->final - $this->actualAmount;
    }

    protected function updatedActualAmount()
    {
        $this->finalActualAmountDifference = $this->final - $this->actualAmount;
    }

    public function refresh()
    {
        $refresh;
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

    public function save()
    {
        $this->validate();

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
    }

    public function render()
    {
        $scbaaParticular = $this->getScbaaParticular();
        $scbaaSupplementals = $this->getScbaaSupplementals();
        return view('livewire.scbaa.scbaa-edit-form', compact('scbaaParticular', 'scbaaSupplementals'));
    }
}
