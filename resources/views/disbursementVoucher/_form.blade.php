@extends('../layout/' . $layout)

@section('subhead')
<title>Disbursement Voucher</title>
@endsection

@section('subcontent')
<div class="intro-y flex items-center mt-8">
    <h2 class="text-lg font-medium text-gray-700 whitespace-no-wrap">Disbursement Voucher Create Form</h2>
</div>
<div class="grid grid-cols-12 gap-6 mt-5">
    <div class="intro-y col-span-12 lg:col-span-6">
        <!-- BEGIN: Form Layout -->
        <div class="intro-y box p-5">
            <div>
                <label class="text-small text-gray-700">Obligation Request ID</label>
                <input type="text" class="input w-full border mt-2" placeholder="Enter ID">
            </div>
            <div class="mt-3">
                <label class="text-small text-gray-700">Explanation</label>
                <input type="text" class="input w-full border mt-2" placeholder="Write explanation">
            </div>
            <div class="mt-3">
                <label class="text-small text-gray-700">Amount</label>
                <input type="number" class="input w-full border mt-2" placeholder="Enter amount">
            </div>

            <div class="mt-3">
                <div class="mt-3">
                    <label class="text-small text-gray-700">Allotment Obligated</label><br>
                    <input data-target="#button-size" class="toggle__line w-10 h-4 bg-gray-400 rounded-full show-code center input input--switch border-2 mt-2" type="checkbox">
                </div>
                <div class="mt-3">
                    <label class="text-small text-gray-700">Supporting Document Complete</label><br>
                    <input data-target="#button-size" class="toggle__line w-10 h-4 bg-gray-400 rounded-full show-code center input input--switch border-2 mt-2" type="checkbox">
                </div>
                <div class="mt-3">
                    <label class="text-small text-gray-700">Funds Available</label><br>
                    <input data-target="#button-size" class="toggle__line w-10 h-4 bg-gray-400 rounded-full show-code center input input--switch border-2 mt-2" type="checkbox">
                </div>
            </div>

            <div class="mt-3">
                <label class="text-small text-gray-700">State</label>
                <div class="mt-2">
                    <select data-placeholder="Select state" class="tail-select w-full">
                        <option disabled selected>Select state</option>
                        <option value="1">In Progress</option>
                        <option value="2">Suspended</option>
                        <option value="3">Completed</option>
                        <option value="4">Send back to Accounting</option>
                        <option value="5">Send back to Budget</option>
                        <option value="6">Send back to Treasury</option>
                    </select>
                </div>
            </div>
            <div class="mt-3">
                <label class="text-small text-gray-700">Department</label>
                <div class="mt-2">
                    <select data-placeholder="Select department" class="tail-select w-full">
                        <option disabled selected>Select department</option>
                        <option value="1">Accounting</option>
                        <option value="2">Budget</option>
                        <option value="3">Treasury</option>
                    </select>
                </div>
            </div>
            <div class="text-right mt-5">
                <a type="button" href="{{ route('disbursement_voucher.index') }}" class="button w-24 bg-theme-1 text-white">Create</a>
            </div>
        </div>
        <!-- END: Form Layout -->
    </div>
</div>
</div>
<!-- END: Content -->
</div>

@endsection
