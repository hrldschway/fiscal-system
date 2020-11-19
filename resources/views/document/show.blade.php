@extends('../layout/' . $layout)

@section('subhead')

<title>Show Documents</title>

@endsection
@section('subcontent')
{{-- Documents --}}
<div class="col-span-12 sm:col-span-6 xl:col-span-12 intro-y">
    <div class="report-box">
        <div class="box p-5 flex justify-between">
            <h3 class="text-lg text-gray-700 font-medium leading-none mt-3">
                Documents
            </h3>
            <!--begin::Button-->
            <a href=" {{ route('disbursement_voucher.create') }}">

                <button class="button text-white bg-theme-1 shadow-md mr-2 flex justify-between">
                <i data-feather="plus" class="w-5 h-5 mr-1 font-large text-white"></i>
                Attach Document
                </button>
            </a>
            <!-- <a href="" class="btn btn-primary font-weight-bolder m-2 flex items-center">

               <h3 class="text-lg text-gray-700 font-lg leading-none mt-3"> Attach Document </h3>
            </a> -->
            <!--end::Button-->
        </div>
    </div>
    <div class="card-body">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-sm-12">

                </div>
            </div>
        </div>
    </div>
</div>
{{-- End Documents --}}

@endsection
