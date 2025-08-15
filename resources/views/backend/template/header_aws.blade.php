<!DOCTYPE html>
<!--[if IE 8]>
<html lang="en" class="ie8 no-js"> <![endif]-->
<!--[if IE 9]>
<html lang="en" class="ie9 no-js"> <![endif]-->
<!--[if !IE]><!-->
<html lang="{{ app()->getLocale() }}">
<!--<![endif]-->
<head>
<meta charset="utf-8"/>
@yield('site_title')
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta content="width=device-width, initial-scale=1" name="viewport"/>
<meta content="" name="description"/>
<meta content="" name="author"/>
<meta name="csrf-token" content="<?= csrf_token() ?>">
<link href="https://fonts.googleapis.com/css?family=Open+Sans:400,300,600,700&subset=all" rel="stylesheet" type="text/css"/>
{{--<link href="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/font-awesome/css/font-awesome.min.css')}}" rel="stylesheet" type="text/css"/>--}}
{{--<link href="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/simple-line-icons/simple-line-icons.min.css')}}" rel="stylesheet" type="text/css"/>--}}
{{--<link href="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet" type="text/css"/>--}}
{{--<link href="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/uniform/css/uniform.default.css')}}" rel="stylesheet" type="text/css"/>--}}
{{--<link href="{{url(RESOURCES_BACK_ASSETS.'/global/css/components.min.css')}}" rel="stylesheet" id="style_components" type="text/css"/>--}}
{{--<link href="{{url(RESOURCES_BACK_ASSETS.'/layouts/layout/css/layout.css')}}" rel="stylesheet" type="text/css"/>--}}
{{--<link href="{{url(RESOURCES_BACK_ASSETS.'/layouts/layout/css/themes/darkblue.css')}}" rel="stylesheet" type="text/css" id="style_color"/>--}}
{{--<script src="{{url(RESOURCES_BACK_ASSETS.'/layouts/layout/scripts/toastr_2_1_4_jquery.min.js')}}" type="text/javascript"></script>--}}
{{--<script src="{{url(RESOURCES_BACK_ASSETS.'/layouts/layout/scripts/toastr.min.js')}}" type="text/javascript"></script>--}}
{{--<link href="{{url(RESOURCES_BACK_ASSETS.'/layouts/layout/scripts/toastr.min.css')}}" rel="stylesheet" type="text/css"/>--}}
{{--<link href="{{url(RESOURCES_BACK_ASSETS.'/layouts/layout/css/custom.css')}}" rel="stylesheet" type="text/css"/>--}}


<link href="https://pioneersoftech.com/vbooking/{{RESOURCES_BACK_ASSETS.'/global/plugins/font-awesome/css/font-awesome.min.css'}}" rel="stylesheet" type="text/css"/>
<link href="https://pioneersoftech.com/vbooking/{{RESOURCES_BACK_ASSETS.'/global/plugins/simple-line-icons/simple-line-icons.min.css'}}" rel="stylesheet" type="text/css"/>
<link href="https://pioneersoftech.com/vbooking/{{RESOURCES_BACK_ASSETS.'/global/plugins/bootstrap/css/bootstrap.min.css'}}" rel="stylesheet" type="text/css"/>
<link href="https://pioneersoftech.com/vbooking/{{RESOURCES_BACK_ASSETS.'/global/plugins/uniform/css/uniform.default.css'}}" rel="stylesheet" type="text/css"/>
<link href="https://pioneersoftech.com/vbooking/{{RESOURCES_BACK_ASSETS.'/global/css/components.min.css'}}" rel="stylesheet" type="text/css"/>
<link href="https://pioneersoftech.com/vbooking/{{RESOURCES_BACK_ASSETS.'/layouts/layout/css/layout.css'}}" rel="stylesheet" type="text/css"/>
<link href="https://pioneersoftech.com/vbooking/{{RESOURCES_BACK_ASSETS.'/layouts/layout/css/themes/darkblue.css'}}" rel="stylesheet" type="text/css"/>
<link href="https://pioneersoftech.com/vbooking/{{RESOURCES_BACK_ASSETS.'/layouts/layout/scripts/toastr_2_1_4_jquery.min.js'}}" rel="stylesheet" type="text/css"/>
<link href="https://pioneersoftech.com/vbooking/{{RESOURCES_BACK_ASSETS.'/layouts/layout/scripts/toastr.min.js'}}" rel="stylesheet" type="text/css"/>
<link href="https://pioneersoftech.com/vbooking/{{RESOURCES_BACK_ASSETS.'/layouts/layout/scripts/toastr.min.css'}}" rel="stylesheet" type="text/css"/>
<link href="https://pioneersoftech.com/vbooking/{{RESOURCES_BACK_ASSETS.'/layouts/layout/css/custom.css'}}" rel="stylesheet" type="text/css"/>


<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-3-typeahead/4.0.1/bootstrap3-typeahead.min.js"></script>
<link rel="shortcut icon" href="{{url(COMPANY_FAVICON)}}"/>
<meta name="csrf-token" content="<?= csrf_token() ?>">
<base href="{{url(ADMIN)}}">
<script>var js_base_url = '<?php echo url(ADMIN); ?>';</script>

<style>
    .top_search_txt {
        height: 35px;
        margin-top: 7px;
        border-radius: 3px !important;
    }
</style>
<script>
    $(document).ready(function () {
        $('.system_logo_icon').hide();
        $('.system_full_logo').show();
        $(".sidebar-toggler").click(function () {
            var closeclass = $("body").hasClass("page-sidebar-closed");
            if (closeclass == false) {
                $('.system_full_logo').hide();
                $('.system_logo_icon').show();
            } else if (closeclass == false) {
                $('.system_full_logo').show();
                $('.system_logo_icon').hide();
            }
            else {
                $('.system_full_logo').show();
                $('.system_logo_icon').hide();
            }
        });
    });
</script>
@include('backend.flash_message.toastr_message')
@yield('css')
</head>
