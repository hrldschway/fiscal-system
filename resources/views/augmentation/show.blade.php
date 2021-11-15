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

<div class="grid grid-cols-16 gap-6 mt-5">
    <div class="col-span-12 xxl:col-span-9 grid grid-cols-12 gap-6">
        <div class="col-span-12 sm:col-span-6 xl:col-span-12 intro-y">
            <div class="report-box">
                <div class="box p-5">
                    <div class="flex flex-row justify-end">
                        <a href="{{ route('augmentations.edit', $augmentation->id) }}">
                            <i data-feather="edit" class="report-box__icon text-theme-11"></i>
                        </a>
                    </div>
                    <table
                        class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                        <tbody>

                            <tr>
                                <td style="width: 25%;">
                                    <h2 class="text-base text-gray-700 leading-none mt-3">Responsibility Center:</h2>
                                </td>
                                <td>
                                    <h2 class="text-base text-gray-600 leading-none mt-1">
                                        {{ $augmentation->responsibilityCenter->code }} - {{ $augmentation->responsibilityCenter->title }}
                                    </h2>
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <h2 class="text-base text-gray-700 leading-none mt-3">FPP:</h2>
                                </td>
                                <td>
                                    <h2 class="text-base text-gray-600 leading-none mt-1">
                                        {{ $augmentation->functionProgramProject->code }} - {{ $augmentation->functionProgramProject->name }}
                                    </h2>
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <h2 class="text-base text-gray-700 leading-none mt-3">Chart of Account:</h2>
                                </td>
                                <td>
                                    <h2 class="text-base text-gray-600 leading-none mt-1">
                                        {{ $augmentation->chartOfAccount->code }} - {{ $augmentation->chartOfAccount->name }}
                                    </h2>
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <h2 class="text-base text-gray-700 leading-none mt-3">Particulars:</h2>
                                </td>
                                <td>
                                    <h2 class="text-base text-gray-600 leading-none mt-1">
                                        {{ $augmentation->particulars }}
                                    </h2>
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <h2 class="text-base text-gray-700 leading-none mt-3">Date Entry:</h2>
                                </td>
                                <td>
                                    <h2 class="text-base text-gray-600 leading-none mt-1">
                                        {{ date('F j, Y', strtotime($augmentation->date_entry)) }}
                                    </h2>
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <h2 class="text-base text-gray-700 leading-none mt-3">Reference Number:</h2>
                                </td>
                                <td>
                                    <h2 class="text-base text-gray-600 leading-none mt-1">
                                        {{ $augmentation->reference_number }}
                                    </h2>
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
