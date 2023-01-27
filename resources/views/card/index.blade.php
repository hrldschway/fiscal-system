@extends('../layout/' . $layout)

@section('subhead')
    <title>
        Obligation Request
    </title>
@endsection

@section('breadcrumbs')
    <span class="breadcrumb text-gray-600">
        Overview
    </span>
@endsection

@section('subcontent')
    @livewire('cards.index', ['selectedCardState' => request()->selectedCardState], key('cards-overview'))
@endsection
