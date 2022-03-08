<div>
    <div class="grid grid-cols-16 gap-6">
        <div class="col-span-12 xxl:col-span-9 grid grid-cols-12 gap-6">
            <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center mt-8 justify-between">
                <div class="intro-y flex flex-wrap sm:flex-no-wrap items-center">
                    @can('signatories_create')
                        <a href="{{ route('signatories.create') }}">
                            <button class="button text-white bg-theme-1 shadow-md mr-2">Add New Signatory</button>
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

            <div class="col-span-12 intro-y">
                <div class="bg-white rounded-md overflow-x-auto box pb-3" style="border: 12px solid white">
                    <table class="min-w-full">
                        <thead>
                            <tr>
                                <th class="px-3 py-2 border-b-2 border-gray-300 text-left leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                                    NAME
                                </th>
                                <th class="px-3 py-2 border-b-2 border-gray-300 text-left text-sm leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                                    POSITION
                                </th>
                                <th class="px-3 py-2 border-b-2 border-gray-300 text-left leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                                    LABEL
                                </th>
                                <th class="px-3 py-2 border-b-2 border-gray-300 text-left text-sm leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                                    REPORT
                                </th>
                                <th class="px-3 py-2 border-b-2 border-gray-300 text-left text-sm leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                                    LOCATION
                                </th>
                                <th class="px-3 py-2 border-b-2 border-gray-300 text-right text-sm leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                                    ACTION
                                </th>
                            </tr>
                        </thead>
                        @if ($signatories->isNotEmpty())
                            <tbody>
                                @foreach ($signatories as $signatory)
                                    <tr class="intro-x">
                                        <td class="px-3 py-1 border-b border-gray-500 whitespace-no-wrap">
                                            <div class="text-sm leading-5">
                                                {{ $signatory->name }}
                                            </div>
                                        </td>
                    
                                        <td class="px-3 py-1 border-b border-gray-500 whitespace-no-wrap">
                                            <div class="text-sm leading-5">
                                                {{ $signatory->position }}
                                            </div>
                                        </td>

                                        <td class="px-3 py-1 border-b border-gray-500 whitespace-no-wrap">
                                            <div class="text-sm leading-5">
                                                {{ $signatory->label }}
                                            </div>
                                        </td>
                    
                                        <td class="px-3 py-1 border-b border-gray-500 whitespace-no-wrap">
                                            <div class="text-sm leading-5">
                                                {{ $signatory->report }}
                                            </div>
                                        </td>

                                        <td class="px-3 py-1 border-b border-gray-500 whitespace-no-wrap">
                                            <div class="text-sm leading-5">
                                                {{ $signatory->location }}
                                            </div>
                                        </td>
                    
                                        <td class="px-3 py-1 border-b border-gray-500">
                                            <div class="flex justify-end">
                                                @can('signatories_delete')
                                                    <form action="{{ route('signatories.destroy', $signatory->id) }}" method="POST">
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
                </div>

                @if(method_exists($signatories, 'links'))
                    <div class="flex justify-center mt-3"> 
                        {{ $signatories->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</div>