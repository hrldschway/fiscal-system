@extends('../layout/' . $layout)

@section('subhead')
<title>Report Summary Transactions</title>
@endsection

@section('breadcrumbs')
<span class="breadcrumb text-gray-600">Overview</span>
@endsection

@section('subcontent')
@livewire('cards.report-summary-transaction')
@endsection