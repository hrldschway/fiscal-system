<?php

namespace App\Http\Livewire\Scbaa;

use App\Models\Scbaa;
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

    public $search, $parentScbaaParticularId;

    protected function getListeners()
    {
        return [
            'refreshScbaa',
            'refreshScbaaList',
            'closeSupplementalForm',
            'showAddChildParticularForm'
        ];
    }

    public function refreshScbaa()
    {
        $this->refreshScbaaList();
        $this->emitTo('scbaa.scbaa-edit-form', 'refresh');
        $this->emitTo('scbaa.scbaa-form', 'refresh');
    }

    public function refreshScbaaList()
    {
        $refresh;
    }

    public function showAddChildParticularForm($params)
    {
        $this->parentScbaaParticularId = Arr::get($params, 'parentScbaaParticularId');
    }

    public function getScbaaParticulars()
    {
        return Scbaa::select('id')->orderByRaw('getPath(`id`)')
            ->where('year', getSelectedYear())->paginate();
    }

    public function getScbaaSupplementalIds()
    {
        return ScbaaSupplemental::select('id')
            ->where('year', getSelectedYear())->pluck('id');
    }

    public function getScbaaSupplementalAmounts(int $scbaaId, int $scbaaSupplementalId)
    {
        $supplementalAmounts = ScbaaSupplementalAmount::select('amount')->where('scbaa_id', $scbaaId)
            ->where('scbaa_supplemental_id', $scbaaSupplementalId)
            ->orderByDesc('type')->get();

        return $supplementalAmounts->isNotEmpty() ? $supplementalAmounts : collect([['amount' => 0], ['amount' => 0]]);
    }

    public function render()
    {
        $scbaaParticulars = $this->getScbaaParticulars();
        $scbaaSupplementalIds = $this->getScbaaSupplementalIds();
        return view('livewire.scbaa.scbaa-index', compact(
            'scbaaParticulars',
            'scbaaSupplementalIds'
        ));
    }
}
