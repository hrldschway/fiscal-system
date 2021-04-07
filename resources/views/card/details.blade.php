<div class="intro-y box mt-5">

    <div class="flex items-center border-b border-gray-200 dark:border-dark-5 px-5 py-4">
        <div class="w-10 h-10 flex-none image-fit">
            <img class="rounded-full" src="{{ asset('dist/images/profile-1.jpg') }}">
        </div>
        <div class="ml-3 mr-auto">
            <a href="" class="font-medium">
                {{ $card->payeeable->name }}
                <span class="px-2 py-1 rounded-full bg-theme-@php echo $card->state == "Approved" ? "1" : ""; echo $card->state == "In Progress" ? "9" : ""; echo $card->state == "Suspended" ? "6" : "";  @endphp text-white ml-4 text-xs">{{ $card->state }}</span>
            </a>
            <div class="flex text-gray-600 truncate text-xs mt-1">
                <a class="text-theme-1 dark:text-theme-10 inline-block truncate" href="#">{{ $card->office }}</a> 
                <span class="mx-1">•</span>
                {{ $card->created_at }}
            </div>
        </div>
    </div>
    <div class="p-5">
        <table class="table-auto">
            <thead>
                <tr>
                <th style="width:40%">&nbsp;</th>
                <th>&nbsp;</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="font-medium">Responsibility Center</td>
                    <td>
                        @if($card->responsibilityCenter)
                            {{ $card->responsibilityCenter->code }}
                        @endif
                    </td>
                </tr>
                <tr>
                    <td class="font-medium">Transaction Type</td>
                    <td>{{ $card->accountCode->code }} | {{ $card->accountCode->account_group }} | {{ $card->accountCode->major_account_group }}</td>
                </tr>
                <tr>
                    <td class="font-medium">Amount</td>
                    <td>@money($card->amount ?? 0, 'PHP')</td>
                </tr>
            </tbody>
        </table>
    </div>

</div>