@extends('../layout/' . $layout)

@section('subhead')
<title>User Profile</title>
@endsection

@section('breadcrumbs')
<a href="{{ route('users.index') }}" class="breadcrumb_label breadcrumb--active">Overview</a>
<i data-feather="chevron-right" class="breadcrumb__icon"></i>
<span class="breadcrumb text-gray-600">User Profile</span>
@endsection

@section('subcontent')
<div class="content">
    <div class="grid grid-cols-12 gap-6">
        <!-- BEGIN: Profile Menu -->
        <div class="col-span-12 lg:col-span-4 xxl:col-span-3 flex lg:block flex-col-reverse">
            <div class="intro-y box mt-5">
                <div class="relative flex items-center p-5">
                    <div class="w-12 h-12 image-fit">
                        <img alt="{{ $user->name }} photo." class="rounded-full" src="@if($user->profilePhoto()->first()) 
                                    {{ Storage::url($user->profilePhoto()->first()->id . '/conversions/thumbnail/' . $user->profilePhoto()->first()->file_name) }}
                                @else 
                                    {{ asset('dist/images/blank.png') }} 
                                @endif">
                    </div>
                    <div class="ml-4 mr-auto">
                        <div class="font-medium text-base">{{ Auth::user()->name }}</div>
                        <div class="text-gray-600">@if(Auth::user()->department) {{ Auth::user()->department->name }}
                            @endif</div>
                    </div>
                </div>
                <div class="p-5 border-t border-gray-200 dark:border-dark-5">
                    <a class="flex items-center text-theme-1 dark:text-theme-10 font-medium"
                        href="#Personal_Information">
                        <i data-feather="activity" class="report-box__icon text-theme-10 w-4 h-4 mr-2"></i>
                        Personal Information
                    </a>
                    <a class="flex items-center mt-5" href="#Assigned_Task">
                        <i data-feather="list" class="report-box__icon text-theme-10 w-4 h-4 mr-2"></i>
                        Assigned Cards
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
                    <h3 class="font-small text-gray-800 w-40 ">Name: </h3>
                    <h3 class="font-small text-gray-800">{{ Auth::user()->name }}</h3>
                </div>

                <div class="flex px-5 py-2">
                    <h3 class="font-small text-gray-800 w-40">Email: </h3>
                    <h3 class="font-small text-gray-800">{{ Auth::user()->email }} </h3>
                </div>

                <div class="flex px-5 py-2">
                    <h3 class="font-small text-gray-800 w-40">Contact Number: </h3>
                    <h3 class="font-small text-gray-800">{{ Auth::user()->contact_number }} </h3>
                </div>

                <div class="flex px-5 py-2">
                    <h3 class="font-small text-gray-800 w-40">Gender: </h3>
                    <h3 class="font-small text-gray-800">{{ Auth::user()->gender }} </h3>
                </div>

                <div class="flex px-5 py-2">
                    <h3 class="font-small text-gray-800 w-40">Department: </h3>
                    <h3 class="font-small text-gray-800">@if(Auth::user()->department)
                        {{ Auth::user()->department->name }} @endif </h3>
                </div>
            </div>
            <!-- END: Personal Information -->

            <!-- BEGIN: Assigned Task -->
            <div class="intro-y box mt-5" id="Assigned_Task">
                <div class="flex items-center px-5 py-3 border-b border-gray-200 dark:border-dark-5">
                    <h2 class="font-medium text-base mr-auto">Assigned Cards</h2>
                </div>  
                <div class="p-6">
                    @foreach(auth()->user()->boards as $board)
                        <div class="flex flex-row items-start border-double border-4 border-light-blue-500 rounded hover:bg-blue-200 transform hover:scale-110 motion-reduce:transform-none m-2">
                            <div class="flex flex-row ml-10 w-2/5">
                                <a href="{{ route('boards.board', $board->id) }}" class="text-base font-bold leading-8 text-center text-gray-800 mr-1 mt-1">
                                    {{ $board->name }} Board: Task(<span class="text-red-500">{{ auth()->user()->tasks()->where('board_id', $board->id)->count()}}</span>) 
                                </a>
                            </div>
                            @php $cardsCount = 0 @endphp
                            @foreach(auth()->user()->tasks()->where('board_id', $board->id)->get() as $task)
                                @php $cardsCount += $task->cards()->count() @endphp
                            @endforeach
                            <div class="text-base font-bold leading-8 text-center text-gray-800 mr-1 mt-1"> Cards: <span class="text-red-500">{{ $cardsCount }}</span></div>
                        </div>
                    @endforeach
                </div>
            </div>
            <!-- END: Assigned Task -->

            <!-- BEGIN: Account Settings -->
            <div class="intro-y box lg:mt-5" id="Account_Settings">
                <div class="flex items-center p-5 border-b border-gray-200 dark:border-dark-5">
                    <h2 class="font-medium text-base mr-auto">Account Settings</h2>
                </div>

                @if(auth()->user()->profilePhoto()->first())
                <form id="detachProfilePhoto"
                    action="{{ route('medias.detachMedia', ['users', auth()->user()->id, auth()->user()->profilePhoto()->first()->id]) }}"
                    method="POST">
                    @csrf
                    @method('DELETE')
                </form>
                @endif

                <form method="POST" action="{{ route('users.profileUpdate') }}" enctype="multipart/form-data">
                    @csrf

                    @method('PUT')

                    <div class="p-5">
                        <div class="grid grid-cols-12 gap-5 justify-items-stretch">
                            <div class="col-span-12 xl:col-span-4 justify-self-center">
                                <div class="border border-gray-200 dark:border-dark-5 rounded-md p-5">
                                    <div class="w-40 h-40 relative image-fit cursor-pointer zoom-in mx-auto">
                                        <img id="upload_profile_photo" class="rounded-full"
                                            alt="{{ auth()->user()->name }} photo." src="@if(auth()->user()->profilePhoto()->first()) 
                                                    {{ Storage::url(auth()->user()->profilePhoto()->first()->id . '/' . auth()->user()->profilePhoto()->first()->file_name) }}
                                                @else 
                                                    {{ asset('dist/images/blank.png') }} 
                                                @endif">
                                    </div>

                                    @if(auth()->user()->profilePhoto()->first())
                                    <div class="w-40 mx-auto cursor-pointer relative mt-5">
                                        <button type="submit" form="detachProfilePhoto"
                                            class="button w-full bg-theme-6 text-white">Remove Photo</button>
                                    </div>
                                    @endif

                                    <div class="w-40 mx-auto cursor-pointer relative mt-5">
                                        <button type="button" class="button w-full bg-theme-1 text-white">Change
                                            Photo</button>
                                        <input name="photo" type="file"
                                            class="w-full h-full top-0 left-0 absolute opacity-0" accept="image/*"
                                            onchange="preview_image(event)">
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-12 xl:col-span-8">
                                <div>
                                    <label> Name</label>
                                    <input name="name" type="text" class="input w-full border bg-gray-100 mt-2"
                                        value="{{ old('name', auth()->user()->name ?? null) }}" placeholder="Name">

                                    @error('name')
                                    <div class="text-theme-6 mt-2">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mt-3">
                                    <label> Email</label>
                                    <input name="email" type="email" class="input w-full border bg-gray-100 mt-2"
                                        value="{{ old('email', auth()->user()->email ?? null) }}" placeholder="Email">

                                    @error('email')
                                    <div class="text-theme-6 mt-2">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mt-3">
                                    <label> Contact Number</label>
                                    <input name="contact_number" type="text"
                                        class="input w-full border bg-gray-100 mt-2"
                                        value="{{ old('contact_number', auth()->user()->contact_number ?? null) }}"
                                        placeholder="Contact Number">

                                    @error('contact_number')
                                    <div class="text-theme-6 mt-2">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mt-3">
                                    <label> Gender</label>
                                    <select name="gender" class="input w-full border bg-gray-100 mt-2">
                                        @foreach($genders as $gender)
                                        <option value="{{ $gender }}"
                                            {{ auth()->user()->gender == $gender ? 'selected' : null }}>{{ $gender }}
                                        </option>
                                        @endforeach
                                    </select>

                                    @error('gender')
                                    <div class="text-theme-6 mt-2">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mt-3">
                                    <div class="w-full sm:w-auto flex items-center sm:ml-auto sm:mt-0">
                                        <div class="mr-3">Active</div>
                                        <input type="hidden" name="active" value="0">
                                        <input data-target="#input" name="active" class="input input--switch border"
                                            type="checkbox" value="1" @if(old('active', auth()->user()->active ?? 0))
                                        checked @endif>
                                    </div>
                                </div>

                                <div class="flex justify-end">
                                    <button type="submit" class="button w-20 bg-theme-1 text-white mt-3">Save</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <!-- END: Account Settings -->

        </div>
    </div>
</div>

<script type='text/javascript'>
    function preview_image(event) {
        var reader = new FileReader();
        reader.onload = function () {
            var output = document.getElementById('upload_profile_photo');
            output.src = reader.result;
        }
        reader.readAsDataURL(event.target.files[0]);
    }

</script>

@endsection
