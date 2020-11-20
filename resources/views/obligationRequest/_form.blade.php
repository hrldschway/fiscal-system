@extends('../layout/' . $layout)

@section('subhead')
<title>Obligation Request</title>
@endsection

@section('subcontent')
<div class="intro-y flex items-center mt-8">
    <h2 class="text-lg font-medium text-gray-700 whitespace-no-wrap">Obligation Request Create Form</h2>
</div>
<div class="grid grid-cols-12 gap-6 mt-5">
    <div class="intro-y col-span-12 lg:col-span-6">
        <!-- BEGIN: Form Layout -->
        <div class="intro-y box p-5">
            <div>
                <label class="text-small text-gray-700">Name</label>
                <input type="text" class="input w-full border mt-2" placeholder="Complete Name">
            </div>
            <div class="mt-3">
                <label class="text-small text-gray-700">Department</label>
                <div class="mt-2">
                    <select data-placeholder="Select Department" class="tail-select w-full">
                        <option disabled selected>Select department</option>
                        <option value="1">Budget</option>
                        <option value="2">Accounting</option>
                        <option value="3">Treasury</option>
                    </select>
                </div>
            <div class="mt-3">
                <label class="text-small text-gray-700">State</label>
                <div class="mt-2">
                    <select data-placeholder="Select State" class="tail-select w-full">
                    <option disabled selected>Select state</option>
                        <option value="1">In Progress</option>
                        <option value="2">Suspended</option>
                        <option value="3">Completed</option>
                        <option value="4">Send Back to Budget</option>
                        <option value="5">Send Back to Accounting </option>
                        <option value="6">Send Back to Treasury</option>
                    </select>
                </div>
            </div>
            <div class="text-right mt-5">
                <a href="{{ route('obligation_request.index') }}" type="button" class="button w-24 bg-theme-1 text-white">Create</a>
            </div>
        </div>
        <!-- END: Form Layout -->
    </div>
</div>
</div>
<!-- END: Content -->
</div>
@endsection
