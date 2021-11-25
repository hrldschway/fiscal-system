<!-- BEGIN: Top Bar -->
<div class="top-bar">
    <!-- BEGIN: Breadcrumb -->
    <div class="-intro-x breadcrumb mr-auto hidden sm:flex">
        @if(request()->route()->getName() == 'dashboard')
            <a href="{{ route('dashboard') }}" class="breadcrumb--active">Dashboard</a>
        @endif

        @yield('breadcrumbs')
    </div>
    <!-- END: Breadcrumb -->
    @livewire('year.index')
    <!-- BEGIN: Account Menu -->
    <div class="intro-x dropdown w-8 h-8">
        <div class="dropdown-toggle w-8 h-8 rounded-full overflow-hidden shadow-lg image-fit zoom-in">
            <img alt="{{ auth()->user()->name }} photo." src="@if(auth()->user()->profilePhoto()->first()) 
                                                    {{ Storage::url(auth()->user()->profilePhoto()->first()->id . '/conversions/thumbnail/' . auth()->user()->profilePhoto()->first()->file_name) }}
                                                @else 
                                                    {{ asset('dist/images/blank.png') }} 
                                                @endif">
        </div>
        <div class="dropdown-box w-56">
            <div class="dropdown-box__content box bg-theme-38 dark:bg-dark-6 text-white">
                <div class="p-4 border-b border-theme-40 dark:border-dark-3">
                    <div class="font-medium">{{ Auth::user()->name }}</div>
                </div>

                <div class="p-2">
                    <a href=" {{ route('users.profile') }} " class="flex items-center p-2 transition duration-300 ease-in-out hover:bg-theme-1 dark:hover:bg-dark-3 rounded-md">
                        <i data-feather="user" class="w-4 h-4 mr-2"></i> Profile
                    </a>
                    <a href="" class="flex items-center p-2 transition duration-300 ease-in-out hover:bg-theme-1 dark:hover:bg-dark-3 rounded-md">
                        <i data-feather="help-circle" class="w-4 h-4 mr-2"></i> Help
                    </a>
                </div>
                <div class="p-2 border-t border-theme-40 dark:border-dark-3">
                    <a href="{{ route('logout') }}" class="flex items-center p-2 transition duration-300 ease-in-out hover:bg-theme-1 dark:hover:bg-dark-3 rounded-md">
                        <i data-feather="toggle-right" class="w-4 h-4 mr-2"></i> Logout
                    </a>
                </div>
            </div>
        </div>
    </div>
    <!-- END: Account Menu -->
</div>
<!-- END: Top Bar -->

@if(session()->has('status'))
    <div class="rounded-md flex items-center mt-5 px-5 py-4 mb-2 bg-theme-1 text-white"> 
        <i data-feather="alert-circle" class="w-5 h-5 mr-2"></i> {{ session()->get('status') }}
        <button class="h-5 w-5 ml-auto" onclick="closeAlert(event)">&times;</button>
    </div>
@endif

@if(session()->has('error'))
    <div class="rounded-md flex items-center  mt-5 px-5 py-4 mb-2 bg-theme-6 text-white">
        <i data-feather="alert-triangle" class="w-5 h-5 mr-2"></i> {{ session()->get('error') }}
        <button class="h-5 w-5 ml-auto" onclick="closeAlert(event)">&times;</button>
    </div>
@endif

@if(session()->has('warning'))
    <div class="rounded-md flex items-center mt-5 px-5 py-4 mb-2 bg-theme-12 text-white">
        <i data-feather="alert-circle" class="w-5 h-5 mr-2"></i> {{ session()->get('warning') }} 
        <button class="h-5 w-5 ml-auto" onclick="closeAlert(event)">&times;</button>
    </div>
@endif

@if(session()->has('info'))
    <div class="rounded-md flex items-center mt-5 px-5 py-4 mb-2 border text-gray-700 dark:text-gray-300 dark:border-dark-5"> 
        <i data-feather="alert-octagon" class="w-6 h-6 mr-2"></i> {{ session()->get('info') }}
        <button class="h-5 w-5 ml-auto" onclick="closeAlert(event)">&times;</button>
    </div>
@endif

<script>
    function closeAlert(event){
      let element = event.target;
      while(element.nodeName !== "BUTTON"){
        element = element.parentNode;
      }
      element.parentNode.parentNode.removeChild(element.parentNode);
    }
  </script>