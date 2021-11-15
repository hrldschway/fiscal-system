@extends('../layout/' . $layout)

@section('subhead')
<title>Responsibility Center Type</title>
@endsection

@section('breadcrumbs')
<span class="breadcrumb text-gray-600">Overview</span>
@endsection

@section('subcontent')
@livewire('responsibility-center-type.index')
@endsection
