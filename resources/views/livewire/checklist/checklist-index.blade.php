<div>
    <div class="grid grid-cols-16 gap-6">
        <div class="col-span-12 xxl:col-span-9 grid grid-cols-12 gap-6">
            <div class="col-span-12 mt-6">
                

                <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center ">
                    <h2 class="intro-y text-xl font-medium mr-auto mt-2">
                        {{ $task->name }} - Checklists
                    </h2>

                    <div class="flex items-center sm:ml-auto sm:mt-0">
                        <a href="{{ route('tasks.exportChecklist', ['category' => $category, $board->id, $task->id]) }}" class="button box flex items-center text-gray-700 dark:text-gray-300">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            Export
                        </a>
                    </div>
                </div>

                <div class="col-span-12 flex justify-between items-center">
                    <div class="intro-y flex flex-wrap sm:flex-no-wrap items-center mt-8">
                        <a href="{{ route('checklists.create', [$board, $task->id]) }}">
                            <button class="button text-white bg-theme-1 shadow-md mr-2">
                                Create Checklist
                            </button>
                        </a>
                    </div>
                    <div class="flex justify-start items-center mt-8">
                        <select wire:model="category" placeholder="Test" wire:model="category" name="category"
                            id="category" class="input rounded-l w-56 box border h-9">
                            <option value="All">All</option>
                            <option value="using">Using</option>
                            <option value="unused">Unused</option>
                        </select>
                        <button class="rounded-r-md text-white bg-theme-1 shadow-md mr-2 rounded-r p-2 h-9">
                            Category
                        </button>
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

                <div class="intro-y overflow-auto lg:overflow-visible mt-8 sm:mt-0">
                    <table class="table table-report sm:mt-2">
                        <thead>
                            <tr>
                                <th class="text-left whitespace-no-wrap">
                                    Code
                                </th>
                                <th class="text-left whitespace-no-wrap">
                                    Description
                                </th>
                                <th class="text-left whitespace-no-wrap">
                                    Is Used
                                </th>
                                <th class="text-center whitespace-no-wrap text-right">
                                    Action
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($checklists as $checklist)
                                <tr class="intro-x">
                                    <td class="text-left">
                                        {{ $checklist->code }}
                                    </td>
                                    <td class="text-left">
                                        {{ $checklist->description }}
                                    </td>
                                    <td class="text-left">
                                        <input wire:click="useChecklist({{ $checklist->id }})"
                                            class="input input--switch border" type="checkbox" @if ($usedChecklists->containsStrict($checklist->id)) checked @endif>
                                    </td>
                                    <td class="flex justify-end">
                                        <a href="{{ route('checklists.edit', [$board, $task->id, $checklist->id]) }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                                stroke-linecap="round" stroke-linejoin="round"
                                                class="feather feather-edit report-box__icon text-theme-11">
                                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7">
                                                </path>
                                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z">
                                                </path>
                                            </svg>
                                        </a>
                                        <form action="{{ route('checklists.destroy', $checklist->id) }}"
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
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @if (method_exists($checklists, 'links'))
                        <div class="flex justify-center">
                            {{ $checklists->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
