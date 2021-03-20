<!-- BEGIN: Comments -->
<div class="col-span-12 md:col-span-6 xl:col-span-6 xxl:col-span-12">
    <div class="intro-y box p-3 mt-6 mr-5">
        <div class="intro-x flex items-center h-10">
            <h2 class="text-lg font-medium truncate mr-5">
                Comment
            </h2>
        </div>

        <form action="{{ route('cards.addComment', [$task->board, $task, $card]) }}" method="POST">
            @csrf
                <div class="news__input relative">
                    <i data-feather="message-circle" class="w-5 h-5 absolute my-auto inset-y-0 ml-6 left-0 text-gray-600"></i> 
                    <textarea name="message" value="{{ old('message') }}" class="input w-full bg-gray-200 pl-16 py-6 placeholder-theme-13 resize-none" rows="1" placeholder="Post a comment..."></textarea>
                </div>

                @error('message')
                    <div class="text-theme-6 mt-2">{{ $message }}</div>
                @enderror
                <input type="submit" class="button w-24 bg-theme-1 text-white mt-3 float-right" value="Comment">
        </form>

        <div class="clearfix"></div>
        <div class="report-timeline mt-5 relative">
            @foreach($card->comments as $comment)
                <div class="intro-x relative flex items-center mb-3" id="comment-{{ $comment->id }}">
                    <div class="report-timeline__image">
                        <div class="w-10 h-10 flex-none image-fit rounded-full overflow-hidden">
                            <img alt="{{ $comment->user->name }} profile photo." class="rounded-full" src="@if($comment->user->profilePhoto()->first()) 
                            {{ Storage::url($comment->user->profilePhoto()->first()->id . '/conversions/thumbnail/' . $comment->user->profilePhoto()->first()->file_name) }}
                                    @else 
                                        {{ asset('dist/images/blank.png') }} 
                                    @endif">
                        </div>
                    </div>
                    <div class="box px-5 py-3 ml-4 flex-1 zoom-in">
                        <div class="flex items-center">
                            <div class="font-medium">{{ $comment->user->name }}</div>
                            <div class="text-xs text-gray-500 ml-auto">
                                {{ \Carbon\Carbon::createFromTimeStamp(strtotime($comment->created_at))->diffForHumans() }}
                            </div>
                        </div>
                        <div class="text-gray-600 mt-1">
                            <p>{!! $comment->checklist ? '<b>Checklist:</b>'.$comment->checklist->name.'':"" !!}</p>
                            <p>{!! nl2br($comment->message) !!}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
<!-- END: Comments -->