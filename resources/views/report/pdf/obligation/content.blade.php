@if ($showDivider)
    <tr>
        <td colspan="5">
            <hr>
        </td>
    </tr>
@endif
<tr>
    <td style="width: 18%">Responsibility Center</td>
    <td style="width: 20%">: {{ $responsibilityCenter->code }}</td>
    <td colspan="3"></td>
</tr>
<tr>
    <td style="width: 18%">FPP</td>
    <td style="width: 20%">: {{ $responsibilityCenter->code }}</td>
    <td colspan="3"></td>
</tr>
<tr>
    <td style="width: 18%">Office / Department</td>
    <td style="width: 20%">: {{ $responsibilityCenter->title }}</td>
    <td style="width: 17%"></td>
    <td colspan="2">Period Covered : <strong>{{ $startDate }} to {{ $endDate }}</strong></td>
</tr>
@foreach ($allotmentClasses as $allotmentClassKey => $chartOfAccounts)
    @php $allotmentClass = App\Models\AllotmentClass::find($allotmentClassKey) @endphp
    <tr>
        <td colspan="2">
            <div class="font-bold font-small">
                {{ Str::upper($allotmentClass->class) }}
            </div>
        </td>
        <td colspan="3"></td>
    </tr>
    @foreach ($chartOfAccounts as $chartOfAccount)
        <tr>
            <td class="text-left pl" colspan="3">
                <div class="chart-of-account font-small">
                    {{ $chartOfAccount->code }} -
                    {{ $chartOfAccount->name }}
                </div>
            </td>
            <td colspan="2"></td>
        </tr>
        @php
            $cardItems = App\Models\CardItem::whereHas('card', function ($query) use ($responsibilityCenter) {
                $query->where('responsibility_center_id', $responsibilityCenter->id)->orderBy('id');
            })
                ->with([
                    'card' => function ($query) {
                        return $query->select('id', 'created_at', 'obligation_number');
                    },
                ])
                ->where('chart_of_account_id', $chartOfAccount->id);
        @endphp
        @foreach ($cardItems->cursor() as $cardItem)
            <tr>
                <td class="text-left pl font-small">
                    {{ $cardItem->card->created_at->format('m-d-Y') }}
                </td>
                <td class="text-left font-small">
                    {{ $cardItem->card->obligation_number }}
                </td>
                <td class="text-left font-small">
                    {{ $cardItem->card->payeeable_name }}
                </td>
                <td class="text-left font-small">
                    {{ Str::upper($chartOfAccount->name) }}<br />
                </td>
                <td class="text-right font-small">
                    {{ number_format($cardItem->amount, 2) }}
                </td>
            </tr>
        @endforeach
    @endforeach
@endforeach
