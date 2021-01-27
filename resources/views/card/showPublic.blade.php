@extends('../layout/main')

@section('head')
@yield('subhead')
<title>View | Obligation Request</title>
@endsection

@section('content')
<div class="content">
    <!-- BEGIN: Top Bar -->
    <div class="top-bar">
        <!-- BEGIN: Breadcrumb -->
        <div class="-intro-x breadcrumb mr-auto hidden sm:flex">
            <a href="{{ url()->previous() }}" class="breadcrumb--active flex items-center">
                <i data-feather="arrow-left" class="w-8 h-8"></i>
                <div class="text-lg ml-4">Back</div>
            </a>
        </div>
        <!-- END: Breadcrumb -->
    </div>
    <!-- END: Top Bar -->
    <div class="intro-y flex items-center mt-8">
        <h2 class="text-lg font-medium mr-auto">OBR Tracking Details</h2>
    </div>
    <!-- BEGIN: Profile Info -->
    <div class="intro-y box px-5 pt-5 mt-5">
        <div class="flex flex-col lg:flex-row border-b border-gray-200 dark:border-dark-5 pb-5 -mx-5">
            <div class="flex flex-1 px-5 items-center justify-center lg:justify-start">
                <div class="ml-5">
                    <div class="w-auto text-gray-600 truncate sm:whitespace-normal font-medium text-base">OBR No.
                    </div>
                    <div class="text-lg">{{ $card->reference_number }}</div>
                    <div class="w-auto text-gray-600 truncate sm:whitespace-normal font-medium text-base">OBR Date
                    </div>
                    <div class="text-lg">{{ date('F j, Y ', strtotime($card->created_at)) }}</div>
                </div>
            </div>
            <div
                class="mt-6 lg:mt-0 flex-1 dark:text-gray-300 px-5 border-l border-r border-gray-200 dark:border-dark-5 border-t lg:border-t-0 pt-5 lg:pt-0">  
                <div class="flex flex-col justify-center items-center lg:items-start mt-4">
                    <div class="truncate sm:whitespace-normal flex items-center">
                        <div class="font-medium w-40 text-gray-600">Payee:</div>
                        <div class="font-medium">{{ $card->payeeable->name }}</div>
                    </div>
                    <div class="truncate sm:whitespace-normal flex items-center mt-3">
                        <div class="font-medium w-40 text-gray-600">Office:</div>
                        <div class="font-medium">{{ $card->office }}</div>
                    </div>
                    <div class="truncate sm:whitespace-normal flex items-center mt-3">
                        <div class="font-medium w-40 text-gray-600">Responsibility Center:</div>
                        <div class="font-medium">{{ $card->responsibilityCenter->code}} | {{ $card->responsibilityCenter->title}} |
                            {{ $card->responsibilityCenter->acronym}}</div>
                    </div>
                    <div class="truncate sm:whitespace-normal flex items-center mt-3">
                        <div class="font-medium w-40 text-gray-600">Address:</div>
                        <div class="font-medium">{{ $card->address }}</div>
                    </div>
                </div>
            </div>
            <div
                class="mt-6 lg:mt-0 flex-1 dark:text-gray-300 px-5 border-l border-r border-gray-200 dark:border-dark-5 border-t lg:border-t-0 pt-5 lg:pt-0">
                <div class="flex flex-col justify-center items-center lg:items-start mt-4">
                    <div class="truncate sm:whitespace-normal flex items-center">
                        <div class="font-medium w-40 text-gray-600">FPP:</div>
                        <div class="font-medium">{{ $card->functionProgramProject->name}}</div>
                    </div>
                    <div class="truncate sm:whitespace-normal flex items-center mt-3">
                        <div class="font-medium w-40 text-gray-600">Account Code:</div>
                        <div class="font-medium"> {{ $card->accountCode->code }} | {{ $card->accountCode->account_group }} | {{ $card->accountCode->major_account_group }}</div>
                    </div>
                    <div class="truncate sm:whitespace-normal flex items-center mt-3">
                        <div class="font-medium w-40 text-gray-600">Remarks:</div>
                        <div class="font-medium">{{ $card->remarks}}</div>
                    </div>
                    <div class="truncate sm:whitespace-normal flex items-center mt-3">
                        <div class="font-medium w-40 text-gray-600">Status:</div>
                        <div>
                            @if ($card->state == 'Approved')
                                    <div class="flex justify-center items-center">
                                        <span
                                            class="px-2 py-1 rounded-full bg-theme-1 text-white text-xs">Approved
                                        </span>
                                    </div>
                                @elseif ($card->state == 'In Progress')
                                    <div class="flex justify-center items-center">
                                        <span
                                            class="px-2 py-1 rounded-full bg-theme-9 text-white text-xs">In-progress
                                        </span>
                                    </div>
                                @elseif ($card->state == 'Suspended')
                                    <div class="flex justify-center items-center">
                                        <span
                                            class="px-2 py-1 rounded-full bg-theme-6 text-white text-xs">Suspended
                                        </span>
                                    </div>
                                @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="nav-tabs flex flex-col sm:flex-row justify-center lg:justify-start">
            <a data-toggle="tab" data-target="#profile" href="javascript:;"
                class="py-4 sm:mr-8 flex items-center active">
                <i data-feather="trending-up" class="w-4 h-4 mr-2"></i> Milestone    
            </a>
            <a data-toggle="tab" data-target="#account" href="javascript:;" class="py-4 sm:mr-8 flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                    class="feather feather-shield w-4 h-4 mr-2">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                </svg> DV Information
            </a>
            <a data-toggle="tab" data-target="#change-password" href="javascript:;"
                class="py-4 sm:mr-8 flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                    class="feather feather-lock w-4 h-4 mr-2">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                </svg> Treasury Information
            </a>
        </div>
    </div>
</div>
@endsection
