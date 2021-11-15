@extends('../layout/' . $layout)

@section('subhead')
<title>Employee Details</title>
@endsection

@section('breadcrumbs')
<a href="{{ route('employees.index') }}" class="breadcrumb_label breadcrumb--active">Overview</a>
<i data-feather="chevron-right" class="breadcrumb__icon"></i>
<span class="breadcrumb text-gray-600">Details</span>
@endsection

@section('subcontent')
<div class="intro-y flex mt-8">
    <h2 class="text-lg font-medium text-gray-700 whitespace-no-wrap">Employee Details</h2>
</div>

<div class="grid grid-cols-16 gap-6 mt-5">
    <div class="col-span-12 xxl:col-span-9 grid grid-cols-12 gap-6">
        <div class="col-span-12 sm:col-span-6 xl:col-span-12 intro-y">
            <div class="report-box">
                <div class="box p-5">
                    <div class="flex flex-row justify-end">
                        <a href="{{ route('employees.edit', $employee->id) }}">
                            <i data-feather="edit" class="report-box__icon text-theme-11"></i>
                        </a>
                    </div>
                    <table
                        class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                        <tbody>
                            <tr>
                                <td style="width: 25%;">
                                    <h2 class="text-base text-gray-700 leading-none mt-3">Employee Number:</h2>
                                </td>
                                <td>
                                    <h2 class="text-base text-gray-600 leading-none mt-1">
                                        {{ $employee->employee_number }}
                                    </h2>
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <h2 class="text-base text-gray-700 leading-none mt-3">Name:</h2>
                                </td>
                                <td>
                                    <h2 class="text-base text-gray-600 leading-none mt-1">
                                        {{ $employee->name }}
                                    </h2>
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <h2 class="text-base text-gray-700 leading-none mt-3">Email:</h2>
                                </td>
                                <td>
                                    <h2 class="text-base text-gray-600 leading-none mt-1">
                                        {{ $employee->email }}
                                    </h2>
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <h2 class="text-base text-gray-700 leading-none mt-3">Contact Number:</h2>
                                </td>
                                <td>
                                    <h2 class="text-base text-gray-600 leading-none mt-1">
                                        {{ $employee->contact_number }}
                                    </h2>
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <h2 class="text-base text-gray-700 leading-none mt-3">Office:</h2>
                                </td>
                                <td>
                                    <h2 class="text-base text-gray-600 leading-none mt-1">
                                        {{ $employee->office }}
                                    </h2>
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <h2 class="text-base text-gray-700 leading-none mt-3">Address:</h2>
                                </td>
                                <td>
                                    <h2 class="text-base text-gray-600 leading-none mt-1">
                                        {{ $employee->address }}
                                    </h2>
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <h2 class="text-base text-gray-700 leading-none mt-3">Gender:</h2>
                                </td>
                                <td>
                                    <h2 class="text-base text-gray-600 leading-none mt-1">
                                        {{ $employee->gender }}
                                    </h2>
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <h2 class="text-base text-gray-700 leading-none mt-3">Job Title:</h2>
                                </td>
                                <td>
                                    <h2 class="text-base text-gray-600 leading-none mt-1">
                                        {{ $employee->job_title }}
                                    </h2>
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <h2 class="text-base text-gray-700 leading-none mt-3">Job Description:</h2>
                                </td>
                                <td>
                                    <h2 class="text-base text-gray-600 leading-none mt-1">
                                        {{ $employee->job_description }}
                                    </h2>
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <h2 class="text-base text-gray-700 leading-none mt-3">Job State:</h2>
                                </td>
                                <td>
                                    <h2 class="text-base text-gray-600 leading-none mt-1">
                                        {{ $employee->job_state }}
                                    </h2>
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <h2 class="text-base text-gray-700 leading-none mt-3">Grade:</h2>
                                </td>
                                <td>
                                    <h2 class="text-base text-gray-600 leading-none mt-1">
                                        {{ $employee->grade }}
                                    </h2>
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <h2 class="text-base text-gray-700 leading-none mt-3">Office:</h2>
                                </td>
                                <td>
                                    <h2 class="text-base text-gray-600 leading-none mt-1">
                                        @if ($employee->responsibilityCenter)
                                            {{ $employee->responsibilityCenter->title }}
                                        @endif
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
