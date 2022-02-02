<div class="grid grid-cols-16 gap-6">
    <div class="col-span-12 grid grid-cols-12 gap-6">
        <div class="col-span-12 grid grid-cols-12 gap-6">
            <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center mt-8 justify-between">
                <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center">
                    <div wire:ignore class="flex justify-end items-center w-full">
                        <select id="responsibility_center_type_id" class="input rounded-l-md w-full box border h-10"
                            name="responsibility_center_type_id"></select>
                        <span class="rounded-r-md text-gray bg-theme-8 shadow-md mr-6 whitespace-no-wrap"
                            style="padding: 9px">
                            Responsibility Center Type
                        </span>
                    </div>
                </div>

                @can('print_saaob_report')
                    <div class="intro-y mt-8 sm:mt-0 flex justify-end">
                        <a href="{{ route('reports.print.lumpSum') }}" target="_blank"
                            class="items-center hidden px-4 py-2 space-x-3 text-gray-600 transition-colors duration-200 
                        transform border rounded-lg lg:flex dark:text-gray-200 dark:border-gray-200 hover:bg-gray-100 
                        dark:hover:bg-gray-700 focus:outline-none">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                                class="feather feather-printer w-4 h-4 mr-2">
                                <polyline points="6 9 6 2 18 2 18 9"></polyline>
                                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2">
                                </path>
                                <rect x="6" y="14" width="12" height="8"></rect>
                            </svg>
                            Print
                        </a>
                    </div>
                @endcan
            </div>

            <div class="col-span-12 overflow-x-auto">
                <div class="intro-y mt-8 sm:mt-0">
                    <table class="table table-report sm:mt-2">
                        <thead>
                            <tr>
                                <th class="text-left">
                                    FUNCTION / PROGRAM PROJECT / ACTIVITY
                                </th>
                                <th class="text-center">
                                    ACCOUNT CODE
                                </th>
                                <th class="text-center">
                                    APPROPRIATION
                                </th>
                                <th class="text-center">
                                    ALLOTMENT
                                </th>
                                <th class="text-center">
                                    OBLIGATIONS
                                </th>
                                <th class="text-center">
                                    APPROPRIATION BALANCE
                                </th>
                                <th class="text-center">
                                    ALLOTMENT BALANCE
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($responsibilityCenterType)
                                @foreach ($responsibilityCenterType->responsibilityCenters as $responsibilityCenter)
                                    <tr>
                                        <td class="text-left">
                                            <div class="grid grid-flow-row auto-rows-max">
                                                <div class="font-bold uppercase">
                                                    {{ object_get($responsibilityCenterType, 'name', null) }}
                                                </div>
                                                <div class="font-bold">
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
                                            <td class="text-left w-1/2">
                                                <div class="grid grid-flow-row auto-rows-max">
                                                    <div class="font-bold italic uppercase">
                                                        {{ object_get($allotmentClass, 'class', null) }}
                                                    </div>
                                                    @foreach ($chartOfAccounts as $chartOfAccount)
                                                        <div>{{ object_get($chartOfAccount, 'name', null) }}</div>
                                                    @endforeach
                                                    <div class="italic uppercase">
                                                        Total {{ object_get($allotmentClass, 'class', null) }}
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <div class="grid grid-flow-row auto-rows-max">
                                                    <div>&nbsp;</div>
                                                    @php $totalAppropriation = 0; @endphp
                                                    @foreach ($chartOfAccounts as $chartOfAccount)
                                                        <div>
                                                            {{ object_get($chartOfAccount, 'code', null) }}
                                                        </div>
                                                    @endforeach
                                                    <div class="grid grid-flow-row auto-rows-max">
                                                        &nbsp;
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <div class="grid grid-flow-row auto-rows-max">
                                                    <div>&nbsp;</div>
                                                    @php $totalAppropriation = 0; @endphp
                                                    @foreach ($chartOfAccounts as $chartOfAccount)
                                                        @php
                                                            $totalAppropriation += object_get($chartOfAccount->saaobReport, 'appropriation', 0);
                                                        @endphp
                                                        <div>@money(object_get($chartOfAccount->saaobReport,
                                                            'appropriation', 0), 'PHP')</div>
                                                    @endforeach
                                                    <div class="grid grid-flow-row auto-rows-max">
                                                        @money($totalAppropriation, 'PHP')
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <div class="grid grid-flow-row auto-rows-max">
                                                    <div>&nbsp;</div>
                                                    @php $totalAllotment = 0; @endphp
                                                    @foreach ($chartOfAccounts as $chartOfAccount)
                                                        @php
                                                            $totalAllotment += object_get($chartOfAccount->saaobReport, 'allotment', 0);
                                                        @endphp
                                                        <div>@money(object_get($chartOfAccount->saaobReport,
                                                            'allotment', 0), 'PHP')</div>
                                                    @endforeach
                                                    <div class="grid grid-flow-row auto-rows-max">
                                                        @money($totalAllotment, 'PHP')
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <div class="grid grid-flow-row auto-rows-max">
                                                    <div>&nbsp;</div>
                                                    @php $totalObligation = 0; @endphp
                                                    @foreach ($chartOfAccounts as $chartOfAccount)
                                                        @php
                                                            $totalObligation += object_get($chartOfAccount->saaobReport, 'obligations', 0);
                                                        @endphp
                                                        <div>@money(object_get($chartOfAccount->saaobReport,
                                                            'obligations', 0), 'PHP')</div>
                                                    @endforeach
                                                    <div class="grid grid-flow-row auto-rows-max">
                                                        @money($totalObligation, 'PHP')
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <div class="grid grid-flow-row auto-rows-max">
                                                    <div>&nbsp;</div>
                                                    @php $totalAppropriationBalance = 0; @endphp
                                                    @foreach ($chartOfAccounts as $chartOfAccount)
                                                        @php
                                                            $totalAppropriationBalance += object_get($chartOfAccount->saaobReport, 'appropriation_balance', 0);
                                                        @endphp
                                                        <div>
                                                            @money(object_get($chartOfAccount->saaobReport,
                                                            'appropriation_balance', 0), 'PHP')
                                                        </div>
                                                    @endforeach
                                                    <div class="grid grid-flow-row auto-rows-max">
                                                        @money($totalAppropriationBalance, 'PHP')
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <div class="grid grid-flow-row auto-rows-max">
                                                    <div>&nbsp;</div>
                                                    @php $totalAllotmentBalance = 0; @endphp
                                                    @foreach ($chartOfAccounts as $chartOfAccount)
                                                        @php
                                                            $totalAllotmentBalance += object_get($chartOfAccount->saaobReport, 'allotment_balance', 0);
                                                        @endphp
                                                        <div>
                                                            @money(object_get($chartOfAccount->saaobReport,
                                                            'allotment_balance', 0), 'PHP')
                                                        </div>
                                                    @endforeach
                                                    <div class="grid grid-flow-row auto-rows-max">
                                                        @money($totalAllotmentBalance, 'PHP')
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            renderResponsibilityCenterTypeSelect();

            $('#responsibility_center_type_id').on('change', function(e) {
                @this.set('responsibilityCenterTypeId', e.target.value);
            });
        });

        function renderResponsibilityCenterTypeSelect() {
            $('#responsibility_center_type_id').select2({
                placeholder: 'Select a responsibility center type.',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('reports.responsibilityCenterTypes') }}",
                    data: function(params) {
                        var query = {
                            search: params.term,
                            page: params.page || 1
                        }

                        return query;
                    },
                    processResults: function(data) {
                        return {
                            results: data.results,
                            pagination: {
                                more: data.hasMorePages,
                            },
                        };
                    }
                },
            });

            var $newOption = $("<option selected='selected'></option>")
                .val("{{ $responsibilityCenterTypeId }}")
                .text("{{ object_get($responsibilityCenterType, 'name', null) }}");
            $("#responsibility_center_type_id").append($newOption).trigger('change');
        }
    </script>
@endpush
