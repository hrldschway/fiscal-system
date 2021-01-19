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
                <div class="col-span-12 sm:col-span-6 xl:col-span-3 intro-y">
                    <div class="report-box zoom-in">
                        <div class="box p-5">
                            <div class="flex justify-end">
                                <i data-feather="clipboard" class="report-box__icon text-green-600"></i>
                            </div>
                            <div class="text-3xl font-bold leading-8 mt-6">45</div>
                            <div class="text-base text-gray-600 mt-1">Total Accounting Payroll</div>
                        </div>
                    </div>
                </div>
                <div class="col-span-12 sm:col-span-6 xl:col-span-3 intro-y">
                    <div class="report-box zoom-in">
                        <div class="box p-5">
                            <div class="flex justify-end">
                                <i data-feather="book" class="report-box__icon text-yellow-400"></i>
                            </div>
                            <div class="text-3xl font-bold leading-8 mt-6">29</div>
                            <div class="text-base text-gray-600 mt-1">Total Accounting Disbursement Voucher</div>
                        </div>
                    </div>
                </div>
                <div class="col-span-12 sm:col-span-6 xl:col-span-3 intro-y">
                    <div class="report-box zoom-in">
                        <div class="box p-5">
                            <div class="flex justify-end">
                                <i data-feather="dollar-sign" class="report-box__icon text-blue-600"></i>
                            </div>
                            <div class="text-3xl font-bold leading-8 mt-6">23</div>
                            <div class="text-base text-gray-600 mt-1">Total Treasury Paid/Check Issued</div>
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
        <div class="col-span-10 md:col-span-6 xl:col-span-4 xxl:col-span-12 mt-3 xxl:mt-8">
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
                <div class="mt-5 relative p-2">
                    <div class="intro-x relative flex items-center mb-3">
                        <div class=" ">
                            <i data-feather="info" class="report-box__icon text-green-600"></i>
                        </div>
                        <div class="box px-5 py-3 ml-4 flex-1 zoom-in">
                            <div class="flex items-center">
                                <div class="font-medium">OBR Name/ Payee</div>
                                <div class="text-xs text-gray-500 ml-auto">07:00 PM</div>
                            </div>
                            <div class="text-gray-600 mt-1">Has Created</div>
                        </div>
                    </div>
                    <div class="intro-x relative flex items-center mb-3">
                        <div class=" ">
                            <i data-feather="info" class="report-box__icon text-green-600"></i>
                        </div>
                        <div class="box px-5 py-3 ml-4 flex-1 zoom-in">
                            <div class="flex items-center">
                                <div class="font-medium">OBR Name/ Payee</div>
                                <div class="text-xs text-gray-500 ml-auto">07:00 PM</div>
                            </div>
                            <div class="text-gray-600 mt-1">Has Created</div>
                        </div>
                    </div>
                    <div class="intro-x relative flex items-center mb-3">
                        <div class=" ">
                            <i data-feather="info" class="report-box__icon text-green-600"></i>
                        </div>
                        <div class="box px-5 py-3 ml-4 flex-1 zoom-in">
                            <div class="flex items-center">
                                <div class="font-medium">OBR Name/ Payee</div>
                                <div class="text-xs text-gray-500 ml-auto">07:00 PM</div>
                            </div>
                            <div class="text-gray-600 mt-1">Has Created</div>
                        </div>
                    </div>
                    <div class="intro-x relative flex items-center mb-3">
                        <div class=" ">
                            <i data-feather="info" class="report-box__icon text-green-600"></i>
                        </div>
                        <div class="box px-5 py-3 ml-4 flex-1 zoom-in">
                            <div class="flex items-center">
                                <div class="font-medium">OBR Name/ Payee</div>
                                <div class="text-xs text-gray-500 ml-auto">07:00 PM</div>
                            </div>
                            <div class="text-gray-600 mt-1">Has Forwarded in Accounting Office</div>
                        </div>
                    </div>
                    <div class="intro-x relative flex items-center mb-3">
                        <div class=" ">
                            <i data-feather="info" class="report-box__icon text-green-600"></i>
                        </div>
                        <div class="box px-5 py-3 ml-4 flex-1 zoom-in">
                            <div class="flex items-center">
                                <div class="font-medium">OBR Name/ Payee</div>
                                <div class="text-xs text-gray-500 ml-auto">07:00 PM</div>
                            </div>
                            <div class="text-gray-600 mt-1">Waiting for approval</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!--End of Activities-->
        <!--Begin of Schedule-->
        <div class="col-span-12 md:col-span-6 xl:col-span-4 xxl:col-span-12" style="margin-top: 2.75rem;">
            <div class="intro-x flex items-center h-10">
                <h2 class="text-lg font-medium truncate mr-5">Schedules</h2>
                <a href="" class="ml-auto text-theme-1 dark:text-theme-10 truncate flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                        class="feather feather-plus w-4 h-4 mr-1">
                        <line x1="12" y1="5" x2="12" y2="19"></line>
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg> Add New Schedules
                </a>
            </div>
            <div class="mt-5">
                <div class="intro-x box">
                    <div class="p-5">
                        <div class="flex">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" class="feather feather-chevron-left w-5 h-5 text-gray-600">
                                <polyline points="15 18 9 12 15 6"></polyline>
                            </svg>
                            <div class="font-medium text-base mx-auto">April</div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" class="feather feather-chevron-right w-5 h-5 text-gray-600">
                                <polyline points="9 18 15 12 9 6"></polyline>
                            </svg>
                        </div>
                        <div class="grid grid-cols-7 gap-4 mt-5 text-center">
                            <div class="font-medium">Su</div>
                            <div class="font-medium">Mo</div>
                            <div class="font-medium">Tu</div>
                            <div class="font-medium">We</div>
                            <div class="font-medium">Th</div>
                            <div class="font-medium">Fr</div>
                            <div class="font-medium">Sa</div>
                            <div class="py-1 rounded relative text-gray-600">29</div>
                            <div class="py-1 rounded relative text-gray-600">30</div>
                            <div class="py-1 rounded relative text-gray-600">31</div>
                            <div class="py-1 rounded relative">1</div>
                            <div class="py-1 rounded relative">2</div>
                            <div class="py-1 rounded relative">3</div>
                            <div class="py-1 rounded relative">4</div>
                            <div class="py-1 rounded relative">5</div>
                            <div class="py-1 bg-theme-18 dark:bg-theme-9 rounded relative">6</div>
                            <div class="py-1 rounded relative">7</div>
                            <div class="py-1 bg-theme-1 dark:bg-theme-1 text-white rounded relative">8</div>
                            <div class="py-1 rounded relative">9</div>
                            <div class="py-1 rounded relative">10</div>
                            <div class="py-1 rounded relative">11</div>
                            <div class="py-1 rounded relative">12</div>
                            <div class="py-1 rounded relative">13</div>
                            <div class="py-1 rounded relative">14</div>
                            <div class="py-1 rounded relative">15</div>
                            <div class="py-1 rounded relative">16</div>
                            <div class="py-1 rounded relative">17</div>
                            <div class="py-1 rounded relative">18</div>
                            <div class="py-1 rounded relative">19</div>
                            <div class="py-1 rounded relative">20</div>
                            <div class="py-1 rounded relative">21</div>
                            <div class="py-1 rounded relative">22</div>
                            <div class="py-1 bg-theme-17 dark:bg-theme-11 rounded relative">23</div>
                            <div class="py-1 rounded relative">24</div>
                            <div class="py-1 rounded relative">25</div>
                            <div class="py-1 rounded relative">26</div>
                            <div class="py-1 bg-theme-14 dark:bg-theme-12 rounded relative">27</div>
                            <div class="py-1 rounded relative">28</div>
                            <div class="py-1 rounded relative">29</div>
                            <div class="py-1 rounded relative">30</div>
                            <div class="py-1 rounded relative text-gray-600">1</div>
                            <div class="py-1 rounded relative text-gray-600">2</div>
                            <div class="py-1 rounded relative text-gray-600">3</div>
                            <div class="py-1 rounded relative text-gray-600">4</div>
                            <div class="py-1 rounded relative text-gray-600">5</div>
                            <div class="py-1 rounded relative text-gray-600">6</div>
                            <div class="py-1 rounded relative text-gray-600">7</div>
                            <div class="py-1 rounded relative text-gray-600">8</div>
                            <div class="py-1 rounded relative text-gray-600">9</div>
                        </div>
                    </div>
                    <div class="border-t border-gray-200 p-5">
                        <div class="flex items-center">
                            <div class="w-2 h-2 bg-theme-11 rounded-full mr-3"></div>
                            <span class="truncate">UI/UX Workshop</span>
                            <div class="h-px flex-1 border border-r border-dashed border-gray-300 mx-3 xl:hidden"></div>
                            <span class="font-medium xl:ml-auto">23th</span>
                        </div>
                        <div class="flex items-center mt-4">
                            <div class="w-2 h-2 bg-theme-1 dark:bg-theme-10 rounded-full mr-3"></div>
                            <span class="truncate">VueJs Frontend Development</span>
                            <div class="h-px flex-1 border border-r border-dashed border-gray-300 mx-3 xl:hidden"></div>
                            <span class="font-medium xl:ml-auto">10th</span>
                        </div>
                        <div class="flex items-center mt-4">
                            <div class="w-2 h-2 bg-theme-12 rounded-full mr-3"></div>
                            <span class="truncate">Laravel Rest API</span>
                            <div class="h-px flex-1 border border-r border-dashed border-gray-300 mx-3 xl:hidden"></div>
                            <span class="font-medium xl:ml-auto">31th</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End of Schedule-->
    </div>
</div>
@endsection
