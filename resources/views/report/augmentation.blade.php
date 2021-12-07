@extends('../layout/' . $layout)

@section('subhead')
    <title>Augmentation Report</title>
@endsection

@section('breadcrumbs')
    <span class="breadcrumb text-gray-600">Augmentation Report</span>
@endsection

@section('subcontent')
@livewire('report.augmentations')
@endsection