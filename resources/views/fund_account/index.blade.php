@extends('../layout/' . $layout)

@section('subhead')
    <title>Fund Accounts</title>
@endsection

@section('breadcrumbs')
    <span class="breadcrumb text-gray-600">Overview</span>
@endsection

@section('subcontent')
    @livewire('fund-account.index')
@endsection
