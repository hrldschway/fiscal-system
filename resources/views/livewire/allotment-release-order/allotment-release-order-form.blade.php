<div>
    <div class="mt-4 intro-y box p-5">
        <div class="intro-y">
            <div class="flex justify-between">
                <div>
                    <h2 class="text-lg font-medium truncate mr-5 mt-1">
                        Allotment Release Order
                    </h2>
                </div>
                <div class="text-right">
                    <button wire:click="save" type="submit" class="button w-24 bg-theme-1 text-white">
                        Save
                    </button>
                </div>
            </div>

            <div class="mt-3 grid md:grid-cols-2 gap-4">
                {{-- Function Program Project --}}
                <div>
                    <label class="text-small text-gray-700">Function Program Project</label>
                    <div class="mt-2 flex items-center">
                        <div class="w-full" wire:ignore>
                            <select id="function_program_project_id" name="function_program_project_id"
                                value="{{ old('function_program_project_id', $allotmentReleaseOrder->function_program_project_id ?? null) }}">
                            </select>
                        </div>

                        <a href="{{ route('functionProgramProjects.create') }}" data-toggle="tab" title="Add Creditor"
                            class="btn btn-secondary ml-2 rounded-md" style="background-color: #dfdede">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-600" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                            </svg>
                        </a>
                    </div>

                    @error('allotmentReleaseOrder.function_program_project_id')
                        <div class="text-red-700">{{ $message }}</div>
                    @enderror
                </div>
                {{-- Function Program Project --}}

                {{-- Responsibility Center - (Department / Office) --}}
                <div>
                    <label class="text-small text-gray-700">Responsibility Center - (Department / Office)</label>
                    <div class="mt-2 flex items-center">
                        <div class="w-full" wire:ignore>
                            <select id="responsibility_center_id" name="responsibility_center_id" class="w-full"
                                value="{{ old('responsibility_center_id', $allotmentReleaseOrder->responsibility_center_id ?? null) }}">
                            </select>
                        </div>

                        <a href="{{ route('responsibilityCenters.create') }}" data-toggle="tab" title="Add Creditor"
                            class="btn btn-secondary ml-2 rounded-md" style="background-color: #dfdede">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-600" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                            </svg>
                        </a>
                    </div>

                    @error('allotmentReleaseOrder.responsibility_center_id')
                        <div class="text-red-700">{{ $message }}</div>
                    @enderror
                </div>
                {{-- Responsibility Center - (Department / Office) --}}

                {{-- Appropriation Source Type --}}
                <div>
                    <label class="text-small text-gray-700">
                        Appropriation Source Type
                    </label>
                    <div class="mt-2 flex items-center">
                        <div class="w-full" wire:ignore>
                            <select id="appropriation_source_type" name="appropriation_source_type"
                                value="{{ old('appropriation_source_type', $allotmentReleaseOrder->appropriation_source_type ?? null) }}">
                                @foreach ($appropriationSourceTypes as $appropriationSourceType)
                                    <option value="{{ $appropriationSourceType }}"
                                        {{ isset($allotmentReleaseOrder) && $allotmentReleaseOrder->appropriation_source_type == $appropriationSourceType ? 'selected' : null }}>
                                        {{ $appropriationSourceType }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    @error('allotmentReleaseOrder.appropriation_source_type')
                        <div class="text-red-700">{{ $message }}</div>
                    @enderror
                </div>
                {{-- Appropriation Source Type --}}

                {{-- Date of Issue --}}
                <div>
                    <label class="text-small text-gray-700">Date of Issue</label>
                    <input wire:model="allotmentReleaseOrder.date_of_issue" id="date_of_issue" type="date"
                        class="input w-full border mt-2 @error('date_of_issue') is-invalid @enderror"
                        name="date_of_issue">
                    @error('allotmentReleaseOrder.date_of_issue')
                        <div class="text-red-700">{{ $message }}</div>
                    @enderror
                </div>
                {{-- Date of Issue --}}
            </div>

            {{-- Purpose --}}
            <div class="mt-3">
                <label for="purpose" class="text-small text-gray-700">Purpose</label>

                <div class="mt-2">
                    <textarea wire:model="allotmentReleaseOrder.purpose" id="purpose" placeholder="Enter purpose."
                        class="w-full px-3 py-2 text-gray-700 border rounded-lg focus:outline-none @error('purpose') is-invalid @enderror"
                        rows="4" name="purpose" autofocus>{{ old('purpose') }}</textarea>

                    @error('allotmentReleaseOrder.purpose')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>
            {{-- Purpose --}}

            {{-- Notes --}}
            <div class="mt-3">
                <label for="notes" class="text-small text-gray-700">Notes:</label>

                <div class="mt-2">
                    <textarea wire:model="allotmentReleaseOrder.notes" id="notes" placeholder="Enter notes..."
                        class="w-full px-3 py-2 text-gray-700 border rounded-lg focus:outline-none @error('notes') is-invalid @enderror"
                        rows="4" name="notes" autofocus>{{ old('notes') }}</textarea>

                    @error('allotmentReleaseOrder.notes')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>
            {{-- Notes --}}
        </div>
    </div>

    <div class="intro-y col-span-12 overflow-auto lg:overflow-visible">
        <h2 class="mt-4 text-lg font-medium truncate ml-5">
            Allotment Release Order Items
        </h2>
        <div class="mt-4 intro-y box">
            <div class="intro-y">

            </div>
        </div>
        <table class="table table-auto table-report sm:mt-2">
            <thead>
                <tr>
                    <th class="text-center whitespace">
                        Object of Expenditures
                    </th>
                    <th class="text-center whitespace">
                        Account Code
                    </th>
                    <th class="text-center whitespace">
                        Total Appropriation
                    </th>
                    <th class="text-center whitespace">
                        Reserved
                    </th>
                    <th class="text-center whitespace">
                        Net Program
                    </th>
                    <th class="text-center whitespace">
                        Prior Release
                    </th>
                    <th class="text-center whitespace">
                        This Release
                    </th>
                    <th class="text-center whitespace">
                        Total Release
                    </th>
                    <th class="text-center whitespace">
                        Balance Appropriation
                    </th>
                </tr>
            </thead>
            <tbody>
                @foreach ($allotmentReleaseOrderItems as $allotmentReleaseOrderItem)
                    {{-- <tr class="intro-x">
                    <td class="text-left">{{ $responsibilityCenter->code }}</td>
                    <td class="text-left">{{ $responsibilityCenter->title }}</td>
                    <td class="text-left">{{ $responsibilityCenter->acronym }}</td>
                    <td class="text-left">{{ $responsibilityCenter->description }}</td>
                    <td class="text-left">{{ $responsibilityCenter->type }}</td>
                    <td class="flex justify-end">
                        <a href="{{ route('responsibilityCenters.show', $responsibilityCenter->id) }}"
                            class="mr-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-theme-11"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </a>
                        <a
                            href="{{ route('responsibilityCenters.edit', $responsibilityCenter->id) }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-theme-11"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                        </a>
                        <form
                            action="{{ route('responsibilityCenters.destroy', $responsibilityCenter->id) }}"
                            method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="ml-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-theme-11"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="1"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </form>
                    </td>
                </tr> --}}
                @endforeach

                <tr class="intro-x">
                    <td>
                        <div>
                            <div class="mt-2 flex items-center">
                                <div class="w-full" wire:ignore>
                                    <select id="appropriation_source_type" name="appropriation_source_type"
                                        value="{{ old('appropriation_source_type', $allotmentReleaseOrder->appropriation_source_type ?? null) }}">
                                        @foreach ($appropriationSourceTypes as $appropriationSourceType)
                                            <option value="{{ $appropriationSourceType }}"
                                                {{ isset($allotmentReleaseOrder) && $allotmentReleaseOrder->appropriation_source_type == $appropriationSourceType ? 'selected' : null }}>
                                                {{ $appropriationSourceType }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            @error('allotmentReleaseOrder.appropriation_source_type')
                                <div class="text-red-700">{{ $message }}</div>
                            @enderror
                        </div>
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    {{-- <td class="text-left">{{ $responsibilityCenter->title }}</td>
                <td class="text-left">{{ $responsibilityCenter->acronym }}</td>
                <td class="text-left">{{ $responsibilityCenter->description }}</td>
                <td class="text-left">{{ $responsibilityCenter->type }}</td>
                <td class="flex justify-end">
                    <a href="{{ route('responsibilityCenters.show', $responsibilityCenter->id) }}"
                        class="mr-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-theme-11"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </a>
                    <a href="{{ route('responsibilityCenters.edit', $responsibilityCenter->id) }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-theme-11"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                    </a>
                    <form
                        action="{{ route('responsibilityCenters.destroy', $responsibilityCenter->id) }}"
                        method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="ml-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-theme-11"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </button>
                    </form>
                </td> --}}
                </tr>

                <tr>
                    <td colspan="9">
                        <button class="button w-full bg-theme-1 text-white">
                            Add Allotment Release Order Item
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>
        {{-- @if (method_exists($responsibilityCenters, 'links'))
        <div class="flex  flex-start"> 
            {{ $responsibilityCenters->links() }}
        </div>
        @endif --}}
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            renderFunctionProgramProjectSelect();
            renderResponsibilityCenterSelect();
            renderAppropriationSourceTypeSelect();

            @this.set('allotmentReleaseOrder.appropriation_source_type', $('#appropriation_source_type').val());
            $('#function_program_project_id').on('change', function(e) {
                @this.set('allotmentReleaseOrder.function_program_project_id', e.target.value);
            });

            $('#responsibility_center_id').on('change', function(e) {
                @this.set('allotmentReleaseOrder.responsibility_center_id', e.target.value);
            });

            $('#appropriation_source_type').on('change', function(e) {
                @this.set('allotmentReleaseOrder.appropriation_source_type', e.target.value);
            });
        });
    </script>
    <script>
        function renderAppropriationSourceTypeSelect() {
            $('#appropriation_source_type').select2({
                placeholder: 'Select an appropriation source type.',
                width: '100%',
                allowClear: true,
                dropdownAutoWidth: false,
            });
        }

        function renderFunctionProgramProjectSelect() {
            $('#function_program_project_id').select2({
                placeholder: 'Select a function program project.',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('allotmentReleaseOrders.functionProgramProjects') }}",
                    data: function(params) {
                        var query = {
                            search: params.term,
                            page: params.page || 1
                        }

                        return query;
                    },
                    processResults: function(data) {
                        console.log(data.results);
                        return {
                            results: data.results,
                            pagination: {
                                more: data.hasMorePages,
                            },
                        };
                    }
                },
            });
        }

        function renderResponsibilityCenterSelect() {
            $('#responsibility_center_id').select2({
                placeholder: 'Select a responsibility center.',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('allotmentReleaseOrders.responsibilityCenters') }}",
                    data: function(params) {
                        var query = {
                            search: params.term,
                            page: params.page || 1
                        }

                        return query;
                    },
                    processResults: function(data) {
                        console.log(data.results);
                        return {
                            results: data.results,
                            pagination: {
                                more: data.hasMorePages,
                            },
                        };
                    }
                },
            });
        }
    </script>
@endpush
