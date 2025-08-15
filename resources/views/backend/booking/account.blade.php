<?php
use App\Models\Booking;
$bookingObj = new Booking();

use App\Libraries\Globallibrary;
$globalObj = new Globallibrary();
?>
@extends('backend.template.main_template')
@section('site_title')<title>{{ $title ?? config('app.name') }}</title>@endsection
@section('css')
        <!-- BEGIN PAGE LEVEL PLUGINS -->
<link href="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/datatables/datatables.min.css')}}" rel="stylesheet" type="text/css"/>
<link href="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/datatables/plugins/bootstrap/datatables.bootstrap.css')}}" rel="stylesheet"
      type="text/css"/>
<link href="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/bootstrap-datepicker/css/bootstrap-datepicker3.min.css')}}"
      rel="stylesheet" type="text/css"/>
<link href="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/bootstrap-timepicker/css/bootstrap-timepicker.min.css')}}"
      rel="stylesheet" type="text/css"/>

@include('backend.booking.datatable_custom_style')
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

@section('search-block')
    <div class="row">
        <div class="col-md-12">
            <div class="portlet light bordered">
                <div class="portlet-title">
                    <div class="caption">
                        <i class="fa fa-search"></i>Advance Search
                    </div>
                    <div class="tools">
                        <a href="javascript:;" class="collapse" data-original-title="" title=""> </a>
                        <a href="javascript:;" class="reload" data-original-title="" title=""> </a>
                    </div>
                </div>

                <div class="portlet-body form">
                    {!! Form::open(['url'=>ADMIN.'/account','class'=>'horizontal-form','id'=>'account','name'=>'account','method'=>'get']) !!}
                    <div class="form-body">
                        <div class="row">
                            <?php /* ?>
                            <div class="col-md-1">
                                <div class="form-group">
                                    <label class="control-label">Limit</label>
                                    <select name="limit" id="select2-single-append" class="form-control"
                                            style="width: 80px;">
                                        @if(isset($page_limit) && !empty($page_limit))
                                            <optgroup label="Limit">
                                                @foreach($page_limit as $val)
                                                    <option value="{{$val->limit_no}}" @if(isset($limit) && $limit==$val->limit_no) selected @endif>{{$val->limit_no ?? ''}}</option>
                                                @endforeach
                                            </optgroup>
                                        @endif
                                    </select>
                                </div>
                            </div>
                            <?php */ ?>
                            <?php
                            $book_date = array(
                                    'today' => 0,
                                    'tomorrow' => -1,
                                    'In This Week' => -7,
                                    'Next Week' => -14,
                                    'In This Month' => -30,
                                    'In This Quarter' => -91,
                                    'Custom' => 'custom')
                            ?>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="control-label">Date</label>
                                    <select name="book_date" id="select2-single-append book_date_id" class="form-control select2-allow-clear" onchange="return showDateRange(this.value);"
                                        @if(isset($book_date) && !empty($book_date))
                                            <optgroup label="Date">
                                                <option value="">Select Date</option>
                                                @foreach($book_date as $key=>$val)
                                                    <option value="{{$val}}" @if(isset($datas['book_date']) && $datas['book_date']==$val) selected @endif>{{ucfirst($key) ?? ''}}</option>
                                                @endforeach
                                            </optgroup>
                                        @endif
                                    </select>
                                </div>
                            </div>

                            <div class="date_range_custom" style="display:none;">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="control-label">From</label>
                                        <div class="input-group input-medium date date-picker" data-date-format="yyyy-mm-dd"
                                             data-date-start-date="">
                                            <input type="text" id="book_date_from" name="book_date_from" class="form-control"
                                                   value="{{$datas['book_date_from'] ?? ''}}" autocomplete="off" onchange="selectedDateDisplay(this.value)">
                                            <span class="input-group-btn">
                                                                <button class="btn default" type="button">
                                                                    <i class="fa fa-calendar"></i>
                                                                </button>
                                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="control-label">To</label>
                                        <div class="input-group input-medium date date-picker" data-date-format="yyyy-mm-dd"
                                             data-date-start-date="">
                                            <input type="text" id="book_date_to" name="book_date_to" class="form-control selectedEndDate"
                                                   value="{{$datas['book_date_to'] ?? ''}}" autocomplete="off">
                                            <span class="input-group-btn">
                                                                <button class="btn default" type="button">
                                                                    <i class="fa fa-calendar"></i>
                                                                </button>
                                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            @if(isset($login_role_id) && in_array($login_role_id,[1,2,6]))
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label class="control-label">Supplier</label>
                                    <select name="supplier_id" id="supplier_id" class="form-control select2me">
                                        @if(isset($suppliers) && !empty($suppliers))
                                            <optgroup label="Supplier">
                                                <option value="">Select One</option>
                                                @foreach($suppliers as $keyss=>$s)
                                                    <option value="{{$s->id}}" @if(isset($datas['supplier_id']) && $datas['supplier_id']==$s->id) selected @endif>{{ucfirst($s->name) ?? ''}}</option>
                                                @endforeach
                                            </optgroup>
                                        @endif
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label class="control-label">Partner</label>
                                    <select name="partner_id" id="partner_id" class="form-control select2me">
                                        @if(isset($partners) && !empty($partners))
                                            <optgroup label="Partner">
                                                <option value="">Select One</option>
                                                @foreach($partners as $keysp=>$p)
                                                    <option value="{{$p->id}}" @if(isset($datas['partner_id']) && $datas['partner_id']==$p->id) selected @endif>{{ucfirst($p->name) ?? ''}}</option>
                                                @endforeach
                                            </optgroup>
                                        @endif
                                    </select>
                                </div>
                            </div>

                            @endif
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="control-label">&nbsp;</label>
                                    <button type="submit" class="btn btn-default rjn-custom-search"><i class="fa fa-search"></i> Search </button>
                                    <a href="{{url(ADMIN.'/account')}}" class="btn btn-default rjn-custom-search">Show
                                        All</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>
