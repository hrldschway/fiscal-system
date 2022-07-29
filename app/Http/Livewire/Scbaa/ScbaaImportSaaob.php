<?php

namespace App\Http\Livewire\Scbaa;

use Livewire\Component;

class ScbaaImportSaaob extends Component
{
    public $showImportSaaobForm;

    public function mount()
    {
        $this->showImportSaaobForm = false;
    }

    public function showImportForm()
    {
        $this->showImportSaaobForm = true;
    }

    public function render()
    {
        return view('livewire.scbaa.scbaa-import-saaob');
    }
}
