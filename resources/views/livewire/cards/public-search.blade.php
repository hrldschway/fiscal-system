<div class="flex">
    <div class="content">
        @yield('subcontent')
        <a href="{{route('dashboard')}}" class="intro-x flex items-center pl-5 pt-4">
            <img alt="Midone Tailwind HTML Admin Template" class="w-6" src="{{ asset('dist/images/logo.svg') }}">
            <span class="hidden xl:block text-blue-600 text-lg ml-3">
                Fiscal<span class="font-medium">System</span>
            </span>
        </a>
        <div class="mt-24 flex content-center flex-col">
            <div class="w-3/4 relative flex self-center text-gray-700 dark:text-gray-300">
                <input wire:model="searchQuery" type="text" class="flex-1 h-16 appearance-none border border-transparent w-full py-2 px-4 bg-white text-gray-700
                placeholder-theme-13 shadow-md rounded-lg text-lg focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent"
                    placeholder="OBR, ID or Name...">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="feather feather-search flex justify-self-center w-8 h-8 absolute my-auto inset-y-0 mr-3 right-0">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
            </div>
            <div class="mt-2 p-2 flex self-center flex-col w-3/4 overflow-y-auto overflow-x-auto" style="height: 30rem;">
                @if($cards->isNotEmpty())
                    <table class="table">
                        <thead>
                            <tr>
                                <th class="border-b-2 dark:border-dark-5 whitespace-nowrap">Payee</th>
                                <th class="border-b-2 dark:border-dark-5 whitespace-nowrap">Department</th>
                                <th class="border-b-2 dark:border-dark-5 whitespace-nowrap">Reviewers</th>
                                <th class="border-b-2 dark:border-dark-5 whitespace-nowrap">Amount</th>
                                <th class="border-b-2 dark:border-dark-5 whitespace-nowrap">State</th>
                                <th class="border-b-2 dark:border-dark-5 whitespace-nowrap">&nbsp;</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cards as $card)
                                <tr>
                                    <td class="border-b whitespace-nowrap">{{ $card->payeeable->name }}</td>
                                    <td class="border-b whitespace-nowrap">
                                        @if($card->tasks()->first()) {{ $card->tasks()->first()->board->name }} @endif
                                    </td>
                                    <td class="border-b whitespace-nowrap">
                                        <div class="flex items-left px-3 py-1">
                                            <div class="intro-x flex">
                                                @if($card->tasks()->first())
                                                    @foreach($card->tasks()->first()->users()->orderBy('name')->take(5)->get() as $user)
                                                        <div class="intro-x w-6 h-6 image-fit -mr-2">
                                                            <a href="{{ route('users.show', $user->id) }}">
                                                                <img alt="{{ $user->name }} profile photo."
                                                                    class="rounded-full border border-white zoom-in tooltip"
                                                                    title="{{ $user->name }}" src="@if($user->profilePhoto()->first()) 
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
                                    </td>
                                    <td class="border-b whitespace-nowrap">@money($card->amount ?? 0, 'PHP')</td>
                                    <td class="border-b whitespace-nowrap">{{ $card->state }}</td>
                                    <td class="border-b whitespace-nowrap">
                                        <a class="report-box__icon text-theme-11" href="{{ route('cards.showPublic', $card->id) }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="feather feather-eye"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="mt-2 cursor-pointer bg-white hover:bg-gray-300 p-2 rounded-md flex justify-between">
                        <span class="mx-auto text-lg font-medium text-blue-400">No obligation request found.</span>
                    </div>
                @endif
            </div>
        </div>
    </div>
    <!-- END: Content -->
</div>