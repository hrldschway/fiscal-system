@extends('../layout/' . $layout)

@section('subhead')
<title>Obligation Request Details</title>
@endsection
@section('subcontent')
<div class="grid grid-cols-16 gap-6">
    <div class="col-span-12 xxl:col-span-9 grid grid-cols-12 gap-6">
        <div class="col-span-12 sm:col-span-6 xl:col-span-12 intro-y">
            <div class="report-box">
                <div class="box p-5">
                    <div class="flex flex-row justify-between">
                        <h2 class="text-2xl text-theme-9 font-medium leading-none mt-3">Obligation Request Details</h2>
                        <a href="{{ route('obligation_request.create') }}">
                            <i data-feather="edit" class="report-box__icon text-theme-11"></i>
                        </a>
                    </div>
                    <table
                        class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                        <tbody>
                            <tr>
                                <td style="width: 25%;">
                                    <h2 class="text-lg text-gray-700 font-medium leading-none mt-3">Name</h2>
                                </td>
                                <td>
                                    @foreach (array_slice($fakers, 0, 1) as $faker)
                                    <h2 class="text-lg font-medium leading-none mt-3">
                                        {{ $faker['users'][0]['name'] }}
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

                            <tr>
                                <td style="width: 25%;">
                                    <h2 class="text-lg text-gray-700 font-medium leading-none mt-3">Address</h2>
                                </td>
                                <td>
                                    @foreach (array_slice($fakers, 0, 1) as $faker)
                                    <h2 class="text-lg font-medium leading-none mt-3">
                                        {{ $faker['address'][0] }}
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
                                    <h2 class="text-lg text-gray-700 font-medium leading-none mt-3">Total Amount</h2>
                                </td>
                                <td>
                                    @foreach (array_slice($fakers, 0, 1) as $faker)
                                    <h2 class="text-lg font-medium leading-none mt-3">
                                         {{ number_format($faker['totals'][0],2) }}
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

    <div class="col-span-12 xxl:col-span-9 grid grid-cols-12 gap-6">
        <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center mt-8">
            <a href=" {{ route('obligation_request_items.create') }}">
                <button class="button text-white bg-theme-1 shadow-md mr-2">Add New Obligation Request Items</button>
            </a>
        </div>
        <!-- BEGIN: Weekly Top Products -->
        <div class="col-span-12 mt-2">
            <div class="intro-y overflow-auto lg:overflow-visible mt-8 sm:mt-0">
                <table class="table table-report sm:mt-2">
                    <thead>
                        <tr>
                            <th class="text-center whitespace-no-wrap">RESPONSIBLITY CENTER</th>
                            <th class="text-center whitespace-no-wrap">PARTICULARS</th>
                            <th class="text-center whitespace-no-wrap">FPP</th>
                            <th class="text-center whitespace-no-wrap">ACOUNT CODE</th>
                            <th class="text-center whitespace-no-wrap">AMOUNT</th>
                            <th class="text-center whitespace-no-wrap">ACTION</th>
                            
                        </tr>
                    </thead>
                    <tbody>
                        @foreach (array_slice($fakers, 0, 5) as $faker)
                        <tr class="intro-x">
                            <td class="text-center">{{ $faker['acronyms'][0]['code'] }}</td>
                            <td class="text-center">{{ $faker['products'][0]['name'] }}</td>
                            <td class="text-center">{{ $faker['acronyms'][0]['description'] }}</td>
                            <td class="text-center">020-{{ $faker['stocks'][0] }}</td>
                            <td class="text-center">{{ $faker['totals'][0] }}.00</td>
                            <td class="flex justify-center">
                                <a href="#">
                                    <i data-feather="trash" class="report-box__icon text-theme-11"></i>
                                </a>
                            </td>
                            @endforeach
                    </tbody>
                </table>
            </div>
            <div class="intro-y flex flex-wrap sm:flex-row sm:flex-no-wrap items-center mt-3">
                <ul class="pagination">
                    <li>
                        <a class="pagination__link" href="">
                            <i class="w-4 h-4" data-feather="chevrons-left"></i>
                        </a>
                    </li>
                    <li>
                        <a class="pagination__link" href="">
                            <i class="w-4 h-4" data-feather="chevron-left"></i>
                        </a>
                    </li>
                    <li>
                        <a class="pagination__link" href="">...</a>
                    </li>
                    <li>
                        <a class="pagination__link" href="">1</a>
                    </li>
                    <li>
                        <a class="pagination__link pagination__link--active" href="">2</a>
                    </li>
                    <li>
                        <a class="pagination__link" href="">3</a>
                    </li>
                    <li>
                        <a class="pagination__link" href="">...</a>
                    </li>
                    <li>
                        <a class="pagination__link" href="">
                            <i class="w-4 h-4" data-feather="chevron-right"></i>
                        </a>
                    </li>
                    <li>
                        <a class="pagination__link" href="">
                            <i class="w-4 h-4" data-feather="chevrons-right"></i>
                        </a>
                    </li>
                </ul>
                <select class="w-20 input box mt-3 sm:mt-0">
                    <option>10</option>
                    <option>25</option>
                    <option>35</option>
                    <option>50</option>
                </select>
            </div>
        </div>
</div>
@endsection
