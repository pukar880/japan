<!DOCTYPE html>
<html lang="en">
<!-- begin::Head -->
<head>
    <meta charset="utf-8"/>
    <title>System</title>
    <meta name="description" content="Latest updates and statistic charts">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="<?= csrf_token() ?>">
    <base href="{{url(ADMIN)}}">
    <script>
        var js_base_url = '<?php echo url(ADMIN); ?>';
    </script>

    <!--end::Web font -->
    <!--begin::Base Styles -->
    {{-- <link href="{{url(RESOURCES_BACK_ASSETS.'/login/vendors/base/vendors.bundle.css')}}" rel="stylesheet" type="text/css"/>
    <link href="{{url(RESOURCES_BACK_ASSETS.'/login/demo/default/base/style.bundle.css')}}" rel="stylesheet" type="text/css"/>
    <link href="{{url(RESOURCES_BACK_ASSETS.'/login/demo/default/base/custom.css')}}" rel="stylesheet" type="text/css"/> --}}
    <link rel="shortcut icon" href="{{url(COMPANY_FAVICON)}}"/>
</head>
<!-- end::Body -->
<body>
<!-- begin:: Page -->
{{-- {!! Form::open(['url'=>url(ADMIN.'/user_auto_login'),'id'=>'user_auto_login','method'=>'post']) !!} --}}
{!! Form::open(['url'=>url('driver_auto_login'),'id'=>'user_auto_login','method'=>'post']) !!}
{{-- <form method="POST" action="{{ url(ADMIN.'/user_auto_login') }}">
    @csrf --}}
<input type="hidden" value="{{ $role_id ?? '' }}" name="role_id" id="role_id" required>
<input type="hidden" value="{{ $user_id ?? '' }}" name="user_id" id="user_id" required>
<input type="hidden" value="{{ $booking_info_driver_id ?? '' }}" name="booking_info_driver_id" id="booking_info_driver_id" required>
<input type="hidden" value="{{ $booking_id ?? '' }}" name="booking_id" id="booking_id" required>
<input type="hidden" value="{{ $encoded_booking_id ?? '' }}" name="encoded_booking_id" id="encoded_booking_id" required>
<input type="hidden" value="{{ $user_info->contact_no ?? '' }}" name="contact_no" id="contact_no" required>
<input type="hidden" value="{{ $user_info->real_password ?? '' }}" name="password" id="password" required>
<input type="submit" value="Click here to Proceed" style="display: none;">
{{-- </form> --}}
{!! Form::close() !!}
<!-- end:: Page -->
<!--begin::Base Scripts -->
<script src="{{url(RESOURCES_BACK_ASSETS.'/login/vendors/base/vendors.bundle.js')}}" type="text/javascript"></script>
<script src="{{url(RESOURCES_BACK_ASSETS.'/login/demo/default/base/scripts.bundle.js')}}" type="text/javascript"></script>
<!--end::Base Scripts -->
<!--begin::Page Snippets -->
<script src="{{url(RESOURCES_VIEWS_BACKEND.'/auth/login.js')}}" type="text/javascript"></script>
<!--end::Page Snippets -->

<script>
    $(document).ready(function(){
            $('#user_auto_login').submit();
    })
</script>

</body>
<!-- end::Body -->
</html>



