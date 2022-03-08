<div class="mt-3">
    <label class="text-small text-gray-800">Name</label>

    <input id="name" type="text" class="input w-full border mt-1 @error('name') is-invalid @enderror" 
        name="name" placeholder="Enter name" value="{{ old('name', $signatory->name ?? null) }}" required autofocus>

    @error('name')
        <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
    @enderror
</div>

<div class="mt-3">
    <label class="text-small text-gray-800">Position</label>

    <input id="position" type="text" class="input w-full border mt-1 @error('position') is-invalid @enderror" 
        name="position" placeholder="Enter position" value="{{ old('position', $signatory->position ?? null) }}" required autofocus>

    @error('position')
        <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
    @enderror
</div>

<div class="mt-3">
    <label class="text-small text-gray-800">Label</label>

    <input id="label" type="text" class="input w-full border mt-1 @error('label') is-invalid @enderror" 
        name="label" placeholder="Enter label (e.g., Recommended by)" value="{{ old('label', $signatory->label ?? null) }}" required autofocus>

    @error('label')
        <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
    @enderror
</div>

<div class="mt-3">
    <label class="text-small text-gray-800">Report</label>

    <div class="mt-1">
        <select id="report" name="report" class="w-full" @if (isset($signatory)) disabled @endif required>

            <option value=""></option>
            @foreach ($reports as $report)
                <option value="{{ $report }}" {{ (isset($signatory) && $signatory->report == $report ? 'selected' : null) }}>
                    {{ $report }}
                </option>
            @endforeach
        </select>
    </div>

    @error('report')
        <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
    @enderror
</div>

<div class="mt-3">
    <label class="text-small text-gray-800">Location</label>

    <div class="mt-1">
        <select id="location" name="location" class="w-full" @if (isset($signatory)) disabled @endif required>

            <option value=""></option>
            @foreach ($locations as $location)
                <option value="{{ $location }}" {{ (isset($signatory) && $signatory->location == $location ? 'selected' : null) }}>
                    {{ $location }}
                </option>
            @endforeach
        </select>
    </div>

    @error('location')
        <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
    @enderror
</div>

@push('scripts')
    <script>
        $('#report').select2({
            placeholder: 'Select Report',
            width: "100%"
        });
        
        $('#location').select2({
            placeholder: 'Select Location',
            width: "100%"
        });
    </script>
@endpush
