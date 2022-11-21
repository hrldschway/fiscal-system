<?php

namespace App\Http\Livewire\Scbaa;

use App\Enums\ScbaaSupplementalAmountType;
use App\Models\Scbaa;
use App\Models\ScbaaAmount;
use App\Models\ScbaaSupplemental;
use App\Models\ScbaaSupplementalAmount;
use Illuminate\Support\Facades\DB;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class ScbaaEditForm extends Component
{
    use LivewireAlert;

    public $scbaaParticularId, $isUpdate;

    public $name, $original, $final, $actualAmount, $originalFinalDifference, $finalActualAmountDifference;

    public $supplementalBudgets = [];

    protected function rules()
    {
        return [
            'name' => ['required'],
            'original' => ['nullable', 'numeric'],
            'final' => ['nullable', 'numeric'],
            'actualAmount' => ['nullable', 'numeric']
        ];
    }

    protected function getListeners()
    {
        return [
            'refresh',
            'deleteParticular'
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
                ->pluck('amount')->first() ?? null;
            $scbaaSupplementalAddAmount = ScbaaSupplementalAmount::select('amount')
                ->where('type', ScbaaSupplementalAmountType::ADD)
                ->where('scbaa_id', $this->scbaaParticularId)
                ->where('scbaa_supplemental_id', $scbaaSupplementalId)
                ->pluck('amount')->first() ?? null;
            $supplementalBudgets[$scbaaSupplementalId][ScbaaSupplementalAmountType::DEDUCT] = $scbaaSupplementalDeductionAmount;
            $supplementalBudgets[$scbaaSupplementalId][ScbaaSupplementalAmountType::ADD] = $scbaaSupplementalAddAmount;
        }
        $this->supplementalBudgets = $supplementalBudgets;
    }

    protected function getScbaaParticular()
    {
        return Scbaa::select('id', 'root_id', 'parent_id', 'name', 'depth', 'path')
            ->where('id', $this->scbaaParticularId)->first();
    }

    protected function getScbaaSupplementalIds()
    {
        $scbaaParticular = $this->getScbaaParticular();
        return ScbaaSupplemental::select('id')
            ->where('scbaa_root_id', object_get($scbaaParticular, 'root_id'))
            ->where('year', getSelectedYear())->pluck('id');
    }

    protected function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    protected function updatedOriginal($value)
    {
        $this->originalFinalDifference = floatval($value) - floatval($this->final);
    }

    protected function updatedSupplementalBudgets()
    {
        $deducted = collect($this->supplementalBudgets)->pluck(ScbaaSupplementalAmountType::DEDUCT)->sum();
        $add = collect($this->supplementalBudgets)->pluck(ScbaaSupplementalAmountType::ADD)->sum();
        $this->final = floatval($this->original) + ($add - $deducted);
        $this->originalFinalDifference = floatval($this->original) - floatval($this->final);
        $this->finalActualAmountDifference = floatval($this->final) - floatval($this->actualAmount);
    }

    protected function updatedActualAmount($value)
    {
        $this->finalActualAmountDifference = floatval($this->final) - floatval($value);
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

    public function editParticular()
    {
        $this->isUpdate = true;
    }

    public function addChildParticular()
    {
        $this->emitTo('scbaa.scbaa-index', 'showAddChildParticularForm', ['parentScbaaParticularId' => $this->scbaaParticularId]);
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

            $scbaaParticularAmount = ScbaaAmount::firstOrCreate([
                'scbaa_id' => $scbaaParticular->id
            ]);
            $scbaaParticularAmount->original = $this->original ? $this->original : null;
            $scbaaParticularAmount->final = $this->final ? $this->final : null;
            $scbaaParticularAmount->original_final_difference = $this->originalFinalDifference ? $this->originalFinalDifference : null;
            $scbaaParticularAmount->actual_amount = $this->actualAmount ? $this->actualAmount : null;
            $scbaaParticularAmount->final_actual_amount_difference = $this->finalActualAmountDifference ? $this->finalActualAmountDifference : null;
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

    public function confirmDeleteParticular()
    {
        $this->alert('warning', 'Delete SCBAA Particular', [
            'position' => 'center',
            'toast' => false,
            'timer' => '',
            'text' => 'Deleting this scbaa particular will also remove its sub-particulars. Continue?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteParticular',
            'showCancelButton' => true,
            'confirmButtonText' => 'Delete',
        ]);
    }

    public function deleteParticular()
    {
        DB::transaction(function () {
            $scbaaParticular = $this->getScbaaParticular();

            foreach ($scbaaParticular->children as $scbaaParticularChild) {
                $scbaaParticularChild->scbaaAmount()->delete();

                foreach ($scbaaParticularChild->scbaaSupplementalAmounts as $supplementalAmount) {
                    $supplementalAmount->delete();
                }

                $scbaaParticularChild->delete();
            }

            $scbaaParticular->scbaaAmount()->delete();

            foreach ($scbaaParticular->scbaaSupplementalAmounts as $supplementalAmount) {
                $supplementalAmount->delete();
            }

            $scbaaParticular->delete();
        });

        $this->emitUp('refreshScbaaList');

        $this->alert('success', 'SCBAA Particular', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The particular and its sub-particulars were deleted.',
        ]);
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
