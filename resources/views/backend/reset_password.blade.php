<!DOCTYPE html>
<html lang="en">
<!-- begin::Head -->
<head>
    <meta charset="utf-8"/>
    <title>Momento jP | Reset Password</title>
    <meta name="description" content="Latest updates and statistic charts">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="<?= csrf_token() ?>">
    <base href="{{url(ADMIN)}}">
    <!--begin::Web font -->
    {{--<script src="https://ajax.googleapis.com/ajax/libs/webfont/1.6.16/webfont.js"></script>--}}
    {{--    <script src="{{url(RESOURCES_BACK_ASSETS.'/login/app/js/webfont.js')}}"></script>--}}
    <script>
        var js_base_url = '<?php echo url(ADMIN); ?>';
        WebFont.load({
            google: {"families": ["Poppins:300,400,500,600,700", "Roboto:300,400,500,600,700"]},
            active: function () {
                sessionStorage.fonts = true;
            }
        });
    </script>

    <!--end::Web font -->
    <!--begin::Base Styles -->
    <link href="{{url(RESOURCES_BACK_ASSETS.'/login/vendors/base/vendors.bundle.css')}}" rel="stylesheet"
          type="text/css"/>
    <link href="{{url(RESOURCES_BACK_ASSETS.'/login/demo/default/base/style.bundle.css')}}" rel="stylesheet"
          type="text/css"/>
    <!--end::Base Styles -->
    <link rel="shortcut icon" href="{{url(RESOURCES_BACK_ASSETS.'/login/demo/default/media/img/logo/favicon.ico')}}"/>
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
                            <a href="#">
                                <img src="{{url(RESOURCES_BACK_ASSETS.'/login/app/media/img/logos/logo-2.png')}}">
                            </a>
                        </div>
                        <div class="m-login__signin">
                            <div class="m-login__head">
                                <h3 class="m-login__title">
                                    Reset Password
                                </h3>
                            </div>
                            <form method="POST" action="{{ route('password.request') }}">
                                @csrf
                                <input type="hidden" name="token" value="{{ $token }}">
                                <div class="form-group m-form__group">
                                    <input class="form-control m-input{{ $errors->has('email') ? ' is-invalid' : '' }}"
                                           type="email" value="{{ $email ?? old('email') }}" placeholder="Email"
                                           name="email" id="email" autocomplete="off" required autofocus>
                                    @if ($errors->has('email'))
                                        <span class="invalid-feedback">
                                        <strong>{{ $errors->first('email') }}</strong>
                                    </span>
                                    @endif
                                </div>
                                <div class="form-group m-form__group">
                                    <input class="form-control m-input{{ $errors->has('password') ? ' is-invalid' : '' }}"
                                           type="password" id="password" name="password" value="" placeholder="Password"
                                           autocomplete="off" required autofocus>
                                    @if ($errors->has('password'))
                                        <span class="invalid-feedback">
                                        <strong>{{ $errors->first('password') }}</strong>
                                    </span>
                                    @endif
                                </div>
                                <div class="form-group m-form__group">
                                    <input class="form-control m-input m-login__form-input--last{{ $errors->has('password') ? ' is-invalid' : '' }}"
                                           type="password" placeholder="Confirm Password" name="password_confirmation"
                                           id="password-confirm" required>
                                    @if ($errors->has('password'))
                                        <span class="invalid-feedback">
                                        <strong>{{ $errors->first('password') }}</strong>
                                    </span>
                                    @endif
                                </div>

                                <div class="m-login__form-action">
                                    <button type="submit" id="m_login_signin_submit11"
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
        <div class="m-grid__item m-grid__item--fluid m-grid m-grid--center m-grid--hor m-grid__item--order-tablet-and-mobile-1	m-login__content"
             style="background-image: url({{url(RESOURCES_BACK_ASSETS.'/login/app/media/img//bg/bg-4.jpg')}})">
            <div class="m-grid__item m-grid__item--middle">
                <h3 class="m-login__welcome">
                    Join Our Community
                </h3>
                <p class="m-login__msg">
                    Lorem ipsum dolor sit amet, coectetuer adipiscing
                    <br>
                    elit sed diam nonummy et nibh euismod
                </p>
            </div>
        </div>
    </div>
</div>
<!-- end:: Page -->
<!--begin::Base Scripts -->
<script src="{{url(RESOURCES_BACK_ASSETS.'/login/vendors/base/vendors.bundle.js')}}" type="text/javascript"></script>
<script src="{{url(RESOURCES_BACK_ASSETS.'/login/demo/default/base/scripts.bundle.js')}}"
        type="text/javascript"></script>
<!--end::Base Scripts -->
<!--begin::Page Snippets -->
<script src="{{url(RESOURCES_VIEWS_BACKEND.'/auth/login.js')}}" type="text/javascript"></script>
<!--end::Page Snippets -->


</body>
<!-- end::Body -->
</html>
