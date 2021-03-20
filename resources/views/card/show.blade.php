 @extends('../layout/' . $layout)

@section('subhead')
<title>{{ $task->board->name }}</title>
@endsection

@section('breadcrumbs')
<a class="breadcrumb--active" href="{{ route('boards.board', $task->board->id) }}">{{ $board->name }}</a>
<i data-feather="chevron-right" class="w-5 h-5"></i>
<a class="breadcrumb">{{ $card->payeeable->name }}</a>
@endsection

@section('subcontent')
<div class="grid grid-cols-12 gap-6">
    <div class="col-span-12 lg:col-span-12 xxl:col-span-12 mt-8">
        <div class="intro-y flex items-center h-10">
            <h2 class="text-lg font-medium truncate ml-3">
                {{ $task->name }}
            </h2>
            @if($card->state == App\Enums\CardState::INPROGRESS())
                <div class="ml-auto mr-5 flex">
                    @if($card->state != App\Enums\CardState::SUSPENDED() && $card->state != App\Enums\CardState::APPROVED())
                        <a href="{{ route('cards.suspend', [$task->board, $task->id, $card->id]) }}" class="flex button bg-theme-6 text-white dark:text-theme-10">
                            <i data-feather="x-circle" class="w-5 h-5 mr-2"></i> Suspend
                        </a>
                    @endif
                </div>
            @endif
        </div>
        <!-- BEGIN: File Manager Menu -->
        <div class="intro-y box p-3 mt-6 mr-5">
            <div class="card-title box p-5 flex justify-between">
                <h2 class="text-left font-bold text-lg ">Transaction Details</h2>
                <div class="card-toolbar">
                    <a href="{{ route('medias.show', ['cards', $card->id]) }}">
                        <button class="button text-white bg-theme-1 shadow-md mr-2 flex justify-between">
                            <i data-feather="eye" class="w-5 h-5 mr-1 font-large text-white"></i>
                            View Documents
                        </button>
                    </a>
                </div>
            </div>
            <div class="border-t border-gray-200 mt-5 pt-5">
                <div class="intro-y col-span-12 md:col-span-6 lg:col-span-4">
                    <div class="intro-y col-span-12 md:col-span-6 xl:col-span-4 box">
                        <div class="flex items-center border-b border-gray-200 dark:border-dark-5 px-5 py-4">
                            <div class="mr-auto">
                                <div class="flex px-5 py-2">
                                    <div class="font-medium w-40">Payee:</div>
                                    <div class="font-medium">{{ $card->payeeable->name }}</div>
                                </div>
                                <div class="flex px-5 py-2">
                                    <div class="font-medium w-40">Office:</div>
                                    <div class="font-medium">{{ $card->office }}</div>
                                </div>
                                <div class="flex px-5 py-2">
                                    <div class="font-medium w-40">Responsibility Center:</div>
                                    @if($card->responsibilityCenter)
                                        <div class="font-medium">{{ $card->responsibilityCenter->code }}</div>
                                    @endif
                                </div>
                                <div class="flex px-5 py-2">
                                    <div class="font-medium w-40">Remarks:</div>
                                    <div class="font-medium">{{ $card->remarks }}</div>
                                </div>
                                <div class="flex px-5 py-2">
                                    <div class="font-medium w-40">Transaction Type:</div>
                                    <div class="font-medium">
                                        {{ $card->accountCode->code }} | {{ $card->accountCode->account_group }} | {{ $card->accountCode->major_account_group }}
                                    </div>
                                </div>
                                <div class="flex px-5 py-2">
                                    <div class="font-medium w-40">Amount:</div>
                                    <div class="font-medium">
                                        @money($card->amount ?? 0, 'PHP')
                                    </div>
                                </div>
                                <div class="font-medium mt-5">Running Day: 
                                    <span class="text-red-500">
                                        @if ($card->state == 'Approved')
                                            {{ Carbon\Carbon::parse($card->created_at)->diffInDays(Carbon\Carbon::parse($card->updated_at)) }}
                                            @if (Carbon\Carbon::parse($card->created_at)->diffInDays(Carbon\Carbon::parse($card->updated_at)) == 1)
                                                day
                                            @else
                                                days 
                                            @endif
                                        @else
                                            {{ Carbon\Carbon::parse($card->created_at)->diffInDays(Carbon\Carbon::now()) }}
                                            @if (Carbon\Carbon::parse($card->created_at)->diffInDays(Carbon\Carbon::now()) == 1)
                                                day
                                            @else
                                                days 
                                            @endif
                                        @endif
                                    <span>
                                </div>
                                @foreach ($card->boards as $board)
                                    <div class="font-medium">Board Running Day: 
                                        <span class="text-red-500">
                                            {{ Carbon\Carbon::parse($board->pivot->created_at)->diffInDays(Carbon\Carbon::now()) }}
                                            @if (Carbon\Carbon::parse($board->pivot->created_at)->diffInDays(Carbon\Carbon::now()) == 1)
                                                day
                                            @else
                                                days 
                                            @endif
                                        </span>
                                    </div>
                                @endforeach
                                @foreach ($card->tasks as $task)
                                    <div class="font-medium">Task Running Day: 
                                        <span class="text-red-500">
                                            {{ Carbon\Carbon::parse($task->pivot->created_at)->diffInDays(Carbon\Carbon::now()) }}
                                            @if (Carbon\Carbon::parse($task->pivot->created_at)->diffInDays(Carbon\Carbon::now()) == 1)
                                                day
                                            @else
                                                days 
                                            @endif
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="flex items-left px-5 py-3 border-t border-gray-200 dark:border-dark-5">
                            <div class="intro-x flex mr-2">
                                {{-- <div class="intro-x w-8 h-8 image-fit">
                                    <img alt="Midone Tailwind HTML Admin Template"
                                        class="rounded-full border border-white zoom-in tooltip"
                                        src="https://midone-laravel.left4code.com/dist/images/profile-1.jpg">
                                </div> --}}
                                @if ($card->state == 'Approved')
                                    <div class="flex justify-center items-center">
                                        <span
                                            class="px-2 py-1 rounded-full bg-theme-1 text-white ml-4 text-xs">Approved
                                        </span>
                                    </div>
                                @elseif ($card->state == 'In Progress')
                                    <div class="flex justify-center items-center">
                                        <span
                                            class="px-2 py-1 rounded-full bg-theme-9 text-white ml-4 text-xs">In-progress
                                        </span>
                                    </div>
                                @elseif ($card->state == 'Suspended')
                                    <div class="flex justify-center items-center">
                                        <span
                                            class="px-2 py-1 rounded-full bg-theme-6 text-white ml-4 text-xs">Suspended
                                        </span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="p-5">
                            <div class="text-lg">Checklist:</div>
                            <livewire:complete-checklists :board="$task->board" :task="$task" :card="$card" :checklists="$checklists" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-12 gap-6">
    <div class="col-span-12 lg:col-span-12 xxl:col-span-12 mt-8">
        <div class="intro-y mr-5">
            <div class="box p-2">
                <div class="pos__tabs nav-tabs justify-center flex">
                    <a data-toggle="tab" data-target="#comment" href="javascript:;" class="flex-1 py-2 text-center active">Comments</a>
                    <a data-toggle="tab" data-target="#history" href="javascript:;" class="flex-1 py-2 text-center">Histories</a>
                </div>
            </div>
        </div>
        <div class="tab-content">
            <div class="tab-content__pane active" id="comment">
                @include('card.comment')
            </div>
            <div class="tab-content__pane" id="history">
                @include('card.history')
            </div>
        </div>
    </div>
</div>
@endsection
