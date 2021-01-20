@extends('../layout/' . $layout)

@section('subhead')
<title>Boards</title>
@endsection

@section('breadcrumbs')
<a class="breadcrumb--active">Boards</a>
@endsection

@section('subcontent')
@foreach ($boards as $board)

<div class="mini-report-chart box flex px-10 py-5 mt-5 flex justify-between hover:bg-gray-400 shadow-lg" style="height: 12rem; background-image:url(../../images/bg-budget.jpg), linear-gradient(to right, #3a7bd5, #3a6073);">
    <div class="flex justify-between flex-col">
        <a href="{{ route('boards.board', $board->id) }}" class="text-5x1 text-white flex justify-self-end hover:text-white"
            style="font-size: 2rem;">{{ $board->name }}</a>
        <div class="flex items-left">
            <div class="intro-x flex">
                @if($board->users->isNotEmpty())
                @foreach($board->users()->orderBy('name')->take(5)->get() as $user)
                <div class="intro-x w-8 h-8 image-fit -mr-2">
                    <a href="{{ route('users.show', $user->id) }}" class="flex justify-self-end">
                        <img alt="{{ $user->name }} profile photo."
                            class="rounded-full border border-white zoom-in tooltip" title="{{ $user->name }}" src="@if($user->profilePhoto()->first()) 
                                    {{ Storage::url($user->profilePhoto()->first()->id . '/conversions/thumbnail/' . $user->profilePhoto()->first()->file_name) }}
                                @else 
                                    {{ asset('dist/images/blank.png') }} 
                                @endif">
                    </a>
                </div>
                @endforeach
                @endif
            </div>
        </div>
    </div>
    <div class="flex justify-between flex-col items-center">
        <div class="flex flex-row justify-around">
            <div class="text-3xl font-bold leading-8 text-center text-white mr-3">{{ $board->tasks->count() }}</div>
            <i data-feather="clipboard" class="w-10 h-10 text-green-500"></i>
        </div>
        <div class="flex flex-row justify-around items-center">
            <div class="text-3xl font-bold leading-8 text-center text-white mr-3">
                {{ $assignedCards[$board->name] }}
            </div>
            <i data-feather="credit-card" class="w-10 h-10 text-pink-500"></i>
        </div>
    </div>
</div>
@endforeach
@endsection
