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
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('appropriationAdjustments.store') }}" method="POST">
                    <div class="intro-y flex items-center mt-8">
                        <h2 class="text-lg font-medium text-gray-700 whitespace-no-wrap">
                            Appropriation Adjustment Create Form
                        </h2>
                    </div>
                    <div class="grid grid-cols-12 gap-6 mt-5">
                        <div class="intro-y col-span-12 lg:col-span-6">
                            @csrf
                            <div class="intro-y box p-5">
                                @include('appropriationAdjustment._form')
                                <div class="text-right mt-5">
                                    <button type="submit" class="button w-24 bg-theme-1 text-white">Create</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </form>
    </div>
</div>
@endsection
