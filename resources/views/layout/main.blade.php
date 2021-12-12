@extends('../layout/base')

@section('body')
    <body class="app">
        @yield('content')

		<div class="text-center pt-2">

			<a href="https://sprintydigital.com/">
				<span class="text-white text-sm">
					Powered by: SprintyDigital IT Solutions. &copy; 2021
				</span>
			</a>
		</div>
        {{-- @include('../layout/components/dark-mode-switcher') --}}

        <!-- BEGIN: JS Assets-->
        <script src="{{ mix('dist/js/app.js') }}"></script>
        <!-- END: JS Assets-->

        @yield('script')
    </body>
@endsection