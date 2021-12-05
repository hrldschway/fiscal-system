@extends('../layout/' . $layout)

@section('subhead')
<title>Fund Account Item</title>
@endsection

@section('breadcrumbs')
    <a href="{{ route('creditors.index') }}" class="breadcrumb_label breadcrumb--active">Overview</a>
    <i data-feather="chevron-right" class="breadcrumb__icon"></i>
    <a href="{{ route('fundAccounts.show', $fundAccount->id) }}" class="breadcrumb_label breadcrumb--active">Details</a>
    <i data-feather="chevron-right" class="breadcrumb__icon"></i>
    <span class="breadcrumb text-gray-600">Edit Fund Account Item</span>
@endsection

@section('subcontent')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('fundAccountItems.update',  [$fundAccount->id, $fundAccountItem->id]) }}"  method="POST">
                    <div class="intro-y flex items-center mt-8">
                        <h2 class="text-lg font-medium text-gray-800 whitespace-no-wrap">
                            Edit Fund Account Item Details
                        </h2>
                    </div>

                    <div class="grid grid-cols-12 gap-6 mt-5">
                        <div class="intro-y col-span-12 lg:col-span-6">
                            @csrf
                            @method('PUT')
                            
                            <div class="intro-y box p-5">
                                @include('fund_account_item._form')
                                <div class="text-right mt-5">
                                    <button type="submit" class="button w-24 bg-theme-1 text-white">Update</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
