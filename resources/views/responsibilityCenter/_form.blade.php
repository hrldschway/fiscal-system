@extends('../layout/' . $layout)

@section('subhead')
<title>Responsibility Center</title>
@endsection

@section('subcontent')
<div class="intro-y flex items-center mt-8">
    <h2 class="text-lg font-medium text-gray-700 whitespace-no-wrap">Responsibility Center Create Form</h2>
</div>
<div class="grid grid-cols-12 gap-6 mt-5">
    <div class="intro-y col-span-12 lg:col-span-6">
        <!-- BEGIN: Form Layout -->
        <div class="intro-y box p-5">
            <div>
                <label class="text-small text-gray-700">Code</label>
                <input type="text" class="input w-full border mt-2" placeholder="Input text">
            </div>
            <div class="mt-3">
                <label class="text-small text-gray-700">Type</label>
                <div class="mt-2">
                    <select data-placeholder="Select type" class="tail-select w-full">
                        <option disabled selected>Select type</option>
                        <option value="1">Local Projects</option>
                        <option value="2">Non Office</option>
                        <option value="3">Central</option>
                        <option value="4">Regional</option>
                        <option value="5">Sector</option>
                        <option value="6">Office</option>
                        <option value="7">Division</option>
                        <option value="8">Cluster</option>
                    </select>
                </div>
            </div>
            <div class="mt-3">
                <label class="text-small text-gray-700">Acronym</label>
                <input type="text" class="input w-full border mt-2" placeholder="Input text">
            </div>
            <div class="mt-3">
                <label class="text-small text-gray-700">Description</label>
                <input type="text" class="input w-full border mt-2" placeholder="Input text">
            </div>
            <div class="text-right mt-5">
                <a href="{{ route('responsibility_center.index') }}" type="button" class="button w-24 bg-theme-1 text-white">Create</a>
            </div>
        </div>
        <!-- END: Form Layout -->
    </div>
</div>
</div>
<!-- END: Content -->
</div>
@endsection
