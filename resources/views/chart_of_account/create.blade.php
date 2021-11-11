@extends('../layout/' . $layout)

@section('subhead')
    <title>Chart of Accounts</title>
@endsection

@section('subcontent')
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('chartOfAccounts.store') }}" method="POST">
                        <div class="intro-y flex items-center mt-8">
                            <h2 class="text-lg font-medium text-gray-700 whitespace-no-wrap">
                                Chart of Account Create Form
                            </h2>
                        </div>

                        <div class="grid grid-cols-12 gap-6 mt-5">
                            <div class="intro-y col-span-12 lg:col-span-6">
                                @csrf

                                <div class="intro-y box p-5">
                                    @include('chart_of_account._form')
                                    <div class="text-right mt-5">
                                        <div>
                                            <button type="submit" class="button w-24 bg-theme-1 text-white">
                                                Create
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
