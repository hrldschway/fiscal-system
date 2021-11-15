@extends('../layout/' . $layout)

@section('subhead')
    <title>Responsibility Center Type Details</title>
@endsection

@section('breadcrumbs')
<a href="{{ route('responsibilityCenterTypes.index') }}" class="breadcrumb_label breadcrumb--active">Overview</a>
<i data-feather="chevron-right" class="breadcrumb__icon"></i>
<span class="breadcrumb text-gray-600">Details</span>
@endsection

@section('subcontent')
<div class="intro-y flex mt-8">
    <h2 class="text-lg font-medium text-gray-700 whitespace-no-wrap">Responsibility Center Type Details</h2>
</div>

<div class="grid grid-cols-16 gap-6 mt-3">
    <div class="col-span-12 xxl:col-span-9 grid grid-cols-12 gap-6">
        <div class="col-span-12 sm:col-span-6 xl:col-span-12 intro-y">
            <div class="report-box">
                <div class="box p-5">
                    <div class="flex flex-row justify-end">
                        <a href="{{ route('responsibilityCenterTypes.edit', $responsibilityCenterType->id) }}">
                            <i data-feather="edit" class="report-box__icon text-theme-11"></i>
                        </a>
                    </div>
                    <table
                        class="min-w-max w-3/4 table-auto">
                        <tbody>

                            <tr class="w-full flex items-start justify-between">
                                <td class="w-1/2 py-1 px-3 text-left text-base font-medium text-gray-700 leading-none">
                                    Name:
                                </td>
                                <td class="w-full py-1 px-3 text-left text-base font-normal text-gray-600 leading-5">
                                    {{ $responsibilityCenterType->name }}
                                </td>
                            </tr>

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-span-12 intro-y box mt-3">
        @livewire('responsibility-center-type.show', ['responsibilityCenterTypeId' => $responsibilityCenterType->id])
    </div>
</div>
@endsection
