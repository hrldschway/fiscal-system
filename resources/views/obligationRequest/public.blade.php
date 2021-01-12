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
                <div class="mt-2 p-2 flex self-center flex-col w-3/4 overflow-y-scroll overflow-y-hidden" style="height: 30rem;">
                    <div class="mt-2 cursor-pointer bg-white hover:bg-gray-300 p-2 rounded-md flex justify-between">
                        <a class="text-lg font-medium text-blue-400" href="#">Mada Luciano</a>
                        <a class="text-lg font-medium text-blue-400" href="#">123-4567-454</a>
                    </div>
                    <div class="mt-2 cursor-pointer bg-white hover:bg-gray-300 p-2 rounded-md flex justify-between">
                        <a class="text-lg font-medium text-blue-400" href="#">Raulito Borreros</a>
                        <a class="text-lg font-medium text-blue-400" href="#">158-3455-254</a>
                    </div>
                    <div class="mt-2 cursor-pointer bg-white hover:bg-gray-300 p-2 rounded-md flex justify-between">
                        <a class="text-lg font-medium text-blue-400" href="#">Jasper Manglicmot</a>
                        <a class="text-lg font-medium text-blue-400" href="#">245-4564-321</a>
                    </div>
                    <div class="mt-2 cursor-pointer bg-white hover:bg-gray-300 p-2 rounded-md flex justify-between">
                        <a class="text-lg font-medium text-blue-400" href="#">Jude Handsome</a>
                        <a class="text-lg font-medium text-blue-400" href="#">356-4563-453</a>
                    </div>
                    <div class="mt-2 cursor-pointer bg-white hover:bg-gray-300 p-2 rounded-md flex justify-between">
                        <a class="text-lg font-medium text-blue-400" href="#">Cyrus Barredo</a>
                        <a class="text-lg font-medium text-blue-400" href="#">546-9485-890</a>
                    </div>
                    <div class="mt-2 cursor-pointer bg-white hover:bg-gray-300 p-2 rounded-md flex justify-between">
                        <a class="text-lg font-medium text-blue-400" href="#">Fatima Garcia</a>
                        <a class="text-lg font-medium text-blue-400" href="#">543-3493-890</a>
                    </div>
                    <div class="mt-2 cursor-pointer bg-white hover:bg-gray-300 p-2 rounded-md flex justify-between">
                        <a class="text-lg font-medium text-blue-400" href="#">Lebron James</a>
                        <a class="text-lg font-medium text-blue-400" href="#">875-2345-543</a>
                    </div>
                    <div class="mt-2 cursor-pointer bg-white hover:bg-gray-300 p-2 rounded-md flex justify-between">
                        <a class="text-lg font-medium text-blue-400" href="#">James Bond</a>
                        <a class="text-lg font-medium text-blue-400" href="#">234-4785-145</a>
                    </div>
                    <div class="mt-2 cursor-pointer bg-white hover:bg-gray-300 p-2 rounded-md flex justify-between">
                        <a class="text-lg font-medium text-blue-400" href="#">Ryan Reynolds</a>
                        <a class="text-lg font-medium text-blue-400" href="#">345-5344-987</a>
                    </div>
                    <div class="mt-2 cursor-pointer bg-white hover:bg-gray-300 p-2 rounded-md flex justify-between">
                        <a class="text-lg font-medium text-blue-400" href="#">Gerard Butler</a>
                        <a class="text-lg font-medium text-blue-400" href="#">234-6788-667</a>
                    </div>
                    <div class="mt-2 cursor-pointer bg-white hover:bg-gray-300 p-2 rounded-md flex justify-between">
                        <a class="text-lg font-medium text-blue-400" href="#">Walter O'Brien</a>
                        <a class="text-lg font-medium text-blue-400" href="#">658-6783-345</a>
                    </div>
                    <div class="mt-2 cursor-pointer bg-white hover:bg-gray-300 p-2 rounded-md flex justify-between">
                        <a class="text-lg font-medium text-blue-400" href="#">Jexi Mobile</a>
                        <a class="text-lg font-medium text-blue-400" href="#">345-2347-142</a>
                    </div>
                </div>
            </div>
        </div>
        <!-- END: Content -->
    </div>
@endsection
