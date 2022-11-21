<?php

namespace App\Http\Livewire\Scbaa;

use App\Enums\ScbaaSupplementalAmountType;
use App\Models\ScbaaSupplemental;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class ScbaaSupplementalForm extends Component
{
    use LivewireAlert;

    public $scbaaRootId, $scbaaSupplementalId, $editMode, $name;

    protected function rules()
    {
        return [
            'name' => ['bail', 'required', function ($attr, $value, $fail) {
                $isExists = ScbaaSupplemental::where('name', $value)->where('year', getSelectedYear())
                    ->where('id', '!=', $this->scbaaSupplementalId)->exists();
                if ($isExists) {
                    $fail('The supplemental budget name is already in use. Try another.');
                }
            }]
        ];
    }

    protected function getListeners()
    {
        return [
            'deleteSupplemental',
            'updateScbaaRootId',
        ];
    }

    protected function getScbaaSupplemental()
    {
        return ScbaaSupplemental::find($this->scbaaSupplementalId);
    }

    public function updateScbaaRootId($params)
    {
        $this->scbaaRootId = Arr::get($params, 'scbaaRootId');
    }

    public function editSupplemental()
    {
        $this->editMode = true;
        $this->name = object_get($this->getScbaaSupplemental(), 'name');
        $this->resetValidation();
    }

    public function save()
    {
        $this->validate();
        $scbaaSupplemental = $this->getScbaaSupplemental();
        DB::transaction(function () use ($scbaaSupplemental) {
            if ($scbaaSupplemental) {
                $scbaaSupplemental->name = $this->name;
                $scbaaSupplemental->save();
            } else {
                $scbaaSupplemental = new ScbaaSupplemental([
                    'scbaa_root_id' => $this->scbaaRootId,
                    'name' => $this->name,
                    'year' => getSelectedYear()
                ]);
                $scbaaSupplemental->save();
            }
        });

        $this->editMode = false;
        $this->reset('name', 'editMode');

        if (!$scbaaSupplemental) {
            $this->emitUp('refreshScbaa');
            $this->alert('success', 'Supplemental Budget', [
                'position' => 'center',
                'timer' => '1500',
                'toast' => false,
                'text' => 'The supplemental budget has been created.',
                'timerProgressBar' => true,
            ]);
        }
    }

    public function confirmDeleteSupplemental()
    {
        $this->alert('warning', 'Are you sure?', [
            'position' => 'center',
            'toast' => false,
            'timer' => '',
            'text' => 'Delete the supplemental budget?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteSupplemental',
            'showCancelButton' => true,
            'confirmButtonText' => 'Delete',
        ]);
    }

    public function deleteSupplemental()
    {
        $scbaaSupplemental = $this->getScbaaSupplemental();
        if ($scbaaSupplemental) {
            DB::transaction(function () use ($scbaaSupplemental) {
                $scbaaSupplementalAmounts = $scbaaSupplemental->scbaaSupplementalAmounts;
                foreach ($scbaaSupplementalAmounts as $scbaaSupplementalAmount) {
                    if ($scbaaSupplementalAmount->amount == 0) {
                        $scbaaSupplementalAmount->delete();
                        continue;
                    }
                    $scbaa = $scbaaSupplementalAmount->scbaa;
                    if ($scbaa->scbaaAmount()->exists()) {
                        $scbaaAmount = $scbaa->scbaaAmount;
                        switch ($scbaaSupplementalAmount->type) {
                            case ScbaaSupplementalAmountType::ADD:
                                $scbaaAmount->final -= $scbaaSupplementalAmount->amount;
                                $scbaaAmount->save();
                                break;
                            case ScbaaSupplementalAmountType::DEDUCT:
                                $scbaaAmount->final += $scbaaSupplementalAmount->amount;
                                $scbaaAmount->save();
                                break;
                        }
                        $scbaaAmount->original_final_difference = $scbaaAmount->original - $scbaaAmount->final;
                        $scbaaAmount->final_actual_amount_difference = $scbaaAmount->final - $scbaaAmount->actual_amount;
                        $scbaaAmount->save();
                        $scbaaSupplementalAmount->delete();
                    }
                }
                $scbaaSupplemental->delete();
            });
        }

        $this->emitUp('refreshScbaa');

        $this->alert('success', 'Supplemental Budget', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The supplemental budget was deleted.',
        ]);
    }

    public function cancel()
    {
        $this->editMode = false;
    }

    public function mount($scbaaSupplementalId = null, $editMode = false, $scbaaRootId = null)
    {
        $this->scbaaSupplementalId = $scbaaSupplementalId;
        $scbaaSupplemental = $this->getScbaaSupplemental();
        $this->name = object_get($scbaaSupplemental, 'name');
        $this->editMode = $editMode;
        $this->scbaaRootId = $scbaaRootId;
    }

    public function render()
    {
        $scbaaSupplemental = $this->getScbaaSupplemental();
        return view('livewire.scbaa.scbaa-supplemental-form', compact('scbaaSupplemental'));
    }
}
