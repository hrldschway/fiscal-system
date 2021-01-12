@extends('../layout/main')

@section('head')
    @yield('subhead')
    <title>Search | Obligation Request</title>
@endsection

@section('content')
    @include('../layout/components/mobile-menu')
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
                    <input type="text" class="flex-1 h-16 appearance-none border border-transparent w-full py-2 px-4 bg-white text-gray-700
                    placeholder-theme-13 shadow-md rounded-lg text-lg focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent"
                     placeholder="OBR, ID or Name...">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="feather feather-search flex justify-self-center w-8 h-8 absolute my-auto inset-y-0 mr-3 right-0">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                </div>
                <div class="mt-5 w-3/4 cursor-pointer zoom-in flex self-center bg-white hover:bg-gray-300 p-2 rounded-md flex justify-between">
                    <a class="text-lg font-medium text-blue-400" href="#">Mada Luciano</a>
                    <a class="text-lg font-medium text-blue-400" href="#">123-4567-890</a>
                </div>
            </div>
        </div>
        <!-- END: Content -->
    </div>
@endsection
