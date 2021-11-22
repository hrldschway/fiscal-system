<?php

namespace App\Http\Livewire\Augmentation;

use App\Models\AppropriationAdjustment;
use App\Models\Augmentation;
use App\Models\ChartOfAccount;
use App\Models\ResponsibilityCenter;
use Livewire\Component;

class AugmentationForm extends Component
{
    public $augmentationId;

    public $sourceResponsibilityCenterId;

    public $sourceFunctionProgramProjectId;

    public $sourceChartOfAccountId;

    public $destinationResponsibilityCenterId;

    public $destinationFunctionProgramProjectId;

    public $destinationChartOfAccountId;

    protected function rules()
    {
        return [
            'sourceResponsibilityCenterId' => ['required'],
            'sourceFunctionProgramProjectId' => ['required'],
            'sourceChartOfAccountId' => ['required'],
            'destinationResponsibilityCenterId' => ['required'],
            'destinationFunctionProgramProjectId' => ['required'],
            'destinationChartOfAccountId' => ['required'],
        ];
    }

    public function getAugmentation()
    {
        return Augmentation::firstOrNew(['id' => $this->augmentationId]);
    }

    public function updated($attribute)
    {
        $this->validateOnly($attribute);
    }

    public function mount($augmentationId = null)
    {
        $this->augmentationId = $augmentationId;
    }

    public function render()
    {
        $augmentation = $this->getAugmentation();

        return view('livewire.augmentation.augmentation-form', compact('augmentation'));
    }
}
