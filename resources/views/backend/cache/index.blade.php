@extends('backend.template.main_template')
@section('site_title')<title>{{ $title ?? config('app.name') }}</title>@endsection
@section('css')
    <!-- BEGIN PAGE LEVEL PLUGINS -->
<link href="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/datatables/datatables.min.css')}}" rel="stylesheet" type="text/css"/>
<link href="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/datatables/plugins/bootstrap/datatables.bootstrap.css')}}" rel="stylesheet"
      type="text/css"/>
@include('backend.cache.datatable_custom_style')
    <!-- END PAGE LEVEL PLUGINS -->
@endsection

@section('left-button')
@endsection
@section('right-button')
    <span class="pullRight">
        <a class="btn green btn-sm btn-outline sbold" href="{{ URL::previous() }}"><i class="icon-action-undo"></i> Back
        </a>
    </span>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12">
            <!-- BEGIN EXAMPLE TABLE PORTLET-->
            <div class="portlet light bordered">
                <div class="portlet-title">
                    <div class="caption font-dark">
                        <i class="fa fa-recycle font-dark"></i>
                        <span class="caption-subject bold uppercase"> {{$title ?? '' }}</span>
                    </div>
                    <div class="tools">
                        <a href="javascript:;" class="reload" id="btnRefresh" data-original-title="" title=""> </a>
                    </div>
                </div>
                <div class="portlet-body">
                    <table class="table table-striped table-bordered table-hover table-checkable order-column" id="data-table">
                        <thead>
                        <tr>
                            <th> Description</th>
                            <th> Command</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td> Clear CMS caching: database caching, static blocks... Run this command when you don't see the changes after updating data. </td>
                            {{--<td><a class="stat font-green" href="{{url('cache/clear-cms')}}"><span class="btn btn-danger btn-block btn-clear-cache">Clear all CMS cache</span></a> </td>--}}
                            <td><button class="btn btn-danger btn-block btn-clear-cache" onclick="return cache_clear('clear-cms');"> Clear all CMS cache </button></td>
                        </tr>
                        <tr>
                            <td> Clear compiled views to make views up to date. </td>
                            {{--<td><a class="stat font-green" href="{{url('cache/clear-view')}}"><span class="btn btn-warning btn-block btn-clear-cache">Refresh compiled views</span></a> </td>--}}
                            <td><button class="btn btn-warning btn-block btn-clear-cache" onclick="return cache_clear('clear-view');"> Refresh compiled views </button></td>
                        </tr>
                        <tr>
                            <td> You might need to refresh the config caching when you change something on production environment. </td>
                            {{--<td><a class="stat font-green" href="{{url('cache/clear-config')}}"><span class="btn green-meadow btn-block btn-clear-cache">Clear config cache</span></a> </td>--}}
                            <td><button class="btn green-meadow btn-block btn-clear-cache" onclick="return cache_clear('clear-config');"> Clear config cache </button></td>
                        </tr>
                        <tr>
                            <td> Clear cache routing. </td>
                            {{--<td><a class="stat font-green" href="{{url('cache/clear-route')}}"><span class="btn green-meadow btn-block btn-clear-cache">Clear route cache</span></a> </td>--}}
                            <td><button class="btn green-meadow btn-block btn-clear-cache" onclick="return cache_clear('clear-route');"> Clear route cache </button></td>
                        </tr>
                        <?php /* ?>
                        <tr>
                            <td> Clear debug cache. </td>
                            {{--<td><a class="stat font-green" href="{{url('cache/clear-route')}}"><span class="btn green-meadow btn-block btn-clear-cache">Clear route cache</span></a> </td>--}}
                            <td><button class="btn green-meadow btn-block btn-clear-cache" onclick="return cache_clear('clear-debug');"> Clear debug cache </button></td>
                        </tr>

                        <tr>
                            <td> Clear system log files </td>
                            {{--<td><a class="stat font-green" href="{{url('cache/clear-log')}}"><span class="btn green-meadow btn-block btn-clear-cache">Clear log</span></a> </td>--}}
                            <td><button class="btn green-meadow btn-block btn-clear-cache" onclick="return cache_clear('clear-log');"> Clear log </button></td>
                        </tr>
                        <?php */ ?>
                        <tr>
                            <td> Optimize Clear </td>
                            {{--<td><a class="stat font-green" href="{{url('cache/clear-optimize')}}"><span class="btn green-meadow btn-block btn-clear-cache">Clear Optimize</span></a> </td>--}}
                            <td><button class="btn green-meadow btn-block btn-clear-cache" onclick="return cache_clear('clear-optimize');"> Clear Optimize </button></td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <!-- END EXAMPLE TABLE PORTLET-->
        </div>
    </div>
    @endsection

 @section('script')
        <!-- BEGIN PAGE LEVEL PLUGINS -->
    <script src="{{url(RESOURCES_BACK_ASSETS.'/global/scripts/datatable.js')}}" type="text/javascript"></script>
    <script src="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/datatables/datatables.min.js')}}" type="text/javascript"></script>
    <script src="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/datatables/plugins/bootstrap/datatables.bootstrap.js')}}"type="text/javascript"></script>
    <script src="{{url('resources/views/backend/cache/ajax.js')}}" type="text/javascript"></script>
@endsection
