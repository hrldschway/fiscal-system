@extends('../layout/' . $layout)

@section('subhead')
    <title>Allotment Release Order Item Transactions</title>
@endsection

@section('breadcrumbs')
    <a href="{{ route('allotmentReleaseOrders.show', $allotmentReleaseOrder->id) }}"
        class="breadcrumb_label breadcrumb--active">Allotment Release Order</a>
    <i data-feather="chevron-right" class="breadcrumb__icon"></i>
    <span class="breadcrumb text-gray-600">Allotment Release Order Item Transactions</span>
@endsection

@section('subcontent')
    @livewire('allotment-release-order.allotment-release-order-item-transaction',
    ['allotmentReleaseOrderItem' => $allotmentReleaseOrderItem->id],
    key('allotment-release-order-item'))
@endsection
