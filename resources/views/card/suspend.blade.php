@extends('../layout/' . $layout)

@section('subhead')
    <title>Suspend Obligation Request</title>
@endsection

@section('subcontent')
    <form method="POST" action="{{ route('cards.suspend', [$board, $task, $card]) }}">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-12 gap-6 mt-5">
            <div class="intro-y col-span-12 lg:col-span-6">
                <!-- BEGIN: Message -->
                <div class="intro-y box mt-5">
                    <div class="flex flex-col sm:flex-row items-center p-5 border-b border-gray-200 dark:border-dark-5">
                        <h2 class="font-medium text-base mr-auto">
                            Comment
                        </h2>
                    </div>

                    <div class="p-5">
                        <label class="text-small text-gray-700">Checklist</label>
                        <select class="input border w-full mt-2" name="checklist">
                            <option value="">Select Checklist</option>
                            @foreach ($task->checklists as $checklist)
                                <option value="{{ $checklist->id }}">{{ $checklist->code }} - {{ $checklist->description }}</option>
                            @endforeach
                        </select>

                        @error('checklist')
                            <div class="text-theme-6">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="p-5" id="input-state">
                        <label>Message</label>
                        <textarea name="message" class="input w-full border border-theme-8 mt-2" cols="6" rows="6">{{ old('message') }}</textarea>
                        
                        @error('message')
                            <div class="text-theme-6">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="text-right mr-5">
                        <a href="{{ route('cards.show', [$board, $task, $card]) }}" class="button w-24 border dark:border-dark-5 text-gray-700 dark:text-gray-300 mr-1 mb-8">Cancel</a>
                        <button type="submit" class="button w-24 bg-theme-1 text-white mb-8">Save</button>
                    </div>
                </div>
                <!-- END: Message -->
            </div>
        </div>
    </form>
@endsection
