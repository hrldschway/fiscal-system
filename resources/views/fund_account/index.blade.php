@extends('../layout/' . $layout)

@section('subhead')
    <title>Fund Accounts</title>
@endsection

@section('subcontent')
    @livewire('fund-account.index')
@endsection
