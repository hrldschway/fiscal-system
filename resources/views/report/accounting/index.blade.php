@extends('../layout/' . $layout)

@section('subhead')
    <title>Accounting Report</title>
@endsection

@section('subcontent')
    @livewire('report.accounting.index')
@endsection
