<?php

namespace App\Http\Livewire\Scbaa;

use App\Models\Scbaa;
use App\Models\ScbaaSupplemental;
use Illuminate\Support\Facades\DB;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class ScbaaForm extends Component
{
    use LivewireAlert;

    public $parentScbaaParticularId;

    public $name, $original, $final, $originalFinalDifference, $actualAmount, $finalActualAmountDifference;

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

    public function getScbaaSupplementals()
    {
        return ScbaaSupplemental::where('year', getSelectedYear())->get();
    }

    public function save()
    {
        $this->validate();

        DB::transaction(function () {
            $scbaaParticular = new Scbaa([
                'name' => $this->name,
                'year' => getSelectedYear()
            ]);
            $scbaaParticular->save();

            $scbaaAmount = $scbaaParticular->scbaaAmount()->create([
                'original' => $this->original,
                'original_final_difference' => $this->originalFinalDifference,
                'final' => $this->final,
                'actual_amount' => $this->actualAmount,
                'final_actual_amount_difference' => $this->finalActualAmountDifference
            ]);
            $scbaaAmount->save();
        });

        $this->emitUp('refreshScbaa');

        $this->reset();

        $this->alert('success', 'SCBAA Particular', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The scbaa particular was created.',
        ]);
    }

    public function mount($parentScbaaParticularId)
    {
        $this->parentScbaaParticularId = $parentScbaaParticularId;
    }

    public function render()
    {
        $scbaaSupplementals = $this->getScbaaSupplementals();
        return view('livewire.scbaa.scbaa-form', compact('scbaaSupplementals'));
    }
}
