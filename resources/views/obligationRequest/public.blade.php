@extends('../layout/main')

@section('head')
    @yield('subhead')
@endsection

@section('content')
    @include('../layout/components/mobile-menu')
    <div class="flex">
        <div class="content">
            @yield('subcontent')
            <div class="mt-5 flex justify-self-center flex-col">
                <div class="w-full relative text-gray-700 dark:text-gray-300">
                    <input type="text" class="input w-full box  placeholder-theme-13 h-10" placeholder="OBR, ID or Name...">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                        class="feather feather-search w-6 h-6 absolute my-auto inset-y-0 mr-3 right-0">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                </div>
                <div class="mt-5 w-96 flex justify-space-between">
                    <a class="text-lg font-medium truncate mr-20" href="#">Mada Luciano</a>
                    <a class="text-lg font-medium truncate mr-5" href="#">1234567890</a>
                </div>
            </div>
        </div>
        <!-- END: Content -->
    </div>
@endsection
