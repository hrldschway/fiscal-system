@extends('../layout/' . $layout)

@section('subhead')
<title>Responsibility Center Import Form</title>
@endsection

@section('subcontent')
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('responsibilityCenters.import') }}" method="POST" enctype="multipart/form-data">
                    <div class="intro-y flex items-center mt-8">
                        <h2 class="text-lg font-medium text-gray-800 whitespace-no-wrap">Import Responsibility Center</h2>
                    </div>
                    <div class="intro-y box w-1/2 p-5">
                        <div class="intro-y col-span-6 lg:col-span-6">
                            @csrf
                            <div class="pl-2 pt-4">
                                <label class="text-small text-gray-800">Upload File:</label>

                                <input id="file" type="file" class="@error('file') is-invalid @enderror" name="file" placeholder="Import file." required>
                            </div>
                            @foreach($errors->all() as $error)
                            <div class="text-center">
                                <div class="text-red-800">
                                    {{ $error }}
                                </div>
                            </div>
                            @endforeach
                        </div>
                        <div class="text-right mt-5 mr-10">
                            <div><button type="submit" class="button w-24 bg-theme-1 text-white">Import</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
