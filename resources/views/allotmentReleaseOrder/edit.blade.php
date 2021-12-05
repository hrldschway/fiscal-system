@extends('../layout/' . $layout)

@section('subhead')
    <title>Allotment Release Order - Edit</title>
@endsection

@section('subcontent')
    @livewire('allotment-release-order.allotment-release-order-form', ['allotmentReleaseOrderId' => $allotmentReleaseOrder->id])
@endsection
