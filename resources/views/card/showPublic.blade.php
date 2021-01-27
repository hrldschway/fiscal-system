@extends('../layout/main')

@section('head')
@yield('subhead')
<title>View | Obligation Request</title>
@endsection

@section('content')
<div class="content">
    <!-- BEGIN: Top Bar -->
    <div class="top-bar">
        <!-- BEGIN: Breadcrumb -->
        <div class="-intro-x breadcrumb mr-auto hidden sm:flex">
            <a href="{{ url()->previous() }}" class="breadcrumb--active flex items-center">
                <i data-feather="arrow-left" class="w-8 h-8"></i>
                <div class="text-lg ml-4">Back</div>
            </a>
        </div>
        <!-- END: Breadcrumb -->
    </div>
    <!-- END: Top Bar -->
    <div class="intro-y flex items-center mt-8">
        <h2 class="text-lg font-medium mr-auto">OBR Tracking Details</h2>
    </div>
    <!-- BEGIN: Profile Info -->
    <div class="intro-y box px-5 pt-5 mt-5">
        <div class="flex flex-col lg:flex-row border-b border-gray-200 dark:border-dark-5 pb-5 -mx-5">
            <div class="flex flex-1 px-5 items-center justify-center lg:justify-start">
                <div class="ml-5">
                    <div class="w-auto text-gray-600 truncate sm:whitespace-normal font-medium text-base">OBR No.
                    </div>
                    <div class="text-lg">{{ $card->reference_number }}</div>
                    <div class="w-auto text-gray-600 truncate sm:whitespace-normal font-medium text-base">OBR Date
                    </div>
                    <div class="text-lg">{{ date('F j, Y ', strtotime($card->created_at)) }}</div>
                </div>
            </div>
            <div
                class="mt-6 lg:mt-0 flex-1 dark:text-gray-300 px-5 border-l border-r border-gray-200 dark:border-dark-5 border-t lg:border-t-0 pt-5 lg:pt-0">  
                <div class="flex flex-col justify-center items-center lg:items-start mt-4">
                    <div class="truncate sm:whitespace-normal flex items-center">
                        <div class="font-medium w-40 text-gray-600">Payee:</div>
                        <div class="font-medium">{{ $card->payeeable->name }}</div>
                    </div>
                    <div class="truncate sm:whitespace-normal flex items-center mt-3">
                        <div class="font-medium w-40 text-gray-600">Office:</div>
                        <div class="font-medium">{{ $card->office }}</div>
                    </div>
                    <div class="truncate sm:whitespace-normal flex items-center mt-3">
                        <div class="font-medium w-40 text-gray-600">Responsibility Center:</div>
                        <div class="font-medium">{{ $card->responsibilityCenter->code}} | {{ $card->responsibilityCenter->title}} |
                            {{ $card->responsibilityCenter->acronym}}</div>
                    </div>
                    <div class="truncate sm:whitespace-normal flex items-center mt-3">
                        <div class="font-medium w-40 text-gray-600">Address:</div>
                        <div class="font-medium">{{ $card->address }}</div>
                    </div>
                </div>
            </div>
            <div
                class="mt-6 lg:mt-0 flex-1 dark:text-gray-300 px-5 border-l border-r border-gray-200 dark:border-dark-5 border-t lg:border-t-0 pt-5 lg:pt-0">
                <div class="flex flex-col justify-center items-center lg:items-start mt-4">
                    <div class="truncate sm:whitespace-normal flex items-center">
                        <div class="font-medium w-40 text-gray-600">FPP:</div>
                        <div class="font-medium">{{ $card->functionProgramProject->name}}</div>
                    </div>
                    <div class="truncate sm:whitespace-normal flex items-center mt-3">
                        <div class="font-medium w-40 text-gray-600">Account Code:</div>
                        <div class="font-medium"> {{ $card->accountCode->code }} | {{ $card->accountCode->account_group }} | {{ $card->accountCode->major_account_group }}</div>
                    </div>
                    <div class="truncate sm:whitespace-normal flex items-center mt-3">
                        <div class="font-medium w-40 text-gray-600">Remarks:</div>
                        <div class="font-medium">{{ $card->remarks}}</div>
                    </div>
                    <div class="truncate sm:whitespace-normal flex items-center mt-3">
                        <div class="font-medium w-40 text-gray-600">Status:</div>
                        <div>
                            @if ($card->state == 'Approved')
                                    <div class="flex justify-center items-center">
                                        <span
                                            class="px-2 py-1 rounded-full bg-theme-1 text-white text-xs">Approved
                                        </span>
                                    </div>
                                @elseif ($card->state == 'In Progress')
                                    <div class="flex justify-center items-center">
                                        <span
                                            class="px-2 py-1 rounded-full bg-theme-9 text-white text-xs">In-progress
                                        </span>
                                    </div>
                                @elseif ($card->state == 'Suspended')
                                    <div class="flex justify-center items-center">
                                        <span
                                            class="px-2 py-1 rounded-full bg-theme-6 text-white text-xs">Suspended
                                        </span>
                                    </div>
                                @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="nav-tabs flex flex-col sm:flex-row justify-center lg:justify-start">
            <a data-toggle="tab" data-target="#profile" href="javascript:;"
                class="py-4 sm:mr-8 flex items-center active">
                <i data-feather="trending-up" class="w-4 h-4 mr-2"></i> Milestone    
            </a>
            <a data-toggle="tab" data-target="#account" href="javascript:;" class="py-4 sm:mr-8 flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                    class="feather feather-shield w-4 h-4 mr-2">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                </svg> DV Information
            </a>
            <a data-toggle="tab" data-target="#change-password" href="javascript:;"
                class="py-4 sm:mr-8 flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                    class="feather feather-lock w-4 h-4 mr-2">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                </svg> Treasury Information
            </a>
            <a data-toggle="tab" data-target="#settings" href="javascript:;" class="py-4 sm:mr-8 flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                    class="feather feather-settings w-4 h-4 mr-2">
                    <circle cx="12" cy="12" r="3"></circle>
                    <path
                        d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z">
                    </path>
                </svg> Settings
            </a>
        </div>
    </div>
    <!-- END: Profile Info -->
    {{-- <div class="tab-content mt-5">
        <div class="tab-content__pane active" id="profile">
            <div class="grid grid-cols-12 gap-6">
                <!-- BEGIN: Latest Uploads -->
                <div class="intro-y box col-span-12 lg:col-span-6">
                    <div class="flex items-center px-5 py-5 sm:py-3 border-b border-gray-200 dark:border-dark-5">
                        <h2 class="font-medium text-base mr-auto">Latest Uploads</h2>
                        <div class="dropdown ml-auto sm:hidden">
                            <a class="dropdown-toggle w-5 h-5 block" href="javascript:;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round"
                                    class="feather feather-more-horizontal w-5 h-5 text-gray-600 dark:text-gray-300">
                                    <circle cx="12" cy="12" r="1"></circle>
                                    <circle cx="19" cy="12" r="1"></circle>
                                    <circle cx="5" cy="12" r="1"></circle>
                                </svg>
                            </a>
                            <div class="dropdown-box w-40">
                                <div class="dropdown-box__content box dark:bg-dark-1 p-2">
                                    <a href="javascript:;"
                                        class="block p-2 transition duration-300 ease-in-out bg-white dark:bg-dark-1 hover:bg-gray-200 dark:hover:bg-dark-2 rounded-md">All
                                        Files</a>
                                </div>
                            </div>
                        </div>
                        <button
                            class="button border text-gray-700 dark:border-dark-5 dark:text-gray-300 hidden sm:flex">All
                            Files</button>
                    </div>
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="file">
                                <a href="" class="w-12 file__icon file__icon--directory"></a>
                            </div>
                            <div class="ml-4">
                                <a class="font-medium" href="">Documentation</a>
                                <div class="text-gray-600 text-xs mt-0.5">40 KB</div>
                            </div>
                            <div class="dropdown ml-auto">
                                <a class="dropdown-toggle w-5 h-5 block" href="javascript:;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                        stroke-linejoin="round"
                                        class="feather feather-more-horizontal w-5 h-5 text-gray-600 dark:text-gray-300">
                                        <circle cx="12" cy="12" r="1"></circle>
                                        <circle cx="19" cy="12" r="1"></circle>
                                        <circle cx="5" cy="12" r="1"></circle>
                                    </svg>
                                </a>
                                <div class="dropdown-box w-40">
                                    <div class="dropdown-box__content box dark:bg-dark-1 p-2">
                                        <a href=""
                                            class="flex items-center block p-2 transition duration-300 ease-in-out bg-white dark:bg-dark-1 hover:bg-gray-200 dark:hover:bg-dark-2 rounded-md">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                                stroke-linecap="round" stroke-linejoin="round"
                                                class="feather feather-users w-4 h-4 mr-2">
                                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                                <circle cx="9" cy="7" r="4"></circle>
                                                <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                            </svg> Share File
                                        </a>
                                        <a href=""
                                            class="flex items-center block p-2 transition duration-300 ease-in-out bg-white dark:bg-dark-1 hover:bg-gray-200 dark:hover:bg-dark-2 rounded-md">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                                stroke-linecap="round" stroke-linejoin="round"
                                                class="feather feather-trash w-4 h-4 mr-2">
                                                <polyline points="3 6 5 6 21 6"></polyline>
                                                <path
                                                    d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2">
                                                </path>
                                            </svg> Delete
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center mt-5">
                            <div class="file">
                                <a href="" class="w-12 file__icon file__icon--file">
                                    <div class="file__icon__file-name text-xs">MP3</div>
                                </a>
                            </div>
                            <div class="ml-4">
                                <a class="font-medium" href="">Celine Dion - Ashes</a>
                                <div class="text-gray-600 text-xs mt-0.5">40 KB</div>
                            </div>
                            <div class="dropdown ml-auto">
                                <a class="dropdown-toggle w-5 h-5 block" href="javascript:;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                        stroke-linejoin="round"
                                        class="feather feather-more-horizontal w-5 h-5 text-gray-600 dark:text-gray-300">
                                        <circle cx="12" cy="12" r="1"></circle>
                                        <circle cx="19" cy="12" r="1"></circle>
                                        <circle cx="5" cy="12" r="1"></circle>
                                    </svg>
                                </a>
                                <div class="dropdown-box w-40">
                                    <div class="dropdown-box__content box dark:bg-dark-1 p-2">
                                        <a href=""
                                            class="flex items-center block p-2 transition duration-300 ease-in-out bg-white dark:bg-dark-1 hover:bg-gray-200 dark:hover:bg-dark-2 rounded-md">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                                stroke-linecap="round" stroke-linejoin="round"
                                                class="feather feather-users w-4 h-4 mr-2">
                                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                                <circle cx="9" cy="7" r="4"></circle>
                                                <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                            </svg> Share File
                                        </a>
                                        <a href=""
                                            class="flex items-center block p-2 transition duration-300 ease-in-out bg-white dark:bg-dark-1 hover:bg-gray-200 dark:hover:bg-dark-2 rounded-md">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                                stroke-linecap="round" stroke-linejoin="round"
                                                class="feather feather-trash w-4 h-4 mr-2">
                                                <polyline points="3 6 5 6 21 6"></polyline>
                                                <path
                                                    d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2">
                                                </path>
                                            </svg> Delete
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center mt-5">
                            <div class="file">
                                <a href="" class="w-12 file__icon file__icon--empty-directory"></a>
                            </div>
                            <div class="ml-4">
                                <a class="font-medium" href="">Resources</a>
                                <div class="text-gray-600 text-xs mt-0.5">0 KB</div>
                            </div>
                            <div class="dropdown ml-auto">
                                <a class="dropdown-toggle w-5 h-5 block" href="javascript:;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                        stroke-linejoin="round"
                                        class="feather feather-more-horizontal w-5 h-5 text-gray-600 dark:text-gray-300">
                                        <circle cx="12" cy="12" r="1"></circle>
                                        <circle cx="19" cy="12" r="1"></circle>
                                        <circle cx="5" cy="12" r="1"></circle>
                                    </svg>
                                </a>
                                <div class="dropdown-box w-40">
                                    <div class="dropdown-box__content box dark:bg-dark-1 p-2">
                                        <a href=""
                                            class="flex items-center block p-2 transition duration-300 ease-in-out bg-white dark:bg-dark-1 hover:bg-gray-200 dark:hover:bg-dark-2 rounded-md">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                                stroke-linecap="round" stroke-linejoin="round"
                                                class="feather feather-users w-4 h-4 mr-2">
                                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                                <circle cx="9" cy="7" r="4"></circle>
                                                <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                            </svg> Share File
                                        </a>
                                        <a href=""
                                            class="flex items-center block p-2 transition duration-300 ease-in-out bg-white dark:bg-dark-1 hover:bg-gray-200 dark:hover:bg-dark-2 rounded-md">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                                stroke-linecap="round" stroke-linejoin="round"
                                                class="feather feather-trash w-4 h-4 mr-2">
                                                <polyline points="3 6 5 6 21 6"></polyline>
                                                <path
                                                    d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2">
                                                </path>
                                            </svg> Delete
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- END: Latest Uploads -->
                <!-- BEGIN: Work In Progress -->
                <div class="intro-y box col-span-12 lg:col-span-6">
                    <div class="flex items-center px-5 py-5 sm:py-0 border-b border-gray-200 dark:border-dark-5">
                        <h2 class="font-medium text-base mr-auto">Work In Progress</h2>
                        <div class="dropdown ml-auto sm:hidden">
                            <a class="dropdown-toggle w-5 h-5 block" href="javascript:;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round"
                                    class="feather feather-more-horizontal w-5 h-5 text-gray-600 dark:text-gray-300">
                                    <circle cx="12" cy="12" r="1"></circle>
                                    <circle cx="19" cy="12" r="1"></circle>
                                    <circle cx="5" cy="12" r="1"></circle>
                                </svg>
                            </a>
                            <div class="nav-tabs dropdown-box w-40">
                                <div class="dropdown-box__content box dark:bg-dark-1 p-2">
                                    <a href="javascript:;" data-toggle="tab" data-target="#new"
                                        class="block p-2 transition duration-300 ease-in-out bg-white dark:bg-dark-1 hover:bg-gray-200 dark:hover:bg-dark-2 rounded-md">New</a>
                                    <a href="javascript:;" data-toggle="tab" data-target="#last-week"
                                        class="block p-2 transition duration-300 ease-in-out bg-white dark:bg-dark-1 hover:bg-gray-200 dark:hover:bg-dark-2 rounded-md">Last
                                        Week</a>
                                </div>
                            </div>
                        </div>
                        <div class="nav-tabs ml-auto hidden sm:flex">
                            <a data-toggle="tab" data-target="#work-in-progress-new" href="javascript:;"
                                class="py-5 ml-6 active">New</a>
                            <a data-toggle="tab" data-target="#work-in-progress-last-week" href="javascript:;"
                                class="py-5 ml-6">Last Week</a>
                        </div>
                    </div>
                    <div class="p-5">
                        <div class="tab-content">
                            <div class="tab-content__pane active" id="work-in-progress-new">
                                <div>
                                    <div class="flex">
                                        <div class="mr-auto">Pending Tasks</div>
                                        <div>20%</div>
                                    </div>
                                    <div class="w-full h-1 mt-2 bg-gray-400 dark:bg-dark-1 rounded-full">
                                        <div class="w-1/2 h-full bg-theme-1 rounded-full"></div>
                                    </div>
                                </div>
                                <div class="mt-5">
                                    <div class="flex">
                                        <div class="mr-auto">Completed Tasks</div>
                                        <div>2 / 20</div>
                                    </div>
                                    <div class="w-full h-1 mt-2 bg-gray-400 dark:bg-dark-1 rounded-full">
                                        <div class="w-1/4 h-full bg-theme-1 rounded-full"></div>
                                    </div>
                                </div>
                                <div class="mt-5">
                                    <div class="flex">
                                        <div class="mr-auto">Tasks In Progress</div>
                                        <div>42</div>
                                    </div>
                                    <div class="w-full h-1 mt-2 bg-gray-400 dark:bg-dark-1 rounded-full">
                                        <div class="w-3/4 h-full bg-theme-1 rounded-full"></div>
                                    </div>
                                </div>
                                <a href=""
                                    class="button w-40 mx-auto justify-center block bg-gray-200 dark:bg-dark-5 dark:text-gray-300 text-gray-600 mt-5">View
                                    More Details</a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- END: Work In Progress -->
                <!-- BEGIN: Daily Sales -->
                <div class="intro-y box col-span-12 lg:col-span-6">
                    <div class="flex items-center px-5 py-5 sm:py-3 border-b border-gray-200 dark:border-dark-5">
                        <h2 class="font-medium text-base mr-auto">Daily Sales</h2>
                        <div class="dropdown ml-auto sm:hidden">
                            <a class="dropdown-toggle w-5 h-5 block" href="javascript:;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round"
                                    class="feather feather-more-horizontal w-5 h-5 text-gray-600 dark:text-gray-300">
                                    <circle cx="12" cy="12" r="1"></circle>
                                    <circle cx="19" cy="12" r="1"></circle>
                                    <circle cx="5" cy="12" r="1"></circle>
                                </svg>
                            </a>
                            <div class="dropdown-box w-40">
                                <div class="dropdown-box__content box dark:bg-dark-1 p-2">
                                    <a href="javascript:;"
                                        class="flex items-center p-2 transition duration-300 ease-in-out bg-white hover:bg-gray-200 rounded-md">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="feather feather-file w-4 h-4 mr-2">
                                            <path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"></path>
                                            <polyline points="13 2 13 9 20 9"></polyline>
                                        </svg> Download Excel
                                    </a>
                                </div>
                            </div>
                        </div>
                        <button
                            class="button border relative flex items-center text-gray-700 dark:border-dark-5 dark:text-gray-300 hidden sm:flex">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" class="feather feather-file w-4 h-4 mr-2">
                                <path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"></path>
                                <polyline points="13 2 13 9 20 9"></polyline>
                            </svg> Download Excel
                        </button>
                    </div>
                    <div class="p-5">
                        <div class="relative flex items-center">
                            <div class="w-12 h-12 flex-none image-fit">
                                <img alt="Midone Tailwind HTML Admin Template" class="rounded-full"
                                    src="https://midone-laravel.left4code.com/dist/images/profile-2.jpg">
                            </div>
                            <div class="ml-4 mr-auto">
                                <a href="" class="font-medium">Johnny Depp</a>
                                <div class="text-gray-600 mr-5 sm:mr-5">Bootstrap 4 HTML Admin Template</div>
                            </div>
                            <div class="font-medium text-gray-700 dark:text-gray-600">+$19</div>
                        </div>
                        <div class="relative flex items-center mt-5">
                            <div class="w-12 h-12 flex-none image-fit">
                                <img alt="Midone Tailwind HTML Admin Template" class="rounded-full"
                                    src="https://midone-laravel.left4code.com/dist/images/profile-2.jpg">
                            </div>
                            <div class="ml-4 mr-auto">
                                <a href="" class="font-medium">Kevin Spacey</a>
                                <div class="text-gray-600 mr-5 sm:mr-5">Tailwind HTML Admin Template</div>
                            </div>
                            <div class="font-medium text-gray-700 dark:text-gray-600">+$25</div>
                        </div>
                        <div class="relative flex items-center mt-5">
                            <div class="w-12 h-12 flex-none image-fit">
                                <img alt="Midone Tailwind HTML Admin Template" class="rounded-full"
                                    src="https://midone-laravel.left4code.com/dist/images/profile-4.jpg">
                            </div>
                            <div class="ml-4 mr-auto">
                                <a href="" class="font-medium">Angelina Jolie</a>
                                <div class="text-gray-600 mr-5 sm:mr-5">Vuejs HTML Admin Template</div>
                            </div>
                            <div class="font-medium text-gray-700 dark:text-gray-600">+$21</div>
                        </div>
                    </div>
                </div>
                <!-- END: Daily Sales -->
                <!-- BEGIN: Latest Tasks -->
                <div class="intro-y box col-span-12 lg:col-span-6">
                    <div class="flex items-center px-5 py-5 sm:py-0 border-b border-gray-200 dark:border-dark-5">
                        <h2 class="font-medium text-base mr-auto">Latest Tasks</h2>
                        <div class="dropdown ml-auto sm:hidden">
                            <a class="dropdown-toggle w-5 h-5 block" href="javascript:;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round"
                                    class="feather feather-more-horizontal w-5 h-5 text-gray-600 dark:text-gray-300">
                                    <circle cx="12" cy="12" r="1"></circle>
                                    <circle cx="19" cy="12" r="1"></circle>
                                    <circle cx="5" cy="12" r="1"></circle>
                                </svg>
                            </a>
                            <div class="nav-tabs dropdown-box w-40">
                                <div class="dropdown-box__content box dark:bg-dark-1 p-2">
                                    <a href="javascript:;" data-toggle="tab" data-target="#new"
                                        class="block p-2 transition duration-300 ease-in-out bg-white dark:bg-dark-1 hover:bg-gray-200 dark:hover:bg-dark-2 rounded-md">New</a>
                                    <a href="javascript:;" data-toggle="tab" data-target="#last-week"
                                        class="block p-2 transition duration-300 ease-in-out bg-white dark:bg-dark-1 hover:bg-gray-200 dark:hover:bg-dark-2 rounded-md">Last
                                        Week</a>
                                </div>
                            </div>
                        </div>
                        <div class="nav-tabs ml-auto hidden sm:flex">
                            <a data-toggle="tab" data-target="#latest-tasks-new" href="javascript:;"
                                class="py-5 ml-6 active">New</a>
                            <a data-toggle="tab" data-target="#latest-tasks-last-week" href="javascript:;"
                                class="py-5 ml-6">Last Week</a>
                        </div>
                    </div>
                    <div class="p-5">
                        <div class="tab-content">
                            <div class="tab-content__pane active" id="latest-tasks-new">
                                <div class="flex items-center">
                                    <div class="border-l-2 border-theme-1 pl-4">
                                        <a href="" class="font-medium">Create New Campaign</a>
                                        <div class="text-gray-600">10:00 AM</div>
                                    </div>
                                    <input class="input input--switch ml-auto border" type="checkbox">
                                </div>
                                <div class="flex items-center mt-5">
                                    <div class="border-l-2 border-theme-1 pl-4">
                                        <a href="" class="font-medium">Meeting With Client</a>
                                        <div class="text-gray-600">02:00 PM</div>
                                    </div>
                                    <input class="input input--switch ml-auto border" type="checkbox">
                                </div>
                                <div class="flex items-center mt-5">
                                    <div class="border-l-2 border-theme-1 pl-4">
                                        <a href="" class="font-medium">Create New Repository</a>
                                        <div class="text-gray-600">04:00 PM</div>
                                    </div>
                                    <input class="input input--switch ml-auto border" type="checkbox">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- END: Latest Tasks -->
                <!-- BEGIN: New Products -->
                <div class="intro-y box col-span-12">
                    <div class="flex items-center px-5 py-3 border-b border-gray-200 dark:border-dark-5">
                        <h2 class="font-medium text-base mr-auto">New Products</h2>
                        <button data-carousel="new-products" data-target="prev"
                            class="tiny-slider-navigator button px-2 border relative flex items-center text-gray-700 dark:text-gray-300 mr-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" class="feather feather-chevron-left w-4 h-4">
                                <polyline points="15 18 9 12 15 6"></polyline>
                            </svg>
                        </button>
                        <button data-carousel="new-products" data-target="next"
                            class="tiny-slider-navigator button px-2 border relative flex items-center text-gray-700 dark:text-gray-300">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" class="feather feather-chevron-right w-4 h-4">
                                <polyline points="9 18 15 12 9 6"></polyline>
                            </svg>
                        </button>
                    </div>
                    <div class="tns-outer" id="new-products-ow"><button type="button" data-action="stop"><span
                                class="tns-visually-hidden">stop animation</span>stop</button>
                        <div class="tns-liveregion tns-visually-hidden" aria-live="polite" aria-atomic="true">slide
                            <span class="current">4</span> of 5</div>
                        <div id="new-products-mw" class="tns-ovh">
                            <div class="tns-inner" id="new-products-iw">
                                <div class="tiny-slider py-5  tns-slider tns-carousel tns-subpixel tns-calc tns-horizontal"
                                    id="new-products" style="transform: translate3d(-42.8571%, 0px, 0px);">
                                    <div class="px-5 tns-item tns-slide-cloned" aria-hidden="true" tabindex="-1">
                                        <div class="flex flex-col lg:flex-row items-center pb-5">
                                            <div
                                                class="flex flex-col sm:flex-row items-center pr-5 lg:border-r border-gray-200 dark:border-dark-5">
                                                <div class="sm:mr-5">
                                                    <div class="w-20 h-20 image-fit">
                                                        <img alt="Midone Tailwind HTML Admin Template"
                                                            class="rounded-full"
                                                            src="https://midone-laravel.left4code.com/dist/images/preview-15.jpg">
                                                    </div>
                                                </div>
                                                <div class="mr-auto text-center sm:text-left mt-3 sm:mt-0">
                                                    <a href="" class="font-medium text-lg">Nike Air Max 270</a>
                                                    <div class="text-gray-600 mt-1 sm:mt-0">Contrary to popular belief,
                                                        Lorem Ipsum is not simply random text. It has roots in a piece
                                                        of classical Latin literature from 45 BC, making it over 20
                                                    </div>
                                                </div>
                                            </div>
                                            <div
                                                class="w-full lg:w-auto mt-6 lg:mt-0 pt-4 lg:pt-0 flex-1 flex items-center justify-center px-5 border-t lg:border-t-0 border-gray-200 dark:border-dark-5">
                                                <div class="text-center rounded-md w-20 py-3">
                                                    <div class="font-medium text-theme-1 dark:text-theme-10 text-xl">61
                                                    </div>
                                                    <div class="text-gray-600">Orders</div>
                                                </div>
                                                <div class="text-center rounded-md w-20 py-3">
                                                    <div class="font-medium text-theme-1 dark:text-theme-10 text-xl">31k
                                                    </div>
                                                    <div class="text-gray-600">Purchases</div>
                                                </div>
                                                <div class="text-center rounded-md w-20 py-3">
                                                    <div class="font-medium text-theme-1 dark:text-theme-10 text-xl">61
                                                    </div>
                                                    <div class="text-gray-600">Reviews</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div
                                            class="flex flex-col sm:flex-row items-center border-t border-gray-200 dark:border-dark-5 pt-5">
                                            <div
                                                class="w-full sm:w-auto flex justify-center sm:justify-start items-center border-b sm:border-b-0 border-gray-200 dark:border-dark-5 pb-5 sm:pb-0">
                                                <div
                                                    class="px-3 py-2 bg-theme-14 dark:bg-dark-5 dark:text-gray-300 text-theme-10 rounded font-medium mr-3">
                                                    17 April 2022</div>
                                                <div class="text-gray-600">Date of Release</div>
                                            </div>
                                            <div class="flex sm:ml-auto mt-5 sm:mt-0">
                                                <button
                                                    class="button w-20 justify-center block bg-gray-200 dark:bg-dark-5 dark:text-gray-300 text-gray-600 ml-auto">Preview</button>
                                                <button
                                                    class="button w-20 justify-center block bg-gray-200 dark:bg-dark-5 dark:text-gray-300 text-gray-600 ml-2">Details</button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="px-5 tns-item" id="new-products-item0" aria-hidden="true" tabindex="-1">
                                        <div class="flex flex-col lg:flex-row items-center pb-5">
                                            <div
                                                class="flex flex-col sm:flex-row items-center pr-5 lg:border-r border-gray-200 dark:border-dark-5">
                                                <div class="sm:mr-5">
                                                    <div class="w-20 h-20 image-fit">
                                                        <img alt="Midone Tailwind HTML Admin Template"
                                                            class="rounded-full"
                                                            src="https://midone-laravel.left4code.com/dist/images/preview-11.jpg">
                                                    </div>
                                                </div>
                                                <div class="mr-auto text-center sm:text-left mt-3 sm:mt-0">
                                                    <a href="" class="font-medium text-lg">Apple MacBook Pro 13</a>
                                                    <div class="text-gray-600 mt-1 sm:mt-0">It is a long established
                                                        fact that a reader will be distracted by the readable content of
                                                        a page when looking at its layout. The point of using Lorem
                                                    </div>
                                                </div>
                                            </div>
                                            <div
                                                class="w-full lg:w-auto mt-6 lg:mt-0 pt-4 lg:pt-0 flex-1 flex items-center justify-center px-5 border-t lg:border-t-0 border-gray-200 dark:border-dark-5">
                                                <div class="text-center rounded-md w-20 py-3">
                                                    <div class="font-medium text-theme-1 dark:text-theme-10 text-xl">97
                                                    </div>
                                                    <div class="text-gray-600">Orders</div>
                                                </div>
                                                <div class="text-center rounded-md w-20 py-3">
                                                    <div class="font-medium text-theme-1 dark:text-theme-10 text-xl">42k
                                                    </div>
                                                    <div class="text-gray-600">Purchases</div>
                                                </div>
                                                <div class="text-center rounded-md w-20 py-3">
                                                    <div class="font-medium text-theme-1 dark:text-theme-10 text-xl">97
                                                    </div>
                                                    <div class="text-gray-600">Reviews</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div
                                            class="flex flex-col sm:flex-row items-center border-t border-gray-200 dark:border-dark-5 pt-5">
                                            <div
                                                class="w-full sm:w-auto flex justify-center sm:justify-start items-center border-b sm:border-b-0 border-gray-200 dark:border-dark-5 pb-5 sm:pb-0">
                                                <div
                                                    class="px-3 py-2 bg-theme-14 dark:bg-dark-5 dark:text-gray-300 text-theme-10 rounded font-medium mr-3">
                                                    28 January 2021</div>
                                                <div class="text-gray-600">Date of Release</div>
                                            </div>
                                            <div class="flex sm:ml-auto mt-5 sm:mt-0">
                                                <button
                                                    class="button w-20 justify-center block bg-gray-200 dark:bg-dark-5 dark:text-gray-300 text-gray-600 ml-auto">Preview</button>
                                                <button
                                                    class="button w-20 justify-center block bg-gray-200 dark:bg-dark-5 dark:text-gray-300 text-gray-600 ml-2">Details</button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="px-5 tns-item" id="new-products-item1" aria-hidden="true" tabindex="-1">
                                        <div class="flex flex-col lg:flex-row items-center pb-5">
                                            <div
                                                class="flex flex-col sm:flex-row items-center pr-5 lg:border-r border-gray-200 dark:border-dark-5">
                                                <div class="sm:mr-5">
                                                    <div class="w-20 h-20 image-fit">
                                                        <img alt="Midone Tailwind HTML Admin Template"
                                                            class="rounded-full"
                                                            src="https://midone-laravel.left4code.com/dist/images/preview-12.jpg">
                                                    </div>
                                                </div>
                                                <div class="mr-auto text-center sm:text-left mt-3 sm:mt-0">
                                                    <a href="" class="font-medium text-lg">Apple MacBook Pro 13</a>
                                                    <div class="text-gray-600 mt-1 sm:mt-0">Lorem Ipsum is simply dummy
                                                        text of the printing and typesetting industry. Lorem Ipsum has
                                                        been the industry's standard dummy text ever since the 1500
                                                    </div>
                                                </div>
                                            </div>
                                            <div
                                                class="w-full lg:w-auto mt-6 lg:mt-0 pt-4 lg:pt-0 flex-1 flex items-center justify-center px-5 border-t lg:border-t-0 border-gray-200 dark:border-dark-5">
                                                <div class="text-center rounded-md w-20 py-3">
                                                    <div class="font-medium text-theme-1 dark:text-theme-10 text-xl">48
                                                    </div>
                                                    <div class="text-gray-600">Orders</div>
                                                </div>
                                                <div class="text-center rounded-md w-20 py-3">
                                                    <div class="font-medium text-theme-1 dark:text-theme-10 text-xl">73k
                                                    </div>
                                                    <div class="text-gray-600">Purchases</div>
                                                </div>
                                                <div class="text-center rounded-md w-20 py-3">
                                                    <div class="font-medium text-theme-1 dark:text-theme-10 text-xl">48
                                                    </div>
                                                    <div class="text-gray-600">Reviews</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div
                                            class="flex flex-col sm:flex-row items-center border-t border-gray-200 dark:border-dark-5 pt-5">
                                            <div
                                                class="w-full sm:w-auto flex justify-center sm:justify-start items-center border-b sm:border-b-0 border-gray-200 dark:border-dark-5 pb-5 sm:pb-0">
                                                <div
                                                    class="px-3 py-2 bg-theme-14 dark:bg-dark-5 dark:text-gray-300 text-theme-10 rounded font-medium mr-3">
                                                    17 April 2020</div>
                                                <div class="text-gray-600">Date of Release</div>
                                            </div>
                                            <div class="flex sm:ml-auto mt-5 sm:mt-0">
                                                <button
                                                    class="button w-20 justify-center block bg-gray-200 dark:bg-dark-5 dark:text-gray-300 text-gray-600 ml-auto">Preview</button>
                                                <button
                                                    class="button w-20 justify-center block bg-gray-200 dark:bg-dark-5 dark:text-gray-300 text-gray-600 ml-2">Details</button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="px-5 tns-item tns-slide-active" id="new-products-item2">
                                        <div class="flex flex-col lg:flex-row items-center pb-5">
                                            <div
                                                class="flex flex-col sm:flex-row items-center pr-5 lg:border-r border-gray-200 dark:border-dark-5">
                                                <div class="sm:mr-5">
                                                    <div class="w-20 h-20 image-fit">
                                                        <img alt="Midone Tailwind HTML Admin Template"
                                                            class="rounded-full"
                                                            src="https://midone-laravel.left4code.com/dist/images/preview-5.jpg">
                                                    </div>
                                                </div>
                                                <div class="mr-auto text-center sm:text-left mt-3 sm:mt-0">
                                                    <a href="" class="font-medium text-lg">Apple MacBook Pro 13</a>
                                                    <div class="text-gray-600 mt-1 sm:mt-0">Contrary to popular belief,
                                                        Lorem Ipsum is not simply random text. It has roots in a piece
                                                        of classical Latin literature from 45 BC, making it over 20
                                                    </div>
                                                </div>
                                            </div>
                                            <div
                                                class="w-full lg:w-auto mt-6 lg:mt-0 pt-4 lg:pt-0 flex-1 flex items-center justify-center px-5 border-t lg:border-t-0 border-gray-200 dark:border-dark-5">
                                                <div class="text-center rounded-md w-20 py-3">
                                                    <div class="font-medium text-theme-1 dark:text-theme-10 text-xl">170
                                                    </div>
                                                    <div class="text-gray-600">Orders</div>
                                                </div>
                                                <div class="text-center rounded-md w-20 py-3">
                                                    <div class="font-medium text-theme-1 dark:text-theme-10 text-xl">38k
                                                    </div>
                                                    <div class="text-gray-600">Purchases</div>
                                                </div>
                                                <div class="text-center rounded-md w-20 py-3">
                                                    <div class="font-medium text-theme-1 dark:text-theme-10 text-xl">170
                                                    </div>
                                                    <div class="text-gray-600">Reviews</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div
                                            class="flex flex-col sm:flex-row items-center border-t border-gray-200 dark:border-dark-5 pt-5">
                                            <div
                                                class="w-full sm:w-auto flex justify-center sm:justify-start items-center border-b sm:border-b-0 border-gray-200 dark:border-dark-5 pb-5 sm:pb-0">
                                                <div
                                                    class="px-3 py-2 bg-theme-14 dark:bg-dark-5 dark:text-gray-300 text-theme-10 rounded font-medium mr-3">
                                                    1 June 2022</div>
                                                <div class="text-gray-600">Date of Release</div>
                                            </div>
                                            <div class="flex sm:ml-auto mt-5 sm:mt-0">
                                                <button
                                                    class="button w-20 justify-center block bg-gray-200 dark:bg-dark-5 dark:text-gray-300 text-gray-600 ml-auto">Preview</button>
                                                <button
                                                    class="button w-20 justify-center block bg-gray-200 dark:bg-dark-5 dark:text-gray-300 text-gray-600 ml-2">Details</button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="px-5 tns-item" id="new-products-item3" aria-hidden="true" tabindex="-1">
                                        <div class="flex flex-col lg:flex-row items-center pb-5">
                                            <div
                                                class="flex flex-col sm:flex-row items-center pr-5 lg:border-r border-gray-200 dark:border-dark-5">
                                                <div class="sm:mr-5">
                                                    <div class="w-20 h-20 image-fit">
                                                        <img alt="Midone Tailwind HTML Admin Template"
                                                            class="rounded-full"
                                                            src="https://midone-laravel.left4code.com/dist/images/preview-8.jpg">
                                                    </div>
                                                </div>
                                                <div class="mr-auto text-center sm:text-left mt-3 sm:mt-0">
                                                    <a href="" class="font-medium text-lg">Nike Air Max 270</a>
                                                    <div class="text-gray-600 mt-1 sm:mt-0">There are many variations of
                                                        passages of Lorem Ipsum available, but the majority have
                                                        suffered alteration in some form, by injected humour, or randomi
                                                    </div>
                                                </div>
                                            </div>
                                            <div
                                                class="w-full lg:w-auto mt-6 lg:mt-0 pt-4 lg:pt-0 flex-1 flex items-center justify-center px-5 border-t lg:border-t-0 border-gray-200 dark:border-dark-5">
                                                <div class="text-center rounded-md w-20 py-3">
                                                    <div class="font-medium text-theme-1 dark:text-theme-10 text-xl">197
                                                    </div>
                                                    <div class="text-gray-600">Orders</div>
                                                </div>
                                                <div class="text-center rounded-md w-20 py-3">
                                                    <div class="font-medium text-theme-1 dark:text-theme-10 text-xl">88k
                                                    </div>
                                                    <div class="text-gray-600">Purchases</div>
                                                </div>
                                                <div class="text-center rounded-md w-20 py-3">
                                                    <div class="font-medium text-theme-1 dark:text-theme-10 text-xl">197
                                                    </div>
                                                    <div class="text-gray-600">Reviews</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div
                                            class="flex flex-col sm:flex-row items-center border-t border-gray-200 dark:border-dark-5 pt-5">
                                            <div
                                                class="w-full sm:w-auto flex justify-center sm:justify-start items-center border-b sm:border-b-0 border-gray-200 dark:border-dark-5 pb-5 sm:pb-0">
                                                <div
                                                    class="px-3 py-2 bg-theme-14 dark:bg-dark-5 dark:text-gray-300 text-theme-10 rounded font-medium mr-3">
                                                    27 May 2022</div>
                                                <div class="text-gray-600">Date of Release</div>
                                            </div>
                                            <div class="flex sm:ml-auto mt-5 sm:mt-0">
                                                <button
                                                    class="button w-20 justify-center block bg-gray-200 dark:bg-dark-5 dark:text-gray-300 text-gray-600 ml-auto">Preview</button>
                                                <button
                                                    class="button w-20 justify-center block bg-gray-200 dark:bg-dark-5 dark:text-gray-300 text-gray-600 ml-2">Details</button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="px-5 tns-item" id="new-products-item4" aria-hidden="true" tabindex="-1">
                                        <div class="flex flex-col lg:flex-row items-center pb-5">
                                            <div
                                                class="flex flex-col sm:flex-row items-center pr-5 lg:border-r border-gray-200 dark:border-dark-5">
                                                <div class="sm:mr-5">
                                                    <div class="w-20 h-20 image-fit">
                                                        <img alt="Midone Tailwind HTML Admin Template"
                                                            class="rounded-full"
                                                            src="https://midone-laravel.left4code.com/dist/images/preview-15.jpg">
                                                    </div>
                                                </div>
                                                <div class="mr-auto text-center sm:text-left mt-3 sm:mt-0">
                                                    <a href="" class="font-medium text-lg">Nike Air Max 270</a>
                                                    <div class="text-gray-600 mt-1 sm:mt-0">Contrary to popular belief,
                                                        Lorem Ipsum is not simply random text. It has roots in a piece
                                                        of classical Latin literature from 45 BC, making it over 20
                                                    </div>
                                                </div>
                                            </div>
                                            <div
                                                class="w-full lg:w-auto mt-6 lg:mt-0 pt-4 lg:pt-0 flex-1 flex items-center justify-center px-5 border-t lg:border-t-0 border-gray-200 dark:border-dark-5">
                                                <div class="text-center rounded-md w-20 py-3">
                                                    <div class="font-medium text-theme-1 dark:text-theme-10 text-xl">61
                                                    </div>
                                                    <div class="text-gray-600">Orders</div>
                                                </div>
                                                <div class="text-center rounded-md w-20 py-3">
                                                    <div class="font-medium text-theme-1 dark:text-theme-10 text-xl">31k
                                                    </div>
                                                    <div class="text-gray-600">Purchases</div>
                                                </div>
                                                <div class="text-center rounded-md w-20 py-3">
                                                    <div class="font-medium text-theme-1 dark:text-theme-10 text-xl">61
                                                    </div>
                                                    <div class="text-gray-600">Reviews</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div
                                            class="flex flex-col sm:flex-row items-center border-t border-gray-200 dark:border-dark-5 pt-5">
                                            <div
                                                class="w-full sm:w-auto flex justify-center sm:justify-start items-center border-b sm:border-b-0 border-gray-200 dark:border-dark-5 pb-5 sm:pb-0">
                                                <div
                                                    class="px-3 py-2 bg-theme-14 dark:bg-dark-5 dark:text-gray-300 text-theme-10 rounded font-medium mr-3">
                                                    17 April 2022</div>
                                                <div class="text-gray-600">Date of Release</div>
                                            </div>
                                            <div class="flex sm:ml-auto mt-5 sm:mt-0">
                                                <button
                                                    class="button w-20 justify-center block bg-gray-200 dark:bg-dark-5 dark:text-gray-300 text-gray-600 ml-auto">Preview</button>
                                                <button
                                                    class="button w-20 justify-center block bg-gray-200 dark:bg-dark-5 dark:text-gray-300 text-gray-600 ml-2">Details</button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="px-5 tns-item tns-slide-cloned" aria-hidden="true" tabindex="-1">
                                        <div class="flex flex-col lg:flex-row items-center pb-5">
                                            <div
                                                class="flex flex-col sm:flex-row items-center pr-5 lg:border-r border-gray-200 dark:border-dark-5">
                                                <div class="sm:mr-5">
                                                    <div class="w-20 h-20 image-fit">
                                                        <img alt="Midone Tailwind HTML Admin Template"
                                                            class="rounded-full"
                                                            src="https://midone-laravel.left4code.com/dist/images/preview-11.jpg">
                                                    </div>
                                                </div>
                                                <div class="mr-auto text-center sm:text-left mt-3 sm:mt-0">
                                                    <a href="" class="font-medium text-lg">Apple MacBook Pro 13</a>
                                                    <div class="text-gray-600 mt-1 sm:mt-0">It is a long established
                                                        fact that a reader will be distracted by the readable content of
                                                        a page when looking at its layout. The point of using Lorem
                                                    </div>
                                                </div>
                                            </div>
                                            <div
                                                class="w-full lg:w-auto mt-6 lg:mt-0 pt-4 lg:pt-0 flex-1 flex items-center justify-center px-5 border-t lg:border-t-0 border-gray-200 dark:border-dark-5">
                                                <div class="text-center rounded-md w-20 py-3">
                                                    <div class="font-medium text-theme-1 dark:text-theme-10 text-xl">97
                                                    </div>
                                                    <div class="text-gray-600">Orders</div>
                                                </div>
                                                <div class="text-center rounded-md w-20 py-3">
                                                    <div class="font-medium text-theme-1 dark:text-theme-10 text-xl">42k
                                                    </div>
                                                    <div class="text-gray-600">Purchases</div>
                                                </div>
                                                <div class="text-center rounded-md w-20 py-3">
                                                    <div class="font-medium text-theme-1 dark:text-theme-10 text-xl">97
                                                    </div>
                                                    <div class="text-gray-600">Reviews</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div
                                            class="flex flex-col sm:flex-row items-center border-t border-gray-200 dark:border-dark-5 pt-5">
                                            <div
                                                class="w-full sm:w-auto flex justify-center sm:justify-start items-center border-b sm:border-b-0 border-gray-200 dark:border-dark-5 pb-5 sm:pb-0">
                                                <div
                                                    class="px-3 py-2 bg-theme-14 dark:bg-dark-5 dark:text-gray-300 text-theme-10 rounded font-medium mr-3">
                                                    28 January 2021</div>
                                                <div class="text-gray-600">Date of Release</div>
                                            </div>
                                            <div class="flex sm:ml-auto mt-5 sm:mt-0">
                                                <button
                                                    class="button w-20 justify-center block bg-gray-200 dark:bg-dark-5 dark:text-gray-300 text-gray-600 ml-auto">Preview</button>
                                                <button
                                                    class="button w-20 justify-center block bg-gray-200 dark:bg-dark-5 dark:text-gray-300 text-gray-600 ml-2">Details</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- END: New Products -->
                <!-- BEGIN: New Authors -->
                <div class="intro-y box col-span-12">
                    <div class="flex items-center px-5 py-3 border-b border-gray-200 dark:border-dark-5">
                        <h2 class="font-medium text-base mr-auto">New Authors</h2>
                        <button data-carousel="new-authors" data-target="prev"
                            class="tiny-slider-navigator button px-2 border relative flex items-center text-gray-700 dark:text-gray-300 mr-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" class="feather feather-chevron-left w-4 h-4">
                                <polyline points="15 18 9 12 15 6"></polyline>
                            </svg>
                        </button>
                        <button data-carousel="new-authors" data-target="next"
                            class="tiny-slider-navigator button px-2 border relative flex items-center text-gray-700 dark:text-gray-300">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" class="feather feather-chevron-right w-4 h-4">
                                <polyline points="9 18 15 12 9 6"></polyline>
                            </svg>
                        </button>
                    </div>
                    <div class="tns-outer" id="new-authors-ow"><button type="button" data-action="stop"><span
                                class="tns-visually-hidden">stop animation</span>stop</button>
                        <div class="tns-liveregion tns-visually-hidden" aria-live="polite" aria-atomic="true">slide
                            <span class="current">4</span> of 5</div>
                        <div id="new-authors-mw" class="tns-ovh">
                            <div class="tns-inner" id="new-authors-iw">
                                <div class="tiny-slider py-5  tns-slider tns-carousel tns-subpixel tns-calc tns-horizontal"
                                    id="new-authors" style="transform: translate3d(-42.8571%, 0px, 0px);">
                                    <div class="px-5 tns-item tns-slide-cloned" aria-hidden="true" tabindex="-1">
                                        <div class="flex flex-col lg:flex-row items-center pb-5">
                                            <div
                                                class="flex-1 flex flex-col sm:flex-row items-center pr-5 lg:border-r border-gray-200 dark:border-dark-5">
                                                <div class="sm:mr-5">
                                                    <div class="w-20 h-20 image-fit">
                                                        <img alt="Midone Tailwind HTML Admin Template"
                                                            class="rounded-full"
                                                            src="https://midone-laravel.left4code.com/dist/images/profile-1.jpg">
                                                    </div>
                                                </div>
                                                <div class="mr-auto text-center sm:text-left mt-3 sm:mt-0">
                                                    <a href="" class="font-medium text-lg">Arnold Schwarzenegger</a>
                                                    <div class="text-gray-600 mt-1 sm:mt-0">Frontend Engineer</div>
                                                </div>
                                            </div>
                                            <div
                                                class="w-full lg:w-auto mt-6 lg:mt-0 pt-4 lg:pt-0 flex-1 flex flex-col justify-center items-center lg:items-start px-5 border-t lg:border-t-0 border-gray-200 dark:border-dark-5">
                                                <div class="flex items-center">
                                                    <a href=""
                                                        class="w-8 h-8 rounded-full flex items-center justify-center border mr-2 text-gray-500">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                            stroke-width="1.5" stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            class="feather feather-facebook w-3 h-3 fill-current">
                                                            <path
                                                                d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z">
                                                            </path>
                                                        </svg>
                                                    </a>
                                                    arnoldschwarzenegger@left4code.com
                                                </div>
                                                <div class="flex items-center mt-2">
                                                    <a href=""
                                                        class="w-8 h-8 rounded-full flex items-center justify-center border mr-2 text-gray-500">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                            stroke-width="1.5" stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            class="feather feather-twitter w-3 h-3 fill-current">
                                                            <path
                                                                d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z">
                                                            </path>
                                                        </svg>
                                                    </a>
                                                    Arnold Schwarzenegger
                                                </div>
                                            </div>
                                        </div>
                                        <div
                                            class="flex flex-col sm:flex-row items-center border-t border-gray-200 dark:border-dark-5 pt-5">
                                            <div
                                                class="w-full sm:w-auto flex justify-center sm:justify-start items-center border-b sm:border-b-0 border-gray-200 dark:border-dark-5 pb-5 sm:pb-0">
                                                <div
                                                    class="px-3 py-2 bg-theme-14 dark:bg-dark-5 dark:text-gray-300 text-theme-10 rounded font-medium mr-3">
                                                    17 April 2022</div>
                                                <div class="text-gray-600">Joined Date</div>
                                            </div>
                                            <div class="flex sm:ml-auto mt-5 sm:mt-0">
                                                <button
                                                    class="button w-20 justify-center block bg-gray-200 dark:bg-dark-5 dark:text-gray-300 text-gray-600 ml-auto">Message</button>
                                                <button
                                                    class="button w-20 justify-center block bg-gray-200 dark:bg-dark-5 dark:text-gray-300 text-gray-600 ml-2">Profile</button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="px-5 tns-item" id="new-authors-item0" aria-hidden="true" tabindex="-1">
                                        <div class="flex flex-col lg:flex-row items-center pb-5">
                                            <div
                                                class="flex-1 flex flex-col sm:flex-row items-center pr-5 lg:border-r border-gray-200 dark:border-dark-5">
                                                <div class="sm:mr-5">
                                                    <div class="w-20 h-20 image-fit">
                                                        <img alt="Midone Tailwind HTML Admin Template"
                                                            class="rounded-full"
                                                            src="https://midone-laravel.left4code.com/dist/images/profile-2.jpg">
                                                    </div>
                                                </div>
                                                <div class="mr-auto text-center sm:text-left mt-3 sm:mt-0">
                                                    <a href="" class="font-medium text-lg">Johnny Depp</a>
                                                    <div class="text-gray-600 mt-1 sm:mt-0">Frontend Engineer</div>
                                                </div>
                                            </div>
                                            <div
                                                class="w-full lg:w-auto mt-6 lg:mt-0 pt-4 lg:pt-0 flex-1 flex flex-col justify-center items-center lg:items-start px-5 border-t lg:border-t-0 border-gray-200 dark:border-dark-5">
                                                <div class="flex items-center">
                                                    <a href=""
                                                        class="w-8 h-8 rounded-full flex items-center justify-center border mr-2 text-gray-500">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                            stroke-width="1.5" stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            class="feather feather-facebook w-3 h-3 fill-current">
                                                            <path
                                                                d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z">
                                                            </path>
                                                        </svg>
                                                    </a>
                                                    johnnydepp@left4code.com
                                                </div>
                                                <div class="flex items-center mt-2">
                                                    <a href=""
                                                        class="w-8 h-8 rounded-full flex items-center justify-center border mr-2 text-gray-500">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                            stroke-width="1.5" stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            class="feather feather-twitter w-3 h-3 fill-current">
                                                            <path
                                                                d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z">
                                                            </path>
                                                        </svg>
                                                    </a>
                                                    Johnny Depp
                                                </div>
                                            </div>
                                        </div>
                                        <div
                                            class="flex flex-col sm:flex-row items-center border-t border-gray-200 dark:border-dark-5 pt-5">
                                            <div
                                                class="w-full sm:w-auto flex justify-center sm:justify-start items-center border-b sm:border-b-0 border-gray-200 dark:border-dark-5 pb-5 sm:pb-0">
                                                <div
                                                    class="px-3 py-2 bg-theme-14 dark:bg-dark-5 dark:text-gray-300 text-theme-10 rounded font-medium mr-3">
                                                    28 January 2021</div>
                                                <div class="text-gray-600">Joined Date</div>
                                            </div>
                                            <div class="flex sm:ml-auto mt-5 sm:mt-0">
                                                <button
                                                    class="button w-20 justify-center block bg-gray-200 dark:bg-dark-5 dark:text-gray-300 text-gray-600 ml-auto">Message</button>
                                                <button
                                                    class="button w-20 justify-center block bg-gray-200 dark:bg-dark-5 dark:text-gray-300 text-gray-600 ml-2">Profile</button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="px-5 tns-item" id="new-authors-item1" aria-hidden="true" tabindex="-1">
                                        <div class="flex flex-col lg:flex-row items-center pb-5">
                                            <div
                                                class="flex-1 flex flex-col sm:flex-row items-center pr-5 lg:border-r border-gray-200 dark:border-dark-5">
                                                <div class="sm:mr-5">
                                                    <div class="w-20 h-20 image-fit">
                                                        <img alt="Midone Tailwind HTML Admin Template"
                                                            class="rounded-full"
                                                            src="https://midone-laravel.left4code.com/dist/images/profile-2.jpg">
                                                    </div>
                                                </div>
                                                <div class="mr-auto text-center sm:text-left mt-3 sm:mt-0">
                                                    <a href="" class="font-medium text-lg">Kevin Spacey</a>
                                                    <div class="text-gray-600 mt-1 sm:mt-0">Software Engineer</div>
                                                </div>
                                            </div>
                                            <div
                                                class="w-full lg:w-auto mt-6 lg:mt-0 pt-4 lg:pt-0 flex-1 flex flex-col justify-center items-center lg:items-start px-5 border-t lg:border-t-0 border-gray-200 dark:border-dark-5">
                                                <div class="flex items-center">
                                                    <a href=""
                                                        class="w-8 h-8 rounded-full flex items-center justify-center border mr-2 text-gray-500">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                            stroke-width="1.5" stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            class="feather feather-facebook w-3 h-3 fill-current">
                                                            <path
                                                                d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z">
                                                            </path>
                                                        </svg>
                                                    </a>
                                                    kevinspacey@left4code.com
                                                </div>
                                                <div class="flex items-center mt-2">
                                                    <a href=""
                                                        class="w-8 h-8 rounded-full flex items-center justify-center border mr-2 text-gray-500">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                            stroke-width="1.5" stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            class="feather feather-twitter w-3 h-3 fill-current">
                                                            <path
                                                                d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z">
                                                            </path>
                                                        </svg>
                                                    </a>
                                                    Kevin Spacey
                                                </div>
                                            </div>
                                        </div>
                                        <div
                                            class="flex flex-col sm:flex-row items-center border-t border-gray-200 dark:border-dark-5 pt-5">
                                            <div
                                                class="w-full sm:w-auto flex justify-center sm:justify-start items-center border-b sm:border-b-0 border-gray-200 dark:border-dark-5 pb-5 sm:pb-0">
                                                <div
                                                    class="px-3 py-2 bg-theme-14 dark:bg-dark-5 dark:text-gray-300 text-theme-10 rounded font-medium mr-3">
                                                    17 April 2020</div>
                                                <div class="text-gray-600">Joined Date</div>
                                            </div>
                                            <div class="flex sm:ml-auto mt-5 sm:mt-0">
                                                <button
                                                    class="button w-20 justify-center block bg-gray-200 dark:bg-dark-5 dark:text-gray-300 text-gray-600 ml-auto">Message</button>
                                                <button
                                                    class="button w-20 justify-center block bg-gray-200 dark:bg-dark-5 dark:text-gray-300 text-gray-600 ml-2">Profile</button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="px-5 tns-item tns-slide-active" id="new-authors-item2">
                                        <div class="flex flex-col lg:flex-row items-center pb-5">
                                            <div
                                                class="flex-1 flex flex-col sm:flex-row items-center pr-5 lg:border-r border-gray-200 dark:border-dark-5">
                                                <div class="sm:mr-5">
                                                    <div class="w-20 h-20 image-fit">
                                                        <img alt="Midone Tailwind HTML Admin Template"
                                                            class="rounded-full"
                                                            src="https://midone-laravel.left4code.com/dist/images/profile-4.jpg">
                                                    </div>
                                                </div>
                                                <div class="mr-auto text-center sm:text-left mt-3 sm:mt-0">
                                                    <a href="" class="font-medium text-lg">Angelina Jolie</a>
                                                    <div class="text-gray-600 mt-1 sm:mt-0">DevOps Engineer</div>
                                                </div>
                                            </div>
                                            <div
                                                class="w-full lg:w-auto mt-6 lg:mt-0 pt-4 lg:pt-0 flex-1 flex flex-col justify-center items-center lg:items-start px-5 border-t lg:border-t-0 border-gray-200 dark:border-dark-5">
                                                <div class="flex items-center">
                                                    <a href=""
                                                        class="w-8 h-8 rounded-full flex items-center justify-center border mr-2 text-gray-500">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                            stroke-width="1.5" stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            class="feather feather-facebook w-3 h-3 fill-current">
                                                            <path
                                                                d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z">
                                                            </path>
                                                        </svg>
                                                    </a>
                                                    angelinajolie@left4code.com
                                                </div>
                                                <div class="flex items-center mt-2">
                                                    <a href=""
                                                        class="w-8 h-8 rounded-full flex items-center justify-center border mr-2 text-gray-500">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                            stroke-width="1.5" stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            class="feather feather-twitter w-3 h-3 fill-current">
                                                            <path
                                                                d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z">
                                                            </path>
                                                        </svg>
                                                    </a>
                                                    Angelina Jolie
                                                </div>
                                            </div>
                                        </div>
                                        <div
                                            class="flex flex-col sm:flex-row items-center border-t border-gray-200 dark:border-dark-5 pt-5">
                                            <div
                                                class="w-full sm:w-auto flex justify-center sm:justify-start items-center border-b sm:border-b-0 border-gray-200 dark:border-dark-5 pb-5 sm:pb-0">
                                                <div
                                                    class="px-3 py-2 bg-theme-14 dark:bg-dark-5 dark:text-gray-300 text-theme-10 rounded font-medium mr-3">
                                                    1 June 2022</div>
                                                <div class="text-gray-600">Joined Date</div>
                                            </div>
                                            <div class="flex sm:ml-auto mt-5 sm:mt-0">
                                                <button
                                                    class="button w-20 justify-center block bg-gray-200 dark:bg-dark-5 dark:text-gray-300 text-gray-600 ml-auto">Message</button>
                                                <button
                                                    class="button w-20 justify-center block bg-gray-200 dark:bg-dark-5 dark:text-gray-300 text-gray-600 ml-2">Profile</button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="px-5 tns-item" id="new-authors-item3" aria-hidden="true" tabindex="-1">
                                        <div class="flex flex-col lg:flex-row items-center pb-5">
                                            <div
                                                class="flex-1 flex flex-col sm:flex-row items-center pr-5 lg:border-r border-gray-200 dark:border-dark-5">
                                                <div class="sm:mr-5">
                                                    <div class="w-20 h-20 image-fit">
                                                        <img alt="Midone Tailwind HTML Admin Template"
                                                            class="rounded-full"
                                                            src="https://midone-laravel.left4code.com/dist/images/profile-8.jpg">
                                                    </div>
                                                </div>
                                                <div class="mr-auto text-center sm:text-left mt-3 sm:mt-0">
                                                    <a href="" class="font-medium text-lg">Tom Cruise</a>
                                                    <div class="text-gray-600 mt-1 sm:mt-0">Software Engineer</div>
                                                </div>
                                            </div>
                                            <div
                                                class="w-full lg:w-auto mt-6 lg:mt-0 pt-4 lg:pt-0 flex-1 flex flex-col justify-center items-center lg:items-start px-5 border-t lg:border-t-0 border-gray-200 dark:border-dark-5">
                                                <div class="flex items-center">
                                                    <a href=""
                                                        class="w-8 h-8 rounded-full flex items-center justify-center border mr-2 text-gray-500">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                            stroke-width="1.5" stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            class="feather feather-facebook w-3 h-3 fill-current">
                                                            <path
                                                                d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z">
                                                            </path>
                                                        </svg>
                                                    </a>
                                                    tomcruise@left4code.com
                                                </div>
                                                <div class="flex items-center mt-2">
                                                    <a href=""
                                                        class="w-8 h-8 rounded-full flex items-center justify-center border mr-2 text-gray-500">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                            stroke-width="1.5" stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            class="feather feather-twitter w-3 h-3 fill-current">
                                                            <path
                                                                d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z">
                                                            </path>
                                                        </svg>
                                                    </a>
                                                    Tom Cruise
                                                </div>
                                            </div>
                                        </div>
                                        <div
                                            class="flex flex-col sm:flex-row items-center border-t border-gray-200 dark:border-dark-5 pt-5">
                                            <div
                                                class="w-full sm:w-auto flex justify-center sm:justify-start items-center border-b sm:border-b-0 border-gray-200 dark:border-dark-5 pb-5 sm:pb-0">
                                                <div
                                                    class="px-3 py-2 bg-theme-14 dark:bg-dark-5 dark:text-gray-300 text-theme-10 rounded font-medium mr-3">
                                                    27 May 2022</div>
                                                <div class="text-gray-600">Joined Date</div>
                                            </div>
                                            <div class="flex sm:ml-auto mt-5 sm:mt-0">
                                                <button
                                                    class="button w-20 justify-center block bg-gray-200 dark:bg-dark-5 dark:text-gray-300 text-gray-600 ml-auto">Message</button>
                                                <button
                                                    class="button w-20 justify-center block bg-gray-200 dark:bg-dark-5 dark:text-gray-300 text-gray-600 ml-2">Profile</button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="px-5 tns-item" id="new-authors-item4" aria-hidden="true" tabindex="-1">
                                        <div class="flex flex-col lg:flex-row items-center pb-5">
                                            <div
                                                class="flex-1 flex flex-col sm:flex-row items-center pr-5 lg:border-r border-gray-200 dark:border-dark-5">
                                                <div class="sm:mr-5">
                                                    <div class="w-20 h-20 image-fit">
                                                        <img alt="Midone Tailwind HTML Admin Template"
                                                            class="rounded-full"
                                                            src="https://midone-laravel.left4code.com/dist/images/profile-1.jpg">
                                                    </div>
                                                </div>
                                                <div class="mr-auto text-center sm:text-left mt-3 sm:mt-0">
                                                    <a href="" class="font-medium text-lg">Arnold Schwarzenegger</a>
                                                    <div class="text-gray-600 mt-1 sm:mt-0">Frontend Engineer</div>
                                                </div>
                                            </div>
                                            <div
                                                class="w-full lg:w-auto mt-6 lg:mt-0 pt-4 lg:pt-0 flex-1 flex flex-col justify-center items-center lg:items-start px-5 border-t lg:border-t-0 border-gray-200 dark:border-dark-5">
                                                <div class="flex items-center">
                                                    <a href=""
                                                        class="w-8 h-8 rounded-full flex items-center justify-center border mr-2 text-gray-500">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                            stroke-width="1.5" stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            class="feather feather-facebook w-3 h-3 fill-current">
                                                            <path
                                                                d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z">
                                                            </path>
                                                        </svg>
                                                    </a>
                                                    arnoldschwarzenegger@left4code.com
                                                </div>
                                                <div class="flex items-center mt-2">
                                                    <a href=""
                                                        class="w-8 h-8 rounded-full flex items-center justify-center border mr-2 text-gray-500">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                            stroke-width="1.5" stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            class="feather feather-twitter w-3 h-3 fill-current">
                                                            <path
                                                                d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z">
                                                            </path>
                                                        </svg>
                                                    </a>
                                                    Arnold Schwarzenegger
                                                </div>
                                            </div>
                                        </div>
                                        <div
                                            class="flex flex-col sm:flex-row items-center border-t border-gray-200 dark:border-dark-5 pt-5">
                                            <div
                                                class="w-full sm:w-auto flex justify-center sm:justify-start items-center border-b sm:border-b-0 border-gray-200 dark:border-dark-5 pb-5 sm:pb-0">
                                                <div
                                                    class="px-3 py-2 bg-theme-14 dark:bg-dark-5 dark:text-gray-300 text-theme-10 rounded font-medium mr-3">
                                                    17 April 2022</div>
                                                <div class="text-gray-600">Joined Date</div>
                                            </div>
                                            <div class="flex sm:ml-auto mt-5 sm:mt-0">
                                                <button
                                                    class="button w-20 justify-center block bg-gray-200 dark:bg-dark-5 dark:text-gray-300 text-gray-600 ml-auto">Message</button>
                                                <button
                                                    class="button w-20 justify-center block bg-gray-200 dark:bg-dark-5 dark:text-gray-300 text-gray-600 ml-2">Profile</button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="px-5 tns-item tns-slide-cloned" aria-hidden="true" tabindex="-1">
                                        <div class="flex flex-col lg:flex-row items-center pb-5">
                                            <div
                                                class="flex-1 flex flex-col sm:flex-row items-center pr-5 lg:border-r border-gray-200 dark:border-dark-5">
                                                <div class="sm:mr-5">
                                                    <div class="w-20 h-20 image-fit">
                                                        <img alt="Midone Tailwind HTML Admin Template"
                                                            class="rounded-full"
                                                            src="https://midone-laravel.left4code.com/dist/images/profile-2.jpg">
                                                    </div>
                                                </div>
                                                <div class="mr-auto text-center sm:text-left mt-3 sm:mt-0">
                                                    <a href="" class="font-medium text-lg">Johnny Depp</a>
                                                    <div class="text-gray-600 mt-1 sm:mt-0">Frontend Engineer</div>
                                                </div>
                                            </div>
                                            <div
                                                class="w-full lg:w-auto mt-6 lg:mt-0 pt-4 lg:pt-0 flex-1 flex flex-col justify-center items-center lg:items-start px-5 border-t lg:border-t-0 border-gray-200 dark:border-dark-5">
                                                <div class="flex items-center">
                                                    <a href=""
                                                        class="w-8 h-8 rounded-full flex items-center justify-center border mr-2 text-gray-500">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                            stroke-width="1.5" stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            class="feather feather-facebook w-3 h-3 fill-current">
                                                            <path
                                                                d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z">
                                                            </path>
                                                        </svg>
                                                    </a>
                                                    johnnydepp@left4code.com
                                                </div>
                                                <div class="flex items-center mt-2">
                                                    <a href=""
                                                        class="w-8 h-8 rounded-full flex items-center justify-center border mr-2 text-gray-500">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                            stroke-width="1.5" stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            class="feather feather-twitter w-3 h-3 fill-current">
                                                            <path
                                                                d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z">
                                                            </path>
                                                        </svg>
                                                    </a>
                                                    Johnny Depp
                                                </div>
                                            </div>
                                        </div>
                                        <div
                                            class="flex flex-col sm:flex-row items-center border-t border-gray-200 dark:border-dark-5 pt-5">
                                            <div
                                                class="w-full sm:w-auto flex justify-center sm:justify-start items-center border-b sm:border-b-0 border-gray-200 dark:border-dark-5 pb-5 sm:pb-0">
                                                <div
                                                    class="px-3 py-2 bg-theme-14 dark:bg-dark-5 dark:text-gray-300 text-theme-10 rounded font-medium mr-3">
                                                    28 January 2021</div>
                                                <div class="text-gray-600">Joined Date</div>
                                            </div>
                                            <div class="flex sm:ml-auto mt-5 sm:mt-0">
                                                <button
                                                    class="button w-20 justify-center block bg-gray-200 dark:bg-dark-5 dark:text-gray-300 text-gray-600 ml-auto">Message</button>
                                                <button
                                                    class="button w-20 justify-center block bg-gray-200 dark:bg-dark-5 dark:text-gray-300 text-gray-600 ml-2">Profile</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- END: New Authors -->
            </div>
        </div>
    </div> --}}
</div>
@endsection
