@extends('../layout/' . $layout)

@section('subhead')
<title>Appropriation Adjustments Details</title>
@endsection

@section('breadcrumbs')
<a href="{{ route('appropriationAdjustments.index') }}" class="breadcrumb_label breadcrumb--active">Overview</a>
<i data-feather="chevron-right" class="breadcrumb__icon"></i>
<span class="breadcrumb text-gray-600">Details</span>
@endsection

@section('subcontent')
<div class="intro-y flex mt-8 col-span-12">
    <div class="w-full flex justify-between items-center">
        <div class="intro-y flex flex-wrap sm:flex-no-wrap items-center">
            <h2 class="text-lg font-medium text-gray-700 whitespace-no-wrap">Appropriation Adjustments Details</h2>
        </div>

        @can('appropriation_adjustments_create')
            <div class="flex justify-end items-center">
                <a href="{{ route('appropriationAdjustments.addFund', $appropriationAdjustment->id) }}">
                    <button class="button text-white bg-theme-1 shadow-md mr-2">
                        Add Fund
                    </button>
                </a>
            </div>
        @endcan
    </div>
</div>

<div class="grid grid-cols-16 gap-6 mt-3">
    <div class="col-span-12 grid grid-cols-12 gap-6">
        <div class="col-span-12 sm:col-span-6 xl:col-span-12 intro-y">
            <div class="report-box">
                <div class="box p-5">
                    <div class="flex flex-row justify-end">
                        <a href="{{ route('appropriationAdjustments.edit', $appropriationAdjustment->id) }}">
                            <i data-feather="edit" class="report-box__icon text-theme-11"></i>
                        </a>
                    </div>
                    <table
                        class="min-w-max w-3/4 table-auto">
                        <tbody>

                            <tr class="w-full flex items-start justify-between">
                                <td class="w-1/2 py-1 px-3 text-left text-base font-medium text-gray-800 leading-none">
                                    Appropriate Source:
                                </td>
                                <td class="w-full py-1 px-3 text-left text-base font-normal text-gray-800 leading-5">
                                    {{ $appropriationAdjustment->appropriationSource->title }}
                                </td>
                            </tr>

                            <tr class="w-full flex items-start justify-between">
                                <td class="w-1/2 py-1 px-3 text-left text-base font-medium text-gray-800 leading-none">
                                    Date of Entry:
                                </td>
                                <td class="w-full py-1 px-3 text-left text-base font-normal text-gray-800 leading-5">
                                    {{ date('F j, Y', strtotime($appropriationAdjustment->date_of_entry )) }}
                                </td>
                            </tr>

                            <tr class="w-full flex items-start justify-between">
                                <td class="w-1/2 py-1 px-3 text-left text-base font-medium text-gray-800 leading-none">
                                    Resposibility Center:
                                </td>
                                <td class="w-full py-1 px-3 text-left text-base font-normal text-gray-800 leading-5">
                                    {{ $appropriationAdjustment->responsibilityCenter->code }}  ({{ $appropriationAdjustment->responsibilityCenter->title }})
                                </td>
                            </tr>

                            <tr class="w-full flex items-start justify-between">
                                <td class="w-1/2 py-1 px-3 text-left text-base font-medium text-gray-800 leading-none">
                                    Chart of Account:
                                </td>
                                <td class="w-full py-1 px-3 text-left text-base font-normal text-gray-800 leading-5">
                                    {{ $appropriationAdjustment->chartOfAccount->code }}
                                </td>
                            </tr>

                            <tr class="w-full flex items-start justify-between">
                                <td class="w-1/2 py-1 px-3 text-left text-base font-medium text-gray-800 leading-none">
                                    Object of Expenditures:
                                </td>
                                <td class="w-full py-1 px-3 text-left text-base font-normal text-gray-800 leading-5">
                                    {{ $appropriationAdjustment->chartOfAccount->name }}
                                </td>
                            </tr>

                            <tr class="w-full flex items-start justify-between">
                                <td class="w-1/2 py-1 px-3 text-left text-base font-medium text-gray-800 leading-none">
                                    Amount:
                                </td>
                                <td class="w-full py-1 px-3 text-left text-base font-normal text-gray-800 leading-5">
                                    @money($appropriationAdjustment->amount ?? 0, 'PHP')
                                </td>
                            </tr>

                            <tr class="w-full flex items-start justify-between">
                                <td class="w-1/2 py-1 px-3 text-left text-base font-medium text-gray-800 leading-none">
                                    Year:
                                </td>
                                <td class="w-full py-1 px-3 text-left text-base font-normal text-gray-800 leading-5">
                                    {{ $appropriationAdjustment->year }}
                                </td>
                            </tr>

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-span-12 intro-y box mt-3">
        @livewire('appropriation-adjustment.transactions', ['appropriationAdjustmentId' => $appropriationAdjustment->id])
    </div>
</div>
@endsection
