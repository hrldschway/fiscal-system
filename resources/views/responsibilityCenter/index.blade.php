@extends('../layout/' . $layout)

@section('subhead')
<title>Responsibility Center</title>
@endsection

@section('subcontent')
<div class="grid grid-cols-16 gap-6">
    <div class="col-span-12 xxl:col-span-9 grid grid-cols-12 gap-6">
        <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center mt-8">
            <a href=" {{ route('responsibilityCenters.create') }}">
                <button class="button text-white bg-theme-1 shadow-md mr-2">Add New Responsibility Center</button>
            </a>
            <div class="w-full sm:w-auto mt-3 sm:mt-0 sm:ml-auto md:ml-0">
                <div class="w-56 relative text-gray-700 dark:text-gray-300">
                    <input type="text" class="input w-56 box pr-10 placeholder-theme-13" placeholder="Search...">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width= "1.5" stroke-linecap="round" stroke-linejoin="round"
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
                            <th class="text-center whitespace-no-wrap">CODE</th>
                            <th class="text-center whitespace-no-wrap">TITLE</th>
                            <th class="text-center whitespace-no-wrap">ACRONYM</th>
                            <th class="text-center whitespace-no-wrap">TYPE</th>
                            <th class="text-center whitespace-no-wrap">ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($responsibilityCenters as $responsibilityCenter)
                        <tr class="intro-x">
                            <td class="text-center">{{ $responsibilityCenter->code }}</td>
                            <td class="text-center">{{ $responsibilityCenter->title }}</td>
                            <td class="text-center">{{ $responsibilityCenter->acronym }}</td>
                            <td class="text-center">{{ $responsibilityCenter->type }}</td>
                            <td class="flex justify-center">
                                    <a href="{{ route('responsibilityCenters.edit', $responsibilityCenter->id) }}">
                                        <i data-feather="edit" class="report-box__icon text-theme-11"></i>
                                    </a>
                                    <a href="{{ route('responsibilityCenters.show', $responsibilityCenter->id) }}">
                                        <i data-feather="eye" class="report-box__icon text-theme-11"></i>
                                    </a>
                                    <form action="{{ route('responsibilityCenters.destroy', $responsibilityCenter->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit">
                                            <i data-feather="trash" class="report-box__icon text-theme-11"></i>
                                        </button>
                                    </form>
                                </td>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="intro-y flex flex-wrap sm:flex-row sm:flex-no-wrap items-center mt-3">
                <ul class="pagination">
                    <li>
                        <a class="pagination__link" href="">
                            <i class="w-4 h-4" data-feather="chevrons-left"></i>
                        </a>
                    </li>
                    <li>
                        <a class="pagination__link" href="">
                            <i class="w-4 h-4" data-feather="chevron-left"></i>
                        </a>
                    </li>
                    <li>
                        <a class="pagination__link" href="">...</a>
                    </li>
                    <li>
                        <a class="pagination__link" href="">1</a>
                    </li>
                    <li>
                        <a class="pagination__link pagination__link--active" href="">2</a>
                    </li>
                    <li>
                        <a class="pagination__link" href="">3</a>
                    </li>
                    <li>
                        <a class="pagination__link" href="">...</a>
                    </li>
                    <li>
                        <a class="pagination__link" href="">
                            <i class="w-4 h-4" data-feather="chevron-right"></i>
                        </a>
                    </li>
                    <li>
                        <a class="pagination__link" href="">
                            <i class="w-4 h-4" data-feather="chevrons-right"></i>
                        </a>
                    </li>
                </ul>
                <select class="w-20 input box mt-3 sm:mt-0">
                    <option>10</option>
                    <option>25</option>
                    <option>35</option>
                    <option>50</option>
                </select>
            </div>
        </div>
        @endsection
