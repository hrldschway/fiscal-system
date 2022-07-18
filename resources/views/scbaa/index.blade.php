@extends('../layout/' . $layout)

@section('subhead')
    <title>Statement of Comparison of Budget and Actual Amount</title>
@endsection

@section('breadcrumbs')
    <span class="breadcrumb text-gray-600">Overview</span>
@endsection

@section('subcontent')
    @livewire('scbaa.scbaa-index')
@endsection
