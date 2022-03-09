<div>
    <div class="grid grid-cols-16 gap-6">
        <div class="col-span-12 grid grid-cols-12 gap-6">

            <div class="col-span-12 flex justify-between items-center mt-5 overflow-x-auto">
                <div class="w-full sm:w-auto mt-3 sm:mt-0 sm:ml-auto md:ml-0">
                    <div class="w-56 relative text-gray-700 dark:text-gray-300">
                        <input wire:model="search" type="text" class="input w-56 box pr-10 placeholder-theme-13"
                            placeholder="Search...">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                            class="feather feather-search w-4 h-4 absolute my-auto inset-y-0 mr-3 right-0">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                    </div>
                </div>

                <div class="flex justify-between items-center">
                    <div wire:ignore class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center" style="width: 400px; max-width: 400px">
                        <select wire:model.lazy="appropriationSource" name="appropriationSource" id="title"
                            class="input rounded-l-md w-full box border h-10">
                            <option value="All">All</option>
                            @foreach ($titles as $title)
                                <option value="{{ $title }}">{{ $title }}</option>
                            @endforeach
                        </select>
                        <span class="rounded-r-md text-gray bg-theme-8 shadow-md mr-2 whitespace-no-wrap"
                            style=" padding: 9px">
                            Appropriation Source
                        </span>
                    </div>

                    <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center">
                        <div class="flex justify-start items-center w-full">
                            <input wire:ignore id="dateRange" type="text"
                                class="input text-center h-10 form-control w-64 block mx-auto">
                            <button wire:click="setDateRange"
                                class="rounded-r-md text-white bg-theme-1 shadow-md whitespace-no-wrap"
                                style=" padding: 9px">
                                Apply Date Range
                            </button>
                        </div>
                    </div>

                    <div class="dropdown ml-2">
                        <button class="dropdown-toggle button text-white bg-theme-1 shadow-md" aria-expanded="false">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>
        
                        <div class="dropdown-box">
                            <div class="dropdown-menu__content box dark:bg-dark-1 p-2">
                                <a href="{{ route('signatories.index') }}" target="_blank"
                                class="flex items-center block p-2 transition duration-300 ease-in-out bg-white dark:bg-dark-1 hover:bg-gray-200 dark:hover:bg-dark-2 rounded-md">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none" 
                                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                    </svg> Signatory
                                </a>
        
                                @if ($appropriationSources->isNotEmpty())
                                    @can('print_appropriation_sources_report')
                                        <a href="{{ route('reports.print.appropriationSource', [
                                                'appropriationSource' => $appropriationSource,
                                                'startDate' => $startDate,
                                                'endDate' => $endDate
                                            ]) }}" class="flex items-center block p-2 transition duration-300 ease-in-out bg-white dark:bg-dark-1 hover:bg-gray-200 dark:hover:bg-dark-2 rounded-md" target="_blank">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1"fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                            </svg> Print
                                        </a>
                                    @endcan

                                    @can('export_appropriation_sources_report')
                                        <a href="{{ route('reports.export.appropriationSourceExport', [
                                                'appropriationSource' => $appropriationSource,
                                                'startDate' => $startDate,
                                                'endDate' => $endDate
                                            ]) }}" class="flex items-center block p-2 transition duration-300 ease-in-out bg-white dark:bg-dark-1 hover:bg-gray-200 dark:hover:bg-dark-2 rounded-md" target="_blank">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                            </svg> Export
                                        </a>
                                    @endcan
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-span-12">
                <div class="intro-y sm:mt-0">
                    <table class="table table-report sm:mt-2">
                        <thead>
                            <tr>
                                <th class="text-left whitespace-no-wrap">APPROPRIATION SOURCE</th>
                                <th class="text-left whitespace-no-wrap">LEGAL BASIS</th>
                                <th class="text-left whitespace-no-wrap">TOTAL AMOUNT</th>
                                <th class="text-right whitespace-no-wrap">ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($appropriationSources as $appropriationSource)
                                <tr class="intro-x h-auto">
                                    <td class="text-left">{{ $appropriationSource->title }}</td>
                                    <td class="text-left">{{ $appropriationSource->description }}</td>
                                    <td class="text-left">
                                        @money($appropriationSource->getAppropriationAdjustmentAmount(
                                        ['startDate' => $startDate, 'endDate' => $endDate]) ?? 0, 'PHP')
                                    </td>
                                    <td class="text-right">
                                        <div class="flex justify-end">
                                            <a href="{{ route('appropriationSources.show', $appropriationSource->id) }}"
                                                class="mr-2">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-theme-11"
                                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="1" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="1"
                                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                            </a>
                                            <a
                                                href="{{ route('appropriationSources.edit', $appropriationSource->id) }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-theme-11"
                                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="1"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </a>
                                            <form
                                                action="{{ route('appropriationSources.destroy', $appropriationSource->id) }}"
                                                method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="ml-2">
                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                        class="h-6 w-6 text-theme-11" fill="none" viewBox="0 0 24 24"
                                                        stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="1"
                                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                            @endforeach
                        </tbody>
                    </table>
                    @if (method_exists($appropriationSources, 'links'))
                        <div class="flex  flex-start">
                            {{ $appropriationSources->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            renderAppropriationSourcesSelect();
            renderDateRangeInput();

            $('#title').on('change', function(e) {
                @this.set('appropriationSource', e.target.value);
            });

            window.addEventListener('set-date-range', event => {
                @this.set('dateRange', $('#dateRange').val());
                @this.getDateRange();
            })
        });

        function renderAppropriationSourcesSelect() {
            $('#title').select2({
                placeholder: 'Select a appropriation source.',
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
