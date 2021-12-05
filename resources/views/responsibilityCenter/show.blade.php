@extends('../layout/' . $layout)

@section('subhead')
<title>Responsibility Center Details</title>
@endsection

@section('breadcrumbs')
<a href="{{ route('responsibilityCenters.index') }}" class="breadcrumb_label breadcrumb--active">Overview</a>
<i data-feather="chevron-right" class="breadcrumb__icon"></i>
<span class="breadcrumb text-gray-600">Details</span>
@endsection

@section('subcontent')
<div class="intro-y flex mt-8">
    <h2 class="text-lg font-medium text-gray-800 whitespace-no-wrap">Responsibility Center Details</h2>
</div>

<div class="col-span-12 sm:col-span-6 xl:col-span-12 intro-y mt-3">
    <div class="report-box">
        <div class="box p-5">
        <div class="flex justify-end">
                <a href="{{ route('responsibilityCenters.edit', $responsibilityCenter->id) }}">
                    <i data-feather="edit" class="report-box__icon text-theme-11"></i>
                </a>
            </div>
            <table
                class="min-w-max w-3/4 table-auto">
                <tbody>

                    <tr class="w-full flex items-start justify-between">
                        <td class="w-1/2 py-1 px-3 text-left text-base font-medium text-gray-800 leading-none">
                            Code:
                        </td>
                        <td class="w-full py-1 px-3 text-left text-base font-normal text-gray-800 leading-5">
                            {{ $responsibilityCenter->code }}
                        </td>
                    </tr>

                    <tr class="w-full flex items-start justify-between">
                        <td class="w-1/2 py-1 px-3 text-left text-base font-medium text-gray-800 leading-none">
                            Title:
                        </td>
                        <td class="w-full py-1 px-3 text-left text-base font-normal text-gray-800 leading-5">
                            {{ $responsibilityCenter->title }}
                        </td>
                    </tr>

                    <tr class="w-full flex items-start justify-between">
                        <td class="w-1/2 py-1 px-3 text-left text-base font-medium text-gray-800 leading-none">
                            Acronym:
                        </td>
                        <td class="w-full py-1 px-3 text-left text-base font-normal text-gray-800 leading-5">
                            {{ $responsibilityCenter->acronym }}
                        </td>
                    </tr>

                    <tr class="w-full flex items-start justify-between">
                        <td class="w-1/2 py-1 px-3 text-left text-base font-medium text-gray-800 leading-none">
                            Description:
                        </td>
                        <td class="w-full py-1 px-3 text-left text-base font-normal text-gray-800 leading-5">
                            {{ $responsibilityCenter->description }}
                        </td>
                    </tr>

                    <tr class="w-full flex items-start justify-between">
                        <td class="w-1/2 py-1 px-3 text-left text-base font-medium text-gray-800 leading-none">
                            Type:
                        </td>
                        <td class="w-full py-1 px-3 text-left text-base font-normal text-gray-800 leading-5">
                            {{ $responsibilityCenter->type }}
                        </td>
                    </tr>

                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
