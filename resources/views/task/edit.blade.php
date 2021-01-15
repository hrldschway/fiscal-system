@extends('../layout/' . $layout)

@section('subhead')
<title>Task</title>
@endsection

@section('breadcrumbs')
    <a href="{{ route('boards.' . Str::lower($board->name)) }}" class="breadcrumb">{{ $board->name }} Board</a>
    <i data-feather="chevron-right" class="breadcrumb__icon"></i>

    <a class="breadcrumb--active">{{ $task->name }}</a>
@endsection

@section('subcontent')
<div class="intro-y box lg:mt-5 w-1/2">
    <div class="flex items-center p-5 border-b border-gray-200 dark:border-dark-5">
        <h2 class="font-medium text-base mr-auto">Task Information</h2>
    </div>
    <div class="p-5">
        <div>
            <div class="flex">
                <h3 class="my-auto mx-5">Name</h3>
                <input type="text" class="input w-full border h-12" placeholder="Edit Task"
                    value="{{ old('name', $task->name ?? null)}}">
            </div>
            <div class="flex justify-end mt-4">
                <a href="" class="text-theme-6 flex items-center">
                    <i data-feather="trash" class="w-6 h-6 ml-5 mr-2"></i>Delete Task
                </a>
                <div class="flex justify-center ml-auto">
                    <div> 
                        <a href="{{ route('boards.' . Str::lower($board->name)) }}" class="text-white flex items-center border bg-theme-1 text-white p-3 button mr-2">
                            Cancel
                        </a>
                    </div>
                    <button type="button" class="button w-20 bg-theme-1 text-white ml-auto">Update</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
