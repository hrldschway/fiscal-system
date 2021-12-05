@extends('../layout/' . $layout)

@section('subhead')
<title>Employee</title>
@endsection

@section('breadcrumbs')
<span class="breadcrumb text-gray-600">Overview</span>
@endsection

@section('subcontent')
@livewire('employee.index')
@endsection
