<div>
    @foreach ($allotmentClasses as $allotmentClass)
        @livewire('reports.allotment-release.chart-of-account-index', [
        'responsibilityCenterId' => $responsibilityCenterId,
        'allotmentClassId' => $allotmentClass->id,
        'startDate' => $startDate, 'endDate' => $endDate
        ], 'allotment-release-chart-of-account-' . $allotmentClass->id . '-'. now())
    @endforeach
</div>
