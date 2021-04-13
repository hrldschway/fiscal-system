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
                    <form action="" method="GET">
                        <div class="form-group">
                            <div class="input-group">
                                <input type="text" name="searchQuery" class="input w-56 box pr-10 placeholder-theme-13" value="{{ request()->searchQuery }}" placeholder="Search...">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                                    class="feather feather-search w-4 h-4 absolute my-auto inset-y-0 mr-3 right-0">
                                    <circle cx="11" cy="11" r="8"></circle>
                                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                </svg>

                                <input type="hidden" name="state" value="{{ $state }}">
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="intro-y box col-span-12 lg:col-span-6 ml-5">
                <div class="flex items-center px-5 py-5 sm:py-0 border-b border-gray-200 dark:border-dark-5">
                    <h2 class="font-medium text-base mr-2">Filter</h2>
                    <div class="dropdown ml-auto sm:hidden">
                        <a class="dropdown-toggle w-5 h-5 block">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-horizontal w-5 h-5 text-gray-600 dark:text-gray-300"><circle cx="12" cy="12" r="1"></circle><circle cx="19" cy="12" r="1"></circle><circle cx="5" cy="12" r="1"></circle></svg>
                        </a>
                    </div>
                    @foreach($cardStates as $cardState)
                        <div class="pos__tabs nav-tabs ml-auto sm:flex">
                            <a data-toggle="tab" data-target="{{ $cardState }}" href="{{ route('cards.index', strtolower(str_replace(' ', '-', $cardState))) }}" class="block p-2 bg-white hover:bg-gray-200 dark:hover:bg-dark-2 rounded-md @if($cardState == $state) active @endif ">{{ $cardState }}</a>
                        </div>
                    @endforeach
                </div>
            </div>

            <x-date-filter :filter="request()->filter"/>

            {{-- <div class="intro-y box col-span-12 lg:col-span-6 ml-5 p-2">
                <div class="sm:ml-auto mt-3 sm:mt-0 relative text-gray-700 dark:text-gray-300">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="feather feather-calendar w-4 h-4 z-10 absolute my-auto inset-y-0 ml-3 left-0"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                    <input type="text" class="datepicker form-control sm:w-56 box pl-10">
                    @if(request()->start){{ date('M j', strtotime(request()->start)) . ' - ' }}@endif @if(request()->end){{ date('M j', strtotime(request()->end)) }}@endif
                </div>
            </div> --}}
  

            {{-- <div class="ml-2 mt-3 text-gray-700 dark:text-gray-300" style=" height: 30px !important">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="feather feather-calendar w-4 h-4 z-10 absolute my-auto inset-y-0 ml-3 left-0"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                <input type="text" class="datepicker form-control sm:w-56 box pl-10">
            </div> --}}

            <div class="flex items-center sm:ml-auto mt-3 sm:mt-0">
                    <Label>Sort by Date Created: </Label>
                    <a href="{{ route('cards.index', ['state' => $state, 'sort' => 'desc'])}}" style="color:black">
                         <i data-feather="arrow-up" class="report-box__icon text-blue-500"></i> 
                    </a>
                    <a href="{{ route('cards.index', ['state' => $state, 'sort' => 'asc'])}}" style="color:black">
                          <i data-feather="arrow-down" class="report-box__icon text-blue-500"></i>
                    </a>         
            </div>
        </div>

        <!-- BEGIN: Weekly Top Products -->
        <div class="col-span-12 mt-6">
            <div class="intro-y overflow-auto lg:overflow-visible mt-8 sm:mt-0">
                <table class="table table-report sm:mt-2">
                    <thead>
                        <tr>
                            <th class="text-left whitespace-no-wrap">OBR #</th>
                            <th class="text-left whitespace-no-wrap">PAYEE</th>
                            <th class="text-left whitespace-no-wrap">AMOUNT</th>
                            <th class="text-left whitespace-no-wrap">DEPARTMENT</th>
                            <th class="text-left whitespace-no-wrap">TASK</th>
                            <th class="text-left whitespace-no-wrap">STATE</th>
                            <th class="text-right whitespace-no-wrap">ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($cards as $card)
                            <tr class="intro-x">
                                <td class="text-left whitespace-no-wrap">{{ $card->obligation_number }}</td>
                                <td class="text-left whitespace-no-wrap">{{ $card->payeeable->name }}</td>
                                <td class="text-left whitespace-no-wrap">{{ $card->amount }}</td>
                                <td class="text-left whitespace-no-wrap">
                                    <a class="text-theme-1 dark:text-theme-10 truncate" href="{{ route('boards.board', $card->boards->first()->id) }}">{{ $card->boards->first()->department }}</a>
                                </td>
                                <td class="text-left whitespace-no-wrap">
                                    {{ $card->tasks->first()->name ?? "" }}
                                </td>
                                <td class="text-left whitespace-no-wrap">{{ $card->state }}</td>
                                <td class="flex justify-end whitespace-no-wrap">
                                    @if ($card->tasks->first())
                                        <a href="{{ route('cards.show', [$card->boards->first()->id, $card->tasks->first()->id, $card->id]) }}" class="mr-2">
                                            <i data-feather="eye" class="report-box__icon text-theme-11"></i>
                                        </a>  
                                    @endif
                                    &nbsp;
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
