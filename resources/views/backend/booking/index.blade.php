<?php
use App\Models\Booking;
$bookingObj = new Booking();

use App\Models\Vehicle_type;
$vehicleTypeObj = new Vehicle_type();

use App\Libraries\Globallibrary;
$globalObj = new Globallibrary();
?>
@extends('backend.template.main_template')
@section('site_title')
    <title>{{ $title ?? config('app.name') }}</title>
@endsection
@section('css')
    <!-- BEGIN PAGE LEVEL PLUGINS -->
    <link href="{{ asset('backend_assets/global/plugins/datatables/datatables.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('backend_assets/global/plugins/datatables/plugins/bootstrap/datatables.bootstrap.css') }}"
        rel="stylesheet" type="text/css" />
    <link href="{{ asset('backend_assets/global/plugins/bootstrap-datepicker/css/bootstrap-datepicker3.min.css') }}"
        rel="stylesheet" type="text/css" />
    <link href="{{ asset('backend_assets/global/plugins/bootstrap-timepicker/css/bootstrap-timepicker.min.css') }}"
        rel="stylesheet" type="text/css" />

    <link rel="stylesheet" href="{{ asset('global_assets/css/jquery.fancybox.min.css') }}" rel="stylesheet"
        type="text/css" />
    <script src="{{ asset('global_assets/js/jquery.fancybox.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('backend_assets/global/plugins/ckeditor/ckeditor.js') }}" type="text/javascript"></script>
    @include('backend.booking.datatable_custom_style')
    <!-- END PAGE LEVEL PLUGINS -->
    <style>
        .modal {
            z-index: 999;
        }

        a#cke_79 {
            display: none;
        }
    </style>
@endsection

