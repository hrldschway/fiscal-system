    <!-- BEGIN: Form Layout -->
    <div class="intro-y box p-5">
        <div>
            <label class="text-small text-gray-700">Code</label>
            <input type="text" id="code" name="code" value="{{ old('code', $responsibilityCenter->code ?? null) }}" class="input w-full border mt-2" placeholder="Input text">
        </div>
        @error('code')
        <div style="color: red;">{{ $message }}</div>
        @enderror

        <div class="mt-3">
            <label class="text-small text-gray-700">Title</label>
            <input type="text" id="title" name="title" value="{{ old('title', $responsibilityCenter->title ?? null) }}" class="input w-full border mt-2" placeholder="Input text">
        </div>
        @error('title')
        <div style="color: red;">{{ $message }}</div>
        @enderror

        <div class="mt-3">
            <label class="text-small text-gray-700">Acronym</label>
            <input type="text" id="acronym" name="acronym" value="{{ old('acronym', $responsibilityCenter->acronym ?? null) }}" class="input w-full border mt-2" placeholder="Input text">
        </div>
        @error('acronym')
        <div style="color: red;">{{ $message }}</div>
        @enderror

        <div class="mt-3">
            <label class="text-small text-gray-700">Type</label>
            <div class="mt-2">
                <select data-placeholder="Select type" value="{{ old('type', $responsibilityCenter->type ?? null) }}" id="type" name="type" class="tail-select w-full">
                   @foreach ($responsibilityCenterTypes as $responsibilityCenterType)
                        <option value="{{ $responsibilityCenterType }}" {{ (isset($responsibilityCenter) && $responsibilityCenter->type == $responsibilityCenterType ? 'selected' : null) }}>{{ ucwords($responsibilityCenterType) }}</option>
                   @endforeach
                </select>
            </div>
        </div>
        @error('type')
        <div style="color: red;">{{ $message }}</div>
        @enderror


    </div>
    <!-- END: Form Layout -->

