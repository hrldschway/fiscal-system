<div>
    <div class="grid grid-cols-16 gap-6">
        <div class="col-span-12 xxl:col-span-9 grid grid-cols-12 gap-6">
            <div class="col-span-12 xxl:col-span-9 grid grid-cols-12 gap-6">
                <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center mt-8 justify-end">
                    <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center">
                        <div wire:ignore class="flex justify-end items-center w-full">
                            <select id="responsibilityCenterId" class="input rounded-l-md box border h-10"
                                name="responsibility_center_id"></select>
                            <span class="rounded-r-md text-white bg-theme-1 shadow-md mr-1 whitespace-no-wrap"
                                style="padding: 9px">
                                Responsibility Center
                            </span>
                        </div>
                        <div wire:ignore class="flex justify-end items-center w-full">
                            <select class="input rounded-l-md w-full box border h-10" id="allotmentClassId"
                                name="allotment_class_id">
                                <option value="">All</option>
                            </select>
                            <span class="rounded-r-md text-white bg-theme-1 shadow-md whitespace-no-wrap"
                                style=" padding: 9px">
                                Allotment Class
                            </span>
                        </div>
                    </div>
                </div>
                <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center justify-end">
                    <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center">
                        <div class="flex justify-start items-center w-full">
                            <input wire:ignore id="dateRange" type="text" class="input w-full h-10 form-control w-56 block mx-auto">
                            <button wire:click="setDateRange" class="rounded-r-md text-white bg-theme-1 shadow-md whitespace-no-wrap"
                                style=" padding: 9px">
                                Apply Date Range
                            </button>
                        </div>
                    </div>
                </div>
                <div class="col-span-12 mt-6">
                    <div class="intro-y overflow-auto lg:overflow-visible mt-8 sm:mt-0">
                        @if ($responsibilityCenter)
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
                                    <tr>
                                        <td class="text-left">
                                            <div class="grid grid-flow-row auto-rows-max">
                                                <div class="font-bold">
                                                    {{ Str::upper(object_get($responsibilityCenter->responsibilityCenterType, 'name', null)) }}
                                                </div>
                                                <div class="font-bold">
                                                    {{ $responsibilityCenter->code }}
                                                </div>
                                                <div>
                                                    {{ $responsibilityCenter->title }}
                                                </div>
                                            </div>
                                        </td>
                                        <td colspan="6"></td>
                                    </tr>

                                    @foreach ($allotmentClasses as $allotmentClassKey => $chartOfAccounts)
                                        @php $allotmentClass = App\Models\AllotmentClass::find($allotmentClassKey) @endphp
                                        <tr>
                                            <td class="text-left w-1/2">
                                                <div class="grid grid-flow-row auto-rows-max">
                                                    <div class="font-bold italic">
                                                        {{ Str::upper($allotmentClass->class) }}
                                                    </div>
                                                    @foreach ($chartOfAccounts as $chartOfAccount)
                                                        <div>{{ $chartOfAccount->name }}</div>
                                                    @endforeach
                                                    <div class="italic uppercase">Total {{ $allotmentClass->class }}
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <div class="grid grid-flow-row auto-rows-max">
                                                    <div></div>
                                                    @foreach ($chartOfAccounts as $chartOfAccount)
                                                        <div>{{ $chartOfAccount->code }}</div>
                                                    @endforeach
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <div class="grid grid-flow-row auto-rows-max">
                                                    <div>&nbsp;</div>
                                                    @php $responsibilityCenterTotalAppropriationAmount = [] @endphp
                                                    @foreach ($chartOfAccounts as $chartOfAccount)
                                                        @php
                                                            $appropriationAmount = $chartOfAccount->getResponsibilityCenterTotalAppropriationAmount($responsibilityCenter->id, ['startDate' => $startDate, 'endDate' => $endDate]);
                                                            array_push($responsibilityCenterTotalAppropriationAmount, $appropriationAmount);
                                                        @endphp
                                                        <div>
                                                            ₱{{ number_format($appropriationAmount, 2) }}
                                                        </div>
                                                    @endforeach
                                                    <div>
                                                        ₱{{ number_format(array_sum($responsibilityCenterTotalAppropriationAmount), 2) }}
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <div class="grid grid-flow-row auto-rows-max">
                                                    <div>&nbsp;</div>
                                                    @php $responsibilityCenterTotalAllotmentAmount = [] @endphp
                                                    @foreach ($chartOfAccounts as $chartOfAccount)
                                                        @php
                                                            $allotmentAmount = $chartOfAccount->getResponsibilityCenterTotalAllotmentAmount($responsibilityCenter->id, ['startDate' => $startDate, 'endDate' => $endDate]);
                                                            array_push($responsibilityCenterTotalAllotmentAmount, $allotmentAmount);
                                                        @endphp
                                                        <div>
                                                            ₱{{ number_format($allotmentAmount, 2) }}
                                                        </div>
                                                    @endforeach
                                                    <div>
                                                        ₱{{ number_format(array_sum($responsibilityCenterTotalAllotmentAmount), 2) }}
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <div class="grid grid-flow-row auto-rows-max">
                                                    <div>&nbsp;</div>
                                                    @php $responsibilityCenterTotalObligationAmount = [] @endphp
                                                    @foreach ($chartOfAccounts as $chartOfAccount)
                                                        @php
                                                            $obligationAmount = $chartOfAccount->getResponsibilityCenterTotalObligationAmount($responsibilityCenter->id, ['startDate' => $startDate, 'endDate' => $endDate]);
                                                            array_push($responsibilityCenterTotalObligationAmount, $obligationAmount);
                                                        @endphp
                                                        <div>
                                                            ₱{{ number_format($obligationAmount, 2) }}
                                                        </div>
                                                    @endforeach
                                                    <div>
                                                        ₱{{ number_format(array_sum($responsibilityCenterTotalObligationAmount), 2) }}
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <div class="grid grid-flow-row auto-rows-max">
                                                    <div>&nbsp;</div>
                                                    @php $responsibilityCenterBalanceAppropriationAmount = [] @endphp
                                                    @foreach ($chartOfAccounts as $chartOfAccount)
                                                        @php
                                                            $balanceAppropriationAmount = $chartOfAccount->getResponsibilityCenterBalanceAppropriationAmount($responsibilityCenter->id, ['startDate' => $startDate, 'endDate' => $endDate]);
                                                            array_push($responsibilityCenterBalanceAppropriationAmount, $balanceAppropriationAmount);
                                                        @endphp
                                                        <div>
                                                            ₱{{ number_format($balanceAppropriationAmount, 2) }}
                                                        </div>
                                                    @endforeach
                                                    <div>
                                                        ₱{{ number_format(array_sum($responsibilityCenterBalanceAppropriationAmount), 2) }}
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <div class="grid grid-flow-row auto-rows-max">
                                                    <div>&nbsp;</div>
                                                    @php $responsibilityCenterBalanceAllotmentAmount = [] @endphp
                                                    @foreach ($chartOfAccounts as $chartOfAccount)
                                                        @php
                                                            $balanceAllotmentAmount = $chartOfAccount->getResponsibilityCenterBalanceAllotmentAmount($responsibilityCenter->id, ['startDate' => $startDate, 'endDate' => $endDate]);
                                                            array_push($responsibilityCenterBalanceAllotmentAmount, $balanceAllotmentAmount);
                                                        @endphp
                                                        <div>
                                                            ₱{{ number_format($balanceAllotmentAmount, 2) }}
                                                        </div>
                                                    @endforeach
                                                    <div>
                                                        ₱{{ number_format(array_sum($responsibilityCenterBalanceAllotmentAmount), 2) }}
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            renderResponsibilityCenterSelect();
            renderAllotmentClassSelect();
            renderDateRangeInput();

            $('#responsibilityCenterId').on('change', function(e) {
                @this.set('responsibilityCenterId', e.target.value);
            });

            $('#allotmentClassId').on('change', function(e) {
                @this.set('allotmentClassId', e.target.value);
            });

            window.addEventListener('set-date-range', event => {
                @this.set('dateRange', $('#dateRange').val());
                @this.getDateRange();
                console.log($('#dateRange').val());
            })
        });

        function renderResponsibilityCenterSelect() {
            $('#responsibilityCenterId').select2({
                placeholder: 'Select a responsibility center.',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('reports.responsibilityCenters') }}",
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
        }

        function renderAllotmentClassSelect() {
            $('#allotmentClassId').select2({
                width: '170px',
                dropdownAutoWidth: true,
                ajax: {
                    url: "{{ route('reports.allotmentClasses') }}",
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
        }

        function renderDateRangeInput() {
            console.log(@this.selectedYear);
            const dateRange = $('#dateRange');
            let options = {
                autoApply: true,
                startDate: new Date(@this.selectedYear, 0, 1),
                endDate: new Date(@this.selectedYear, 11, 31),
                minDate: new Date(@this.selectedYear, 0, 1),
                maxDate: new Date(@this.selectedYear, 11, 31),
                singleMode: false,
                numberOfColumns: 2,
                numberOfMonths: 2,
                showWeekNumbers: true,
                format: 'D MMM, YYYY',
                dropdowns: {
                    minYear: @this.selectedYear,
                    maxYear: @this.selectedYear,
                    months: true,
                },
            }

            const dateRangePicker = new Litepicker({
                element: document.getElementById('dateRange'),
                ...options,
            });
        }
    </script>
@endpush
