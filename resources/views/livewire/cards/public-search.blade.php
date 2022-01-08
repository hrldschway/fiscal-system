<div class="flex">
    <div class="content">
        @yield('subcontent')
        <a href="{{route('dashboard')}}" class="intro-x flex items-center pl-5 pt-4">
            <img alt="Midone Tailwind HTML Admin Template" class="w-6" src="{{ asset('dist/images/logo.svg') }}">
            <span class="hidden xl:block text-blue-600 text-lg ml-3">
                Fiscal<span class="font-medium">System</span>
            </span>
        </a>
        <div class="mt-10 flex content-center flex-col">
            <div class="w-full relative flex self-center text-gray-700 dark:text-gray-300">
                <input wire:model="searchQuery" type="text" class="flex-1 h-16 appearance-none border border-transparent w-full py-2 px-4 bg-white text-gray-700
                placeholder-theme-13 shadow-md rounded-lg text-lg focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent"
                    placeholder="Type OBR # or Name">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="feather feather-search flex justify-self-center w-8 h-8 absolute my-auto inset-y-0 mr-3 right-0">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
            </div>

            <div class="w-full mt-2 p-2 flex self-center flex-col">
                @if($cards && count($cards) > 0)
                    @foreach($cards as $card)
                        <div class="intro-y col-span-12 md:col-span-12 mt-5">
                            <div class="box">
                                <div class="flex flex-col lg:flex-row items-center p-5 border-b border-gray-200 dark:border-dark-5">
                                    <div class="w-24 h-24 lg:w-12 lg:h-12 image-fit lg:mr-1">
                                        <img class="rounded-full" src="/dist/images/blank.png">
                                    </div>
                                    <div class="lg:ml-2 lg:mr-auto text-center lg:text-left mt-3 lg:mt-0">
                                        <span class="font-medium">
                                            {{ $card->payeeable->name }}
                                            <span class="px-2 py-1 rounded-full bg-theme-@php echo $card->state == "Approved" ? "1" : ""; echo $card->state == "In Progress" ? "9" : ""; echo $card->state == "Suspended" ? "6" : "";  @endphp text-white ml-4 text-xs">{{ $card->state }}</span>
                                        </span>
                                        <div class="text-gray-600 text-xs">
                                            {{ $card->office }}
                                            <span class="mx-1">•</span>
                                            {{ $card->created_at }}
                                        </div>
                                    </div>
                                    <div class="flex -ml-2 lg:ml-0 lg:justify-end mt-3 lg:mt-0">
                                        <a href="{{ route('cards.showPublic', $card->id) }}" class="w-8 h-8  flex items-center justify-center ml-2 text-gray-500 zoom-in tooltip" title="View Details">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="feather feather-eye block mx-auto"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                        </a>
                                    </div>
                                </div>

                                <div class="p-5">
                                    <div class="flex items-center mb-3">
                                        <div class="border-l-2 pl-4">
                                            <span class="font-medium">Obligation Request Number</span>
                                            <div class="text-gray-600">{{ $card->obligation_number }}</div>
                                        </div>
                                    </div>

                                    <span class="font-medium border-l-2 pl-4">Chart Of Account</span>
                                    @foreach ($card->cardItems as $cardItem)
                                        <div class="flex items-center mb-3">
                                            <div class="border-l-2 pl-4">
                                                <div class="text-gray-600">
                                                    {{ $cardItem->chartOfAccount->name }} - {{ $cardItem->chartOfAccount->code }}
                                                    (₱{{ number_format($cardItem->amount, 2) }})
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach

                                    <div class="flex items-center mb-3">
                                        <div class="border-l-2 pl-4">
                                            <span class="font-medium">Department</span>
                                            <div class="text-gray-600">@if($card->tasks()->first()) {{ $card->tasks()->first()->board->name }} @endif</div>
                                        </div>
                                    </div>

                                    <div class="flex items-center mb-3">
                                        <div class="border-l-2 pl-4">
                                            <span class="font-medium">Responsibility Center</span>
                                            <div class="text-gray-600">
                                                @if($card->responsibilityCenter)
                                                    {{ $card->responsibilityCenter->code }} - {{ $card->responsibilityCenter->title }}
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <div class="flex items-center mb-3">
                                        <div class="border-l-2 pl-4">
                                            <span class="font-medium">Reviewers</span>
                                            <div class="flex items-left px-3 py-1">
                                                <div class="intro-x flex">
                                                    @if($card->tasks()->first())
                                                        @foreach($card->tasks()->first()->users()->orderBy('name')->take(5)->get() as $user)
                                                            <div class="intro-x w-6 h-6 image-fit -mr-2">
                                                                <a href="{{ route('users.show', $user->id) }}">
                                                                    <img alt="{{ $user->name }} profile photo." class="rounded-full border border-white zoom-in tooltip" title="{{ $user->name }}" src="@if($user->profilePhoto()->first()) 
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
                                    </div>
                                </div>

                                <div class="flex flex-wrap lg:flex-no-wrap items-center justify-center p-5 border-t border-gray-200 dark:border-dark-5">
                                    <div class="w-full mb-4 lg:mb-0 mr-auto">
                                        <div class="flex">
                                            <div class="text-gray-600 text-xs mr-auto">Progress</div>
                                            <div class="text-xs font-medium">
												{{ number_format(($card->cardCompletedChecklists->count()/$totalChecklist) * 100, 2) }}%
											</div>
                                        </div>
                                        <div class="w-full h-1 mt-2 bg-gray-400 dark:bg-dark-1 rounded-full">
                                            <div class="h-full bg-theme-1 dark:bg-theme-10 rounded-full" style="width: {{ number_format(($card->cardCompletedChecklists->count()/$totalChecklist) * 100, 2) }}%"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach

                @elseif (!empty($searchQuery))
                    <div class="mt-2 cursor-pointer hover:bg-gray-300 p-2 rounded-md flex justify-between">
                        <span class="mx-auto text-lg font-medium text-blue-400">No record found.</span>
                    </div>
                @endif
            </div>
        </div>
    </div>
    <!-- END: Content -->
</div>