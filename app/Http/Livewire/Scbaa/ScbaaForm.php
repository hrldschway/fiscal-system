<?php

namespace App\Http\Livewire\Scbaa;

use App\Enums\ScbaaSupplementalAmountType;
use App\Models\Scbaa;
use App\Models\ScbaaSupplemental;
use App\Models\ScbaaSupplementalAmount;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class ScbaaForm extends Component
{
    use LivewireAlert;

    public $scbaaRootId, $parentScbaaParticularId;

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

    protected function calculateSupplementalBudgets(string $supplementalBudgetType)
    {
        $totalAmount = 0;
        switch ($supplementalBudgetType) {
            case ScbaaSupplementalAmountType::DEDUCT:
                $totalAmount = collect($this->supplementalBudgets)->sum(function ($supplementalBudget) {
                    return floatval($supplementalBudget[ScbaaSupplementalAmountType::DEDUCT]);
                });
                break;
            case ScbaaSupplementalAmountType::ADD:
                $totalAmount = collect($this->supplementalBudgets)->sum(function ($supplementalBudget) {
                    return floatval($supplementalBudget[ScbaaSupplementalAmountType::ADD]);
                });
                break;
        }
        return $totalAmount;
    }

    protected function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    protected function updatedOriginal()
    {
        $add = $this->calculateSupplementalBudgets(ScbaaSupplementalAmountType::ADD);
        $deducted = $this->calculateSupplementalBudgets(ScbaaSupplementalAmountType::DEDUCT);
        $this->final = floatval($this->original) + ($add - $deducted);
        $this->originalFinalDifference = floatval($this->original) - floatval($this->final);
    }

    protected function updatedSupplementalBudgets()
    {
        $add = $this->calculateSupplementalBudgets(ScbaaSupplementalAmountType::ADD);
        $deducted = $this->calculateSupplementalBudgets(ScbaaSupplementalAmountType::DEDUCT);
        $this->final = floatval($this->original) + ($add - $deducted);
        $this->originalFinalDifference = floatval($this->original) - floatval($this->final);
        $this->finalActualAmountDifference = floatval($this->final) - floatval($this->actualAmount);
    }

    protected function updatedActualAmount()
    {
        $this->finalActualAmountDifference = floatval($this->final) - floatval($this->actualAmount);
    }

    protected function generateRootScbaaParticular(): Scbaa
    {
        $scbaaParticular = Scbaa::firstOrCreate([
            'parent_id' => null,
            'root_id' => $this->scbaaRootId,
            'depth' => 1,
            'name' => $this->name,
            'year' => getSelectedYear()
        ]);
        $scbaaParticular->save();

        $scbaaParticular->path = Str::padLeft($this->scbaaRootId, 3, 0) . '-' . Str::padLeft($scbaaParticular->id, 3, 0);
        $scbaaParticular->save();

        return $scbaaParticular;
    }

    protected function generateScbaaParticular(): Scbaa
    {
        $parentScbaaParticular = Scbaa::find($this->parentScbaaParticularId);
        $scbaaParticular = Scbaa::firstOrCreate([
            'parent_id' => $this->parentScbaaParticularId,
            'root_id' => $this->scbaaRootId,
            'depth' => object_get($parentScbaaParticular, 'depth', 0) + 1,
            'name' => $this->name,
            'year' => getSelectedYear()
        ]);
        $scbaaParticular->save();

        $scbaaParticular->path = object_get($parentScbaaParticular, 'path', false)
            ? Str::padLeft($this->scbaaRootId, 3, 0) . '-' . $parentScbaaParticular->path
            . '-' . Str::padLeft($scbaaParticular->id, 3, 0)
            : Str::padLeft($this->scbaaRootId, 3, 0) . '-' . Str::padLeft($scbaaParticular->id, 3, 0);
        $scbaaParticular->save();

        return $scbaaParticular;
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
            ->where('scbaa_root_id', $this->scbaaRootId)
            ->where('year', getSelectedYear())->pluck('id');
    }

    public function save()
    {
        $this->validate();

        DB::transaction(function () {
            if ($this->parentScbaaParticularId) {
                $scbaaParticular = $this->generateScbaaParticular();
            } elseif ($this->scbaaRootId) {
                $scbaaParticular = $this->generateRootScbaaParticular();
            }

            $scbaaAmount = $scbaaParticular->scbaaAmount()->create([
                'original' => $this->original ? $this->original : null,
                'original_final_difference' => $this->originalFinalDifference ? $this->originalFinalDifference : null,
                'final' => $this->final ? $this->final : null,
                'actual_amount' => $this->actualAmount ? $this->actualAmount : null,
                'final_actual_amount_difference' => $this->finalActualAmountDifference ? $this->finalActualAmountDifference : null
            ]);
            $scbaaAmount->save();

            foreach ($this->supplementalBudgets as $scbaaSupplementalId => $supplementalBudget) {
                foreach ($supplementalBudget as $type => $amount) {
                    $scbaaSupplementalAmount = new ScbaaSupplementalAmount([
                        'scbaa_id' => $scbaaParticular->id,
                        'scbaa_supplemental_id' => $scbaaSupplementalId,
                        'type' => $type,
                        'amount' => $amount ? $amount : null,
                    ]);
                    $scbaaSupplementalAmount->save();
                }
            }
        });

        $this->cancel();
        $this->alert('success', 'SCBAA Particular', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The scbaa particular was created.',
        ]);
    }

    public function mount($parentScbaaParticularId = null, $scbaaRootId = null)
    {
        $this->parentScbaaParticularId = $parentScbaaParticularId;
        $this->scbaaRootId = $scbaaRootId;
        $this->getInitialSupplementalBudgets();
    }

    public function render()
    {
        return view('livewire.scbaa.scbaa-form');
    }
}
