@extends('../layout/' . $layout)

@section('subhead')
    <title>{{ $task->name }} - Checklists</title>
@endsection

@section('breadcrumbs')
<a href="{{ route('boards.board', $board->id) }}" class="breadcrumb__label breadcrumb--active">{{ $board->name }}</a>
<i data-feather="chevron-right" class="breadcrumb__icon"></i>
<span class="breadcrumb text-gray-600">{{ $task->name }}</span>
@endsection

@section('subcontent')
    @livewire('checklist.checklist-index', ['boardId' => $board->id, 'taskId' => $task->id], key('task-' . $task->id . '-checklists-' . $user->id))
@endsection
