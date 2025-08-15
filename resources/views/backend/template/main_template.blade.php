<?php
$segment_2 = Request::segment(2);
$segment_3 = Request::segment(3);
$segment_4 = Request::segment(4);
?>
@include('backend.template.header')
@include('backend.template.top_menus')
<div class="page-container">
    @include('backend.template.left_menus')
    <div class="page-content-wrapper">
        <div class="page-content">
            @if($segment_3 != 'rider')
            <div class="page-bar">
                <ul class="page-breadcrumb">
                    @if(Request::segment(2) == '' || Request::segment(2) == 'dashboard')
                        <li><span> <i class="icon-home"></i> Dashboard </span></li>
                    @else
                        <li><span><a href="{{ url(ADMIN) }}"> <i class="icon-home"></i> Dashboard </a> <i class="fa fa-angle-right"></i></span></li>
                        <li>
                            <span><i class="fa fa-flag active-bookmark"></i><a href="javascript:void(0);"> {{ ucwords(Request::segment(2)) }}</a> <i class="fa fa-angle-right"></i> </span>
                        </li>
                        @if(Request::segment(3) != '')
                            <li><span><i class="icon-list active-bookmark"></i> {{ ucwords(Request::segment(3)) }}</span></li>
                        @endif
                    @endif
                </ul>
                {{--<div class="page-toolbar"><span>{{ \App\Libraries\Globallibrary::dateFormat_jsfy(date('Y-m-d H:i:s')) }}</span><span id='dtsc'></span></div>--}}
            </div>
            @endif
            <h3 class="page-title uppercase">
                <div class="btn-group pull-left">
                    @yield('left-button')
                </div>
            </h3>
            <h3 class="page-title uppercase">
                <div class="btn-group pull-right">
                    @yield('right-button')
                </div>
            </h3>
            @yield('search-block')
            @yield('content')
        </div>
    </div>
</div>
@include('backend.template.footer')
