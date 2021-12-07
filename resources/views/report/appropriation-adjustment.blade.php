@extends('../layout/' . $layout)

@section('subhead')
    <title>Appropriation Adjustment Report</title>
@endsection

@section('breadcrumbs')
    <span class="breadcrumb text-gray-600">Appropriation Adjustment Report</span>
@endsection

@section('subcontent')
    @livewire('report.appropriation-adjustments')
@endsection