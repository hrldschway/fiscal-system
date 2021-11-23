@extends('../layout/' . $layout)

@section('subhead')
<title>Create Obligation Request</title>
@endsection

@section('breadcrumbs')
<a href="{{ route('cards.index') }}" class="breadcrumb_label breadcrumb--active">Overview</a>
<i data-feather="chevron-right" class="breadcrumb__icon"></i>
<span class="breadcrumb text-gray-600">Create</span>
@endsection


@section('subcontent')
    @livewire('cards.create', ['boardId' => $board->id], key('create-form'))
@endsection