@endsection
@section('content')
<h1>Supplier</h1>
<div class="row widget-row">
<?php /* ?>
    <div class="col-md-3">
        <!-- BEGIN WIDGET THUMB -->
            <div class="widget-thumb widget-bg-color-white text-uppercase margin-bottom-20 bordered">
                <h4 class="widget-thumb-heading">Supplier Charge Amount</h4>
                <div class="widget-thumb-wrap">
                    <i class="widget-thumb-icon bg-green  fa fa-money"></i>
                    <div class="widget-thumb-body">
                        <span class="widget-thumb-subtitle">Total</span>
                        <span class="widget-thumb-body-stat" data-counter="counterup" data-value="{{$booking->pluck('supplier_charge_amt')->sum() ?? 0}}"> {{ CURRENCY_SYMBOL }}{{$booking->pluck('supplier_charge_amt')->sum() ?? 0}}</span>
                    </div>
                </div>
            </div>
        <!-- END WIDGET THUMB -->
    </div>
    <div class="col-md-3">
        <!-- BEGIN WIDGET THUMB -->
            <div class="widget-thumb widget-bg-color-white text-uppercase margin-bottom-20 bordered">
                <h4 class="widget-thumb-heading">Momento jP Charge Amount</h4>
                <div class="widget-thumb-wrap">
                    <i class="widget-thumb-icon bg-red  fa fa-money"></i>
                    <div class="widget-thumb-body">
                        <span class="widget-thumb-subtitle">Total</span>
                        <span class="widget-thumb-body-stat" data-counter="counterup" data-value="{{$booking->pluck('admin_charge_amt')->sum() ?? 0}}">{{ CURRENCY_SYMBOL }}{{$booking->pluck('admin_charge_amt')->sum() ?? 0}}</span>
                    </div>
                </div>
            </div>
        <!-- END WIDGET THUMB -->
    </div>
    <?php */ ?>
    <div class="col-md-3">
    </div>
    <div class="col-md-3">
    </div>
    <div class="col-md-3">
    </div>
    <div class="col-md-3">
        <!-- BEGIN WIDGET THUMB -->
            <div class="widget-thumb widget-bg-color-white text-uppercase margin-bottom-20 bordered">
                <h4 class="widget-thumb-heading">Supplier charge ( Inc. drivers charges)</h4>
                <div class="widget-thumb-wrap">
                    <i class="widget-thumb-icon bg-red  fa fa-money"></i>
                    <div class="widget-thumb-body">
                        <span class="widget-thumb-subtitle">Total</span>
                        <span class="widget-thumb-body-stat" data-counter="counterup" data-value="{{$supplier_charge_inc_driver_charge ?? 0}}">{{ CURRENCY_SYMBOL }}{{$supplier_charge_inc_driver_charge ?? 0}}</span>
                    </div>
                </div>
            </div>
        <!-- END WIDGET THUMB -->
    </div>
