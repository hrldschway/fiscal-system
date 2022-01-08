@extends('../layout/' . $layout)

@section('subhead')
    <title>Create Checklist</title>
@endsection

@section('breadcrumbs')
    <a href="{{ route('boards.board', $board->id) }}" class="breadcrumb__label breadcrumb--active">{{ $board->name }}</a>
    <i data-feather="chevron-right" class="breadcrumb__icon"></i>
    <a href="{{ route('tasks.checklist', [$board->id, $task->id]) }}"
        class="breadcrumb__label breadcrumb--active">{{ $task->name }}</a>
    <i data-feather="chevron-right" class="breadcrumb__icon"></i>
    <span class="breadcrumb text-gray-600">Create</span>
@endsection

@section('subcontent')
    @if (request()->cardId)
        @livewire('cards.attach.checklist',
            ['boardId' => $board->id, 'taskId' => $task->id, 'cardId' => request()->cardId],
            key('attach-checklist-' . auth()->user()->id))
    @else
        @livewire('checklist.form',
        ['boardId' => $board->id, 'taskId' => $task->id],
        key('create-checklist-' . auth()->user()->id))
    @endif
@endsection
