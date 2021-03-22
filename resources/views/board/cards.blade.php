@foreach ($task->cards as $card)
    <div class="intro-y col-span-12 md:col-span-6 xl:col-span-4 box mb-5 card" id="card-{{ $card->id }}" data-board-id="{{ $board->id }}" data-card-id="{{ $card->id }}" data-state="{{ $card->state }}" data-checklist="{{ $card->isChecklistCompleted($task) ? "YES" : "NO" }}">
        <div class="flex items-center border-b border-gray-300 dark:border-dark-4 px-5 py-4">
            <div class="w-10 h-10 flex-none image-fit">
                <img class="rounded-full" src="{{ asset('dist/images/profile-1.jpg') }}">
            </div>
            <div class="ml-3 mr-auto">
                <a href="javascript:;" class="font-medium">{{ $card->payeeable->name }}</a>
                <div class="flex text-gray-600 truncate text-xs mt-0.5">
                    <span class="text-theme-1 dark:text-theme-10 inline-block truncate">{{ $card->state }}</span> 
                    @if ($card->cardTaskRunningDay($task))
                        @php $cardNumberOfDays = $card->runningDiffInDays($card->cardTaskRunningDay($task)->starts_at, (!$card->cardTaskRunningDay($task)->ends_at) ? now() : $card->cardTaskRunningDay($task)->ends_at); @endphp
                        <span class="mx-1">•</span> {{ $cardNumberOfDays['days'] }} {{ $cardNumberOfDays['text'] }}
                    @endif
                </div>
            </div>
            <a href="javascript:;" class="intro-x w-5 h-5 flex items-center justify-center rounded-full bg-theme-14 dark:bg-dark-5 dark:text-gray-300 text-theme-10 ml-auto tooltip card-details" title="Click to open the details">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="feather feather-external-link block mx-auto"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg>
            </a>
        </div>
        <div class="p-5">
            <span class="block font-medium text-base">{{ $card->accountCode->major_account_group }}</span>
            <div class="text-gray-700 dark:text-gray-600 mt-2">{{ $card->remarks }}</div>
        </div>

        <div class="px-5 pt-3 pb-5 border-t border-gray-200 dark:border-dark-5">
            <div class="w-full flex text-gray-600 text-xs sm:text-sm">
                <div class="mr-2">
                    OBR #: <span class="font-medium">UIUSDJ</span>
                </div>
            </div>
        </div>
    </div>
@endforeach