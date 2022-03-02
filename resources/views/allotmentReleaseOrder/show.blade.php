@extends('../layout/' . $layout)

@section('subhead')
    <title>
        Allotment Release Order Details
    </title>
@endsection

@section('breadcrumbs')
    <a href="{{ route('allotmentReleaseOrders.index') }}" class="breadcrumb_label breadcrumb--active">Overview</a>
    <i data-feather="chevron-right" class="breadcrumb__icon"></i>
    <span class="breadcrumb text-gray-600">Details</span>
@endsection

@section('subcontent')
    <div class="intro-y flex justify-between items-center mt-8">
        <h2 class="text-lg font-medium text-gray-700 whitespace-no-wrap">
            Allotment Release Order Details
        </h2>
        
        <div class="flex">
            <a href="{{ route('signatories.index') }}" class="button text-white bg-theme-1 shadow-md mr-2" target="_blank">Signatories</a>

            @can('print_allotment_release_orders')
                <a href="{{ route('reports.print.allotmentReleaseOrders', $allotmentReleaseOrder->id) }}" target="_blank"
                    class="items-center hidden px-4 py-2 space-x-3 text-gray-600 transition-colors duration-200
                    transform border rounded-lg lg:flex dark:text-gray-200 dark:border-gray-200 hover:bg-gray-100 
                    dark:hover:bg-gray-700 focus:outline-none">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                        stroke-linejoin="round" class="feather feather-printer w-4 h-4 mr-2">
                        <polyline points="6 9 6 2 18 2 18 9"></polyline>
                        <path
                            d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2">
                        </path>
                        <rect x="6" y="14" width="12" height="8"></rect>
                    </svg>
                    Print
                </a>
            @endcan
        </div>
    </div>

    <div class="grid grid-cols-16 gap-6 mt-3">
        <div class="col-span-12 grid grid-cols-12 gap-6">
            <div class="col-span-12 sm:col-span-6 xl:col-span-12 intro-y">
                <div class="report-box">
                    <div class="box p-5">
                        <table class="min-w-max w-3/4 table-auto">
                            <tbody>
                                <tr class="w-full flex items-start justify-between">
                                    <td class="w-1/2 py-1 px-3 text-left text-base font-medium text-gray-700 leading-none">
                                        ARO Number:
                                    </td>
                                    <td class="w-full py-1 px-3 text-left text-base font-normal text-gray-600 leading-5">
                                        {{ $allotmentReleaseOrder->id }}
                                    </td>
                                </tr>
                                
                                <tr class="w-full flex items-start justify-between">
                                    <td class="w-1/2 py-1 px-3 text-left text-base font-medium text-gray-700 leading-none">
                                        Type:
                                    </td>
                                    <td class="w-full py-1 px-3 text-left text-base font-normal text-gray-600 leading-5">
                                        {{ $allotmentReleaseOrder->type }}
                                    </td>
                                </tr>
                                
                                <tr class="w-full flex items-start justify-between">
                                    <td class="w-1/2 py-1 px-3 text-left text-base font-medium text-gray-700 leading-none">
                                        Fund Account:
                                    </td>
                                    <td class="w-full py-1 px-3 text-left text-base font-normal text-gray-600 leading-5">
                                        @if ($allotmentReleaseOrder->fundAccount)
                                            {{ $allotmentReleaseOrder->fundAccount->code }}
                                            ({{ $allotmentReleaseOrder->fundAccount->name }})
                                        @endif
                                    </td>
                                </tr>

                                <tr class="w-full flex items-start justify-between">
                                    <td class="w-1/2 py-1 px-3 text-left text-base font-medium text-gray-700 leading-none">
                                        Function Program Project:
                                    </td>
                                    <td class="w-full py-1 px-3 text-left text-base font-normal text-gray-600 leading-5">
                                        {{ $allotmentReleaseOrder->functionProgramProject->code }} -
                                        {{ $allotmentReleaseOrder->functionProgramProject->name }}
                                    </td>
                                </tr>

                                <tr class="w-full flex items-start justify-between">
                                    <td class="w-1/2 py-1 px-3 text-left text-base font-medium text-gray-700 leading-none">
                                        Responsibility Center:
                                    </td>
                                    <td class="w-full py-1 px-3 text-left text-base font-normal text-gray-600 leading-5">
                                        {{ $allotmentReleaseOrder->responsibilityCenter->code }}
                                        ({{ $allotmentReleaseOrder->responsibilityCenter->title }})
                                    </td>
                                </tr>

                                <tr class="w-full flex items-start justify-between">
                                    <td class="w-1/2 py-1 px-3 text-left text-base font-medium text-gray-700 leading-none">
                                        Appropriation Source Type:
                                    </td>
                                    <td class="w-full py-1 px-3 text-left text-base font-normal text-gray-600 leading-5">
                                        {{ $allotmentReleaseOrder->appropriation_source_type }}
                                    </td>
                                </tr>

                                <tr class="w-full flex items-start justify-between">
                                    <td class="w-1/2 py-1 px-3 text-left text-base font-medium text-gray-700 leading-none">
                                        Date of Issue:
                                    </td>
                                    <td class="w-full py-1 px-3 text-left text-base font-normal text-gray-600 leading-5">
                                        {{ date('F j, Y', strtotime($allotmentReleaseOrder->date_of_issue)) }}
                                    </td>
                                </tr>

                                <tr class="w-full flex items-start justify-between">
                                    <td class="w-1/2 py-1 px-3 text-left text-base font-medium text-gray-700 leading-none">
                                        Purpose:
                                    </td>
                                    <td class="w-full py-1 px-3 text-left text-base font-normal text-gray-600 leading-5">
                                        {{ $allotmentReleaseOrder->purpose }}
                                    </td>
                                </tr>

                                <tr class="w-full flex items-start justify-between">
                                    <td class="w-1/2 py-1 px-3 text-left text-base font-medium text-gray-700 leading-none">
                                        Notes:
                                    </td>
                                    <td class="w-full py-1 px-3 text-left text-base font-normal text-gray-600 leading-5">
                                        {{ $allotmentReleaseOrder->notes }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @livewire('allotment-release-order.allotment-release-order-item-list',
        ['allotmentReleaseOrderId' => $allotmentReleaseOrder->id],
        key('allotment-release-order-' . $allotmentReleaseOrder->id . '-user-' . $user->id)
    )
@endsection
