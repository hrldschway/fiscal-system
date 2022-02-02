@extends('../layout/' . $layout)

@section('subhead')
<title>Edit Obligation Request</title>
@endsection

@section('breadcrumbs')
    <a href="{{ route('cards.index') }}" class="breadcrumb_label breadcrumb--active">Overview</a>
    <i data-feather="chevron-right" class="breadcrumb__icon"></i>
    <a href="{{ route('cards.show', [$board->id, $task->id, $card->id]) }}" class="breadcrumb_label breadcrumb--active">Obligation Request Details</a>
    <i data-feather="chevron-right" class="breadcrumb__icon"></i>
    <span class="breadcrumb text-gray-600">Edit</span>
@endsection


@section('subcontent')
    @livewire('cards.edit', ['boardId' => $board->id, $task->id, $card->id], key('edit-card-form-' . $card->id))
@endsection
