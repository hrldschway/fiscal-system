@extends('../layout/' . $layout)

@section('subhead')
<title>Reviewers</title>
@endsection

@section('breadcrumbs')
    <a href="{{ route('boards.mayorsOffice') }}" class="breadcrumb_label">Mayor's Office Board</a>
    <i data-feather="chevron-right" class="breadcrumb__icon"></i>
    <span class="breadcrumb--active">Reviewers</span>
@endsection

@section('subcontent')
<div class="intro-y box lg:mt-5">
    <div class="flex items-center px-5 py-5 sm:py-3 border-b border-gray-200 dark:border-dark-5">
        <h2 class="font-medium text-base mr-auto">Reviewers</h2>
    </div>
    <div class="p-5">
        @foreach($reviewers as $reviewer)
            <div class="relative flex items-center mb-5">
                <div class="w-12 h-12 flex-none image-fit">
                    <img alt="Midone Tailwind HTML Admin Template" class="rounded-full"
                        src="@if($reviewer->profilePhoto()->first()) 
                                {{ Storage::url($reviewer->profilePhoto()->first()->id . '/conversions/thumbnail/' . $reviewer->profilePhoto()->first()->file_name) }}
                            @else 
                                {{ asset('dist/images/blank.png') }} 
                            @endif">
                </div>
                <div class="ml-4 mr-auto">
                    <a href="{{ route('users.show', $reviewer->id) }}" class="font-medium">{{ $reviewer->name }}</a>
                </div>
                <div class="font-medium text-gray-700 dark:text-gray-500">
                        <input type="hidden" name="user[]" value="0">
                        <input class="input input--switch border" id="user[]" type="checkbox" name="active" value="1" @if(old('user[]', $reviewer->boards()->where('board_id', $board->id)->exists() ?? 0)) checked @endif>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
