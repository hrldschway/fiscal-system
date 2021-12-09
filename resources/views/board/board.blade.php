@extends('../layout/' . $layout)

@section('subhead')
<title>{{ $board->name }}</title>
@endsection

@section('breadcrumbs')
    <a href="{{ route('boards.index') }}" class="breadcrumb_label breadcrumb--active">Boards</a>
    <i data-feather="chevron-right" class="breadcrumb__icon"></i>
    <span class="breadcrumb text-gray-600">{{ $board->name }} Board</span>
@endsection

@section('subcontent')

<div class="w-full h-full font-sans mt-5">
    @if ($board->department != 'Budget')
        @livewire('cards.incoming-cards.disbursement-voucher', ['boardId' => $board->id], key(now() . '-incoming-cards-' . $board->id))
    @endif

    <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center my-5">
        <h2 class="intro-y text-xl font-medium mr-auto mt-2">{{ $board->name }} Board</h2>
        @can('cards_create')
            @if ($board->department == 'Budget' && $board->tasks->isNotEmpty())
                <a href=" {{ route('cards.create', $board) }}">
                    <button class="button text-white bg-theme-1 shadow-md">Create Obligation Request</button>
                </a>
            @endif
        @endcan
    </div>

    @if ($tasks->isNotEmpty())
        <div class="flex overflow-x-scroll">
            @foreach ($tasks as $task)
                <div class="flex flex-row gap-5 w-1/3 px-4" id="task-{{ $task->id }}">
                    <div class="rounded bg-success-light overflox-y-scroll flex-no-shrink p-2 pb-5 h-auto"
                        style="background:#cfdde7; width:350px;">
                        <div class="border-b border-gray-200 dark:border-dark-5 py-2">
                            <div class="flex justify-between">
                                <span class="text-left font-bold text-md text-gray-700 pl-3">
                                    {{ $task->name }}

                                    @php
                                        $cards = $task->cards()->where('state', '!=', 'Canceled')
                                            ->when($task->board->department == 'Accounting', function ($query) {
                                                $query->where('accounting_received_date', '!=', null);
                                            })->when($task->board->department == 'Treasury', function ($query) {
                                                $query->where('treasury_received_date', '!=', null);
                                            })->get();
                                    @endphp

                                    ({{ $cards->count() }})
                                </span>
                                @can('tasks_edit')
                                    <div class="intro-x dropdown w-8 h-8">
                                        <div class="dropdown-toggle cursor-pointer">
                                            <i data-feather="menu" class="w-6 h-6 mr-2"></i>
                                        </div>
                                        <div class="dropdown-box w-56">
                                            <div class="dropdown-box__content box bg-white dark:bg-dark-4 text-black mr-2">
                                                <div class="p-2">
                                                    <a href="{{ route('tasks.edit', [$board->id, $task->id]) }}"
                                                        class="flex items-center p-2 transition duration-300 ease-in-out hover:bg-gray-200 dark:hover:bg-dark-3 rounded-md">
                                                        <i data-feather="list" class="w-4 h-4 mr-2"></i> Edit Task
                                                    </a>
                                                    
                                                    <a href="{{ route('tasks.reviewers', [$board->id, $task->id]) }}"
                                                        class="flex items-center p-2 transition duration-300 ease-in-out hover:bg-gray-200 dark:hover:bg-dark-3 rounded-md">
                                                        <i data-feather="user" class="w-4 h-4 mr-2"></i> Reviewers
                                                    </a>  
                                                    
                                                    <a href="{{ route('tasks.checklist', [$board, $task]) }}"
                                                        class="flex items-center p-2 transition duration-300 ease-in-out hover:bg-gray-200 dark:hover:bg-dark-3 rounded-md">
                                                        <i data-feather="check-square" class="w-4 h-4 mr-2"></i> Checklist
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endcan
                            </div>
                            <div class="flex items-left px-3 py-1">
                                <div class="intro-x flex items-left">
                                    @if($task->users->isNotEmpty())
                                        @foreach($task->users()->orderBy('name')->take(5)->get() as $user)
                                            <div class="intro-x w-6 h-6 image-fit -mr-2">
                                                @php $avatar = $user->profilePhoto()->first() ?
                                                Storage::url($user->profilePhoto()->first()->id . '/conversions/thumbnail/' .
                                                $user->profilePhoto()->first()->file_name) : asset('dist/images/blank.png'); @endphp
                                                <a href="{{ route('users.show', $user->id) }}" class="flex justify-self-end">
                                                    <img alt="{{ $user->name }} profile photo"
                                                        class="rounded-full border border-white zoom-in tooltip"
                                                        title="{{ $user->name }}" src="{{ $avatar ?? '' }}">
                                                </a>
                                            </div>
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="text-sm pt-2 connectedSortable task-list" data-task-id="{{ $task->id }}"
                            style="min-height:300px; overflow-y:auto; height: 600px;">
                            @include('board.cards')
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

@endsection

@section('script')
<script type="text/javascript" src="<?php echo asset('dist/js/jquery/jquery-1.12.4.js'); ?>"></script>
<script type="text/javascript" src="<?php echo asset('dist/js/jquery/jquery-ui.js'); ?>"></script>

<script>
    $(function () {
        var fromTaskId = "";
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
            }
        });

        $(".connectedSortable").sortable({
            connectWith: ".connectedSortable",
            change: function (event, ui) {
                var __this = ui.item.data();
                // $(".overflow-x-scroll").scrollLeft( $(".overflow-x-scroll").width() -  __this.offset().left);
                // todo: scroll to left or right
            },
            start: function (event, ui) {
                fromTaskId = ui.item.parents('.task-list').data('task-id');
            },
            stop: function (event, ui) {
                var __card = ui.item;
                if (__card.data('state') === "Suspended" || __card.data('checklist') === "NO") {
                    alert(
                        "You can't move this card because either this card is suspended or checklist is incomplete.");
                    return false;
                }

                $.ajax({
                    type: "POST",
                    url: "/tasks/" + __card.parents('.task-list').data('task-id') +
                        "/cards/" + __card.data('card-id') + "/move-to-task",
                    data: {
                        fromTaskId: fromTaskId
                    },
                    dataType: 'json',
                    success: function (data) {

                    },
                    error: function (data) {
                        console.log(data);
                    }
                });
            },

        });

        $(document).on('click', '.card-details', function () {
            window.location = "/boards/" + $(this).parents('.card').data('board-id') + "/tasks/" + $(
                    this).parents('.card').parents('.task-list').data('task-id') + "/cards/" + $(this)
                .parents('.card').data('card-id');
        });
    });

</script>
@endsection
