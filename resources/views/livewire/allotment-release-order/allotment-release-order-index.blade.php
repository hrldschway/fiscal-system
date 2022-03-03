<div>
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

                <div class="intro-y overflow-x-auto mt-8 sm:mt-0">
                    <table class="table table-report sm:mt-2">
                        <thead>
                            <tr>
                                <th class="text-left">
                                    ARO Number
                                </th>
                                <th class="text-left">
                                    Type
                                </th>
                                <th class="text-left">
                                    Fund Account
                                </th>
                                <th class="text-left">
                                    FPP
                                </th>
                                <th class="text-left">
                                    Responsibility Center
                                </th>
                                <th class="text-left">
                                    Appropriation Source Type
                                </th>
                                <th class="text-left">
                                    Date of Issue
                                </th>
                                <th class="text-left">
                                    Purpose
                                </th>
                                <th class="whitespace-no-wrap text-right">
                                    Action
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($allotmentReleaseOrders as $allotmentReleaseOrder)
                                <tr class="intro-x" style="{{ $allotmentReleaseOrder->allotmentReleaseOrderItemUnapproved->count() > 0 ? 'color: red !important;' : '' }}">
                                    <td class="text-left">
                                        {{ $allotmentReleaseOrder->id }}
                                    </td>
                                    <td class="text-left">
                                        {{ $allotmentReleaseOrder->type }}
                                    </td>
                                    <td class="text-left whitespace-no-wrap">
                                        @if ($allotmentReleaseOrder->fundAccount)
                                            {{ $allotmentReleaseOrder->fundAccount->code }}
                                            ({{ $allotmentReleaseOrder->fundAccount->name }})
                                        @endif
                                    </td>
                                    <td class="text-left">
                                        {{ $allotmentReleaseOrder->functionProgramProject->name }}
                                    </td>
                                    <td class="text-left">
                                        <a href="{{ route('responsibilityCenters.show', $allotmentReleaseOrder->responsibilityCenter->id) }}" class="text-theme-1 dark:text-theme-10 truncate">
                                            {{ $allotmentReleaseOrder->responsibilityCenter->code }}
                                            ({{ $allotmentReleaseOrder->responsibilityCenter->title }})
                                        </a>
                                    </td>
                                    <td class="text-left whitespace-no-wrap">
                                        {{ $allotmentReleaseOrder->appropriation_source_type }}
                                    </td>
                                    <td class="text-left whitespace-no-wrap">
                                        {{ date('F j, Y', strtotime($allotmentReleaseOrder->date_of_issue)) }}
                                    </td>
                                    <td class="text-left">
                                        {{ $allotmentReleaseOrder->purpose }}
                                    </td>
                                    <td>
                                        <div class="flex justify-end">
                                            @can('allotment_release_orders_show')
                                                <a href="{{ route('allotmentReleaseOrders.show', $allotmentReleaseOrder->id) }}"
                                                    class="mr-2">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-theme-11"
                                                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="1" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="1"
                                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                                        </path>
                                                    </svg>
                                                </a>
                                            @endcan

                                            {{-- <a
                                                href="{{ route('allotmentReleaseOrders.edit', $allotmentReleaseOrder) }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                                                    class="feather feather-edit report-box__icon text-theme-11">
                                                    <path
                                                        d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7">
                                                    </path>
                                                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z">
                                                    </path>
                                                </svg>
                                            </a>
                                            <form
                                                action="{{ route('allotmentReleaseOrders.destroy', $allotmentReleaseOrder->id) }}"
                                                method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                        stroke-width="1.5" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="feather feather-trash report-box__icon text-theme-11">
                                                        <polyline points="3 6 5 6 21 6"></polyline>
                                                        <path
                                                            d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2">
                                                        </path>
                                                    </svg>
                                                </button>
                                            </form> --}}
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @if (method_exists($allotmentReleaseOrders, 'links'))
                        <div class="flex justify-center">
                            {{ $allotmentReleaseOrders->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
