<!DOCTYPE html>
<html lang="en">
<!-- begin::Head -->
<head>
    <meta charset="utf-8"/>
    <title>
        Momento jP | Login
    </title>
    <meta name="description" content="Latest updates and statistic charts">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="<?= csrf_token() ?>">

    <!--end::Web font -->
    <!--begin::Base Styles -->
    <link href="{{url(RESOURCES_BACK_ASSETS.'/login/vendors/base/vendors.bundle.css')}}" rel="stylesheet"
          type="text/css"/>
    <link href="{{url(RESOURCES_BACK_ASSETS.'/login/demo/default/base/style.bundle.css')}}" rel="stylesheet"
          type="text/css"/>
    <!--end::Base Styles -->
    <link href="{{url(RESOURCES_BACK_ASSETS.'/login/demo/default/base/custom.css')}}" rel="stylesheet"
          type="text/css"/>
    <link rel="shortcut icon" href="{{url(COMPANY_FAVICON)}}"/>
    <style>
        div#m_login {
            margin: 0 auto;
        }
        .m-login__wrapper {
            border: 1px solid #e8f0fe;
        }
        .btn-focus{
            background-color: #075aa9;
            border-color: #075aa9;
        }
        .btn-focus:hover{
            background-color: #075aa9;
            border-color: #075aa9;
        }
        .btn-focus:not(:disabled):not(.disabled).active, .btn-focus:not(:disabled):not(.disabled):active, .show>.btn-focus.dropdown-toggle {
            background-color: #075aa9;
            border-color: #075aa9;
        }
        .btn-focus.m-btn--air, .btn-outline-focus.m-btn--air, .m-btn--gradient-from-focus.m-btn--air {
            /*-webkit-box-shadow: 0 5px 10px 2px rgba(152,22,244,.19)!important;*/
            /*-moz-box-shadow: 0 5px 10px 2px rgba(152,22,244,.19)!important;*/
            /*box-shadow: 0 5px 10px 2px rgba(152,22,244,.19)!important;*/
            -webkit-box-shadow: none !important;
            -moz-box-shadow: none !important;
            box-shadow: none !important;
        }
        .btn-focus.m-btn--air.focus, .btn-focus.m-btn--air:focus, .btn-focus.m-btn--air:hover, .btn-outline-focus.m-btn--air.focus, .btn-outline-focus.m-btn--air:focus, .btn-outline-focus.m-btn--air:hover, .m-btn--gradient-from-focus.m-btn--air.focus, .m-btn--gradient-from-focus.m-btn--air:focus, .m-btn--gradient-from-focus.m-btn--air:hover {
            /*-webkit-box-shadow: 0 5px 10px 2px rgba(152,22,244,.36)!important;*/
            /*-moz-box-shadow: 0 5px 10px 2px rgba(152,22,244,.36)!important;*/
            /*box-shadow: 0 5px 10px 2px rgba(152,22,244,.36)!important;*/
            -webkit-box-shadow: none !important;
            -moz-box-shadow: none !important;
            box-shadow: none !important;
        }
        .m-login.m-login--1 .m-login__wrapper {
            padding: 5% 2rem 2rem 2rem;
        }
        .m-login__wrapper {
            width: 470px;
        }
    </style>

</head>
<!-- end::Head -->
<!-- end::Body -->
<body class="m--skin- m-header--fixed m-header--fixed-mobile m-aside-left--enabled m-aside-left--skin-dark m-aside-left--offcanvas m-footer--push m-aside--offcanvas-default">
<!-- begin:: Page -->
<div class="m-grid m-grid--hor m-grid--root m-page">
    <div class="m-grid__item m-grid__item--fluid m-grid m-grid--ver-desktop m-grid--desktop m-grid--tablet-and-mobile m-grid--hor-tablet-and-mobile m-login m-login--1 m-login--signin"
         id="m_login">
        <div class="m-grid__item m-grid__item--order-tablet-and-mobile-2 m-login__aside">
            <div class="m-stack m-stack--hor m-stack--desktop">
                <div class="m-stack__item m-stack__item--fluid">
                    <div class="m-login__wrapper">
                        <div class="m-login__logo">
                            <a href="{{ url('/') }}" target="_blank">
                                <img src="{{url(SYSTEM_LOGO)}}">
                            </a>
                        </div>
                        <div class="m-login__signin">
                            <div class="m-login__head">
                                <h3 class="m-login__title">
                                    Reset Password
                                </h3>
                            </div>
                            <form method="POST" action="{{ route('password.update') }}">
                                @csrf
                                <input type="hidden" name="token" value="{{ $token }}">
                                <div class="form-group m-form__group">
                                    <input class="form-control m-input @error('email') is-invalid @enderror" type="email" value="{{ $email ?? old('email') }}" placeholder="Email" name="email" id="email" autocomplete="off" required autofocus>
                                    @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                                <div class="form-group m-form__group">
                                    <input class="form-control m-input m-login__form-input--last @error('password') is-invalid @enderror" type="password" placeholder="Password" name="password" id="password" required autocomplete="new-password">
                                    @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                                <div class="form-group m-form__group">
                                    <input class="form-control m-input m-login__form-input--last @error('password') is-invalid @enderror" type="password" placeholder="Confirm Password" name="password_confirmation" id="password-confirm" required autocomplete="new-password">
                                    @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>

                                <div class="m-login__form-action">
                                    <button type="submit" id="m_login_signin_submit"
                                            class="btn btn-focus m-btn m-btn--pill m-btn--custom m-btn--air">
                                        Reset Password
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- end:: Page -->
<!--begin::Base Scripts -->
{{--<script src="{{url(RESOURCES_BACK_ASSETS.'/login/vendors/base/vendors.bundle.js')}}" type="text/javascript"></script>--}}
{{--<script src="{{url(RESOURCES_BACK_ASSETS.'/login/demo/default/base/scripts.bundle.js')}}"--}}
        {{--type="text/javascript"></script>--}}
<!--end::Base Scripts -->
<!--begin::Page Snippets -->
{{--<script src="{{url(RESOURCES_VIEWS_BACKEND.'/auth/login.js')}}" type="text/javascript"></script>--}}
<!--end::Page Snippets -->


</body>
<!-- end::Body -->
</html>
