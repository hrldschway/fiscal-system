<div>
    <div class="intro-y flex mt-8">
        <h2 class="text-lg font-medium text-gray-700 whitespace-no-wrap">
            Allotment Release Order Items
        </h2>
    </div>

    <div class="grid grid-cols-16 gap-6 mt-3">
        <div class="col-span-12 xxl:col-span-9 grid grid-cols-12 gap-6">
            <div class="col-span-12 sm:col-span-6 xl:col-span-12 intro-y">
                <table class="table table-report sm:mt-2">
                    <thead>
                        <tr>
                            <th class="text-center whitespace">
                                Object of Expenditures
                            </th>
                            <th class="text-center whitespace">
                                Total Appropriation
                            </th>
                            <th class="text-center whitespace">
                                Reserved
                            </th>
                            <th class="text-center whitespace">
                                Net Program
                            </th>
                            <th class="text-center whitespace">
                                Prior Release
                            </th>
                            <th class="text-center whitespace">
                                This Release
                            </th>
                            <th class="text-center whitespace">
                                Total Release
                            </th>
                            <th class="text-center whitespace">
                                Balance Appropriation
                            </th>
                            <th class="text-center"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($allotmentReleaseOrderItems as $allotmentReleaseOrderItem)
                            <tr class="intro-x">
                                <td class="text-left">
                                    {{ object_get($allotmentReleaseOrderItem->chartOfAccount, 'code', null) }}
                                    ({{ object_get($allotmentReleaseOrderItem->chartOfAccount, 'name', null) }})
                                </td>
                                <td class="text-left">
                                    {{ $allotmentReleaseOrderItem->total_appropriation }}
                                </td>
                                <td class="text-left">
                                    {{ $allotmentReleaseOrderItem->reserved }}
                                </td>
                                <td class="text-left">
                                    {{ $allotmentReleaseOrderItem->net_program }}
                                </td>
                                <td class="text-left">
                                    {{ $allotmentReleaseOrderItem->prior_release }}
                                </td>
                                <td class="text-left">
                                    {{ $allotmentReleaseOrderItem->present_release }}
                                </td>
                                <td class="text-left">
                                    {{ $allotmentReleaseOrderItem->total_release }}
                                </td>
                                <td class="text-right">
                                    {{ $allotmentReleaseOrderItem->balance_appropriation }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                @if (method_exists($allotmentReleaseOrderItems, 'links'))
                    <div class="flex justify-center">
                        {{ $allotmentReleaseOrderItems->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
