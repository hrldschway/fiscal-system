@extends('../layout/' . $layout)

@section('subhead')
<title>Reviewers</title>
@endsection

@section('breadcrumbs')
    <a href="{{ route('boards.accounting') }}" class="breadcrumb--active">Accounting Board</a>
    <i data-feather="chevron-right" class="breadcrumb__icon"></i>
    <a href="" class="">Reviewers</a>
@endsection

@section('subcontent')
<div class="intro-y box lg:mt-5">
    <div class="flex items-center px-5 py-5 sm:py-3 border-b border-gray-200 dark:border-dark-5">
        <h2 class="font-medium text-base mr-auto">Reviewers</h2>
    </div>
    <div class="p-5">
        <div class="relative flex items-center">
            <div class="w-12 h-12 flex-none image-fit">
                <img alt="Midone Tailwind HTML Admin Template" class="rounded-full"
                    src="https://midone-laravel.left4code.com/dist/images/profile-13.jpg">
            </div>
            <div class="ml-4 mr-auto">
                <a href="" class="font-medium">Christian Bale</a>
            </div>
            <div class="font-medium text-gray-700 dark:text-gray-500">
                <input data-target="#social-media-button" class="show-code input input--switch border" type="checkbox">
            </div>
        </div>
        <div class="relative flex items-center mt-5">
            <div class="w-12 h-12 flex-none image-fit">
                <img alt="Midone Tailwind HTML Admin Template" class="rounded-full"
                    src="https://midone-laravel.left4code.com/dist/images/profile-14.jpg">
            </div>
            <div class="ml-4 mr-auto">
                <a href="" class="font-medium">Christian Bale</a>
            </div>
            <div class="font-medium text-gray-700 dark:text-gray-500">
                <input data-target="#social-media-button" class="show-code input input--switch border" type="checkbox">
            </div>
        </div>
        <div class="relative flex items-center mt-5">
            <div class="w-12 h-12 flex-none image-fit">
                <img alt="Midone Tailwind HTML Admin Template" class="rounded-full"
                    src="https://midone-laravel.left4code.com/dist/images/profile-10.jpg">
            </div>
            <div class="ml-4 mr-auto">
                <a href="" class="font-medium">Robert De Niro</a>
            </div>
            <div class="font-medium text-gray-700 dark:text-gray-500">
                <input data-target="#social-media-button" class="show-code input input--switch border" type="checkbox">
            </div>
        </div>
    </div>
</div>
@endsection
