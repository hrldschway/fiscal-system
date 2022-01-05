@extends('../layout/' . $layout)

@section('subhead')
<title>Create Appropriation Adjustment</title>
@endsection

@section('breadcrumbs')
<a href="{{ route('appropriationAdjustments.index') }}" class="breadcrumb_label breadcrumb--active">Overview</a>
<i data-feather="chevron-right" class="breadcrumb__icon"></i>
<span class="breadcrumb text-gray-600">Create</span>
@endsection

@section('subcontent')
    @livewire('appropriation-adjustment.form')
@endsection
