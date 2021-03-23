@extends('../layout/' . $layout)

@section('subhead')
<title>{{ $task->board->name }}</title>
@endsection

@section('breadcrumbs')
<a class="breadcrumb--active" href="{{ route('boards.board', $task->board->id) }}">{{ $board->name }}</a>
<i data-feather="chevron-right" class="w-5 h-5"></i>
<a class="breadcrumb">{{ $card->payeeable->name }}</a>
<i data-feather="chevron-right" class="w-5 h-5"></i>
<a class="breadcrumb">{{ $task->name }}</a>
@endsection

@section('subcontent')

<div class="grid grid-cols-12 gap-6">
    <div class="col-span-12 xxl:col-span-8">
        @include('card.details')
    </div>
    <div class="col-span-12 xxl:col-span-4">
        <div class="xxl:border-l border-theme-5 -mb-10 pb-10">
            @include('card.timeline')
        </div>
    </div>
</div>
@endsection
