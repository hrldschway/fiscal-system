@extends('../layout/' . $layout)

@section('subhead')
<title>Responsibility Center</title>
@endsection

@section('breadcrumbs')
<span class="breadcrumb text-gray-600">Overview</span>
@endsection

@section('subcontent')
@livewire('responsibility-center.index')
@endsection
