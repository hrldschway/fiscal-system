@extends('../layout/' . $layout)

@section('subhead')
    <title>Augmentation Details</title>
@endsection

@section('breadcrumbs')
    <a href="{{ route('augmentations.index') }}" class="breadcrumb_label breadcrumb--active">Overview</a>
    <i data-feather="chevron-right" class="breadcrumb__icon"></i>
    <span class="breadcrumb text-gray-600">Details</span>
@endsection

@section('subcontent')
    <div class="intro-y flex mt-8">
        <h2 class="text-lg font-medium text-gray-700 whitespace-no-wrap">Augmentation Details</h2>
    </div>

    <div class="grid grid-cols-16 gap-6 mt-3">
        <div class="col-span-12 xxl:col-span-9 grid grid-cols-12 gap-6">
            <div class="col-span-12 sm:col-span-6 xl:col-span-12 intro-y">
                <div class="report-box">
                    <div class="box p-5">
                        <div class="flex flex-row justify-end">
                            <a href="{{ route('augmentations.edit', $augmentation->id) }}">
                                <i data-feather="edit" class="report-box__icon text-theme-11"></i>
                            </a>
                        </div>
                        <table class="min-w-max w-3/4 table-auto">
                            <tbody>

                                <tr class="w-full flex items-start justify-between">
                                    <td class="w-1/2 py-1 px-3 text-left text-base font-medium text-gray-700 leading-none">
                                        Source Responsibility Center:
                                    </td>
                                    <td class="w-full py-1 px-3 text-left text-base font-normal text-gray-600 leading-5">
                                        <a
                                            href="{{ route('responsibilityCenters.show', $augmentation->source_responsibility_center_id) }}">
                                            {{ $augmentation->sourceResponsibilityCenter->code }}
                                            - {{ $augmentation->sourceResponsibilityCenter->title }}
                                        </a>
                                    </td>
                                </tr>

                                <tr class="w-full flex items-start justify-between">
                                    <td class="w-1/2 py-1 px-3 text-left text-base font-medium text-gray-700 leading-none">
                                        Source Chart Of Account:
                                    </td>
                                    <td class="w-full py-1 px-3 text-left text-base font-normal text-gray-600 leading-5">
                                        <a
                                            href="{{ route('chartOfAccounts.show', $augmentation->source_chart_of_account_id) }}">
                                            {{ $augmentation->sourceChartOfAccount->code }}
                                            - {{ $augmentation->sourceChartOfAccount->name }}
                                        </a>
                                    </td>
                                </tr>

                                <tr class="w-full flex items-start justify-between">
                                    <td class="w-1/2 py-1 px-3 text-left text-base font-medium text-gray-700 leading-none">
                                        Destination Responsibility Center:
                                    </td>
                                    <td class="w-full py-1 px-3 text-left text-base font-normal text-gray-600 leading-5">
                                        <a
                                            href="{{ route('responsibilityCenters.show', $augmentation->destination_responsibility_center_id) }}">
                                            {{ $augmentation->destinationResponsibilityCenter->code }}
                                            - {{ $augmentation->destinationResponsibilityCenter->title }}
                                        </a>
                                    </td>
                                </tr>

                                <tr class="w-full flex items-start justify-between">
                                    <td class="w-1/2 py-1 px-3 text-left text-base font-medium text-gray-700 leading-none">
                                        Destination Chart Of Account:
                                    </td>
                                    <td class="w-full py-1 px-3 text-left text-base font-normal text-gray-600 leading-5">
                                        <a href="{{ route('responsibilityCenters.show', $augmentation->destination_chart_of_account_id) }}">
                                            {{ $augmentation->destinationChartOfAccount->code }}
                                            - {{ $augmentation->destinationChartOfAccount->name }}
                                        </a>
                                    </td>
                                </tr>

                                <tr class="w-full flex items-start justify-between">
                                    <td class="w-1/2 py-1 px-3 text-left text-base font-medium text-gray-700 leading-none">
                                        Appropriation Source:
                                    </td>
                                    <td class="w-full py-1 px-3 text-left text-base font-normal text-gray-600 leading-5">
                                        <a href="{{ route('appropriationSources.show', $augmentation->appropriation_source_id) }}">
                                            {{ $augmentation->appropriationSource->title }}
                                        </a>
                                    </td>
                                </tr>

                                <tr class="w-full flex items-start justify-between">
                                    <td class="w-1/2 py-1 px-3 text-left text-base font-medium text-gray-700 leading-none">
                                        Date Entry:
                                    </td>
                                    <td class="w-full py-1 px-3 text-left text-base font-normal text-gray-600 leading-5">
                                        {{ date('F j, Y', strtotime($augmentation->date_entry)) }}
                                    </td>
                                </tr>

                                <tr class="w-full flex items-start justify-between">
                                    <td class="w-1/2 py-1 px-3 text-left text-base font-medium text-gray-700 leading-none">
                                        Reference Number:
                                    </td>
                                    <td class="w-full py-1 px-3 text-left text-base font-normal text-gray-600 leading-5">
                                        {{ $augmentation->reference_number }}
                                    </td>
                                </tr>

                                <tr class="w-full flex items-start justify-between">
                                    <td class="w-1/2 py-1 px-3 text-left text-base font-medium text-gray-700 leading-none">
                                        Amount:
                                    </td>
                                    <td class="w-full py-1 px-3 text-left text-base font-normal text-gray-600 leading-5">
                                        ₱{{ number_format($augmentation->amount, 2) }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
