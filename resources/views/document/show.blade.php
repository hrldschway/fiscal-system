@extends('../layout/' . $layout)

@section('subhead')

<title>Show Documents</title>

@endsection

@section('breadcrumbs')
    @foreach ($model->tasks as $task)
        <a href="{{ route('cards.show', [$task->board, $task, $model]) }}" class="breadcrumb--active">{{ $model->payeeable->name }} Card</a>
    @endforeach
@endsection

@section('subcontent')
{{-- Documents --}}
<div class="card col-span-12 sm:col-span-6 xl:col-span-12 intro-y">
    <div class="report-box">
        <div class="card-title box p-5 flex justify-between">
            <h3 class="card-label text-lg text-gray-700 font-medium leading-none mt-3">
                Documents
            </h3>
            <div class="card-toolbar">
                <a href="{{ route('medias.attachMediaForm', [$route, $id]) }}">
                    <button class="button text-white bg-theme-1 shadow-md mr-2 flex justify-between">
                        <i data-feather="plus" class="w-5 h-5 mr-1 font-large text-white"></i>
                        Attach Document
                    </button>
                </a>
            </div>
        </div>
    </div>
    <div class="intro-y grid grid-cols-12 gap-3 sm:gap-6 mt-5">
        @if($model->images()->isNotEmpty())
            @foreach($model->images() as $image)
            <div class="intro-y col-span-6 sm:col-span-4 md:col-span-3 xxl:col-span-2">
                <div class="file box rounded-md px-5 pt-8 pb-5 px-3 sm:px-5 relative zoom-in">
                    <a href="{{ Storage::url('/' . $image->id . '/' . $image->file_name) }}"
                        class="w-3/5 file__icon file__icon--image mx-auto">
                        <div class="file__icon--image__preview image-fit">

                            @php
                                $extension = pathinfo(storage_path($image->file_name), PATHINFO_EXTENSION);
                            @endphp

                            <img src="@if(strpos($image->mime_type, 'image') !== false) {{ Storage::url('/' . $image->id . '/' . $image->file_name) }} @else {{ asset('dist/images/file-storage.png') }} @endif" alt="{{ class_basename($model) . ' ' . $model->id }} image.">
                            @if ($extension == 'docx' || $extension == 'doc')
                                <div class="file__icon__file-name" style="margin-top: 3rem; color: #000; font-weight: 600">
                                    DOC
                                </div>
                            @elseif ($extension == 'pdf')
                                <div class="file__icon__file-name" style="margin-top: 3rem; color: #000; font-weight: 600">
                                    PDF
                                </div>
                            @elseif ($extension == 'zip')
                                <div class="file__icon__file-name" style="margin-top: 3rem; color: #000; font-weight: 600">
                                    ZIP
                                </div>
                            @endif
                        </div>
                    </a>
                    <a href="{{ Storage::url('/' . $image->id . '/' . $image->file_name) }}" class="block font-medium mt-4 text-center truncate">
                        {{ $image->file_name }}
                    </a>
                    <a href="{{ route('medias.detachMedia', [$route, $model->id, $image->id]) }}">
                        <div class="w-5 h-5 flex items-center justify-center absolute rounded-full text-white bg-theme-6 right-0 top-0 -mr-2 -mt-2" data-feather="x"></div>
                    </a>
                </div>
            </div>
            @endforeach
        @endif
    </div>
</div>
{{-- End Documents --}}
@endsection
