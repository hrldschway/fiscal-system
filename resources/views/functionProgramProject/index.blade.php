@extends('../layout/' . $layout)

@section('subhead')
<title>Function Program Project</title>
@endsection

@section('breadcrumbs')
<span class="breadcrumb text-gray-600">Overview</span>
@endsection

@section('subcontent')
@livewire('function-program-project.index')
@endsection
