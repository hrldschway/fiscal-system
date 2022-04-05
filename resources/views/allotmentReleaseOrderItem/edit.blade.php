@extends('../layout/' . $layout)

@section('subhead')
    <title>This Release Amount</title>
@endsection

@section('breadcrumbs')
    <a href="{{ route('allotmentReleaseOrders.show', $allotmentReleaseOrder->id) }}"
        class="breadcrumb_label breadcrumb--active">
        Allotment Release Order
    </a>
    <i data-feather="chevron-right" class="breadcrumb__icon"></i>
    <span class="breadcrumb text-gray-600">Edit</span>
@endsection

@section('subcontent')
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <form
                    action="{{ route('allotmentReleaseOrders.updateItem', [$allotmentReleaseOrder->id, $allotmentReleaseOrderItem->id]) }}"
                    method="POST">
                    <div class="card-body">
                        <div class="intro-y flex items-center mt-8">
                            <h2 class="text-lg font-medium text-gray-800 whitespace-no-wrap">
                                This Release Amount Detail
                            </h2>
                        </div>
                        <div class="grid grid-cols-12 gap-6 mt-5">
                            <div class="intro-y col-span-12 lg:col-span-6">
                                @csrf
                                @method('PUT')
                                <div class="intro-y box p-5">
                                    @include('allotmentReleaseOrderItem._form')
                                    <div class="text-right mt-5">
                                        <button type="submit" class="button w-24 bg-theme-1 text-white">Update</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
