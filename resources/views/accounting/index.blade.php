@extends('../layout/' . $layout)

@section('subhead')
<title>Accounting</title>
@endsection

@section('subcontent')
<div class="grid grid-cols-12 gap-6 mt-8 h-screen">
    <div class="col-span-12 lg:col-span-12 xxl:col-span-12">
        <h2 class="intro-y text-xl font-medium mr-auto mt-2">Accounting Board</h2>
        <div class="flex overflow-x-scroll  h-screen">
            <!-- BEGIN: File Manager Menu -->
            <div class="intro-y box pt-3 pl-3 pb-10 mt-6 mr-5 w-full" style="background-color: #CFDDE7">
                <div>
                    <h2 class="text-left font-bold text-lg text-gray-700">Receiver</h2>
                </div>
                <div class="overflow-y-auto h-full">
                    <div class="mr-3">
                        <div class="mt-2 pt-3">
                            <div class="intro-y col-span-12 md:col-span-6 lg:col-span-4">
                                <div class="intro-y col-span-12 md:col-span-6 xl:col-span-4 box">
                                    <div class="flex items-center border-b border-gray-200 dark:border-dark-5 px-5 py-4">
                                        <div class="ml-3 mr-auto">
                                            <a href="{{ route("accounting.details")}}" class="font-medium">Office of the
                                                Sangguniang Bayan </a>
                                            <div class="text-gray-600 truncate text-sm mt-1">
                                                <a class="text-theme-1 dark:text-theme-10 inline-block truncate" href="">
                                                    Extraordinary and Miscellaneous Expenses
                                                </a>
                                            </div>
                                            <span>Office Running Days: 2 days</span>
                                        </div>
                                    </div>
                                    <div class="flex items-left px-5 py-3 border-t border-gray-200 dark:border-dark-5">
                                        <div class="intro-x flex mr-2">
                                            <div class="intro-x w-8 h-8 image-fit">
                                                <img alt="Midone Tailwind HTML Admin Template"
                                                    class="rounded-full border border-white zoom-in tooltip"
                                                    src="https://midone-laravel.left4code.com/dist/images/profile-1.jpg">
                                            </div>
                                            <div class="intro-x w-8 h-8 image-fit -ml-4">
                                                <img alt="Midone Tailwind HTML Admin Template"
                                                    class="rounded-full border border-white zoom-in tooltip"
                                                    src="https://midone-laravel.left4code.com/dist/images/profile-8.jpg">
                                            </div>
                                            <div class="intro-x w-8 h-8 image-fit -ml-4">
                                                <img alt="Midone Tailwind HTML Admin Template"
                                                    class="rounded-full border border-white zoom-in tooltip"
                                                    src="https://midone-laravel.left4code.com/dist/images/profile-15.jpg">
                                            </div>
                                            <div class="flex justify-center items-center">
                                                <span
                                                    class="px-2 py-1 rounded-full bg-theme-6 text-white ml-4 text-xs">Suspended</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
    
                        <div class=" mt-2 pt-3">
                            <div class="intro-y col-span-12 md:col-span-6 lg:col-span-4">
                                <div class="intro-y col-span-12 md:col-span-6 xl:col-span-4 box">
                                    <div class="flex items-center border-b border-gray-200 dark:border-dark-5 px-5 py-4">
                                        <div class="ml-3 mr-auto">
                                            <a href="{{ route("accounting.details")}}" class="font-medium">Office of the
                                                Sangguniang Bayan </a>
                                            <div class="text-gray-600 truncate text-sm mt-1">
                                                <a class="text-theme-1 dark:text-theme-10 inline-block truncate" href="">
                                                    Extraordinary and Miscellaneous Expenses
                                                </a>
                                            </div>
                                            <span>Office Running Days: 2 days</span>
                                        </div>
                                    </div>
                                    <div class="flex items-left px-5 py-3 ">
                                        <div class="intro-x flex mr-2">
                                            <div class="intro-x w-8 h-8 image-fit">
                                                <img alt="Midone Tailwind HTML Admin Template"
                                                    class="rounded-full border border-white zoom-in tooltip"
                                                    src="https://midone-laravel.left4code.com/dist/images/profile-1.jpg">
                                            </div>
                                            <div class="intro-x w-8 h-8 image-fit -ml-4">
                                                <img alt="Midone Tailwind HTML Admin Template"
                                                    class="rounded-full border border-white zoom-in tooltip"
                                                    src="https://midone-laravel.left4code.com/dist/images/profile-8.jpg">
                                            </div>
                                            <div class="intro-x w-8 h-8 image-fit -ml-4">
                                                <img alt="Midone Tailwind HTML Admin Template"
                                                    class="rounded-full border border-white zoom-in tooltip"
                                                    src="https://midone-laravel.left4code.com/dist/images/profile-15.jpg">
                                            </div>
                                            <div class="flex justify-center items-center">
                                                <span
                                                    class="px-2 py-1 rounded-full bg-theme-6 text-white ml-4 text-xs">Suspended</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
    
                        <div class=" mt-2 pt-3">
                            <div class="intro-y col-span-12 md:col-span-6 lg:col-span-4">
                                <div class="intro-y col-span-12 md:col-span-6 xl:col-span-4 box">
                                    <div class="flex items-center border-b border-gray-200 dark:border-dark-5 px-5 py-4">
                                        <div class="ml-3 mr-auto">
                                            <a href="" class="font-medium">Municipal Health Office</a>
                                            <div class="flex text-gray-600 truncate text-sm mt-1">
                                                <a class="text-theme-1 dark:text-theme-10 inline-block truncate" href="">
                                                    Other Expenditures
                                                </a>
                                            </div>
                                            <span>Office Running Days: 4 days</span>
                                        </div>
                                    </div>
                                    <div class="flex items-left px-5 py-3 ">
                                        <div class="intro-x flex mr-2">
                                            <div class="intro-x w-8 h-8 image-fit">
                                                <img alt="Midone Tailwind HTML Admin Template"
                                                    class="rounded-full border border-white zoom-in tooltip"
                                                    src="https://midone-laravel.left4code.com/dist/images/profile-1.jpg">
                                            </div>
                                            <div class="intro-x w-8 h-8 image-fit -ml-4">
                                                <img alt="Midone Tailwind HTML Admin Template"
                                                    class="rounded-full border border-white zoom-in tooltip"
                                                    src="https://midone-laravel.left4code.com/dist/images/profile-8.jpg">
                                            </div>
                                            <div class="intro-x w-8 h-8 image-fit -ml-4">
                                                <img alt="Midone Tailwind HTML Admin Template"
                                                    class="rounded-full border border-white zoom-in tooltip"
                                                    src="https://midone-laravel.left4code.com/dist/images/profile-15.jpg">
                                            </div>
                                            <div class="flex justify-center items-center">
                                                <span
                                                    class="px-2 py-1 rounded-full bg-theme-9 text-white ml-4 text-xs">In-progress</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class=" mt-2 pt-3">
                            <div class="intro-y col-span-12 md:col-span-6 lg:col-span-4">
                                <div class="intro-y col-span-12 md:col-span-6 xl:col-span-4 box">
                                    <div class="flex items-center border-b border-gray-200 dark:border-dark-5 px-5 py-4">
                                        <div class="ml-3 mr-auto">
                                            <a href="" class="font-medium">Municipal Health Office</a>
                                            <div class="flex text-gray-600 truncate text-sm mt-1">
                                                <a class="text-theme-1 dark:text-theme-10 inline-block truncate" href="">
                                                    Other Expenditures
                                                </a>
                                            </div>
                                            <span>Office Running Days: 4 days</span>
                                        </div>
                                    </div>
                                    <div class="flex items-left px-5 py-3 ">
                                        <div class="intro-x flex mr-2">
                                            <div class="intro-x w-8 h-8 image-fit">
                                                <img alt="Midone Tailwind HTML Admin Template"
                                                    class="rounded-full border border-white zoom-in tooltip"
                                                    src="https://midone-laravel.left4code.com/dist/images/profile-1.jpg">
                                            </div>
                                            <div class="intro-x w-8 h-8 image-fit -ml-4">
                                                <img alt="Midone Tailwind HTML Admin Template"
                                                    class="rounded-full border border-white zoom-in tooltip"
                                                    src="https://midone-laravel.left4code.com/dist/images/profile-8.jpg">
                                            </div>
                                            <div class="intro-x w-8 h-8 image-fit -ml-4">
                                                <img alt="Midone Tailwind HTML Admin Template"
                                                    class="rounded-full border border-white zoom-in tooltip"
                                                    src="https://midone-laravel.left4code.com/dist/images/profile-15.jpg">
                                            </div>
                                            <div class="flex justify-center items-center">
                                                <span
                                                    class="px-2 py-1 rounded-full bg-theme-9 text-white ml-4 text-xs">In-progress</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- END: File Manager Menu -->

            <!-- BEGIN: File Manager Menu -->
            <div class="intro-y box pt-3 pl-3 pb-10 mt-6 mr-5 w-full" style="background-color: #CFDDE7">
                <div>
                    <h2 class="text-left font-bold text-lg text-gray-700">Appropriation Reviewer </h2>
                </div>
                <div class="overflow-y-auto h-full">
                    <div class="mr-3">
                        <div class=" mt-2 pt-3">
                            <div class="intro-y col-span-12 md:col-span-6 lg:col-span-4">
                                <div class="intro-y col-span-12 md:col-span-6 xl:col-span-4 box">
                                    <div class="flex items-center border-b border-gray-200 dark:border-dark-5 px-5 py-4">
                                        <div class="ml-3 mr-auto">
                                            <a href="" class="font-medium">Office of the Municipal Budget Officer</a>
                                            <div class="text-gray-600 truncate text-sm mt-1">
                                                <a class="text-theme-1 dark:text-theme-10 inline-block truncate" href="">
                                                    Extraordinary and Miscellaneous Expenses
                                                </a>
                                            </div>
                                            <span>Office Running Days: 2 days</span>
                                        </div>
                                    </div>
                                    <div class="flex items-left px-5 py-3 ">
                                        <div class="intro-x flex mr-2">
                                            <div class="intro-x w-8 h-8 image-fit">
                                                <img alt="Midone Tailwind HTML Admin Template"
                                                    class="rounded-full border border-white zoom-in tooltip"
                                                    src="https://midone-laravel.left4code.com/dist/images/profile-1.jpg">
                                            </div>
                                            <div class="intro-x w-8 h-8 image-fit -ml-4">
                                                <img alt="Midone Tailwind HTML Admin Template"
                                                    class="rounded-full border border-white zoom-in tooltip"
                                                    src="https://midone-laravel.left4code.com/dist/images/profile-8.jpg">
                                            </div>
                                            <div class="intro-x w-8 h-8 image-fit -ml-4">
                                                <img alt="Midone Tailwind HTML Admin Template"
                                                    class="rounded-full border border-white zoom-in tooltip"
                                                    src="https://midone-laravel.left4code.com/dist/images/profile-15.jpg">
                                            </div>
                                            <div class="flex justify-center items-center">
                                                <span class="px-2 py-1 rounded-full bg-theme-6 text-white ml-4 text-xs">Suspended</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
    
                        <div class=" mt-2 pt-3">
                            <div class="intro-y col-span-12 md:col-span-6 lg:col-span-4">
                                <div class="intro-y col-span-12 md:col-span-6 xl:col-span-4 box">
                                    <div class="flex items-center border-b border-gray-200 dark:border-dark-5 px-5 py-4">
                                        <div class="ml-3 mr-auto">
                                            <a href="" class="font-medium">Office of the Municipal Assessor</a>
                                            <div class="flex text-gray-600 truncate text-sm mt-1">
                                                <a class="text-theme-1 dark:text-theme-10 inline-block truncate" href="">
                                                    Salary
                                                </a>
                                            </div>
                                            <span>Office Running Days: 3 days</span>
                                        </div>
                                    </div>
                                    <div class="flex items-left px-5 py-3 ">
                                        <div class="intro-x flex mr-2">
                                            <div class="intro-x w-8 h-8 image-fit">
                                                <img alt="Midone Tailwind HTML Admin Template"
                                                    class="rounded-full border border-white zoom-in tooltip"
                                                    src="https://midone-laravel.left4code.com/dist/images/profile-1.jpg">
                                            </div>
                                            <div class="intro-x w-8 h-8 image-fit -ml-4">
                                                <img alt="Midone Tailwind HTML Admin Template"
                                                    class="rounded-full border border-white zoom-in tooltip"
                                                    src="https://midone-laravel.left4code.com/dist/images/profile-8.jpg">
                                            </div>
                                            <div class="intro-x w-8 h-8 image-fit -ml-4">
                                                <img alt="Midone Tailwind HTML Admin Template"
                                                    class="rounded-full border border-white zoom-in tooltip"
                                                    src="https://midone-laravel.left4code.com/dist/images/profile-15.jpg">
                                            </div>
                                            <div class="flex justify-center items-center">
                                                <span
                                                    class="px-2 py-1 rounded-full bg-theme-9 text-white ml-4 text-xs">In-progress</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- END: File Manager Menu -->

            <!-- BEGIN: File Manager Menu -->
            <div class="intro-y box pt-3 pl-3 pb-10 mt-6 mr-5 w-full" style="background-color: #CFDDE7">
                <div>
                    <h2 class="text-left font-bold text-lg text-gray-700">Audit Analyst</h2>
                </div>
                <div class="overflow-y-auto h-full">
                    <div class="mr-3">
                        <div class=" mt-2 pt-3">
                            <div class="intro-y col-span-12 md:col-span-6 lg:col-span-4">
                                <div class="intro-y col-span-12 md:col-span-6 xl:col-span-4 box">
                                    <div class="flex items-center border-b border-gray-200 dark:border-dark-5 px-5 py-4">
                                        <div class="ml-3 mr-auto">
                                            <a href="" class="font-medium">'Office of the Municipal Mayor</a>
                                            <div class="flex text-gray-600 truncate text-sm mt-1">
                                                <a class="text-theme-1 dark:text-theme-10 inline-block truncate" href="">
                                                    Fund Transfers to Non-Government Organizations
                                                </a>
                                            </div>
                                            <span>Office Running Days: 1 day</span>
                                        </div>
                                    </div>
                                    <div class="flex items-left px-5 py-3 ">
                                        <div class="intro-x flex mr-2">
                                            <div class="intro-x w-8 h-8 image-fit">
                                                <img alt="Midone Tailwind HTML Admin Template"
                                                    class="rounded-full border border-white zoom-in tooltip"
                                                    src="https://midone-laravel.left4code.com/dist/images/profile-1.jpg">
                                            </div>
                                            <div class="intro-x w-8 h-8 image-fit -ml-4">
                                                <img alt="Midone Tailwind HTML Admin Template"
                                                    class="rounded-full border border-white zoom-in tooltip"
                                                    src="https://midone-laravel.left4code.com/dist/images/profile-8.jpg">
                                            </div>
                                            <div class="intro-x w-8 h-8 image-fit -ml-4">
                                                <img alt="Midone Tailwind HTML Admin Template"
                                                    class="rounded-full border border-white zoom-in tooltip"
                                                    src="https://midone-laravel.left4code.com/dist/images/profile-15.jpg">
                                            </div>
                                            <div class="flex justify-center items-center">
                                                <span class="px-2 py-1 rounded-full bg-theme-1 text-white ml-4 text-xs">Approved</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
    
                        <div class=" mt-2 pt-3">
                            <div class="intro-y col-span-12 md:col-span-6 lg:col-span-4">
                                <div class="intro-y col-span-12 md:col-span-6 xl:col-span-4 box">
                                    <div class="flex items-center border-b border-gray-200 dark:border-dark-5 px-5 py-4">
                                        <div class="ml-3 mr-auto">
                                            <a href="" class="font-medium">Office of the Municipal Administration</a>
                                            <div class="flex text-gray-600 truncate text-sm mt-1">
                                                <a class="text-theme-1 dark:text-theme-10 inline-block truncate" href="">
                                                    Other Expenditures
                                                </a>
                                            </div>
                                            <span>Office Running Days: 4 days</span>
                                        </div>
                                    </div>
                                    <div class="flex items-left px-5 py-3 ">
                                        <div class="intro-x flex mr-2">
                                            <div class="intro-x w-8 h-8 image-fit">
                                                <img alt="Midone Tailwind HTML Admin Template"
                                                    class="rounded-full border border-white zoom-in tooltip"
                                                    src="https://midone-laravel.left4code.com/dist/images/profile-1.jpg">
                                            </div>
                                            <div class="intro-x w-8 h-8 image-fit -ml-4">
                                                <img alt="Midone Tailwind HTML Admin Template"
                                                    class="rounded-full border border-white zoom-in tooltip"
                                                    src="https://midone-laravel.left4code.com/dist/images/profile-8.jpg">
                                            </div>
                                            <div class="intro-x w-8 h-8 image-fit -ml-4">
                                                <img alt="Midone Tailwind HTML Admin Template"
                                                    class="rounded-full border border-white zoom-in tooltip"
                                                    src="https://midone-laravel.left4code.com/dist/images/profile-15.jpg">
                                            </div>
                                            <div class="flex justify-center items-center">
                                                <span class="px-2 py-1 rounded-full bg-theme-6 text-white ml-4 text-xs">Suspended</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- END: File Manager Menu -->

            <!-- BEGIN: File Manager Menu -->
            <div class="intro-y box pt-3 pl-3 pb-10 mt-6 mr-5 w-full" style="background-color: #CFDDE7">
                <div>
                    <h2 class="text-left font-bold text-lg text-gray-700">Control</h2>
                </div>
                <div class="overflow-y-auto h-full">
                    <div class="mr-3">
                        <div class=" mt-2 pt-3">
                            <div class="intro-y col-span-12 md:col-span-6 lg:col-span-4">
                                <div class="intro-y col-span-12 md:col-span-6 xl:col-span-4 box">
                                    <div class="flex items-center border-b border-gray-200 dark:border-dark-5 px-5 py-4">
                                        <div class="ml-3 mr-auto">
                                            <a href="" class="font-medium">Office of the Municipal Mayor</a>
                                            <div class="flex text-gray-600 truncate text-sm mt-1">
                                                <a class="text-theme-1 dark:text-theme-10 inline-block truncate" href="">
                                                    Fund Transfers to Non-Government Organizations
                                                </a>
                                            </div>
                                            <span>Office Running Days: 1 day</span>
                                        </div>
                                    </div>
                                    <div class="flex items-left px-5 py-3 ">
                                        <div class="intro-x flex mr-2">
                                            <div class="intro-x w-8 h-8 image-fit">
                                                <img alt="Midone Tailwind HTML Admin Template"
                                                    class="rounded-full border border-white zoom-in tooltip"
                                                    src="https://midone-laravel.left4code.com/dist/images/profile-1.jpg">
                                            </div>
                                            <div class="intro-x w-8 h-8 image-fit -ml-4">
                                                <img alt="Midone Tailwind HTML Admin Template"
                                                    class="rounded-full border border-white zoom-in tooltip"
                                                    src="https://midone-laravel.left4code.com/dist/images/profile-8.jpg">
                                            </div>
                                            <div class="intro-x w-8 h-8 image-fit -ml-4">
                                                <img alt="Midone Tailwind HTML Admin Template"
                                                    class="rounded-full border border-white zoom-in tooltip"
                                                    src="https://midone-laravel.left4code.com/dist/images/profile-15.jpg">
                                            </div>
                                            <div class="flex justify-center items-center">
                                                <span class="px-2 py-1 rounded-full bg-theme-1 text-white ml-4 text-xs">Approved</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
    
                        <div class=" mt-2 pt-3">
                            <div class="intro-y col-span-12 md:col-span-6 lg:col-span-4">
                                <div class="intro-y col-span-12 md:col-span-6 xl:col-span-4 box">
                                    <div class="flex items-center border-b border-gray-200 dark:border-dark-5 px-5 py-4">
                                        <div class="ml-3 mr-auto">
                                            <a href="" class="font-medium">Office of the Municipal Engineering</a>
                                            <div class="flex text-gray-600 truncate text-sm mt-1">
                                                <a class="text-theme-1 dark:text-theme-10 inline-block truncate" href="">
                                                    Other Expenditures
                                                </a>
                                            </div>
                                            <span>Office Running Days: 3 days</span>
                                        </div>
                                    </div>
                                    <div class="flex items-left px-5 py-3 border-t border-gray-200 dark:border-dark-5">
                                        <div class="intro-x flex mr-2">
                                            <div class="intro-x w-8 h-8 image-fit">
                                                <img alt="Midone Tailwind HTML Admin Template"
                                                    class="rounded-full border border-white zoom-in tooltip"
                                                    src="https://midone-laravel.left4code.com/dist/images/profile-1.jpg">
                                            </div>
                                            <div class="intro-x w-8 h-8 image-fit -ml-4">
                                                <img alt="Midone Tailwind HTML Admin Template"
                                                    class="rounded-full border border-white zoom-in tooltip"
                                                    src="https://midone-laravel.left4code.com/dist/images/profile-8.jpg">
                                            </div>
                                            <div class="intro-x w-8 h-8 image-fit -ml-4">
                                                <img alt="Midone Tailwind HTML Admin Template"
                                                    class="rounded-full border border-white zoom-in tooltip"
                                                    src="https://midone-laravel.left4code.com/dist/images/profile-15.jpg">
                                            </div>
                                            <div class="flex justify-center items-center">
                                                <span
                                                    class="px-2 py-1 rounded-full bg-theme-9 text-white ml-4 text-xs">In-progress</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- END: File Manager Menu -->
        </div>
    </div>
</div>
@endsection
