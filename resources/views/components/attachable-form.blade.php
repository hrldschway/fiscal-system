<form method="POST" action="{{ route($routeName, $routeParameters) }}" enctype="multipart/form-data">
    @csrf

    <div class="grid grid-cols-12 gap-6 mt-5">
        <div class="intro-y col-span-12 lg:col-span-6">

            <!-- BEGIN: Select Options -->
            <div class="intro-y box mt-5">
                <div class="flex flex-col sm:flex-row items-center p-5 border-b border-gray-200 dark:border-dark-5">
                    <h2 class="font-medium text-base mr-auto">
                        Attach {{ $relatedModelName }}
                    </h2>
                </div>

                <div class="p-5" id="input-sizing">
                    <select name="{{ Str::snake($relatedModelName) }}" class="input w-full border mr-2 @error(Str::snake($relatedModelName)) border-theme-6 mt-2 @enderror">
                        @foreach($items as $item)
                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                        @endforeach
                    </select>

                    @error(Str::snake($relatedModelName))
                        <div class="text-theme-6 mt-2">{{ $message }}</div>
                    @enderror

                    <div class="flex justify-end mt-5">
                        <a href="{{ route(Str::plural(lcfirst(class_basename($model))) . '.show', $model->id) }}" class="button bg-theme-1 text-white w-20 border col-span-3">Cancel</a>
                        <input name="submit" type="submit" class="button bg-theme-1 text-white w-30 border col-span-4 ml-5" value="Add Another">
                        <input name="submit" type="submit" class="button bg-theme-1 text-white w-20 border col-span-3 ml-5" value="Add">
                    </div>
                </div>
            </div>
            <!-- END: Select Options -->
        </div>
    </div>
</form>