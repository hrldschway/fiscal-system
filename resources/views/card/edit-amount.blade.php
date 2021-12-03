@extends('../layout/' . $layout)

@section('subhead')
<title>Edit Card Amount</title>
@endsection

{{-- @section('breadcrumbs')
<a href="{{ route('allotmentClasses.index') }}" class="breadcrumb_label breadcrumb--active">Overview</a>
<i data-feather="chevron-right" class="breadcrumb__icon"></i>
<span class="breadcrumb text-gray-600">Edit</span>
@endsection --}}

@section('subcontent')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('cards.updateAmount', [$board->id, $task->id, $card->id]) }}" method="POST">
                    <div class="intro-y flex items-center mt-8">
                        <h2 class="text-lg font-medium text-gray-700 whitespace-no-wrap">Edit Card Amount</h2>
                    </div>
                    <div class="grid grid-cols-12 gap-6 mt-5">
                        <div class="intro-y col-span-12 lg:col-span-6">
                            @csrf
                            @method('PUT')
                            <div class="intro-y box p-5">
                                <!-- Amount -->
                                <div class="mt-3">
                                    <label class="text-small text-gray-800">Amount</label>
                                    <input id="amount" type="text" class="input w-full border mt-1 @error('amount') is-invalid @enderror" name="amount" value="{{ old('amount', $card->amount ?? null) }}" placeholder="Enter amount" required autofocus>
                                    @error('amount')
                                        <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
                                    @enderror
                                </div>
                                <!-- Amount -->
                                <div class="text-right mt-5">
                                    <button type="submit" class="button bg-theme-1 text-white">Update Amount</button>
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
