@extends('../layout/' . $layout)

@section('subhead')
    <title>SAAOB Report</title>
@endsection

@section('breadcrumbs')
    <a class="breadcrumb text-gray-600">
        Statement of Appropriation, Allotments, Obligations, and Balances Report
    </a>
@endsection

@section('subcontent')
    @livewire('reports.saaob-index', key('report-saaob-' . object_get(auth()->user(), 'id', 'guest')))
@endsection
