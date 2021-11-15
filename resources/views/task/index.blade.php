@extends('../layout/' . $layout)

@section('subhead')
<title>Task</title>
@endsection

@section('breadcrumbs')
<span class="breadcrumb text-gray-600">Overview</span>
@endsection

@section('subcontent')
@livewire('task.index')
@endsection
