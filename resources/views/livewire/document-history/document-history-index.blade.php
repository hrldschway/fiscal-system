<div class="grid grid-cols-16">
    <div class="col-span-12 xxl:col-span-9 grid grid-cols-12 gap-6">
        <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center mt-8 justify-end">
            <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center">
                <div class="w-full sm:w-auto mt-3 sm:mt-0 sm:ml-auto md:ml-0">
                    <div class="flex flex-wrap items-stretch w-full mb-4 relative">
                        <select wire:model="sortBy"
                            class="flex items-center leading-normal border h-10 border-grey-light rounded rounded-r-none px-3 relative">
                            <option value="newest" selected>Newest</option>
                            <option value="oldest">Oldest</option>
                        </select>
                        <div class="flex -mr-px">
                            <span
                                class="flex items-center leading-normal bg-grey-lighter rounded rounded-l-none border border-l-0 border-grey-light px-3 whitespace-no-wrap text-grey-dark text-sm">
                                Sort
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-span-12 intro-y">
            <div class="bg-white rounded-md overflow-x-auto box pb-3" style="border: 12px solid white">
                <table class="min-w-full">
                    <thead>
                        <tr>
                            <th
                                class="px-3 py-2 border-b-2 border-gray-300 text-left leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                                DATE CREATED
                            </th>
                            <th
                                class="px-3 pr-8 py-2 border-b-2 border-gray-300 text-right text-sm leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                                ACTION
                            </th>
                        </tr>
                    </thead>
                    @if ($printableReports->isNotEmpty())
                        <tbody>
                            @foreach ($printableReports as $printableReport)
                                <tr class="intro-x">
                                    <td class="px-3 py-1 border-b border-gray-500 whitespace-no-wrap">
                                        <div class="text-sm leading-5">
                                            {{ date('F j, Y H:i:s A', strtotime($printableReport->created_at)) }}
                                        </div>
                                    </td>

                                    <td class="px-3 py-1 border-b border-gray-500 text-left">
                                        <div class="flex justify-end">
                                            <a class="flex"
                                                href="{{ route('reports.print.previewDocument', $printableReport->id) }}"
                                                target="_blank">
                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                    class="h-6 w-6 text-theme-11 mr-2" fill="none" viewBox="0 0 24 24"
                                                    stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="1" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="1"
                                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                                <span class="align-text-middle">View Document</span>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    @endif
                </table>
            </div>

            @if (method_exists($printableReports, 'links'))
                <div class="flex justify-center mt-3">
                    {{ $printableReports->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
