@extends('../layout/' . $layout)

@section('subhead')
    <title>Create {{ Str::title(Str::replace('-', ' ', $augmentationType)) }} Augmentation</title>
@endsection

@section('breadcrumbs')
    <a href="{{ route('augmentations.index') }}" class="breadcrumb_label breadcrumb--active">Overview</a>
    <i data-feather="chevron-right" class="breadcrumb__icon"></i>
    <span class="breadcrumb text-gray-600">Create</span>
@endsection

@section('subcontent')
    @switch($augmentationType)
        @case(App\Enums\AugmentationType::APPROPRIATION)
            @livewire('augmentation.augmentation-form', key('augmentation-form'))
        @break
        @case(App\Enums\AugmentationType::ALLOTMENT)
            @livewire('augmentation.allotment-augmentation-form', key('allotment-augmentation-form'))
        @break
    @endswitch
@endsection
