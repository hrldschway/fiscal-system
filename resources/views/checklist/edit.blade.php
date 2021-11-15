@extends('../layout/' . $layout)

@section('subhead')
<title>Edit Checklist</title>
@endsection

@section('breadcrumbs')
<a href="{{ route('boards.board', $board->id) }}" class="breadcrumb__label breadcrumb--active">{{ $board->name }}</a>
<i data-feather="chevron-right" class="breadcrumb__icon"></i>
<a href="{{ route('tasks.checklist', [$board->id, $task->id]) }}" class="breadcrumb__label breadcrumb--active">{{ $task->name }}</a>
<i data-feather="chevron-right" class="breadcrumb__icon"></i>
<span class="breadcrumb text-gray-600">Edit</span>
@endsection

@section('subcontent')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('checklists.update',  [$board, $task->id, $checklist->id]) }}"  method="POST">
                    @csrf
                    @method('PUT')

                    <!-- BEGIN: Form Layout -->
                    <div class="grid grid-cols-12 gap-6 mt-5">
                        <div class="intro-y col-span-12 lg:col-span-6">
                            <div class="intro-y box p-5">
                                <div class="flex flex-col sm:flex-row items-center p-5 border-b border-gray-200 dark:border-dark-5">
                                    <h2 class="font-medium text-base mr-auto">
                                        Update Checklist
                                    </h2>
                                </div>

                                @include('checklist._form')

                                <div class="grid justify-items-stretch p-5 mt-2">
                                    <button type="submit" class="button w-24 bg-theme-1 text-white justify-self-end">Update</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- END: Form Layout -->
                </form>
            </div>
        </div>
    </div>
</div>

@endsection