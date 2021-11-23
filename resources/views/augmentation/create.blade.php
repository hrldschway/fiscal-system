@extends('../layout/' . $layout)

@section('subhead')
    <title>Create Augmentation</title>
@endsection

@section('breadcrumbs')
    <a href="{{ route('augmentations.index') }}" class="breadcrumb_label breadcrumb--active">Overview</a>
    <i data-feather="chevron-right" class="breadcrumb__icon"></i>
    <span class="breadcrumb text-gray-600">Create</span>
@endsection

@section('subcontent')
    @livewire('augmentation.augmentation-form', key('augmentation-form'))
@endsection
