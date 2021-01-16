@extends('../layout/' . $layout)

@section('subhead')
<title>{{ $task->name }}</title>
@endsection

@section('breadcrumbs')
    <a href="{{ route('boards.' . lcfirst(Str::studly($board->name))) }}" class="breadcrumb__label">{{ $board->name }}</a>
    <i data-feather="chevron-right" class="breadcrumb__icon"></i>
    <span class="breadcrumb--active">{{ $task->name }}</span>
@endsection

@section('subcontent')
<div class="grid grid-cols-16 gap-6">
    <div class="col-span-12 xxl:col-span-9 grid grid-cols-12 gap-6">
        <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center mt-8">
            <a href=" {{ route('checklists.create', [$board, $task->id]) }}">
                <button class="button text-white bg-theme-1 shadow-md mr-2">Add New Checklist</button>
            </a>
            <div class="flex items-center sm:ml-auto mt-3 sm:mt-0">
                <button class="button box flex items-center text-gray-700 dark:text-gray-300">
                    <i data-feather="file-text" class="hidden sm:block w-4 h-4 mr-2"></i> Export to Excel
                </button>
                <button class="ml-3 button box flex items-center text-gray-700 dark:text-gray-300">
                    <i data-feather="file-text" class="hidden sm:block w-4 h-4 mr-2"></i> Export to PDF
                </button>
            </div>
        </div>
        <!-- BEGIN: Weekly Top Products -->
        <div class="col-span-12 mt-6">
            <h2 class="intro-y text-xl font-medium mr-auto mt-2">{{ $task->name }}</h2>
            <div class="intro-y overflow-auto lg:overflow-visible mt-8 sm:mt-0">
                <table class="table table-report sm:mt-2">
                    <thead>
                        <tr>
                            <th class="text-center whitespace-no-wrap">Acceptance Criteria</th>
                            <th class="text-center whitespace-no-wrap text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($checklists as $checklist)
                        <tr class="intro-x">
                            <td class="text-center">{{ $checklist->name }}</td>
                            <td class="flex justify-end">
                                    <a href="{{ route('checklists.edit', [$board, $task->id, $checklist->id]) }}">
                                        <i data-feather="edit" class="report-box__icon text-theme-11"></i>
                                    </a>
                                    <form action="{{ route('checklists.destroy', $checklist->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit">
                                            <i data-feather="trash" class="report-box__icon text-theme-11"></i>
                                        </button>
                                    </form>
                                </td>
                        @endforeach
                    </tbody>
                </table>
                @if(method_exists($checklists, 'links'))
                <div class="flex  flex-start"> 
                    {{ $checklists->links() }}
                </div>
                @endif
            </div>
        </div>
        @endsection
