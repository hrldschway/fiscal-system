@foreach ($cards as $card)
	@php
		$totalChecklistOfChartOfAccount = $card->totalChecklistOfCard();
	@endphp
    <div class="intro-y col-span-12 md:col-span-6 xl:col-span-4 box mb-5 card" id="card-{{ $card->id }}"
        data-board-id="{{ $board->id }}" data-card-id="{{ $card->id }}" data-state="{{ $card->state }}"
        data-checklist="{{ $card->isChecklistCompleted($task) ? 'YES' : 'NO' }}">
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
                        <span class="mx-1">•</span> {{ $cardNumberOfDays['days'] }}
                        {{ $cardNumberOfDays['text'] }}
                    @endif
                </div>
            </div>
            @can('cards_show')
                <a href="javascript:;" class="intro-x w-5 h-5 flex items-center justify-center rounded-full bg-theme-14 dark:bg-dark-5 dark:text-gray-300 text-theme-10 ml-auto tooltip card-details"
                    title="Click to open the details">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="feather feather-eye block mx-auto"> <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path> <circle cx="12" cy="12" r="3"></circle> </svg>
                </a>
            @endcan
        </div>
			<div class="p-3">
				@if ($card->voucher)
					<div class="flex items-center text-black font-bold">
						VOUCHER #: &nbsp; <span class="font-medium"> {{ $card->voucher->reference_number }}</span>
					</div>
				@endif
				<div class="flex items-center text-black font-bold">
                    OBR #: &nbsp; <span class="font-medium"> {{ $card->obligation_number }}</span>
                </div>

            <div class="flex items-center mt-4 text-gray-700">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
                <h1 class="px-2 text-sm">{{ $card->responsibilityCenter->title }}</h1>
            </div>
            <div class="flex items-center mt-4 text-gray-700">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
                <h1 class="px-2 text-sm">{{ $card->chartOfAccount->name }} - {{ $card->chartOfAccount->code }}
                </h1>
            </div>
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
        <div class="px-5 pt-3 pb-5 border-t border-gray-200 dark:border-dark-5">
            <div class="w-full mb-4 lg:mb-0 mr-auto">
                <div class="flex">
                    <div class="text-gray-600 text-xs mr-auto">Progress</div>
                    <div class="text-xs font-medium">
                        @if ($card->cardCompletedChecklists->count() && $totalChecklistOfChartOfAccount)
                            {{ number_format(($card->cardCompletedChecklists->count() / $totalChecklistOfChartOfAccount) * 100, 2) }}%
                        @else
                            0%
                        @endif
                    </div>
                </div>
                <div class="w-full h-1 mt-2 bg-gray-400 dark:bg-dark-1 rounded-full">
                    <div class="h-full bg-theme-1 dark:bg-theme-10 rounded-full"
                        style="width: @if($card->cardCompletedChecklists->count() && $totalChecklistOfChartOfAccount) 
							{{ number_format(($card->cardCompletedChecklists->count() / $totalChecklistOfChartOfAccount) * 100, 2) }}%
							@else 0% @endif">
                    </div>
                </div>
            </div>
        </div>
    </div>
@endforeach
