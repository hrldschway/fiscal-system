<div>
    <div class="grid grid-cols-16 gap-6">
        <div class="col-span-12 xxl:col-span-9 grid grid-cols-12 gap-6">
            <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center mt-8">
                <a href=" {{ route('checklists.create', [$board, $task->id]) }}">
                    <button class="button text-white bg-theme-1 shadow-md mr-2">Add New Checklist</button>
                </a>
            </div>
            <!-- BEGIN: Weekly Top Products -->
            <div class="col-span-12 mt-6">
                <h2 class="intro-y text-xl font-medium mr-auto mt-2">{{ $task->name }}</h2>
                <div class="intro-y overflow-auto lg:overflow-visible mt-8 sm:mt-0">
                    <table class="table table-report sm:mt-2">
                        <thead>
                            <tr>
                                <th class="text-left whitespace-no-wrap">Checklist</th>
                                <th class="text-left whitespace-no-wrap">Is Used</th>
                                <th class="text-center whitespace-no-wrap text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($checklists as $checklist)
                                <tr class="intro-x">
                                    <td class="text-left">{{ $checklist->name }}</td>
                                    <td class="text-left">
                                        <input wire:click="useChecklist({{ $checklist->id }})"
                                            class="input input--switch border" type="checkbox"
                                            @if($usedChecklists->containsStrict($checklist->id)) checked @endif>
                                    </td>
                                    <td class="flex justify-end">
                                        <a href="{{ route('checklists.edit', [$board, $task->id, $checklist->id]) }}">
                                            <i data-feather="edit" class="report-box__icon text-theme-11"></i>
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
                        <div class="flex  flex-start">
                            {{ $checklists->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
