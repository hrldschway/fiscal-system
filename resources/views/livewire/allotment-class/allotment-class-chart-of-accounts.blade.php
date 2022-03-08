<div>
    <div class="flex flex-col sm:flex-row items-center p-5 border-b border-gray-200">
        <h2 class="font-medium text-base mr-auto">
            Chart of Accounts
        </h2>

        <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center">
            <div class="w-full sm:w-auto mt-3 sm:mt-0 sm:ml-auto md:ml-0 mr-3">
                <div class="w-56 relative text-gray-700 dark:text-gray-300">
                    <input wire:model="search" type="text" class="input w-56 bg-gray-200 box pr-10 placeholder-theme-13"
                        placeholder="Search...">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                        class="feather feather-search w-4 h-4 absolute my-auto inset-y-0 mr-3 right-0">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                </div>
            </div>

            <a
                href="{{ route('chartOfAccounts.create', ['from' => url()->current(), 'allotmentClassId' => $allotmentClass->id]) }}">
                <button class="button text-white bg-theme-1 shadow-md mr-2">Add New Chart Of Account</button>
            </a>
        </div>
    </div>

    <div class="p-5 overflow-x-auto" id="basic-table">
        <div class="preview" style="display: block; opacity: 1;">
            <div class="overflow-x-auto">
                @if ($chartOfAccounts->isNotEmpty())
                    <table class="min-w-full">
                        <thead>
                            <tr>
                                <th class="px-3 py-2 border-b-2 border-gray-300 text-left leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                                    ALLOTMENT CLASS
                                </th>
                                <th class="px-3 py-2 border-b-2 border-gray-300 text-left leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                                    CODE
                                </th>
                                <th class="px-3 py-2 border-b-2 border-gray-300 text-left leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                                    ACCOUNT TITLE
                                </th>
                                <th class="px-3 pr-8 py-2 border-b-2 border-gray-300 text-right text-sm leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                                    ACTION
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($chartOfAccounts as $chartOfAccount)
                                <tr class="intro-x">
                                    <td class="px-3 py-1 border-b border-gray-500 whitespace-no-wrap">
                                        @if ($allotmentClass)
                                            <a href="{{ route('allotmentClasses.show', $allotmentClass->id) }}"
                                                class="text-blue-600">
                                                {{ $allotmentClass->code }} -
                                                {{ $allotmentClass->class }}
                                            </a>
                                        @endif
                                    </td>
                                    <td class="px-3 py-1 border-b border-gray-500 whitespace-no-wrap">{{ $chartOfAccount->code }}</td>
                                    <td class="px-3 py-1 border-b border-gray-500 whitespace-no-wrap">{{ $chartOfAccount->name }}</td>
                                    <td class="px-3 py-1 border-b border-gray-500">
                                        <div class="flex justify-end">
                                            <a href="{{ route('chartOfAccounts.show', $chartOfAccount->id) }}"
                                                class="mr-2">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-theme-11"
                                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="1" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="1"
                                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                            </a>

                                            <a href="{{ route('chartOfAccounts.edit', $chartOfAccount->id) }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-theme-11"
                                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="1"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </a>
                                            <!-- BEGIN: Modal Toggle --> 
                                            <div class="ml-2"> 
                                                <a href="javascript:;" data-toggle="modal" data-target="#delete-modal-preview-{{ $chartOfAccount->id }}" class="btn btn-primary">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-theme-11" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg> 
                                                </a> 
                                            </div> 
                                            <!-- END: Modal Toggle --> 
                                            <!-- BEGIN: Modal Content -->
                                            <div id="delete-modal-preview-{{ $chartOfAccount->id }}" class="modal" tabindex="-1" aria-hidden="true"> 
                                                <div class="modal-dialog flex justify-center mt-10"> 
                                                    <div class="modal-content" style="width: 400px"> 
                                                        <div class="modal-body p-0" style="background-color: white"> 
                                                            <div class="p-5 text-center"> 
                                                                <i data-feather="x-circle" class="w-16 h-16 text-theme-11 mx-auto mt-3"></i> 
                                                                <div class="text-3xl mt-5">
                                                                    Are you sure?
                                                                </div> 
                                                                <div class="text-gray-600 mt-2">Do you really want to delete <span class="text-theme-9 font-bold">{{ $chartOfAccount->name }}</span>? 
                                                                    <br>This process cannot be undone.
                                                                </div> 
                                                            </div> 
                                                            <div class="px-5 pb-8 flex justify-center"> 
                                                                <button type="button" data-dismiss="modal" class="button text-dark bg-white shadow-md w-24 dark:border-dark-5 dark:text-gray-300 mr-1">Cancel</button> 
                                                                <form action="{{ route('chartOfAccounts.destroy', $chartOfAccount->id) }}" method="POST">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit" data-dismiss="modal" class="button text-white bg-danger shadow-md w-24 dark:border-dark-5 dark:text-gray-300 mr-1" style="background-color: red">Delete</button>
                                                                </form>
                                                            </div> 
                                                        </div> 
                                                    </div> 
                                                </div> 
                                            </div> 
                                            <!-- END: Modal Content -->
                                        </div>
                                    </td>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <img class="mx-auto w-1/4" src="{{ asset('dist/images/empty-states/chart-of-account.png') }}">
                    <div class="mx-auto">
                        @if ($search)
                            <div class="block text-base text-center truncate mt-3">
                                No Chart of Account Found
                            </div>
                            <div class="block text-sm text-center truncate mt-3">
                                Your search: "<strong>{{ $search }}</strong>",
                            </div>
                            <div class="block text-sm text-center truncate mt-3">
                                didn't match any chart of account.
                            </div>
                            <div class="block text-sm text-center truncate mt-3">
                                Use different keywords and try again.
                            </div>
                        @else
                            <div class="block text-base text-center truncate mt-3">
                                No Chart of Account
                            </div>
                            <div class="block text-sm text-center truncate mt-3">
                                There is no chart of account available.
                            </div>
                        @endif
                    </div>
                @endif

                @if (method_exists($chartOfAccounts, 'links'))
                    <div class="flex  flex-start">
                        {{ $chartOfAccounts->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
