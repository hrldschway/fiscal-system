@extends('../layout/' . $layout)

@section('subhead')
<title>User Profile</title>
@endsection

@section('subcontent')
<div class="content">
    <div class="grid grid-cols-12 gap-6">
        <!-- BEGIN: Profile Menu -->
        <div class="col-span-12 lg:col-span-4 xxl:col-span-3 flex lg:block flex-col-reverse">
            <div class="intro-y box mt-5">
                <div class="relative flex items-center p-5">
                    <div class="w-12 h-12 image-fit">
                        <img alt="Midone Tailwind HTML Admin Template" class="rounded-full"
                            src="https://midone-laravel.left4code.com/dist/images/profile-9.jpg">
                    </div>
                    <div class="ml-4 mr-auto">
                        <div class="font-medium text-base">Robert De Niro</div>
                        <div class="text-gray-600">Backend Engineer</div>
                    </div>
                </div>
                <div class="p-5 border-t border-gray-200 dark:border-dark-5">
                    <a class="flex items-center text-theme-1 dark:text-theme-10 font-medium" href="#Personal_Information">
                        <i data-feather="activity" class="report-box__icon text-theme-10 w-4 h-4 mr-2"></i>
                        Personal Information
                    </a>
                    <a class="flex items-center mt-5" href="#Assigned_Task">
                        <i data-feather="list" class="report-box__icon text-theme-10 w-4 h-4 mr-2"></i>
                        Assigned Cards
                    </a>
                    <a class="flex items-center mt-5" href="#Work_Progress">
                        <i data-feather="bar-chart" class="report-box__icon text-theme-10 w-4 h-4 mr-2"></i>
                        Work In Progress
                    </a>
                    <a class="flex items-center mt-5" href="#Completed_Task">
                        <i data-feather="rewind" class="report-box__icon text-theme-10 w-4 h-4 mr-2"></i>
                        Completed Cards
                    </a>
                    <a class="flex items-center mt-5" href="#Account_Settings">
                        <i data-feather="settings" class="report-box__icon text-theme-10 w-4 h-4 mr-2"></i>
                        Account Settings
                    </a>
                </div>
            </div>
        </div>
        <!-- END: Profile Menu -->
        <div class="col-span-12 lg:col-span-8 xxl:col-span-9">
            <!-- BEGIN: Personal Information -->
            <div class="intro-y box mt-5" id="Personal_Information">
                <div class="flex items-center px-5 py-3 border-b border-gray-200 dark:border-dark-5">
                    <h2 class="font-medium text-base mr-auto">Personal Information</h2>
                </div>
                <div class="flex px-5 py-2">
                    <h3 class="font-small text-gray-600 w-40 ">Name: </h3>
                    <h3 class="font-small text-gray-600">askdlasdk </h3>
                </div>

                <div class="flex px-5 py-2">
                    <h3 class="font-small text-gray-600 w-40">Email: </h3>
                    <h3 class="font-small text-gray-600">email@email.com </h3>
                </div>

                <div class="flex px-5 py-2">
                    <h3 class="font-small text-gray-600 w-40">Contact Number: </h3>
                    <h3 class="font-small text-gray-600">09112312312 </h3>
                </div>

                <div class="flex px-5 py-2">
                    <h3 class="font-small text-gray-600 w-40">Department: </h3>
                    <h3 class="font-small text-gray-600">Budget Office </h3>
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
                                <div class="px-5 tns-item tns-slide-cloned" aria-hidden="true" tabindex="-1">
                                    <a href="#">
                                        <div class="font-medium text-lg">Midone Admin Template</div>
                                        <div class="text-gray-700 dark:text-gray-600 mt-2">Lorem Ipsum is simply dummy
                                            text
                                            of the printing and typesetting industry. Lorem Ipsum has been the
                                            industry's
                                            standard dummy text ever since the 1500s.</div>
                                    </a>
                                </div>
                                <div class="px-5 tns-item tns-slide-active" id="projects-item1">
                                    <a href="#">
                                        <div class="font-medium text-lg">sadsadasd</div>
                                        <div class="text-gray-700 dark:text-gray-600 mt-2">Lorem Ipsum is simply dummy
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
                                    <div class="text-gray-600">10:00 AM</div>
                                </div>
                            </div>
                            <div class="flex items-center mt-5">
                                <div class="border-l-2 border-theme-1 pl-4">
                                    <a href="" class="font-medium">Meeting With Client</a>
                                    <div class="text-gray-600">02:00 PM</div>
                                </div>
                            </div>
                            <div class="flex items-center mt-5">
                                <div class="border-l-2 border-theme-1 pl-4">
                                    <a href="" class="font-medium">Create New Repository</a>
                                    <div class="text-gray-600">04:00 PM</div>
                                </div>
                            </div>
                        </div>

                        <a href=""
                            class="button w-40 mx-auto justify-center block bg-gray-200 dark:bg-dark-5 dark:text-gray-300 text-gray-600 mt-5">View
                            More Details</a>
                    </div>
                </div>
            </div>
            <!-- END: Previous Tasks -->
            <!-- BEGIN: Account Settings -->
            <div class="intro-y box mt-5" id="Account_Settings">
                <div class="flex items-center px-5  border-b border-gray-200 dark:border-dark-5">
                    <h2 class="font-medium text-base mr-auto py-5">Account Settings</h2>
                </div>
                <div class="pt-5 mt-5">
                    <div class="flex flex-col lg:flex-row border-b border-gray-200 dark:border-dark-5 pb-5 -mx-5">
                        <div class="flex flex-1 px-5 items-center justify-center lg:justify-start">
                            <div class="pl-5 w-20 h-20 sm:w-24 sm:h-24 flex-none lg:w-32 lg:h-32 image-fit relative">
                                <img alt="Midone Tailwind HTML Admin Template" class="rounded-full"
                                    src="https://midone-laravel.left4code.com/dist/images/profile-13.jpg">
                            </div>
                            <div class="ml-10">
                                <button
                                    class="button w-32 mr-2 mb-2 flex items-center justify-center bg-gray-200 text-gray-600">
                                    <i data-feather="image" class="w-5 h-5 mr-2"></i> Edit Profile Picture
                                </button>
                            </div>
                        </div>
                        <div
                            class="mt-6 lg:mt-0 flex-1 dark:text-gray-300 px-5 border-l border-r border-gray-200 dark:border-dark-5 border-t lg:border-t-0 pt-5 lg:pt-0">
                            <div class="font-medium text-center lg:text-left lg:mt-5">Account Details</div>
                            <div class="flex flex-col justify-center items-center lg:items-start mt-4">
                                <div class="flex justify-around py-2">
                                    <h3 class="font-small text-gray-600 w-40 ">Name: </h3>
                                    <h3 class="font-small text-gray-600 w-40">askdlasdk </h3>
                                    <a class="flex items-center text-theme-1 dark:text-theme-10 font-medium" href="">
                                        <i data-feather="edit" class="report-box__icon text-theme-10 w-4 h-4 mr-2"></i>
                                    </a>
                                </div>
                                <div class="flex justify-around py-2">
                                    <h3 class="font-small text-gray-600 w-40 ">Email: </h3>
                                    <h3 class="font-small text-gray-600 w-40">email@email.com </h3>
                                    <a class="flex items-center text-theme-1 dark:text-theme-10 font-medium" href="">
                                        <i data-feather="edit" class="report-box__icon text-theme-10 w-4 h-4 mr-2"></i>
                                    </a>
                                </div>
                                <div class="flex justify-around py-2">
                                    <h3 class="font-small text-gray-600 w-40 ">Contact N0.: </h3>
                                    <h3 class="font-small text-gray-600 w-40">0965464665 </h3>
                                    <a class="flex items-center text-theme-1 dark:text-theme-10 font-medium" href="">
                                        <i data-feather="edit" class="report-box__icon text-theme-10 w-4 h-4 mr-2"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            <!-- END: Account Settings -->
        </div>
    </div>
</div>
@endsection
