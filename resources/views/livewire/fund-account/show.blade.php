<div>
    <div class="flex flex-col sm:flex-row items-center p-5 border-b border-gray-200">
        <h2 class="font-medium text-base mr-auto">
            Fund Account Items
        </h2>

        <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center">
            <div class="w-full sm:w-auto mt-3 sm:mt-0 sm:ml-auto md:ml-0 mr-3">
                <div class="w-56 relative text-gray-700 dark:text-gray-300">
                    <input wire:model="search" type="text" class="input w-56 bg-gray-200 box pr-10 placeholder-theme-13" placeholder="Search...">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                        class="feather feather-search w-4 h-4 absolute my-auto inset-y-0 mr-3 right-0">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                </div>
            </div>

            @can('fund_account_items_create')
                <a href="{{ route('fundAccountItems.create', $fundAccount->id) }}">
                    <button class="button text-white bg-theme-1 shadow-md mr-2">Add New Fund Account Item</button>
                </a>
            @endcan
        </div>
    </div>

    <div class="p-5 overflow-x-auto" id="basic-table">
        <div class="preview" style="display: block; opacity: 1;">
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead>
                        <tr>
                            <th class="px-3 py-2 border-b-2 border-gray-300 text-left leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">RC Code</th>
                            <th class="px-3 py-2 border-b-2 border-gray-300 text-left leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">RC Description</th>
                            <th class="px-3 py-2 border-b-2 border-gray-300 text-left leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">FPP Code</th>
                            <th class="px-3 py-2 border-b-2 border-gray-300 text-left leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">FPP Description</th>
                            <th class="px-3 py-2 border-b-2 border-gray-300 text-right text-sm leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">Action</th>
                        </tr>
                    </thead>
                    @if ($fundAccountItems->isNotEmpty())
                        <tbody>
                            @foreach ($fundAccountItems as $fundAccountItem)
                                <tr>
                                    <td class="px-3 py-1 border-b border-gray-500 whitespace-no-wrap">
                                        <a href="{{ route('responsibilityCenters.show', $fundAccountItem->responsibilityCenter->id) }}" class="text-theme-1 dark:text-theme-10 truncate">
                                            {{ $fundAccountItem->responsibilityCenter->code }}
                                        </a>
                                    </td>

                                    <td class="px-3 py-1 border-b border-gray-500 whitespace-no-wrap">
                                        <a href="{{ route('responsibilityCenters.show', $fundAccountItem->responsibilityCenter->id) }}" class="text-theme-1 dark:text-theme-10 truncate">
                                            {{ $fundAccountItem->responsibilityCenter->title }}
                                        </a>
                                    </td>
                                    
                                    <td class="px-3 py-1 border-b border-gray-500 whitespace-no-wrap">
                                        {{ $fundAccountItem->functionProgramProject->code }}
                                    </td>

                                    <td class="px-3 py-1 border-b border-gray-500 whitespace-no-wrap">
                                        {{ $fundAccountItem->functionProgramProject->name }}
                                    </td>

                                    <td class="px-3 py-1 border-b border-gray-500">
                                        <div class="flex justify-end">
                                            @can('fund_account_items_edit')
                                                <a href="{{ route('fundAccountItems.edit', [$fundAccount->id, $fundAccountItem->id]) }}">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-theme-11" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                    </svg>
                                                </a>
                                            @endcan

                                            @can('fund_account_items_delete')
                                                <form action="{{ route('fundAccountItems.destroy', [$fundAccount->id, $fundAccountItem->id]) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    
                                                    <button type="submit" class="ml-2">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-theme-11" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                        </svg>
                                                    </button>
                                                </form>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    @endif
                </table>

                @if(method_exists($fundAccountItems, 'links'))
                    <div class="flex  flex-start"> 
                        {{ $fundAccountItems->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>