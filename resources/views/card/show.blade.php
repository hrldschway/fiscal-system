 @extends('../layout/' . $layout)

 @section('subhead')
     <title>{{ $task->board->name }}</title>
 @endsection

 @section('breadcrumbs')
     <a class="breadcrumb--active" href="{{ route('boards.board', $task->board->id) }}">{{ $board->name }} Board</a>
     <i data-feather="chevron-right" class="w-5 h-5"></i>
     <a class="breadcrumb text-gray-600">{{ $card->payeeable->name }}</a>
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
                     <span class="px-2 py-1 rounded-full bg-theme-@php echo $card->state == " Approved" ? "1" : "" ; echo
                         $card->state == "In Progress" ? "9" : ""; echo $card->state == "Suspended" ? "6" : ""; @endphp
                         text-white ml-4 text-xs">{{ $card->state }}</span>
                 </a>
                 <div class="flex text-gray-600 truncate text-xs mt-1">
                     @if ($card->responsibilityCenter)
                         <a class="text-theme-1 dark:text-theme-10 inline-block truncate"
                             href="#">{{ $card->responsibilityCenter->code }}</a>
                         <span class="mx-1">•</span>
                     @endif
                     {{ $card->created_at }}
                 </div>
             </div>

             @can('cards_edit')
                 @if ($card->state !== 'Approved')
                     @if ($board->department == App\Enums\Department::BUDGET)
                         {{-- <a href="{{ route('cards.editAmount', [$board->id, $task->id, $card->id]) }}" --}}
                        <a href="{{ route('cards.edit', [$board->id, $task->id, $card->id]) }}"
                             class="flex items-center p-2 transition duration-300 ease-in-out bg-green-600 dark:bg-dark-1 hover:bg-green-300 dark:hover:bg-dark-2 rounded-md mr-2 text-white">
                             <i data-feather="edit" class="w-4 h-4 mr-2"></i> Edit
                         </a>
                     @endif

                     @if ($card->state !== 'Suspended')
                         <a href="{{ route('cards.suspend', [$task->board, $task->id, $card->id]) }}"
                             class="flex items-center block p-2 transition duration-300 ease-in-out bg-red-600 dark:bg-dark-1 hover:bg-red-300 dark:hover:bg-dark-2 rounded-md mr-2 text-white">
                             <i data-feather="alert-octagon" class="w-4 h-4 mr-2"></i> Suspend
                         </a>
                     @endif

                     @if ($card->state !== 'Canceled')
                         <a href="{{ route('cards.cancelForm', [$task->board, $task->id, $card->id]) }}"
                             class="flex items-center block p-2 transition duration-300 ease-in-out bg-orange-500 dark:bg-dark-1 hover:bg-orange-300 dark:hover:bg-dark-2 rounded-md mr-2 text-white">
                             <i data-feather="alert-triangle" class="w-4 h-4 mr-2"></i> Cancel
                         </a>
                     @endif

                     @if ($card->state !== 'In Progress')
                         <a href="{{ route('cards.inProgress', [$task->board, $task->id, $card->id]) }}"
                             class="flex items-center block p-2 transition duration-300 ease-in-out bg-theme-9 dark:bg-dark-1 hover:bg-green-300 dark:hover:bg-dark-2 rounded-md text-white">
                             <i data-feather="activity" class="w-4 h-4 mr-2"></i> In-Progress
                         </a>
                     @endif

                     @if ($board->tasks->last()->id == $task->id && $card->isChecklistCompleted($task))
                         @if ($board->name == 'Budget')
                             <a href="{{ route('cards.nextBoard', [$task->board, $task->id, $card->id]) }}"
                                 class="flex items-center block p-2 transition duration-300 ease-in-out bg-blue-500 dark:bg-dark-1 hover:bg-blue-200 dark:hover:bg-dark-2 rounded-md text-white">
                                 <i data-feather="mail" class="w-4 h-4 mr-2"></i>
                                 Send to Accounting Board
                             </a>
                         @elseif ($board->name == "Accounting")
                             <a href="{{ route('cards.nextBoard', [$task->board, $task->id, $card->id]) }}"
                                 class="flex items-center block p-2 transition duration-300 ease-in-out bg-blue-500 dark:bg-dark-1 hover:bg-blue-200 dark:hover:bg-dark-2 rounded-md text-white">
                                 <i data-feather="mail" class="w-4 h-4 mr-2"></i>
                                 Send to Treasury Board
                             </a>
                         @elseif ($board->name == "Treasury")
                             <a href="{{ route('cards.approved', [$task->board->id, $task->id, $card->id]) }}"
                                 class="flex items-center block p-2 transition duration-300 ease-in-out bg-blue-500 dark:bg-dark-1 hover:bg-blue-200 dark:hover:bg-dark-2 rounded-md text-white">
                                 <i data-feather="thumbs-up" class="w-4 h-4 mr-2"></i> Approve
                             </a>
                         @endif
                     @endif
                 @endif
             @endcan
         </div>
         <div class="p-5 flex justify-start col-span-12">
             <div class="w-1/2">
                 <div class="flex items-center mt-4 text-black font-bold">
                     OBR #: &nbsp; <span class="font-medium"> {{ $card->obligation_number }}</span>
                 </div>

                 @if ($card->voucher)
                     <div class="flex items-center mt-4 text-gray-700">
                         <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                             stroke="currentColor">
                             <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                 d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
                         </svg>
                         <h1 class="px-2 text-sm">{{ $card->voucher->reference_number }}</h1>
                     </div>
                 @endif

                 <div class="flex items-center mt-4 text-gray-700">
                     <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                         stroke="currentColor">
                         <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                             d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                     </svg>
                     <h1 class="px-2 text-sm">{{ $card->responsibilityCenter->title }}</h1>
                 </div>

                 @foreach ($card->cardItems as $cardItem)
                     <div class="flex items-center mt-4 text-gray-700">
                         <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                             stroke="currentColor">
                             <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                 d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                         </svg>
                         <h1 class="px-2 text-sm">
                             {{ $cardItem->chartOfAccount->name }} - {{ $cardItem->chartOfAccount->code }}
                             (₱{{ number_format($cardItem->amount, 2) }})
                         </h1>
                     </div>
                 @endforeach

                 <div class="flex items-center mt-4 text-gray-700">
                     <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                         stroke="currentColor">
                         <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                             d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                     </svg>
                     <h1 class="px-2 text-sm text-gray-900 hover:text-gray-500 transition-colors duration-150">
                         @money($card->amount ?? 0, 'PHP')</h1>
                 </div>
             </div>

             @if ($card->state == 'Approved' && $card->modeOfPayment)
                 <div class="w-1/2">
                     <div class="flex items-center mt-4 text-gray-700 justify-start">
                         <h1>Payment Type:</h1>
                         <h1 class="px-2 text-sm">{{ $card->modeOfPayment->type }}</h1>
                     </div>

                     @switch($card->modeOfPayment->type)
                         @case('Cheque')
                             <div class="flex items-center mt-4 text-gray-700 justify-start">
                                 <h1>Bank:</h1>
                                 <h1 class="px-2 text-sm">
                                     {{ $card->modeOfPayment->bank_name }}
                                 </h1>
                             </div>

                             <div class="flex items-center mt-4 text-gray-700 justify-start">
                                 <h1>Bank Number:</h1>
                                 <h1 class="px-2 text-sm">
                                     {{ $card->modeOfPayment->bank_number }}
                                 </h1>
                             </div>
                         @break
                         @case('Transfer')
                             <div class="flex items-center mt-4 text-gray-700 justify-start">
                                 <h1>Batch Number:</h1>
                                 <h1 class="px-2 text-sm">
                                     {{ $card->modeOfPayment->batch_number }}
                                 </h1>
                             </div>
                         @break
                         @default
                     @endswitch

                     <div class="flex items-center mt-4 text-gray-700 justify-start">
                         <h1>Payment Date:</h1>
                         <h1 class="px-2 text-sm">
                             {{ Carbon\Carbon::parse($card->modeOfPayment->payment_at)->format('F j, Y') }}
                         </h1>
                     </div>

                     <div class="flex items-center mt-4 text-gray-700 justify-start">
                         <h1>Amount:</h1>
                         <h1 class="px-2 text-sm text-gray-900 hover:text-gray-500 transition-colors duration-150">
                             @money($card->modeOfPayment->amount ?? 0, 'PHP')
                         </h1>
                     </div>
                 </div>
             @endif
         </div>

         <div class="w-full flex justify-center border-t border-gray-200 dark:border-dark-5 mt-2">
             <div class="bg-white dark:bg-dark-3 px-5 -mt-3 text-gray-900"><b>Checklist</b></div>
         </div>

        @if ($card->state != App\Enums\CardState::APPROVED)
            <div class="intro-y flex justify-end flex-wrap sm:flex-no-wrap items-center">
                <a href="{{ route('checklists.create', ['cardId' => $card->id, $board->id, $task->id]) }}"
                    class="button text-white bg-theme-1 shadow-md mr-4">
                    Add Checklist
                </a>
            </div>
        @endif

         <div class="clearfix"></div>
         <div class="flex items-center px-5 py-3 border-gray-200 dark:border-dark-5">
             <livewire:complete-checklists :board="$task->board" :task="$task" :card="$card" :checklists="$checklists" />
         </div>

         <div class="px-5 pt-3 pb-5 border-t border-gray-200 dark:border-dark-5">
             <div class="w-full mb-4 lg:mb-0 mr-auto">
                 <div class="flex">
                     <div class="text-gray-600 text-xs mr-auto">Progress</div>
                     <div class="text-xs font-medium">
                         @if ($card->cardCompletedChecklists->count() && $totalChecklist)
                             {{ number_format(($card->cardCompletedChecklists->count() / $totalChecklist) * 100, 2) }}%
                         @else
                             0%
                         @endif
                     </div>
                 </div>
                 <div class="w-full h-1 mt-2 bg-gray-400 dark:bg-dark-1 rounded-full">
                     <div class="h-full bg-theme-1 dark:bg-theme-10 rounded-full" style="width: 
                              @if ($card->cardCompletedChecklists->count() &&
                         $totalChecklist)
                         {{ number_format(($card->cardCompletedChecklists->count() / $totalChecklist) * 100, 2) }}%
                     @else
                         0%
                         @endif">
                     </div>
                 </div>
             </div>
         </div>
     </div>

     <div class="pt-5">
         <h1 class="text-lg font-medium truncate mr-5 mt-5">Reviewers</h1>
         <div class="px-5 py-3 border-t border-gray-200 dark:border-dark-5">
             <div class="intro-x flex mr-3">
                 @foreach ($task->users as $user)
                     @php
                         $avatar = $user->profilePhoto()->first() ? Storage::url($user->profilePhoto()->first()->id . '/conversions/thumbnail/' . $user->profilePhoto()->first()->file_name) : asset('dist/images/profile-1.jpg');
                     @endphp
                     <div class="intro-x w-8 h-8 sm:w-10 sm:h-10 image-fit">
                         <img class="rounded-full border border-white zoom-in tooltip" title="{{ $user->name }}"
                             src="{{ $avatar }}">
                     </div>
                 @endforeach
             </div>
         </div>
     </div>

     <div class="grid grid-cols-12 gap-6">
         <div class="col-span-8 lg:col-span-8 xxl:col-span-8 mt-8">
             <div class="intro-y mr-5">
                 <div class="pos__tabs nav-tabs justify-center flex">
                     <a data-toggle="tab" data-target="#comment" href="javascript:;"
                         class="flex-1 py-2 text-center active">Comments</a>
                     <a data-toggle="tab" data-target="#history" href="javascript:;"
                         class="flex-1 py-2 text-center">History</a>
                 </div>
             </div>
             <div class="tab-content">
                 <div class="tab-content__pane active" id="comment">
                     @include('card.comment')
                 </div>
                 <div class="tab-content__pane" id="history">
                     <div class="mt-6">
                         @include('card.history')
                     </div>
                 </div>
             </div>
         </div>

         <div class="col-span-4 lg:col-span-4 xxl:col-span-4 mt-8">
             <div class="intro-x flex items-center h-10">
                 <h2 class="text-lg font-medium truncate mr-5">Progress monitoring in days</h2>
             </div>

             <div class="mt-5">
                 @if ($card->cardBoardRunningDay($board))
                     <div class="intro-x">
                         <div class="box px-5 py-3 mb-3 flex items-center zoom-in">
                             <div class="ml-4 mr-auto">
                                 <div class="font-medium">{{ $card->cardBoardRunningDay($board)->board->name }}'s
                                     Board</div>
                             </div>
                             <div class="text-theme-9">
                                 @php $cardNumberOfDays = $card->runningDiffInDays($card->cardBoardRunningDay($board)->starts_at, (!$card->cardBoardRunningDay($board)->ends_at) ? now() : $card->cardBoardRunningDay($board)->ends_at); @endphp
                                 {{ $cardNumberOfDays['days'] }} {{ $cardNumberOfDays['text'] }}
                             </div>
                         </div>
                     </div>
                 @endif

                 @if ($card->cardTaskRunningDay($task))
                     @php
                         $cardNumberOfDays = $card->runningDiffInDays($card->cardTaskRunningDay($task)->starts_at, !$card->cardTaskRunningDay($task)->ends_at ? now() : $card->cardTaskRunningDay($task)->ends_at);
                     @endphp

                     <div class="intro-x">
                         <div class="box px-5 py-3 mb-3 flex items-center zoom-in">
                             <div class="ml-4 mr-auto">
                                 <div class="font-medium">{{ $card->cardTaskRunningDay($task)->task->name }}</div>
                             </div>
                             <div class="text-theme-9">
                                 {{ $cardNumberOfDays['days'] }} {{ $cardNumberOfDays['text'] }}
                             </div>
                         </div>
                     </div>
                 @endif
             </div>
         </div>
     </div>
 @endsection
