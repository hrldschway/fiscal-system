<?php

namespace App\Http\Livewire\Scbaa;

use App\Models\Scbaa;
use App\Models\ScbaaAmount;
use App\Models\ScbaaSupplemental;
use App\Models\ScbaaSupplementalAmount;
use Livewire\Component;

class ScbaaIndex extends Component
{
    public $search, $isCreateScbaaSupplemental;

    protected function getListeners()
    {
        return [
            'refreshScbaa',
            'closeSupplementalForm'
        ];
    }

    public function refreshScbaa()
    {
        $refresh;
        $this->emitTo('scbaa.scbaa-form', 'refresh');
        $this->emitTo('scbaa.scbaa-edit-form', 'refresh');
    }

    public function closeSupplementalForm()
    {
        $this->isCreateScbaaSupplemental = false;
    }

    public function getScbaaParticulars()
    {
        $scbaas = Scbaa::with('scbaaAmount');
        if ($this->search) {
            $scbaas = $scbaas->where('name', 'LIKE', '%' . $this->search . '%');
        }
        return $scbaas->where('year', getSelectedYear())->paginate();
    }

    public function getScbaaSupplementals()
    {
        return ScbaaSupplemental::where('year', getSelectedYear())->get();
    }

    public function getScbaaSupplementalAmounts(int $scbaaId, int $scbaaSupplementalId)
    {
        $supplementalAmounts = ScbaaSupplementalAmount::select('amount')->where('scbaa_id', $scbaaId)
            ->where('scbaa_supplemental_id', $scbaaSupplementalId)
            ->orderByDesc('type')->get();

        return $supplementalAmounts->isNotEmpty() ? $supplementalAmounts : collect([['amount' => 0], ['amount' => 0]]);
    }

    public function createScbaaSupplemental()
    {
        $this->isCreateScbaaSupplemental = true;
    }

    public function mount()
    {
        $this->isCreateScbaaSupplemental = false;
    }

    public function render()
    {
        $scbaaParticulars = $this->getScbaaParticulars();
        $scbaaSupplementals = $this->getScbaaSupplementals();
        return view('livewire.scbaa.scbaa-index', compact(
            'scbaaParticulars',
            'scbaaSupplementals'
        ));
    }
}
