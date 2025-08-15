@extends('backend.template.main_template')
@section('site_title')<title>{{ $title ?? config('app.name') }}</title>@endsection
@section('css')
        <!-- BEGIN PAGE LEVEL PLUGINS -->
<link href="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/datatables/datatables.min.css')}}" rel="stylesheet"
      type="text/css"/>
<link href="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/datatables/plugins/bootstrap/datatables.bootstrap.css')}}"
      rel="stylesheet"
      type="text/css"/>
<style>
    .portlet-body {
        width: 370px;
    }
</style>
<!-- END PAGE LEVEL PLUGINS -->
@endsection
@section('content')
    @include('backend.flash_message.flash_message')
    <div class="row">
        <div class="col-md-6">
                {!! Form::open(['url'=>ADMIN.'/default_limit/edit','class'=>'form-horizontal','id'=>'page_limit_default','role'=>'form','method'=>'post']) !!}
                <div class="row">
                    <!-- /.col-md-6 -->
                    <div class="col-md-4">
                        <div class="input-group">
                            <span class="input-group-btn">
                                <button class="btn blue" type="button">Current Page Limit Display </button>
                            </span>
                            <select name="limit_no" id="limit_no" class="form-control input-small" required>
                                @if(isset($page_limit) && !empty($page_limit))
                                    @foreach($page_limit as $val)
                                <option value="{{$val->limit_no}}" @if(isset($page_limit_default) && $page_limit_default==$val->limit_no) selected @endif>{{$val->limit_no ?? ''}}</option>
                                    @endforeach
                                @endif
                            </select>
                            <span class="input-group-btn">
                                <input type="submit" name="btn_submit" class="btn green" value="Change">
                            </span>
                        </div>
                        <!-- /input-group -->
                    </div>
                    <!-- /.col-md-6 -->
                </div>
                <!-- /.row -->
            {!! Form::close() !!}
        </div>
        <div class="col-md-6">
                {!! Form::open(['url'=>ADMIN.'/notification/edit','class'=>'form-horizontal','id'=>'page_limit_default','role'=>'form','method'=>'post']) !!}
                <div class="row">
                    <!-- /.col-md-6 -->
                    <div class="col-md-4">
                        <div class="input-group">
                            <span class="input-group-btn">
                                <button class="btn blue" type="button">Current Notification Display </button>
                            </span>
                            <?php
                            $toastr_notification_position = array(
                                    'toast-top-right'=>'Top Right',
                                    'toast-bottom-right'=>'Bottom Right',
                                    'toast-bottom-left'=>'Bottom Left',
                                    'toast-top-left'=>'Top Left',
                                    'toast-top-full-width'=>'Top Full Width',
                                    'toast-bottom-full-width'=>'Bottom Full Width',
                                    'toast-top-center'=>'Top Center',
                                    'toast-bottom-center'=>'Bottom Center'
                            )
                                ?>
                            <select name="position" id="position" class="form-control input-medium" required>
                                @if(isset($toastr_notification_position) && !empty($toastr_notification_position))
                                    @foreach($toastr_notification_position as $key=>$val)
                                <option value="{{$key}}" data-display="{{$val}}" @if(isset($toastr_notification_default) && $toastr_notification_default==$key) selected @endif>{{$val}}</option>
                                    @endforeach
                                @endif
                            </select>
                            <span class="input-group-btn">
                                <input type="submit" name="btn_submit" class="btn green" value="Change">
                            </span>
                        </div>
                        <!-- /input-group -->
                    </div>
                    <!-- /.col-md-6 -->
                </div>
                <!-- /.row -->
            {!! Form::close() !!}
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <!-- BEGIN EXAMPLE TABLE PORTLET-->
            <div class="portlet light bordered">
                <div class="portlet-title">
                    <div class="caption font-dark">
                        <i class="icon-list font-dark"></i>
                        <span class="caption-subject bold uppercase"> {{$title ?? '' }}</span>
                    </div>
                    <div class="tools">
                        <a href="javascript:;" class="reload" id="btnRefresh" data-original-title="" title=""> </a>
                    </div>
                    <div class="actions pull-right">
                        <a class="btn btn-transparent dark btn-outline btn-circle btn-sm active"
                           href="{{ URL::previous() }}"><i class="icon-action-undo"></i> Back </a>
                    </div>
                </div>
                {!! Form::open(['url'=>ADMIN.'/page_limit/shorting','class'=>'form-horizontal','id'=>'page_limit_shorting','method'=>'post']) !!}
                <div class="portlet-body">
                    <div class="table-toolbar">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="btn-group">
                                    <a href="{{ url(ADMIN.'/page_limit/add') }}"
                                       class="btn green btn-sm btn-outline sbold">
                                        <i class="icon-plus"></i> Add New </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <table class="table table-striped table-bordered table-hover table-checkable order-column"
                           id="data-table">
                        <thead>
                        <tr><th style="display: none;"> &nbsp;</th>
                            <th> Limit No <input type="submit" name="btn_submit" value="Save" class="btn btn-transparent dark btn-outline btn-circle btn-sm active"></th>
                            <th style="width: 45px;"> Action</th>
                        </tr>
                        </thead>

                        <tbody>
                        @if(isset($page_limit) && !empty($page_limit))
                            @foreach($page_limit as $val)
                                <tr id="tr_{{ $val->id }}">
                                    <td style="display: none;"> {{$val->limit_no ?? '' }} </td>
                                    <td>
                                        <input type="number" name="limit_no[{{ $val->id }}]" id="limit_no_{{ $val->id }}" class="form-control limit_no_size" value="{{ $val->limit_no ?? '' }}">
                                    </td>

                                    <td>
                                        <div class="btn-group pull-right">
                                            <button class="btn green  btn-outline dropdown-toggle"
                                                    data-toggle="dropdown">
                                                Actions
                                                <i class="fa fa-angle-down"></i>
                                            </button>
                                            <ul class="dropdown-menu pull-right">

                                                <li>
                                                    <a href="{{ url(ADMIN.'/page_limit/edit/'.$val->id) }}">
                                                        <i class="fa fa-edit"></i> Edit </a>
                                                </li>
                                                <li><a href="#confirmDeletePageLimit" data-ids="{{ $val->id }}"
                                                       data-user="{{ $val->limit_no ?? '' }}" data-rel="delete"
                                                       data-toggle="modal"
                                                       data-title="Delete {{$val->limit_no ?? '' }}"
                                                       data-message='Are you sure you want to delete this row ?'>
                                                        <i class="fa fa-trash"></i> Delete </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        @endif
                        </tbody>
                    </table>
                </div>
                {!! Form::close() !!}
            </div>
            <!-- END EXAMPLE TABLE PORTLET-->
        </div>
    </div>

    @include('backend.page_limit.ajax_confirm_delete_modal')

    @endsection

    @section('script')
            <!-- BEGIN PAGE LEVEL PLUGINS -->
    <script src="{{url(RESOURCES_BACK_ASSETS.'/global/scripts/datatable.js')}}" type="text/javascript"></script>
    <script src="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/datatables/datatables.min.js')}}"
            type="text/javascript"></script>
    <script src="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/datatables/plugins/bootstrap/datatables.bootstrap.js')}}"
            type="text/javascript"></script>
    <!-- END PAGE LEVEL PLUGINS -->
    <!-- BEGIN PAGE LEVEL SCRIPTS -->
    <script src="{{url(RESOURCES_BACK_ASSETS.'/pages/scripts/table-datatables-fixedheader.min.js')}}"
            type="text/javascript"></script>
    <!-- END PAGE LEVEL SCRIPTS -->
    <script src="{{url('resources/views/backend/page_limit/ajax.js')}}" type="text/javascript"></script>
    <script>
        $("#btnRefresh").click(function () {
//            $('#data-table').DataTable().ajax.reload();
            location.reload();
            toastr.success('Reloaded', '', positionsClass);
        });
        $(document).ready(function () {
            var table;
            var e = $("#data-table"), a = 0;
            App.getViewPort().width < App.getResponsiveBreakpoint("md") ? $(".page-header").hasClass("page-header-fixed-mobile") && (a = $(".page-header").outerHeight(!0)) : $(".page-header").hasClass("navbar-fixed-top") && (a = $(".page-header").outerHeight(!0));

            table = $('#data-table').DataTable({
                fixedHeader: {header: !0, footer: !0, headerOffset: a},
                order: [[0, "asc"]],
                aLengthMenu: [[30, 40, 50, 60, 100000000], [30, 40, 50, 60, "All"]],
                iDisplayLength: 30,
                orderClasses: false,
                columnDefs: [
                    {targets: [1,2], orderable: false}
                ],
                language: {
                    aria: {
                        sortAscending: ": activate to sort column ascending",
                        sortDescending: ": activate to sort column descending"
                    },
                    emptyTable: "No data available in table",
                    info: "Showing _START_ to _END_ of _TOTAL_ records",
                    infoEmpty: "No entries found",
                    infoFiltered: "(filtered1 from _MAX_ total records)",
                    lengthMenu: "_MENU_ records",
                    search: "Search:",
                    zeroRecords: "No matching records found",
                    {{--processing: "<img src='{{URL::to('assets/global/img/loading-spinner-blue.gif')}}' />"--}}
                }
            });
        });


        $("#position").change(function () {
            toastr.clear();
            var position = $('#position').val();
            toastr.options = {
                "debug": false,
                "autoDismiss":true,
                "positionClass": position,
                "onclick": null,
                "fadeIn": 300,
                "fadeOut": 100,
                "timeOut": 3000,
                "extendedTimeOut": 1000
            };
            var position_title = $('#position option:selected').data('display');
            toastr.success('Sample : '+position_title,'Notification Position Display');
        });

    </script>
@endsection
