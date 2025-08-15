@extends('backend.template.main_template')
@section('site_title')<title>{{ $title ?? config('app.name') }}</title>@endsection
@section('css')
        <!-- BEGIN PAGE LEVEL PLUGINS -->
<link href="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/datatables/datatables.min.css')}}" rel="stylesheet" type="text/css"/>
<link href="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/datatables/plugins/bootstrap/datatables.bootstrap.css')}}" rel="stylesheet"
      type="text/css"/>
<!-- END PAGE LEVEL PLUGINS -->
@endsection
@section('content')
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
                            <a class="btn btn-transparent dark btn-outline btn-circle btn-sm active" href="{{ URL::previous() }}"><i class="icon-action-undo"></i> Back </a>
                        </div>
                </div>
                {!! Form::open(['class'=>'form-horizontal','id'=>'roles_list','method'=>'post']) !!}
                <div class="portlet-body">
                    {{--<div class="table-toolbar">--}}
                        {{--<div class="row">--}}
                            {{--<div class="col-md-6">--}}
                                {{--<div class="btn-group">--}}
                                    {{--<a href="{{ url(ADMIN.'/roles/add') }}" class="btn green btn-sm btn-outline sbold">--}}
                                        {{--<i class="icon-plus"></i> Add New </a>--}}
                                {{--</div>--}}
                            {{--</div>--}}
                        {{--</div>--}}
                    {{--</div>--}}
                    <hr>
                    <table class="table table-striped table-bordered table-hover table-checkable order-column" id="data-table">
                        <thead>
                        <tr>
                            <th style="display: none;"> Display Order</th>
                            <th> Title</th>
                            <th> Status</th>
                            <th style="width: 90px;"> Shorting <input type="submit" name="btn_submit" value="Save" class="btn btn-transparent dark btn-outline btn-circle btn-sm active"></th>
                            <th style="width: 45px;"> Action</th>
                        </tr>
                        </thead>

                        <tbody>
                        @if(isset($roles) && !empty($roles))
                            @foreach($roles as $val)
                                <tr id="tr_{{ $val->id }}">
                                    <td style="display: none;"> {{$val->display_order ?? '' }} </td>
                                    <td> {{$val->title ?? '' }} </td>
                                    <td><span id="status_place_{{$val->id}}">
                                            @if(isset($val->status) && $val->status==1)
                                            <a class="stat font-green" href="#confirmStatus" data-status="0"
                                               data-ids="{{ $val->id }}"
                                               data-user="{{ $val->title ?? '' }}" data-rel="status"
                                               data-toggle="modal"
                                               data-title="Status"
                                               data-message='Are you sure you want to change status for this Roles ?'><span class="label label-sm label-success">Publish</span></a>
                                        @else
                                            <a class="stat font-red-thunderbird" href="#confirmStatus"
                                               data-status="1"
                                               data-ids="{{ $val->id }}"
                                               data-user="{{ $val->title ?? '' }}" data-rel="status"
                                               data-toggle="modal"
                                               data-title="Status"
                                               data-message='Are you sure you want to change status for this Roles ?'><span class="label label-sm label-danger">Unpublish</span></a>
                                        @endif
                                        </span>
                                    </td>
                                    <td><input type="number" name="display_order[{{ $val->id }}]" id="display_order_{{ $val->id }}" class="form-control display_order_size" value="{{ $val->display_order ?? '' }}"></td>
                                    <td>
                                        <div class="btn-group pull-right">
                                            <button class="btn green  btn-outline dropdown-toggle"
                                                    data-toggle="dropdown">
                                                Actions
                                                <i class="fa fa-angle-down"></i>
                                            </button>
                                            <ul class="dropdown-menu pull-right">

                                                <li>
                                                    <a href="{{ url(ADMIN.'/roles/edit/'.$val->id) }}">
                                                        <i class="fa fa-edit"></i> Edit </a>
                                                </li>
                                                {{--<li><a href="#confirmDelete" data-ids="{{ $val->id }}"--}}
                                                       {{--data-user="{{ $val->title ?? '' }}" data-rel="delete"--}}
                                                       {{--data-toggle="modal"--}}
                                                       {{--data-title="Delete {{$val->title ?? '' }}"--}}
                                                       {{--data-message='Are you sure you want to delete this row ?'>--}}
                                                        {{--<i class="fa fa-trash"></i> Delete </a>--}}
                                                {{--</li>--}}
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

    @include('backend.roles.ajax_confirm_delete_modal')
    @include('backend.roles.ajax_confirm_status_change_modal')

    @endsection

    @section('script')
            <!-- BEGIN PAGE LEVEL PLUGINS -->
    <script src="{{url(RESOURCES_BACK_ASSETS.'/global/scripts/datatable.js')}}" type="text/javascript"></script>
    <script src="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/datatables/datatables.min.js')}}" type="text/javascript"></script>
    <script src="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/datatables/plugins/bootstrap/datatables.bootstrap.js')}}"
            type="text/javascript"></script>
    <!-- END PAGE LEVEL PLUGINS -->
    <!-- BEGIN PAGE LEVEL SCRIPTS -->
    <script src="{{url(RESOURCES_BACK_ASSETS.'/pages/scripts/table-datatables-fixedheader.min.js')}}" type="text/javascript"></script>
    <!-- END PAGE LEVEL SCRIPTS -->
    <script src="{{url('resources/views/backend/roles/ajax.js')}}" type="text/javascript"></script>
    <script>
        $("#btnRefresh").click(function() {
//            $('#data-table').DataTable().ajax.reload();
            location.reload();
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
                    {targets: [3,4], orderable: false}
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


    </script>
@endsection
