@extends('backend.template.main_template')
@section('site_title')<title>{{ $title ?? config('app.name') }}</title>@endsection
@section('css')
        <!-- BEGIN PAGE LEVEL PLUGINS -->
<link href="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/datatables/datatables.min.css')}}" rel="stylesheet" type="text/css"/>
<link href="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/datatables/plugins/bootstrap/datatables.bootstrap.css')}}" rel="stylesheet"
      type="text/css"/>
@include('backend.booking.location.datatable_custom_style')
<!-- END PAGE LEVEL PLUGINS -->
@endsection

@section('left-button')
    <div class="table-toolbar">
        <div class="row">
            <div class="col-md-6">
                <div class="btn-group">
                    &nbsp;
                </div>
            </div>
        </div>
    </div>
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
                        <span class="caption-subject bold uppercase"> {{$title ?? '' }} (PAX : {{ $bookingSel->c_first_name ?? '' }} {{ $bookingSel->c_last_name ?? '' }})</span>
                    </div>
                    <div class="tools">
                        <a href="javascript:;" class="reload" id="btnRefresh" data-original-title="" title=""> </a>
                    </div>
                    <div class="actions pull-right">
                        <?php /* ?>
                        <a href="javascript:void(0)" onclick="deleteRows()" class="btn btn-default btn-sm btn-circle delete_option" style="display: none;"><i class="fa fa-trash"></i> Delete</a>
                        <?php */ ?>
                    </div>
                </div>

                {!! Form::open(['class'=>'form-horizontal','id'=>'location_list','method'=>'post']) !!}
                <div class="portlet-body">
                    <table class="table table-striped table-bordered table-hover table-checkable order-column" id="data-table">
                        <thead>
                        <tr>
                            <th> ID#</th>
                            <?php /* ?>
                            <th class="table-checkbox" style="width: 1px;">
                                <input type="checkbox" class="group-checkable" data-set="#data-table .checkboxes"/>
                            </th>
                            <?php */ ?>
                            <th> Chauffeur</th>
                            <th> PAX Name</th>
                            <th> Chauffeur Process Status</th>
                            <th> IP Address</th>
                            <th> Country Name</th>
                            <th> Country Code</th>
                            <th> Region Code</th>
                            <th> Region Name</th>
                            <th> City Name</th>
                            <th> Zip Code</th>
                            <th> Latitude</th>
                            <th> Longitude</th>
                            <th style="min-width: 300px;"> MAP</th>
                            <th> Area Code</th>
                            <th> Agent Platform</th>
                            <th> Agent Platform Version</th>
                            <th> Agent Browser</th>
                            <th> Agent Browser Version</th>
                            <th> Agent Device</th>
                            <th> Status Changed Datetime</th>
                            <?php /* ?>
                            <th style="width: 45px;"> Action</th>
                            <?php */ ?>
                        </tr>
                        </thead>

                        <tbody>
                        @if(isset($location) && !empty($location))
                            @foreach($location as $val)
                                <?php
                                    $driverSel= \App\Libraries\Globallibrary::getUserSel($val->user_id);
                                    $bookingSel= \App\Libraries\Globallibrary::bookingSel($val->booking_id);
                                    $driverProcessStatusSel= \App\Libraries\Globallibrary::driverProcessStatusSel($val->driver_process_status_id);
                                ?>
                                <tr id="tr_{{ $val->id }}">
                                    <td> {{$val->id ?? '' }} </td>
                                    <?php /* ?>
                                    <td><input type="checkbox" name="row_sel[]" class="checkboxes row_sel" value="{{ $val->id }}" id="row_sel_{{ $val->id }}"/></td>
                                    <?php */ ?>
                                    <td> {{$driverSel->name ?? '' }}</td>
                                    <td> {{$bookingSel->c_first_name ?? '' }} {{$bookingSel->c_last_name ?? '' }}</td>
                                    <td> {{$driverProcessStatusSel->title ?? '' }}</td>
                                    <td> {{$val->ip_address ?? '' }}</td>
                                    <td> {{$val->country_name ?? '' }}</td>
                                    <td> {{$val->country_code ?? '' }}</td>
                                    <td> {{$val->region_code ?? '' }}</td>
                                    <td> {{$val->region_name ?? '' }}</td>
                                    <td> {{$val->city_name ?? '' }}</td>
                                    <td> {{$val->zipcode ?? '' }}</td>
                                    <td> {{$val->latitude ?? '' }}</td>
                                    <td> {{$val->longitude ?? '' }}</td>
                                    <td><iframe width="100%" height="210px;" src="https://maps.google.com/maps?q={{$val->latitude ?? '' }},{{$val->longitude ?? '' }}&output=embed"></iframe></td>
                                    <td> {{$val->area_code ?? '' }}</td>
                                    <td> {{$val->agent_platform ?? '' }}</td>
                                    <td> {{$val->agent_platform_version ?? '' }}</td>
                                    <td> {{$val->agent_browser ?? '' }}</td>
                                    <td> {{$val->agent_browser_version ?? '' }}</td>
                                    <td> {{$val->agent_device ?? '' }}</td>
                                    <td> {{$val->status_changed_datetime ?? '' }}</td>
                                    <?php /* ?>
                                    <td>
                                        <div class="btn-group pull-right">
                                            <button class="btn green  btn-outline dropdown-toggle"
                                                    data-toggle="dropdown">
                                                Actions
                                                <i class="fa fa-angle-down"></i>
                                            </button>
                                            <ul class="dropdown-menu pull-right">

                                                <li>
                                                    <a href="{{ url(ADMIN.'/booking/location/detail/'.$val->id) }}">
                                                        <i class="fa fa-eye"></i> View </a>
                                                </li>
                                                <li><a href="#confirmDelete" data-ids="{{ $val->id }}"
                                                       data-user="Location Track" data-rel="delete"
                                                       data-toggle="modal"
                                                       data-title="Delete Location Track"
                                                       data-message='Are you sure you want to delete this row ?'>
                                                        <i class="fa fa-trash"></i> Delete </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </td>
                                    <?php */ ?>
                                </tr>

                                

                            @endforeach
                        @endif

                        

                        </tbody>

                    </table>
                    @include('backend.booking.location.record_info_display')
                    @include('backend.booking.location.pagination')
                </div>
                {!! Form::close() !!}

            </div>
            
            <!-- END EXAMPLE TABLE PORTLET-->
        </div>
    </div>
    
    @include('backend.booking.location.warning_modal')
    @include('backend.booking.location.ajax_confirm_delete_checkbox_modal')
    @include('backend.booking.location.ajax_confirm_delete_modal')

    @endsection

    @section('script')
            <!-- BEGIN PAGE LEVEL PLUGINS -->
    <script src="{{url(RESOURCES_BACK_ASSETS.'/global/scripts/datatable.js')}}" type="text/javascript"></script>
    <script src="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/datatables/datatables.min.js')}}" type="text/javascript"></script>
    <script src="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/datatables/plugins/bootstrap/datatables.bootstrap.js')}}"
            type="text/javascript"></script>
    <!-- END PAGE LEVEL PLUGINS -->
    <script src="{{url('resources/views/backend/booking/location/ajax.js')}}" type="text/javascript"></script>
    <!-- BEGIN PAGE LEVEL SCRIPTS -->
    <script src="{{url(RESOURCES_BACK_ASSETS.'/pages/scripts/table-datatables-fixedheader.min.js')}}" type="text/javascript"></script>
    <!-- END PAGE LEVEL SCRIPTS -->

    

    @include('backend.booking.location.table-datatables-managed-min-js')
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
        function optioncheck(booking_id,val) {
            location.href = js_base_url + "/booking/location/list/"+booking_id+"?limit=" + val;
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
            if ($('.row_sel:checked').length == 0) {
                $('#checkRow').modal('show');
                warning_modal_show('Please select anyone to process...');
            }
            else {
                $('input.row_sel:checkbox:checked').each(function () {
                    selected_row.push($(this).val());
                });
                $('#deleteMessageBox').modal('show');
            }
        }

        $(function () {            
            $('#deleteMessageBox').find('.modal-footer #confirm_yes').on('click', function () {
                $.ajax({
                    type: "POST",
                    url: js_base_url + "/booking/location/delete_selected",
                    headers: {
                        'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {'selected_row': selected_row},

                    success: function (response) {
                        var obj = JSON.parse(response);
                        $("#deleteMessageBox").modal("hide");
                        for (var i=0; i<obj.length; i++) {
                            $('#tr_' + obj[i]).fadeOut(300, 0, function () {
                                $(this).remove();
                            });
                        }
                        toastr.success('Selected location has been successfully deleted.', '', positionsClass);
                    }
                });
            });
        });

    </script>
@endsection
