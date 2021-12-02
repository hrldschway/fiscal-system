@extends('../layout/' . $layout)

@section('subhead')
<title>Voucher Details</title>
@endsection

@section('breadcrumbs')
<a href="{{ route('vouchers.index') }}" class="breadcrumb_label breadcrumb--active">Overview</a>
<i data-feather="chevron-right" class="breadcrumb__icon"></i>
<span class="breadcrumb text-gray-600">Details</span>
@endsection

@section('subcontent')
<div class="intro-y flex mt-8">
    <h2 class="text-lg font-medium text-gray-700 whitespace-no-wrap">Voucher Details</h2>
</div>

<div class="grid grid-cols-16 gap-6 mt-3">
    <div class="col-span-12 grid grid-cols-12 gap-6">
        <div class="col-span-12 sm:col-span-6 xl:col-span-12 intro-y">
            <div class="report-box">
                <div class="box p-5">
                    <div class="flex flex-row justify-end">
                        <a href="{{ route('vouchers.edit', $voucher->id) }}">
                            <i data-feather="edit" class="report-box__icon text-theme-11"></i>
                        </a>
                    </div>
                    <table
                        class="min-w-max w-3/4 table-auto">
                        <tbody>

                            <tr class="w-full flex items-start justify-between">
                                <td class="w-1/2 py-1 px-3 text-left text-base font-medium text-gray-700 leading-none">
                                    Reference Number:
                                </td>
                                <td class="w-full py-1 px-3 text-left text-base font-normal text-gray-600 leading-5">
                                    {{ $voucher->reference_number }}
                                </td>
                            </tr>

                            <tr class="w-full flex items-start justify-between">
                                <td class="w-1/2 py-1 px-3 text-left text-base font-medium text-gray-700 leading-none">
                                    Amount:
                                </td>
                                <td class="w-full py-1 px-3 text-left text-base font-normal text-gray-600 leading-5">
                                    @money($voucher->amount ?? 0, 'PHP')
                                </td>
                            </tr>

                            <tr class="w-full flex items-start justify-between">
                                <td class="w-1/2 py-1 px-3 text-left text-base font-medium text-gray-700 leading-none">
                                    Total Amount from Cards:
                                </td>
                                <td class="w-full py-1 px-3 text-left text-base font-normal text-gray-600 leading-5">
                                    @money($totalAmountCard ?? 0, 'PHP')
                                </td>
                            </tr>

                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        @if ($cards->isNotEmpty())
        <div class="col-span-12 overflow-x-auto mt-5">
            <div class="intro-y sm:mt-0">
                <table class="table table-report sm:mt-2">
                    <thead>
                        <tr>
                            <th class="text-left">OBR No.</th>
                            <th class="text-left">DATE OF ENTRY</th>
                            <th class="text-left">VOUCHER DATE</th>
                            <th class="text-left">PAYEE</th>
                            <th class="text-left">PARTICULARS</th>
                            <th class="text-right">TOTAL AMOUNT</th>
                        </tr>
                    </thead>
                    @if ($cards->isNotEmpty())
                        <tbody>
                            @foreach ($cards as $card)
                                <tr class="intro-x">
                                    <td class="text-left">{{ $card->obligation_number }}</td>
                                    <td class="text-left">
                                        {{ date('F j, Y', strtotime($card->created_at)) }}</td>
                                    <td class="text-left">{{ date('F j, Y', strtotime($card->accounting_received_date)) }}</td>
                                    <td class="text-left">
                                        <a class="text-theme-1 dark:text-theme-10 truncate" @if ($card->payeeable_type == 'App\Models\Employee')
                                            href="{{ route('employees.show', $card->payeeable_id) }}"
                                        @elseif ($card->payeeable_type == 'App\Models\Creditor')
                                            href="{{ route('creditors.show', $card->payeeable_id) }}"
                            @endif>
                            {{ $card->payeeable->name }}
                            </a>
                            </td>
                            <td class="text-left">
                                @if ($card->chartOfAccount)
                                    {{ $card->chartOfAccount->name }}
                                @endif
                            </td>
                            <td class="text-right">@money($card->amount ?? 0, 'PHP')</td>
                            </tr>
                    @endforeach
                    </tbody>
                    @endif
                </table>

                @if (method_exists($cards, 'links'))
                    <div class="flex  flex-start">
                        {{ $cards->links() }}
                    </div>
                @endif
            </div>
        </div>
        @endif
    </div>
</div>
@endsection