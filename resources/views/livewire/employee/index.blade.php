<div>
    <div class="grid grid-cols-16 gap-6">
        <div class="col-span-12 xxl:col-span-9 grid grid-cols-12 gap-6">
            <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center mt-8 justify-between">
                <div class="intro-y flex flex-wrap sm:flex-no-wrap items-center">
                    <a href="{{ route('employees.create') }}">
                        <button class="button text-white bg-theme-1 shadow-md mr-2">Add New Employee</button>
                    </a>
                    <div class="w-full sm:w-auto mt-3 sm:mt-0 sm:ml-auto md:ml-0">
                        <div class="w-56 relative text-gray-700 dark:text-gray-300">
                            <input wire:model="search" type="text" class="input w-56 box pr-10 placeholder-theme-13" placeholder="Search...">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                                class="feather feather-search w-4 h-4 absolute my-auto inset-y-0 mr-3 right-0">
                                <circle cx="11" cy="11" r="8"></circle>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center">
                    <div class="mr-2">
                        <a href="{{ route('employees.importForm') }}" class="button box flex items-center text-gray-700 dark:text-gray-300">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            Import
                        </a>
                    </div>
                    <div>
                        <a href="{{ route('employees.export') }}" class="button box flex items-center text-gray-700 dark:text-gray-300">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            Export
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- BEGIN: Weekly Top Products -->
            <div class="col-span-12 mt-6">
                <div class="intro-y overflow-auto lg:overflow-visible mt-8 sm:mt-0">
                    <table class="table table-report sm:mt-2">
                        <thead>
                            <tr>
                                <th class="text-left whitespace-no-wrap">EMPLOYEE NUMBER</th>
                                <th class="text-left whitespace-no-wrap">NAME</th>
                                <th class="text-left whitespace-no-wrap">CONTACT NUMBER</th>
                                <th class="text-left whitespace-no-wrap">RESPONSIBILITY CENTER</th>
                                <th class="text-right whitespace-no-wrap">ACTION</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($employees as $employee)
                            <tr class="intro-x h-auto">
                                <td class="text-left">{{ $employee->employee_number }}</td>
                                <td class="text-left w-75">{{ $employee->full_name }}</td>
                                <td class="text-left">{{ $employee->contact_number }}</td>
                                <td class="text-left">
                                    @if ($employee->responsibilityCenter)
                                        {{ $employee->responsibilityCenter->title }}
                                    @endif
                                </td>
                                <td class="text-right">
                                    <div class="flex justify-end">
                                        <a href="{{ route('employees.show', $employee->id) }}" class="mr-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-theme-11" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                              </svg>
                                        </a>
                                        <a href="{{ route('employees.edit', $employee->id) }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-theme-11" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                              </svg>
                                        </a>
                                        <form action="{{ route('employees.destroy', $employee->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="ml-2">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-theme-11" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                  </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                                @endforeach
                        </tbody>
                    </table>
                    @if(method_exists($employees, 'links'))
                    <div class="flex  flex-start">
                        {{ $employees->links() }}
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