</div>
<h1>Our Account</h1>
<div class="row widget-row">
    <div class="col-md-3">
        <!-- BEGIN WIDGET THUMB -->
            <div class="widget-thumb widget-bg-color-white text-uppercase margin-bottom-20 bordered">
                <h4 class="widget-thumb-heading">Not Invoiced Amount</h4>
                <div class="widget-thumb-wrap">
                    <i class="widget-thumb-icon bg-green  fa fa-money"></i>
                    <div class="widget-thumb-body">
                        <span class="widget-thumb-subtitle">Total</span>
                        <span class="widget-thumb-body-stat" data-counter="counterup" data-value="{{$not_invoice_total ?? 0}}">{{ CURRENCY_SYMBOL }}{{$not_invoice_total ?? 0}}</span>
                    </div>
                </div>
            </div>
        <!-- END WIDGET THUMB -->
    </div>
    <div class="col-md-3">
        <!-- BEGIN WIDGET THUMB -->
            <div class="widget-thumb widget-bg-color-white text-uppercase margin-bottom-20 bordered">
                <h4 class="widget-thumb-heading">Invoiced Amount</h4>
                <div class="widget-thumb-wrap">
                    <i class="widget-thumb-icon bg-red  fa fa-money"></i>
                    <div class="widget-thumb-body">
                        <span class="widget-thumb-subtitle">Total</span>
                        <span class="widget-thumb-body-stat" data-counter="counterup" data-value="{{$invoice_total ?? 0}}">{{ CURRENCY_SYMBOL }}{{$invoice_total ?? 0}}</span>
                    </div>
                </div>
            </div>
        <!-- END WIDGET THUMB -->
    </div>

    <div class="col-md-3">
        <!-- BEGIN WIDGET THUMB -->
            <div class="widget-thumb widget-bg-color-white text-uppercase margin-bottom-20 bordered">
                <h4 class="widget-thumb-heading">Payment Pending Amount</h4>
                <div class="widget-thumb-wrap">
                    <i class="widget-thumb-icon bg-green  fa fa-money"></i>
                    <div class="widget-thumb-body">
                        <span class="widget-thumb-subtitle">Total</span>
                        <span class="widget-thumb-body-stat" data-counter="counterup" data-value="{{$payment_pending_total ?? 0}}">{{ CURRENCY_SYMBOL }}{{$payment_pending_total ?? 0}}</span>
                    </div>
                </div>
            </div>
        <!-- END WIDGET THUMB -->
    </div>
    <div class="col-md-3">
        <!-- BEGIN WIDGET THUMB -->
            <div class="widget-thumb widget-bg-color-white text-uppercase margin-bottom-20 bordered">
                <h4 class="widget-thumb-heading">Gross Profit</h4>
                <div class="widget-thumb-wrap">
                    <i class="widget-thumb-icon bg-red  fa fa-money"></i>
                    <div class="widget-thumb-body">
                        <span class="widget-thumb-subtitle">Total</span>
                        <span class="widget-thumb-body-stat" data-counter="counterup" data-value="{{$gross_profit ?? 0}}">{{ CURRENCY_SYMBOL }}{{$gross_profit ?? 0}}</span>
                    </div>
                </div>
            </div>
        <!-- END WIDGET THUMB -->
    </div>

