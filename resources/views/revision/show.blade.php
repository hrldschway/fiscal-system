@extends('../layout/' . $layout)

@section('subhead')
<title>Revision Details</title>
@endsection

@section('breadcrumbs')
<a href="{{ route('revisions.index') }}" class="breadcrumb_label breadcrumb--active">Overview</a>
<i data-feather="chevron-right" class="breadcrumb__icon"></i>
<span class="breadcrumb text-gray-600">Details</span>
@endsection

@section('subcontent')
<div class="intro-y flex mt-8">
    <h2 class="text-lg font-medium text-gray-800 whitespace-no-wrap">Revision Details</h2>
</div>

<div class="grid grid-cols-16 gap-6 mt-3">
    <div class="col-span-12 grid grid-cols-12 gap-6">
        <div class="col-span-12 sm:col-span-6 xl:col-span-12 intro-y">
            <div class="report-box">
                <div class="box p-5">
                    <div class="flex flex-row justify-end">
                        <a href="{{ route('revisions.edit', $revision->id) }}">
                            <i data-feather="edit" class="report-box__icon text-theme-11"></i>
                        </a>
                    </div>
                    <table
                        class="min-w-max w-3/4 table-auto">
                        <tbody>

                            <tr class="w-full flex items-start justify-between">
                                <td class="w-1/2 py-1 px-3 text-left text-base font-medium text-gray-800 leading-none">
                                    Title:
                                </td>
                                <td class="w-full py-1 px-3 text-left text-base font-normal text-gray-800 leading-5">
                                    {{ $revision->title }}
                                </td>
                            </tr>

                            <tr class="w-full flex items-start justify-between">
                                <td class="w-1/2 py-1 px-3 text-left text-base font-medium text-gray-800 leading-none">
                                    Year:
                                </td>
                                <td class="w-full py-1 px-3 text-left text-base font-normal text-gray-800 leading-5">
                                    {{ $revision->year }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-span-12 intro-y box mt-3">
        @livewire('revision.show', ['revisionId' => $revision->id])
    </div>
</div>
@endsection