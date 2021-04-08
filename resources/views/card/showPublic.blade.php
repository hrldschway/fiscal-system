@extends('../layout/public')

@section('subhead')
<title>Card's Details</title>
@endsection

@section('subcontent')
<div class="grid grid-cols-12 gap-6">
    <div class="col-span-6 lg:col-span-6 xxl:col-span-6 mt-8">
        <div class="intro-x flex items-center">
            <h2 class="text-lg font-medium truncate mr-5">Details</h2>
        </div>

        <div class="intro-y col-span-12 md:col-span-6 xl:col-span-4 box mt-5">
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
                        <span class="inline-block truncate">{{ $card->office }}</span>
                        <span class="mx-1">•</span>
                        {{ $card->created_at }}
                    </div>
                </div>
            </div>
            <div class="p-5">
        
                <div class="flex items-center mb-3">
                    <div class="border-l-2 pl-4">
                        <span class="font-medium">Obligation Request Number</span>
                        <div class="text-gray-600">{{ $card->obligation_number }}</div>
                    </div>
                </div>
                
                <div class="flex items-center mb-3">
                    <div class="border-l-2 pl-4">
                        <span class="font-medium">Responsibility Center</span>
                        <div class="text-gray-600">
                            @if($card->responsibilityCenter)
                                {{ $card->responsibilityCenter->code }}
                            @endif
                        </div>
                    </div>
                </div>
        
                <div class="flex items-center mb-3">
                    <div class="border-l-2 pl-4">
                        <span class="font-medium">Transaction Type</span>
                        <div class="text-gray-600">
                            {{ $card->accountCode->code }} | {{ $card->accountCode->account_group }} | {{ $card->accountCode->major_account_group }}
                        </div>
                    </div>
                </div>
        
                <div class="flex items-center mb-3">
                    <div class="border-l-2 pl-4">
                        <span class="font-medium">Amount</span>
                        <div class="text-gray-600">@money($card->amount ?? 0, 'PHP')</div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="intro-x flex items-center">
            <h2 class="text-lg font-medium truncate mr-5 mt-5">Reviewers</h2>
        </div>

        <div class="flex items-left">
            <div class="intro-x flex">
                @if($card->tasks()->first())
                    @foreach($card->tasks()->first()->users()->orderBy('name')->take(5)->get() as $user)
                        <div class="intro-x w-6 h-6 image-fit -mr-2">
                            <a href="{{ route('users.show', $user->id) }}">
                                <img alt="{{ $user->name }} profile photo." class="rounded-full border border-white zoom-in tooltip" title="{{ $user->name }}" src="@if($user->profilePhoto()->first()) 
                                    {{ Storage::url($user->profilePhoto()->first()->id . '/conversions/thumbnail/' . $user->profilePhoto()->first()->file_name) }}
                                @else 
                                    {{ asset('dist/images/blank.png') }} 
                                @endif">
                            </a>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>

    <div class="col-span-6 lg:col-span-6 xxl:col-span-6 mt-8">
        <div class="intro-x flex items-center">
            <h2 class="text-lg font-medium truncate mr-5">Activities</h2>
        </div>
        <div class="overflow-auto h-screen">
            @include('card.history')
        </div>
    </div>
</div>
@endsection