</div>
<div class="row widget-row">
    <div class="col-md-3">
    </div>
    <div class="col-md-3">
    </div>

    <div class="col-md-3">
    </div>
    <div class="col-md-3">
        <!-- BEGIN WIDGET THUMB -->
            <div class="widget-thumb widget-bg-color-white text-uppercase margin-bottom-20 bordered">
                <h4 class="widget-thumb-heading">Profit Amount</h4>
                <div class="widget-thumb-wrap">
                    <i class="widget-thumb-icon bg-red  fa fa-money"></i>
                    <div class="widget-thumb-body">
                        <span class="widget-thumb-subtitle">Total</span>
                        <span class="widget-thumb-body-stat" data-counter="counterup" data-value="{{$total_profit_amt ?? 0}}">{{ CURRENCY_SYMBOL }}{{$total_profit_amt ?? 0}}</span>
                    </div>
                </div>
            </div>
        <!-- END WIDGET THUMB -->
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
                    <a href="javascript:;" class="reload" id="btnRefresh" data-original-title="" title="">&nbsp;</a>
                </div>
                <div class="actions pull-right">
                    <div class="btn-group">
                            <ul class="dropdown-menu pull-right" id="data_table_tools">
                            </ul>
                        </div>
                    </div>
            </div>
            <div class="portlet-body">
                <div class="d-flex justify-content-between mb-3">

                    <button id="downloadBtn" class="btn btn-success">Download CSV</button>
                </div>
                <table class="table table-striped table-bordered table-hover table-checkable order-column" id="data-table">
                    <thead>
                    <tr>
                        <th> ID#</th>
                        <th style="min-width: 100px;"> Pickup Date</th>
                        <th style="min-width: 100px;"> Pickup/Drop Off</th>
                        <th style="min-width: 100px;"> PAX</th>
                        <th style="min-width: 125px;"> Status</th>
                        @if(isset($login_role_id) && in_array($login_role_id,[1,2,6]))
                        <th style="min-width: 115px;"> Partner</th>
                        <th style="min-width: 115px;"> Supplier</th>
                        @endif
                        <th style="min-width: 115px;"> Chauffeur</th>
                        @if(isset($login_role_id) && in_array($login_role_id,[1,2,6]))
                        <th style="min-width: 115px;"> Cost</th>
                        @endif
                    </tr>
                    </thead>

                    <tbody>
                        @if(isset($booking) && !empty($booking) && count($booking)>0)
                            @foreach($booking as $keysts=>$val)
                                <?php
                                $driver_process_status = \App\Libraries\Globallibrary::driverProcessStatusGreaterList($val->driver_process_status_id);
                                // $driverLocationTrackList = \App\Libraries\Globallibrary::driverLocationTrackList($val->id);
                                $bookingSel = $bookingObj->bookingDetail($val->id);
                                $bookingInfo = $bookingSel;
                                // $suppliers = \App\Libraries\Globallibrary::vehicleTypeRelatedSupplierList(5,$val->vehicle_type_id);
                                // $driverMessageInfo = \App\Libraries\Globallibrary::driverMessageList($val->id);
                                $additionalLocationList = \App\Libraries\Globallibrary::additionalLocationList($val->id);
                                ?>
                                <tr id="tr_{{ $val->id }}">
                                    <td><a class="stat font-green" href="{{ url(ADMIN.'/booking/detail/'.$val->id) }}" target="_blank">{{$val->id ?? ''}}</a></td>
                                    <td>{{ \App\Libraries\Globallibrary::normalDateFormat($val->pick_up_date)}}<br>{{ \App\Libraries\Globallibrary::datetimeMinAMPMFormat($val->pick_up_time)}}</td>
                                    <td>
                                        <b>Pickup Location : </b>{{ $val->pick_up_location ?? '' }}<br><br>
                                        @if(isset($bookingInfo->additional_stop) && !empty($bookingInfo->additional_stop) && (!empty($bookingInfo->additional_stop_location_main) || count($additionalLocationList)>0))
                                        <b>Additional Stop : </b><a href="#bookingAdditionalStop_{{ $val->id }}" data-ids="{{ $val->id }}" data-toggle="modal"> See More </a><br><br>
                                        @endif
                                        <b>Drop Off Location : </b>{{ $val->drop_off_location ?? '' }}
                                    </td>
                                    <td>
                                        {{$val->c_title ?? '' }} {{$val->c_first_name ?? '' }} {{$val->c_last_name ?? '' }}
                                        <br><b>Contact : </b><i>({{$val->dialing_code ?? '' }}){{$val->c_mobile ?? '' }}</i>
                                    </td>
                                    <td>{{ $val->confirm_status ?? '' }}</td>
                                    @if(isset($login_role_id) && in_array($login_role_id,[1,2,6]))
                                    <td>
                                        {{$val->partner ?? '' }} <br>
                                        <b>Email : </b><i>{{$val->partner_email ?? ''}}</i><br><hr>
                                        <b>Contact : </b><i>{{$val->partner_contact ?? ''}}</i><br><hr>
                                        <b>Partner Booking No. : </b><i>{{$val->partner_booking_no ?? ''}}</i>
                                        @if(isset($val->other_request) && !empty($val->other_request))
                                        <br><hr>
                                        <b>Note/Special Instructions : </b><i>{{$val->other_request ?? ''}}</i>
                                        @endif
                                    </td>
                                    <td>{{$val->supplier ?? '' }}</td>
                                    @endif
                                    <td>{{$val->driver ?? '' }}<br>
                                        <b>Status : </b><i>{{$val->driver_process_status ?? ''}}</i>
                                    </td>
                                    @if(isset($login_role_id) && in_array($login_role_id,[1,2,6]))
                                    <td>
                                        <b>Supplier Charge Amount : </b><i>{{ CURRENCY_SYMBOL }}{{ $val->supplier_charge_amt ?? 0 }}</i><br><br>
                                        {{-- <b>Supplier Tolls Amount: </b><i>{{ CURRENCY_SYMBOL }}{{ $val->supplier_tolls_amt ?? 0 }}</i><br><br> --}}
                                        {{-- <b>Supplier Parking Amount: </b><i>{{ CURRENCY_SYMBOL }}{{ $val->supplier_parking_amt ?? 0 }}</i><br><br> --}}
                                        <b>Momento jP Charge Amount: </b><i>{{ CURRENCY_SYMBOL }}{{ $val->admin_charge_amt ?? 0 }}</i>
                                    </td>
                                    @endif
                                </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>
                @include('backend.booking.record_info_display')
                @include('backend.booking.pagination')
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
    <script src="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/datatables/plugins/bootstrap/datatables.bootstrap.js')}}" type="text/javascript"></script>
    <script src="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js')}}" type="text/javascript"></script>
    <script src="{{url(RESOURCES_BACK_ASSETS.'/pages/scripts/components-date-time-pickers.min.js')}}" type="text/javascript"></script>
    <script src="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/bootstrap-timepicker/js/bootstrap-timepicker.min.js')}}" type="text/javascript"></script>
    <!-- END PAGE LEVEL PLUGINS -->
    <!-- BEGIN PAGE LEVEL SCRIPTS -->
    <script src="{{url(RESOURCES_BACK_ASSETS.'/pages/scripts/table-datatables-fixedheader.min.js')}}" type="text/javascript"></script>
    <!-- END PAGE LEVEL SCRIPTS -->
    @include('backend.booking.table-datatables-managed-account-min-js')
    <script>

        document.getElementById("downloadBtn").addEventListener("click", function () {
            let table = document.getElementById("data-table");
            let csv = [];
            for (let row of table.rows) {
                let cols = Array.from(row.cells).map(cell => `"${cell.innerText}"`);
                csv.push(cols.join(","));
            }

            let csvFile = new Blob([csv.join("\n")], { type: "text/csv" });
            let downloadLink = document.createElement("a");
            downloadLink.href = URL.createObjectURL(csvFile);
            downloadLink.download = "bookings.csv";
            document.body.appendChild(downloadLink);
            downloadLink.click();
            document.body.removeChild(downloadLink);
        });
        $("#btnRefresh").click(function() {
            location.reload();
            toastr.success('Reloaded', '', positionsClass);
        });
        $(document).ready(function () {
            var book_date_id = isset($datas['book_date'])?$datas['book_date']:0;
            if(book_date_id == 'custom'){
                $('.date_range_custom').show();
            }else {
                $('.date_range_custom').hide();
            }
        });
        function showDateRange(val) {
            if(val == 'custom'){
                $('.date_range_custom').show();
            }else {
                $('.date_range_custom').hide();
            }
        }
        function selectedDateDisplay(selectedStartDate) {
            // $('.selectedEndDate').attr('data-date-start-date', selectedStartDate);
            // $('.selectedEndDate').attr('value', selectedStartDate);
            // $('.selectedEndDate').val(selectedStartDate);
            // $('.selectedEndDate').attr('value', '');
            // $('.selectedEndDate').datepicker('setStartDate', selectedStartDate);
        }
        function warning_modal_show(message) {
            $('.warning_title').html('Warning!');
            $('.warning_desc').html(message);
            $('#warning_modal').modal('show');
        }
        $(document).ready(function () {
            let html = '<select name="paginate" id="mypaginate" class="form-control input-sm input-xsmall input-inline" style="" onchange="return optioncheck(this.value);">';
            @if(isset($page_limit) && !empty($page_limit))
                @foreach($page_limit as $val)
                html += '<option value="{{$val->limit_no}}" @if(isset($limit) && $limit==$val->limit_no) selected @endif>{{$val->limit_no}}</option>';
                @endforeach
            @endif
                html += '</select><span class="selectedItemsNumber btn btn-transparent dark btn-outline btn-sm active" style="display: none;"></span>';
            $('.dataTables_length').replaceWith(html);
        });
        function optioncheck(val) {
            location.href = js_base_url + "/account/list?limit=" + val;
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
    </script>
@endsection
