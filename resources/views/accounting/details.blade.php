@extends('../layout/' . $layout)

@section('subhead')
<title>Accounting Board Details</title>
@endsection

@section('subcontent')
<div class="grid grid-cols-12 gap-6 mt-8">
    <div class="col-span-12 lg:col-span-12 xxl:col-span-12">
        <h2 class="intro-y text-xl font-medium mr-auto mt-2">Accounting Board</h2>
        <!-- BEGIN: File Manager Menu -->
        <div class="intro-y box p-3 mt-6 mr-5">
            <div>
                <h2 class="text-left font-bold text-lg ">Transaction Details</h2>
            </div>
            <div class="border-t border-gray-200 dark:border-dark-5 mt-5 pt-5">
                <div class="intro-y col-span-12 md:col-span-6 lg:col-span-4">
                    <div class="intro-y col-span-12 md:col-span-6 xl:col-span-4 box">
                        <div class="flex items-center border-b border-gray-200 dark:border-dark-5 px-5 py-4">
                            <div class="mr-auto">
                                <div class="flex justify-between">
                                    <div class="font-medium">Payee:</div>
                                    <div class="font-medium">Office of the Sangguniang Bayan </div>
                                </div>
                                <div class="mt-1 flex justify-between">
                                    <div class="font-medium mr-5">Transaction Type:</div>
                                    <div class="font-medium">
                                        Extraordinary and Miscellaneous Expenses
                                    </div>
                                </div>
                                <div class="mt-1 flex justify-between">
                                    <div class="font-medium mr-5">Amount:</div>
                                    <div class="font-medium">
                                        PHP 300,000.00
                                    </div>
                                </div>
                                <div class="font-medium mt-5">Running Day: <span class="text-red-500">5 days <span>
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
                                <div>
                                    <span class="px-2 py-1 rounded-full bg-theme-1 text-white ml-4">Suspended</span>
                                </div>
                            </div>
                        </div>

                        <div class="p-5">
                            <div class="text-lg">Acceptance Criteria:</div>

                            <div
                                class="inbox__item inbox__item--active inline-block sm:block text-gray-700 dark:text-gray-500 bg-gray-100 dark:bg-dark-1 border-b border-gray-200 dark:border-dark-1">
                                <div class="flex px-5 py-2">
                                    <div class="flex-none flex items-center">
                                        <input class="input flex-none border border-gray-500" type="checkbox">
                                        <div class="ml-3">
                                            Complete supporting documents
                                        </div>
                                    </div>
                                </div>
                                <div class="flex px-5 py-2">
                                    <div class="flex-none flex items-center">
                                        <input class="input flex-none border border-gray-500" type="checkbox">
                                        <div class="ml-3">
                                            Complete Signatures
                                        </div>
                                    </div>
                                </div>
                                <div class="flex px-5 py-2">
                                    <div class="flex-none flex items-center">
                                        <input class="input flex-none border border-gray-500" type="checkbox">
                                        <div class="ml-3">
                                            No Issue
                                        </div>
                                    </div>
                                </div>
                            </div>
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
</div>
<!-- END: File Manager Menu -->
</div>
</div>
@endsection
