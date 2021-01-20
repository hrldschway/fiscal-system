@extends('../layout/' . $layout)

@section('subhead')

<title>Show Documents</title>

@endsection
@section('subcontent')
{{-- Documents --}}
<div class="card col-span-12 sm:col-span-6 xl:col-span-12 intro-y">
    <div class="report-box">
        <div class="card-title box p-5 flex justify-between">
            <h3 class="card-label text-lg text-gray-700 font-medium leading-none mt-3">
                Documents
            </h3>
            <!--begin::Button-->
            <div class="card-toolbar">
                <a href="{{ route('medias.attachMediaForm', [$route, $id]) }}">
                    <button class="button text-white bg-theme-1 shadow-md mr-2 flex justify-between">
                        <i data-feather="plus" class="w-5 h-5 mr-1 font-large text-white"></i>
                        Attach Document
                    </button>
                </a>
                <!-- <a href="" class="btn btn-primary font-weight-bolder m-2 flex items-center">
    
                   <h3 class="text-lg text-gray-700 font-lg leading-none mt-3"> Attach Document </h3>
                </a> -->
                <!--end::Button-->
            </div>
        </div>
    </div>

    <div class="card-body">
        <div class="intro-y grid grid-cols-12 gap-3 sm:gap-6 mt-5">
            <div class="intro-y col-span-6 sm:col-span-4 md:col-span-3 xxl:col-span-2">
                <div class="file box rounded-md px-5 pt-8 pb-5 px-3 sm:px-5 relative zoom-in">
                    @if($model->images()->isNotEmpty())
                    <h3 class="text-center mb-4">Images</h3>

                    <div class="row">
                        @foreach($model->images() as $image)
                        <div class="col-md-3">
                            <div class="card-image">
                                <img class="object-contain"
                                    style="max-height: 200px; min-height: 200px; object-fit: cover;"
                                    src="{{ Storage::url('/' . $image->id . '/' . $image->file_name) }}"
                                    alt="{{ class_basename($model) . ' ' . $model->id }} image.">

                                <div class="card-body text-center">
                                    <a href="{{ route('medias.detachMedia', [$route, $model->id, $image->id])}}"
                                        class="btn btn-sm btn-danger font-weight-bolder m-2">
                                        <i class="icon-xl la la-remove"></i>
                                        Remove
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
{{-- End Documents --}}
@endsection
