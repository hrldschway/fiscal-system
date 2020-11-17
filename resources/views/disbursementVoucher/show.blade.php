@extends('../layout/' . $layout)

@section('subhead')
<title>Disbursement Voucher Details</title>
@endsection
@section('subcontent')
<div class="grid grid-cols-16 gap-6">
    <div class="col-span-12 xxl:col-span-9 grid grid-cols-12 gap-6">
        <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center mt-8">
            <div class="w-full sm:w-auto mt-3 sm:mt-0 sm:ml-auto md:ml-0">
                <div class="w-56 relative text-gray-700 dark:text-gray-300">
                    <input type="text" class="input w-56 box pr-10 placeholder-theme-13" placeholder="Search...">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                        class="feather feather-search w-4 h-4 absolute my-auto inset-y-0 mr-3 right-0">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                </div>
            </div>
            <div class="flex items-center sm:ml-auto mt-3 sm:mt-0">
                <button class="button box flex items-center text-gray-700 dark:text-gray-300">
                    <i data-feather="file-text" class="hidden sm:block w-4 h-4 mr-2"></i> Export to Excel
                </button>
                <button class="ml-3 button box flex items-center text-gray-700 dark:text-gray-300">
                    <i data-feather="file-text" class="hidden sm:block w-4 h-4 mr-2"></i> Export to PDF
                </button>
            </div>
        </div>

        <div class="col-span-12 sm:col-span-6 xl:col-span-12 intro-y">
            <div class="report-box">
                <div class="box p-5">
                    <div>
                        <h2 class="text-2xl text-theme-9 font-medium leading-none mt-3">Disbursement Voucher Details</h2>
                    </div>
                    <table
                        class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                        <tbody>
                            <tr>
                                <td style="width: 25%;">
                                    <h2 class="text-lg text-gray-700 font-medium leading-none mt-3">Obligation Request ID</h2>
                                </td>
                                <td>
                                    @foreach (array_slice($fakers, 0, 1) as $faker)
                                    <h2 class="text-lg font-medium leading-none mt-3">
                                        {{ $faker['acronyms'][0]['code'] }}
                                    </h2>
                                    @endforeach
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <h2 class="text-lg text-gray-700 font-medium leading-none mt-3">Explanation</h2>
                                </td>
                                <td>
                                    @foreach (array_slice($fakers, 0, 1) as $faker)
                                    <h2 class="text-lg font-medium leading-none mt-3">
                                        {{ $faker['news'][0]['title'] }}
                                    </h2>
                                    @endforeach
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <h2 class="text-lg text-gray-700 font-medium leading-none mt-3">Amount</h2>
                                </td>
                                <td>
                                    @foreach (array_slice($fakers, 0, 1) as $faker)
                                    <h2 class="text-lg font-medium leading-none mt-3">
                                        {{ number_format($faker['totals'][0], 2) }}
                                    </h2>
                                    @endforeach
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <h2 class="text-lg text-gray-700 font-medium leading-none mt-3">Allotment Obligated</h2>
                                </td>
                                <td>
                                    @foreach (array_slice($fakers, 0, 1) as $faker)
                                    <h2 class="text-lg font-medium leading-none mt-3">
                                        {{ $faker['yesNo'][0] }}
                                    </h2>
                                    @endforeach
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <h2 class="text-lg text-gray-700 font-medium leading-none mt-3">Supporting Document Complete</h2>
                                </td>
                                <td>
                                    @foreach (array_slice($fakers, 0, 1) as $faker)
                                    <h2 class="text-lg font-medium leading-none mt-3">
                                        {{ $faker['yesNo'][0] }}
                                    </h2>
                                    @endforeach
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <h2 class="text-lg text-gray-700 font-medium leading-none mt-3">Funds Available</h2>
                                </td>
                                <td>
                                    @foreach (array_slice($fakers, 0, 1) as $faker)
                                    <h2 class="text-lg font-medium leading-none mt-3">
                                        {{ $faker['yesNo'][0] }}
                                    </h2>
                                    @endforeach
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <h2 class="text-lg text-gray-700 font-medium leading-none mt-3">State</h2>
                                </td>
                                <td>
                                    @foreach (array_slice($fakers, 0, 1) as $faker)
                                    <h2 class="text-lg font-medium leading-none mt-3">
                                        {{ $faker['state1'][0] }}
                                    </h2>
                                    @endforeach
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <h2 class="text-lg text-gray-700 font-medium leading-none mt-3">Department</h2>
                                </td>
                                <td>
                                    @foreach (array_slice($fakers, 0, 1) as $faker)
                                    <h2 class="text-lg font-medium leading-none mt-3">
                                        {{ $faker['department'][0] }}
                                    </h2>
                                    @endforeach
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
