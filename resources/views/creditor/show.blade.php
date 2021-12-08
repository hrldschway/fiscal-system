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
    <div class="col-span-12 grid grid-cols-12 gap-6">
        <div class="col-span-12 sm:col-span-6 xl:col-span-12 intro-y">
            <div class="report-box">
                <div class="box p-5">
                    <div class="flex flex-row justify-end">
                        @can('creditors_edit')
                            <a href="{{ route('creditors.edit', $creditor->id) }}">
                                <i data-feather="edit" class="report-box__icon text-theme-11"></i>
                            </a>
                        @endcan
                    </div>

                    <table
                        class="min-w-max w-3/4 table-auto">
                        <tbody>

                            <tr class="w-full flex items-start justify-between">
                                <td class="w-1/2 py-1 px-3 text-left text-base font-medium text-gray-800 leading-none">
                                    Name:
                                </td>
                                <td class="w-full py-1 px-3 text-left text-base font-normal text-gray-800 leading-5">
                                    {{ $creditor->name }}
                                </td>
                            </tr>

                            <tr class="w-full flex items-start justify-between">
                                <td class="w-1/2 py-1 px-3 text-left text-base font-medium text-gray-800 leading-none">
                                    Office:
                                </td>
                                <td class="w-full py-1 px-3 text-left text-base font-normal text-gray-800 leading-5">
                                    {{ $creditor->office }}
                                </td>
                            </tr>

                            <tr class="w-full flex items-start justify-between">
                                <td class="w-1/2 py-1 px-3 text-left text-base font-medium text-gray-800 leading-none">
                                    Address:
                                </td>
                                <td class="w-full py-1 px-3 text-left text-base font-normal text-gray-800 leading-5">
                                    {{ $creditor->address }}
                                </td>
                            </tr>

                            <tr class="w-full flex items-start justify-between">
                                <td class="w-1/2 py-1 px-3 text-left text-base font-medium text-gray-800 leading-none">
                                    TIN:
                                </td>
                                <td class="w-full py-1 px-3 text-left text-base font-normal text-gray-800 leading-5">
                                    {{ $creditor->tin }}
                                </td>
                            </tr>

                            <tr class="w-full flex items-start justify-between">
                                <td class="w-1/2 py-1 px-3 text-left text-base font-medium text-gray-800 leading-none">
                                    Contact Number:
                                </td>
                                <td class="w-full py-1 px-3 text-left text-base font-normal text-gray-800 leading-5">
                                    {{ $creditor->contact_number }}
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
