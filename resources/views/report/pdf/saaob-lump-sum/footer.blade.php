<tr>
    <td class="border-top">
        <div class="font-bold italic uppercase">
            Total {{ object_get($selectedFundAccount, 'text', 'All Fund Accounts') }}
        </div>
    </td>
    <td class="border-top"></td>
    <td class="border-top text-right">
        <div class="font-small">
            @money($totalAppropriation ?? 0, 'PHP')
        </div>
    </td>
    <td class="border-top text-right">
        <div class="font-small">
            @money($totalAllotment ?? 0, 'PHP')
        </div>
    </td>
    <td class="border-top text-right">
        <div class="font-small">
            @money($totalObligation ?? 0, 'PHP')
        </div>
    </td>
    <td class="border-top text-right">
        <div class="font-small">
            @money($appropriationBalance ?? 0, 'PHP')
        </div>
    </td>
    <td class="border-top text-right">
        <div class="font-small">
            @money($allotmentBalance ?? 0, 'PHP')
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
                    <span class="d-block font-bold uppercase">
                        {{ $leftSignatory->label }}
                    </span>
                @endif
            </td>
            <td class="no-border" style="width: 30%">&nbsp;</td>
            <td class="text-right no-border whitespace-no-wrap" style="width: 20%">
                @if ($rightSignatory)
                    <span class="d-block font-bold uppercase">
                        {{ $rightSignatory->label }}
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
                    <span class="d-block text-md font-bold uppercase">
                        {{ $leftSignatory->name }}
                    </span>

                    <span class="d-block ml-5 whitespace-no-wrap">
                        {{ $leftSignatory->position }}
                    </span>
                @endif
            </td>
            <td class="no-border" style="width: 20%"></td>
            <td class="text-left no-border" style="width: 30%">
                @if ($rightSignatory)
                    <span class="d-block text-md font-bold uppercase">
                        {{ $rightSignatory->name }}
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
