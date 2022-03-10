<div class="grid grid-cols-16 gap-6">
    <div class="col-span-12 xxl:col-span-9 grid grid-cols-12 gap-6">
        <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center mt-8 justify-between">
            <div wire:ignore class="flex justify-start items-center mr-6" style="width: 330px; max-width: 330px">
                <select wire:model.lazy="responsibilityCenterId" name="responsibilityCenter"
                    id="source_responsibility_center_id" class="input rounded-l-md w-full box border h-10">
                </select>
                <button class="rounded-r-md text-gray bg-theme-8 shadow-md mr-2 whitespace-no-wrap"
                    style=" padding: 9px">Responsibility Center</button>
            </div>
            <div wire:ignore class="flex justify-start items-center" style="width: 330px; max-width: 330px">
                <select name="allotmentClass" id="allotment_class_id" class="input rounded-l-md w-full box border h-10">
                    <option value="all">All</option>
                </select>
                <button class="rounded-r-md text-gray bg-theme-8 shadow-md mr-2 whitespace-no-wrap"
                    style=" padding: 9px">Allotment Class</button>
            </div>
            <div class="col-span-12 flex justify-end items-center">
                <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center justify-end">
                    <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center">
                        <div class="flex justify-start items-center w-full">
                            <input wire:ignore id="dateRange" type="text"
                                class="input h-10 form-control w-56 block mx-auto">
                            <button wire:click="setDateRange"
                                class="rounded-r-md text-white bg-theme-1 shadow-md whitespace-no-wrap"
                                style=" padding: 9px">
                                Apply Date Range
                            </button>
                        </div>
                    </div>
                </div>

                <div class="dropdown ml-2">
                    <button class="dropdown-toggle button text-white bg-theme-1 shadow-md" aria-expanded="false">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>

                    <div class="dropdown-box">
                        <div class="dropdown-menu__content box dark:bg-dark-1 p-2">
                            <a href="{{ route('signatories.index') }}" target="_blank"
                                class="flex items-center block p-2 transition duration-300 ease-in-out bg-white dark:bg-dark-1 hover:bg-gray-200 dark:hover:bg-dark-2 rounded-md">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                </svg> Signatory
                            </a>

                            @if ($isPrintable)
                                <a href="{{ route('reports.print.augmentationReport', [
                                    'responsibilityCenter' => $selectedResponsibilityCenter,
                                    'allotmentClass' => $selectedAllotmentClass,
                                    'responsibilityCenterId' => $responsibilityCenterId,
                                    'allotmentClassId' => $allotmentClassId,
                                    'startDate' => $startDate,
                                    'endDate' => $endDate,
                                ]) }}"
                                    class="flex items-center block p-2 transition duration-300 ease-in-out bg-white dark:bg-dark-1 hover:bg-gray-200 dark:hover:bg-dark-2 rounded-md"
                                    target="_blank">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                    </svg> Print
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-span-12 intro-y">
            <div class="bg-white rounded-md overflow-x-auto box pb-3" style="border: 12px solid white">
                <table class="min-w-full">
                    <thead>
                        <tr>
                            <th
                                class="px-3 py-2 border-b-2 border-gray-300 text-left leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                                DATE ENTRY
                            </th>
                            <th
                                class="px-3 py-2 border-b-2 border-gray-300 text-left text-sm leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                                APPROPRIATION SOURCE
                            </th>
                            <th
                                class="px-3 py-2 border-b-2 border-gray-300 text-left leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                                SOURCE RESPONSIBILITY CENTER
                            </th>
                            <th
                                class="px-3 py-2 border-b-2 border-gray-300 text-left text-sm leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                                SOURCE CHART OF ACCOUNT
                            </th>
                            <th
                                class="px-3 py-2 border-b-2 border-gray-300 text-left leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                                DESTINATION RESPONSIBILITY CENTER
                            </th>
                            <th
                                class="px-3 py-2 border-b-2 border-gray-300 text-left text-sm leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                                DESTINATION CHART OF ACCOUNT
                            </th>
                            <th
                                class="px-3 py-2 border-b-2 border-gray-300 text-right text-sm leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                                AMOUNT
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @if ($augmentations->isNotEmpty())
                            @foreach ($augmentations as $augmentation)
                                <tr class="intro-x">
                                    <td class="px-3 py-1 border-b border-gray-500 whitespace-no-wrap">
                                        <div class="text-sm leading-5">
                                            {{ date('F j, Y', strtotime($augmentation->date_entry)) }}
                                        </div>
                                    </td>

                                    <td class="px-3 py-1 border-b border-gray-500">
                                        <div class="text-sm leading-5">
                                            <a href="{{ route('appropriationSources.show', $augmentation->appropriation_source_id) }}"
                                                class="text-blue-600">
                                                {{ $augmentation->AppropriationSource->title }}
                                            </a>
                                        </div>
                                    </td>

                                    <td class="px-3 py-1 border-b border-gray-500">
                                        <div class="text-sm leading-5">
                                            <a href="{{ route('responsibilityCenters.show', $augmentation->sourceResponsibilityCenter->id) }}"
                                                class="text-blue-600">
                                                {{ $augmentation->sourceResponsibilityCenter->code }} -
                                                {{ ucwords($augmentation->sourceResponsibilityCenter->title) }}
                                            </a>
                                        </div>
                                    </td>

                                    <td class="px-3 py-1 border-b border-gray-500">
                                        <div class="text-sm leading-5">
                                            <a href="{{ route('chartOfAccounts.show', $augmentation->sourceChartOfAccount->id) }}"
                                                class="text-blue-600">
                                                {{ $augmentation->sourceChartOfAccount->code }} -
                                                {{ ucwords($augmentation->sourceChartOfAccount->name) }}
                                            </a>
                                        </div>
                                    </td>

                                    <td class="px-3 py-1 border-b border-gray-500">
                                        <div class="text-sm leading-5">
                                            @if ($augmentation->destinationResponsibilityCenter)
                                                <a href="{{ route('responsibilityCenters.show', $augmentation->destinationResponsibilityCenter->id) }}"
                                                    class="text-blue-600">
                                                    {{ $augmentation->destinationResponsibilityCenter->code }} -
                                                    {{ ucwords($augmentation->destinationResponsibilityCenter->title) }}
                                                </a>
                                            @endif
                                        </div>
                                    </td>

                                    <td class="px-3 py-1 border-b border-gray-500">
                                        <div class="text-sm leading-5">
                                            @if ($augmentation->destinationChartOfAccount)
                                                <a href="{{ route('chartOfAccounts.show', $augmentation->destinationChartOfAccount->id) }}"
                                                    class="text-blue-600">
                                                    {{ $augmentation->destinationChartOfAccount->code }} -
                                                    {{ ucwords($augmentation->destinationChartOfAccount->name) }}
                                                </a>
                                            @endif
                                        </div>
                                    </td>

                                    <td class="px-3 py-1 border-b border-gray-500 text-right">
                                        <div class="text-sm leading-5">
                                            @money($augmentation->amount ?? 0, 'PHP')
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>
            </div>
            @if (method_exists($augmentations, 'links'))
                <div class="flex justify-center mt-3">
                    {{ $augmentations->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            renderAllotmentClassesSelect();
            renderResponsibilityCenterSelect();
            renderDateRangeInput();

            window.addEventListener('set-date-range', event => {
                @this.set('dateRange', $('#dateRange').val());
                @this.getDateRange();
            })
        });

        $('#source_responsibility_center_id').on('change', function(e) {
            @this.set('responsibilityCenterId', e.target.value);
        });

        $('#allotment_class_id').on('change', function(e) {
            @this.set('allotmentClassId', e.target.value);
        });

        function renderAllotmentClassesSelect() {
            $('#allotment_class_id').html('').select2({
                placeholder: 'Select a allotment class.',
                width: 'resolve',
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

            const selectedAllotmentClass = $("<option selected='selected'></option>")
                .val("{{ $responsibilityCenterId }}")
                .text("{{ object_get($selectedAllotmentClass, 'class', 'All') }}");
            $("#allotment_class_id").append(selectedAllotmentClass).trigger('change');
        }

        function renderDateRangeInput() {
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

        function renderResponsibilityCenterSelect() {
            $('#source_responsibility_center_id').html('').select2({
                placeholder: 'Select a responsibility center.',
                width: "resolve",
                ajax: {
                    url: "{{ route('reports.responsibilityCentersWithAugmentations') }}",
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

            const selectedResponsibilityCenter = $("<option selected='selected'></option>")
                .val("{{ $responsibilityCenterId }}")
                .text(@this.responsibilityCenterText);
            $("#source_responsibility_center_id").append(selectedResponsibilityCenter).trigger('change');
        }
    </script>
@endpush
