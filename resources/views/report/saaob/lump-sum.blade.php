@extends('../layout/' . $layout)

@section('subhead')
    <title>SAAOB Lump Sum Report</title>
@endsection

@section('breadcrumbs')
    <a class="breadcrumb text-gray-600">
        Statement of Appropriation, Allotments, Obligations, and Balances Lump Sum Report
    </a>
@endsection

@section('subcontent')
    @livewire('report.saaob.lump-sum')
@endsection
