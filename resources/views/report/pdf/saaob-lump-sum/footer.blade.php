<tr>
    <td class="border-top">
        <div class="font-bold italic uppercase">
            Total {{ object_get($selectedFundAccount, 'full_title', 'All Fund Accounts') }}
        </div>
    </td>
    <td class="border-top"></td>
    <td class="border-top text-right">
        <div class="font-small">
            {{ number_format($totalAppropriation, 2) }}
        </div>
    </td>
    <td class="border-top text-right">
        <div class="font-small">
            {{ number_format($totalAllotment, 2) }}
        </div>
    </td>
    <td class="border-top text-right">
        <div class="font-small">
            {{ number_format($totalObligation, 2) }}
        </div>
    </td>
    <td class="border-top text-right">
        <div class="font-small">
            {{ number_format($appropriationBalance, 2) }}
        </div>
    </td>
    <td class="border-top text-right">
        <div class="font-small">
            {{ number_format($allotmentBalance, 2) }}
        </div>
    </td>
</tr>

</tbody>
</table>

<table class="no-border">
    <tbody class="no-border">
        <tr class="no-border">
            <td class="text-right no-border whitespace-no-wrap" style="width: 20%">
                @if ($leftSignatory)
                    <span class="d-block font-bold">
                        {{ strtoupper($leftSignatory->label) }}
                    </span>
                @endif
            </td>
            <td class="no-border" style="width: 30%">&nbsp;</td>
            <td class="text-right no-border whitespace-no-wrap" style="width: 20%">
                @if ($rightSignatory)
                    <span class="d-block font-bold">
                        {{ strtoupper($rightSignatory->label) }}
                    </span>
                @endif
            </td>
            <td class="no-border" style="width: 30%"></td>
        </tr>
        <tr>
            <td colspan="4" class="no-border">&nbsp;</td>
        </tr>
        <tr>
            <td colspan="4" class="no-border">&nbsp;</td>
        </tr>
        <tr class="no-border">
            <td class="no-border" style="width: 20%">&nbsp;</td>
            <td class="text-left no-border" style="width: 30%">
                @if ($leftSignatory)
                    <span class="d-block text-md font-bold">
                        {{ strtoupper($leftSignatory->name) }}
                    </span>

                    <span class="d-block ml-5 whitespace-no-wrap">
                        {{ $leftSignatory->position }}
                    </span>
                @endif
            </td>
            <td class="no-border" style="width: 20%"></td>
            <td class="text-left no-border" style="width: 30%">
                @if ($rightSignatory)
                    <span class="d-block text-md font-bold">
                        {{ strtoupper($rightSignatory->name) }}
                    </span>

                    <span class="d-block whitespace-no-wrap">
                        {{ $rightSignatory->position }}
                    </span>
                @endif
            </td>
        </tr>
    </tbody>
</table>
</body>

</html>
