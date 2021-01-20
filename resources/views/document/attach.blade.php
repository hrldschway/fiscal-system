@extends('../layout/' . $layout)

@section('subhead')
<title>Documents</title>
@endsection

@section('subcontent')
<div class="row">
    <div class="grid grid-cols-12 gap-6 mt-5">
        <div class="intro-y col-span-12 lg:col-span-6">
            <div class="intro-y box mt-5">
                <form action="{{ route('medias.attachDocumentStore', [$route, $id]) }}" method="POST" enctype="multipart/form-data">
                    <div class="flex flex-col sm:flex-row items-center p-5 border-b border-gray-200 dark:border-dark-5">
                        <h2 class="text-lg font-medium text-gray-700 whitespace-no-wrap">Document Attach Form
                            Form</h2>
                    </div>
                    <div class="p-5">
                        @csrf 
                        <div>
                            <label class="text-small text-gray-700">Image</label>
                            <input class="input w-full border mt-2" type="file" name="image" accept="image/*">
                        </div>

                        @error('image')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror

                        <div class="flex justify-end mt-5">
                            <div>
                                <button type="submit" class="button bg-theme-1 text-white w-30 border col-span-4 ml-5">Add</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
