@php
$totalAppropriation = 0;
$totalAllotment = 0;
$totalObligation = 0;
$totalAppropriationBalance = 0;
$totalAllotmentBalance = 0;
@endphp

@php
$responsibilityCenters = $responsibilityCenterType
    ->responsibilityCenters()
    ->when($fundAccountResponsibilityCenterIds !== false, function ($query) use ($fundAccountResponsibilityCenterIds) {
        $query->whereIn('id', $fundAccountResponsibilityCenterIds);
    })
    ->get();
@endphp
@foreach ($responsibilityCenters as $responsibilityCenter)
    <tr>
        <td>
            <div class="font-bold uppercase">
                {{ object_get($responsibilityCenterType, 'name', null) }}
            </div>
        </td>
        <td colspan="6"></td>
    </tr>
    <tr>
        <td class="text-left font-bold">
            <div>
                <div>
                    {{ object_get($responsibilityCenter, 'code', null) }}
                </div>
                <div>
                    {{ object_get($responsibilityCenter, 'title', null) }}
                </div>
            </div>
        </td>
        <td colspan="6"></td>
    </tr>
    @php
        $allotmentClasses = App\Http\Livewire\Report\Saaob\LumpSum::getAllotmentClasses($responsibilityCenter);
    @endphp
    @foreach ($allotmentClasses as $allotmentClassKey => $chartOfAccounts)
        @php $allotmentClass = App\Models\AllotmentClass::find($allotmentClassKey) @endphp
        <tr>
            <td class="border-bottom">
                <div class=" font-bold italic uppercase">
                    {{ object_get($allotmentClass, 'class', null) }}
                </div>
            </td>
            <td colspan="6" class="border-bottom"></td>
            @foreach ($chartOfAccounts as $chartOfAccount)
        <tr class="border-right border-left">
            <td class="border-bottom border-right text-left w-1/2">
                <div class="font-small">{{ object_get($chartOfAccount, 'name', null) }}</div>
            </td>
            <td class="border-bottom border-right text-center">
                <div class="font-small">{{ object_get($chartOfAccount, 'code', null) }}</div>
            </td>
            <td class="border-bottom border-right text-right">
                @php $totalAllotmentClassAppropriation = 0; @endphp
                @php
                    $totalAllotmentClassAppropriation += object_get($chartOfAccount->saaobReport, 'appropriation', 0);
                @endphp
                <div class="font-small">
                    {{ number_format(object_get($chartOfAccount->saaobReport, 'appropriation', 0), 2) }}
                </div>
            </td>
            <td class="border-bottom border-right text-right">
                @php $totalAllotmentClassAllotment = 0; @endphp
                @php
                    $totalAllotmentClassAllotment += object_get($chartOfAccount->saaobReport, 'allotment', 0);
                @endphp
                <div class="font-small">
                    {{ number_format(object_get($chartOfAccount->saaobReport, 'allotment', 0), 2) }}
                </div>
            </td>
            <td class="border-bottom border-right text-right">
                @php $totalAllotmentClassObligation = 0; @endphp
                @php
                    $totalAllotmentClassObligation += object_get($chartOfAccount->saaobReport, 'obligations', 0);
                @endphp
                <div class="font-small">
                    {{ number_format(object_get($chartOfAccount->saaobReport, 'obligations', 0), 2) }}
                </div>
            </td>
            <td class="border-bottom border-right text-right">
                @php $totalAllotmentClassAppropriationBalance = 0; @endphp
                @php
                    $totalAllotmentClassAppropriationBalance += object_get($chartOfAccount->saaobReport, 'appropriation_balance', 0);
                @endphp
                <div class="font-small">
                    {{ number_format(object_get($chartOfAccount->saaobReport, 'appropriation_balance', 0), 2) }}
                </div>
            </td>
            <td class="border-bottom border-right text-right">
                @php $totalAllotmentClassAllotmentBalance = 0; @endphp
                @php
                    $totalAllotmentClassAllotmentBalance += object_get($chartOfAccount->saaobReport, 'allotment_balance', 0);
                @endphp
                <div class="font-small">
                    {{ number_format(object_get($chartOfAccount->saaobReport, 'allotment_balance', 0), 2) }}
                </div>
            </td>
        </tr>
    @endforeach
    <tr>
        <td>
            <div class="font-bold italic uppercase">
                Total {{ object_get($allotmentClass, 'class', null) }}
            </div>
        </td>
        <td></td>
        <td class="text-right">
            @php $totalAllotmentClassAppropriation = 0; @endphp
            @foreach ($chartOfAccounts as $chartOfAccount)
                @php
                    $totalAllotmentClassAppropriation += object_get($chartOfAccount->saaobReport, 'appropriation', 0);
                @endphp
            @endforeach
            <div class="font-small">
                {{ number_format($totalAllotmentClassAppropriation, 2) }}
                @php $totalAppropriation += $totalAllotmentClassAppropriation; @endphp
            </div>
        </td>
        <td class="text-right">
            @php $totalAllotmentClassAllotment = 0; @endphp
            @foreach ($chartOfAccounts as $chartOfAccount)
                @php
                    $totalAllotmentClassAllotment += object_get($chartOfAccount->saaobReport, 'allotment', 0);
                @endphp
            @endforeach
            <div class="font-small">
                {{ number_format($totalAllotmentClassAllotment, 2) }}
                @php $totalAllotment += $totalAllotmentClassAllotment; @endphp
            </div>
        </td>
        <td class="text-right">
            @php $totalAllotmentClassObligation = 0; @endphp
            @foreach ($chartOfAccounts as $chartOfAccount)
                @php
                    $totalAllotmentClassObligation += object_get($chartOfAccount->saaobReport, 'obligations', 0);
                @endphp
            @endforeach
            <div class="font-small">
                {{ number_format($totalAllotmentClassObligation, 2) }}
                @php $totalObligation += $totalAllotmentClassObligation; @endphp
            </div>
        </td>
        <td class="text-right">
            @php $totalAllotmentClassAppropriationBalance = 0; @endphp
            @foreach ($chartOfAccounts as $chartOfAccount)
                @php
                    $totalAllotmentClassAppropriationBalance += object_get($chartOfAccount->saaobReport, 'appropriation_balance', 0);
                @endphp
            @endforeach
            <div class="font-small">
                {{ number_format($totalAllotmentClassAppropriationBalance, 2) }}
                @php $totalAppropriationBalance += $totalAllotmentClassAppropriationBalance; @endphp
            </div>
        </td>
        <td class="text-right">
            @php $totalAllotmentClassAllotmentBalance = 0; @endphp
            @foreach ($chartOfAccounts as $chartOfAccount)
                @php
                    $totalAllotmentClassAllotmentBalance += object_get($chartOfAccount->saaobReport, 'allotment_balance', 0);
                @endphp
            @endforeach
            <div class="font-small">
                {{ number_format($totalAllotmentClassAllotmentBalance, 2) }}
                @php $totalAllotmentBalance += $totalAllotmentClassAllotmentBalance; @endphp
            </div>
        </td>
    </tr>
    </tr>
@endforeach
@endforeach
<tr>
    <td class="border-top">
        <div class="font-bold italic uppercase">
            Total {{ object_get($responsibilityCenterType, 'name', null) }}
        </div>
    </td>
    <td class="border-top"></td>
    <td class="border-top text-right">
        <div class="font-small">
            {{ number_format($totalAppropriation, 2) }}
        </div>
    </td>
    <td class="border-top text-right">
        <div class="font-small">
            {{ number_format($totalAllotment, 2) }}
        </div>
    </td>
    <td class="border-top text-right">
        <div class="font-small">
            {{ number_format($totalObligation, 2) }}
        </div>
    </td>
    <td class="border-top text-right">
        <div class="font-small">
            {{ number_format($totalAppropriationBalance, 2) }}
        </div>
    </td>
    <td class="border-top text-right">
        <div class="font-small">
            {{ number_format($totalAllotmentBalance, 2) }}
        </div>
    </td>
</tr>
