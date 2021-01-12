@extends('../layout/' . $layout)

@section('subhead')
<title>Function Program Project</title>
@endsection

@section('subcontent')
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('functionProgramProjects.store') }}" method="POST">
                    <div class="intro-y flex items-center mt-8">
                        <h2 class="text-lg font-medium text-gray-700 whitespace-no-wrap">Function Program Project Create
                            Form</h2>
                    </div>
                    <div class="intro-y box w-3/4 p-5">
                        <div class="intro-y col-span-6 lg:col-span-6">
                            @csrf
                            @include('functionProgramProject._form')
                        </div>
                        <div class="text-right mt-5 mr-10">
                            <div><button type="submit" class="button w-24 bg-theme-1 text-white">Create</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</div>
</div>
</div>

@endsection
