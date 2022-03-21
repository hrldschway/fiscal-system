@extends('../layout/' . $layout)

@section('subhead')
    <title>Printable Reports - {{ $reportType }}</title>
@endsection

@section('breadcrumbs')
    <span class="breadcrumb text-gray-600">Reports</span>
@endsection

@section('subcontent')
    @livewire('document-history.document-history-index', ['documentHistoryType' => $reportType])
@endsection