@section('left-button')
    <div class="table-toolbar">
        <div class="row">
            <div class="col-md-6">
                <div class="btn-group">
                    @if (isset($login_role_id) && in_array($login_role_id, [1, 2, 3]))
                        <?php /* ?> ?>
                        <a href="{{ url(ADMIN . '/booking/add') }}" class="btn green btn-sm btn-outline sbold">
                            <i class="icon-plus"></i> Add New </a>
                        <?php */ ?>
                    @endif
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
                    {!! Form::open([
                        'url' => ADMIN . '/booking/' . $segment_3 . '/' . $segment_4,
                        'class' => 'horizontal-form',
                        'id' => 'book_search',
                        'name' => 'book_search',
                        'method' => 'get',
                    ]) !!}
                    <div class="form-body">
                        <div class="row">
                            <div class="col-md-1">
                                <div class="form-group">
                                    <label class="control-label">Limit</label>
                                    <select name="limit" id="select2-single-append" class="form-control"
                                        style="width: 80px;">
                                        @if (isset($page_limit) && !empty($page_limit))
                                            <optgroup label="Limit">
                                                @foreach ($page_limit as $val)
                                                    <option value="{{ $val->limit_no }}"
                                                        @if (isset($limit) && $limit == $val->limit_no) selected @endif>
                                                        {{ $val->limit_no ?? '' }}</option>
                                                @endforeach
                                            </optgroup>
                                        @endif
                                    </select>
                                </div>
                            </div>
                            <?php
                            if (!in_array($segment_3, ['cancel', 'expired', 'completed'])) {
                                $book_date = [
                                    'today' => 0,
                                    'tomorrow' => -1,
                                    'In This Week' => -7,
                                    'Next Week' => -14,
                                    'In This Month' => -30,
                                    'In This Quarter' => -91,
                                    'Custom' => 'custom',
                                ];
                            } else {
                                $book_date = [
                                    'today' => 0,
                                    'Custom' => 'custom',
                                ];
                            }

                            ?>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="control-label">Date</label>
                                    <select name="book_date" id="select2-single-append book_date_id"
                                        class="form-control select2-allow-clear"
                                        onchange="return showDateRange(this.value);"
                                        @if (isset($book_date) && !empty($book_date)) <optgroup label="Date">
                                    <option value="">Select Date</option>
                                    @foreach ($book_date as $key => $val)
                                    <option value="{{ $val }}" @if (isset($datas['book_date']) && $datas['book_date'] == $val) selected @endif>{{ ucfirst($key) ?? '' }}
                                        </option>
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
                                            <input type="text" id="book_date_from" name="book_date_from"
                                                class="form-control" value="{{ $datas['book_date_from'] ?? '' }}"
                                                autocomplete="off">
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
                                            <input type="text" id="book_date_to" name="book_date_to" class="form-control"
                                                value="{{ $datas['book_date_to'] ?? '' }}" autocomplete="off">
                                            <span class="input-group-btn">
                                                <button class="btn default" type="button">
                                                    <i class="fa fa-calendar"></i>
                                                </button>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            @if (isset($login_role_id) && in_array($login_role_id, [1, 2, 6]))
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label class="control-label">Partner</label>
                                        <select name="partner_id" id="select2-single-append"
                                            class="form-control select2-allow-clear">
                                            @if (isset($partners) && !empty($partners))
                                                <optgroup label="Partner">
                                                    <option value="">Select One</option>
                                                    @foreach ($partners as $key => $p)
                                                        <option value="{{ $p->id }}"
                                                            @if (isset($datas['partner_id']) && $datas['partner_id'] == $p->id) selected @endif>
                                                            {{ ucfirst($p->name) ?? '' }}</option>
                                                    @endforeach
                                                </optgroup>
                                            @endif
                                        </select>
                                    </div>
                                </div>
                            @endif
                            @if (isset($login_role_id) && in_array($login_role_id, [1, 2, 6, 5]))
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label class="control-label">Chauffeur</label>
                                        <select name="driver_id" id="driver_id" class="form-control select2me">
                                            @if (isset($drivers) && !empty($drivers))
                                                <optgroup label="Chauffeur">
                                                    <option value="">Select One</option>
                                                    @foreach ($drivers as $keys => $d)
                                                        <option value="{{ $d->id }}"
                                                            @if (isset($datas['driver_id']) && $datas['driver_id'] == $d->id) selected @endif>
                                                            {{ ucfirst($d->name) ?? '' }}</option>
                                                    @endforeach
                                                </optgroup>
                                            @endif
                                        </select>
                                    </div>
                                </div>
                            @endif
                            @if (isset($login_role_id) && in_array($login_role_id, [1, 2, 6]))
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label class="control-label">Supplier</label>
                                        <select name="supplier_id" id="supplier_id" class="form-control select2me">
                                            @if (isset($suppliers) && !empty($suppliers))
                                                <optgroup label="Supplier">
                                                    <option value="">Select One</option>
                                                    @foreach ($suppliers as $keyss => $s)
                                                        <option value="{{ $s->id }}"
                                                            @if (isset($datas['supplier_id']) && $datas['supplier_id'] == $s->id) selected @endif>
                                                            {{ ucfirst($s->name) ?? '' }}</option>
                                                    @endforeach
                                                </optgroup>
                                            @endif
                                        </select>
                                    </div>
                                </div>
                            @endif
                            <?php
                            $payment_invoice_status = ['0' => 'Not Invoice', '1' => 'Invoiced'];
                            ?>
                            @if (isset($login_role_id) &&
                                    in_array($login_role_id, [1, 2, 6]) &&
                                    $segment_2 == 'booking' &&
                                    $segment_3 == 'completed')
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label class="control-label">Invoice Status</label>
                                        <select name="payment_invoice_status" id="payment_invoice_status"
                                            class="form-control select2me">
                                            @if (isset($payment_invoice_status) && !empty($payment_invoice_status))
                                                <optgroup label="Invoice Status">
                                                    <option value="">Select One</option>
                                                    @foreach ($payment_invoice_status as $kpis => $pis)
                                                        <option value="{{ $kpis }}"
                                                            @if (isset($datas['payment_invoice_status']) && $datas['payment_invoice_status'] == $kpis) selected @endif>
                                                            {{ $pis ?? '' }}</option>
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
                                    <button type="submit" class="btn btn-default rjn-custom-search"><i
                                            class="fa fa-search"></i> Search </button>
                                    <a href="{{ url(ADMIN . '/booking/' . $segment_3) }}"
                                        class="btn btn-default rjn-custom-search">Show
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
    <div class="row">
        <div class="col-md-12">
            <!-- BEGIN EXAMPLE TABLE PORTLET-->
            <div class="portlet light bordered">
                <div class="portlet-title">
                    <div class="caption font-dark">
                        <i class="icon-list font-dark"></i>
                        <span class="caption-subject bold uppercase"> {{ $title ?? '' }}</span>
                    </div>
                    <div class="tools">
                        <a href="javascript:;" class="reload" id="btnRefresh" data-original-title=""
                            title="">&nbsp;</a>
                    </div>
                    <div class="actions pull-right">
                        <div class="btn-group">
                            <ul class="dropdown-menu pull-right" id="data_table_tools">
                            </ul>
                        </div>
                    </div>
                </div>
                {{-- <br>{{ 'hour_diff => '.$hour_diff ?? '' }}
                    <br>{{ 'previous_date => '.$previous_date ?? '' }}  --}}
                {{-- <br>{{ 'real_date => '.$real_date ?? '' }}
                    <br>{{ 'addeddate => '.$added_date ?? '' }} --}}

                <div class="portlet-body">
                    <table class="table table-striped table-bordered table-hover table-checkable order-column"
                        id="data-table">
                        <thead>
                            <tr>
                                <th class="table-checkbox" style="width: 1px;"><input type="checkbox"
                                        class="group-checkable" data-set="#data-table .checkboxes" /></th>
                                <th> ID#</th>
                                <th style="display: none;"> &nbsp;</th>
                                <th style="min-width: 100px;"> Pickup Date</th>
                                <th style="min-width: 100px;"> Pickup/Drop Off</th>
                                <th style="min-width: 100px;"> PAX</th>
                                <th style="min-width: 125px;"> Status</th>
                                @if (isset($login_role_id) && in_array($login_role_id, [1, 2, 6]))
                                    <th style="min-width: 115px;"> Partner</th>
                                    <th style="min-width: 115px;"> Supplier</th>
                                @endif
                                <th style="min-width: 115px;"> Chauffeur</th>
                                <th style="width: 45px;"> Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @if (isset($booking) && !empty($booking) && count($booking) > 0)
                                @foreach ($booking as $keysts => $val)
                                    <?php
                                    if (in_array($login_role_id, [1, 2, 6]) && $val->confirm_status == 'Yes' && $val->driver_process_status_id != 8) {
                                        $driver_process_status_check = '';
                                    } elseif (in_array($login_role_id, [4]) && $val->confirm_status == 'Yes' && $val->pick_up_date_time >= $previous_date && $val->driver_process_status_id >= 2 && $val->driver_process_status_id != 8) {
                                        $driver_process_status_check = '';
                                    } elseif (in_array($login_role_id, [5]) && $val->confirm_status == 'Yes' && $val->driver_process_status_id == 1) {
                                        $driver_process_status_check = '';
                                    } elseif (in_array($login_role_id, [1, 2, 6, 3, 4, 5]) && $val->confirm_status == 'Yes' && $val->pick_up_date_time >= $previous_date && $val->driver_process_status_id == 8) {
                                        $driver_process_status_check = 'disabled=""';
                                    } else {
                                        $driver_process_status_check = 'disabled=""';
                                    }

                                    if (in_array($login_role_id, [1, 2, 6]) && $val->confirm_status == 'Yes' && $val->pick_up_date_time >= $previous_date && $val->driver_id != '' && $val->driver_id != null && $val->driver_process_status_id != 8) {
                                        $driver_process_status_check_driver = '';
                                    } elseif (in_array($login_role_id, [4]) && $val->confirm_status == 'Yes' && $val->pick_up_date_time >= $previous_date && $val->driver_id != '' && $val->driver_id != null && $val->driver_process_status_id >= 2 && $val->driver_process_status_id != 8) {
                                        $driver_process_status_check_driver = '';
                                    } elseif (in_array($login_role_id, [5]) && $val->confirm_status == 'Yes' && $val->pick_up_date_time >= $previous_date && $val->driver_id != '' && $val->driver_id != null && $val->driver_process_status_id == 1) {
                                        $driver_process_status_check_driver = '';
                                    } elseif (in_array($login_role_id, [1, 2, 6, 3, 4, 5]) && $val->confirm_status == 'Yes' && $val->pick_up_date_time >= $previous_date && $val->driver_process_status_id == 8) {
                                        $driver_process_status_check_driver = 'disabled=""';
                                    } else {
                                        $driver_process_status_check_driver = 'disabled=""';
                                    }

                                    if (in_array($login_role_id, [1, 2, 6]) && $val->driver_process_status_id == 1) {
                                        $confirm_status_check = '';
                                    } else {
                                        $confirm_status_check = 'disabled=""';
                                    }

                                    if (in_array($login_role_id, [1, 2, 6, 5]) && $val->confirm_status == 'Yes' && isset($val->supplier_id) && !empty($val->supplier_id) && $val->driver_process_status_id == 1) {
                                        $driver_select_check = '';
                                    } else {
                                        $driver_select_check = 'disabled=""';
                                    }

                                    if ($val->pick_up_date_time < date('Y-m-d H:i:s')) {
                                        $confirm_status_check = 'disabled=""';
                                    }

                                    // $val->pick_up_date_time >= $previous_date && $val->pick_up_date == date('Y-m-d')
                                    // $val->pick_up_date_time >= $previous_date && $val->pick_up_date == date('Y-m-d')
                                    // $val->pick_up_date_time >= $previous_date && $val->pick_up_date == date('Y-m-d')

                                    $datetimeDiff = \App\Libraries\Globallibrary::date_diff_time($val->pick_up_date_time);
                                    if (in_array($login_role_id, [1, 2]) && $val->pick_up_date_time >= $previous_date && $val->pick_up_date == date('Y-m-d') && $val->confirm_status == 'Yes' && $val->driver_id != '' && $val->driver_id != null && in_array($val->driver_process_status_id, [1, 2, 3, 4, 5, 6, 7])) {
                                        $dispatch_time_status_check = '';
                                        $datetimeDiffText = $datetimeDiff . ' hour left';
                                    } elseif (in_array($login_role_id, [4]) && $val->pick_up_date_time >= $previous_date && $val->pick_up_date == date('Y-m-d') && $val->confirm_status == 'Yes' && $val->driver_id != '' && $val->driver_id != null && !in_array($val->driver_process_status_id, [1, 8])) {
                                        $dispatch_time_status_check = '';
                                    } elseif (in_array($login_role_id, [5]) && $val->pick_up_date_time >= $previous_date && $val->pick_up_date == date('Y-m-d') && $val->confirm_status == 'Yes' && $val->driver_id != '' && $val->driver_id != null && in_array($val->driver_process_status_id, [1, 2])) {
                                        $dispatch_time_status_check = '';
                                    } else {
                                        $dispatch_time_status_check = 'disabled=""';
                                        $datetimeDiffText = $datetimeDiff . ' Expired';
                                    }

                                    if ($val->confirm_status == 'No' && $val->pick_up_date_time < date('Y-m-d H:i:s') && $val->pick_up_date != date('Y-m-d')) {
                                        $driver_process_status_check = 'disabled=""';
                                        $driver_process_status_check_driver = 'disabled=""';
                                        $driver_select_check = 'disabled=""';
                                        $dispatch_time_status_check = 'disabled=""';
                                    }
                                    if ($val->confirm_status == 'Yes' && $val->pick_up_date_time < $previous_date && $val->pick_up_date != date('Y-m-d') && $val->driver_process_status_id != 8) {
                                        $driver_process_status_check = 'disabled=""';
                                        $driver_process_status_check_driver = 'disabled=""';
                                        $driver_select_check = 'disabled=""';
                                        $dispatch_time_status_check = 'disabled=""';
                                    }

                                    $driver_process_status = \App\Libraries\Globallibrary::driverProcessStatusGreaterList($val->driver_process_status_id);
                                    $driverLocationTrackList = \App\Libraries\Globallibrary::driverLocationTrackList($val->id);
                                    $bookingSel = $bookingObj->bookingDetail($val->id);
                                    $bookingInfo = $bookingSel;
                                    $vehicleTypeInfo = $vehicleTypeObj->vehicle_typeSel($val->vehicle_type_id);
                                    $suppliers = \App\Libraries\Globallibrary::vehicleTypeRelatedSupplierList(5, $val->vehicle_type_id);
                                    $driverMessageInfo = \App\Libraries\Globallibrary::driverMessageList($val->id);
                                    $additionalLocationList = \App\Libraries\Globallibrary::additionalLocationList($val->id);
                                    // $partner_info = \App\Libraries\Globallibrary::getUserSel($bookingSel->partner_id);
                                    // $vehicleRegistratioNoList = \App\Libraries\Globallibrary::supplierDriverVehicleRegistrationNoList($bookingSel->driver_id,$val->vehicle_type_id);
                                    $vehicleRegistratioNoList = \App\Libraries\Globallibrary::supplierVehicleRegistrationNoList($val->vehicle_type_id);
                                    $vehicleTypeWiseRegistratioNoList = \App\Libraries\Globallibrary::supplierVehicleTypeWiseRegistrationNoList($val->supplier_id, $val->vehicle_type_id);
                                    ?>
                                    <tr id="tr_{{ $val->id }}">
                                        <td><input type="checkbox" name="row_sel[]" class="checkboxes row_sel"
                                                value="{{ $val->id }}" id="row_sel_{{ $val->id }}" /></td>
                                        {{-- <td><a class="stat font-green" href="#bookingDetail_{{ $val->id }}" data-status="0" data-ids="{{ $val->id }}" data-toggle="modal">{{$val->id ?? ''}}</a></td> --}}
                                        <td><a class="stat font-green"
                                                href="{{ url(ADMIN . '/booking/detail/' . $val->id) }}"
                                                target="_blank">{{ $val->id ?? '' }}</a></td>
                                        <td style="display: none;">{{ $val->pick_up_date_time ?? '' }}</td>
                                        <td>{{ \App\Libraries\Globallibrary::normalDateFormat($val->pick_up_date) }}
                                            {{-- <br> {{ $val->pick_up_date_time }} < {{ $previous_date }} --}}
                                        </td>
                                        <td>
                                            <b>Pickup Time :
                                            </b>{{ \App\Libraries\Globallibrary::datetimeMinAMPMFormat($val->pick_up_time) }}<br><br>
                                            <b>Pickup Location : </b>{{ $val->pick_up_location ?? '' }}<br><br>
                                            @if (isset($bookingInfo->additional_stop) &&
                                                    !empty($bookingInfo->additional_stop) &&
                                                    (!empty($bookingInfo->additional_stop_location_main) || count($additionalLocationList) > 0))
                                                <b>Additional Stop : </b><a
                                                    href="#bookingAdditionalStop_{{ $val->id }}"
                                                    data-ids="{{ $val->id }}" data-toggle="modal"> See More
                                                </a><br><br>
                                            @endif
                                            <b>Drop Off Location : </b>{{ $val->drop_off_location ?? '' }}<br><br>
                                            <b>Vehicle Type : </b>{{ $vehicleTypeInfo->title ?? '' }}<br><br>
                                        </td>
                                        <td>
                                            {{ $val->c_title ?? '' }} {{ $val->c_first_name ?? '' }}
                                            {{ $val->c_last_name ?? '' }}
                                            <br><b>Contact :
                                            </b><i>({{ $val->dialing_code ?? '' }}){{ $val->c_mobile ?? '' }}</i>
                                        </td>
                                        <td>
                                            @if (in_array($login_role_id, [3]) &&
                                                    $val->confirm_status == 'No' &&
                                                    !$val->supplier_id &&
                                                    !$val->driver_id &&
                                                    in_array($val->driver_process_status_id, [1]))
                                                {!! Form::open([
                                                    'url' => ADMIN . '/booking/admin_confirm_update/' . $val->id,
                                                    'class' => 'form-horizontal',
                                                    'id' => 'booking_list',
                                                    'method' => 'post',
                                                ]) !!}
                                                <select class="form-control select2me" name="confirm_status"
                                                    id="confirm_status_booking_partner_{{ $val->id }}" required>
                                                    <option value="">Select One</option>
                                                    <option value="No"
                                                        @if ($val->confirm_status == 'No') selected @endif>Pending</option>
                                                    <option value="Cancel"
                                                        @if ($val->confirm_status == 'Cancel') selected @endif>Cancel</option>
                                                </select>
                                                <button type="submit" class="btn green">Submit</button>
                                                {!! Form::close() !!}
                                            @elseif(in_array($login_role_id, [5]) &&
                                                    $val->confirm_status == 'Yes' &&
                                                    $val->supplier_id &&
                                                    !$val->driver_id &&
                                                    in_array($val->driver_process_status_id, [1]))
                                                @if ($val->confirm_status == 'Yes')
                                                    Confirmed <br>
                                                @endif
                                                {!! Form::open([
                                                    'url' => ADMIN . '/booking/admin_confirm_update/' . $val->id,
                                                    'class' => 'form-horizontal',
                                                    'id' => 'booking_list',
                                                    'method' => 'post',
                                                ]) !!}
                                                <select class="form-control select2me" name="confirm_status"
                                                    id="confirm_status_booking_partner_{{ $val->id }}" required>
                                                    <option value="">Select One</option>
                                                    <option value="No"
                                                        @if ($val->confirm_status == 'No') selected @endif>Pending</option>
                                                    <option value="Cancel"
                                                        @if ($val->confirm_status == 'Cancel') selected @endif>Cancel</option>
                                                </select>
                                                <button type="submit" class="btn green">Submit</button>
                                                {!! Form::close() !!}
                                            @else
                                                {!! Form::open([
                                                    'url' => ADMIN . '/booking/admin_confirm_update/' . $val->id,
                                                    'class' => 'form-horizontal',
                                                    'id' => 'booking_list',
                                                    'method' => 'post',
                                                ]) !!}
                                                <select class="form-control select2me" name="confirm_status"
                                                    {{ $confirm_status_check }}
                                                    id="confirm_status_booking_{{ $val->id }}" required>
                                                    <option value="">Select One</option>
                                                    <option value="Yes"
                                                        @if ($val->confirm_status == 'Yes') selected @endif>Confirmed
                                                    </option>
                                                    <option value="No"
                                                        @if ($val->confirm_status == 'No') selected @endif>Pending</option>
                                                    <option value="Cancel"
                                                        @if ($val->confirm_status == 'Cancel') selected @endif>Cancel</option>
                                                </select>
                                                @if ($val->pick_up_date_time > now())
                                                    <button type="submit" class="btn green"
                                                        {{ $confirm_status_check }}>Submit</button>
                                                @endif
                                                {!! Form::close() !!}
                                            @endif
                                        </td>
                                        @if (isset($login_role_id) && in_array($login_role_id, [1, 2, 6]))
                                            <td>
                                                {{ $val->partner ?? '' }} <br>
                                                {{-- {{$val->partner_role ?? ''}} <br> --}}
                                                <b>Email : </b><i>{{ $val->partner_email ?? '' }}</i><br>
                                                <hr>
                                                <b>Contact : </b><i>{{ $val->partner_contact ?? '' }}</i><br>
                                                <hr>
                                                <b>Partner Booking No. : </b><i>{{ $val->partner_booking_no ?? '' }}</i>
                                                @if (isset($val->other_request) && !empty($val->other_request))
                                                    <br>
                                                    <hr>
                                                    <b>Note/Special Instructions :
                                                    </b><i>{{ $val->other_request ?? '' }}</i>
                                                @endif
                                            </td>
                                            <td>
                                                {!! Form::open([
                                                    'url' => ADMIN . '/booking/admin_assign_to_supplier_update/' . $val->id,
                                                    'class' => 'form-horizontal',
                                                    'id' => 'suppplier_list',
                                                    'method' => 'post',
                                                ]) !!}
                                                <select name="supplier_id" id="supplier_check_id_{{ $val->id }}"
                                                    data-booking-id="{{ $val->id }}"
                                                    class="supplier_check form-control select2me" required>
                                                    @if (isset($suppliers) && !empty($suppliers))
                                                        <optgroup label="Supplier">
                                                            <option value="">Select One</option>
                                                            @foreach ($suppliers as $ks => $s)
                                                                <option value="{{ $s->id }}"
                                                                    @if (isset($val->supplier_id) && $val->supplier_id == $s->id) selected @endif>
                                                                    {{ $s->name ?? '' }}</option>
                                                            @endforeach
                                                            @if (isset($val->supplier_id) && $val->supplier_id != 0 && $val->supplier_id != null)
                                                                <option value="0"
                                                                    @if (isset($val->supplier_id) && $val->supplier_id == 0) selected @endif>
                                                                    Cancel</option>
                                                            @endif
                                                        </optgroup>
                                                    @endif
                                                </select>
                                                @if ($val->pick_up_date_time > date('Y-m-d H:i:s'))
                                                    <button type="submit" class="btn green" {{ $confirm_status_check }}
                                                        {{ $driver_process_status_check }}>Submit</button>
                                                @endif
                                                {!! Form::close() !!}
                                                @if (isset($val->supplier_id) && $val->supplier_id == null && $val->supplier_id != 0)
                                                    Supplier Not Assigned Yet
                                                @elseif (isset($val->supplier_id) && $val->supplier_id == 0)
                                                    Canceled
                                                @else
                                                @endif
                                                <a
                                                    href="{{ url(ADMIN . '/user/viewdetail/' . $globalObj->encode($val->supplier_id)) }}">{{ $val->supplier ?? '' }}</a>
                                            </td>
                                        @else
                                            <input type="hidden" name="supplie_id"
                                                id="supplier_check_id_{{ $val->id }}"
                                                value="{{ $val->supplier_id ?? 0 }}">
                                        @endif
                                        <td>
                                            @if (isset($login_role_id) && in_array($login_role_id, [1, 2, 6, 5]))
                                                {!! Form::open([
                                                    'url' => ADMIN . '/booking/' . $assign_to_driver_update_action . '/' . $val->id,
                                                    'class' => 'form-horizontal',
                                                    'id' => 'driver_list',
                                                    'method' => 'post',
                                                ]) !!}
                                                <input type="hidden" name="pick_up_date_time"
                                                    id="pick_up_date_time_{{ $val->id }}"
                                                    value="{{ $val->pick_up_date_time ?? 0 }}">
                                                <input type="hidden" name="supplier_id"
                                                    id="supplier_id_{{ $val->id }}"
                                                    value="{{ $val->supplier_id ?? 0 }}">
                                                <input type="hidden" name="vehicle_type_id"
                                                    id="vehicle_type_id_{{ $val->id }}"
                                                    value="{{ $val->vehicle_type_id ?? 0 }}">
                                                <select name="driver_id" id="driver_check_id_{{ $val->id }}"
                                                    class="form-control select2me" {{ $driver_select_check }} required>
                                                    @if (isset($drivers) && !empty($drivers))
                                                        <optgroup label="Chauffeur">
                                                            <option value="" readonly>Select Chauffeur</option>
                                                            @foreach ($drivers as $kd => $d)
                                                                <option value="{{ $d->id }}"
                                                                    @if (isset($val->driver_id) && $val->driver_id == $d->id) selected @endif>
                                                                    {{ $d->name ?? '' }}({{ $d->email ?? '' }})</option>
                                                            @endforeach
                                                            @if (isset($val->driver_id) && $val->driver_id != 0 && $val->driver_id != null)
                                                                <option value="0"
                                                                    @if (isset($val->driver_id) && $val->driver_id == 0) selected @endif>
                                                                    Cancel</option>
                                                            @endif
                                                        </optgroup>
                                                    @endif
                                                </select>
                                                @if ((isset($val->driver_id) && $val->driver_id == null) || $val->driver_id == '' || $val->driver_id == 0)
                                                    Chauffeur Not Assigned Yet
                                                @endif
                                                <hr>
                                                Plate No.:
                                                <select name="vehicle_registration_no"
                                                    id="vehicle_registration_no_{{ $val->id }}"
                                                    class="form-control select2me" {{ $driver_select_check }} required>
                                                    @if (isset($vehicleTypeWiseRegistratioNoList) && !empty($vehicleTypeWiseRegistratioNoList))
                                                        <optgroup label="Plate No.">
                                                            <option value="">Select One</option>
                                                            @foreach ($vehicleTypeWiseRegistratioNoList as $kvrn => $vrn)
                                                                <option value="{{ $vrn->registration_no }}"
                                                                    @if (isset($val->vehicle_registration_no) && $val->vehicle_registration_no == $vrn->registration_no) selected @endif>
                                                                    {{ $vrn->driver ?? '' }} ->
                                                                    {{ $vrn->registration_no ?? '' }}</option>
                                                            @endforeach
                                                        </optgroup>
                                                    @endif
                                                </select><br>
                                                {{-- @if ($val->pick_up_date_time > date('Y-m-d H:i:s')) --}}
                                                <button type="submit" class="btn green"
                                                    {{ $driver_select_check }}>Submit</button>
                                                {{-- @endif --}}
                                                {!! Form::close() !!}
                                                <a
                                                    href="{{ url(ADMIN . '/user/viewdetail/' . $globalObj->encode($val->driver_id)) }}">{{ $val->driver ?? '' }}</a>
                                            @else
                                                @if (isset($login_role_id) && in_array($login_role_id, [1, 2, 6, 3]))
                                                    {{ $val->driver ?? '' }} <input type="hidden" name="driver_id"
                                                        id="driver_check_id_{{ $val->id }}"
                                                        value="{{ $val->driver_id ?? 0 }}">
                                                    <hr>
                                                @endif
                                            @endif

                                            Status :
                                            {!! Form::open([
                                                'url' => ADMIN . '/booking/driver_status_update/booking_list/' . $val->id,
                                                'class' => 'form-horizontal',
                                                'id' => 'driver_process_status',
                                                'method' => 'post',
                                            ]) !!}
                                            <select name="driver_process_status_id"
                                                id="driver_process_status_id_{{ $val->id }}_{{ $val->id }}_{{ $val->id }}"
                                                class="form-control select2me" {{ $dispatch_time_status_check }} required>
                                                @if (isset($driver_process_status) && !empty($driver_process_status))
                                                    <optgroup label="Status">
                                                        <option value="">Select One</option>
                                                        @foreach ($driver_process_status as $ks => $dps)
                                                            <option value="{{ $dps->id }}"
                                                                @if (isset($val->driver_process_status_id) && $val->driver_process_status_id == $dps->id) selected @endif>
                                                                {{ $dps->title ?? '' }}</option>
                                                        @endforeach
                                                    </optgroup>
                                                @endif
                                            </select><br>

                                            @if (isset($login_role_id) && in_array($login_role_id, [4]))
                                                <input type="text" name="message" id="message" data-required="1"
                                                    class="form-control" placeholder="Enter Chauffeur Message"
                                                    value="" {{ $dispatch_time_status_check }} />
                                            @endif

                                            {{-- @if ($val->pick_up_date_time > date('Y-m-d H:i:s')) --}}
                                            <button type="submit" class="btn green"
                                                {{ $dispatch_time_status_check }}>Submit</button>
                                            {{-- @endif --}}

                                            {!! Form::close() !!}

                                            @if (isset($val->driver_process_status_id) && $val->driver_process_status_id != 1)
                                                <b>Status : </b><i>{{ $val->driver_process_status ?? '' }}</i>
                                            @endif
                                            @if (isset($login_role_id) && in_array($login_role_id, [1, 2, 6, 3, 5]))
                                                @if (isset($driverLocationTrackList) && !empty($driverLocationTrackList) && count($driverLocationTrackList) > 0)
                                                    <hr><a href="{{ url(ADMIN . '/booking/location/' . $val->id) }}">
                                                        Location</a>
                                                @endif
                                            @endif
                                            @if (isset($driverMessageInfo) && !empty($driverMessageInfo) && count($driverMessageInfo) > 0)
                                                <div class="mt-comment-info">
                                                    <br><i><a href="#driverMessageList_{{ $val->id }}"
                                                            data-ids="{{ $val->id }}" data-toggle="modal">
                                                            Message</a></i>
                                                </div>
                                            @endif
                                        </td>
                                        <td>
                                            @if (isset($login_role_id) && in_array($login_role_id, [1, 2, 3, 4, 5, 6, 7, 8]))
                                                <div class="btn-group pull-right">
                                                    <button class="btn green  btn-outline dropdown-toggle"
                                                        data-toggle="dropdown"> Actions <i
                                                            class="fa fa-angle-down"></i></button>
                                                    <ul class="dropdown-menu pull-right">
                                                        @if (isset($login_role_id) && in_array($login_role_id, [1, 2, 3, 5, 6, 7, 8]))
                                                            <li><a href="{{ url(ADMIN . '/booking/detail/' . $val->id) }}"
                                                                    target="_blank"><i class="fa fa-eye"></i> Detail </a>
                                                            </li>
                                                        @endif
                                                        @if (isset($login_role_id) && in_array($login_role_id, [4]) && $val->admin_charge_amt == 0 && $val->payment_status == 0)
                                                            <li><a href="{{ url(ADMIN . '/booking/detail/' . $val->id) }}"
                                                                    target="_blank"><i class="fa fa-eye"></i> Detail </a>
                                                            </li>
                                                        @endif
                                                        {{-- @if (in_array($login_role_id, [3]) && $val->driver_process_status_id == 8 && $val->confirm_status == 'Yes' && $segment_3 == 'completed' && $val->admin_charge_amt > 0)
                                                        <li><a href="{{ url(ADMIN.'/booking/invoice/'.$val->id) }}"><i class="fa fa-file"></i> Invoice </a></li>
                                        @elseif(isset($login_role_id) && in_array($login_role_id,[1,2,6,7,8]))
                                        <li><a href="{{ url(ADMIN.'/booking/invoice/'.$val->id) }}"><i class="fa fa-file"></i> Invoice </a></li>
                                        @endif --}}
                                                        @if (in_array($login_role_id, [1, 2, 6, 3, 7, 8]) &&
                                                                $val->driver_process_status_id == 8 &&
                                                                $val->confirm_status == 'Yes' &&
                                                                in_array($segment_3, ['completed', 'not_invoice', 'invoiced', 'payment_pending', 'payment_confirmed']) &&
                                                                $val->admin_charge_amt > 0)
                                                            <li><a href="{{ url(ADMIN . '/booking/invoice/' . $val->id) }}"><i
                                                                        class="fa fa-file"></i> Invoice </a></li>
                                                        @elseif(isset($login_role_id) && in_array($login_role_id, [1, 2, 6, 7, 8]))
                                                        @endif
                                                        {{-- <li><a href="#bookingDetail_{{ $val->id }}" data-ids="{{ $val->id }}" data-toggle="modal"> <i class="fa fa-eye"></i> Detail </a></li> --}}
                                                        @if (isset($login_role_id) && in_array($login_role_id, [1, 2]) && $val->driver_process_status_id != 8)
                                                            <li><a href="{{ url(ADMIN . '/booking/edit/' . $val->id) }}"> <i
                                                                        class="fa fa-edit"></i> Edit </a></li>
                                                        @elseif(isset($login_role_id) && in_array($login_role_id, [1, 2]) && $val->driver_process_status_id == 8)
                                                            <li><a href="{{ url(ADMIN . '/booking/edit/' . $val->id) }}"> <i
                                                                        class="fa fa-edit"></i> Edit </a></li>
                                                        @elseif(isset($login_role_id) && in_array($login_role_id, [3]) && $val->driver_process_status_id != 8)
                                                            @if (isset($val->confirm_status) && $val->confirm_status == 'No')
                                                                <li><a href="{{ url(ADMIN . '/booking/edit/' . $val->id) }}">
                                                                        <i class="fa fa-edit"></i> Edit </a></li>
                                                            @endif
                                                        @else
                                                        @endif

                                                        @if (isset($login_role_id) && in_array($login_role_id, [1, 2]) && $val->driver_process_status_id != 8)
                                                            <li><a href="#confirmDelete" data-ids="{{ $val->id }}"
                                                                    data-user="{{ $val->partner ?? '' }}"
                                                                    data-rel="delete" data-toggle="modal"
                                                                    data-title="Delete {{ $val->partner ?? '' }}"
                                                                    data-message='Are you sure you want to delete this row ?'><i
                                                                        class="fa fa-trash"></i> Delete </a>
                                                            </li>
                                                            <li><a href="#confirmUpdateAdminNote"
                                                                    data-ids="{{ $val->id }}"
                                                                    data-admin_ids="{{ $val->confirm_by }}"
                                                                    data-partner_ids="{{ $val->partner_id }}"
                                                                    data-user="{{ $val->admin_name ?? '' }}"
                                                                    data-rel="admin_note" data-toggle="modal"
                                                                    data-title="Update Admin Note"
                                                                    data-val="{{ $val->admin_note ?? '' }}"
                                                                    data-message='Are you sure you want to update admin note ?'><i
                                                                        class="fa fa-edit"></i> Update Admin Note</a>
                                                            </li>
                                                        @elseif(isset($login_role_id) && in_array($login_role_id, [3]) && $val->driver_process_status_id != 8)
                                                            @if (
                                                                $val->driver_process_status_id == 0 ||
                                                                    ($val->driver_process_status_id == 1 && $val->confirm_status != 'Cancel' && $val->confirm_status != 'Yes'))
                                                                <li><a href="#confirmDelete"
                                                                        data-ids="{{ $val->id }}"
                                                                        data-user="{{ $val->partner ?? '' }}"
                                                                        data-rel="delete" data-toggle="modal"
                                                                        data-title="Delete {{ $val->partner ?? '' }}"
                                                                        data-message='Are you sure you want to delete this row ?'><i
                                                                            class="fa fa-trash"></i> Delete </a>
                                                                </li>
                                                            @endif
                                                        @else
                                                        @endif
                                                        {{-- @if (in_array($login_role_id, [1, 2, 5, 8]) && $val->driver_process_status_id == 8 && $val->payment_invoice_status == 0 && $val->payment_status == 0 && $val->confirm_status == 'Yes' && in_array($segment_3, ['completed', 'not_invoice'])) --}}
                                                        @if (in_array($login_role_id, [1, 2, 5, 8]) &&
                                                                $val->driver_process_status_id == 8 &&
                                                                $val->confirm_status == 'Yes' &&
                                                                in_array($segment_3, ['completed', 'not_invoice']))
                                                            <li><a href="#confirmAddChargetoAdmin_{{ $val->id }}"
                                                                    data-ids="{{ $val->id }}"
                                                                    data-admin_ids="{{ $val->confirm_by }}"
                                                                    data-user="{{ $val->admin_name ?? '' }}"
                                                                    data-supplier_charge_amt="{{ $val->supplier_charge_amt ?? '' }}"
                                                                    data-supplier_tolls_amt="{{ $val->supplier_tolls_amt ?? '' }}"
                                                                    data-supplier_parking_amt="{{ $val->supplier_parking_amt ?? '' }}"
                                                                    data-supplier_driver_waiting_charge_amt_title="{{ $val->driver_waiting_charge_amt_title ?? '' }}"
                                                                    data-supplier_driver_waiting_charge_amt="{{ $val->driver_waiting_charge_amt ?? '' }}"
                                                                    data-supplier_driver_additional_amt_title="{{ $val->driver_additional_amt_title ?? '' }}"
                                                                    data-supplier_driver_additional_amt="{{ $val->driver_additional_amt ?? '' }}"
                                                                    data-supplier_driver_airport_transfer_charge_title="{{ $val->driver_airport_transfer_charge_title ?? '' }}"
                                                                    data-supplier_driver_airport_transfer_charge="{{ $val->driver_airport_transfer_charge ?? '' }}"
                                                                    data-supplier_driver_disposal_charge_title="{{ $val->driver_disposal_charge_title ?? '' }}"
                                                                    data-supplier_driver_disposal_charge="{{ $val->driver_disposal_charge ?? '' }}"
                                                                    data-supplier_driver_tolls_charge_title="{{ $val->driver_tolls_charge_title ?? '' }}"
                                                                    data-supplier_driver_tolls_charge="{{ $val->driver_tolls_charge ?? '' }}"
                                                                    data-supplier_driver_parking_charge_title="{{ $val->driver_parking_charge_title ?? '' }}"
                                                                    data-supplier_driver_parking_charge="{{ $val->driver_parking_charge ?? '' }}"
                                                                    data-supplier_driver_late_night_surcharge_title="{{ $val->driver_late_night_surcharge_title ?? '' }}"
                                                                    data-supplier_driver_late_night_surcharge="{{ $val->driver_late_night_surcharge ?? '' }}"
                                                                    data-supplier_driver_early_morning_surcharge_title="{{ $val->driver_early_morning_surcharge_title ?? '' }}"
                                                                    data-supplier_driver_early_morning_surcharge="{{ $val->driver_early_morning_surcharge ?? '' }}"
                                                                    data-supplier_driver_other_charge_title="{{ $val->driver_other_charge_title ?? '' }}"
                                                                    data-supplier_driver_other_charge="{{ $val->driver_other_charge ?? '' }}"
                                                                    data-supplier_driver_tax_title="{{ $val->driver_tax_title ?? '' }}"
                                                                    data-supplier_driver_tax="{{ $val->driver_tax ?? '' }}"
                                                                    data-rel="supplier_charge" data-toggle="modal"
                                                                    data-title="Create Invoice to {{ $val->admin_name ?? '' }}"
                                                                    data-message='Are you sure you want to add charge amount ?'><i
                                                                        class="fa fa-money"></i> Create Invoice to Momento
                                                                    jP by Supplier</a>
                                                            </li>
                                                        @endif
                                                        @if (in_array($login_role_id, [1, 2, 8]) &&
                                                                $val->driver_process_status_id == 8 &&
                                                                $val->confirm_status == 'Yes' &&
                                                                in_array($segment_3, ['completed', 'not_invoice']))
                                                            <li><a href="#confirmAddChargetoPartner_{{ $val->id }}"
                                                                    data-ids="{{ $val->id }}"
                                                                    data-admin_ids="{{ $val->confirm_by }}"
                                                                    data-partner_ids="{{ $val->partner_id }}"
                                                                    data-user="{{ $val->admin_name ?? '' }}"
                                                                    data-admin_charge_amt="{{ $val->admin_charge_amt ?? '' }}"
                                                                    data-supplier_charge_amt="{{ $val->supplier_charge_amt ?? '' }}"
                                                                    data-supplier_driver_waiting_charge_amt_title="{{ $val->driver_waiting_charge_amt_title ?? '' }}"
                                                                    data-supplier_driver_waiting_charge_amt="{{ $val->driver_waiting_charge_amt ?? '' }}"
                                                                    data-supplier_driver_additional_amt_title="{{ $val->driver_additional_amt_title ?? '' }}"
                                                                    data-supplier_driver_additional_amt="{{ $val->driver_additional_amt ?? '' }}"
                                                                    data-supplier_driver_airport_transfer_charge_title="{{ $val->driver_airport_transfer_charge_title ?? '' }}"
                                                                    data-supplier_driver_airport_transfer_charge="{{ $val->driver_airport_transfer_charge ?? '' }}"
                                                                    data-supplier_driver_disposal_charge_title="{{ $val->driver_disposal_charge_title ?? '' }}"
                                                                    data-supplier_driver_disposal_charge="{{ $val->driver_disposal_charge ?? '' }}"
                                                                    data-supplier_driver_tolls_charge_title="{{ $val->driver_tolls_charge_title ?? '' }}"
                                                                    data-supplier_driver_tolls_charge="{{ $val->driver_tolls_charge ?? '' }}"
                                                                    data-supplier_driver_parking_charge_title="{{ $val->driver_parking_charge_title ?? '' }}"
                                                                    data-supplier_driver_parking_charge="{{ $val->driver_parking_charge ?? '' }}"
                                                                    data-supplier_driver_late_night_surcharge_title="{{ $val->driver_late_night_surcharge_title ?? '' }}"
                                                                    data-supplier_driver_late_night_surcharge="{{ $val->driver_late_night_surcharge ?? '' }}"
                                                                    data-supplier_driver_early_morning_surcharge_title="{{ $val->driver_early_morning_surcharge_title ?? '' }}"
                                                                    data-supplier_driver_early_morning_surcharge="{{ $val->driver_early_morning_surcharge ?? '' }}"
                                                                    data-supplier_driver_other_charge_title="{{ $val->driver_other_charge_title ?? '' }}"
                                                                    data-supplier_driver_other_charge="{{ $val->driver_other_charge ?? '' }}"
                                                                    data-supplier_driver_tax_title="{{ $val->driver_tax_title ?? '' }}"
                                                                    data-supplier_driver_tax="{{ $val->driver_tax ?? '' }}"
                                                                    data-rel="admin_charge" data-toggle="modal"
                                                                    data-title="Create Invoice to {{ $val->partner ?? '' }} {{ $val->partner_email ?? '' }}"
                                                                    data-message='Are you sure you want to add charge amount ?'><i
                                                                        class="fa fa-money"></i> Create Invoice to
                                                                    Partner</a>
                                                            </li>
                                                        @endif
                                                        @if (in_array($login_role_id, [1, 2, 4, 8]) &&
                                                                $val->driver_process_status_id == 8 &&
                                                                $val->confirm_status == 'Yes' &&
                                                                !in_array($segment_3, ['not_invoice', 'invoiced', 'payment_pending', 'payment_confirmed']))
                                                            <li><a href="#confirmAddChargetoSupplierByDriver_{{ $val->id }}"
                                                                    data-ids="{{ $val->id }}"
                                                                    data-admin_ids="{{ $val->confirm_by }}"
                                                                    data-user="{{ $val->admin_name ?? '' }}"
                                                                    data-driver_waiting_charge_amt_title="{{ $val->driver_waiting_charge_amt_title ?? '' }}"
                                                                    data-driver_waiting_charge_amt="{{ $val->driver_waiting_charge_amt ?? '' }}"
                                                                    data-driver_additional_amt_title="{{ $val->driver_additional_amt_title ?? '' }}"
                                                                    data-driver_additional_amt="{{ $val->driver_additional_amt ?? '' }}"
                                                                    data-driver_airport_transfer_charge_title="{{ $val->driver_airport_transfer_charge_title ?? '' }}"
                                                                    data-driver_airport_transfer_charge="{{ $val->driver_airport_transfer_charge ?? '' }}"
                                                                    data-driver_disposal_charge_title="{{ $val->driver_disposal_charge_title ?? '' }}"
                                                                    data-driver_disposal_charge="{{ $val->driver_disposal_charge ?? '' }}"
                                                                    data-driver_tolls_charge_title="{{ $val->driver_tolls_charge_title ?? '' }}"
                                                                    data-driver_tolls_charge="{{ $val->driver_tolls_charge ?? '' }}"
                                                                    data-driver_parking_charge_title="{{ $val->driver_parking_charge_title ?? '' }}"
                                                                    data-driver_parking_charge="{{ $val->driver_parking_charge ?? '' }}"
                                                                    data-driver_late_night_surcharge_title="{{ $val->driver_late_night_surcharge_title ?? '' }}"
                                                                    data-driver_late_night_surcharge="{{ $val->driver_late_night_surcharge ?? '' }}"
                                                                    data-driver_early_morning_surcharge_title="{{ $val->driver_early_morning_surcharge_title ?? '' }}"
                                                                    data-driver_early_morning_surcharge="{{ $val->driver_early_morning_surcharge ?? '' }}"
                                                                    data-driver_other_charge_title="{{ $val->driver_other_charge_title ?? '' }}"
                                                                    data-driver_other_charge="{{ $val->driver_other_charge ?? '' }}"
                                                                    data-driver_tax_title="{{ $val->driver_tax_title ?? '' }}"
                                                                    data-driver_tax="{{ $val->driver_tax ?? '' }}"
                                                                    data-rel="driver_extra_charge" data-toggle="modal"
                                                                    data-title="Create Invoice to Supplier by Chauffeur"
                                                                    data-message='Are you sure you want to add extra charge amount ?'><i
                                                                        class="fa fa-money"></i> Create Extra Invoice to
                                                                    Supplier by Chauffeur</a>
                                                            </li>
                                                        @endif
                                                        @if (in_array($login_role_id, [1, 2, 8]) &&
                                                                $val->driver_process_status_id == 8 &&
                                                                $val->payment_invoice_status == 1 &&
                                                                $val->confirm_status == 'Yes' &&
                                                                in_array($segment_3, ['invoiced', 'payment_pending']))
                                                            <li><a href="#confirmPayment_{{ $val->id }}"
                                                                    data-ids="{{ $val->id }}"
                                                                    data-admin_ids="{{ $val->confirm_by }}"
                                                                    data-partner_ids="{{ $val->partner_id }}"
                                                                    data-user="{{ $val->admin_name ?? '' }}"
                                                                    data-payment_status="{{ $val->payment_status ?? 0 }}"
                                                                    data-rel="payment_status" data-toggle="modal"
                                                                    data-title="Payment Status"
                                                                    data-message='Are you sure you want to change payment status ?'><i
                                                                        class="fa fa-money"></i> Payment Status</a>
                                                            </li>
                                                        @endif
                                                    </ul>
                                                </div>
                                            @endif
                                        </td>
                                    </tr>

                                    <script>
                                        $(document).ready(function() {
                                            var supplier_id = $("#supplier_check_id_{{ $val->id }}").val();
                                            var driver_id = $("#driver_check_id_{{ $val->id }}").val();
                                            $.ajax({
                                                type: "POST",
                                                url: js_base_url + "/booking/show_driver_list",
                                                headers: {
                                                    'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
                                                },
                                                data: {
                                                    'supplier_id': supplier_id
                                                },
                                                success: function(response) {
                                                    if (Object.keys(response).length === 0) {
                                                        $('#driver_check_id_{{ $val->id }}').append(
                                                            '<option value="">No Chauffeur Available</option>');
                                                    } else {
                                                        $('#driver_check_id_{{ $val->id }}').html('');
                                                        $('#driver_check_id_{{ $val->id }}').append(
                                                            '<option value="" readonly>-Select Chauffeur-</option>');
                                                        $.each(JSON.parse(response), function(key, val) {
                                                            if (val.id == driver_id) {
                                                                var select_item = 'selected';
                                                            } else {
                                                                var select_item = '';
                                                            }
                                                            $('#driver_check_id_{{ $val->id }}').append(
                                                                '<option value="' + val.id + '" ' + select_item + ' >' + val
                                                                .name + '</option>');
                                                        })
                                                    }
                                                }
                                            });
                                        });

                                        $("#supplier_check_id_{{ $val->id }}").change(function() {
                                            var supplier_id = $("#supplier_check_id_{{ $val->id }}").val();
                                            var bookingId = {{ $val->id }}


                                            $("#supplier_check_id_" + bookingId + "_" + bookingId).val(supplier_id);

                                            if (supplier_id != '') {
                                                $("#supplier_check_id_preview_{{ $val->id }}").val(supplier_id);
                                                $("#supplier_check_id_previews_{{ $val->id }}").html(supplier_id);
                                                $("#supplier_check_id_{{ $val->id }}_{{ $val->id }}").val(supplier_id);
                                                // $('#ajax_supplier_check_id_booking_email_preview_modal_{{ $val->id }}').modal('show');
                                                $("#ajax_supplier_check_id_booking_email_preview_modal_" + bookingId)
                                                    .find(".reservation-message")
                                                    .html('<p style="color: green;"> Reserve </p>');
                                                $('#ajax_supplier_check_id_booking_email_preview_modal_' + bookingId).modal('show');

                                            }
                                        });

                                        $("#driver_check_id_{{ $val->id }}").change(function() {
                                            var driver_id = $("#driver_check_id_{{ $val->id }}").val();
                                            if (driver_id != '') {
                                                // alert('alert');
                                                // alert($bookingInfo->id);
                                                // alert($bookingInfo->id);

                                                // $("#driver_check_id_preview_{{ $val->id }}").val(driver_id);
                                                // $("#driver_check_id_previews_{{ $val->id }}").html(driver_id);
                                                // $("#driver_check_id_{{ $val->id }}_{{ $val->id }}").val(driver_id);
                                                // $('#ajax_driver_check_id_booking_email_preview_modal_{{ $val->id }}').modal('show');
                                            }
                                        });

                                        $("#supplier_check_id_{{ $val->id }}").change(function() {
                                            var supplier_id = $("#supplier_check_id_{{ $val->id }}").val();
                                            var driver_id = $("#driver_check_id_{{ $val->id }}").val();
                                            $.ajax({
                                                type: "POST",
                                                url: js_base_url + "/booking/show_driver_list",
                                                headers: {
                                                    'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
                                                },
                                                data: {
                                                    'supplier_id': supplier_id
                                                },
                                                success: function(response) {
                                                    if (Object.keys(response).length === 0) {
                                                        $('#driver_check_id_{{ $val->id }}').append(
                                                            '<option value="">No Chauffeur Available</option>');
                                                    } else {
                                                        $('#driver_check_id_{{ $val->id }}').html('');
                                                        $('#driver_check_id_{{ $val->id }}').append(
                                                            '<option value="" readonly>-Select Chauffeur-</option>');
                                                        $.each(JSON.parse(response), function(key, val) {
                                                            if (val.id == driver_id) {
                                                                var select_item = 'selected';
                                                            } else {
                                                                var select_item = '';
                                                            }
                                                            $('#driver_check_id_{{ $val->id }}').append(
                                                                '<option value="' + val.id + '" ' + select_item + ' >' + val
                                                                .name + '</option>');
                                                        })

                                                    }
                                                }
                                            });
                                        });


                                        $(document).ready(function() {
                                            var supplier_id = $("#supplier_check_id_{{ $val->id }}").val();
                                            var vehicle_type_id = $("#vehicle_type_id_{{ $val->id }}").val();
                                            $.ajax({
                                                type: "POST",
                                                url: js_base_url + "/booking/show_vehicle_list_by_supplier",
                                                headers: {
                                                    'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
                                                },
                                                data: {
                                                    'supplier_id': supplier_id,
                                                    'vehicle_type_id': vehicle_type_id
                                                },
                                                success: function(response) {
                                                    if (Object.keys(response).length === 0) {
                                                        $('#vehicle_registration_no_{{ $val->id }}').append(
                                                            '<option value="">No Plate No. Available</option>');
                                                    } else {
                                                        $('#vehicle_registration_no_{{ $val->id }}').html('');
                                                        $('#vehicle_registration_no_{{ $val->id }}').append(
                                                            '<option value="">-Select Plate No-</option>');
                                                        $.each(JSON.parse(response), function(key, val) {
                                                            if (val.created_by == supplier_id) {
                                                                var select_item = 'selected';
                                                            } else {
                                                                var select_item = '';
                                                            }
                                                            $('#vehicle_registration_no_{{ $val->id }}').append(
                                                                '<option value="' + val.registration_no + '" ' +
                                                                select_item + ' >' + val.registration_no + '</option>');
                                                        })
                                                    }
                                                }
                                            });
                                        });
                                        $("#supplier_check_id_{{ $val->id }}").change(function() {
                                            var supplier_id = $("#supplier_check_id_{{ $val->id }}").val();
                                            var vehicle_type_id = $("#vehicle_type_id_{{ $val->id }}").val();
                                            $.ajax({
                                                type: "POST",
                                                url: js_base_url + "/booking/show_vehicle_list_by_supplier",
                                                headers: {
                                                    'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
                                                },
                                                data: {
                                                    'supplier_id': supplier_id,
                                                    'vehicle_type_id': vehicle_type_id
                                                },
                                                success: function(response) {
                                                    if (Object.keys(response).length === 0) {
                                                        $('#vehicle_registration_no_{{ $val->id }}').append(
                                                            '<option value="">No Plate No. Available</option>');
                                                    } else {
                                                        $('#vehicle_registration_no_{{ $val->id }}').html('');
                                                        $('#vehicle_registration_no_{{ $val->id }}').append(
                                                            '<option value="" readonly>-Select Plate No-</option>');
                                                        $.each(JSON.parse(response), function(key, val) {
                                                            if (val.created_by == supplier_id) {
                                                                var select_item = 'selected';
                                                            } else {
                                                                var select_item = '';
                                                            }
                                                            $('#vehicle_registration_no_{{ $val->id }}').append(
                                                                '<option value="' + val.registration_no + '" ' +
                                                                select_item + ' >' + val.registration_no + '</option>');
                                                        })
                                                    }
                                                }
                                            });
                                        });

                                        $("#driver_check_id_{{ $val->id }}").change(function() {
                                            var pick_up_date_time = $("#pick_up_date_time_{{ $val->id }}").val();
                                            var supplier_id = $("#supplier_id_{{ $val->id }}").val();
                                            var driver_id = $("#driver_check_id_{{ $val->id }}").val();
                                            $.ajax({
                                                type: "POST",
                                                url: js_base_url + "/booking/show_driver_available",
                                                headers: {
                                                    'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
                                                },
                                                data: {
                                                    'pick_up_date_time': pick_up_date_time,
                                                    'supplier_id': supplier_id,
                                                    'driver_id': driver_id
                                                },
                                                success: function(response) {
                                                    if (driver_id != '') {
                                                        if (response > 0) {
                                                            toastr.error(
                                                                'Selected Chauffeur is already occupied. You can not assigned in same date',
                                                                '', positionsClass);
                                                            return false;
                                                        } else {
                                                            toastr.success('Selected Chauffeur is not occupied you can assigned.', '',
                                                                positionsClass);
                                                            return true;
                                                        }
                                                    }
                                                }
                                            });
                                        });

                                        $("#vehicle_registration_no_{{ $val->id }}").change(function() {
                                            var pick_up_date_time = $("#pick_up_date_time_{{ $val->id }}").val();
                                            var supplier_id = $("#supplier_id_{{ $val->id }}").val();
                                            var vehicle_registration_no = $("#vehicle_registration_no_{{ $val->id }}").val();
                                            $.ajax({
                                                type: "POST",
                                                url: js_base_url + "/booking/show_vehicle_registration_no_available",
                                                headers: {
                                                    'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
                                                },
                                                data: {
                                                    'pick_up_date_time': pick_up_date_time,
                                                    'supplier_id': supplier_id,
                                                    'vehicle_registration_no': vehicle_registration_no
                                                },
                                                success: function(response) {
                                                    if (vehicle_registration_no != '') {
                                                        if (response > 0) {
                                                            toastr.error(
                                                                'Selected No. Plate is already occupied. You can not assigned in same date',
                                                                '', positionsClass);
                                                            return false;
                                                        } else {
                                                            toastr.success('Selected No. Plate is not occupied you can assigned.', '',
                                                                positionsClass);
                                                            return true;
                                                        }
                                                    }
                                                }
                                            });
                                        });

                                        $("#confirm_status_booking_partner_{{ $val->id }}").change(function() {
                                            var confirm_status_booking = $("#confirm_status_booking_partner_{{ $val->id }}").val();
                                            if (confirm_status_booking == 'Cancel') {
                                                $('#ajax_cancel_status_booking_email_preview_modal_{{ $val->id }}').modal('show');
                                            } else {}
                                        });
                                        $("#confirm_status_booking_{{ $val->id }}").change(function() {
                                            var confirm_status_booking = $("#confirm_status_booking_{{ $val->id }}").val();
                                            if (confirm_status_booking == 'Yes') {
                                                $('#ajax_confirm_status_booking_email_preview_modal_{{ $val->id }}').modal('show');
                                            } else if (confirm_status_booking == 'Cancel') {
                                                $('#ajax_cancel_status_booking_email_preview_modal_{{ $val->id }}').modal('show');
                                            } else {}
                                        });

                                        // $("#driver_process_status_test_id_{{ $val->id }}_{{ $val->id }}").change(function() {
                                        //     var ids = {{ $val->id }};
                                        //     var driver_process_status_ids = $("#driver_process_status_id_{{ $val->id }}_{{ $val->id }}").val();
                                        //     if (driver_process_status_ids == 7) {
                                        //         $("#ids").val(ids);
                                        //         $("#driver_process_status_ids").val(driver_process_status_ids);
                                        //         $('#additionalStopModal').modal('show');
                                        //     }
                                        // });

                                        @if (in_array($login_role_id, [1, 2, 6, 7, 8]))
                                            $("#driver_process_status_id_{{ $val->id }}_{{ $val->id }}_{{ $val->id }}").change(
                                                function() {
                                                    var ids = {{ $val->id }};
                                                    var driver_process_status_id = $(
                                                        "#driver_process_status_id_{{ $val->id }}_{{ $val->id }}_{{ $val->id }}"
                                                        ).val();
                                                    // console.log('ids : ' +ids);
                                                    // console.log('driver_process_status_id : ' +driver_process_status_id);
                                                    // alert(driver_process_status_id);
                                                    if (driver_process_status_id == 2) {
                                                        $(".driver_process_status_title_{{ $val->id }}_{{ $val->id }}").html(
                                                            "Chauffeur Dispatch Email Preview");
                                                        $("#ids_dispatch_val_{{ $val->id }}_{{ $val->id }}_{{ $val->id }}").val(
                                                            ids);
                                                        $("#driver_process_status_id_dispatch_val_{{ $val->id }}_{{ $val->id }}_{{ $val->id }}")
                                                            .val(driver_process_status_id);
                                                        $('#ajax_driver_dispatch_email_preview_modal_{{ $val->id }}').modal('show');
                                                    } else if (driver_process_status_id == 3) {
                                                        $(".driver_process_status_title_{{ $val->id }}_{{ $val->id }}").html(
                                                            "Chauffeur On The Way Email Preview");
                                                        $("#ids_on_the_way_val_{{ $val->id }}_{{ $val->id }}_{{ $val->id }}").val(
                                                            ids);
                                                        $("#driver_process_status_id_on_the_way_val_{{ $val->id }}_{{ $val->id }}_{{ $val->id }}")
                                                            .val(driver_process_status_id);
                                                        $('#ajax_driver_on_the_way_email_preview_modal_{{ $val->id }}').modal('show');
                                                    } else if (driver_process_status_id == 4) {
                                                        $(".driver_process_status_title_{{ $val->id }}_{{ $val->id }}").html(
                                                            "Chauffeur On Site Email Preview");
                                                        $("#ids_on_site_val_{{ $val->id }}_{{ $val->id }}_{{ $val->id }}").val(
                                                        ids);
                                                        $("#driver_process_status_id_on_site_val_{{ $val->id }}_{{ $val->id }}_{{ $val->id }}")
                                                            .val(driver_process_status_id);
                                                        $('#ajax_driver_on_site_email_preview_modal_{{ $val->id }}').modal('show');
                                                    } else if (driver_process_status_id == 5) {
                                                        $(".driver_process_status_title_{{ $val->id }}_{{ $val->id }}").html(
                                                            "Chauffeur PAX Met Email Preview");
                                                        $("#ids_pax_met_val_{{ $val->id }}_{{ $val->id }}_{{ $val->id }}").val(
                                                        ids);
                                                        $("#driver_process_status_id_pax_met_val_{{ $val->id }}_{{ $val->id }}_{{ $val->id }}")
                                                            .val(driver_process_status_id);
                                                        $('#ajax_driver_pax_met_email_preview_modal_{{ $val->id }}').modal('show');
                                                    } else if (driver_process_status_id == 6) {
                                                        $(".driver_process_status_title_{{ $val->id }}_{{ $val->id }}").html(
                                                            "Chauffeur PAX On Board Email Preview");
                                                        $("#ids_pax_on_board_val_{{ $val->id }}_{{ $val->id }}_{{ $val->id }}")
                                                            .val(ids);
                                                        $("#driver_process_status_id_pax_on_board_val_{{ $val->id }}_{{ $val->id }}_{{ $val->id }}")
                                                            .val(driver_process_status_id);
                                                        $('#ajax_driver_pax_on_board_email_preview_modal_{{ $val->id }}').modal('show');
                                                    } else if (driver_process_status_id == 7) {
                                                        $(".driver_process_status_title_{{ $val->id }}_{{ $val->id }}").html(
                                                            "Chauffeur Additinal Stop Email Preview");
                                                        $("#ids_additional_stop_val_{{ $val->id }}_{{ $val->id }}_{{ $val->id }}")
                                                            .val(ids);
                                                        $("#driver_process_status_id_additional_stop_val_{{ $val->id }}_{{ $val->id }}_{{ $val->id }}")
                                                            .val(driver_process_status_id);
                                                        $('#ajax_driver_additional_stop_email_preview_modal_{{ $val->id }}').modal('show');
                                                    } else if (driver_process_status_id == 8) {
                                                        $(".driver_process_status_title_{{ $val->id }}_{{ $val->id }}").html(
                                                            "Chauffeur Service Completed Email Preview");
                                                        $("#ids_service_completed_val_{{ $val->id }}_{{ $val->id }}_{{ $val->id }}")
                                                            .val(ids);
                                                        $("#driver_process_status_id_service_completed_val_{{ $val->id }}_{{ $val->id }}_{{ $val->id }}")
                                                            .val(driver_process_status_id);
                                                        $('#ajax_driver_service_completed_email_preview_modal_{{ $val->id }}').modal('show');
                                                    } else {

                                                    }
                                                    if (driver_process_status_id == '') {}
                                                });
                                        @endif
                                    </script>
                                    @include('backend.booking.ajax_booking_detail_modal')
                                    @if (in_array($login_role_id, [1, 2, 6, 7, 8, 3, 4, 5]))
                                        @include('backend.booking.ajax_booking_driver_message_list_modal')
                                    @endif
                                    @if (in_array($login_role_id, [1, 2, 7, 8, 5]))
                                        @include('backend.booking.ajax_booking_supplier_charge_to_admin_modal')
                                    @endif
                                    @if (in_array($login_role_id, [1, 2, 8, 4]))
                                        @include('backend.booking.ajax_booking_driver_charge_to_supplier_modal')
                                    @endif
                                    @if (in_array($login_role_id, [3, 5]))
                                        @include('backend.booking.ajax_cancel_status_booking_email_preview_modal')
                                    @endif
                                    @if (in_array($login_role_id, [1, 2, 6, 7, 8]))
                                        @include('backend.booking.ajax_booking_admin_charge_to_partner_modal')
                                        @include('backend.booking.ajax_booking_admin_payment_status_to_partner_modal')
                                        @include('backend.booking.ajax_confirm_status_booking_email_preview_modal')
                                        @include('backend.booking.ajax_cancel_status_booking_email_preview_modal')
                                        @include('backend.booking.ajax_supplier_choose_booking_email_preview_modal')

                                        @include('backend.booking.ajax_driver_choose_booking_email_preview_modal')
                                        @include('backend.booking.ajax_driver_process_status_choose_booking_email_preview_modal')

                                        @include('backend.booking.ajax_driver_dispatch_email_preview_modal')
                                        @include('backend.booking.ajax_driver_on_the_way_email_preview_modal')
                                        @include('backend.booking.ajax_driver_on_site_email_preview_modal')
                                        @include('backend.booking.ajax_driver_pax_met_email_preview_modal')
                                        @include('backend.booking.ajax_driver_pax_on_board_email_preview_modal')
                                        @include('backend.booking.ajax_driver_additional_stop_email_preview_modal')
                                        @include('backend.booking.ajax_driver_service_completed_email_preview_modal')
                                    @endif
                                    @include('backend.booking.ajax_booking_additional_stop_modal')

                                    <script>
                                        $("#confirmAddChargetoAdmin_{{ $val->id }}").on("show.bs.modal", function(e) {
                                            //e.preventDefault();
                                            var button = $(e.relatedTarget);
                                            // alert(button);
                                            // console.log(button.data('ids'));
                                            var ids = button.data("ids");
                                            var admin_ids = button.data("admin_ids");
                                            // var title = button.data('user');

                                            var supplier_charge_amt = button.data("supplier_charge_amt");
                                            var supplier_tolls_amt = button.data("supplier_tolls_amt");
                                            var supplier_parking_amt = button.data("supplier_parking_amt");

                                            var driver_waiting_charge_amt_title = button.data("supplier_driver_waiting_charge_amt_title");
                                            var driver_waiting_charge_amt = button.data("supplier_driver_waiting_charge_amt");
                                            var driver_additional_amt_title = button.data("supplier_driver_additional_amt_title");
                                            var driver_additional_amt = button.data("supplier_driver_additional_amt");
                                            var driver_airport_transfer_charge_title = button.data("supplier_driver_airport_transfer_charge_title");
                                            var driver_airport_transfer_charge = button.data("supplier_driver_airport_transfer_charge");
                                            var driver_disposal_charge_title = button.data("supplier_driver_disposal_charge_title");
                                            var driver_disposal_charge = button.data("supplier_driver_disposal_charge");
                                            var driver_tolls_charge_title = button.data("supplier_driver_tolls_charge_title");
                                            var driver_tolls_charge = button.data("supplier_driver_tolls_charge");
                                            var driver_parking_charge_title = button.data("supplier_driver_parking_charge_title");
                                            var driver_parking_charge = button.data("supplier_driver_parking_charge");
                                            var driver_late_night_surcharge_title = button.data("supplier_driver_late_night_surcharge_title");
                                            var driver_late_night_surcharge = button.data("supplier_driver_late_night_surcharge");
                                            var driver_early_morning_surcharge_title = button.data("supplier_driver_early_morning_surcharge_title");
                                            var driver_early_morning_surcharge = button.data("supplier_driver_early_morning_surcharge");
                                            var driver_other_charge_title = button.data("supplier_driver_other_charge_title");
                                            var driver_other_charge = button.data("supplier_driver_other_charge");
                                            var driver_tax_title = button.data("supplier_driver_tax_title");
                                            var driver_tax = button.data("supplier_driver_tax");


                                            // Pass form reference to modal for submission on yes/ok
                                            var form = $(e.relatedTarget).closest("form");
                                            $(this).find(".modal-footer #confirm").data("form", form);
                                            $(".hidden_booking_ids").html(ids);
                                            $("#hidden_booking_id").val(ids);
                                            $("#hidden_admin_ids").val(admin_ids);

                                            $("#sca_supplier_charge_amt_{{ $val->id }}").val(supplier_charge_amt);

                                            $("#sca_supplier_tolls_amt_{{ $val->id }}").val(supplier_tolls_amt);
                                            $("#sca_supplier_parking_amt_{{ $val->id }}").val(supplier_parking_amt);

                                            $("#sca_supplier_driver_waiting_charge_amt_title_{{ $val->id }}").val(
                                                driver_waiting_charge_amt_title);
                                            $("#sca_supplier_driver_waiting_charge_amt_{{ $val->id }}").val(driver_waiting_charge_amt);
                                            $("#sca_supplier_driver_additional_amt_title_{{ $val->id }}").val(driver_additional_amt_title);
                                            $("#sca_supplier_driver_additional_amt_{{ $val->id }}").val(driver_additional_amt);
                                            $("#sca_supplier_driver_airport_transfer_charge_title_{{ $val->id }}").val(
                                                driver_airport_transfer_charge_title);
                                            $("#sca_supplier_driver_airport_transfer_charge_{{ $val->id }}").val(
                                                driver_airport_transfer_charge);
                                            $("#sca_supplier_driver_disposal_charge_title_{{ $val->id }}").val(driver_disposal_charge_title);
                                            $("#sca_supplier_driver_disposal_charge_{{ $val->id }}").val(driver_disposal_charge);
                                            $("#sca_supplier_driver_tolls_charge_title_{{ $val->id }}").val(driver_tolls_charge_title);
                                            $("#sca_supplier_driver_tolls_charge_{{ $val->id }}").val(driver_tolls_charge);
                                            $("#sca_supplier_driver_parking_charge_title_{{ $val->id }}").val(driver_parking_charge_title);
                                            $("#sca_supplier_driver_parking_charge_{{ $val->id }}").val(driver_parking_charge);
                                            $("#sca_supplier_driver_late_night_surcharge_title_{{ $val->id }}").val(
                                                driver_late_night_surcharge_title);
                                            $("#sca_supplier_driver_late_night_surcharge_{{ $val->id }}").val(driver_late_night_surcharge);
                                            $("#sca_supplier_driver_early_morning_surcharge_title_{{ $val->id }}").val(
                                                driver_early_morning_surcharge_title);
                                            $("#sca_supplier_driver_early_morning_surcharge_{{ $val->id }}").val(
                                                driver_early_morning_surcharge);
                                            $("#sca_supplier_driver_other_charge_title_{{ $val->id }}").val(driver_other_charge_title);
                                            $("#sca_supplier_driver_other_charge_{{ $val->id }}").val(driver_other_charge);
                                            $("#sca_supplier_driver_tax_title_{{ $val->id }}").val(driver_tax_title);
                                            $("#sca_supplier_driver_tax_{{ $val->id }}").val(driver_tax);
                                        });
                                        $("#confirmAddChargetoAdmin_{{ $val->id }}")
                                            .find(".modal-footer #confirm_yes")
                                            .on("click", function() {
                                                //$(this).data('form').submit();
                                                var id = $("#hidden_booking_id").val();
                                                var admin_ids = $("#hidden_admin_ids").val();
                                                // var hidden_title = $("#hidden_title").val();
                                                var supplier_charge_amt = $("#sca_supplier_charge_amt_{{ $val->id }}").val();

                                                var supplier_tolls_amt = $("#sca_supplier_tolls_amt_{{ $val->id }}").val();
                                                var supplier_parking_amt = $("#sca_supplier_parking_amt_{{ $val->id }}").val();

                                                var driver_waiting_charge_amt_title = $(
                                                    "#sca_supplier_driver_waiting_charge_amt_title_{{ $val->id }}").val();
                                                var driver_waiting_charge_amt = $("#sca_supplier_driver_waiting_charge_amt_{{ $val->id }}")
                                            .val();
                                                var driver_additional_amt_title = $("#sca_supplier_driver_additional_amt_title_{{ $val->id }}")
                                                    .val();
                                                var driver_additional_amt = $("#sca_supplier_driver_additional_amt_{{ $val->id }}").val();
                                                var driver_airport_transfer_charge_title = $(
                                                    "#sca_supplier_driver_airport_transfer_charge_title_{{ $val->id }}").val();
                                                var driver_airport_transfer_charge = $(
                                                    "#sca_supplier_driver_airport_transfer_charge_{{ $val->id }}").val();
                                                var driver_disposal_charge_title = $("#sca_supplier_driver_disposal_charge_title_{{ $val->id }}")
                                                    .val();
                                                var driver_disposal_charge = $("#sca_supplier_driver_disposal_charge_{{ $val->id }}").val();
                                                var driver_tolls_charge_title = $("#sca_supplier_driver_tolls_charge_title_{{ $val->id }}")
                                            .val();
                                                var driver_tolls_charge = $("#sca_supplier_driver_tolls_charge_{{ $val->id }}").val();
                                                var driver_parking_charge_title = $("#sca_supplier_driver_parking_charge_title_{{ $val->id }}")
                                                    .val();
                                                var driver_parking_charge = $("#sca_supplier_driver_parking_charge_{{ $val->id }}").val();
                                                var driver_late_night_surcharge_title = $(
                                                    "#sca_supplier_driver_late_night_surcharge_title_{{ $val->id }}").val();
                                                var driver_late_night_surcharge = $("#sca_supplier_driver_late_night_surcharge_{{ $val->id }}")
                                                    .val();
                                                var driver_early_morning_surcharge_title = $(
                                                    "#sca_supplier_driver_early_morning_surcharge_title_{{ $val->id }}").val();
                                                var driver_early_morning_surcharge = $(
                                                    "#sca_supplier_driver_early_morning_surcharge_{{ $val->id }}").val();
                                                var driver_other_charge_title = $("#sca_supplier_driver_other_charge_title_{{ $val->id }}")
                                            .val();
                                                var driver_other_charge = $("#sca_supplier_driver_other_charge_{{ $val->id }}").val();
                                                var driver_tax_title = $("#sca_supplier_driver_tax_title_{{ $val->id }}").val();
                                                var driver_tax = $("#sca_supplier_driver_tax_{{ $val->id }}").val();
                                                // var thi = $(this);

                                                // console.log(id);
                                                // console.log(admin_ids);
                                                // return false;

                                                // if(supplier_charge_amt == '' || supplier_charge_amt == 0){
                                                //     toastr.error("This field is required", "", positionsClass);
                                                //     $('#sca_supplier_charge_amt_{{ $val->id }}').css('border-color', "red");
                                                //     return false;
                                                // }else{
                                                //     $('#sca_supplier_charge_amt_{{ $val->id }}').removeAttr("style");
                                                // }
                                                if ((driver_waiting_charge_amt_title == '' && (driver_waiting_charge_amt != '' &&
                                                        driver_waiting_charge_amt != 0)) || (driver_waiting_charge_amt_title != '' && (
                                                        driver_waiting_charge_amt == ''))) {
                                                    toastr.error("This field is required", "", positionsClass);
                                                    if (driver_waiting_charge_amt_title == '') {
                                                        $('#sca_supplier_driver_waiting_charge_amt_title_{{ $val->id }}').css('border-color',
                                                            "red");
                                                        return false;
                                                    }
                                                    if (driver_waiting_charge_amt == '') {
                                                        $('#sca_supplier_driver_waiting_charge_amt_{{ $val->id }}').css('border-color', "red");
                                                        return false;
                                                    }
                                                } else {
                                                    $('#sca_supplier_driver_waiting_charge_amt_title_{{ $val->id }}').removeAttr("style");
                                                    $('#sca_supplier_driver_waiting_charge_amt_{{ $val->id }}').removeAttr("style");
                                                }
                                                if ((driver_additional_amt_title == '' && (driver_additional_amt != '' && driver_additional_amt !=
                                                    0)) || (driver_additional_amt_title != '' && (driver_additional_amt == ''))) {
                                                    toastr.error("This field is required", "", positionsClass);
                                                    if (driver_additional_amt_title == '') {
                                                        $('#sca_supplier_driver_additional_amt_title_{{ $val->id }}').css('border-color', "red");
                                                        return false;
                                                    }
                                                    if (driver_additional_amt == '') {
                                                        $('#sca_supplier_driver_additional_amt_{{ $val->id }}').css('border-color', "red");
                                                        return false;
                                                    }
                                                } else {
                                                    $('#sca_supplier_driver_additional_amt_title_{{ $val->id }}').removeAttr("style");
                                                    $('#sca_supplier_driver_additional_amt_{{ $val->id }}').removeAttr("style");
                                                }
                                                if ((driver_airport_transfer_charge_title == '' && (driver_airport_transfer_charge != '' &&
                                                        driver_airport_transfer_charge != 0)) || (driver_airport_transfer_charge_title != '' && (
                                                        driver_airport_transfer_charge == ''))) {
                                                    toastr.error("This field is required", "", positionsClass);
                                                    if (driver_airport_transfer_charge_title == '') {
                                                        $('#sca_supplier_driver_airport_transfer_charge_title_{{ $val->id }}').css(
                                                            'border-color', "red");
                                                        return false;
                                                    }
                                                    if (driver_airport_transfer_charge == '') {
                                                        $('#sca_supplier_driver_airport_transfer_charge_{{ $val->id }}').css('border-color',
                                                            "red");
                                                        return false;
                                                    }
                                                } else {
                                                    $('#sca_supplier_driver_airport_transfer_charge_title_{{ $val->id }}').removeAttr("style");
                                                    $('#sca_supplier_driver_airport_transfer_charge_{{ $val->id }}').removeAttr("style");
                                                }
                                                if ((driver_disposal_charge_title == '' && (driver_disposal_charge != '' && driver_disposal_charge !=
                                                        0)) || (driver_disposal_charge_title != '' && (driver_disposal_charge == ''))) {
                                                    toastr.error("This field is required", "", positionsClass);
                                                    if (driver_disposal_charge_title == '') {
                                                        $('#sca_supplier_driver_disposal_charge_title_{{ $val->id }}').css('border-color',
                                                        "red");
                                                        return false;
                                                    }
                                                    if (driver_disposal_charge == '') {
                                                        $('#sca_supplier_driver_disposal_charge_{{ $val->id }}').css('border-color', "red");
                                                        return false;
                                                    }
                                                } else {
                                                    $('#sca_supplier_driver_disposal_charge_title_{{ $val->id }}').removeAttr("style");
                                                    $('#sca_supplier_driver_disposal_charge_{{ $val->id }}').removeAttr("style");
                                                }
                                                if ((driver_tolls_charge_title == '' && (driver_tolls_charge != '' && driver_tolls_charge != 0)) || (
                                                        driver_tolls_charge_title != '' && (driver_tolls_charge == ''))) {
                                                    toastr.error("This field is required", "", positionsClass);
                                                    if (driver_tolls_charge_title == '') {
                                                        $('#sca_supplier_driver_tolls_charge_title_{{ $val->id }}').css('border-color', "red");
                                                        return false;
                                                    }
                                                    if (driver_tolls_charge == '') {
                                                        $('#sca_supplier_driver_tolls_charge_{{ $val->id }}').css('border-color', "red");
                                                        return false;
                                                    }
                                                } else {
                                                    $('#sca_supplier_driver_tolls_charge_title_{{ $val->id }}').removeAttr("style");
                                                    $('#sca_supplier_driver_tolls_charge_{{ $val->id }}').removeAttr("style");
                                                }
                                                if ((driver_parking_charge_title == '' && (driver_parking_charge != '' && driver_parking_charge !=
                                                    0)) || (driver_parking_charge_title != '' && (driver_parking_charge == ''))) {
                                                    toastr.error("This field is required", "", positionsClass);
                                                    if (driver_parking_charge_title == '') {
                                                        $('#sca_supplier_driver_parking_charge_title_{{ $val->id }}').css('border-color', "red");
                                                        return false;
                                                    }
                                                    if (driver_parking_charge == '') {
                                                        $('#sca_supplier_driver_parking_charge_{{ $val->id }}').css('border-color', "red");
                                                        return false;
                                                    }
                                                } else {
                                                    $('#sca_supplier_driver_parking_charge_title_{{ $val->id }}').removeAttr("style");
                                                    $('#sca_supplier_driver_parking_charge_{{ $val->id }}').removeAttr("style");
                                                }
                                                if ((driver_late_night_surcharge_title == '' && (driver_late_night_surcharge != '' &&
                                                        driver_late_night_surcharge != 0)) || (driver_late_night_surcharge_title != '' && (
                                                        driver_late_night_surcharge == ''))) {
                                                    toastr.error("This field is required", "", positionsClass);
                                                    if (driver_late_night_surcharge_title == '') {
                                                        $('#sca_supplier_driver_late_night_surcharge_title_{{ $val->id }}').css('border-color',
                                                            "red");
                                                        return false;
                                                    }
                                                    if (driver_late_night_surcharge == '') {
                                                        $('#sca_supplier_driver_late_night_surcharge_{{ $val->id }}').css('border-color', "red");
                                                        return false;
                                                    }
                                                } else {
                                                    $('#sca_supplier_driver_late_night_surcharge_title_{{ $val->id }}').removeAttr("style");
                                                    $('#sca_supplier_driver_late_night_surcharge_{{ $val->id }}').removeAttr("style");
                                                }
                                                if ((driver_early_morning_surcharge_title == '' && (driver_early_morning_surcharge != '' &&
                                                        driver_early_morning_surcharge != 0)) || (driver_early_morning_surcharge_title != '' && (
                                                        driver_early_morning_surcharge == ''))) {
                                                    toastr.error("This field is required", "", positionsClass);
                                                    if (driver_early_morning_surcharge_title == '') {
                                                        $('#sca_supplier_driver_early_morning_surcharge_title_{{ $val->id }}').css(
                                                            'border-color', "red");
                                                        return false;
                                                    }
                                                    if (driver_early_morning_surcharge == '') {
                                                        $('#sca_supplier_driver_early_morning_surcharge_{{ $val->id }}').css('border-color',
                                                            "red");
                                                        return false;
                                                    }
                                                } else {
                                                    $('#sca_supplier_driver_early_morning_surcharge_title_{{ $val->id }}').removeAttr("style");
                                                    $('#sca_supplier_driver_early_morning_surcharge_{{ $val->id }}').removeAttr("style");
                                                }
                                                if ((driver_other_charge_title == '' && (driver_other_charge != '' && driver_other_charge != 0)) || (
                                                        driver_other_charge_title != '' && (driver_other_charge == ''))) {
                                                    toastr.error("This field is required", "", positionsClass);
                                                    if (driver_other_charge_title == '') {
                                                        $('#sca_supplier_driver_other_charge_title_{{ $val->id }}').css('border-color', "red");
                                                        return false;
                                                    }
                                                    if (driver_other_charge == '' || driver_other_charge == 0) {
                                                        $('#sca_supplier_driver_other_charge_{{ $val->id }}').css('border-color', "red");
                                                        return false;
                                                    }
                                                } else {
                                                    $('#sca_supplier_driver_other_charge_title_{{ $val->id }}').removeAttr("style");
                                                    $('#sca_supplier_driver_other_charge_{{ $val->id }}').removeAttr("style");
                                                }
                                                if ((driver_tax_title == '' && (driver_tax != '' && driver_tax != 0)) || (driver_tax_title != '' && (
                                                        driver_tax == ''))) {
                                                    toastr.error("This field is required", "", positionsClass);
                                                    if (driver_tax_title == '') {
                                                        $('#sca_supplier_driver_tax_title_{{ $val->id }}').css('border-color', "red");
                                                        return false;
                                                    }
                                                    if (driver_tax == '') {
                                                        $('#sca_supplier_driver_tax_{{ $val->id }}').css('border-color', "red");
                                                        return false;
                                                    }
                                                } else {
                                                    $('#sca_supplier_driver_tax_title_{{ $val->id }}').removeAttr("style");
                                                    $('#sca_supplier_driver_tax_{{ $val->id }}').removeAttr("style");
                                                }
                                                if (confirm("Are you sure you want to update?")) {
                                                    $.ajax({
                                                        type: "POST",
                                                        url: js_base_url + "/booking/supplier_charge_amount_update",
                                                        headers: {
                                                            "X-CSRF-Token": $('meta[name="csrf-token"]').attr("content"),
                                                        },
                                                        data: "id=" + id +
                                                            "&admin_ids=" + admin_ids +
                                                            "&supplier_charge_amt=" + supplier_charge_amt +

                                                            "&supplier_tolls_amt=" + supplier_tolls_amt +
                                                            "&supplier_parking_amt=" + supplier_parking_amt +

                                                            "&driver_waiting_charge_amt_title=" + driver_waiting_charge_amt_title +
                                                            "&driver_waiting_charge_amt=" + driver_waiting_charge_amt +
                                                            "&driver_additional_amt_title=" + driver_additional_amt_title +
                                                            "&driver_additional_amt=" + driver_additional_amt +
                                                            "&driver_airport_transfer_charge_title=" + driver_airport_transfer_charge_title +
                                                            "&driver_airport_transfer_charge=" + driver_airport_transfer_charge +
                                                            "&driver_disposal_charge_title=" + driver_disposal_charge_title +
                                                            "&driver_disposal_charge=" + driver_disposal_charge +
                                                            "&driver_tolls_charge_title=" + driver_tolls_charge_title +
                                                            "&driver_tolls_charge=" + driver_tolls_charge +
                                                            "&driver_parking_charge_title=" + driver_parking_charge_title +
                                                            "&driver_parking_charge=" + driver_parking_charge +
                                                            "&driver_late_night_surcharge_title=" + driver_late_night_surcharge_title +
                                                            "&driver_late_night_surcharge=" + driver_late_night_surcharge +
                                                            "&driver_early_morning_surcharge_title=" + driver_early_morning_surcharge_title +
                                                            "&driver_early_morning_surcharge=" + driver_early_morning_surcharge +
                                                            "&driver_other_charge_title=" + driver_other_charge_title +
                                                            "&driver_other_charge=" + driver_other_charge +
                                                            "&driver_tax_title=" + driver_tax_title +
                                                            "&driver_tax=" + driver_tax,
                                                        success: function(response) {
                                                            $("#confirmAddChargetoAdmin_{{ $val->id }}").modal("hide");
                                                            toastr.success("Supplier charge amount has been successfully updated.", "",
                                                                positionsClass);
                                                            // location.reload();
                                                            window.location.href =
                                                                js_base_url + "/booking/invoice/" + id;
                                                        },
                                                    });
                                                } else {
                                                    return false;
                                                }
                                            });

                                        $("#confirmAddChargetoSupplierByDriver_{{ $val->id }}").on("show.bs.modal", function(e) {
                                            //e.preventDefault();
                                            var button = $(e.relatedTarget);
                                            // alert(button);
                                            // console.log(button.data('ids'));
                                            var ids = button.data("ids");
                                            // console.log(ids);
                                            // return false;
                                            var admin_ids = button.data("admin_ids");
                                            // var title = button.data('user');

                                            var driver_waiting_charge_amt_title = button.data("driver_waiting_charge_amt_title");
                                            var driver_waiting_charge_amt = button.data("driver_waiting_charge_amt");
                                            var driver_additional_amt_title = button.data("driver_additional_amt_title");
                                            var driver_additional_amt = button.data("driver_additional_amt");
                                            var driver_airport_transfer_charge_title = button.data("driver_airport_transfer_charge_title");
                                            var driver_airport_transfer_charge = button.data("driver_airport_transfer_charge");
                                            var driver_disposal_charge_title = button.data("driver_disposal_charge_title");
                                            var driver_disposal_charge = button.data("driver_disposal_charge");
                                            var driver_tolls_charge_title = button.data("driver_tolls_charge_title");
                                            var driver_tolls_charge = button.data("driver_tolls_charge");
                                            var driver_parking_charge_title = button.data("driver_parking_charge_title");
                                            var driver_parking_charge = button.data("driver_parking_charge");
                                            var driver_late_night_surcharge_title = button.data("driver_late_night_surcharge_title");
                                            var driver_late_night_surcharge = button.data("driver_late_night_surcharge");
                                            var driver_early_morning_surcharge_title = button.data("driver_early_morning_surcharge_title");
                                            var driver_early_morning_surcharge = button.data("driver_early_morning_surcharge");
                                            var driver_other_charge_title = button.data("driver_other_charge_title");
                                            var driver_other_charge = button.data("driver_other_charge");
                                            var driver_tax_title = button.data("driver_tax_title");
                                            var driver_tax = button.data("driver_tax");
                                            // Pass form reference to modal for submission on yes/ok
                                            var form = $(e.relatedTarget).closest("form");
                                            $(this).find(".modal-footer #confirm").data("form", form);
                                            $(".hidden_booking_ids").html(ids);
                                            $("#hidden_booking_id").val(ids);
                                            $("#hidden_admin_ids").val(admin_ids);

                                            $("#driver_waiting_charge_amt_title_{{ $val->id }}").val(driver_waiting_charge_amt_title);
                                            $("#driver_waiting_charge_amt_{{ $val->id }}").val(driver_waiting_charge_amt);
                                            $("#driver_additional_amt_title_{{ $val->id }}").val(driver_additional_amt_title);
                                            $("#driver_additional_amt_{{ $val->id }}").val(driver_additional_amt);
                                            $("#driver_airport_transfer_charge_title_{{ $val->id }}").val(
                                                driver_airport_transfer_charge_title);
                                            $("#driver_airport_transfer_charge_{{ $val->id }}").val(driver_airport_transfer_charge);
                                            $("#driver_disposal_charge_title_{{ $val->id }}").val(driver_disposal_charge_title);
                                            $("#driver_disposal_charge_{{ $val->id }}").val(driver_disposal_charge);
                                            $("#driver_tolls_charge_title_{{ $val->id }}").val(driver_tolls_charge_title);
                                            $("#driver_tolls_charge_{{ $val->id }}").val(driver_tolls_charge);
                                            $("#driver_parking_charge_title_{{ $val->id }}").val(driver_parking_charge_title);
                                            $("#driver_parking_charge_{{ $val->id }}").val(driver_parking_charge);
                                            $("#driver_late_night_surcharge_title_{{ $val->id }}").val(driver_late_night_surcharge_title);
                                            $("#driver_late_night_surcharge_{{ $val->id }}").val(driver_late_night_surcharge);
                                            $("#driver_early_morning_surcharge_title_{{ $val->id }}").val(
                                                driver_early_morning_surcharge_title);
                                            $("#driver_early_morning_surcharge_{{ $val->id }}").val(driver_early_morning_surcharge);
                                            $("#driver_other_charge_title_{{ $val->id }}").val(driver_other_charge_title);
                                            $("#driver_other_charge_{{ $val->id }}").val(driver_other_charge);
                                            $("#driver_tax_title_{{ $val->id }}").val(driver_tax_title);
                                            $("#driver_tax_{{ $val->id }}").val(driver_tax);
                                        });
                                        $("#confirmAddChargetoSupplierByDriver_{{ $val->id }}")
                                            .find(".modal-footer #confirm_yes")
                                            .on("click", function() {
                                                //$(this).data('form').submit();
                                                var id = $("#hidden_booking_id").val();
                                                var admin_ids = $("#hidden_admin_ids").val();
                                                // var hidden_title = $("#hidden_title").val();
                                                var driver_waiting_charge_amt_title = $("#driver_waiting_charge_amt_title_{{ $val->id }}").val();
                                                var driver_waiting_charge_amt = $("#driver_waiting_charge_amt_{{ $val->id }}").val();
                                                var driver_additional_amt_title = $("#driver_additional_amt_title_{{ $val->id }}").val();
                                                var driver_additional_amt = $("#driver_additional_amt_{{ $val->id }}").val();
                                                var driver_airport_transfer_charge_title = $(
                                                    "#driver_airport_transfer_charge_title_{{ $val->id }}").val();
                                                var driver_airport_transfer_charge = $("#driver_airport_transfer_charge_{{ $val->id }}").val();
                                                var driver_disposal_charge_title = $("#driver_disposal_charge_title_{{ $val->id }}").val();
                                                var driver_disposal_charge = $("#driver_disposal_charge_{{ $val->id }}").val();
                                                var driver_tolls_charge_title = $("#driver_tolls_charge_title_{{ $val->id }}").val();
                                                var driver_tolls_charge = $("#driver_tolls_charge_{{ $val->id }}").val();
                                                var driver_parking_charge_title = $("#driver_parking_charge_title_{{ $val->id }}").val();
                                                var driver_parking_charge = $("#driver_parking_charge_{{ $val->id }}").val();
                                                var driver_late_night_surcharge_title = $("#driver_late_night_surcharge_title_{{ $val->id }}")
                                                    .val();
                                                var driver_late_night_surcharge = $("#driver_late_night_surcharge_{{ $val->id }}").val();
                                                var driver_early_morning_surcharge_title = $(
                                                    "#driver_early_morning_surcharge_title_{{ $val->id }}").val();
                                                var driver_early_morning_surcharge = $("#driver_early_morning_surcharge_{{ $val->id }}").val();
                                                var driver_other_charge_title = $("#driver_other_charge_title_{{ $val->id }}").val();
                                                var driver_other_charge = $("#driver_other_charge_{{ $val->id }}").val();
                                                var driver_tax_title = $("#driver_tax_title_{{ $val->id }}").val();
                                                var driver_tax = $("#driver_tax_{{ $val->id }}").val();
                                                // var thi = $(this);
                                                if ((driver_waiting_charge_amt_title == '' && (driver_waiting_charge_amt != '' &&
                                                        driver_waiting_charge_amt != 0)) || (driver_waiting_charge_amt_title != '' && (
                                                        driver_waiting_charge_amt == ''))) {
                                                    toastr.error("This field is required", "", positionsClass);
                                                    if (driver_waiting_charge_amt_title == '') {
                                                        $('#driver_waiting_charge_amt_title_{{ $val->id }}').css('border-color', "red");
                                                        return false;
                                                    }
                                                    if (driver_waiting_charge_amt == '') {
                                                        $('#driver_waiting_charge_amt_{{ $val->id }}').css('border-color', "red");
                                                        return false;
                                                    }
                                                } else {
                                                    $('#driver_waiting_charge_amt_title_{{ $val->id }}').removeAttr("style");
                                                    $('#driver_waiting_charge_amt_{{ $val->id }}').removeAttr("style");
                                                }
                                                if ((driver_additional_amt_title == '' && (driver_additional_amt != '' && driver_additional_amt !=
                                                    0)) || (driver_additional_amt_title != '' && (driver_additional_amt == ''))) {
                                                    toastr.error("This field is required", "", positionsClass);
                                                    if (driver_additional_amt_title == '') {
                                                        $('#driver_additional_amt_title_{{ $val->id }}').css('border-color', "red");
                                                        return false;
                                                    }
                                                    if (driver_additional_amt == '') {
                                                        $('#driver_additional_amt_{{ $val->id }}').css('border-color', "red");
                                                        return false;
                                                    }
                                                } else {
                                                    $('#driver_additional_amt_title_{{ $val->id }}').removeAttr("style");
                                                    $('#driver_additional_amt_{{ $val->id }}').removeAttr("style");
                                                }
                                                if ((driver_airport_transfer_charge_title == '' && (driver_airport_transfer_charge != '' &&
                                                        driver_airport_transfer_charge != 0)) || (driver_airport_transfer_charge_title != '' && (
                                                        driver_airport_transfer_charge == ''))) {
                                                    toastr.error("This field is required", "", positionsClass);
                                                    if (driver_airport_transfer_charge_title == '') {
                                                        $('#driver_airport_transfer_charge_title_{{ $val->id }}').css('border-color', "red");
                                                        return false;
                                                    }
                                                    if (driver_airport_transfer_charge == '') {
                                                        $('#driver_airport_transfer_charge_{{ $val->id }}').css('border-color', "red");
                                                        return false;
                                                    }
                                                } else {
                                                    $('#driver_airport_transfer_charge_title_{{ $val->id }}').removeAttr("style");
                                                    $('#driver_airport_transfer_charge_{{ $val->id }}').removeAttr("style");
                                                }
                                                if ((driver_disposal_charge_title == '' && (driver_disposal_charge != '' && driver_disposal_charge !=
                                                        0)) || (driver_disposal_charge_title != '' && (driver_disposal_charge == ''))) {
                                                    toastr.error("This field is required", "", positionsClass);
                                                    if (driver_disposal_charge_title == '') {
                                                        $('#driver_disposal_charge_title_{{ $val->id }}').css('border-color', "red");
                                                        return false;
                                                    }
                                                    if (driver_disposal_charge == '') {
                                                        $('#driver_disposal_charge_{{ $val->id }}').css('border-color', "red");
                                                        return false;
                                                    }
                                                } else {
                                                    $('#driver_disposal_charge_title_{{ $val->id }}').removeAttr("style");
                                                    $('#driver_disposal_charge_{{ $val->id }}').removeAttr("style");
                                                }
                                                if ((driver_tolls_charge_title == '' && (driver_tolls_charge != '' && driver_tolls_charge != 0)) || (
                                                        driver_tolls_charge_title != '' && (driver_tolls_charge == ''))) {
                                                    toastr.error("This field is required", "", positionsClass);
                                                    if (driver_tolls_charge_title == '') {
                                                        $('#driver_tolls_charge_title_{{ $val->id }}').css('border-color', "red");
                                                        return false;
                                                    }
                                                    if (driver_tolls_charge == '') {
                                                        $('#driver_tolls_charge_{{ $val->id }}').css('border-color', "red");
                                                        return false;
                                                    }
                                                } else {
                                                    $('#driver_tolls_charge_title_{{ $val->id }}').removeAttr("style");
                                                    $('#driver_tolls_charge_{{ $val->id }}').removeAttr("style");
                                                }
                                                if ((driver_parking_charge_title == '' && (driver_parking_charge != '' && driver_parking_charge !=
                                                    0)) || (driver_parking_charge_title != '' && (driver_parking_charge == ''))) {
                                                    toastr.error("This field is required", "", positionsClass);
                                                    if (driver_parking_charge_title == '') {
                                                        $('#driver_parking_charge_title_{{ $val->id }}').css('border-color', "red");
                                                        return false;
                                                    }
                                                    if (driver_parking_charge == '') {
                                                        $('#driver_parking_charge_{{ $val->id }}').css('border-color', "red");
                                                        return false;
                                                    }
                                                } else {
                                                    $('#driver_parking_charge_title_{{ $val->id }}').removeAttr("style");
                                                    $('#driver_parking_charge_{{ $val->id }}').removeAttr("style");
                                                }
                                                if ((driver_late_night_surcharge_title == '' && (driver_late_night_surcharge != '' &&
                                                        driver_late_night_surcharge != 0)) || (driver_late_night_surcharge_title != '' && (
                                                        driver_late_night_surcharge == ''))) {
                                                    toastr.error("This field is required", "", positionsClass);
                                                    if (driver_late_night_surcharge_title == '') {
                                                        $('#driver_late_night_surcharge_title_{{ $val->id }}').css('border-color', "red");
                                                        return false;
                                                    }
                                                    if (driver_late_night_surcharge == '') {
                                                        $('#driver_late_night_surcharge_{{ $val->id }}').css('border-color', "red");
                                                        return false;
                                                    }
                                                } else {
                                                    $('#driver_late_night_surcharge_title_{{ $val->id }}').removeAttr("style");
                                                    $('#driver_late_night_surcharge_{{ $val->id }}').removeAttr("style");
                                                }
                                                if ((driver_early_morning_surcharge_title == '' && (driver_early_morning_surcharge != '' &&
                                                        driver_early_morning_surcharge != 0)) || (driver_early_morning_surcharge_title != '' && (
                                                        driver_early_morning_surcharge == ''))) {
                                                    toastr.error("This field is required", "", positionsClass);
                                                    if (driver_early_morning_surcharge_title == '') {
                                                        $('#driver_early_morning_surcharge_title_{{ $val->id }}').css('border-color', "red");
                                                        return false;
                                                    }
                                                    if (driver_early_morning_surcharge == '') {
                                                        $('#driver_early_morning_surcharge_{{ $val->id }}').css('border-color', "red");
                                                        return false;
                                                    }
                                                } else {
                                                    $('#driver_early_morning_surcharge_title_{{ $val->id }}').removeAttr("style");
                                                    $('#driver_early_morning_surcharge_{{ $val->id }}').removeAttr("style");
                                                }
                                                if ((driver_other_charge_title == '' && (driver_other_charge != '' && driver_other_charge != 0)) || (
                                                        driver_other_charge_title != '' && (driver_other_charge == ''))) {
                                                    toastr.error("This field is required", "", positionsClass);
                                                    if (driver_other_charge_title == '') {
                                                        $('#driver_other_charge_title_{{ $val->id }}').css('border-color', "red");
                                                        return false;
                                                    }
                                                    if (driver_other_charge == '') {
                                                        $('#driver_other_charge_{{ $val->id }}').css('border-color', "red");
                                                        return false;
                                                    }
                                                } else {
                                                    $('#driver_other_charge_title_{{ $val->id }}').removeAttr("style");
                                                    $('#driver_other_charge_{{ $val->id }}').removeAttr("style");
                                                }
                                                if ((driver_tax_title == '' && (driver_tax != '' && driver_tax != 0)) || (driver_tax_title != '' && (
                                                        driver_tax == ''))) {
                                                    toastr.error("This field is required", "", positionsClass);
                                                    if (driver_tax_title == '') {
                                                        $('#driver_tax_title_{{ $val->id }}').css('border-color', "red");
                                                        return false;
                                                    }
                                                    if (driver_tax == '') {
                                                        $('#driver_tax_{{ $val->id }}').css('border-color', "red");
                                                        return false;
                                                    }
                                                } else {
                                                    $('#driver_tax_title_{{ $val->id }}').removeAttr("style");
                                                    $('#driver_tax_{{ $val->id }}').removeAttr("style");
                                                }
                                                if (confirm("Are you sure you want to update?")) {
                                                    // console.log(id);
                                                    // console.log(admin_ids);
                                                    // console.log(driver_waiting_charge_amt);
                                                    // console.log(driver_additional_amt);
                                                    // console.log(driver_airport_transfer_charge);
                                                    // console.log(driver_disposal_charge);
                                                    // console.log(driver_tolls_charge);
                                                    // console.log(driver_parking_charge);
                                                    // console.log(driver_late_night_surcharge);
                                                    // console.log(driver_early_morning_surcharge);
                                                    // console.log(driver_other_charge);
                                                    // console.log(driver_tax);
                                                    // return false;

                                                    $.ajax({
                                                        type: "POST",
                                                        url: js_base_url + "/booking/driver_charge_amount_update",
                                                        headers: {
                                                            "X-CSRF-Token": $('meta[name="csrf-token"]').attr("content"),
                                                        },
                                                        data: "id=" + id + "&admin_ids=" + admin_ids + "&driver_waiting_charge_amt_title=" +
                                                            driver_waiting_charge_amt_title + "&driver_waiting_charge_amt=" +
                                                            driver_waiting_charge_amt + "&driver_additional_amt_title=" +
                                                            driver_additional_amt_title + "&driver_additional_amt=" + driver_additional_amt +
                                                            "&driver_airport_transfer_charge_title=" + driver_airport_transfer_charge_title +
                                                            "&driver_airport_transfer_charge=" + driver_airport_transfer_charge +
                                                            "&driver_disposal_charge_title=" + driver_disposal_charge_title +
                                                            "&driver_disposal_charge=" + driver_disposal_charge +
                                                            "&driver_tolls_charge_title=" + driver_tolls_charge_title +
                                                            "&driver_tolls_charge=" + driver_tolls_charge + "&driver_parking_charge_title=" +
                                                            driver_parking_charge_title + "&driver_parking_charge=" + driver_parking_charge +
                                                            "&driver_late_night_surcharge_title=" + driver_late_night_surcharge_title +
                                                            "&driver_late_night_surcharge=" + driver_late_night_surcharge +
                                                            "&driver_early_morning_surcharge_title=" + driver_early_morning_surcharge_title +
                                                            "&driver_early_morning_surcharge=" + driver_early_morning_surcharge +
                                                            "&driver_other_charge_title=" + driver_other_charge_title +
                                                            "&driver_other_charge=" + driver_other_charge + "&driver_tax_title=" +
                                                            driver_tax_title + "&driver_tax=" + driver_tax,
                                                        success: function(response) {
                                                            console.log(response);
                                                            $("#confirmAddChargetoSupplierByDriver_{{ $val->id }}").modal("hide");
                                                            toastr.success("Chauffeur extra charge amount has been successfully updated.",
                                                                "", positionsClass);
                                                            location.reload();
                                                            // window.location.href = js_base_url+"/booking/invoice/"+id;
                                                        },
                                                    });
                                                } else {
                                                    return false;
                                                }
                                            });

                                        $("#confirmAddChargetoPartner_{{ $val->id }}").on("show.bs.modal", function(e) {
                                            //e.preventDefault();
                                            var button = $(e.relatedTarget);
                                            //console.log(button.data('ids'));
                                            // alert(button.data('ids'));
                                            var ids = button.data("ids");
                                            var admin_ids = button.data("admin_ids");
                                            var partner_ids = button.data("partner_ids");
                                            var title = button.data("user");

                                            var admin_charge_amt = button.data("admin_charge_amt");
                                            var supplier_charge_amt = button.data("supplier_charge_amt");

                                            var driver_waiting_charge_amt_title = button.data("supplier_driver_waiting_charge_amt_title");
                                            var driver_waiting_charge_amt = button.data("supplier_driver_waiting_charge_amt");
                                            var driver_additional_amt_title = button.data("supplier_driver_additional_amt_title");
                                            var driver_additional_amt = button.data("supplier_driver_additional_amt");
                                            var driver_airport_transfer_charge_title = button.data("supplier_driver_airport_transfer_charge_title");
                                            var driver_airport_transfer_charge = button.data("supplier_driver_airport_transfer_charge");
                                            var driver_disposal_charge_title = button.data("supplier_driver_disposal_charge_title");
                                            var driver_disposal_charge = button.data("supplier_driver_disposal_charge");
                                            var driver_tolls_charge_title = button.data("supplier_driver_tolls_charge_title");
                                            var driver_tolls_charge = button.data("supplier_driver_tolls_charge");
                                            var driver_parking_charge_title = button.data("supplier_driver_parking_charge_title");
                                            var driver_parking_charge = button.data("supplier_driver_parking_charge");
                                            var driver_late_night_surcharge_title = button.data("supplier_driver_late_night_surcharge_title");
                                            var driver_late_night_surcharge = button.data("supplier_driver_late_night_surcharge");
                                            var driver_early_morning_surcharge_title = button.data("supplier_driver_early_morning_surcharge_title");
                                            var driver_early_morning_surcharge = button.data("supplier_driver_early_morning_surcharge");
                                            var driver_other_charge_title = button.data("supplier_driver_other_charge_title");
                                            var driver_other_charge = button.data("supplier_driver_other_charge");
                                            var driver_tax_title = button.data("supplier_driver_tax_title");
                                            var driver_tax = button.data("supplier_driver_tax");

                                            // Pass form reference to modal for submission on yes/ok
                                            var form = $(e.relatedTarget).closest("form");
                                            $(this).find(".modal-footer #confirm").data("form", form);
                                            $(".hidden_booking_ids_{{ $val->id }}").html(ids);
                                            $("#hidden_booking_id_admin_{{ $val->id }}").val(ids);
                                            $("#hidden_admin_ids_admin_{{ $val->id }}").val(admin_ids);
                                            $("#hidden_partner_ids_admin_{{ $val->id }}").val(partner_ids);
                                            $(".hidden_title_admin_{{ $val->id }}").html(' "' + title + '" ');
                                            $("#hidden_title_admin_{{ $val->id }}").val(title);

                                            $("#acp_admin_charge_amt_{{ $val->id }}").val(admin_charge_amt);
                                            $("#acp_supplier_charge_amt_{{ $val->id }}").val(supplier_charge_amt);

                                            $("#acp_supplier_driver_waiting_charge_amt_title_{{ $val->id }}").val(
                                                driver_waiting_charge_amt_title);
                                            $("#acp_supplier_driver_waiting_charge_amt_{{ $val->id }}").val(driver_waiting_charge_amt);
                                            $("#acp_supplier_driver_additional_amt_title_{{ $val->id }}").val(driver_additional_amt_title);
                                            $("#acp_supplier_driver_additional_amt_{{ $val->id }}").val(driver_additional_amt);
                                            $("#acp_supplier_driver_airport_transfer_charge_title_{{ $val->id }}").val(
                                                driver_airport_transfer_charge_title);
                                            $("#acp_supplier_driver_airport_transfer_charge_{{ $val->id }}").val(
                                                driver_airport_transfer_charge);
                                            $("#acp_supplier_driver_disposal_charge_title_{{ $val->id }}").val(driver_disposal_charge_title);
                                            $("#acp_supplier_driver_disposal_charge_{{ $val->id }}").val(driver_disposal_charge);
                                            $("#acp_supplier_driver_tolls_charge_title_{{ $val->id }}").val(driver_tolls_charge_title);
                                            $("#acp_supplier_driver_tolls_charge_{{ $val->id }}").val(driver_tolls_charge);
                                            $("#acp_supplier_driver_parking_charge_title_{{ $val->id }}").val(driver_parking_charge_title);
                                            $("#acp_supplier_driver_parking_charge_{{ $val->id }}").val(driver_parking_charge);
                                            $("#acp_supplier_driver_late_night_surcharge_title_{{ $val->id }}").val(
                                                driver_late_night_surcharge_title);
                                            $("#acp_supplier_driver_late_night_surcharge_{{ $val->id }}").val(driver_late_night_surcharge);
                                            $("#acp_supplier_driver_early_morning_surcharge_title_{{ $val->id }}").val(
                                                driver_early_morning_surcharge_title);
                                            $("#acp_supplier_driver_early_morning_surcharge_{{ $val->id }}").val(
                                                driver_early_morning_surcharge);
                                            $("#acp_supplier_driver_other_charge_title_{{ $val->id }}").val(driver_other_charge_title);
                                            $("#acp_supplier_driver_other_charge_{{ $val->id }}").val(driver_other_charge);
                                            $("#acp_supplier_driver_tax_title_{{ $val->id }}").val(driver_tax_title);
                                            $("#acp_supplier_driver_tax_{{ $val->id }}").val(driver_tax);

                                        });
                                        $("#confirmAddChargetoPartner_{{ $val->id }}")
                                            .find(".modal-footer #confirm_yes")
                                            .on("click", function() {
                                                //$(this).data('form').submit();
                                                var id = $("#hidden_booking_id_admin_{{ $val->id }}").val();
                                                var admin_ids = $("#hidden_admin_ids_admin_{{ $val->id }}").val();
                                                var partner_ids = $("#hidden_partner_ids_admin_{{ $val->id }}").val();
                                                var hidden_title = $("#hidden_title_admin_{{ $val->id }}").val();

                                                var admin_charge_amt = $("#acp_admin_charge_amt_{{ $val->id }}").val();
                                                var supplier_charge_amt = $("#acp_supplier_charge_amt_{{ $val->id }}").val();

                                                var driver_waiting_charge_amt_title = $(
                                                    "#acp_supplier_driver_waiting_charge_amt_title_{{ $val->id }}").val();
                                                var driver_waiting_charge_amt = $("#acp_supplier_driver_waiting_charge_amt_{{ $val->id }}")
                                            .val();
                                                var driver_additional_amt_title = $("#acp_supplier_driver_additional_amt_title_{{ $val->id }}")
                                                    .val();
                                                var driver_additional_amt = $("#acp_supplier_driver_additional_amt_{{ $val->id }}").val();
                                                var driver_airport_transfer_charge_title = $(
                                                    "#acp_supplier_driver_airport_transfer_charge_title_{{ $val->id }}").val();
                                                var driver_airport_transfer_charge = $(
                                                    "#acp_supplier_driver_airport_transfer_charge_{{ $val->id }}").val();
                                                var driver_disposal_charge_title = $("#acp_supplier_driver_disposal_charge_title_{{ $val->id }}")
                                                    .val();
                                                var driver_disposal_charge = $("#acp_supplier_driver_disposal_charge_{{ $val->id }}").val();
                                                var driver_tolls_charge_title = $("#acp_supplier_driver_tolls_charge_title_{{ $val->id }}")
                                            .val();
                                                var driver_tolls_charge = $("#acp_supplier_driver_tolls_charge_{{ $val->id }}").val();
                                                var driver_parking_charge_title = $("#acp_supplier_driver_parking_charge_title_{{ $val->id }}")
                                                    .val();
                                                var driver_parking_charge = $("#acp_supplier_driver_parking_charge_{{ $val->id }}").val();
                                                var driver_late_night_surcharge_title = $(
                                                    "#acp_supplier_driver_late_night_surcharge_title_{{ $val->id }}").val();
                                                var driver_late_night_surcharge = $("#acp_supplier_driver_late_night_surcharge_{{ $val->id }}")
                                                    .val();
                                                var driver_early_morning_surcharge_title = $(
                                                    "#acp_supplier_driver_early_morning_surcharge_title_{{ $val->id }}").val();
                                                var driver_early_morning_surcharge = $(
                                                    "#acp_supplier_driver_early_morning_surcharge_{{ $val->id }}").val();
                                                var driver_other_charge_title = $("#acp_supplier_driver_other_charge_title_{{ $val->id }}")
                                            .val();
                                                var driver_other_charge = $("#acp_supplier_driver_other_charge_{{ $val->id }}").val();
                                                var driver_tax_title = $("#acp_supplier_driver_tax_title_{{ $val->id }}").val();
                                                var driver_tax = $("#acp_supplier_driver_tax_{{ $val->id }}").val();

                                                var thi = $(this);
                                                // console.log('id : '+id);
                                                // console.log('admin_ids : '+admin_ids);
                                                // console.log('partner_ids : '+partner_ids);
                                                // console.log('hidden_title : '+hidden_title);
                                                // console.log('admin_charge_amt : '+admin_charge_amt);
                                                // console.log('supplier_charge_amt : '+supplier_charge_amt);
                                                // console.log('driver_waiting_charge_amt : '+driver_waiting_charge_amt);
                                                // console.log('driver_additional_amt : '+driver_additional_amt);
                                                // console.log('driver_airport_transfer_charge : '+driver_airport_transfer_charge);
                                                // console.log('driver_disposal_charge : '+driver_disposal_charge);
                                                // console.log('driver_tolls_charge : '+driver_tolls_charge);
                                                // console.log('driver_parking_charge : '+driver_parking_charge);
                                                // console.log('driver_late_night_surcharge : '+driver_late_night_surcharge);
                                                // console.log('driver_early_morning_surcharge : '+driver_early_morning_surcharge);
                                                // console.log('driver_other_charge : '+driver_other_charge);
                                                // console.log('driver_tax : '+driver_tax);
                                                // return false;

                                                if (admin_charge_amt == '') {
                                                    toastr.error("This field is required", "", positionsClass);
                                                    $('#acp_admin_charge_amt_{{ $val->id }}').css('border-color', "red");
                                                    return false;
                                                } else {
                                                    $('#acp_admin_charge_amt_{{ $val->id }}').removeAttr("style");
                                                }
                                                if (supplier_charge_amt == '') {
                                                    toastr.error("This field is required", "", positionsClass);
                                                    $('#acp_supplier_charge_amt_{{ $val->id }}').css('border-color', "red");
                                                    return false;
                                                } else {
                                                    $('#acp_supplier_charge_amt_{{ $val->id }}').removeAttr("style");
                                                }
                                                if ((driver_waiting_charge_amt_title == '' && (driver_waiting_charge_amt != '' &&
                                                        driver_waiting_charge_amt != 0)) || (driver_waiting_charge_amt_title != '' && (
                                                        driver_waiting_charge_amt == ''))) {
                                                    toastr.error("This field is required", "", positionsClass);
                                                    if (driver_waiting_charge_amt_title == '') {
                                                        $('#acp_supplier_driver_waiting_charge_amt_title_{{ $val->id }}').css('border-color',
                                                            "red");
                                                        return false;
                                                    }
                                                    if (driver_waiting_charge_amt == '') {
                                                        $('#acp_supplier_driver_waiting_charge_amt_{{ $val->id }}').css('border-color', "red");
                                                        return false;
                                                    }
                                                } else {
                                                    $('#acp_supplier_driver_waiting_charge_amt_title_{{ $val->id }}').removeAttr("style");
                                                    $('#acp_supplier_driver_waiting_charge_amt_{{ $val->id }}').removeAttr("style");
                                                }
                                                if ((driver_additional_amt_title == '' && (driver_additional_amt != '' && driver_additional_amt !=
                                                    0)) || (driver_additional_amt_title != '' && (driver_additional_amt == ''))) {
                                                    toastr.error("This field is required", "", positionsClass);
                                                    if (driver_additional_amt_title == '') {
                                                        $('#acp_supplier_driver_additional_amt_title_{{ $val->id }}').css('border-color', "red");
                                                        return false;
                                                    }
                                                    if (driver_additional_amt == '') {
                                                        $('#acp_supplier_driver_additional_amt_{{ $val->id }}').css('border-color', "red");
                                                        return false;
                                                    }
                                                } else {
                                                    $('#acp_supplier_driver_additional_amt_title_{{ $val->id }}').removeAttr("style");
                                                    $('#acp_supplier_driver_additional_amt_{{ $val->id }}').removeAttr("style");
                                                }
                                                if ((driver_airport_transfer_charge_title == '' && (driver_airport_transfer_charge != '' &&
                                                        driver_airport_transfer_charge != 0)) || (driver_airport_transfer_charge_title != '' && (
                                                        driver_airport_transfer_charge == ''))) {
                                                    toastr.error("This field is required", "", positionsClass);
                                                    if (driver_airport_transfer_charge_title == '') {
                                                        $('#acp_supplier_driver_airport_transfer_charge_title_{{ $val->id }}').css(
                                                            'border-color', "red");
                                                        return false;
                                                    }
                                                    if (driver_airport_transfer_charge == '') {
                                                        $('#acp_supplier_driver_airport_transfer_charge_{{ $val->id }}').css('border-color',
                                                            "red");
                                                        return false;
                                                    }
                                                } else {
                                                    $('#acp_supplier_driver_airport_transfer_charge_title_{{ $val->id }}').removeAttr("style");
                                                    $('#acp_supplier_driver_airport_transfer_charge_{{ $val->id }}').removeAttr("style");
                                                }
                                                if ((driver_disposal_charge_title == '' && (driver_disposal_charge != '' && driver_disposal_charge !=
                                                        0)) || (driver_disposal_charge_title != '' && (driver_disposal_charge == ''))) {
                                                    toastr.error("This field is required", "", positionsClass);
                                                    if (driver_disposal_charge_title == '') {
                                                        $('#acp_supplier_driver_disposal_charge_title_{{ $val->id }}').css('border-color',
                                                        "red");
                                                        return false;
                                                    }
                                                    if (driver_disposal_charge == '') {
                                                        $('#acp_supplier_driver_disposal_charge_{{ $val->id }}').css('border-color', "red");
                                                        return false;
                                                    }
                                                } else {
                                                    $('#acp_supplier_driver_disposal_charge_title_{{ $val->id }}').removeAttr("style");
                                                    $('#acp_supplier_driver_disposal_charge_{{ $val->id }}').removeAttr("style");
                                                }
                                                if ((driver_tolls_charge_title == '' && (driver_tolls_charge != '' && driver_tolls_charge != 0)) || (
                                                        driver_tolls_charge_title != '' && (driver_tolls_charge == ''))) {
                                                    toastr.error("This field is required", "", positionsClass);
                                                    if (driver_tolls_charge_title == '') {
                                                        $('#acp_supplier_driver_tolls_charge_title_{{ $val->id }}').css('border-color', "red");
                                                        return false;
                                                    }
                                                    if (driver_tolls_charge == '') {
                                                        $('#acp_supplier_driver_tolls_charge_{{ $val->id }}').css('border-color', "red");
                                                        return false;
                                                    }
                                                } else {
                                                    $('#acp_supplier_driver_tolls_charge_title_{{ $val->id }}').removeAttr("style");
                                                    $('#acp_supplier_driver_tolls_charge_{{ $val->id }}').removeAttr("style");
                                                }
                                                if ((driver_parking_charge_title == '' && (driver_parking_charge != '' && driver_parking_charge !=
                                                    0)) || (driver_parking_charge_title != '' && (driver_parking_charge == ''))) {
                                                    toastr.error("This field is required", "", positionsClass);
                                                    if (driver_parking_charge_title == '') {
                                                        $('#acp_supplier_driver_parking_charge_title_{{ $val->id }}').css('border-color', "red");
                                                        return false;
                                                    }
                                                    if (driver_parking_charge == '') {
                                                        $('#acp_supplier_driver_parking_charge_{{ $val->id }}').css('border-color', "red");
                                                        return false;
                                                    }
                                                } else {
                                                    $('#acp_supplier_driver_parking_charge_title_{{ $val->id }}').removeAttr("style");
                                                    $('#acp_supplier_driver_parking_charge_{{ $val->id }}').removeAttr("style");
                                                }
                                                if ((driver_late_night_surcharge_title == '' && (driver_late_night_surcharge != '' &&
                                                        driver_late_night_surcharge != 0)) || (driver_late_night_surcharge_title != '' && (
                                                        driver_late_night_surcharge == ''))) {
                                                    toastr.error("This field is required", "", positionsClass);
                                                    if (driver_late_night_surcharge_title == '') {
                                                        $('#acp_supplier_driver_late_night_surcharge_title_{{ $val->id }}').css('border-color',
                                                            "red");
                                                        return false;
                                                    }
                                                    if (driver_late_night_surcharge == '') {
                                                        $('#acp_supplier_driver_late_night_surcharge_{{ $val->id }}').css('border-color', "red");
                                                        return false;
                                                    }
                                                } else {
                                                    $('#acp_supplier_driver_late_night_surcharge_title_{{ $val->id }}').removeAttr("style");
                                                    $('#acp_supplier_driver_late_night_surcharge_{{ $val->id }}').removeAttr("style");
                                                }
                                                if ((driver_early_morning_surcharge_title == '' && (driver_early_morning_surcharge != '' &&
                                                        driver_early_morning_surcharge != 0)) || (driver_early_morning_surcharge_title != '' && (
                                                        driver_early_morning_surcharge == ''))) {
                                                    toastr.error("This field is required", "", positionsClass);
                                                    if (driver_early_morning_surcharge_title == '') {
                                                        $('#acp_supplier_driver_early_morning_surcharge_title_{{ $val->id }}').css(
                                                            'border-color', "red");
                                                        return false;
                                                    }
                                                    if (driver_early_morning_surcharge == '') {
                                                        $('#acp_supplier_driver_early_morning_surcharge_{{ $val->id }}').css('border-color',
                                                            "red");
                                                        return false;
                                                    }
                                                } else {
                                                    $('#acp_supplier_driver_early_morning_surcharge_title_{{ $val->id }}').removeAttr("style");
                                                    $('#acp_supplier_driver_early_morning_surcharge_{{ $val->id }}').removeAttr("style");
                                                }
                                                if ((driver_other_charge_title == '' && (driver_other_charge != '' && driver_other_charge != 0)) || (
                                                        driver_other_charge_title != '' && (driver_other_charge == ''))) {
                                                    toastr.error("This field is required", "", positionsClass);
                                                    if (driver_other_charge_title == '') {
                                                        $('#acp_supplier_driver_other_charge_title_{{ $val->id }}').css('border-color', "red");
                                                        return false;
                                                    }
                                                    if (driver_other_charge == '') {
                                                        $('#acp_supplier_driver_other_charge_{{ $val->id }}').css('border-color', "red");
                                                        return false;
                                                    }
                                                } else {
                                                    $('#acp_supplier_driver_other_charge_title_{{ $val->id }}').removeAttr("style");
                                                    $('#acp_supplier_driver_other_charge_{{ $val->id }}').removeAttr("style");
                                                }
                                                if ((driver_tax_title == '' && (driver_tax != '' && driver_tax != 0)) || (driver_tax_title != '' && (
                                                        driver_tax == ''))) {
                                                    toastr.error("This field is required", "", positionsClass);
                                                    if (driver_tax_title == '') {
                                                        $('#acp_supplier_driver_tax_title_{{ $val->id }}').css('border-color', "red");
                                                        return false;
                                                    }
                                                    if (driver_tax == '') {
                                                        $('#acp_supplier_driver_tax_{{ $val->id }}').css('border-color', "red");
                                                        return false;
                                                    }
                                                } else {
                                                    $('#acp_supplier_driver_tax_title_{{ $val->id }}').removeAttr("style");
                                                    $('#acp_supplier_driver_tax_{{ $val->id }}').removeAttr("style");
                                                }

                                                if (confirm("Are you sure you want to update?")) {
                                                    $.ajax({
                                                        type: "POST",
                                                        url: js_base_url + "/booking/admin_charge_amount_update",
                                                        headers: {
                                                            "X-CSRF-Token": $('meta[name="csrf-token"]').attr("content"),
                                                        },
                                                        data: "id=" + id + "&admin_ids=" + admin_ids + "&partner_ids=" + partner_ids +
                                                            "&admin_charge_amt=" + admin_charge_amt +
                                                            "&supplier_charge_amt=" + supplier_charge_amt +

                                                            "&driver_waiting_charge_amt_title=" + driver_waiting_charge_amt_title +
                                                            "&driver_waiting_charge_amt=" + driver_waiting_charge_amt +
                                                            "&driver_additional_amt_title=" + driver_additional_amt_title +
                                                            "&driver_additional_amt=" + driver_additional_amt +
                                                            "&driver_airport_transfer_charge_title=" + driver_airport_transfer_charge_title +
                                                            "&driver_airport_transfer_charge=" + driver_airport_transfer_charge +
                                                            "&driver_disposal_charge_title=" + driver_disposal_charge_title +
                                                            "&driver_disposal_charge=" + driver_disposal_charge +
                                                            "&driver_tolls_charge_title=" + driver_tolls_charge_title +
                                                            "&driver_tolls_charge=" + driver_tolls_charge +
                                                            "&driver_parking_charge_title=" + driver_parking_charge_title +
                                                            "&driver_parking_charge=" + driver_parking_charge +
                                                            "&driver_late_night_surcharge_title=" + driver_late_night_surcharge_title +
                                                            "&driver_late_night_surcharge=" + driver_late_night_surcharge +
                                                            "&driver_early_morning_surcharge_title=" + driver_early_morning_surcharge_title +
                                                            "&driver_early_morning_surcharge=" + driver_early_morning_surcharge +
                                                            "&driver_other_charge_title=" + driver_other_charge_title +
                                                            "&driver_other_charge=" + driver_other_charge +
                                                            "&driver_tax_title=" + driver_tax_title +
                                                            "&driver_tax=" + driver_tax

                                                            ,
                                                        success: function(response) {
                                                            // console.log(response);
                                                            $("#confirmAddChargetoPartner_{{ $val->id }}").modal("hide");
                                                            toastr.success("Momento jP charge amount has been successfully updated.", "",
                                                                positionsClass);
                                                            // location.reload();
                                                            window.location.href =
                                                                js_base_url + "/booking/invoice/" + id;
                                                        },
                                                    });
                                                } else {
                                                    return false;
                                                }
                                            });


                                        $("#confirmPayment_{{ $val->id }}").on("show.bs.modal", function(e) {
                                            //e.preventDefault();
                                            var button = $(e.relatedTarget);
                                            //console.log(button.data('ids'));
                                            // alert(button.data('ids'));
                                            var ids = button.data("ids");
                                            var admin_ids = button.data("admin_ids");
                                            var partner_ids = button.data("partner_ids");
                                            var title = button.data("user");
                                            // var payment_status = button.data('payment_status');
                                            // Pass form reference to modal for submission on yes/ok
                                            var form = $(e.relatedTarget).closest("form");
                                            $(this).find(".modal-footer #confirm").data("form", form);
                                            $(".hidden_booking_ids_{{ $val->id }}").html(ids);
                                            $("#hidden_booking_id_admin_{{ $val->id }}").val(ids);
                                            $("#hidden_admin_ids_admin_{{ $val->id }}").val(admin_ids);
                                            $("#hidden_partner_ids_admin_{{ $val->id }}").val(partner_ids);
                                            $(".hidden_title_admin_{{ $val->id }}").html(' "' + title + '" ');
                                            $("#hidden_title_admin_{{ $val->id }}").val(title);
                                        });
                                        $("#confirmPayment_{{ $val->id }}")
                                            .find(".modal-footer #confirm_yes")
                                            .on("click", function() {
                                                //$(this).data('form').submit();
                                                var id = $("#hidden_booking_id_admin_{{ $val->id }}").val();
                                                var admin_ids = $("#hidden_admin_ids_admin_{{ $val->id }}").val();
                                                var partner_ids = $("#hidden_partner_ids_admin_{{ $val->id }}").val();
                                                var hidden_title = $("#hidden_title_admin_{{ $val->id }}").val();
                                                var payment_status_check = $("#payment_status_check_{{ $val->id }}").val();
                                                var thi = $(this);

                                                // console.log(id);
                                                // console.log(admin_ids);
                                                // return false;
                                                $.ajax({
                                                    type: "POST",
                                                    url: js_base_url + "/booking/payment_status_update",
                                                    headers: {
                                                        "X-CSRF-Token": $('meta[name="csrf-token"]').attr("content"),
                                                    },
                                                    data: "id=" + id +
                                                        "&admin_ids=" + admin_ids +
                                                        "&partner_ids=" + partner_ids +
                                                        "&payment_status_check=" + payment_status_check,
                                                    success: function(response) {
                                                        // console.log(response);
                                                        $("#confirmPayment_{{ $val->id }}").modal("hide");
                                                        toastr.success("Payment Status has been successfully updated.", "", positionsClass);
                                                        location.reload();
                                                    },
                                                });
                                            });
                                    </script>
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
    @include('backend.booking.warning_modal')
    {{-- @include('backend.booking.ajax_confirm_delete_checkbox_modal') --}}
    @include('backend.booking.ajax_confirm_delete_modal')
    {{-- @include('backend.booking.ajax_confirm_status_change_modal') --}}
    @include('backend.booking.ajax_booking_admin_note_modal')
    {{-- @include('backend.booking.ajax_additional_stop_modal') --}}
