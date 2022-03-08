<div class="grid grid-cols-16 gap-6">
    <div class="col-span-12 xxl:col-span-9 grid grid-cols-12 gap-6">
        <div class="col-span-12 mt-6">
            <h2 class="intro-y text-xl font-medium mr-auto mt-2">
                {{ $task->name }} - Checklists
            </h2>

            <div class="col-span-12 flex justify-between items-center">
                <div class="flex justify-start items-center mt-8">
                    <div class="intro-y flex flex-wrap sm:flex-no-wrap items-center">
                        <a href="{{ route('checklists.create', [$board->id, $task->id]) }}"
                            class="button text-white bg-theme-1 shadow-md mr-2">
                            Create checklist
                        </a>
                    </div>
                    <div class="w-full sm:w-auto sm:mt-0 sm:ml-auto md:ml-0 ml-5">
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
                <div class="flex justify-start items-center mt-8">
                    <div wire:ignore class="flex justify-start items-center" style="width: 330px; max-width: 330px">
                        <select name="chartOfAccount" id="chart_of_account_id"
                            class="truncate rounded-l-md w-full box border h-10">
                        </select>
                        <span class="rounded-r-md text-gray bg-theme-8 shadow-md mr-2 whitespace-no-wrap" style=" padding: 9px">Chart of Account</span>
                    </div>
                </div>
            </div>

            <div class="col-span-12 mt-6 intro-y">
                <div class="bg-white rounded-md overflow-x-auto box pb-3" style="border: 12px solid white">
                    <table class="min-w-full">
                        <thead>
                            <tr>
                                <th class="px-6 py-2 border-b-2 border-gray-300 text-left leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                                    CODE
                                </th>
                                <th class="px-6 py-2 border-b-2 border-gray-300 text-left text-sm leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                                    DESCRIPTION
                                </th>
                                <th class="px-6 py-2 border-b-2 border-gray-300 text-left text-sm leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                                    CHART OF ACCOUNT
                                </th>
                                <th class="px-6 py-2 border-b-2 border-gray-300 text-left text-sm leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                                    USER
                                </th>
                                <th class="px-6 py-2 border-b-2 border-gray-300 text-right text-sm leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                                    ACTION
                                </th>
                            </tr>
                        </thead>
                        @if ($checklistTasks->isNotEmpty())
                            <tbody>
                                @foreach ($checklistTasks as $checklistTask)
                                    <tr class="intro-x">
                                        <td class="px-6 py-1 border-b border-gray-500 whitespace-no-wrap">
                                            <div class="text-sm leading-5">
                                                {{ $checklistTask->checklist->code }}
                                            </div>
                                        </td>
                    
                                        <td class="px-6 py-1 border-b border-gray-500 whitespace-no-wrap">
                                            <div class="text-sm leading-5">
                                                {{ $checklistTask->checklist->description }}
                                            </div>
                                        </td>
                    
                                        <td class="px-6 py-1 border-b border-gray-500 whitespace-no-wrap">
                                            <div class="text-sm leading-5">
                                                {{ $checklistTask->chartOfAccount->code }}
                                                ({{ $checklistTask->chartOfAccount->name }})
                                            </div>
                                        </td>

                                        <td class="px-6 py-1 border-b border-gray-500 whitespace-no-wrap">
                                            <div class="text-sm leading-5">
                                                {{ $checklistTask->user->name }}
                                            </div>
                                        </td>
                    
                                        <td class="px-6 py-1 border-b border-gray-500">
                                            <div class="flex justify-end">
                                                <div wire:key="delete-checklist-task-{{ $checklistTask->id }}" class="flex justify-end">
                                                    <form wire:submit.prevent="delete({{ $checklistTask->id }})"
                                                        method="POST">
                                                        @csrf
                                                        @method('DELETE')
        
                                                        <button type="submit">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                                                                class="feather feather-trash report-box__icon text-theme-11">
                                                                <polyline points="3 6 5 6 21 6"></polyline>
                                                                <path
                                                                    d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2">
                                                                </path>
                                                            </svg>
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        @endif
                    </table>
                </div>

                @if(method_exists($checklistTasks, 'links'))
                    <div class="flex justify-center mt-3"> 
                        {{ $checklistTasks->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            renderChartOfAccountsSelect();

            $('#chart_of_account_id').on('change', function(e) {
                @this.set('chartOfAccountId', e.target.value);
            });
        });

        function renderChartOfAccountsSelect() {
            $('#chart_of_account_id').select2({
                width: "200px",
                ajax: {
                    url: "{{ route('checklists.getChartOfAccounts') }}",
                    data: function(params) {
                        var query = {
                            search: params.term,
                            page: params.page || 1
                        }

                        return query;
                    },
                    processResults: function(data) {
                        console.log(data.results);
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
    </script>
@endpush
