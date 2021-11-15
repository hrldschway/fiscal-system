@extends('../layout/' . $layout)

@section('subhead')
<title>Fund Account Item</title>
@endsection

@section('subcontent')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('fundAccountItems.update',  [$fundAccount->id, $fundAccountItem->id]) }}"  method="POST">
                    <div class="intro-y flex items-center mt-8">
                        <h2 class="text-lg font-medium text-gray-700 whitespace-no-wrap">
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
