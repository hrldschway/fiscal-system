<!-- BEGIN: Recent Activities -->
<div class="col-span-12 md:col-span-6 xl:col-span-6 xxl:col-span-12">
    <div class="intro-y box p-3 mt-6 mr-5">
        <div class=" flex items-center h-10">
            <h2 class="text-lg font-medium truncate mr-5">
                History
            </h2>
        </div>
        <div class="report-timeline mt-5 relative">
            @foreach($card->histories()->orderByDesc('id', 'created_at')->get() as $history)
                <div class="intro-x relative flex items-center mb-3">
                    <div class="report-timeline__image">
                        <div class="w-10 h-10 flex-none image-fit rounded-full overflow-hidden">
                            <img alt="{{ $history->user->name }} profile photo." class="rounded-full" src="@if($history->user->profilePhoto()->first()) 
                                        {{ Storage::url($history->user->profilePhoto()->first()->id . '/conversions/thumbnail/' . $history->user->profilePhoto()->first()->file_name) }}
                                                @else 
                                                    {{ asset('dist/images/blank.png') }} 
                                                @endif">
                        </div>
                    </div>
                    <div class="box px-5 py-3 ml-4 flex-1 zoom-in">
                        <div class="flex items-center">
                            <div class="font-medium">{{ $history->user->name }}</div>
                            <div class="text-xs text-gray-500 ml-auto">
                            {{ \Carbon\Carbon::createFromTimeStamp(strtotime($history->created_at))->diffForHumans() }}
                            </div>
                        </div>
                        <div class="text-gray-600 mt-1">
                            {{-- <a href="{{ route("boards.board", 1) }}">task</a> --}}
                            {!! nl2br($history->description) !!}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
<!-- END: Recent Activities -->