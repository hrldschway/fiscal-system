@extends('../layout/' . $layout)

@section('subhead')
<title>Obligation Request</title>
@endsection

@section('subcontent')
<div class="grid grid-cols-16 gap-6">
    <div class="col-span-12 xxl:col-span-9 grid grid-cols-12 gap-6">
        <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center mt-8">
            <div class="w-full sm:w-auto mt-3 sm:mt-0 sm:ml-auto md:ml-0">
                <div class="w-56 relative text-gray-700 dark:text-gray-300">
                    <input type="text" class="input w-56 box pr-10 placeholder-theme-13" placeholder="Search...">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                        class="feather feather-search w-4 h-4 absolute my-auto inset-y-0 mr-3 right-0">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                </div>
            </div>
            <div class="flex items-center sm:ml-auto mt-3 sm:mt-0">
                <button class="button box flex items-center text-gray-700 dark:text-gray-300">
                    <i data-feather="file-text" class="hidden sm:block w-4 h-4 mr-2"></i> Export to Excel
                </button>
                <button class="ml-3 button box flex items-center text-gray-700 dark:text-gray-300">
                    <i data-feather="file-text" class="hidden sm:block w-4 h-4 mr-2"></i> Export to PDF
                </button>
            </div>
        </div>
        <!-- BEGIN: Weekly Top Products -->
        <div class="col-span-12 mt-6">
            <div class="intro-y overflow-auto lg:overflow-visible mt-8 sm:mt-0">
                <table class="table table-report sm:mt-2">
                    <thead>
                        <tr>
                            <th class="text-left whitespace-no-wrap">PAYEE</th>
                            <th class="text-left whitespace-no-wrap">AMOUNT</th>
                            <th class="text-left whitespace-no-wrap">STATE</th>
                            <th class="text-left whitespace-no-wrap">DEPARTMENT</th>
                            <th class="text-left whitespace-no-wrap">TASK</th>
                            <th class="text-right whitespace-no-wrap">ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($cards as $card)
                            <tr class="intro-x">
                                <td class="text-left whitespace-no-wrap"></td>
                                <td class="text-left whitespace-no-wrap"></td>
                                <td class="text-left whitespace-no-wrap"></td>
                                <td class="text-left whitespace-no-wrap"></td>
                                <td class="text-left whitespace-no-wrap"></td>
                                <td class="flex justify-end">
                                    <a href="{{ route('cards.show', $card->id) }}" class="mr-2">
                                        <i data-feather="eye" class="report-box__icon text-theme-11"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                @if(method_exists($cards, 'links'))
                <div class="flex  flex-start">
                    {{ $cards->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
