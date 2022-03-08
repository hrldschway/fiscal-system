<div>
    <div class="grid grid-cols-16 gap-6">
        <div class="col-span-12 xxl:col-span-9 grid grid-cols-12 gap-6">
            <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center mt-8 justify-between">
                <div class="intro-y flex flex-wrap sm:flex-no-wrap items-center">
                    @can('signatories_create')
                        <a href="{{ route('signatories.create') }}">
                            <button class="button text-white bg-theme-1 shadow-md mr-2">Add New Signatory</button>
                        </a>
                    @endcan

                    <div class="w-full sm:w-auto mt-3 sm:mt-0 sm:ml-auto md:ml-0">
                        <div class="w-56 relative text-gray-700 dark:text-gray-300">
                            <input wire:model="search" type="text" class="input w-56 box pr-10 placeholder-theme-13" placeholder="Search...">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                                class="feather feather-search w-4 h-4 absolute my-auto inset-y-0 mr-3 right-0">
                                <circle cx="11" cy="11" r="8"></circle>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center justify-end">
                    <div wire:ignore class="flex justify-end items-center" style="width: 330px; max-width: 330px">
                        <select wire:model="selectedReport" name="report" id="report" class="input rounded-l-md w-full box border h-10">
                            <option value="All">All</option>
                            @foreach ($reports as $report)
                                <option value="{{ $report }}">
                                    {{ $report }}
                                </option>
                            @endforeach
                        </select>
                        <button class="rounded-r-md text-gray bg-theme-8 shadow-md mr-2 whitespace-no-wrap" style=" padding: 9px">Report</button>
                    </div>
                </div>
            </div>
            
            <div class="col-span-12 overflow-x-auto mt-6">
                <div class="intro-y mt-8 sm:mt-0">
                    <table class="table table-report sm:mt-2">
                        <thead>
                            <tr>
                                <th class="text-left whitespace-no-wrap">NAME</th>
                                <th class="text-left whitespace-no-wrap">POSITION</th>
                                <th class="text-left whitespace-no-wrap">LABEL</th>
                                <th class="text-left whitespace-no-wrap">REPORT</th>
                                <th class="text-left whitespace-no-wrap">LOCATION</th>
                                <th class="text-right whitespace-no-wrap">ACTION</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($signatories as $signatory)
                                <tr class="intro-x h-auto">
                                    <td class="text-left">{{ $signatory->name }}</td>
                                    <td class="text-left">{{ $signatory->position }}</td>
                                    <td class="text-left">{{ $signatory->label }}</td>
                                    <td class="text-left">{{ $signatory->report }}</td>
                                    <td class="text-left">{{ $signatory->location }}</td>
                                    <td class="text-right">
                                        <div class="flex justify-end">
                                            @can('signatories_edit')
                                                <a href="{{ route('signatories.edit', $signatory->id) }}">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-theme-11" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                    </svg>
                                                </a>
                                            @endcan

                                            @can('signatories_delete')
                                                <div class="ml-2">
                                                    <form action="{{ route('signatories.destroy', $signatory->id) }}" method="POST">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="ml-2">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-theme-11" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                            </svg>
                                                        </button>
                                                    </form>
                                                </div>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    @if(method_exists($signatories, 'links'))
                        <div class="flex  flex-start">
                            {{ $signatories->links() }}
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
            renderReportsSelect();

            $('#report').on('change', function (e) {
                @this.set('selectedReport', e.target.value);
            });
        });

        function renderReportsSelect() {
            $('#report').select2({
                placeholder: 'Select report',
                width: "200px"
            });
        }
    </script>
@endpush