<?php

namespace App\Http\Livewire\Scbaa;

use App\Models\ScbaaRoot;
use Livewire\Component;

class ScbaaRootEditForm extends Component
{
    public $scbaaRootId, $isUpdate, $scbaaSupplementalCount, $isSubScbaaRoot;

    public $name;

    protected function rules()
    {
        return [
            'name' => ['required', 'unique:scbaa_roots,name,' . $this->scbaaRootId]
        ];
    }

    protected function getListeners()
    {
        return [
            'refresh'
        ];
    }

    protected function getScbaaRoot(): ScbaaRoot
    {
        return ScbaaRoot::find($this->scbaaRootId);
    }

    protected function getScbaaRootSupplementalCount(): float
    {
        $scbaaRoot = $this->getScbaaRoot();
        if ($scbaaRoot) {
            return $scbaaRoot->scbaaSupplementals()->selectRaw('count(*) as count')->pluck('count')->first();
        }
        return 0;
    }

    public function editParticular()
    {
        $this->isUpdate = true;
        $this->resetErrorBag();
    }

    public function save()
    {
        $this->validate();

        $scbaaRoot = $this->getScbaaRoot();
        $scbaaRoot->name = $this->name;
        $scbaaRoot->save();
        $refresh;

        $this->isUpdate = false;
        $this->emitUp('refreshScbaaList');
    }

    public function addChildParticular()
    {
        $this->emitTo('scbaa.scbaa-index', 'addScbaaRootChildParticular', ['addScbaaRootChildParticular' => true]);
    }

    public function refresh()
    {
        $this->scbaaSupplementalCount = $this->getScbaaRootSupplementalCount();
    }

    public function cancel()
    {
        $this->refresh();
        $this->isUpdate = false;
    }

    public function mount($scbaaRootId, $isSubScbaaRoot = false)
    {
        $this->scbaaRootId = $scbaaRootId;
        $this->isSubScbaaRoot = $isSubScbaaRoot;
        $this->isUpdate = false;
        $this->name = object_get($this->getScbaaRoot(), 'name');
    }

    public function render()
    {
        $scbaaRoot = $this->getScbaaRoot();
        $this->scbaaSupplementalCount = $this->getScbaaRootSupplementalCount();
        return view('livewire.scbaa.scbaa-root-edit-form', compact('scbaaRoot'));
    }
}
