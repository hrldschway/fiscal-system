@extends('../layout/' . $layout)

@section('subhead')
<title>Appropriation Adjustment Add Fund</title>
@endsection

@section('breadcrumbs')
<a href="{{ route('appropriationAdjustments.index') }}" class="breadcrumb_label breadcrumb--active">Overview</a>
<i data-feather="chevron-right" class="breadcrumb__icon"></i>
<a href="{{ route('appropriationAdjustments.show', $appropriationAdjustment->id) }}" class="breadcrumb_label breadcrumb--active">Details</a>
<i data-feather="chevron-right" class="breadcrumb__icon"></i>
<span class="breadcrumb text-gray-600">Add Fund</span>
@endsection

@section('subcontent')
    @livewire('appropriation-adjustment.add.fund', ['appropriationAdjustmentId' => $appropriationAdjustment->id])
@endsection
