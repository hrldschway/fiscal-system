@extends('../layout/' . $layout)

@section('subhead')
    <title>Appropriation Source Report</title>
@endsection

@section('breadcrumbs')
    <span class="breadcrumb text-gray-600">Appropriation Source Report</span>
@endsection

@section('subcontent')
    @livewire('report.appropriation-sources')
@endsection
