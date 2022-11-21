<?php

namespace App\Http\Livewire\Scbaa;

use App\Models\Scbaa;
use App\Models\ScbaaRoot;
use App\Models\ScbaaSupplemental;
use App\Models\ScbaaSupplementalAmount;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class ScbaaIndex extends Component
{
    use LivewireAlert;
    use WithPagination;

    public $scbaaRootId, $scbaaRootText, $isOpenScbaaForm;

    public $search, $parentScbaaParticularId, $addScbaaRootChildParticular;

    protected function getListeners()
    {
        return [
            'refreshScbaa',
            'refreshScbaaRoot',
            'refreshScbaaList',
            'closeSupplementalForm',
            'showAddChildParticularForm',
            'addScbaaRootChildParticular'
        ];
    }

    protected function getScbaaRoot()
    {
        return ScbaaRoot::find($this->scbaaRootId);
    }

    protected function getSubScbaaRoots()
    {
        return ScbaaRoot::where('precedent_root_id', $this->scbaaRootId)
            ->whereYear('year', getSelectedYear())->get();
    }

    public function updatedScbaaRootId()
    {
        $this->emitTo('scbaa.scbaa-import-saaob', 'renderImportSaaobScbaaSelect');
        $this->emitTo('scbaa.scbaa-supplemental-form', 'updateScbaaRootId', ['scbaaRootId' => $this->scbaaRootId]);
    }

    public function refreshScbaa()
    {
        $this->refreshScbaaList();
        $this->emitTo('scbaa.scbaa-root-edit-form', 'refresh');
        $this->emitTo('scbaa.scbaa-edit-form', 'refresh');
        $this->emitTo('scbaa.scbaa-form', 'refresh');
    }

    public function refreshScbaaList()
    {
        $refresh;
    }

    public function updateScbaaRootImportId(int $scbaaRootId)
    {
        $this->emitTo('scbaa.scbaa-import-saaob', 'updateScbaaRootId', compact('scbaaRootId'));
    }

    public function refreshScbaaRoot($params)
    {
        $this->scbaaRootId = Arr::get($params, 'scbaaRootId');
        $this->scbaaRootText = Arr::get($params, 'scbaaRootText');
        $this->dispatchBrowserEvent('rerender-scbaa-roots-select');
    }

    public function addScbaaRootChildParticular($params)
    {
        $this->addScbaaRootChildParticular = Arr::get($params, 'addScbaaRootChildParticular', false);
    }

    public function showAddChildParticularForm($params)
    {
        $this->addScbaaRootChildParticular = Arr::get($params, 'addScbaaRootChildParticular', false);
        $this->parentScbaaParticularId = Arr::get($params, 'parentScbaaParticularId');
    }

    public function getScbaaParticulars()
    {
        return Scbaa::select('id')->where('root_id', $this->scbaaRootId)
            ->where('year', getSelectedYear())
            ->orderBy('path')->paginate();
    }

    public function getScbaaSupplementalIds()
    {
        return ScbaaSupplemental::select('id')->where('scbaa_root_id', $this->scbaaRootId)
            ->where('year', getSelectedYear())->pluck('id');
    }

    public function getScbaaSupplementalAmounts(int $scbaaId, int $scbaaSupplementalId)
    {
        $supplementalAmounts = ScbaaSupplementalAmount::select('amount')->where('scbaa_id', $scbaaId)
            ->where('scbaa_supplemental_id', $scbaaSupplementalId)
            ->orderByDesc('type')->get();

        return $supplementalAmounts->isNotEmpty() ? $supplementalAmounts : collect([['amount' => 0], ['amount' => 0]]);
    }

    public function mount()
    {
        $this->addScbaaRootChildParticular = false;
        $scbaaRoot = ScbaaRoot::select('id', 'name')->whereNull('precedent_root_id')->whereYear('year', getSelectedYear())->first();
        $this->scbaaRootId = object_get($scbaaRoot, 'id', null);
        $this->scbaaRootText = object_get($scbaaRoot, 'name', null);
    }

    public function render()
    {
        $scbaaRoot = $this->getScbaaRoot();
        $subScbaaRoots = $this->getSubScbaaRoots();
        $scbaaParticulars = $this->getScbaaParticulars();
        $scbaaSupplementalIds = $this->getScbaaSupplementalIds();
        return view('livewire.scbaa.scbaa-index', compact(
            'scbaaRoot',
            'subScbaaRoots',
            'scbaaParticulars',
            'scbaaSupplementalIds'
        ));
    }
}
