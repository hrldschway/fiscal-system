<div>
    <div class="grid grid-cols-16 gap-6">
        <div class="col-span-12 xxl:col-span-9 grid grid-cols-12 gap-6">
            <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center mt-8 justify-between">
                <div class="intro-y flex flex-wrap sm:flex-no-wrap items-center">
                    @can('augmentations_create')
                        <a
                            href="{{ route('augmentations.create', ['augmentationType' => Str::kebab('AppropriationSource')]) }}">
                            <button class="button text-white bg-theme-1 shadow-md mr-2">
                                Add New Appropriation Augmentation
                            </button>
                        </a>

                        <a href="{{ route('augmentations.create', ['augmentationType' => Str::kebab('Allotment')]) }}">
                            <button class="button text-white bg-theme-1 shadow-md mr-2">
                                Add New Allotment Augmentation
                            </button>
                        </a>
                    @endcan
                    <div class="w-full sm:w-auto mt-3 sm:mt-0 sm:ml-auto md:ml-0">
                        <div class="w-56 relative text-gray-700 dark:text-gray-300">
                            <input wire:model="search" type="text" class="input w-56 box pr-10 placeholder-theme-13"
                                placeholder="Search...">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round"
                                class="feather feather-search w-4 h-4 absolute my-auto inset-y-0 mr-3 right-0">
                                <circle cx="11" cy="11" r="8"></circle>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-span-12 flex justify-between items-center mt-5">
                <div class="flex justify-start items-center">
                    <div wire:ignore class="flex justify-start items-center mr-6"
                        style="width: 330px; max-width: 330px">
                        <select wire:model.lazy="responsibilityCenterId" name="responsibilityCenter"
                            id="source_responsibility_center_id" class="input rounded-l-md w-full box border h-10">
                            <option value="All">All</option>
                            @foreach ($responsibilityCenters as $responsibilityCenter)
                                <option value="{{ $responsibilityCenter->id }}">
                                    {{ $responsibilityCenter->code }} - {{ $responsibilityCenter->title }}
                                </option>
                            @endforeach
                        </select>
                        <button class="rounded-r-md text-gray bg-theme-8 shadow-md mr-2 whitespace-no-wrap"
                            style=" padding: 9px">Responsibility Center</button>
                    </div>
                    <div wire:ignore class="flex justify-start items-center" style="width: 330px; max-width: 330px">
                        <select wire:model.lazy="allotmentClass" name="allotmentClass" id="allotment_class_id"
                            class="input rounded-l-md w-full box border h-10">
                            <option value="All">All</option>
                            @foreach ($allotmentClasses as $allotmentClass)
                                <option value="{{ $allotmentClass->id }}">
                                    {{ $allotmentClass->code }} - {{ $allotmentClass->class }}
                                </option>
                            @endforeach
                        </select>
                        <button class="rounded-r-md text-gray bg-theme-8 shadow-md mr-2 whitespace-no-wrap"
                            style=" padding: 9px">
                            Allotment Class
                        </button>
                    </div>
                </div>
                <div class="col-span-12 flex justify-end items-center">
                    <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center justify-end">
                        <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center">
                            <div class="flex justify-start items-center w-full">
                                <input wire:ignore id="dateRange" type="text"
                                    class="input w-full h-10 form-control w-56 block mx-auto">
                                <button wire:click="setDateRange"
                                    class="rounded-r-md text-white bg-theme-1 shadow-md whitespace-no-wrap"
                                    style=" padding: 9px">
                                    Apply Date Range
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- BEGIN: Weekly Top Products -->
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
                                    class="px-3 py-2 border-b-2 border-gray-300 text-left leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                                    DESTINATION CHART OF ACCOUNT
                                </th>
                                <th
                                    class="px-3 py-2 border-b-2 border-gray-300 text-left leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                                    AMOUNT
                                </th>
                                <th
                                    class="px-3 py-2 border-b-2 border-gray-300 text-right text-sm leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                                    ACTION
                                </th>
                            </tr>
                        </thead>
                        @if ($augmentations->isNotEmpty())
                            <tbody>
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
                                                        class="text-theme-1 dark:text-theme-10 truncate">
                                                        {{ $augmentation->destinationChartOfAccount->code }} -
                                                        {{ ucwords($augmentation->destinationChartOfAccount->name) }}
                                                    </a>
                                                @endif
                                            </div>
                                        </td>

                                        <td class="px-3 py-1 border-b border-gray-500">
                                            <div class="text-sm leading-5">
                                                @money($augmentation->amount ?? 0, 'PHP')
                                            </div>
                                        </td>

                                        <td class="px-3 py-1 border-b border-gray-500">
                                            <div class="flex justify-end">
                                                @can('augmentations_show')
                                                    <a href="{{ route('augmentations.show', $augmentation->id) }}"
                                                        class="mr-2">
                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                            class="h-6 w-6 text-theme-11" fill="none"
                                                            viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="1" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="1"
                                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                        </svg>
                                                    </a>
                                                @endcan

                                                @can('augmentations_edit')
                                                    <a href="{{ route('augmentations.edit', $augmentation->id) }}">
                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                            class="h-6 w-6 text-theme-11" fill="none"
                                                            viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="1"
                                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                        </svg>
                                                    </a>
                                                @endcan

                                                @can('augmentations_delete')
                                                    <button
                                                        wire:click="confirmDeleteAugmentation({{ $augmentation->id }})">
                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                            class="h-6 w-6 text-theme-11" fill="none"
                                                            viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="1"
                                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                        </svg>
                                                    </button>
                                                @endcan
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        @endif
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
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            renderAllotmentClassesSelect();
            renderResponsibilityCentersSelect();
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
            @this.set('allotmentClass', e.target.value);
        });

        function renderResponsibilityCentersSelect() {
            $('#source_responsibility_center_id').select2({
                placeholder: 'Select a responsibility center.',
                width: "330px"
            });
        }

        function renderAllotmentClassesSelect() {
            $('#allotment_class_id').select2({
                placeholder: 'Select a allotment class.',
                width: "400px"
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
