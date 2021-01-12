@extends('../layout/' . $layout)

@section('subhead')
<title>Function Program Project</title>
@endsection

@section('subcontent')
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('functionProgramProjects.update', $functionProgramProject->id) }}" method="POST">
                    <div class="intro-y flex items-center mt-8">
                        <h2 class="text-lg font-medium text-gray-700 whitespace-no-wrap">Edit Function Program Project
                            Details</h2>
                    </div>
                    <div class="intro-y box w-3/4 p-5">
                        <div class="intro-y col-span-6 lg:col-span-6">
                            @csrf
                            @method('PUT')
                            @include('functionProgramProject._form')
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
