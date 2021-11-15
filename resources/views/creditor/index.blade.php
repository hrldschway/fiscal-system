@extends('../layout/' . $layout)

@section('subhead')
<title>Creditor</title>
@endsection

@section('breadcrumbs')
<span class="breadcrumb text-gray-600">Overview</span>
@endsection

@section('subcontent')
@livewire('creditor.index')
@endsection
