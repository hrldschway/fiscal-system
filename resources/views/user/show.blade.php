@extends('../layout/' . $layout)

@section('subhead')
<title>User Details</title>
@endsection

@section('breadcrumbs')
<a href="{{ route('users.index') }}" class="breadcrumb_label breadcrumb--active">Overview</a>
<i data-feather="chevron-right" class="breadcrumb__icon"></i>
<span class="breadcrumb text-gray-600">Details</span>
@endsection

@section('subcontent')
<div class="content">
    <div class="grid grid-cols-12 gap-6">
        <!-- BEGIN: Profile Menu -->
        <div class="col-span-12 lg:col-span-4 flex lg:block flex-col-reverse">
            <div class="intro-y box mt-5">
                <div class="relative flex items-center p-5">
                    <div class="w-12 h-12 image-fit">
                        <img alt="{{ $user->name }} photo." class="rounded-full"
                            src="@if($user->profilePhoto()->first()) 
                                    {{ Storage::url($user->profilePhoto()->first()->id . '/conversions/thumbnail/' . $user->profilePhoto()->first()->file_name) }}
                                @else 
                                    {{ asset('dist/images/blank.png') }} 
                                @endif">
                    </div>
                    <div class="ml-4 mr-auto">
                        <div class="font-medium text-base">{{ $user->name }}</div>
                        @if($user->department)
                            <div class="text-gray-600">{{ $user->department->name }}</div>
                        @endif
                    </div>
                </div>

                <div class="p-5 border-t border-gray-200 dark:border-dark-5">
                    <a class="flex items-center text-theme-1 dark:text-theme-10 font-medium" href="#Personal_Information">
                        <i data-feather="activity" class="report-box__icon text-theme-10 w-4 h-4 mr-2"></i>
                        Personal Information
                    </a>
                    <a class="flex items-center mt-5 @if(request()->is(request()->route()->getName() . '#Personal_Information')) text-theme-1 dark:text-theme-10 font-medium @endif" href="#Assigned_Task">
                        <i data-feather="list" class="report-box__icon text-theme-10 w-4 h-4 mr-2"></i>
                        Assigned Cards
                    </a>
                    <a class="flex items-center mt-5 @if(request()->is(request()->route()->getName() . '#Personal_Information')) text-theme-1 dark:text-theme-10 font-medium @endif" href="#Work_Progress">
                        <i data-feather="bar-chart" class="report-box__icon text-theme-10 w-4 h-4 mr-2"></i>
                        Work In Progress
                    </a>
                    <a class="flex items-center mt-5 @if(request()->is(request()->route()->getName() . '#Personal_Information')) text-theme-1 dark:text-theme-10 font-medium @endif" href="#Completed_Cards">
                        <i data-feather="rewind" class="report-box__icon text-theme-10 w-4 h-4 mr-2"></i>
                        Completed Cards
                    </a>
                    @if(auth()->user()->isSuperAdmin())
                        <a class="flex items-center mt-5" href="#roles">
                            <i data-feather="settings" class="report-box__icon text-theme-10 w-4 h-4 mr-2"></i>
                            Roles
                        </a>
                    @endif

                    @if(auth()->user()->isSuperAdmin())
                    <a class="flex items-center mt-5" href="#roles">
                        <i data-feather="clipboard" class="report-box__icon text-theme-10 w-4 h-4 mr-2"></i>
                        Boards
                    </a>
                @endif
                </div>
            </div>
        </div>
        <!-- END: Profile Menu -->
        <div class="col-span-12 lg:col-span-8 xxl:col-span-8">
            <!-- BEGIN: Personal Information -->
            <div class="intro-y box mt-5" id="Personal_Information">
                <div class="flex items-center px-5 py-3 border-b border-gray-200 dark:border-dark-5">
                    <h2 class="font-medium text-base mr-auto">Personal Information</h2>
                </div>
                <div class="flex px-5 py-2">
                    <h3 class="font-small text-gray-800 w-40 ">Name: </h3>
                    <h3 class="font-small text-gray-800">{{ $user->name }}</h3>
                </div>

                <div class="flex px-5 py-2">
                    <h3 class="font-small text-gray-800 w-40">Email: </h3>
                    <h3 class="font-small text-gray-800">{{ $user->email }}</h3>
                </div>

                <div class="flex px-5 py-2">
                    <h3 class="font-small text-gray-800 w-40">Contact Number: </h3>
                    <h3 class="font-small text-gray-800">{{ $user->contact_number }}</h3>
                </div>

                <div class="flex px-5 py-2">
                    <h3 class="font-small text-gray-800 w-40">Department: </h3>
                    <h3 class="font-small text-gray-800">@if($user->department) {{ $user->department->name }} @endif</h3>
                </div>
            </div>
            <!-- END: Personal Information -->
            <!-- BEGIN: Assigned Task -->
            <div class="intro-y box mt-5" id="Assigned_Task">
                <div class="flex items-center px-5 py-3 border-b border-gray-200 dark:border-dark-5">
                    <h2 class="font-medium text-base mr-auto">Assigned Cards</h2>
                    <button data-carousel="projects" data-target="prev"
                        class="tiny-slider-navigator button px-2 border relative flex items-center text-gray-700 dark:text-gray-300 mr-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                            class="feather feather-chevron-left w-4 h-4">
                            <polyline points="15 18 9 12 15 6"></polyline>
                        </svg>
                    </button>
                    <button data-carousel="projects" data-target="next"
                        class="tiny-slider-navigator button px-2 border relative flex items-center text-gray-700 dark:text-gray-300">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                            class="feather feather-chevron-right w-4 h-4">
                            <polyline points="9 18 15 12 9 6"></polyline>
                        </svg>
                    </button>
                </div>
                <div class="tns-outer" id="projects-ow"><button type="button" data-action="stop"><span
                            class="tns-visually-hidden">stop animation</span>stop</button>
                    <div class="tns-liveregion tns-visually-hidden" aria-live="polite" aria-atomic="true">slide <span
                            class="current">3</span> of 3</div>
                    <div id="projects-mw" class="tns-ovh">
                        <div class="tns-inner" id="projects-iw">
                            <div class="tiny-slider py-3 tns-slider tns-carousel tns-subpixel tns-calc tns-horizontal"
                                id="projects" style="transform: translate3d(-40%, 0px, 0px);">
                                @if ($cards)
                                    @foreach ($cards as $card)
                                        <div class="px-5 tns-item tns-slide-cloned" aria-hidden="true" tabindex="-1">
                                            @php
                                                $board = App\Models\Board::find($card->board_id);
                                                $task = App\Models\Task::find($card->task_id);
                                            @endphp
                                            <a href="{{ route('cards.show', [$board->id, $task->id, $card->id]) }}" target="_blank">
                                                <div class="flex justify-between items-start mb-2">
                                                    <div class="font-medium">
                                                        {{ $card->payeeable->name }}
                                                        <div class="flex text-gray-600 truncate text-xs">
                                                            <span class="text-theme-1 dark:text-theme-10 inline-block truncate">{{ $card->state }}</span>
                                                        </div>
                                                    </div>
                                                    
                                                    <div>
                                                        {{ $task->name }}
                                                    </div>
                                                </div>
                                                <hr>

                                                <div class="text-gray-700 dark:text-gray-800 mt-2">
                                                    @if ($card->voucher)
                                                        <div class="flex items-center text-black font-bold">
                                                            VOUCHER #: &nbsp; <span class="font-medium"> {{ $card->voucher->reference_number }}</span>
                                                        </div>
                                                    @endif
                                                        
                                                    <div class="flex items-center text-black font-bold">
                                                        OBR #: &nbsp; <span class="font-medium"> {{ $card->obligation_number }}</span>
                                                    </div>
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
                                            </a>
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- END: Assigned Task -->
            
            @if(auth()->user()->isSuperAdmin())
                <!-- BEGIN: Roles -->
                <div class="intro-y box mt-5" id="roles">
                    <div class="flex items-center px-5 py-5 sm:py-0 border-b border-gray-200 dark:border-dark-5">
                        <h2 class="font-medium text-base mr-auto py-5">Roles</h2>
                        <a href="{{ route('users.attachRole', $user->id) }}" class="button text-white bg-theme-1 shadow-md mr-2">Attach Role</a>
                    </div>
                    <div class="p-5">
                        <div class="tab-content">
                            <table class="table table-report -mt-2">
                                <thead>
                                    <tr>
                                        <th class="text-left whitespace-nowrap">NAME</th>
                                        <th class="text-right whitespace-nowrap">ACTIONS</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($user->roles as $role)
                                        <form class="d-inline" action="{{ route('users.detachRole', [$user->id, $role->id]) }}" method="post">
                                            @csrf
                                            @method('DELETE')
                                            <tr class="intro-x">
                                                <td class="text-left">{{ $role->name }}</td>
                                                <td class="table-report__action w-56">
                                                    <div class="flex justify-end items-center">
                                                        <button class="flex items-center text-theme-6" data-toggle="modal" data-target="#delete-confirmation-modal"> <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="feather feather-trash-2 w-4 h-4 mr-1"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg> Detach </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        </form>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <!-- END: Roles -->
            @endif

                        
            @if(auth()->user()->isSuperAdmin())
                <!-- BEGIN: Boards -->
                <div class="intro-y box mt-5" id="boards">
                    <div class="flex items-center px-5 py-5 sm:py-0 border-b border-gray-200 dark:border-dark-5">
                        <h2 class="font-medium text-base mr-auto py-5">Boards</h2>
                        <a href="{{ route('users.attachBoard', $user->id) }}" class="button text-white bg-theme-1 shadow-md mr-2">Attach Board</a>
                    </div>
                    <div class="p-5">
                        <div class="tab-content">
                            <table class="table table-report -mt-2">
                                <thead>
                                    <tr>
                                        <th class="text-left whitespace-nowrap">NAME</th>
                                        <th class="text-right whitespace-nowrap">ACTIONS</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($user->boards as $board)
                                        <form class="d-inline" action="{{ route('users.detachBoard', [$user->id, $board->id]) }}" method="post">
                                            @csrf
                                            @method('DELETE')
                                            <tr class="intro-x">
                                                <td class="text-left">{{ $board->name }}</td>
                                                <td class="table-report__action w-56">
                                                    <div class="flex justify-end items-center">
                                                        <button class="flex items-center text-theme-6" data-toggle="modal" data-target="#delete-confirmation-modal"> <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="feather feather-trash-2 w-4 h-4 mr-1"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg> Detach </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        </form>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <!-- END: Boards -->
            @endif
        </div>
    </div>
</div>
@endsection
