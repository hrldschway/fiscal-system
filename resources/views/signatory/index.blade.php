@extends('../layout/' . $layout)

@section('subhead')
    <title>Signatory</title>
@endsection

@section('breadcrumbs')
    <span class="breadcrumb text-gray-600">Overview</span>
@endsection

@section('subcontent')
    @livewire('signatory.index')
@endsection