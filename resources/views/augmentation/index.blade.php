@extends('../layout/' . $layout)

@section('subhead')
    <title>Augmentation</title>
@endsection

@section('breadcrumbs')
    <span class="breadcrumb text-gray-600">Overview</span>
@endsection

@section('subcontent')
    @livewire('augmentation.index')
@endsection
