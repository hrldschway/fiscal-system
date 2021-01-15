@extends('../layout/' . $layout)

@section('subhead')
<title>Mayor's Office</title>
@endsection

@section('subcontent')
<div class="grid grid-cols-12 gap-6 mt-8 h-screen">
    <div class="col-span-12 lg:col-span-12 xxl:col-span-12">
        <h2 class="intro-y text-xl font-medium mr-auto mt-2">Mayor's Office Board</h2>
        @if($tasks->isNotEmpty())
            <div class="flex overflow-x-scroll h-screen">
                <!-- BEGIN: Mayor's Office -->
                @foreach ($tasks as $task)
                    <div class="intro-y box pt-3 pl-3 pb-10 mt-6 mr-5 w-full" style="background-color: #CFDDE7">
                        <div class="border-b border-gray-200 dark:border-dark-5 py-2">
                            <div class="flex justify-between">
                                <h2 class="text-left font-bold text-lg text-gray-700 pl-3">{{ $task->name }}</h2>
                                <div class="intro-x dropdown w-8 h-8">
                                    <div class="dropdown-toggle">
                                        <i data-feather="settings" class="w-6 h-6 mr-2"></i>
                                    </div>
                                    <div class="dropdown-box w-56">
                                        <div class="dropdown-box__content box bg-white dark:bg-dark-4 text-black mr-2">
                                            <div class="p-2">
                                                <a href="{{ route('tasks.edit', [$board->id, $task->id]) }}" class="flex items-center block p-2 transition duration-300 ease-in-out hover:bg-gray-200 dark:hover:bg-dark-3 rounded-md">
                                                    <i data-feather="list" class="w-4 h-4 mr-2"></i> Edit Task
                                                </a>
                                                <a href="{{ route('mayorsOffice.reviewers') }}" class="flex items-center block p-2 transition duration-300 ease-in-out hover:bg-gray-200 dark:hover:bg-dark-3 rounded-md">
                                                    <i data-feather="user" class="w-4 h-4 mr-2"></i>Reviewers
                                                </a>
                                                <a href="#" class="flex items-center block p-2 transition duration-300 ease-in-out hover:bg-gray-200 dark:hover:bg-dark-3 rounded-md">
                                                    <i data-feather="check-square" class="w-4 h-4 mr-2"></i>Acceptance Criteria List
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-left px-3 py-1">
                                <div class="intro-x flex">
                                    <div class="intro-x w-6 h-6 image-fit -mr-2">
                                        <img alt="Midone Tailwind HTML Admin Template"
                                            class="rounded-full border border-white zoom-in tooltip"
                                            src="https://midone-laravel.left4code.com/dist/images/profile-8.jpg">
                                    </div>
                                    <div class="intro-x w-6 h-6 image-fit -mr-2">
                                        <img alt="Midone Tailwind HTML Admin Template"
                                            class="rounded-full border border-white zoom-in tooltip"
                                            src="https://midone-laravel.left4code.com/dist/images/profile-1.jpg">
                                    </div>
                                    <div class="intro-x w-6 h-6 image-fit -mr-2">
                                        <img alt="Midone Tailwind HTML Admin Template"
                                            class="rounded-full border border-white zoom-in tooltip"
                                            src="https://midone-laravel.left4code.com/dist/images/profile-8.jpg">
                                    </div>
                                    <div class="intro-x w-6 h-6 image-fit -mr-2">
                                        <img alt="Midone Tailwind HTML Admin Template"
                                            class="rounded-full border border-white zoom-in tooltip"
                                            src="https://midone-laravel.left4code.com/dist/images/profile-2.jpg">
                                    </div>
                                </div>
                            </div>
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
                @endforeach
                <!-- END: Mayor's Office -->
            </div>
        @endif
    </div>
</div>
@endsection
