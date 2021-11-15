@extends('../layout/' . $layout)

@section('subhead')
    <title>Cancel Card</title>
@endsection

@section('breadcrumbs')
    <a class="breadcrumb--active" href="{{ route('boards.board', $task->board->id) }}">{{ $board->name }}</a>
    <i data-feather="chevron-right" class="w-5 h-5"></i>
    <a href="{{ route('tasks.checklist', [$board->id, $task->id]) }}" class="breadcrumb--active">{{ $task->name }}</a>
    <i data-feather="chevron-right" class="w-5 h-5"></i>
    <a href="{{ route('cards.show', [$task->board->id, $task->id, $card->id]) }}" class="breadcrumb--active">{{ $card->payeeable->name }}</a>
    <i data-feather="chevron-right" class="w-5 h-5"></i>
    <a class="breadcrumb text-gray-600">Cancel Card2</a>
@endsection

@section('subcontent')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('cards.cancel', [$board->id, $task->id, $card->id]) }}" method="POST">
                    <div class="intro-y flex items-center mt-8">
                        <h2 class="text-lg font-medium text-gray-700 whitespace-no-wrap">
                            Cancel Card Form
                        </h2>
                    </div>
                    <div class="grid grid-cols-12 gap-6 mt-5">
                        <div class="intro-y col-span-12 lg:col-span-6">
                            @csrf
                            @method('PUT')
                            <div class="intro-y box p-5">
                                <div class="p-5" id="input-state">
                                    <label>Comment</label>
                                    <textarea name="message" value="{{ old('message') }}" class="input w-full bg-gray-200 pl-16 py-6 placeholder-theme-13 mt-2" rows="3" placeholder="Input reason for canceling card."></textarea>
                                    
                                    @error('message')
                                        <div class="text-theme-6">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="text-right mt-5">
                                    <button type="submit" class="button w-24 bg-theme-1 text-white">
                                        Save
                                    </button>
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
