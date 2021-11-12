    <!-- BEGIN: Form Layout -->
    
        <div>
            <label class="text-small text-gray-700">Code</label>
            <input type="text" id="code" name="code" value="{{ old('code', $responsibilityCenter->code ?? null) }}" class="input w-full border mt-2" placeholder="Input text">
            @error('code')
                <div class="text-red-700">{{ $message }}</div>
            @enderror
        </div>

        <div class="mt-3">
            <label class="text-small text-gray-700">Title</label>
            <input type="text" id="title" name="title" value="{{ old('title', $responsibilityCenter->title ?? null) }}" class="input w-full border mt-2" placeholder="Input text">
            @error('title')
                <div class="text-red-700">{{ $message }}</div>
            @enderror
        </div>

        <div class="mt-3">
            <label class="text-small text-gray-700">Acronym</label>
            <input type="text" id="acronym" name="acronym" value="{{ old('acronym', $responsibilityCenter->acronym ?? null) }}" class="input w-full border mt-2" placeholder="Input text">
            @error('acronym')
                <div class="text-red-700">{{ $message }}</div>
            @enderror
        </div>

        <div class="mt-3">
            <label class="text-small text-gray-700">Description</label>
            <input type="text" id="description" name="description" value="{{ old('description', $responsibilityCenter->description ?? null) }}" class="input w-full border mt-2" placeholder="Input text">
            @error('description')
                <div class="text-red-700">{{ $message }}</div>
            @enderror
        </div>

        <div class="mt-3">
            <label class="text-small text-gray-700">Type</label>
            <div class="mt-2">
                <select data-placeholder="Select type" value="{{ old('type', $responsibilityCenter->type ?? null) }}" id="type" name="type" class="tail-select w-full">
                   @foreach ($responsibilityCenterTypes as $responsibilityCenterType)
                        <option value="{{ $responsibilityCenterType }}" {{ (isset($responsibilityCenter) && $responsibilityCenter->type == $responsibilityCenterType ? 'selected' : null) }}>{{ ucwords($responsibilityCenterType) }}</option>
                   @endforeach
                </select>
            </div>
            @error('type')
                <div class="text-red-700">{{ $message }}</div>
            @enderror
        </div>

    <!-- END: Form Layout -->

