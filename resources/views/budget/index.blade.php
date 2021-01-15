@extends('../layout/' . $layout)

@section('subhead')
<title>Budget</title>
@endsection

@section('breadcrumbs')
    <a href="" class="breadcrumb--active">Budget Board</a>
@endsection

@section('subcontent')
<div class="grid grid-cols-12 gap-6 mt-8 " style="height: 100%">
    <div class="col-span-12 lg:col-span-12 xxl:col-span-12">
        <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center mt-8">
            <h2 class="intro-y text-xl font-medium mr-auto mt-2">Budget Board</h2>
            <a href=" {{ route('cards.create', $board) }}">
                <button class="button text-white bg-theme-1 shadow-md">Add Card</button>
            </a>
        </div>
        @if ($tasks)
            <div class="flex overflow-x-scroll  h-screen">
                @if ($firstTask)
                    <!-- BEGIN: First Task -->
                    <div class="intro-y box pt-3 pl-3 pb-10 mt-6 mr-5 w-full" style="background-color: #CFDDE7">
                        <div>
                            <h2 class="text-left font-bold text-lg text-gray-700">{{ $firstTask->name }}</h2>
                        </div>
                        <div class="overflow-y-auto h-full">
                            <div class="mr-3">
                                {{-- @if ($board->department == 'budget') --}}
                                    <!-- Cards -->
                                    @foreach ($cards as $card)
                                        <div class="mt-2 pt-3">
                                            <div class="intro-y col-span-12 md:col-span-6 lg:col-span-4">
                                                <div class="intro-y col-span-12 md:col-span-6 xl:col-span-4 box">
                                                    <div class="flex items-center border-b border-gray-200 dark:border-dark-5 px-5 py-4">
                                                        <div class="ml-3 mr-auto">
                                                            <a href="{{ route("accounting.details")}}" class="font-medium">{{ $card->office }} </a>
                                                            <div class="text-gray-600 truncate text-sm mt-1">
                                                                <a class="text-theme-1 dark:text-theme-10 inline-block truncate" href="">
                                                                    {{ $card->accountCode->major_account_group }}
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
                                                            @if ($card->state == 'Approved')
                                                                <div class="flex justify-center items-center">
                                                                    <span
                                                                        class="px-2 py-1 rounded-full bg-theme-1 text-white ml-4 text-xs">Approved
                                                                    </span>
                                                                </div>
                                                            @elseif ($card->state == 'In Progress')
                                                                <div class="flex justify-center items-center">
                                                                    <span
                                                                        class="px-2 py-1 rounded-full bg-theme-9 text-white ml-4 text-xs">In-progress
                                                                    </span>
                                                                </div>
                                                            @elseif ($card->state == 'Suspended')
                                                            <div class="flex justify-center items-center">
                                                                <span
                                                                    class="px-2 py-1 rounded-full bg-theme-6 text-white ml-4 text-xs">Suspended
                                                                </span>
                                                            </div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                    <!-- Cards -->
                                {{-- @endif --}}
                            </div>
                        </div>
                    </div>
                    <!-- END: First Task -->
                @endif

                <!-- BEGIN: File Manager Menu -->
                @foreach ($tasks->slice(1) as $task)
                    <div class="intro-y box pt-3 pl-3 pb-10 mt-6 mr-5 w-full" style="background-color: #CFDDE7">
                        <div>
                            <h2 class="text-left font-bold text-lg text-gray-700">{{ $task->name }}</h2>
                        </div>
                        <div class="overflow-y-auto h-full">
                            <div class="mr-3">
                                <!-- Cards -->
                                {{-- @foreach ($cards as $card)
                                    <div class="mt-2 pt-3">
                                        <div class="intro-y col-span-12 md:col-span-6 lg:col-span-4">
                                            <div class="intro-y col-span-12 md:col-span-6 xl:col-span-4 box">
                                                <div class="flex items-center border-b border-gray-200 dark:border-dark-5 px-5 py-4">
                                                    <div class="ml-3 mr-auto">
                                                        <a href="{{ route("accounting.details")}}" class="font-medium">{{ $card->office }} </a>
                                                        <div class="text-gray-600 truncate text-sm mt-1">
                                                            <a class="text-theme-1 dark:text-theme-10 inline-block truncate" href="">
                                                                {{ $card->accountCode->major_account_group }}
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
                                @endforeach --}}
                                <!-- Cards -->
                            </div>
                        </div>
                    </div>
                @endforeach
                <!-- END: File Manager Menu -->
            </div>
        @endif
    </div>
</div>
@endsection
