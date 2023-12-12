<div class="grid grid-cols-16 gap-6">
    <div class="col-span-12 xxl:col-span-9 grid grid-cols-12 gap-6">
        <div class="col-span-12 mt-6">
            <div class="col-span-12 flex justify-between items-center">
                @can('allotment_release_orders_create')
                    <div class="intro-y flex flex-wrap sm:flex-no-wrap items-center mt-8">
                        <a href="{{ route('allotmentReleaseOrders.create') }}">
                            <button class="button text-white bg-theme-1 shadow-md mr-2">
                                Create Allotment Release Order
                            </button>
                        </a>
                    </div>
                @endcan

                <div class="flex justify-start items-center mt-8">
                    <div class="w-full sm:w-auto mt-3 sm:mt-0 sm:ml-auto md:ml-0">
                        <div class="w-56 relative text-gray-700 dark:text-gray-300">
                            <input wire:model="search" type="text" class="input w-56 box pr-10 placeholder-theme-13"
                                placeholder="Search...">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round"
                                class="feather feather-search w-4 h-4 absolute my-auto inset-y-0 mr-3 right-0">
                                <circle cx="11" cy="11" r="8"></circle>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-span-12 mt-6 intro-y">
                <div class="bg-white rounded-md overflow-x-auto" style="border: 12px solid white">
                    <table class="min-w-full">
                        <thead>
                            <tr>
                                <th
                                    class="px-3 py-2 border-b-2 border-gray-300 text-left leading-4 text-gray-600 uppercase tracking-wider">
                                    ARO NUMBER
                                </th>
                                <th
                                    class="px-3 py-2 border-b-2 border-gray-300 text-left text-sm leading-4 text-gray-600 uppercase tracking-wider">
                                    TYPE
                                </th>
                                <th
                                    class="px-3 py-2 border-b-2 border-gray-300 text-left text-sm leading-4 text-gray-600 uppercase tracking-wider">
                                    FUND ACCOUNT
                                </th>
                                <th
                                    class="px-3 py-2 border-b-2 border-gray-300 text-left leading-4 text-gray-600 uppercase tracking-wider">
                                    FPP
                                </th>
                                <th
                                    class="px-3 py-2 border-b-2 border-gray-300 text-left text-sm leading-4 text-gray-600 uppercase tracking-wider">
                                    RESPONSIBILITY CENTER
                                </th>
                                <th
                                    class="px-3 py-2 border-b-2 border-gray-300 text-left text-sm leading-4 text-gray-600 uppercase tracking-wider">
                                    APPROPRIATION SOURCE TYPE
                                </th>
                                <th
                                    class="px-3 py-2 border-b-2 border-gray-300 text-left text-sm leading-4 text-gray-600 uppercase tracking-wider">
                                    DATE OF ISSUE
                                </th>
                                <th
                                    class="px-3 py-2 border-b-2 border-gray-300 text-left text-sm leading-4 text-gray-600 uppercase tracking-wider">
                                    PURPOSE
                                </th>
                                <th
                                    class="px-3 pr-8 py-2 border-b-2 border-gray-300 text-right text-sm leading-4 text-gray-600 uppercase tracking-wider">
                                    ACTION
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($allotmentReleaseOrders as $allotmentReleaseOrder)
                                <tr class="intro-x"
                                    style="{{ $allotmentReleaseOrder->has_unapproved_item ? 'color: red !important;' : '' }}">
                                    <td class="px-3 py-1 border-b border-gray-500">
                                        <div class="text-sm leading-5">
                                            {{ $allotmentReleaseOrder->aro_no }}
                                        </div>
                                    </td>

                                    <td class="px-3 py-1 border-b border-gray-500">
                                        <div class="text-sm leading-5">
                                            {{ $allotmentReleaseOrder->type }}
                                        </div>
                                    </td>

                                    <td class="px-3 py-1 border-b border-gray-500 whitespace-no-wrap">
                                        <div class="text-sm leading-5">
                                            {{ $allotmentReleaseOrder->fundAccount->code }}
                                            ({{ $allotmentReleaseOrder->fundAccount->name }})
                                        </div>
                                    </td>

                                    <td class="px-3 py-1 border-b border-gray-500">
                                        <div class="text-sm leading-5">
                                            {{ $allotmentReleaseOrder->functionProgramProject->name }}
                                        </div>
                                    </td>

                                    <td class="px-3 py-1 border-b border-gray-500">
                                        <div class="text-sm leading-5">
                                            <a href="{{ route('responsibilityCenters.show', $allotmentReleaseOrder->responsibilityCenter->id) }}"
                                                class="text-blue-600">
                                                {{ $allotmentReleaseOrder->responsibilityCenter->code }}
                                                ({{ $allotmentReleaseOrder->responsibilityCenter->title }})
                                            </a>
                                        </div>
                                    </td>

                                    <td class="px-3 py-1 border-b border-gray-500">
                                        <div class="text-sm leading-5">
                                            {{ $allotmentReleaseOrder->appropriation_source_type }}
                                        </div>
                                    </td>

                                    <td class="px-3 py-1 border-b border-gray-500 whitespace-no-wrap">
                                        <div class="text-sm leading-5">
                                            {{ date('F j, Y', strtotime($allotmentReleaseOrder->date_of_issue)) }}
                                        </div>
                                    </td>

                                    <td class="px-3 py-1 border-b border-gray-500">
                                        <div class="text-sm leading-5">
                                            {{ $allotmentReleaseOrder->purpose }}
                                        </div>
                                    </td>

                                    <td class="px-3 py-1 border-b border-gray-500">
                                        <div class="flex justify-end">
                                            @can('allotment_release_orders_show')
                                                <a href="{{ route('allotmentReleaseOrders.show', $allotmentReleaseOrder->id) }}"
                                                    class="mr-2">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-theme-11"
                                                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="1" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z">
                                                        </path>
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="1"
                                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                                        </path>
                                                    </svg>
                                                </a>
                                            @endcan

                                            <button wire:click="confirmDeleteAro({{ $allotmentReleaseOrder->id }})"
                                                class="btn btn-primary">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-theme-11"
                                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="1"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                    </path>
                                                </svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if (method_exists($allotmentReleaseOrders, 'links') && $allotmentReleaseOrders->hasPages())
                    <div class="flex justify-center mt-3">
                        {{ $allotmentReleaseOrders->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</div>
