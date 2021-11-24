@extends('../layout/' . $layout)

@section('subhead')
    <title>Obligation Request</title>
@endsection

@section('subcontent')
    @livewire('report.saaob.saaob-index', key('report-saaob-' . auth()->user()->id))
@endsection
