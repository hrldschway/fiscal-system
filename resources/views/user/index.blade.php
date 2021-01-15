@extends('../layout/' . $layout)

@section('subhead')
<title>Users</title>
@endsection

@section('subcontent')
<div class="grid grid-cols-16 gap-6">
    <div class="col-span-12 xxl:col-span-9 grid grid-cols-12 gap-6">
        <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center mt-8">
            <a href=" {{ route('users.create') }}">
                <button class="button text-white bg-theme-1 shadow-md mr-2">Add New User</button>
            </a>
            <div class="w-full sm:w-auto mt-3 sm:mt-0 sm:ml-auto md:ml-0">
                <div class="w-56 relative text-gray-700 dark:text-gray-300">
                    <input type="text" class="input w-56 box pr-10 placeholder-theme-13" placeholder="Search...">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                        class="feather feather-search w-4 h-4 absolute my-auto inset-y-0 mr-3 right-0">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                </div>
            </div>
            <div class="flex items-center sm:ml-auto mt-3 sm:mt-0">
                <button class="button box flex items-center text-gray-700 dark:text-gray-300">
                    <i data-feather="file-text" class="hidden sm:block w-4 h-4 mr-2"></i> Export to Excel
                </button>
                <button class="ml-3 button box flex items-center text-gray-700 dark:text-gray-300">
                    <i data-feather="file-text" class="hidden sm:block w-4 h-4 mr-2"></i> Export to PDF
                </button>
            </div>
        </div>
        <!-- BEGIN: Weekly Top Products -->
        <div class="col-span-12 mt-6">
            <div class="intro-y overflow-auto lg:overflow-visible mt-8 sm:mt-0">
                <table class="table table-report sm:mt-2">
                    <thead>
                        <tr>
                            <th class="text-left whitespace-no-wrap">NAME</th>
                            <th class="text-left whitespace-no-wrap">CONTACT NUMBER</th>
                            <th class="text-left whitespace-no-wrap">EMAIL</th>
                            <th class="text-right whitespace-no-wrap">ACTION</th>

                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                        <tr class="intro-x content-center">
                            <td>
                                <img alt="{{ $user->name }} photo." class="inline rounded-full w-6 mr-3"
                                src="@if($user->profilePhoto()->first()) 
                                        {{ Storage::url($user->profilePhoto()->first()->id . '/conversions/thumbnail/' . $user->profilePhoto()->first()->file_name) }}
                                    @else 
                                        {{ asset('dist/images/blank.png') }} 
                                    @endif">
                                {{ $user->name }}
                            </td>
                            <td class="text-left">{{ $user->contact_number }}</td>
                            <td class="text-left">{{ $user->email }}</td>
                            <td class="flex justify-end">
                                <a href="{{ route('users.show', $user->id) }}"  class="mr-2">
                                    <i data-feather="eye" class="report-box__icon text-theme-11"></i>
                                </a>
                                <a href="{{ route('users.edit', $user->id) }}">
                                    <i data-feather="edit" class="report-box__icon text-theme-11"></i>
                                </a>
                                <form action="{{ route('users.destroy', $user->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="ml-2">
                                        <i data-feather="trash" class="report-box__icon text-theme-11"></i>
                                    </button>
                                </form>

                            </td>
                            @endforeach
                    </tbody>
                </table>
                @if(method_exists($users, 'links'))
                <div class="flex  flex-start"> 
                    {{ $users->links() }}
                </div>
                @endif
            </div>
        </div>
        @endsection