@endsection
@section('script')
    <!-- BEGIN PAGE LEVEL PLUGINS -->
    <script src="{{ asset('backend_assets/global/scripts/datatable.js') }}" type="text/javascript"></script>
    <script src="{{ asset('backend_assets/global/plugins/datatables/datatables.min.js') }}" type="text/javascript">
    </script>
    <script src="{{ asset('backend_assets/global/plugins/datatables/plugins/bootstrap/datatables.bootstrap.js') }}"
        type="text/javascript"></script>
    <script src="{{ asset('backend_assets/global/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js') }}"
        type="text/javascript"></script>
    <script src="{{asset('pages/scripts/components-date-time-pickers.min.js')}}" type="text/javascript"></script>
    <script src="{{ asset('backend_assets/global/plugins/bootstrap-timepicker/js/bootstrap-timepicker.min.js') }}"
        type="text/javascript"></script>
    <!-- END PAGE LEVEL PLUGINS -->
    <script src="{{ url('backend-js/booking/ajax.js') }}" type="text/javascript"></script>
    <!-- BEGIN PAGE LEVEL SCRIPTS -->
    <script src="{{asset('pages/scripts/table-datatables-fixedheader.min.js')}}" type="text/javascript"></script>
    <!-- END PAGE LEVEL SCRIPTS -->

    @include('backend.booking.table-datatables-managed-min-js')
    <script>
        $("#btnRefresh").click(function() {
            location.reload();
            toastr.success('Reloaded', '', positionsClass);
        });

        @if (isset($datas['book_date']))
            $(document).ready(function() {
                var val = "{{ $datas['book_date'] }}";
                if (val == 'custom') {
                    $('.date_range_custom').show();
                } else {
                    $('.date_range_custom').hide();
                }
            });
        @endif

        function showDateRange(val) {
            if (val == 'custom') {
                $('.date_range_custom').show();
            } else {
                $('.date_range_custom').hide();
            }
        }

        function warning_modal_show(message) {
            $('.warning_title').html('Warning!');
            $('.warning_desc').html(message);
            $('#warning_modal').modal('show');
        }
        $(document).ready(function() {
            let html =
                '<select name="paginate" id="mypaginate" class="form-control input-sm input-xsmall input-inline" style="" onchange="return optioncheck(this.value);">';
            @if (isset($page_limit) && !empty($page_limit))
                @foreach ($page_limit as $val)
                    html +=
                        '<option value="{{ $val->limit_no }}" @if (isset($limit) && $limit == $val->limit_no) selected @endif>{{ $val->limit_no }}</option>';
                @endforeach
            @endif
            html +=
                '</select><span class="selectedItemsNumber btn btn-transparent dark btn-outline btn-sm active" style="display: none;"></span>';
            $('.dataTables_length').replaceWith(html);
        });

        function optioncheck(val) {
            location.href = js_base_url + "/booking/list?limit=" + val;
        }
        $(".row_sel").change(function() {
            if ($('.row_sel:checked').length > 0) {
                $('.selectedItemsNumber').show();
                $('.selectedItemsNumber').html($('.row_sel:checked').length + ' rows selected');
                $('.delete_option').show();
            } else {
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
            } else {
                $('input.row_sel:checkbox:checked').each(function() {
                    selected_row.push($(this).val());
                });
                $('#deleteMessageBox').modal('show');
            }
        }

        $(function() {
            $('#deleteMessageBox').find('.modal-footer #confirm_yes').on('click', function() {
                $.ajax({
                    type: "POST",
                    url: js_base_url + "/booking/delete_selected",
                    headers: {
                        'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        'selected_row': selected_row
                    },
                    success: function(response) {
                        var obj = JSON.parse(response);
                        $("#deleteMessageBox").modal("hide");
                        for (var i = 0; i < obj.length; i++) {
                            $('#tr_' + obj[i]).fadeOut(300, 0, function() {
                                $(this).remove();
                            });
                        }
                        toastr.success('Selected booking has been successfully deleted.', '',
                            positionsClass);
                    }
                });
            });
        });
        $('#additionalStopModal').find('.modal-footer #confirm_yes').on('click', function() {
            var ids = $("#ids").val();
            var driver_process_status_ids = $("#driver_process_status_ids").val();
            var additional_stop_location = $("#additional_stop_location_modal").val();
            var thi = $(this);
            $.ajax({
                type: "POST",
                url: js_base_url + "/booking/ajax_dditional_stop",
                headers: {
                    'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
                },
                data: "ids=" + ids + "&driver_process_status_ids=" + driver_process_status_ids +
                    "&additional_stop_location=" + additional_stop_location,
                success: function(response) {
                    $("#additionalStopModal").modal("hide");
                    toastr.success('Additional Stop Added Successfully.', '', positionsClass);
                    location.reload();
                }
            });
        });
    </script>
@endsection
