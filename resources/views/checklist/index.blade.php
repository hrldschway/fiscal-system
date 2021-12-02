@extends('../layout/' . $layout)

@section('subhead')
    <title>Checklists</title>
@endsection

@section('breadcrumbs')
    <span class="breadcrumb text-gray-600">Overview</span>
@endsection

@section('subcontent')
    @livewire('checklist.index')
@endsection
