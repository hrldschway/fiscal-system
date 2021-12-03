@extends('../layout/' . $layout)

@section('subhead')
<title>Employee</title>
@endsection

@section('breadcrumbs')
<a href="{{ route('employees.index') }}" class="breadcrumb_label breadcrumb--active">Overview</a>
<i data-feather="chevron-right" class="breadcrumb__icon"></i>
<span class="breadcrumb text-gray-600">Edit</span>
@endsection

@section('subcontent')
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('employees.update', $employee->id) }}" method="POST">
                    <div class="intro-y flex items-center mt-8">
                        <h2 class="text-lg font-medium text-gray-800 whitespace-no-wrap">Edit Employee Details</h2>
                    </div>
                    <div class="intro-y box w-3/4 p-5 mt-5">
                        <div class="intro-y col-span-6 lg:col-span-6">
                            @csrf
                            @method('PUT')
                            @include('employee._form')
                        </div>
                        <div class="text-right mt-5">
                            <div><button type="submit" class="button w-24 bg-theme-1 text-white">Update</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
