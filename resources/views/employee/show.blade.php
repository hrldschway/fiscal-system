@extends('../layout/' . $layout)

@section('subhead')
<title>Employee Details</title>
@endsection
@section('subcontent')
<div class="grid grid-cols-16 gap-6">
    <div class="col-span-12 xxl:col-span-9 grid grid-cols-12 gap-6">
        <div class="col-span-12 sm:col-span-6 xl:col-span-12 intro-y">
            <div class="report-box">
                <div class="box p-5">
                    <div class="flex flex-row justify-between">
                        <h2 class="text-2xl text-theme-9 font-medium leading-none mt-3">Employee Details</h2>
                        <a href="{{ route('employee.create') }}">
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
                                    <h2 class="text-lg text-gray-700 font-medium leading-none mt-3">Contact Number</h2>
                                </td>
                                <td>
                                    @foreach (array_slice($fakers, 0, 1) as $faker)
                                    <h2 class="text-lg font-medium leading-none mt-3">
                                        090{{$faker['totals'][0].$faker['totals'][1].$faker['totals'][2] }}
                                    </h2>
                                    @endforeach
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <h2 class="text-lg text-gray-700 font-medium leading-none mt-3">Email</h2>
                                </td>
                                <td>
                                    @foreach (array_slice($fakers, 0, 1) as $faker)
                                    <h2 class="text-lg font-medium leading-none mt-3">
                                        {{ $faker['users'][0]['email'] }}
                                    </h2>
                                    @endforeach
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <h2 class="text-lg text-gray-700 font-medium leading-none mt-3">Employee ID</h2>
                                </td>
                                <td>
                                    @foreach (array_slice($fakers, 0, 1) as $faker)
                                    <h2 class="text-lg font-medium leading-none mt-3">
                                        200-{{ $faker['stocks'][0] }}
                                    </h2>
                                    @endforeach
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <h2 class="text-lg text-gray-700 font-medium leading-none mt-3">Responsibility
                                        Center</h2>
                                </td>
                                <td>
                                    @foreach (array_slice($fakers, 0, 1) as $faker)
                                    <h2 class="text-lg font-medium leading-none mt-3">
                                        {{ $faker['acronyms'][0]['name'] }}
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
                                        {{ $faker['state'][0] }}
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
