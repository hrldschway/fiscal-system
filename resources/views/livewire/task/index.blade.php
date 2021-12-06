<div>
    <div class="grid grid-cols-16 gap-6">
        <div class="col-span-12 xxl:col-span-9 grid grid-cols-12 gap-6">
            <div class="col-span-12 flex justify-between items-center">
                <div class="intro-y flex flex-wrap sm:flex-no-wrap items-center mt-8">
                    @can('tasks_create')
                        <a href=" {{ route('tasks.create') }}">
                            <button class="button text-white bg-theme-1 shadow-md mr-2">Add New Task</button>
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
                <div class="flex justify-start items-center mt-8">
                    <select wire:model.lazy="board" name="board" id="board" class="input rounded-l-md w-56 box border h-10">
                        <option value="All">All</option>
                        @foreach ($boards as $board)
                            <option value="{{ $board->id }}">{{ $board->name }}</option>
                        @endforeach
                    </select>
                    <button class="rounded-r-md text-white bg-theme-1 shadow-md mr-2" style=" padding: 9px">Board</button>
                </div>
            </div>
    
            <!-- BEGIN: Weekly Top Products -->
            <div class="col-span-12 overflow-x-auto mt-6">
                <div class="intro-y mt-8 sm:mt-0">
                    <table class="table table-report sm:mt-2">
                        <thead>
                            <tr>
                                <th class="text-left whitespace-no-wrap">Task</th>
                                <th class="text-left whitespace-no-wrap">Board</th>
                                <th class="text-right whitespace-no-wrap">ACTION</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($tasks as $task)
                            <tr class="intro-x">
                                <td class="text-left whitespace-no-wrap">{{ $task->name }}</td>
                                <td class="text-left whitespace-no-wrap">{{ $task->board->name }}</td>
                                <td class="flex justify-end">
                                    @can('tasks_edit')
                                        <a href="{{ route('tasks.edit', [$task->board->id, $task->id]) }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-theme-11" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </a>
                                    @endcan
                                </td>
                                @endforeach
                        </tbody>
                    </table>
                    @if(method_exists($tasks, 'links'))
                    <div class="flex  flex-start">
                        {{ $tasks->links() }}
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $('#board').on('change', function (e) {
        @this.set('board', e.target.value);
        });
</script>
@endpush
