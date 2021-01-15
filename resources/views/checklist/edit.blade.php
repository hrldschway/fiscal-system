@extends('../layout/' . $layout)

@section('subhead')
<title>Edit Checklist</title>
@endsection

@section('subcontent')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('checklists.update',  [$board, $task->id, $checklist->id]) }}"  method="POST">
                    
                <div class="intro-y flex items-center mt-8">
                    <h2 class="text-lg font-medium text-gray-700 whitespace-no-wrap">Edit Checklist</h2>
                </div>
                <div class="grid grid-cols-12 gap-6 mt-5">
                    <div class="intro-y col-span-12 lg:col-span-6">
                    @csrf
                    @method('PUT')
                    @include('checklist._form')

            <div class="text-right mt-5">
                <div><button type="submit" class="button w-24 bg-theme-1 text-white">Update</button></div>
            </div>

                </div>
            </div>
            </div>
            <!-- END: Content -->
            </div>
            
                </form>
            </div>
        </div>
    </div>
</div>

@endsection