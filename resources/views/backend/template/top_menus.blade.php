<!--suppress ALL -->
<body class="page-header-fixed page-sidebar-closed-hide-logo page-container-bg-solid page-content-white">
<div class="page-header navbar navbar-fixed-top">
    <div class="page-header-inner">
        <div class="page-logo logo_background">
            <a href="{{url(ADMIN)}}" class="logo-place system_full_logo">
                <img src="{{url(SYSTEM_LOGO_ICON)}}" alt="logo" class="logo-default" style="width: 45px !important;"/>
            </a>
            <div class="admin-brand-logo-mini text-center system_logo_icon" style="display: none;">
                <a href="{{url(ADMIN)}}"><img alt="logo" src="{{url(SYSTEM_LOGO_ICON)}}" style="width: 45px !important;"></a>
            </div>
            {{-- <a href="{{url(ADMIN)}}" class="logo-place system_full_logo" style="padding: 10px 0 0 0;">
                Book Taxi
            </a> --}}

        </div>
        <div class="page-logo toggler_icon">
            <div class="menu-toggler sidebar-toggler"></div>
        </div>
        {{--{!! Form::open(['url'=>url(ADMIN.'/top_menus_link'),'class'=>'search-form search-form-expanded open top_search_txt','id'=>'top_search_txt','method'=>'post']) !!}--}}
        {{--<div class="input-group">--}}
            {{--<input type="text" name="query" id="search_key" class="form-control typeahead_top_search search_input_placeholder" autocomplete="off" style="height: 35px;font-size: 15px !important;" placeholder=" Search Products">--}}
                {{--<span class="input-group-btn" style="height: 38px;">--}}
                    {{--<button type="submit" class="btn submit"><i class="icon-magnifier"></i></button>--}}
				{{--</span>--}}
        {{--</div>--}}
        {{--{!! Form::close() !!}--}}
        <a href="javascript:;" class="menu-toggler responsive-toggler" data-toggle="collapse"data-target=".navbar-collapse"> </a>
        <div class="top-menu">
            <ul class="nav navbar-nav pull-right">
                {{--<li class="dropdown dropdown-extended dropdown-notification" id="header_notification_bar">--}}
                    {{--<a href="javascript:;" class="dropdown-toggle" data-toggle="dropdown" data-hover="dropdown" data-close-others="true"><i class="icon-bell"></i><span class="badge badge-default"> 7 </span></a>--}}
                    {{--<ul class="dropdown-menu">--}}
                        {{--<li class="external">--}}
                            {{--<h3><span class="bold">12 pending</span> notifications</h3><a href="javascript:void(0);">view all</a>--}}
                        {{--</li>--}}
                        {{--<li>--}}
                            {{--<ul class="dropdown-menu-list scroller" style="height: 250px;" data-handle-color="#637283">--}}
                                {{--<li><a href="javascript:;"><span class="time">just now</span><span class="details"><span class="label label-sm label-icon label-success"><i class="fa fa-plus"></i></span> New user registered. </span></a></li>--}}
                                {{--<li><a href="javascript:;"><span class="time">3 mins</span><span class="details"><span class="label label-sm label-icon label-danger"><i class="fa fa-bolt"></i></span> Server #12 overloaded.</span></a></li>--}}
                                {{--<li><a href="javascript:;"><span class="time">10 mins</span><span class="details"><span class="label label-sm label-icon label-warning"><i class="fa fa-bell-o"></i></span> Server #2 not responding.</span></a></li>--}}
                                {{--<li><a href="javascript:;"><span class="time">10 mins</span><span class="details"><span class="label label-sm label-icon label-warning"><i class="fa fa-bell-o"></i></span> Server #2 not responding.</span></a></li>--}}
                                {{--<li><a href="javascript:;"><span class="time">10 mins</span><span class="details"><span class="label label-sm label-icon label-warning"><i class="fa fa-bell-o"></i></span> Server #2 not responding.</span></a></li>--}}
                            {{--</ul>--}}
                        {{--</li>--}}
                    {{--</ul>--}}
                {{--</li>--}}
                <li class="dropdown dropdown-user">
                    <a href="javascript:;" class="dropdown-toggle" data-toggle="dropdown" data-hover="dropdown" data-close-others="true">
                        {{--@if(isset($userSelected->image) && !empty($userSelected->image) && File::exists($userSelected->image))--}}
                            {{--<img class="img-circle" src="{{url($userSelected->image)}}" alt="{{ $userSelected->name ?? '' }}">--}}
                        {{--@else--}}
                            {{--<img class="img-circle" src="{{url(COMPANY_DEFAULT_IMAGE)}}" alt="{{ $userSelected->name ?? '' }}">--}}
                        {{--@endif--}}
                        <span class="username username-hide-on-mobile"> {{ Auth::user()->name ?? '' }} </span><i class="fa fa-angle-down"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-default">
                        {{--<li><a href="{{url('/')}}" target="_blank"><i class="icon-eye"></i> Visit Website</a></li>--}}
                        {{-- <li><a href="{{ isset(Auth::user()->id)?url(ADMIN.'/user/viewdetail/'.\App\Libraries\Globallibrary::encode(Auth::user()->id)):'javascript:void(0);'}}"><i class="fa fa-envelope"></i> {{ Auth::user()->email ?? '' }}</a></li> --}}
                        <li><a href="{{ isset(Auth::user()->id)?url(ADMIN.'/user/viewdetail/'.\App\Libraries\Globallibrary::encode(Auth::user()->id)):'javascript:void(0);'}}"><i class="icon-user"></i> My Profile</a></li>
                        {{-- <li><a href="{{ isset(Auth::user()->id)?url(ADMIN.'/user/edit/'.\App\Libraries\Globallibrary::encode(Auth::user()->id)):'javascript:void(0);'}}"><i class="fa fa-pencil-square-o"></i> Edit Profile</a></li> --}}
                        <li><a href="{{ isset(Auth::user()->id)?url(ADMIN.'/user/change_user_profile_image/'.\App\Libraries\Globallibrary::encode(Auth::user()->id)):'javascript:void(0);' }}"><i class="fa fa-image"></i> Change Profile Image </a></li>
                        <li><a href="{{url(ADMIN.'/user/change_profile_password')}}"><i class="fa fa-key"></i> Change Password </a></li>
                        <li><a href="{{url(ADMIN.'/logout')}}"><i class="fa fa-power-off"></i> Log Out </a></li>
                        {{-- <li><a href="javascript:void(0);" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"> <i class="fa fa-power-off"></i> Log Out </a>
                            <form id="logout-form" action="{{ url(ADMIN.'/logout') }}" method="POST" style="display: none;">
                                {{ csrf_field() }}
                            </form></li> --}}
                    </ul>
                </li>
                <li class="dropdown dropdown-quick-sidebar-toggler">
                    {{-- <a href="javascript:void(0);" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="dropdown-toggle" title="Log Out"><i class="icon-logout"></i></a> --}}
                    <a href="{{url(ADMIN.'/logout')}}" class="dropdown-toggle" title="Log Out"><i class="icon-logout"></i></a>
                </li>
            </ul>
        </div>
    </div>
</div>
<div class="clearfix"></div>
<script type="text/javascript">
    $('.typeahead_top_search').typeahead(
        {
            items: 4, // display limit
            source: function (request, response) {
                $.ajax({
                    type: "POST",
                    url: js_base_url + "/autocomplete_top_search",
                    headers: {
                        'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {'request': request},

                    success: function (response_data) {
                        return response(response_data);
                    }
                });
            },
            autoSelect: true,
            displayText: function (item) {
                return item.product_name;
            }
        });
</script>
