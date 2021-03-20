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

<div class="intro-y col-span-12 md:col-span-6 xl:col-span-4 box mt-5">
    <div class="flex items-center border-b border-gray-200 dark:border-dark-5 px-5 py-4">
        <div class="w-10 h-10 flex-none image-fit">
            <img class="rounded-full" src="{{ asset('dist/images/profile-1.jpg') }}">
        </div>
        <div class="ml-3 mr-auto">
            <a href="" class="font-medium">
                {{ $card->payeeable->name }} 
                <span class="px-2 py-1 rounded-full bg-theme-@php echo $card->state == "Approved" ? "1" : ""; echo $card->state == "In Progress" ? "9" : ""; echo $card->state == "Suspended" ? "6" : "";  @endphp text-white ml-4 text-xs">{{ $card->state }}</span>
            </a>
            <div class="flex text-gray-600 truncate text-xs mt-1">
                <a class="text-theme-1 dark:text-theme-10 inline-block truncate" href="#">{{ $card->office }}</a> 
                <span class="mx-1">•</span>
                @if($card->responsibilityCenter)
                    <a class="text-theme-1 dark:text-theme-10 inline-block truncate" href="#">{{ $card->responsibilityCenter->code }}</a> 
                    <span class="mx-1">•</span>
                @endif
                {{ $card->created_at }}
            </div>
        </div>
        <div class="dropdown ml-3">
            @if ($card->state !== "Approved")
                <a href="javascript:;" class="dropdown-toggle w-5 h-5 text-gray-500 dark:text-gray-300">
                    <i data-feather="settings" class="w-4 h-4"></i>
                </a>
                {{-- Todo: move to scss --}}
                <div class="dropdown-box" style="width: 250px">
                    <div class="dropdown-box__content box dark:bg-dark-2 p-2">
                        @if ($card->state !== "Suspended")
                            <a href="{{ route('cards.suspend', [$task->board, $task->id, $card->id]) }}" class="flex items-center block p-2 transition duration-300 ease-in-out bg-white dark:bg-dark-1 hover:bg-gray-200 dark:hover:bg-dark-2 rounded-md">
                                <i data-feather="alert-octagon" class="w-4 h-4 mr-2"></i> Suspended
                            </a>
                        @endif
                        @if ($card->state !== "In Progress")
                            <a href="{{ route('cards.inProgress', [$task->board, $task->id, $card->id]) }}" class="flex items-center block p-2 transition duration-300 ease-in-out bg-white dark:bg-dark-1 hover:bg-gray-200 dark:hover:bg-dark-2 rounded-md">
                                <i data-feather="activity" class="w-4 h-4 mr-2"></i> In-Progress
                            </a>
                        @endif
                        
                        @if ($board->tasks->last()->id == $task->id && $board->name != "Mayors Office" && $card->isChecklistCompleted($task))
                            <a href="{{ route('cards.nextBoard', [$task->board, $task->id, $card->id]) }}" class="flex items-center block p-2 transition duration-300 ease-in-out bg-white dark:bg-dark-1 hover:bg-gray-200 dark:hover:bg-dark-2 rounded-md">
                                <i data-feather="mail" class="w-4 h-4 mr-2"></i> 

                                @if ($board->name == "Budget")
                                    Send to Accounting Board
                                @elseif ($board->name == "Accounting")
                                    Send to Treasury Board
                                @elseif ($board->name == "Treasury")
                                    Send to Mayor's Office
                                @endif
                            </a>
                        @endif

                        @if ($card->state !== "Approved" && $board->name == "Mayors Office" && $card->isChecklistCompleted($task))
                            <a href="{{ route('cards.approved', [$task->board, $task->id, $card->id]) }}" class="flex items-center block p-2 transition duration-300 ease-in-out bg-white dark:bg-dark-1 hover:bg-gray-200 dark:hover:bg-dark-2 rounded-md">
                                <i data-feather="thumbs-up" class="w-4 h-4 mr-2"></i> Approved
                            </a>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
    <div class="p-5">
        <table class="table-auto">
            <thead>
                <tr>
                  <th style="width:40%">&nbsp;</th>
                  <th>&nbsp;</th>
                </tr>
              </thead>
            <tbody>
                <tr>
                    <td class="font-medium">Responsibility Center</td>
                    <td>
                        @if($card->responsibilityCenter)
                            {{ $card->responsibilityCenter->code }}
                        @endif
                    </td>
                </tr>
                <tr>
                    <td class="font-medium">Transaction Type</td>
                    <td>{{ $card->accountCode->code }} | {{ $card->accountCode->account_group }} | {{ $card->accountCode->major_account_group }}</td>
                </tr>
                <tr>
                    <td class="font-medium">Amount</td>
                    <td>@money($card->amount ?? 0, 'PHP')</td>
                </tr>
                <tr>
                    <td class="font-medium">Running Day</td>
                    <td>
                        @if ($card->state == 'Approved')
                            {{ Carbon\Carbon::parse($card->created_at)->diffInDays(Carbon\Carbon::parse($card->updated_at)) }}
                            {{ (Carbon\Carbon::parse($card->created_at)->diffInDays(Carbon\Carbon::parse($card->updated_at)) == 1) ? "day":"days" }}
                        @else
                            {{ Carbon\Carbon::parse($card->created_at)->diffInDays(Carbon\Carbon::now()) }}
                            {{ (Carbon\Carbon::parse($card->created_at)->diffInDays(Carbon\Carbon::now()) == 1) ? "day":"days" }}
                        @endif
                    </td>
                </tr>
                <tr>
                    <td class="font-medium">Board Running Day</td>
                    <td>
                        @foreach ($card->boards as $board)
                            {{ Carbon\Carbon::parse($board->pivot->created_at)->diffInDays(Carbon\Carbon::now()) }}
                            {{ (Carbon\Carbon::parse($board->pivot->created_at)->diffInDays(Carbon\Carbon::now()) == 1) ? "day":"days" }}
                        @endforeach
                    </td>
                </tr>
                <tr>
                    <td class="font-medium">Task Running Day</td>
                    <td>
                        @foreach ($card->tasks as $task)
                            {{ Carbon\Carbon::parse($task->pivot->created_at)->diffInDays(Carbon\Carbon::now()) }}
                            {{ (Carbon\Carbon::parse($task->pivot->created_at)->diffInDays(Carbon\Carbon::now()) == 1) ? "day" : "days" }}
                        @endforeach
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="w-full flex justify-center border-t border-gray-200 dark:border-dark-5 mt-2">
        <div class="bg-white dark:bg-dark-3 px-5 -mt-3 text-gray-900"><b>Checklist</b></div>
    </div>
    <div class="clearfix"></div>
    <div class="flex items-center px-5 py-3 border-b border-gray-200 dark:border-dark-5">
        <livewire:complete-checklists :board="$task->board" :task="$task" :card="$card" :checklists="$checklists" />
    </div>

    <div class="flex items-center px-5 py-3 border-t border-gray-200 dark:border-dark-5">
        <div class="intro-x flex mr-3">
            @foreach ($task->users as $user)
                @php
                    $avatar = $user->profilePhoto()->first() ? Storage::url($user->profilePhoto()->first()->id . '/conversions/thumbnail/' . $user->profilePhoto()->first()->file_name) : asset('dist/images/profile-1.jpg');
                @endphp
                <div class="intro-x w-8 h-8 sm:w-10 sm:h-10 image-fit">
                    <img class="rounded-full border border-white zoom-in tooltip" title="{{ $user->name }}" src="{{ $avatar }}">
                </div>
            @endforeach
        </div>
    </div>
</div>

<div class="grid grid-cols-12 gap-6">
    <div class="col-span-12 lg:col-span-12 xxl:col-span-12 mt-8">
        <div class="intro-y mr-5">
            <div class="pos__tabs nav-tabs justify-center flex">
                <a data-toggle="tab" data-target="#comment" href="javascript:;" class="flex-1 py-2 text-center active">Comments</a>
                <a data-toggle="tab" data-target="#history" href="javascript:;" class="flex-1 py-2 text-center">Histories</a>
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
