@extends('../layout/' . $layout)

@section('subhead')
<title>{{ $board->name }}</title>
@endsection

@section('breadcrumbs')
<a class="breadcrumb--active">{{ $board->name }} Board</a>
@endsection

@section('subcontent')

<div class="w-full h-full font-sans mt-10">
    <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center my-5">
        <h2 class="intro-y text-xl font-medium mr-auto mt-2">{{ $board->name }} Board</h2>
        @if ($board->id == "1")
        <a href=" {{ route('cards.create', $board) }}">
            <button class="button text-white bg-theme-1 shadow-md">Create Obligation Request</button>
        </a>
        @endif
    </div>

    <div class="flex overflow-x-scroll">
        @foreach ($tasks as $task)
        <div class="flex flex-row gap-5 w-1/3 px-4" id="task-{{ $task->id }}">
            <div class="rounded bg-success-light overflox-y-scroll flex-no-shrink p-2 pb-5 h-auto"
                style="background:#cfdde7; width:350px;">
                <div class="border-b border-gray-200 dark:border-dark-5 py-2">
                    <div class="flex justify-between">
                        <h2 class="text-left font-bold text-lg text-gray-700 pl-3">{{ $task->name }}</h2>
                        <div class="intro-x dropdown w-8 h-8">
                            <div class="dropdown-toggle">
                                <i data-feather="settings" class="w-6 h-6 mr-2"></i>
                            </div>
                            <div class="dropdown-box w-56">
                                <div class="dropdown-box__content box bg-white dark:bg-dark-4 text-black mr-2">
                                    <div class="p-2">
                                        <a href="{{ route('tasks.edit', [$board->id, $task->id]) }}"
                                            class="flex items-center block p-2 transition duration-300 ease-in-out hover:bg-gray-200 dark:hover:bg-dark-3 rounded-md">
                                            <i data-feather="list" class="w-4 h-4 mr-2"></i> Edit Task
                                        </a>
                                        <a href="{{ route('tasks.reviewers', [$board->id, $task->id]) }}"
                                            class="flex items-center block p-2 transition duration-300 ease-in-out hover:bg-gray-200 dark:hover:bg-dark-3 rounded-md">
                                            <i data-feather="user" class="w-4 h-4 mr-2"></i> Reviewers
                                        </a>
                                        <a href="{{ route('tasks.checklist', [$board, $task]) }}"
                                            class="flex items-center block p-2 transition duration-300 ease-in-out hover:bg-gray-200 dark:hover:bg-dark-3 rounded-md">
                                            <i data-feather="check-square" class="w-4 h-4 mr-2"></i> Checklist
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-left px-3 py-1">
                        <div class="intro-x flex items-left">
                            @if($task->users->isNotEmpty())
                                @foreach($task->users()->orderBy('name')->take(5)->get() as $user)
                                    <div class="intro-x w-6 h-6 image-fit -mr-2">
                                        @php $avatar = $user->profilePhoto()->first() ? Storage::url($user->profilePhoto()->first()->id . '/conversions/thumbnail/' . $user->profilePhoto()->first()->file_name) : asset('dist/images/blank.png'); @endphp
                                        <a href="{{ route('users.show', $user->id) }}" class="flex justify-self-end">
                                            <img alt="{{ $user->name }} profile photo" class="rounded-full border border-white zoom-in tooltip" title="{{ $user->name }}" src="{{ $avatar }}">
                                        </a>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>
                <div class="text-sm pt-2 connectedSortable task-list" data-task-id="{{ $task->id }}" style="min-height:300px; overflow-y:auto; height: 600px;">
                    @foreach ($task->cards as $card)
                    <div class="p-2 card" id="card-{{ $card->id }}"  data-card-id="{{ $card->id }}" data-url="{{ route('cards.moveToTask', [$task->id, $card->id]) }}" data-state="{{ $card->state }}" data-checklist="{{ $card->isChecklistCompleted($task) ? "YES" : "NO" }}">
                        <div class="col-span-12 md:col-span-6 lg:col-span-4 ">
                            <div class="col-span-12 md:col-span-6 xl:col-span-4 box">
                                <div class="flex items-center border-b border-gray-200 dark:border-dark-5 py-3">
                                    <div class="ml-3 mr-auto">
                                        <a href="{{ route("cards.show", ['board' => $board, $task, $card]) }}"
                                            class="font-medium">{{ $card->payeeable->name }} </a>
                                        <div class="text-gray-600 truncate text-sm mt-1">
                                            <a class="text-theme-1 dark:text-theme-10 inline-block truncate"
                                                href="{{ route("cards.show", ['board' => $board, $task, $card]) }}">
                                                {{ $card->accountCode->major_account_group }}
                                            </a>
                                        </div>
                                        {{-- Todo: proper aging --}}
                                        {{-- @foreach ($card->boards as $board) --}}
                                            <span>Age: {{ Carbon\Carbon::parse($card->boards->where('id', 2)->first()->pivot->created_at)->diffInDays(Carbon\Carbon::now()) }} </span>
                                        {{-- @endforeach --}}
                                    </div>
                                </div>
                                <div class="flex items-left py-3 border-t border-gray-200 dark:border-dark-5">
                                    <div class="intro-x flex mr-2">
                                        <span class="px-2 py-1 rounded-full bg-theme-@php echo $card->state == "Approved" ? "1" : ""; echo $card->state == "In Progress" ? "9" : ""; echo $card->state == "Suspended" ? "6" : "";  @endphp text-white ml-4 text-xs">{{ $card->state }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        @endforeach
    </div>
</div>

@endsection

@section('script')
<script type="text/javascript" src="<?php echo asset('dist/js/jquery/jquery-1.12.4.js'); ?>"></script>
<script type="text/javascript" src="<?php echo asset('dist/js/jquery/jquery-ui.js'); ?>"></script>

<script>
    $(function () {
        var fromTask = "";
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
            start: function(event, ui){
                fromTask = ui.item.parents('.task-list').data('task-id');
            },
            stop: function (event, ui) {
                var __this = ui.item;
                
                if (__this.data('state') === "Suspended" || __this.data('checklist') === "NO") {
                    alert("You can't move this card because either this card is suspended or checklist is incomplete.");
                    return false;
                }

                $.ajax({
                    type: "POST",
                    url: "/tasks/" + __this.parents('.task-list').data('task-id') + "/cards/" + __this.data('card-id') + "/move-to-task",
                    data: [],
                    dataType: 'json',
                    success: function (data) {
                        console.log(data)
                    },
                    error: function (data) {
                        console.log(data);
                    }
                });
            },
            
        });

        // Reference
        // $(".task-list").droppable({
        //     accept: ".card",
        //     drop: function (e, ui) {
        //         var dropped = ui.draggable;
        //         var __this = $(this);
        //         console.log('card-id', dropped.data('card-id'));
        //         console.log('task-id', __this.data('task-id'));

        //         __this.append(dropped.clone().removeAttr('style').removeClass("item").addClass(
        //             "item-container").data('task-id', __this.data('task-id')));
        //         dropped.remove();

        //         $.ajax({
        //             type: "POST",
        //             url: "/tasks/" + __this.data('task-id') + "/cards/" + dropped.data(
        //                 'card-id') + "/move-to-task",
        //             data: [],
        //             dataType: 'json',
        //             success: function (data) {
        //                 console.log(data)
        //             },
        //             error: function (data) {
        //                 console.log(data);
        //             }
        //         });

        //     }
        // });

    });

</script>
@endsection
