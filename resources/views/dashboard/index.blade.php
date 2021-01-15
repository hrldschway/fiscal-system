@extends('../layout/' . $layout)

@section('subhead')
<title>Dashboard - Fiscal System</title>
@endsection

@section('subcontent')
<div class="grid grid-cols-12 ">
    <div class="col-span-12 xxl:col-span-9 grid grid-cols-12 gap-6">
        <!-- BEGIN: General Report -->
        <div class="col-span-12 mt-8">
            <div class="intro-y flex items-center h-10">
                <h2 class="text-lg font-medium truncate mr-5">General Report</h2>
                <a href="" class="ml-auto flex text-theme-1 dark:text-theme-10">
                    <i data-feather="refresh-ccw" class="w-4 h-4 mr-3"></i> Reload Data
                </a>
            </div>
            <div class="grid grid-cols-12 gap-6 mt-5">
                <div class="col-span-12 sm:col-span-6 xl:col-span-3 intro-y">
                    <div class="report-box zoom-in">
                        <div class="box p-5">
                            <div class="flex justify-end">
                                <i data-feather="clipboard" class="report-box__icon text-theme-10"></i>
                            </div>
                            <div class="text-3xl font-bold leading-8 mt-6">100</div>
                            <div class="text-base text-gray-600 mt-1">Total Obligation Request</div>
                        </div>
                    </div>
                </div>
                <div class="col-span-12 sm:col-span-6 xl:col-span-3 intro-y">
                    <div class="report-box zoom-in">
                        <div class="box p-5">
                            <div class="flex justify-end">
                                <i data-feather="book-open" class="report-box__icon text-theme-11"></i>
                            </div>
                            <div class="text-3xl font-bold leading-8 mt-6">25</div>
                            <div class="text-base text-gray-600 mt-1">Total OBR in Budget</div>
                        </div>
                    </div>
                </div>
                <div class="col-span-12 sm:col-span-6 xl:col-span-3 intro-y">
                    <div class="report-box zoom-in">
                        <div class="box p-5">
                            <div class="flex justify-end">
                                <i data-feather="tablet" class="report-box__icon text-theme-10"></i>
                            </div>
                            <div class="text-3xl font-bold leading-8 mt-6">25</div>
                            <div class="text-base text-gray-600 mt-1">Total OBR Accounting</div>
                        </div>
                    </div>
                </div>
                <div class="col-span-12 sm:col-span-6 xl:col-span-3 intro-y">
                    <div class="report-box zoom-in">
                        <div class="box p-5">
                            <div class="flex justify-end">
                                <i data-feather="monitor" class="report-box__icon text-theme-11"></i>
                            </div>
                            <div class="text-3xl font-bold leading-8 mt-6">50</div>
                            <div class="text-base text-gray-600 mt-1">Total OBR in Treasury</div>
                        </div>
                    </div>
                </div>
                <div class="col-span-12 sm:col-span-6 xl:col-span-3 intro-y">
                    <div class="report-box zoom-in">
                        <div class="box p-5">
                            <div class="flex justify-end">
                                <i data-feather="clock" class="report-box__icon text-theme-11"></i>
                            </div>
                            <div class="text-3xl font-bold leading-8 mt-6">25</div>
                            <div class="text-base text-gray-600 mt-1">Total OBR In-Progress</div>
                        </div>
                    </div>
                </div>
                <div class="col-span-12 sm:col-span-6 xl:col-span-3 intro-y">
                    <div class="report-box zoom-in">
                        <div class="box p-5">
                            <div class="flex justify-end">
                                <i data-feather="check-circle" class="report-box__icon text-green-600"></i>
                            </div>
                            <div class="text-3xl font-bold leading-8 mt-6">25</div>
                            <div class="text-base text-gray-600 mt-1">Total OBR Approved</div>
                        </div>
                    </div>
                </div>
                <div class="col-span-12 sm:col-span-6 xl:col-span-3 intro-y">
                    <div class="report-box zoom-in">
                        <div class="box p-5">
                            <div class="flex justify-end">
                                <i data-feather="x-circle" class="report-box__icon text-red-600"></i>
                            </div>
                            <div class="text-3xl font-bold leading-8 mt-6">50</div>
                            <div class="text-base text-gray-600 mt-1">Total OBR Suspended</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- END: General Report -->
    </div>
    {{-- <div class="col-span-12 xxl:col-span-3 xxl:border-l border-theme-5 -mb-10 pb-10">
            <div class="xxl:pl-6 grid grid-cols-12 gap-6">
                <!-- BEGIN: Important Notes -->
                <div class="col-span-12 md:col-span-6 xl:col-span-12 xxl:col-span-12 xl:col-start-1 xl:row-start-1 xxl:col-start-auto xxl:row-start-auto mt-5">
                    <div class="intro-x flex items-center h-10">
                        <h2 class="text-lg font-medium truncate mr-auto">Important Notes</h2>
                        <button data-carousel="important-notes" data-target="prev" class="tiny-slider-navigator button px-2 border border-gray-400 dark:border-dark-5 flex items-center text-gray-700 dark:text-gray-600 mr-2">
                            <i data-feather="chevron-left" class="w-4 h-4"></i>
                        </button>
                        <button data-carousel="important-notes" data-target="next" class="tiny-slider-navigator button px-2 border border-gray-400 dark:border-dark-5 flex items-center text-gray-700 dark:text-gray-600">
                            <i data-feather="chevron-right" class="w-4 h-4"></i>
                        </button>
                    </div>
                    <div class="mt-5 intro-x">
                        <div class="box zoom-in">
                            <div class="tiny-slider" id="important-notes">
                                <div class="p-5">
                                    <div class="text-base font-medium truncate">Lorem Ipsum is simply dummy text</div>
                                    <div class="text-gray-500 mt-1">20 Hours ago</div>
                                    <div class="text-gray-600 text-justify mt-1">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s.</div>
                                    <div class="font-medium flex mt-5">
                                        <button type="button" class="button button--sm bg-gray-200 dark:bg-dark-5 text-gray-600 dark:text-gray-300">View Notes</button>
                                        <button type="button" class="button button--sm border border-gray-300 dark:border-dark-5 text-gray-600 ml-auto">Dismiss</button>
                                    </div>
                                </div>
                                <div class="p-5">
                                    <div class="font-medium truncate">Lorem Ipsum is simply dummy text</div>
                                    <div class="text-gray-500 mt-1">20 Hours ago</div>
                                    <div class="text-gray-600 text-justify mt-1">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s.</div>
                                    <div class="font-medium flex mt-5">
                                        <button type="button" class="button button--sm bg-gray-200 dark:bg-dark-5 text-gray-600 dark:text-gray-300">View Notes</button>
                                        <button type="button" class="button button--sm border border-gray-300 dark:border-dark-5 text-gray-600 ml-auto">Dismiss</button>
                                    </div>
                                </div>
                                <div class="p-5">
                                    <div class="font-medium truncate">Lorem Ipsum is simply dummy text</div>
                                    <div class="text-gray-500 mt-1">20 Hours ago</div>
                                    <div class="text-gray-600 text-justify mt-1">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s.</div>
                                    <div class="font-medium flex mt-5">
                                        <button type="button" class="button button--sm bg-gray-200 dark:bg-dark-5 text-gray-600 dark:text-gray-300">View Notes</button>
                                        <button type="button" class="button button--sm border border-gray-300 dark:border-dark-5 text-gray-600 ml-auto">Dismiss</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- END: Important Notes -->
            </div>
        </div> --}}
    <!--Begin of Longest OBR-->
    <div class="col-span-12 xxl:col-span-9 grid grid-cols-12 gap-6">
        <div class="col-span-12 md:col-span-6 xl:col-span-4 xxl:col-span-12 mt-3 xxl:mt-8">
            <div class="intro-x flex items-center h-10 mt-8">
                <h2 class="text-lg font-medium truncate mr-5">Longest Running Obligation Request</h2>
            </div>
            <div class="box">
                <div class="mt-5">
                    <div class="intro-x py-2 px-2">
                        <div class="box px-5 py-3 mb-3 flex items-center zoom-in bg-gray-100">
                            <div class="flex justify-end">
                                <i data-feather="alert-circle" class="report-box__icon text-red-600"></i>
                            </div>
                            <div class="ml-4 mr-auto">
                                <div class="font-medium">OBR Name</div>
                                <div class="font-medium">Department/Office</div>
                            </div>
                            <div class="text-gray-600 text-xs mt-0.5">28 April 2020</div>
                        </div>
                    </div>
                    <div class="intro-x px-2">
                        <div class="box px-5 py-3 mb-3 flex items-center zoom-in bg-gray-100">
                            <div class="flex justify-end">
                                <i data-feather="alert-circle" class="report-box__icon text-red-600"></i>
                            </div>
                            <div class="ml-4 mr-auto">
                                <div class="font-medium">OBR Name</div>
                                <div class="font-medium">Department/Office</div>
                            </div>
                            <div class="text-gray-600 text-xs mt-0.5">28 April 2020</div>
                        </div>
                    </div>
                    <div class="intro-x px-2">
                        <div class="box px-5 py-3 mb-3 flex items-center zoom-in bg-gray-100">
                            <div class="flex justify-end">
                                <i data-feather="alert-circle" class="report-box__icon text-red-600"></i>
                            </div>
                            <div class="ml-4 mr-auto">
                                <div class="font-medium">OBR Name</div>
                                <div class="font-medium">Department/Office</div>
                            </div>
                            <div class="text-gray-600 text-xs mt-0.5">28 April 2020</div>
                        </div>
                    </div>
                    <div class="intro-x px-2">
                        <div class="box px-5 py-3 mb-3 flex items-center zoom-in bg-gray-100">
                            <div class="flex justify-end">
                                <i data-feather="alert-circle" class="report-box__icon text-red-600"></i>
                            </div>
                            <div class="ml-4 mr-auto">
                                <div class="font-medium">OBR Name</div>
                                <div class="font-medium">Department/Office</div>
                            </div>
                            <div class="text-gray-600 text-xs mt-0.5">28 April 2020</div>
                        </div>
                    </div>
                    <div class="intro-x px-2">
                        <div class="box px-5 py-3 mb-3 flex items-center zoom-in bg-gray-100">
                            <div class="flex justify-end">
                                <i data-feather="alert-circle" class="report-box__icon text-red-600"></i>
                            </div>
                            <div class="ml-4 mr-auto">
                                <div class="font-medium">OBR Name</div>
                                <div class="font-medium">Department/Office</div>
                            </div>
                            <div class="text-gray-600 text-xs mt-0.5">28 April 2020</div>
                        </div>
                    </div>
                    <div class="p-2">
                        <a href=""
                            class="intro-x w-full block text-center rounded-md py-3 border border-dotted border-theme-15 dark:border-dark-5 text-theme-16 dark:text-gray-600">View
                            More
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <!--End of Longest OBR-->
        <!--Begin of Activities-->
        <div class="col-span-12 md:col-span-6 xl:col-span-4 xxl:col-span-12 mt-3">
            <div class="intro-x flex items-center h-10 mt-8 ">
                <h2 class="text-lg font-medium truncate mr-5">Activities</h2>
                <a href="" class="ml-auto text-theme-1 dark:text-theme-10 truncate">See all</a>
            </div>
            <div class="box">
                <div class="report-timeline mt-5 relative p-2">
                    <div class="intro-x relative flex items-center mb-3">
                        <div class="report-timeline__image">
                            <div class="w-10 h-10 flex-none image-fit rounded-full overflow-hidden">
                                <img alt="Midone Tailwind HTML Admin Template"
                                    src="https://midone-laravel.left4code.com/dist/images/profile-9.jpg">
                            </div>
                        </div>
                        <div class="box px-5 py-3 ml-4 flex-1 zoom-in">
                            <div class="flex items-center">
                                <div class="font-medium">Al Pacino</div>
                                <div class="text-xs text-gray-500 ml-auto">07:00 PM</div>
                            </div>
                            <div class="text-gray-600 mt-1">Has joined the team</div>
                        </div>
                    </div>
                    <div class="intro-x relative flex items-center mb-3">
                        <div class="report-timeline__image">
                            <div class="w-10 h-10 flex-none image-fit rounded-full overflow-hidden">
                                <img alt="Midone Tailwind HTML Admin Template"
                                    src="https://midone-laravel.left4code.com/dist/images/profile-2.jpg">
                            </div>
                        </div>
                        <div class="box px-5 py-3 ml-4 flex-1 zoom-in">
                            <div class="flex items-center">
                                <div class="font-medium">Tom Cruise</div>
                                <div class="text-xs text-gray-500 ml-auto">07:00 PM</div>
                            </div>
                            <div class="text-gray-600">
                                <div class="mt-1">Added 3 new photos</div>
                                <div class="flex mt-2">
                                    <div class="tooltip w-8 h-8 image-fit mr-1 zoom-in">
                                        <img alt="Midone Tailwind HTML Admin Template"
                                            class="rounded-md border border-white"
                                            src="https://midone-laravel.left4code.com/dist/images/preview-14.jpg">
                                    </div>
                                    <div class="tooltip w-8 h-8 image-fit mr-1 zoom-in">
                                        <img alt="Midone Tailwind HTML Admin Template"
                                            class="rounded-md border border-white"
                                            src="https://midone-laravel.left4code.com/dist/images/preview-13.jpg">
                                    </div>
                                    <div class="tooltip w-8 h-8 image-fit mr-1 zoom-in">
                                        <img alt="Midone Tailwind HTML Admin Template"
                                            class="rounded-md border border-white"
                                            src="https://midone-laravel.left4code.com/dist/images/preview-9.jpg">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="intro-x text-gray-500 text-xs text-center my-4">12 November</div>
                    <div class="intro-x relative flex items-center mb-3">
                        <div class="report-timeline__image">
                            <div class="w-10 h-10 flex-none image-fit rounded-full overflow-hidden">
                                <img alt="Midone Tailwind HTML Admin Template"
                                    src="https://midone-laravel.left4code.com/dist/images/profile-4.jpg">
                            </div>
                        </div>
                        <div class="box px-5 py-3 ml-4 flex-1 zoom-in">
                            <div class="flex items-center">
                                <div class="font-medium">Nicolas Cage</div>
                                <div class="text-xs text-gray-500 ml-auto">07:00 PM</div>
                            </div>
                            <div class="text-gray-600 mt-1">Has changed <a class="text-theme-1 dark:text-theme-10"
                                    href="">Sony A7 III</a> price and description</div>
                        </div>
                    </div>
                    <div class="intro-x relative flex items-center mb-3">
                        <div class="report-timeline__image">
                            <div class="w-10 h-10 flex-none image-fit rounded-full overflow-hidden">
                                <img alt="Midone Tailwind HTML Admin Template"
                                    src="https://midone-laravel.left4code.com/dist/images/profile-1.jpg">
                            </div>
                        </div>
                        <div class="box px-5 py-3 ml-4 flex-1 zoom-in">
                            <div class="flex items-center">
                                <div class="font-medium">Kevin Spacey</div>
                                <div class="text-xs text-gray-500 ml-auto">07:00 PM</div>
                            </div>
                            <div class="text-gray-600 mt-1">Has changed <a class="text-theme-1 dark:text-theme-10"
                                    href="">Dell XPS 13</a> description</div>
                        </div>
                    </div>
                </div>
            </div>
            <!--End of Activities-->
        </div>
    </div>
</div>
@endsection
