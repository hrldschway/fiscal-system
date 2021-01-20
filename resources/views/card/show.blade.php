@extends('../layout/' . $layout)

@section('subhead')
<title>{{ $task->board->name }}</title>
@endsection

@section('subcontent')
<div class="grid grid-cols-12 gap-6">
    <div class="col-span-12 lg:col-span-12 xxl:col-span-12 mt-8">
        <div class="intro-y flex items-center h-10">
            <h2 class="text-lg font-medium truncate ml-3">
                {{ $task->name }}
            </h2>
            @if($card->state == App\Enums\CardState::INPROGRESS())
                <div class="ml-auto mr-5 flex">
                    @if($card->state != App\Enums\CardState::APPROVED())
                        <a href="{{ route('cards.approve', [$task->board, $task->id, $card->id]) }}" class="flex button bg-theme-1 text-white dark:text-theme-10 mr-3 droplet">
                            <i data-feather="check-circle" class="w-5 h-5 mr-2"></i> Approve
                        </a>
                    @endif
                    @if($card->state != App\Enums\CardState::SUSPENDED() && $card->state != App\Enums\CardState::APPROVED())
                        <a href="{{ route('cards.suspend', [$task->board, $task->id, $card->id]) }}" class="flex button bg-theme-6 text-white dark:text-theme-10">
                            <i data-feather="x-circle" class="w-5 h-5 mr-2"></i> Reject
                        </a>
                    @endif
                </div>
            @endif
        </div>
        <!-- BEGIN: File Manager Menu -->
        <div class="intro-y box p-3 mt-6 mr-5">
            <div>
                <h2 class="text-left font-bold text-lg mt-3 ml-3">Transaction Details</h2>
            </div>
            <div class="border-t border-gray-200 dark:border-dark-5 mt-5 pt-5">
                <div class="intro-y col-span-12 md:col-span-6 lg:col-span-4">
                    <div class="intro-y col-span-12 md:col-span-6 xl:col-span-4 box">
                        <div class="flex items-center border-b border-gray-200 dark:border-dark-5 px-5 py-4">
                            <div class="mr-auto">
                                <div class="flex px-5 py-2">
                                    <div class="font-medium w-40">Payee:</div>
                                    <div class="font-medium">{{ $card->payeeable->name }}</div>
                                </div>
                                <div class="flex px-5 py-2">
                                    <div class="font-medium w-40">Office:</div>
                                    <div class="font-medium">{{ $card->office }}</div>
                                </div>
                                <div class="flex px-5 py-2">
                                    <div class="font-medium w-40">Remarks:</div>
                                    <div class="font-medium">{{ $card->remarks }}</div>
                                </div>
                                <div class="flex px-5 py-2">
                                    <div class="font-medium w-40">Transaction Type:</div>
                                    <div class="font-medium">
                                        {{ $card->accountCode->code }} | {{ $card->accountCode->account_group }} | {{ $card->accountCode->major_account_group }}
                                    </div>
                                </div>
                                <div class="flex px-5 py-2">
                                    <div class="font-medium w-40">Amount:</div>
                                    <div class="font-medium">
                                        PHP {{ number_format($card->amount, 2) }}
                                    </div>
                                </div>
                                <div class="font-medium mt-5">Running Day: <span class="text-red-500">{{ number_format(Carbon\Carbon::parse($card->created_at)->diffInDays(Carbon\Carbon::now())) }} days <span>
                                </div>
                                <div class="font-medium">Office Running Day: <span class="text-red-500">3 days </span>
                                </div>
                                <div class="font-medium">Stage Running Day: <span class="text-red-500">2 days </span>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-left px-5 py-3 border-t border-gray-200 dark:border-dark-5">
                            <div class="intro-x flex mr-2">
                                <div class="intro-x w-8 h-8 image-fit">
                                    <img alt="Midone Tailwind HTML Admin Template"
                                        class="rounded-full border border-white zoom-in tooltip"
                                        src="https://midone-laravel.left4code.com/dist/images/profile-1.jpg">
                                </div>
                                <div class="intro-x w-8 h-8 image-fit -ml-4">
                                    <img alt="Midone Tailwind HTML Admin Template"
                                        class="rounded-full border border-white zoom-in tooltip"
                                        src="https://midone-laravel.left4code.com/dist/images/profile-8.jpg">
                                </div>
                                <div class="intro-x w-8 h-8 image-fit -ml-4">
                                    <img alt="Midone Tailwind HTML Admin Template"
                                        class="rounded-full border border-white zoom-in tooltip"
                                        src="https://midone-laravel.left4code.com/dist/images/profile-15.jpg">
                                </div>
                                @if ($card->state == 'Approved')
                                    <div class="flex justify-center items-center">
                                        <span
                                            class="px-2 py-1 rounded-full bg-theme-1 text-white ml-4 text-xs">Approved
                                        </span>
                                    </div>
                                @elseif ($card->state == 'In Progress')
                                    <div class="flex justify-center items-center">
                                        <span
                                            class="px-2 py-1 rounded-full bg-theme-9 text-white ml-4 text-xs">In-progress
                                        </span>
                                    </div>
                                @elseif ($card->state == 'Suspended')
                                    <div class="flex justify-center items-center">
                                        <span
                                            class="px-2 py-1 rounded-full bg-theme-6 text-white ml-4 text-xs">Suspended
                                        </span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="p-5">
                            <div class="text-lg">Acceptance Criteria:</div>
                            <livewire:complete-checklists :board="$task->board" :task="$task" :card="$card" :checklists="$checklists" />
                            {{-- <form method="POST" action="{{ route('cards.attachChecklist', [$task->board, $task, $card])}}">
                                @csrf
                                @foreach ($checklists as $checklist)
                                    <div class="inbox__item inbox__item--active inline-block sm:block text-gray-700" >
                                        <div class="flex px-5 py-2">
                                            <div class="flex-none flex items-center">
                                                <input type="hidden" name="checklists[{{ $checklist->id }}]" value="0">
                                                <input id="checklists[{{ $checklist->id }}]" name="checklists[{{ $checklist->id }}]" value="1" class="input flex-none border border-gray-500" type="checkbox"  @if(old('checklists[{{ $checklist->id }}]', $checklist->cards()->where('card_id', $card->id)->exists() ?? 0)) checked @endif>
                                                <label for="checklists[{{ $checklist->id }}]" class="ml-3">
                                                    {{ $checklist->name }}
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach

                                <button type="submit" class="button w-24 bg-theme-1 text-white mt-3">Save</button>
                            </form> --}}
                        </div>

                        <div class="px-5">
                            <a href="comment" class="text-lg mr-3">Comment</a>
                            <a href="history" class="text-lg">History</a>
                        </div>
                        <div class="mt-3 px-5 pb-5" id="comment ">
                            <label>Comment</label>
                            <div class="ck ck-content ck-editor__editable ck-rounded-corners ck-editor__editable_inline ck-blurred"
                                lang="en" dir="ltr" role="textbox" aria-label="Rich Text Editor, main"
                                contenteditable="true" spellcheck="false">
                                <p>Add Comment</p>
                            </div>

                            <button type="button" class="button w-24 bg-theme-1 text-white mt-3">Comment</button>
                        </div>

                        <div id="history"> 
                            <div class="intro-y box p-5 mt-6">
                                <label>History</label>
                                <div class="border-t border-gray-200 dark:border-dark-5 mt-5 pt-5">
                                    <a href="" class="flex items-center px-3 py-2 rounded-md">
                                        <div class="w-2 h-2 bg-theme-11 rounded-full mr-3"></div> Accepted from Budget Office: December 10, 2020
                                    </a>
                                    <a href="" class="flex items-center px-3 py-2 mt-2 rounded-md">
                                        <div class="w-2 h-2 bg-theme-9 rounded-full mr-3"></div> Reviewed by Receiver Officer: December 11, 2020
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- END: File Manager Menu -->
@endsection
