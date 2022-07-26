<?php

namespace App\Http\Livewire\Scbaa;

use App\Enums\ScbaaSupplementalAmountType;
use App\Models\Scbaa;
use App\Models\ScbaaSupplemental;
use App\Models\ScbaaSupplementalAmount;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class ScbaaForm extends Component
{
    use LivewireAlert;

    public $parentScbaaParticularId;

    public $name, $original, $final, $originalFinalDifference, $actualAmount, $finalActualAmountDifference;

    public $supplementalBudgetAmount, $supplementalBudgets = [];

    protected function rules()
    {
        return [
            'name' => ['required'],
            'original' => ['nullable', 'numeric', 'gt:0'],
            'final' => ['nullable', 'numeric', 'gt:0'],
            'actualAmount' => ['nullable', 'numeric', 'gt:0']
        ];
    }

    protected function getListeners()
    {
        return [
            'refresh'
        ];
    }

    protected function resetFields()
    {
        $this->reset('name', 'original', 'final', 'actualAmount', 'originalFinalDifference', 'finalActualAmountDifference', 'parentScbaaParticularId');
        $this->getInitialSupplementalBudgets();
    }

    protected function getInitialSupplementalBudgets()
    {
        $scbaaSupplementalIds = $this->getScbaaSupplementalIds();
        $supplementalBudgets = [];
        foreach ($scbaaSupplementalIds as $scbaaSupplementalId) {
            $supplementalBudgets[$scbaaSupplementalId][ScbaaSupplementalAmountType::DEDUCT] = 0;
            $supplementalBudgets[$scbaaSupplementalId][ScbaaSupplementalAmountType::ADD] = 0;
        }
        $this->supplementalBudgets = $supplementalBudgets;
    }

    protected function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    protected function updatedOriginal()
    {
        $deducted = collect($this->supplementalBudgets)->pluck(ScbaaSupplementalAmountType::DEDUCT)->sum();
        $add = collect($this->supplementalBudgets)->pluck(ScbaaSupplementalAmountType::ADD)->sum();
        $this->final = floatval($this->original) + ($add - $deducted);
        $this->originalFinalDifference = floatval($this->final) - floatval($this->original);
    }

    protected function updatedSupplementalBudgets()
    {
        $deducted = collect($this->supplementalBudgets)->pluck(ScbaaSupplementalAmountType::DEDUCT)->sum();
        $add = collect($this->supplementalBudgets)->pluck(ScbaaSupplementalAmountType::ADD)->sum();
        $this->final = $this->original + ($add - $deducted);
        $this->originalFinalDifference = floatval($this->final) - floatval($this->original);
        $this->finalActualAmountDifference = floatval($this->final) - floatval($this->actualAmount);
    }

    protected function updatedActualAmount()
    {
        $this->finalActualAmountDifference = floatval($this->final) - floatval($this->actualAmount);
    }

    public function refresh()
    {
        $refresh;
        $this->getInitialSupplementalBudgets();
    }

    public function cancel()
    {
        $this->reset('parentScbaaParticularId');
        $this->resetFields();
        $this->emitTo('scbaa.scbaa-index', 'showAddChildParticularForm', ['parentScbaaParticularId' => null]);
    }

    public function getScbaaSupplementalIds()
    {
        return ScbaaSupplemental::select('id')
            ->where('year', getSelectedYear())->pluck('id');
    }

    public function save()
    {
        $this->validate();

        DB::transaction(function () {
            $scbaaParticular = new Scbaa([
                'name' => $this->name,
                'year' => getSelectedYear()
            ]);
            $scbaaParticular->parent_id = $this->parentScbaaParticularId;
            $scbaaParticular->save();

            $scbaaAmount = $scbaaParticular->scbaaAmount()->create([
                'original' => $this->original,
                'original_final_difference' => $this->originalFinalDifference,
                'final' => $this->final,
                'actual_amount' => $this->actualAmount,
                'final_actual_amount_difference' => $this->finalActualAmountDifference
            ]);
            $scbaaAmount->save();

            foreach ($this->supplementalBudgets as $scbaaSupplementalId => $supplementalBudget) {
                foreach ($supplementalBudget as $type => $amount) {
                    $scbaaSupplementalAmount = new ScbaaSupplementalAmount([
                        'scbaa_id' => $scbaaParticular->id,
                        'scbaa_supplemental_id' => $scbaaSupplementalId,
                        'type' => $type,
                        'amount' => $amount,
                    ]);
                    $scbaaSupplementalAmount->save();
                }
            }
        });

        $this->reset('parentScbaaParticularId');
        $this->resetFields();
        $this->emitUp('refreshScbaaList');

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
        $this->getInitialSupplementalBudgets();
    }

    public function render()
    {
        return view('livewire.scbaa.scbaa-form');
    }
}
