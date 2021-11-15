@extends('../layout/' . $layout)

@section('subhead')
<title>Creditor Details</title>
@endsection

@section('breadcrumbs')
<a href="{{ route('creditors.index') }}" class="breadcrumb_label breadcrumb--active">Overview</a>
<i data-feather="chevron-right" class="breadcrumb__icon"></i>
<span class="breadcrumb text-gray-600">Details</span>
@endsection

@section('subcontent')
<div class="intro-y flex mt-8">
    <h2 class="text-lg font-medium text-gray-700 whitespace-no-wrap">Creditor Details</h2>
</div>

<div class="grid grid-cols-16 gap-6 mt-5">
    <div class="col-span-12 xxl:col-span-9 grid grid-cols-12 gap-6">
        <div class="col-span-12 sm:col-span-6 xl:col-span-12 intro-y">
            <div class="report-box">
                <div class="box p-5">
                    <div class="flex flex-row justify-end">
                        <a href="{{ route('creditors.edit', $creditor->id) }}">
                            <i data-feather="edit" class="report-box__icon text-theme-11"></i>
                        </a>
                    </div>
                    <table
                        class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                        <tbody>

                            <tr>
                                <td style="width: 25%;">
                                    <h2 class="text-base text-gray-700 leading-none mt-3">Name:</h2>
                                </td>
                                <td>
                                    <h2 class="text-base text-gray-600 leading-none mt-1">
                                        {{ $creditor->name }}
                                    </h2>
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <h2 class="text-base text-gray-700 leading-none mt-3">Office:</h2>
                                </td>
                                <td>
                                    <h2 class="text-base text-gray-600 leading-none mt-1">
                                        {{ $creditor->office }}
                                    </h2>
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <h2 class="text-base text-gray-700 leading-none mt-3">Address:</h2>
                                </td>
                                <td>
                                    <h2 class="text-base text-gray-600 leading-none mt-1">
                                        {{ $creditor->address }}
                                    </h2>
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <h2 class="text-base text-gray-700 leading-none mt-3">TIN:</h2>
                                </td>
                                <td>
                                    <h2 class="text-base text-gray-600 leading-none mt-1">
                                        {{ $creditor->tin }}
                                    </h2>
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <h2 class="text-base text-gray-700 leading-none mt-3">Contact Number:</h2>
                                </td>
                                <td>
                                    <h2 class="text-base text-gray-600 leading-none mt-1">
                                        {{ $creditor->contact_number }}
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
