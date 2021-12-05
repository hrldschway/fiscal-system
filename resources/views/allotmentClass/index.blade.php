@extends('../layout/' . $layout)

@section('subhead')
<title>Allotment Class</title>
@endsection

@section('breadcrumbs')
<span class="breadcrumb text-gray-600">Overview</span>
@endsection

@section('subcontent')
@livewire('allotment-class.index')
@endsection