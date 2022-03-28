        </tbody>
    </table>

    <table class="no-border">
        <tbody class="no-border">
            <tr class="no-border">
                <td class="text-right no-border whitespace-no-wrap" style="width: 16.67%">
                    @if($leftSignatory)
                        <span class="d-block font-bold">
                            {{ strtoupper($leftSignatory->label) }}:
                        </span>
                    @endif
                </td>
                <td class="no-border" style="width: 16.67%">&nbsp;</td>
                <td class="text-right no-border whitespace-no-wrap" style="width: 16.66%">
                    @if($middleSignatory)
                        <span class="d-block font-bold">
                            {{ strtoupper($middleSignatory->label) }}:
                        </span>
                    @endif
                </td>
                <td class="no-border" style="width: 16.66%">&nbsp;</td>
                <td class="text-right no-border whitespace-no-wrap" style="width: 16.67%">
                    @if($rightSignatory)
                        <span class="d-block font-bold">
                            {{ strtoupper($rightSignatory->label) }}:
                        </span>
                    @endif
                </td>
                <td class="no-border" style="width: 16.67%"></td>
            </tr>
            <tr>
                <td colspan="6" class="no-border">&nbsp;</td>
            </tr>
            <tr>
                <td colspan="6" class="no-border">&nbsp;</td>
            </tr>
            <tr class="no-border">
                <td class="no-border" style="width: 16.67%">&nbsp;</td>
                <td class="text-left no-border" style="width: 16.67%">
                    @if($leftSignatory)
                        <span class="d-block text-md font-bold">
                            {{ strtoupper($leftSignatory->name) }}
                        </span>

                        <span class="d-block ml-5">
                            {{ $leftSignatory->position }}
                        </span>
                    @endif
                </td>
                <td class="no-border" style="width: 16.67%">&nbsp;</td>
                <td class="text-left no-border" style="width: 16.67%">
                    @if($middleSignatory)
                        <span class="d-block text-md font-bold">
                            {{ strtoupper($middleSignatory->name) }}
                        </span>

                        <span class="d-block ml-5">
                            {{ $middleSignatory->position }}
                        </span>
                    @endif
                </td>
                <td class="no-border" width="16.67%"></td>
                <td class="text-left no-border" width="16.67%">
                    @if($rightSignatory)
                        <span class="d-block text-md font-bold">
                            {{ strtoupper($rightSignatory->name) }}
                        </span>

                        <span class="d-block">
                            {{ $rightSignatory->position }}
                        </span>
                    @endif
                </td>
            </tr>
        </tbody>
    </table>
</body>

</html>
