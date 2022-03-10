@extends('../layout/' . $layout)

@section('subhead')
    <title>Summary of Allotment Releases</title>
@endsection

@section('breadcrumbs')
<a class="breadcrumb text-gray-600">Allotment Release Report</a>
@endsection

@section('subcontent')
    @livewire('reports.allotment-release.summary-index', key('allotment-release-summary-index-' . object_get(auth()->user(), 'id', 0)))
@endsection
