<div>
    <div class="grid grid-cols-16 gap-6">
        <div class="col-span-12 xxl:col-span-9 grid grid-cols-12 gap-6">
            <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center mt-8 justify-between">
                <div class="intro-y flex flex-wrap sm:flex-no-wrap items-center">
                    @can('responsibility_centers_create')
                        <a href=" {{ route('responsibilityCenters.create') }}">
                            <button class="button text-white bg-theme-1 shadow-md mr-2">Add New Responsibility Center</button>
                        </a>
                    @endcan

                    <div class="w-full sm:w-auto mt-3 sm:mt-0 sm:ml-auto md:ml-0">
                        <div class="w-56 relative text-gray-700 dark:text-gray-300">
                            <input wire:model="search" type="text" class="input w-56 box pr-10 placeholder-theme-13" placeholder="Search...">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width= "1.5" stroke-linecap="round" stroke-linejoin="round"
                                class="feather feather-search w-4 h-4 absolute my-auto inset-y-0 mr-3 right-0">
                                <circle cx="11" cy="11" r="8"></circle>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                            </svg>
                        </div>
                    </div>
                </div>

                @can('responsibility_centers_access')
                    <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center">
                        <div>
                            <a href="{{ route('responsibilityCenters.importForm') }}" class="button box flex items-center text-gray-700 dark:text-gray-300">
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
            <div class="col-span-12 intro-y">
                <div class="bg-white rounded-md overflow-x-auto box pb-3" style="border: 12px solid white">
                    <table class="min-w-full">
                        <thead>
                            <tr>
                                <th class="px-3 py-2 border-b-2 border-gray-300 text-left leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                                    RESPONSIBILITY CENTER TYPE
                                </th>
                                <th class="px-3 py-2 border-b-2 border-gray-300 text-left text-sm leading-4 text-gray-600 uppercase tracking-wider">
                                    CODE
                                </th>
                                <th class="px-3 py-2 border-b-2 border-gray-300 text-left text-sm leading-4 text-gray-600 uppercase tracking-wider">
                                    TITLE
                                </th>
                                <th class="px-3 py-2 border-b-2 border-gray-300 text-left text-sm leading-4 text-gray-600 uppercase tracking-wider">
                                    ACRONYM
                                </th>
                                <th class="px-3 py-2 border-b-2 border-gray-300 text-left text-sm leading-4 text-gray-600 uppercase tracking-wider">
                                    DESCRIPTION
                                </th>
                                <th class="px-3 py-2 border-b-2 border-gray-300 text-left text-sm leading-4 text-gray-600 uppercase tracking-wider">
                                    TYPE
                                </th>
                                <th class="px-3 py-2 border-b-2 border-gray-300 text-right text-sm leading-4 text-gray-600 uppercase tracking-wider">
                                    ACTION
                                </th>
                            </tr>
                        </thead>
                        @if ($responsibilityCenters->isNotEmpty())
                            <tbody>
                                @foreach ($responsibilityCenters as $responsibilityCenter)
                                    <tr class="intro-x">
                                        <td class="px-3 py-1 border-b border-gray-500 whitespace-no-wrap">
                                            <div class="text-sm leading-5">
                                                @if ($responsibilityCenter->responsibilityCenterType)
                                                    <a href="{{ route('responsibilityCenterTypes.show', $responsibilityCenter->responsibilityCenterType->id) }}" class="text-blue-600">
                                                        {{ $responsibilityCenter->responsibilityCenterType->name }}
                                                    </a>
                                                @endif
                                            </div>
                                        </td>
                    
                                        <td class="px-3 py-1 border-b border-gray-500">
                                            <div class="text-sm leading-5">
                                                {{ $responsibilityCenter->code }}
                                            </div>
                                        </td>

                                        <td class="px-3 py-1 border-b border-gray-500">
                                            <div class="text-sm leading-5">
                                                {{ $responsibilityCenter->title }}
                                            </div>
                                        </td>

                                        <td class="px-3 py-1 border-b border-gray-500">
                                            <div class="text-sm leading-5">
                                                {{ $responsibilityCenter->acronym }}
                                            </div>
                                        </td>

                                        <td class="px-3 py-1 border-b border-gray-500">
                                            <div class="text-sm leading-5">
                                                {{ $responsibilityCenter->description }}
                                            </div>
                                        </td>

                                        <td class="px-3 py-1 border-b border-gray-500">
                                            <div class="text-sm leading-5">
                                                {{ $responsibilityCenter->type }}
                                            </div>
                                        </td>
                    
                                        <td class="px-3 py-1 border-b border-gray-500">
                                            <div class="flex justify-end">
                                                @can('responsibility_centers_show')
                                                    <a href="{{ route('responsibilityCenters.show', $responsibilityCenter->id) }}" class="mr-2">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-theme-11" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                            </svg>
                                                    </a> 
                                                @endcan
            
                                                @can('responsibility_centers_edit')
                                                    <a href="{{ route('responsibilityCenters.edit', $responsibilityCenter->id) }}">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-theme-11" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                            </svg>
                                                    </a>
                                                @endcan
                                                {{-- @if ($responsibilityCenter->allotmentReleaseOrders->isNotEmpty()) --}}
                                                @can('responsibility_centers_delete') 
                                                    <!-- BEGIN: Modal Toggle --> 
                                                    <div class="ml-2"> 
                                                        <a href="javascript:;" data-toggle="modal" data-target="#delete-modal-preview-{{ $responsibilityCenter->id }}" class="btn btn-primary">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-theme-11" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                            </svg> 
                                                        </a> 
                                                    </div> 
                                                    <!-- END: Modal Toggle --> 
                                                    <!-- BEGIN: Modal Content -->
                                                    <div id="delete-modal-preview-{{ $responsibilityCenter->id }}" class="modal" tabindex="-1" aria-hidden="true"> 
                                                        <div class="modal-dialog flex justify-center mt-10"> 
                                                            <div class="modal-content" style="width: 400px"> 
                                                                <div class="modal-body p-0" style="background-color: white"> 
                                                                    <div class="p-5 text-center"> 
                                                                        <i data-feather="x-circle" class="w-16 h-16 text-theme-11 mx-auto mt-3"></i> 
                                                                        @if ($responsibilityCenter->allotmentReleaseOrders->isEmpty())
                                                                            <div class="text-3xl mt-5">
                                                                                Are you sure?
                                                                            </div> 
                                                                            <div class="text-gray-600 mt-2">Do you really want to delete <span class="text-theme-9 font-bold">{{ $responsibilityCenter->title }}</span>? 
                                                                                <br>This process cannot be undone.
                                                                            </div>
                                                                        @else
                                                                            <div class="text-gray-600 mt-2">You can't delete <span class="text-theme-9 font-bold">{{ $responsibilityCenter->title }}</span>, 
                                                                                <br>Because it has Allotment Release Order.
                                                                            </div> 
                                                                        @endif
                                                                    </div> 
                                                                    <div class="px-5 pb-8 flex justify-center"> 
                                                                        <button type="button" data-dismiss="modal" class="button text-dark bg-white shadow-md w-24 dark:border-dark-5 dark:text-gray-300 mr-1">Cancel</button> 
                                                                        @if ($responsibilityCenter->allotmentReleaseOrders->isEmpty())
                                                                            <form action="{{ route('responsibilityCenters.destroy', $responsibilityCenter->id) }}" method="POST">
                                                                                @csrf
                                                                                @method('DELETE')
                                                                                <button type="submit" data-dismiss="modal" class="button text-white bg-danger shadow-md w-24 dark:border-dark-5 dark:text-gray-300 mr-1" style="background-color: red">Delete</button>
                                                                            </form>
                                                                        @endif
                                                                    </div> 
                                                                </div> 
                                                            </div> 
                                                        </div> 
                                                    </div> 
                                                    <!-- END: Modal Content -->
                                                @endcan
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        @endif
                    </table>
                </div>

                @if(method_exists($responsibilityCenters, 'links'))
                    <div class="flex justify-center mt-3"> 
                        {{ $responsibilityCenters->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</div>
