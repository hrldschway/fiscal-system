@extends('../layout/' . $layout)

@section('head')
    <title>Login - Fiscal System</title>
@endsection

@section('content')
    <div class="container sm:px-10 h-screen" style="overflow: hidden">
        <div class="block xl:grid grid-cols-2 gap-4">
            <!-- BEGIN: Login Info -->
            <div class="hidden xl:flex flex-col min-h-screen">
                <div class="fixed left-0 top-0 ml-5 mt-5">
                    <a href="" class="-intro-x flex flex-col items-start">
                        <img alt="Midone Tailwind HTML Admin Template" class="h-16" src="{{ asset('dist/images/fiscal-logo.png') }}">
                    </a>
                </div>
                <div class="my-auto flex flex-col items-start">
                    <div class="w-full flex justify-start mt-10">
                        <img alt="Midone Tailwind HTML Admin Template" class="-intro-x w-1/2" src="{{ asset('dist/images/login-illustration.png') }}">
                    </div>
                    <div class="-intro-x text-white font-medium text-4xl leading-tight mt-10">Budget with Fiscal System. <br> Innovative. <br> Digitalization.</div>
                    <div class="-intro-x mt-5 text-lg text-white dark:text-gray-500">A systematic flow, management activities, centralized records and archive scheme and sustainable general services related functions.</div>
                </div>
            </div>
            <!-- END: Login Info -->
            <!-- BEGIN: Login Form -->
            <div class="flex py-5 xl:py-0 my-10 xl:my-0">
                <div class="my-auto mx-auto xl:ml-20 bg-white xl:bg-transparent px-5 sm:px-8 py-8 xl:p-0 rounded-md shadow-md xl:shadow-none w-full sm:w-3/4 lg:w-2/4 xl:w-auto">
                    <h2 class="intro-x font-bold text-2xl xl:text-3xl text-center xl:text-left">Sign In</h2>
                    <div class="intro-x mt-2 text-gray-500 xl:hidden text-center">A systematic flow, management activities, centralized records and archive scheme and sustainable general services related functions.</div>
                    <div class="intro-x mt-8">
                        <form id="login-form">
                            <input type="text" id="input-email" class="intro-x login__input input input--lg border border-gray-300 block" placeholder="Email">
                            <div id="error-email" class="login__input-error w-5/6 text-theme-6 mt-2"></div>
                            <input type="password" id="input-password" class="intro-x login__input input input--lg border border-gray-300 block mt-4" placeholder="Password">
                            <div id="error-password" class="login__input-error w-5/6 text-theme-6 mt-2"></div>
                        </form>
                    </div>
                    <div class="w-full intro-x mt-5 xl:mt-8 flex justify-end">
                        <button id="btn-login" class="button button--lg w-full xl:w-32 text-white bg-theme-1 xl:mr-3 align-top">Login</button>
                    </div>
                </div>
                <div class="hidden xl:flex fixed top-0 right-0 box dark:bg-dark-2 flex items-center justify-center z-50 mt-5 mr-5">
                    <a href="https://sprintydigital.com/" class="flex flex-col items-center" target="_blank">
                        <span class="text-gray-600 text-md">Powered by:</span>
                        <img alt="Midone Tailwind HTML Admin Template" class="h-16" src="{{ asset('dist/images/sd-final-logo.png') }}">
                    </a>
                </div>
            </div>
            <!-- END: Login Form -->
        </div>
    </div>    
@endsection

@section('script')
    <script>
        cash(function () {
            async function login() {
                // Reset state
                cash('#login-form').find('.input').removeClass('border-theme-6')
                cash('#login-form').find('.login__input-error').html('')

                // Post form
                let email = cash('#input-email').val()
                let password = cash('#input-password').val()
                let rememberMe = cash('#input-remember-me').val()
                
                // Loading state
                cash('#btn-login').html('<i data-loading-icon="oval" data-color="white" class="w-5 h-5 mx-auto"></i>').svgLoader()
                await helper.delay(1500)

                axios.post(`login`, {
                    email: email,
                    password: password,
                    remember_me: rememberMe
                }).then(res => {
                    location.href = '/'
                }).catch(err => {
                    cash('#btn-login').html('Login')
                    if (err.response.data.message != 'Wrong email or password.') {
                        for (const [key, val] of Object.entries(err.response.data.errors)) {
                            cash(`#input-${key}`).addClass('border-theme-6')
                            cash(`#error-${key}`).html(val)
                        }
                    } else {
                        cash(`#input-password`).addClass('border-theme-6')
                        cash(`#error-password`).html(err.response.data.message)
                    }
                })
            }

            cash('#login-form').on('keyup', function(e) {
                if (e.keyCode === 13) {
                    login()
                }
            })
            
            cash('#btn-login').on('click', function() {
                login()
            })
        })
    </script>
@endsection