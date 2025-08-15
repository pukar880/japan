@extends('backend.template.main_template')
@section('site_title')<title>{{ $title ?? config('app.name') }}</title>@endsection
@section('css')
        <!-- BEGIN PAGE LEVEL PLUGINS -->
<link href="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/datatables/datatables.min.css')}}" rel="stylesheet" type="text/css"/>
<link href="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/datatables/plugins/bootstrap/datatables.bootstrap.css')}}" rel="stylesheet"
      type="text/css"/>
@include('backend.vehicle_info.datatable_custom_style')
<!-- END PAGE LEVEL PLUGINS -->
@endsection

@section('left-button')
    @if(isset(Auth::user()->id)?in_array(Auth::user()->role_id,[1,2,6,5]):'')
    <div class="table-toolbar">
        <div class="row">
            <div class="col-md-6">
                <div class="btn-group">
                    <a href="{{ url(ADMIN.'/vehicle_info/add') }}" class="btn green btn-sm btn-outline sbold">
                        <i class="icon-plus"></i> Add New </a>
                </div>
            </div>
        </div>
    </div>
    @endif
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
                        <i class="icon-list font-dark"></i>
                        <span class="caption-subject bold uppercase"> {{$title ?? '' }}</span>
                    </div>
                    <div class="tools">
                        <a href="javascript:;" class="reload" id="btnRefresh" data-original-title="" title=""> </a>
                    </div>
                    @if(isset(Auth::user()->id)?in_array(Auth::user()->role_id,[1,2,6]):'')
                    <div class="actions pull-right">
                        <a href="javascript:void(0)" onclick="deleteRows()" class="btn btn-default btn-sm btn-circle delete_option" style="display: none;"><i class="fa fa-trash"></i> Delete</a>
                    </div>
                     @endif
                </div>
                {!! Form::open(['class'=>'form-horizontal','id'=>'vehicle_info_list','method'=>'post']) !!}
                <div class="portlet-body">
                    <table class="table table-striped table-bordered table-hover table-checkable order-column" id="data-table">
                        <thead>
                        <tr>
                            <th style="display: none;"> Display Order</th>
                            <th class="table-checkbox" style="width: 1px;">
                                @if(isset(Auth::user()->id)?in_array(Auth::user()->role_id,[1,2,6,5]):'')
                                <input type="checkbox" class="group-checkable" data-set="#data-table .checkboxes"/>
                                 @endif
                            </th>
                            <th> Supplier</th>
                            <th> Chauffeur</th>
                            <th> Car Model</th>
                            <th> Fleet</th>
                            <th> Make</th>
                            <th> Model</th>
                            <th> Color</th>
                            <th> Luggage Type</th>
                            <th> Child Seat</th>
                            <th> Disable</th>
                            <th> Engine Size</th>
                            <th> Vehicle Age</th>
                            <th> Date of Registration</th>
                            <th> Registration No.(Plate No.)</th>
                            <th> Year of manufacture</th>
                            <th> Status</th>
                            <th style="width: 90px;"> Shorting
                                @if(isset(Auth::user()->id)?in_array(Auth::user()->role_id,[1,2,6,5]):'')
                                <input type="submit" name="btn_submit" value="Save" class="btn btn-transparent dark btn-outline btn-circle btn-sm active">
                                @endif
                            </th>
                            <th style="width: 45px;"> Action</th>
                        </tr>
                        </thead>

                        <tbody>
                        @if(isset($vehicle_info) && !empty($vehicle_info))
                            @foreach($vehicle_info as $val)
                                <tr id="tr_{{ $val->id }}">
                                    <td style="display: none;"> {{$val->display_order ?? '' }} </td>
                                    <td>
                                        @if(isset(Auth::user()->id)?in_array(Auth::user()->role_id,[1,2,6,5]):'')
                                        <input type="checkbox" name="row_sel[]" class="checkboxes row_sel" value="{{ $val->id }}" id="row_sel_{{ $val->id }}"/>
                                        @endif
                                    </td>
                                    <td> {{$val->supplier_name ?? '' }} </td>
                                    <td> {{$val->driver_name ?? '' }} </td>
                                    <td> {{$val->vehicle_type ?? '' }} </td>
                                    <td>
                                        @if(isset(Auth::user()->id)?in_array(Auth::user()->role_id,[1,2,6,5]):'')
                                        <a href="{{ url(ADMIN.'/vehicle_info/edit/'.$val->id) }}">{{$val->title ?? '' }}</a>
                                        @else
                                            {{$val->title ?? '' }}
                                        @endif
                                    </td>
                                    <td> {{$val->manufacturer ?? '' }} </td>
                                    <td> {{$val->model ?? '' }} </td>
                                    <td> {{$val->colour ?? '' }} </td>
                                    <td> {{$val->luggage_type ?? '' }} </td>
                                    <td> {{$val->child_seat ?? '' }} </td>
                                    <td> {{$val->disable ?? '' }} </td>
                                    <td> {{$val->engine_size ?? '' }} </td>
                                    <td> {{$val->vehicle_age ?? '' }} </td>
                                    <td> 
                                    @if($val->date_of_registration != '0000-00-00' && $val->date_of_registration != null && $val->date_of_registration != '')
                                        {{$val->date_of_registration ?? '' }} 
                                    @endif                                    
                                    </td>
                                    <td> {{$val->registration_no ?? '' }} </td>
                                    <td> {{$val->year_of_manufacture ?? '' }} </td>
                                    <td>
                                        <span id="status_place_{{$val->id}}">
                                            @if(isset(Auth::user()->id)?in_array(Auth::user()->role_id,[1,2,6,5]):'')
                                            @if(isset($val->status) && $val->status==1)
                                            <a class="stat font-green" href="#confirmStatus" data-status="0"
                                               data-ids="{{ $val->id }}"
                                               data-user="{{ $val->title ?? '' }}" data-rel="status"
                                               data-toggle="modal"
                                               data-title="Status"
                                               data-message='Are you sure you want to change status for this Product type ?'><span class="label label-sm label-success">Publish</span></a>
                                        @else
                                            <a class="stat font-red-thunderbird" href="#confirmStatus"
                                               data-status="1"
                                               data-ids="{{ $val->id }}"
                                               data-user="{{ $val->title ?? '' }}" data-rel="status"
                                               data-toggle="modal"
                                               data-title="Status"
                                               data-message='Are you sure you want to change status for this Product type ?'><span class="label label-sm label-danger">Unpublish</span></a>
                                        @endif
                                            @else
                                                    @if(isset($val->status) && $val->status==1)
                                                    <span class="label label-sm label-success">Publish</span>
                                                    @else
                                                    <span class="label label-sm label-danger">Unpublish</span>
                                                    @endif
                                                @endif
                                        </span>
                                    </td>
                                    <td>
                                        @if(isset(Auth::user()->id)?in_array(Auth::user()->role_id,[1,2,6,5]):'')
                                        <input type="number" name="display_order[{{ $val->id }}]" id="display_order_{{ $val->id }}" class="form-control display_order_size" value="{{ $val->display_order ?? '' }}">
                                        @else
                                            {{ $val->display_order ?? '' }}
                                        @endif
                                    </td>
                                    <td>
                                        @if(isset(Auth::user()->id)?in_array(Auth::user()->role_id,[1,2,6,5]):'')
                                        <div class="btn-group pull-right">
                                            <button class="btn green  btn-outline dropdown-toggle"
                                                    data-toggle="dropdown">
                                                Actions
                                                <i class="fa fa-angle-down"></i>
                                            </button>
                                            <ul class="dropdown-menu pull-right">

                                                <li>
                                                    <a href="{{ url(ADMIN.'/vehicle_info/edit/'.$val->id) }}">
                                                        <i class="fa fa-edit"></i> Edit </a>
                                                </li>
                                                @if(isset(Auth::user()->id)?in_array(Auth::user()->role_id,[1,2,6]):'')
                                                <li><a href="#confirmDelete" data-ids="{{ $val->id }}"
                                                       data-user="{{ $val->title ?? '' }}" data-rel="delete"
                                                       data-toggle="modal"
                                                       data-title="Delete {{$val->title ?? '' }}"
                                                       data-message='Are you sure you want to delete this row ?'>
                                                        <i class="fa fa-trash"></i> Delete </a>
                                                </li>
                                                @endif
                                            </ul>
                                        </div>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        @endif
                        </tbody>
                    </table>
                    @include('backend.vehicle_info.record_info_display')
                    @include('backend.vehicle_info.pagination')
                </div>
                {!! Form::close() !!}
            </div>
            <!-- END EXAMPLE TABLE PORTLET-->
        </div>
    </div>
    @include('backend.vehicle_info.warning_modal')
    @include('backend.vehicle_info.ajax_confirm_delete_checkbox_modal')

    @include('backend.vehicle_info.ajax_confirm_delete_modal')
    @include('backend.vehicle_info.ajax_confirm_status_change_modal')

    @endsection

    @section('script')
            <!-- BEGIN PAGE LEVEL PLUGINS -->
    <script src="{{url(RESOURCES_BACK_ASSETS.'/global/scripts/datatable.js')}}" type="text/javascript"></script>
    <script src="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/datatables/datatables.min.js')}}" type="text/javascript"></script>
    <script src="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/datatables/plugins/bootstrap/datatables.bootstrap.js')}}"
            type="text/javascript"></script>
    <!-- END PAGE LEVEL PLUGINS -->
    <script src="{{url('resources/views/backend/vehicle_info/ajax.js')}}" type="text/javascript"></script>
    <!-- BEGIN PAGE LEVEL SCRIPTS -->
    <script src="{{url(RESOURCES_BACK_ASSETS.'/pages/scripts/table-datatables-fixedheader.min.js')}}" type="text/javascript"></script>
    <!-- END PAGE LEVEL SCRIPTS -->
    @include('backend.vehicle_info.table-datatables-managed-min-js')
    <script>
        $("#btnRefresh").click(function() {
//            $('#data-table').DataTable().ajax.reload();
//            $(".portlet-body").load(location.href + " .portlet-body", "");
            location.reload();
            toastr.success('Reloaded', '', positionsClass);
        });


        function warning_modal_show(message) {
            $('.warning_title').html('Warning!');
            $('.warning_desc').html(message);
            $('#warning_modal').modal('show');
        }

        $(document).ready(function () {
            let html = '<select name="paginate" id="mypaginate" class="form-control input-sm input-xsmall input-inline" onchange="return optioncheck(this.value);">';
            @if(isset($page_limit) && !empty($page_limit))
                    @foreach($page_limit as $val)
                    html += '<option value="{{$val->limit_no}}" @if(isset($limit) && $limit==$val->limit_no) selected @endif>{{$val->limit_no}}</option>';
            @endforeach
                    @endif
                    html += '</select><span class="selectedItemsNumber btn btn-transparent dark btn-outline btn-sm active" style="display: none;"></span>';
            $('.dataTables_length').replaceWith(html);
        });
        function optioncheck(val) {
            location.href = js_base_url + "/vehicle_info/list?limit=" + val;
        }

        $(".row_sel").change(function () {
            if($('.row_sel:checked').length > 0){
                $('.selectedItemsNumber').show();
                $('.selectedItemsNumber').html($('.row_sel:checked').length + ' rows selected');
                $('.delete_option').show();
            }else {
                $('.selectedItemsNumber').hide();
                $('.delete_option').hide();
            }
        });

        var selected_row = [];
        function deleteRows() {
            selected_row = [];
//    alert($('.row_sel:checked').length);
            if ($('.row_sel:checked').length == 0) {
                $('#checkRow').modal('show');
                warning_modal_show('Please select anyone to process...');
            }
            else {
                $('input.row_sel:checkbox:checked').each(function () {
                    selected_row.push($(this).val());
                });
//                console.log(selected_row);
//                return false;
                $('#deleteMessageBox').modal('show');
            }
        }

        $(function () {
            <!-- Form confirm (yes/ok) handler, submits form -->
            $('#deleteMessageBox').find('.modal-footer #confirm_yes').on('click', function () {
                $.ajax({
                    type: "POST",
                    url: js_base_url + "/vehicle_info/delete_selected",
                    headers: {
                        'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {'selected_row': selected_row},

                    success: function (response) {
                        var obj = JSON.parse(response);
                        $("#deleteMessageBox").modal("hide");
                        for (var i=0; i<obj.length; i++) {
//                            alert(response[i]);
                            $('#tr_' + obj[i]).fadeOut(300, 0, function () {
                                $(this).remove();
                            });
                        }
                        toastr.success('Selected vechile info has been successfully deleted.', '', positionsClass);
                    }
                });
            });
        });
    </script>
@endsection
