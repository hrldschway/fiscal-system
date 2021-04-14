<?php

namespace App\Http\Livewire\ResponsibilityCenter;

use App\Models\ResponsibilityCenter;
use Livewire\Component;

class Index extends Component
{
    protected $paginationTheme = 'tailwind';

    protected $queryString = [
        'search' => ['except' => ''],
    ];

    public $search;

    public function render()
    {
        $responsibilityCenters = ResponsibilityCenter::searchResponsibilityCenters($this->search)
                            ->latest()->paginate(15);

        return view('livewire.responsibility-center.index', compact('responsibilityCenters'));
    }
}
