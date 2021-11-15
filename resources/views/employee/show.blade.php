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

<div class="grid grid-cols-16 gap-6 mt-3">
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
                        class="min-w-max w-3/4 table-auto">
                        <tbody>

                            <tr class="w-full flex items-start justify-between">
                                <td class="w-1/2 py-1 px-3 text-left text-base font-medium text-gray-700 leading-none">
                                    Employee Number:
                                </td>
                                <td class="w-full py-1 px-3 text-left text-base font-normal text-gray-600 leading-5">
                                    {{ $employee->employee_number }}
                                </td>
                            </tr>

                            <tr class="w-full flex items-start justify-between">
                                <td class="w-1/2 py-1 px-3 text-left text-base font-medium text-gray-700 leading-none">
                                    Name:
                                </td>
                                <td class="w-full py-1 px-3 text-left text-base font-normal text-gray-600 leading-5">
                                    {{ $employee->name }}
                                </td>
                            </tr>

                            <tr class="w-full flex items-start justify-between">
                                <td class="w-1/2 py-1 px-3 text-left text-base font-medium text-gray-700 leading-none">
                                    Email:
                                </td>
                                <td class="w-full py-1 px-3 text-left text-base font-normal text-gray-600 leading-5">
                                    {{ $employee->email }}
                                </td>
                            </tr>

                            <tr class="w-full flex items-start justify-between">
                                <td class="w-1/2 py-1 px-3 text-left text-base font-medium text-gray-700 leading-none">
                                    Contact Number:
                                </td>
                                <td class="w-full py-1 px-3 text-left text-base font-normal text-gray-600 leading-5">
                                    {{ $employee->contact_number }}
                                </td>
                            </tr>

                            <tr class="w-full flex items-start justify-between">
                                <td class="w-1/2 py-1 px-3 text-left text-base font-medium text-gray-700 leading-none">
                                    Office:
                                </td>
                                <td class="w-full py-1 px-3 text-left text-base font-normal text-gray-600 leading-5">
                                    {{ $employee->office }}
                                </td>
                            </tr>

                            <tr class="w-full flex items-start justify-between">
                                <td class="w-1/2 py-1 px-3 text-left text-base font-medium text-gray-700 leading-none">
                                    Address:
                                </td>
                                <td class="w-full py-1 px-3 text-left text-base font-normal text-gray-600 leading-5">
                                    {{ $employee->address }}
                                </td>
                            </tr>

                            <tr class="w-full flex items-start justify-between">
                                <td class="w-1/2 py-1 px-3 text-left text-base font-medium text-gray-700 leading-none">
                                    Gender:
                                </td>
                                <td class="w-full py-1 px-3 text-left text-base font-normal text-gray-600 leading-5">
                                    {{ $employee->gender }}
                                </td>
                            </tr>

                            <tr class="w-full flex items-start justify-between">
                                <td class="w-1/2 py-1 px-3 text-left text-base font-medium text-gray-700 leading-none">
                                    Job Title:
                                </td>
                                <td class="w-full py-1 px-3 text-left text-base font-normal text-gray-600 leading-5">
                                    {{ $employee->job_title }}
                                </td>
                            </tr>

                            <tr class="w-full flex items-start justify-between">
                                <td class="w-1/2 py-1 px-3 text-left text-base font-medium text-gray-700 leading-none">
                                    Job Description:
                                </td>
                                <td class="w-full py-1 px-3 text-left text-base font-normal text-gray-600 leading-5">
                                    {{ $employee->job_description }}
                                </td>
                            </tr>

                            <tr class="w-full flex items-start justify-between">
                                <td class="w-1/2 py-1 px-3 text-left text-base font-medium text-gray-700 leading-none">
                                    Job State:
                                </td>
                                <td class="w-full py-1 px-3 text-left text-base font-normal text-gray-600 leading-5">
                                    {{ $employee->job_state }}
                                </td>
                            </tr>

                            <tr class="w-full flex items-start justify-between">
                                <td class="w-1/2 py-1 px-3 text-left text-base font-medium text-gray-700 leading-none">
                                    Grade:
                                </td>
                                <td class="w-full py-1 px-3 text-left text-base font-normal text-gray-600 leading-5">
                                    {{ $employee->grade }}
                                </td>
                            </tr>

                            <tr class="w-full flex items-start justify-between">
                                <td class="w-1/2 py-1 px-3 text-left text-base font-medium text-gray-700 leading-none">
                                    Office:
                                </td>
                                <td class="w-full py-1 px-3 text-left text-base font-normal text-gray-600 leading-5">
                                    @if ($employee->responsibilityCenter)
                                        {{ $employee->responsibilityCenter->title }}
                                    @endif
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
