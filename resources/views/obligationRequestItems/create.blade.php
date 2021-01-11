@extends('../layout/' . $layout)

@section('subcontent')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form method="POST">
                    @csrf
                    @include('obligationRequestItems._form')
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
