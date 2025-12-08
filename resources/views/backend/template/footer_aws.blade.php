<div class="page-footer">
    <div class="page-footer-inner"> &copy; 2022 - <?php echo date('Y'); ?> Powered by <a href="https://www.pioneersoftech.com" target="_blank" style="color: #FFFFFF;"> {{ COMPANY_NAME }}</a>
    </div>
    <div class="scroll-to-top">
        <i class="icon-arrow-up"></i>
    </div>
</div>
{{--<!--[if lt IE 9]>--}}
{{--<script src="{{asset('backend_assets/global/plugins/respond.min.js')}}"></script>--}}
{{--<script src="{{asset('backend_assets/global/plugins/excanvas.min.js')}}"></script>--}}
{{--<![endif]-->--}}
{{--<script src="{{asset('backend_assets/global/plugins/bootstrap/js/bootstrap.min.js')}}" type="text/javascript"></script>--}}
{{--<script src="{{asset('backend_assets/global/plugins/js.cookie.min.js')}}" type="text/javascript"></script>--}}
{{--<script src="{{asset('backend_assets/global/plugins/jquery-slimscroll/jquery.slimscroll.min.js')}}" type="text/javascript"></script>--}}
{{--<script src="{{asset('backend_assets/global/plugins/uniform/jquery.uniform.min.js')}}" type="text/javascript"></script>--}}
{{--<script src="{{asset('backend_assets/global/scripts/app.min.js')}}" type="text/javascript"></script>--}}
{{--<script src="{{asset('layouts/layout/scripts/layout.min.js')}}" type="text/javascript"></script>--}}

{{--<link href="https://pioneersoftech.com/vbooking/{{asset('pages.'/layouts/layout/css/custom.css'}}" rel="stylesheet" type="text/css"/>--}}

<!--[if lt IE 9]>
<script src="https://pioneersoftech.com/vbooking/{{asset('pages.'/global/plugins/respond.min.js'}}"></script>
<script src="https://pioneersoftech.com/vbooking/{{asset('pages.'/global/plugins/excanvas.min.js'}}"></script>
<![endif]-->
<script src="https://pioneersoftech.com/vbooking/{{asset('pages.'/global/plugins/bootstrap/js/bootstrap.min.js'}}" type="text/javascript"></script>
<script src="https://pioneersoftech.com/vbooking/{{asset('pages.'/global/plugins/js.cookie.min.js'}}" type="text/javascript"></script>
<script src="https://pioneersoftech.com/vbooking/{{asset('pages.'/global/plugins/jquery-slimscroll/jquery.slimscroll.min.js'}}" type="text/javascript"></script>
<script src="https://pioneersoftech.com/vbooking/{{asset('pages.'/global/plugins/uniform/jquery.uniform.min.js'}}" type="text/javascript"></script>
<script src="https://pioneersoftech.com/vbooking/{{asset('pages.'/global/scripts/app.min.js'}}" type="text/javascript"></script>
<script src="https://pioneersoftech.com/vbooking/{{asset('pages.'/layouts/layout/scripts/layout.min.js'}}" type="text/javascript"></script>




<script language="JavaScript">
    $(document).ready(function(){
        $('[data-toggle="tooltip"]').tooltip();
    });
</script>
<script type="text/javascript">
    function display_ct() {
        var x = new Date();
        var ampm = x.getHours( ) >= 12 ? ' PM' : ' AM';
        x1 = " - " +  x.getHours()+ ":" +  x.getMinutes() + ":" +  x.getSeconds() + ampm;
        document.getElementById('dtsc').innerHTML = x1;
        display_c();
    }
    function display_c(){
        var refresh=1000; // Refresh rate in milli seconds
        mytime=setTimeout('display_ct()',refresh)
    }
//    display_c();
</script>
@yield('script')
@yield('sub_script')
</body>
</html>
