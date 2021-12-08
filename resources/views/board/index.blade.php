@extends('../layout/' . $layout)

@section('subhead')
<title>Boards</title>
@endsection

@section('breadcrumbs')
<a class="breadcrumb text-gray-600">Boards</a>
@endsection

@section('subcontent')
    @foreach ($boards as $board)
    <div class="mini-report-chart box flex flex-col justify-between px-10 py-5 mt-5 shadow-lg bg-cover" style="height: 15rem; background-image: url({{ asset('dist/images/'.str_replace(' ', '', $board->name).'.jpg') }});">
        <div class="flex flex-row justify-between">
            <div class="flex justify-between flex-col">
                <div class="flex justify-between flex-col">
                    <a href="{{ route('boards.board', $board->id) }}" class="flex justify-self-end font-semibold text-white" style="font-size: 2rem; text-shadow: 2px 2px 3px #292929;">{{ $board->name }} Board</a>
                    <div class="intro-x flex items-left mt-20">
                        @if($board->users->isNotEmpty())
                            @foreach($board->users()->orderBy('name')->take(5)->get() as $user)
                                <div class="intro-x w-8 h-8 image-fit -mr-2">
                                    <a href="{{ route('users.show', $user->id) }}" class="flex justify-self-end">
                                        <img alt="{{ $user->name }} profile photo." class="rounded-full border border-white zoom-in tooltip" title="{{ $user->name }}" src="@if($user->profilePhoto()->first()) {{ Storage::url($user->profilePhoto()->first()->id . '/conversions/thumbnail/' . $user->profilePhoto()->first()->file_name) }} @else  {{ asset('dist/images/blank.png') }}  @endif">
                                    </a>
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>
            <div class="flex justify-between flex-row items-start">
                <div class="flex flex-row mr-10">
                    <div class="text-5xl font-bold leading-8 text-center text-gray-800 mr-1 mt-1">
                        {{ $board->tasks->count() }}
                    </div>
                    <i data-feather="clipboard" class="w-10 h-10 text-green-800 font-bold"></i>
                </div>
                <div class="flex flex-row justify-around items-center">
                    <div class="text-5xl font-bold leading-8 text-center text-gray-800 mr-2">
                        {{ $assignedCards[$board->name] }}
                    </div>
                    <i data-feather="credit-card" class="w-10 h-10 text-pink-800 font-bold"></i>
                </div>
            </div>
        </div>
		{{-- 
			Todo: to pick up later
			@if (isset($assignedCards[$board->name]) &&$assignedCards[$board->name] > 0)
			<div class="w-full">
				<div class="w-full flex justify-between text-md">
					<div class="mr-auto font-semibold text-white" style="text-shadow: 1px 1px 2px #292929">Progress</div>
					<div class="font-bold text-white" style="text-shadow: 1px 1px 2px #292929">{{ number_format($progress[$board->id], 2) }}%</div>
				</div>
				<div class="w-full h-2 mt-1 bg-gray-400 dark:bg-dark-1 rounded-full" style="width: 100%">
					<div class="h-full bg-theme-1 dark:bg-theme-10 rounded-full " style="width: {{number_format($progress[$board->id], 2)}}%"></div>
				</div>
			</div>
		@endif --}}
    </div>
    @endforeach
@endsection