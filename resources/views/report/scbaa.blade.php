@extends('../layout/' . $layout)

@section('subhead')
    <title>State of Comparison of Budget and Actual Amounts</title>
@endsection

@section('breadcrumbs')
    <span class="breadcrumb text-gray-600">State of Comparison of Budget and Actual Amounts</span>
@endsection

@section('subcontent')
@livewire('report.scbaa.index')
@endsection