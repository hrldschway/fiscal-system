@extends('../layout/' . $layout)

@section('subhead')
<title>Revision</title>
@endsection

@section('breadcrumbs')
<span class="breadcrumb text-gray-600">Overview</span>
@endsection

@section('subcontent')
@livewire('revision.index')
@endsection