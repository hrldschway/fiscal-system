<?php

namespace App\Http\Livewire\Scbaa;

use App\Models\ScbaaRoot;
use Illuminate\Support\Facades\DB;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class ScbaaRootForm extends ModalComponent
{
    use LivewireAlert;

    public $subScbaas;

    public $name;

    protected function rules()
    {
        return [
            'name' => ['required', 'unique:scbaa_roots'],
        ];
    }

    public function addSubScbaaRoot()
    {
        $this->subScbaas = $this->subScbaas->push(null);
        $this->dispatchBrowserEvent('new-sub-scbaa-focus-input', ['newSubScbaaKey' => $this->subScbaas->keys()->last()]);
    }

    public function deleteSubScbaa($subScbaaKey)
    {
        $this->subScbaas = $this->subScbaas->forget($subScbaaKey)->values();
    }

    public function save()
    {
        $this->validate();

        DB::transaction(function () {
            $scbaaRoot = new ScbaaRoot([
                'name' => $this->name,
                'year' => getSelectedYear(),
            ]);
            $scbaaRoot->save();

            $this->subScbaas->each(function ($name) use ($scbaaRoot) {
                if (!$name) {
                    return null;
                }
                $subScbaaRoot = new ScbaaRoot([
                    'precedent_root_id' => $scbaaRoot->id,
                    'name' => $name,
                    'year' => getSelectedYear(),
                ]);
                $subScbaaRoot->save();
            });
            $this->closeModal();
            $this->emitTo('scbaa.scbaa-index', 'refreshScbaaRoot', ['scbaaRootId' => $scbaaRoot->id, 'scbaaRootText' => $scbaaRoot->name]);
            $this->emitTo('scbaa.scbaa-import-saaob', 'renderImportSaaobScbaaSelect');
        });

        $this->alert('success', 'SCBAA Root Particular', [
            'position' => 'center',
            'timer' => 2000,
            'toast' => false,
            'text' => 'The scbaa particular root has been created.',
        ]);
    }

    public function mount()
    {
        $this->subScbaas = collect([null]);
    }

    public function render()
    {
        return view('livewire.scbaa.scbaa-root-form');
    }
}
