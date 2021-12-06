<div>
    <div class="grid grid-cols-16 gap-6">
        <div class="col-span-12 xxl:col-span-9 grid grid-cols-12 gap-6">
            <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center mt-8 justify-between">
                <div class="intro-y flex flex-wrap sm:flex-no-wrap items-center">
                    @can('function_program_projects_create')
                        <a href=" {{ route('functionProgramProjects.create') }}">
                            <button class="button text-white bg-theme-1 shadow-md mr-2">Add New Function Program Project</button>
                        </a>
                    @endcan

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
                
                @can('function_program_projects_access')
                    <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center">
                        <div>
                            <a href="{{ route('functionProgramProjects.importForm') }}" class="button box flex items-center text-gray-700 dark:text-gray-300">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                Import
                            </a>
                        </div>
                    </div>
                @endcan
            </div>
            <!-- BEGIN: Weekly Top Products -->
            <div class="col-span-12 overflow-x-auto mt-6">
                <div class="intro-y mt-8 sm:mt-0">
                    <table class="table table-report sm:mt-2">
                        <thead>
                            <tr>
                                <th class="text-left whitespace-no-wrap">Name</th>
                                <th class="text-left whitespace-no-wrap">Code</th>
                                <th class="text-left whitespace-no-wrap">Description</th>
                                <th class="text-right whitespace-no-wrap">ACTION</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($functionProgramProjects as $functionProgramProject)
                            <tr class="intro-x">
                                <td class="text-left">{{ $functionProgramProject->name }}</td>
                                <td class="text-left">{{ $functionProgramProject->code }}</td>
                                <td class="text-left">{{ $functionProgramProject->description }}</td>
                                <td class="flex justify-end">
                                    @can('function_program_projects_edit')
                                        <a href="{{ route('functionProgramProjects.edit', $functionProgramProject->id) }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-theme-11" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </a>
                                    @endcan

                                    @can('function_program_projects_delete')
                                        <form
                                            action="{{ route('functionProgramProjects.destroy', $functionProgramProject->id) }}"
                                            method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-theme-11" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    @endcan
                                </td>
                                @endforeach
                        </tbody>
                    </table>
                    @if(method_exists($functionProgramProjects, 'links'))
                    <div class="flex  flex-start">
                        {{ $functionProgramProjects->links() }}
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
