@extends('../layout/' . $layout)

@section('subhead')
<title>Appropriation Adjustment</title>
@endsection

@section('breadcrumbs')
<span class="breadcrumb text-gray-600">Overview</span>
@endsection

@section('subcontent')
@livewire('appropriation-adjustment.index')
@endsection