@extends('../layout/' . $layout)

@section('subhead')
    <title>Summary of Allotment Releases</title>
@endsection

@section('breadcrumbs')
<a class="breadcrumb text-gray-600">Allotment Release Report</a>
@endsection

@section('subcontent')
    @livewire('report.summary-of-allotment-releases', key('report-summary-of-allotment-releases-' . auth()->user()->id))
@endsection
