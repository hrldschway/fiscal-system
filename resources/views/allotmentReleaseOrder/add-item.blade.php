@extends('../layout/' . $layout)

@section('subhead')
    <title>Allotment Release Order - Add Items</title>
@endsection

@section('subcontent')
    @livewire('allotment-release-order.allotment-release-order-add-item-form', [
    'allotmentReleaseOrder' => $allotmentReleaseOrder
    ])
@endsection
