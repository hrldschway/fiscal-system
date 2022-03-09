<div>
    <div class="grid grid-cols-16 gap-6">
        <div class="col-span-12 xxl:col-span-9 grid grid-cols-12 gap-6">
            <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center mt-8 justify-between">
                <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center mt-8">
                    @can('checklists_create')
                        <a href=" {{ route('checklists.createChecklist') }}">
                            <button class="button text-white bg-theme-1 shadow-md mr-2">Add New Checklist</button>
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
            </div>
            <!-- BEGIN: Weekly Top Products -->
            <div class="col-span-12 intro-y">
                <div class="bg-white rounded-md overflow-x-auto box pb-3" style="border: 12px solid white">
                    <table class="min-w-full">
                        <thead>
                            <tr>
                                <th class="px-3 py-2 border-b-2 border-gray-300 text-left leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                                    CODE
                                </th>
                                <th class="px-3 py-2 border-b-2 border-gray-300 text-left text-sm leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                                    DESCRIPTION
                                </th>
                                <th class="px-3 py-2 border-b-2 border-gray-300 text-right text-sm leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                                    ACTION
                                </th>
                            </tr>
                        </thead>
                        @if ($checklists->isNotEmpty())
                            <tbody>
                                @foreach ($checklists as $checklist)
                                    <tr class="intro-x">
                                        <td class="px-3 py-1 border-b border-gray-500 whitespace-no-wrap">
                                            <div class="text-sm leading-5">
                                                {{ $checklist->code }}
                                            </div>
                                        </td>
                    
                                        <td class="px-3 py-1 border-b border-gray-500 whitespace-no-wrap">
                                            <div class="text-sm leading-5">
                                                {{ $checklist->description }}
                                            </div>
                                        </td>
                    
                                        <td class="px-3 py-1 border-b border-gray-500">
                                            <div class="flex justify-end">
                                                @can('checklists_edit')
                                                    <div class="flex justify-end">
                                                        <a href="{{ route('checklists.editChecklist', $checklist->id) }}">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-theme-11" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                            </svg>
                                                        </a>
                                                    </div>
                                                @endcan
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        @endif
                    </table>
                </div>

                @if(method_exists($checklists, 'links'))
                    <div class="flex justify-center mt-3"> 
                        {{ $checklists->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</div>
