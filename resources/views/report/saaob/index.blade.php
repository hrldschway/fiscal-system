@extends('../layout/' . $layout)

@section('subhead')
    <title>SAAOB Report</title>
@endsection

@section('subcontent')
    @livewire('report.saaob.saaob-index', key('report-saaob-' . auth()->user()->id))
@endsection
