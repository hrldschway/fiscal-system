@extends('../layout/' . $layout)

@section('subhead')
    <title>Appropriation Source</title>
@endsection

@section('breadcrumbs')
    <span class="breadcrumb text-gray-600">Overview</span>
@endsection

@section('subcontent')
    @livewire('appropriation-source.index')
@endsection
