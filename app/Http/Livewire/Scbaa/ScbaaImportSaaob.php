<?php

namespace App\Http\Livewire\Scbaa;

use App\Enums\ScbaaSupplementalAmountType;
use App\Models\AllotmentClass;
use App\Models\AppropriationSource;
use App\Models\ResponsibilityCenterType;
use App\Models\Scbaa;
use App\Models\ScbaaAmount;
use App\Models\ScbaaSupplemental;
use App\Models\ScbaaSupplementalAmount;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class ScbaaImportSaaob extends Component
{
    use LivewireAlert;

    public $showImportSaaobForm, $rootScbaaParticularId;

    protected function getListeners()
    {
        return [
            'renderImportSaaobScbaaSelect',
            'updateScbaaRootId'
        ];
    }

    protected function generateRootScbaaParticular(Model $model, $rootScbaaParticularId, $responsibilityCenterId = null): int
    {
        $scbaaParticular = Scbaa::firstOrCreate([
            'parent_id' => null,
            'root_id' => $rootScbaaParticularId,
            'depth' => 1,
            'name' => $model->name,
            'year' => getSelectedYear()
        ]);
        $scbaaParticular->save();

        $scbaaParticular->path = Str::padLeft($rootScbaaParticularId, 3, 0) . '-' . Str::padLeft($scbaaParticular->id, 3, 0);
        $scbaaParticular->save();

        $this->generateScbaaAmount($model, $scbaaParticular, $responsibilityCenterId);

        return $scbaaParticular->id;
    }

    protected function generateScbaaParticular(Model $model, $parentScbaaParticularId, $responsibilityCenterId = null): int
    {
        $parentScbaaParticular = Scbaa::find($parentScbaaParticularId);
        $scbaaParticular = Scbaa::firstOrCreate([
            'parent_id' => $parentScbaaParticularId,
            'root_id' => $this->rootScbaaParticularId,
            'depth' => object_get($parentScbaaParticular, 'depth', 0) + 1,
            'name' => $model->name,
            'year' => getSelectedYear()
        ]);
        $scbaaParticular->save();

        $scbaaParticular->path = object_get($parentScbaaParticular, 'path', false)
            ? Str::padLeft($this->rootScbaaParticularId, 3, 0) . '-' . $parentScbaaParticular->path
            . '-' . Str::padLeft($scbaaParticular->id, 3, 0)
            : Str::padLeft($this->rootScbaaParticularId, 3, 0) . '-' . Str::padLeft($scbaaParticular->id, 3, 0);
        $scbaaParticular->save();

        $this->generateScbaaAmount($model, $scbaaParticular, $responsibilityCenterId);

        return $scbaaParticular->id;
    }

    protected function showNoScbaaRootSelectedAlert()
    {
        return $this->alert('error', 'No Scbaa Root Selected', [
            'position' => 'center',
            'timer' => '2000',
            'toast' => false,
            'text' => 'Please select a scbaa root to import saaob.',
        ]);
    }

    protected function generateScbaaAmount(Model $sourceScbaaParticular, Scbaa $scbaaParticular, $responsibilityCenterId = null)
    {
        $scbaaAmount = ScbaaAmount::firstOrCreate([
            'scbaa_id' => $scbaaParticular->id,
        ]);

        if (get_class($sourceScbaaParticular) === AllotmentClass::class) {
            $scbaaAmount->original = $sourceScbaaParticular->getResponsibilityCenterScbaaOriginalAmount($sourceScbaaParticular->id, $responsibilityCenterId);
            $scbaaAmount->final = $sourceScbaaParticular->getResponsibilityCenterScbaaFinalAmount($responsibilityCenterId);
            $scbaaAmount->original_final_difference = $scbaaAmount->original - $scbaaAmount->final;
            $scbaaAmount->save();

            $supplementalAppropriationSources = AppropriationSource::whereYear('created_at', getSelectedYear())->get()->except(1);

            foreach ($supplementalAppropriationSources as $supplementalAppropriationSource) {
                $scbaaSupplemental = ScbaaSupplemental::firstOrCreate([
                    'scbaa_root_id' => $scbaaParticular->root_id,
                    'name' => $supplementalAppropriationSource->title,
                    'year' => getSelectedYear()
                ]);

                $scbaaSupplemental->save();

                $appropriationSupplementalAmount = $sourceScbaaParticular->getResponsibilityCenterSupplementalAmount($responsibilityCenterId, $supplementalAppropriationSource->id);

                if ($appropriationSupplementalAmount) {
                    $scbaaSupplementalAmount = ScbaaSupplementalAmount::firstOrCreate([
                        'scbaa_id' => $scbaaParticular->id,
                        'scbaa_supplemental_id' => $scbaaSupplemental->id,
                        'type' => ScbaaSupplementalAmountType::ADD,
                        'amount' => $appropriationSupplementalAmount,
                    ]);

                    $scbaaSupplementalAmount->save();
                }
            }
        }
    }

    public function updateScbaaRootId($params)
    {
        $this->rootScbaaParticularId = Arr::get($params, 'scbaaRootId');
    }

    public function renderImportSaaobScbaaSelect()
    {
        $this->dispatchBrowserEvent('render-import-saaob-scbaa-root-select');
    }

    public function mount()
    {
        $this->showImportSaaobForm = false;
    }

    public function showImportForm()
    {
        $this->showImportSaaobForm = true;
        $this->dispatchBrowserEvent('render-import-saaob-scbaa-root-select');
    }

    public function import()
    {
        if (!$this->rootScbaaParticularId) {
            return $this->showNoScbaaRootSelectedAlert();
        }

        DB::transaction(function () {
            $responsibilityCenterTypes = ResponsibilityCenterType::select('id', 'name')->get();
            foreach ($responsibilityCenterTypes as $responsibilityCenterType) {
                $responsibilityCenterTypeScbaaParticularId = $this->generateRootScbaaParticular($responsibilityCenterType, $this->rootScbaaParticularId);
                $responsibilityCenters = $responsibilityCenterType->responsibilityCenters()->select('id', 'title as name')->get();
                foreach ($responsibilityCenters as $responsibilityCenter) {
                    $responsibilityCenterScbaaParticularId = $this->generateScbaaParticular($responsibilityCenter, $responsibilityCenterTypeScbaaParticularId);
                    $allotmentClasses = AllotmentClass::select('id', 'class as name')->whereIn('id', $responsibilityCenter->allotment_class_ids)->get();
                    foreach ($allotmentClasses as $allotmentClass) {
                        $this->generateScbaaParticular($allotmentClass, $responsibilityCenterScbaaParticularId, $responsibilityCenter->id);
                    }
                }
            }
        });

        $this->emitUp('refreshScbaa');
    }

    public function cancel()
    {
        $this->showImportSaaobForm = false;
    }

    public function render()
    {
        return view('livewire.scbaa.scbaa-import-saaob');
    }
}
