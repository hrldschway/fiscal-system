@extends('../layout/' . $layout)

@section('subhead')
<title>Chart Of Account</title>
@endsection

@section('breadcrumbs')
<span class="breadcrumb text-gray-600">Overview</span>
@endsection

@section('subcontent')
@livewire('chart-of-account.index')
@endsection
