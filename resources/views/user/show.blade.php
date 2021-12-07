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
                    {{-- @if(auth()->user()->isSuperAdmin()) --}}
                        <a class="flex items-center mt-5" href="#roles">
                            <i data-feather="settings" class="report-box__icon text-theme-10 w-4 h-4 mr-2"></i>
                            Roles
                        </a>
                    {{-- @endif --}}

                    {{-- @if(auth()->user()->isSuperAdmin()) --}}
                    <a class="flex items-center mt-5" href="#roles">
                        <i data-feather="clipboard" class="report-box__icon text-theme-10 w-4 h-4 mr-2"></i>
                        Boards
                    </a>
                {{-- @endif --}}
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
                            <div class="tiny-slider py-5  tns-slider tns-carousel tns-subpixel tns-calc tns-horizontal"
                                id="projects" style="transform: translate3d(-40%, 0px, 0px);">
                                @if($user->cards)
                                    @foreach($user->cards as $card)
                                        <div class="px-5 tns-item tns-slide-active" aria-hidden="true" tabindex="-1">
                                            <a href="#">
                                                <div class="font-medium text-lg">{{ $card->payee->name }} - {{ $card->accountCode->name }}</div>
                                                <div class="text-gray-700 dark:text-gray-800 mt-2">{{ $card->remarks }}</div>
                                            </a>
                                        </div>
                                    @endforeach
                                @endif
                                <div class="px-5 tns-item tns-slide-cloned" aria-hidden="true" tabindex="-1">
                                    <a href="#">
                                        <div class="font-medium text-lg">Midone Admin Template</div>
                                        <div class="text-gray-700 dark:text-gray-800 mt-2">Lorem Ipsum is simply dummy
                                            text
                                            of the printing and typesetting industry. Lorem Ipsum has been the
                                            industry's
                                            standard dummy text ever since the 1500s.</div>
                                    </a>
                                </div>
                                <div class="px-5 tns-item tns-slide-active" id="projects-item1">
                                    <a href="#">
                                        <div class="font-medium text-lg">sadsadasd</div>
                                        <div class="text-gray-700 dark:text-gray-800 mt-2">Lorem Ipsum is simply dummy
                                            text
                                            of the printing and typesetting industry. Lorem Ipsum has been the
                                            industry's
                                            standard dummy text ever since the 1500s.</div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- END: Assigned Task -->

            <!-- BEGIN: Work In Progress -->
            <div class="intro-y box mt-5" id="Work_Progress">
                <div class="flex items-center px-5 py-5 sm:py-0 border-b border-gray-200 dark:border-dark-5">
                    <h2 class="font-medium text-base mr-auto py-5">Work In Progress</h2>
                </div>
                <div class="p-5">
                    <div class="tab-content">
                        <div class="tab-content__pane active" id="work-in-progress-new">
                            <div>
                                <div class="flex">
                                    <div class="mr-auto">Pending Cards</div>
                                    <div>20%</div>
                                </div>
                                <div class="w-full h-1 mt-2 bg-gray-400 dark:bg-dark-1 rounded-full">
                                    <div class="w-1/2 h-full bg-theme-1 rounded-full"></div>
                                </div>
                            </div>
                            <div class="mt-5">
                                <div class="flex">
                                    <div class="mr-auto">Completed Cards</div>
                                    <div>20</div>
                                </div>
                                <div class="w-full h-1 mt-2 bg-gray-400 dark:bg-dark-1 rounded-full">
                                    <div class="w-1/4 h-full bg-theme-1 rounded-full"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- END: Work In Progress -->

            <!-- BEGIN: Previous Tasks -->
            <div class="intro-y box mt-5" id="Completed_Cards">
                <div class="flex items-center px-5 py-5 sm:py-0 border-b border-gray-200 dark:border-dark-5">
                    <h2 class="font-medium text-base mr-auto py-5">Completed Cards</h2>
                </div>
                <div class="p-5">
                    <div class="tab-content">
                        <div class="tab-content__pane active" id="latest-tasks-new">
                            <div class="flex items-center">
                                <div class="border-l-2 border-theme-1 pl-4">
                                    <a href="" class="font-medium">Create New Campaign</a>
                                    <div class="text-gray-800">10:00 AM</div>
                                </div>
                            </div>
                            <div class="flex items-center mt-5">
                                <div class="border-l-2 border-theme-1 pl-4">
                                    <a href="" class="font-medium">Meeting With Client</a>
                                    <div class="text-gray-800">02:00 PM</div>
                                </div>
                            </div>
                            <div class="flex items-center mt-5">
                                <div class="border-l-2 border-theme-1 pl-4">
                                    <a href="" class="font-medium">Create New Repository</a>
                                    <div class="text-gray-800">04:00 PM</div>
                                </div>
                            </div>
                        </div>

                        <a href=""
                            class="button w-40 mx-auto justify-center block bg-gray-200 dark:bg-dark-5 dark:text-gray-300 text-gray-800 mt-5">View
                            More Details</a>
                    </div>
                </div>
            </div>
            <!-- END: Previous Tasks -->
            
            {{-- @if(auth()->user()->isSuperAdmin()) --}}
                <!-- BEGIN: Roles -->
                <div class="intro-y box mt-5" id="roles">
                    <div class="flex items-center px-5 py-5 sm:py-0 border-b border-gray-200 dark:border-dark-5">
                        <h2 class="font-medium text-base mr-auto py-5">Roles</h2>

                        @can('attach_user_roles')
                            <a href="{{ route('users.attachRole', $user->id) }}" class="button text-white bg-theme-1 shadow-md mr-2">Attach Role</a>
                        @endcan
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
                                                    @can('attach_user_roles')
                                                        <div class="flex justify-end items-center">
                                                            <button class="flex items-center text-theme-6" data-toggle="modal" data-target="#delete-confirmation-modal"> <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="feather feather-trash-2 w-4 h-4 mr-1"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg> Detach </button>
                                                        </div>
                                                    @endcan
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
            {{-- @endif --}}

                        
            {{-- @if(auth()->user()->isSuperAdmin()) --}}
                <!-- BEGIN: Boards -->
                <div class="intro-y box mt-5" id="boards">
                    <div class="flex items-center px-5 py-5 sm:py-0 border-b border-gray-200 dark:border-dark-5">
                        <h2 class="font-medium text-base mr-auto py-5">Boards</h2>

                        @can('attach_user_boards')
                            <a href="{{ route('users.attachBoard', $user->id) }}" class="button text-white bg-theme-1 shadow-md mr-2">Attach Board</a>
                        @endcan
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
                                                    @can('attach_user_boards')
                                                        <div class="flex justify-end items-center">
                                                            <button class="flex items-center text-theme-6" data-toggle="modal" data-target="#delete-confirmation-modal"> <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="feather feather-trash-2 w-4 h-4 mr-1"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg> Detach </button>
                                                        </div>
                                                    @endcan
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
            {{-- @endif --}}
        </div>
    </div>
</div>
@endsection
