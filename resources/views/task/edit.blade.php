@extends('../layout/' . $layout)

@section('subhead')
<title>Task</title>
@endsection

@section('breadcrumbs')
    <a href="{{ route('boards.board', $board->id) }}" class="breadcrumb--active">{{ $board->name }} Board</a>
    <i data-feather="chevron-right" class="breadcrumb__icon"></i>

    <a class="breadcrumb">{{ $task->name }}</a>
@endsection

@section('subcontent')
    <form id="updateTask" method="POST" action="{{ route('tasks.update', [$board->id, $task->id]) }}">
        @csrf
        @method('PUT')
    </form>

    <form id="deleteTask" action="{{ route('tasks.destroy', $task->id) }}" method="POST">
        @csrf
        @method('DELETE')
    </form>
    

        <div class="intro-y box lg:mt-5 w-1/2">
            <div class="flex items-center p-5 border-b border-gray-200 dark:border-dark-5">
                <h2 class="font-medium text-base mr-auto">Task Information</h2>
            </div>
            <div class="p-5">
                <div class="mt-3"> 
                    <label>Name</label>
                    <input form="updateTask" type="text" name="name" class="input w-full border mt-2" placeholder="Name"
                        value="{{ old('name', $task->name ?? null)}}">

                    @error('name')
                        <div class="text-theme-6 mt-2">{{ $message }}</div>
                    @enderror
                </div>
                <div class="flex justify-end mt-4">
                    @if ($task->cards->isEmpty())
                        <button form="deleteTask" type="submit" class="ml-2 text-theme-6 flex items-center">
                            <i data-feather="trash" class="w-6 h-6 ml-5 mr-2"></i>Delete Task
                        </button>
                    @endif
                    <div class="flex justify-center ml-auto">
                        <div> 
                            <a href="{{ route('boards.board', $board->id) }}" class="text-white flex items-center border bg-theme-1 text-white p-3 button mr-2">
                                Cancel
                            </a>
                        </div>
                        <button form="updateTask" type="submit" class="button w-20 bg-theme-1 text-white ml-auto">Update</button>
                    </div>
                </div>
            </div>
        </div>
@endsection
