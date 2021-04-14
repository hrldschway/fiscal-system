@extends('../layout/' . $layout)

@section('subhead')
<title>Employee</title>
@endsection

@section('subcontent')
@livewire('employee.index')
@endsection
