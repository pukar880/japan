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
@endsection

@section('left-button')
    <div class="table-toolbar">
        <div class="row">
            <div class="col-md-6">
                <div class="btn-group">
                    @if (isset($login_role_id) && in_array($login_role_id, [1, 2, 3]))
                        <a href="{{ url(ADMIN . '/booking/add') }}" class="btn green btn-sm btn-outline sbold">
                            <i class="icon-plus"></i> Add New </a>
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
    <?php
    // if (in_array(Auth::user()->role_id, [1, 2, 3])) {
    // $limit_show_hide = 'none';
    ?>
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
                        'url' => ADMIN . '/booking/' . $segment_3,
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
                            @if (isset($login_role_id) && in_array($login_role_id, [1, 2, 3]))
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="control-label">Pax Name/Email/Mobile</label>
                                        <input type="text" name="key_name" id="key_name" data-required="1"
                                            class="form-control" placeholder="Enter Pax Name/Email/Mobile"
                                            value="{{ $datas['key_name'] ?? '' }}" />
                                    </div>
                                </div>
                            @endif
                            <?php
                            $book_date = [
                                //                                    'life Time' => -365*100,
                                // 'yearly' => 365,
                                // 'quarterly' => 91,
                                // 'monthly' => 30,
                                // 'weekly' => 7,
                                'today' => 0,
                                'tomorrow' => -1,
                                'In This Week' => -7,
                                'Next Week' => -14,
                                'In This Month' => -30,
                                'In This Quarter' => -91,
                                // 'In This Year' => -365,
                                'Custom' => 'custom',
                            ];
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
                                        <label class="control-label">Driver</label>
                                        <select name="driver_id" id="driver_id" class="form-control select2me">
                                            @if (isset($drivers) && !empty($drivers))
                                                <optgroup label="Driver">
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
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label class="control-label">Driver Status</label>
                                    <select name="driver_process_status_id" id="driver_process_status_id"
                                        class="form-control select2me">
                                        @if (isset($driver_process_status) && !empty($driver_process_status))
                                            <optgroup label="Status">
                                                <option value="">Select One</option>
                                                @foreach ($driver_process_status as $ks => $dps)
                                                    <option value="{{ $dps->id }}"
                                                        @if (isset($datas['driver_process_status_id']) && $datas['driver_process_status_id'] == $dps->id) selected @endif>
                                                        {{ $dps->title ?? '' }}</option>
                                                @endforeach
                                            </optgroup>
                                        @endif
                                    </select>
                                </div>
                            </div>
                            <?php
                            $confirm_status = ['Yes' => 'Confirmed', 'No' => 'Pending', 'Cancel' => 'Cancel'];
                            ?>
                            @if (isset($login_role_id) && in_array($login_role_id, [1, 2, 6, 3]))
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label class="control-label">Confirm Status</label>
                                        <select name="confirm_status" id="confirm_status" class="form-control select2me">
                                            @if (isset($confirm_status) && !empty($confirm_status))
                                                <optgroup label="Confirm Status">
                                                    <option value="">Select One</option>
                                                    @foreach ($confirm_status as $kcs => $cs)
                                                        <option value="{{ $kcs }}"
                                                            @if (isset($datas['confirm_status']) && $datas['confirm_status'] == $kcs) selected @endif>
                                                            {{ $cs ?? '' }}</option>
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
                            @if (isset($login_role_id) && in_array($login_role_id, [1, 2, 6]))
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
                                    <a href="{{ url(ADMIN . '/booking/list') }}"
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
    <?php
    // }
    // else {
    //     $limit_show_hide = 'show';
    // }
    ?>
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
                        <?php /* ?> ?>
                        @if (isset($login_role_id) && in_array($login_role_id, [1, 2, 3]))
                            {{-- <a href="javascript:void(0)" onclick="deleteRows()" class="btn btn-default btn-sm btn-circle delete_option" style="display: none;"><i class="fa fa-trash"></i> Delete</a> --}}

                            <div class="btn-group delete_option" style="display: none;">
                                <a class="btn red btn-outline btn-circle" href="javascript:;" data-toggle="dropdown">
                                    <i class="fa fa-share"></i>
                                    <span class="hidden-xs"> Actions </span>
                                    <i class="fa fa-angle-down"></i>
                                </a>
                                <ul class="dropdown-menu pull-right" id="data_table_action_tools">
                                    <li>
                                        <a href="javascript:;" data-action="0" class="tool-action">
                                            <i class="fa fa-warning"></i> Pending</a>
                                    </li>
                                    <li>
                                        <a href="javascript:;" data-action="1" class="tool-action">
                                            <i class="icon-check"></i> Confirmed</a>
                                    </li>
                                    <li>
                                        <a href="javascript:;" data-action="2" class="tool-action">
                                            <i class="icon-doc"></i> New Booking</a>
                                    </li>
                                    <li>
                                        <a href="javascript:;" data-action="2" class="tool-action">
                                            <i class="fa fa-trash"></i> Delete</a>
                                    </li>
                                </ul>
                            </div>
                        @endif
                        <?php */ ?>



                        <div class="btn-group">
                            {{-- <a class="btn red btn-outline btn-circle" href="javascript:;" data-toggle="dropdown">
                                    <i class="fa fa-download"></i>
                                    <span class="hidden-xs"> Export </span>
                                    <i class="fa fa-angle-down"></i>
                                </a> --}}
                            <ul class="dropdown-menu pull-right" id="data_table_tools">
                                {{-- <li>
                                        <a href="javascript:;" data-action="0" class="tool-action">
                                            <i class="icon-printer"></i> Print</a>
                                    </li>
                                    <li>
                                        <a href="javascript:;" data-action="1" class="tool-action">
                                            <i class="fa fa-copy"></i> Copy</a>
                                    </li>
                                    <li>
                                        <a href="javascript:;" data-action="2" class="tool-action">
                                            <i class="fa fa-file-pdf-o"></i> PDF</a>
                                    </li> --}}
                                {{-- <li>
                                        <a href="javascript:;" data-action="3" class="tool-action">
                                            <i class="fa fa-file-excel-o"></i> Excel</a>
                                    </li> --}}
                                {{-- <li>
                                        <a href="javascript:;" data-action="4" class="tool-action">
                                            <i class="icon-cloud-upload"></i> CSV</a>
                                    </li>
                                    <li>
                                        <a href="javascript:;" data-action="5" class="tool-action">
                                            <i class="icon-cloud-upload"></i> Columns</a>
                                    </li>
                                    <li class="divider"> </li>
                                    <li>
                                        <a href="javascript:;" data-action="6" class="tool-action">
                                            <i class="icon-refresh"></i> Reload</a>
                                    </li> --}}
                            </ul>
                        </div>

                    </div>
                </div>
                <div class="portlet-body">
                    <table class="table table-striped table-bordered table-hover table-checkable order-column"
                        id="data-table">
                        <thead>
                            <tr>
                                <th class="table-checkbox" style="width: 1px;">
                                    <input type="checkbox" class="group-checkable" data-set="#data-table .checkboxes" />
                                </th>
                                <th> ID#</th>
                                <th style="min-width: 125px;"> Change<br>Status</th>
                                {{-- <th style="min-width: 200px;"> Confirm<br>by</th> --}}
                                @if (isset($login_role_id) && in_array($login_role_id, [1, 2, 6]))
                                    <th style="min-width: 115px;"> Partner</th>
                                @endif
                                <th style="min-width: 80px;"> PAX<br>Name</th>
                                {{-- <th style="min-width: 220px;"> Driver<br>Status<br>Change</th> --}}
                                {{-- <th> Driver<br>Status</th> --}}
                                {{--                            <th> Email</th> --}}
                                {{-- <th style="min-width: 130px;"> Partner<br>Res. no</th> --}}
                                <th> Vehicle</th>
                                <th style="min-width: 100px;"> Pick Up Date</th>
                                <th style="min-width: 100px;"> Location</th>
                                @if (isset($login_role_id) && in_array($login_role_id, [1, 2, 6]))
                                    <th style="min-width: 115px;"> Supplier</th>
                                @endif
                                {{-- @if (isset($login_role_id) && !in_array($login_role_id, [4]))
                            <th style="min-width: 115px;"> Driver</th>
                            @endif --}}
                                <th style="min-width: 115px;"> Driver</th>

                                <?php /* ?> ?>
                                <th> Pick Up<br>Location</th>
                                <th> Arr.<br>Flight no.</th>
                                {{--                            <th> Arr. Flight<br>Date</th> --}}
                                {{--                            <th> Arr. Flight<br>Time</th> --}}
                                <th> Additional<br>Stop</th>
                                <th> Drop Off<br>Location</th>
                                <th> Dep.<br>Flight no.</th>
                                {{--                            <th> Dev. Flight<br>Date</th> --}}
                                {{--                            <th> Dev. Flight<br>Time</th> --}}
                                <th> No. of<br>Passenger</th>
                                <th> No. of<br>Luggage</th>
                                {{--                            <th> Accessible</th> --}}
                                <?php */ ?>
                                {{-- <th> Driver<br>Extra<br>Charge<br>Request</th> --}}
                                {{--                            <th style="min-width: 200px;"> Driver Issues</th> --}}

                                @if (isset($login_role_id) && in_array($login_role_id, [1, 2, 6]))
                                    <th> Payment<br>Status</th>
                                    {{-- <th style="min-width: 200px;"> Payment<br>Approved<br>by</th> --}}
                                @endif
                                <?php /* ?> ?>
                                <th> Role</th>
                                <th> Payment Status</th>
                                <th> Payment Approved by</th>
                                <th> Payment Approved Role</th>
                                <th> Payment Status Updated Date</th>
                                <?php */ ?>
                                {{-- <th style="min-width: 95px;"> Booking<br>Requested<br>Date</th> --}}
                                @if (isset($login_role_id) && in_array($login_role_id, [1, 2, 5, 6]) && $segment_3 == 'completed')
                                    <th style="min-width: 95px;"> Supplier<br>Charge<br>Amount<br>to Admin</th>
                                @endif
                                @if (isset($login_role_id) && in_array($login_role_id, [1, 2, 3, 6]) && $segment_3 == 'completed')
                                    <th style="min-width: 95px;"> Admin<br>Charge<br>Amount<br>to Partner</th>
                                @endif
                                <th style="width: 45px;"> Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @if (isset($booking) && !empty($booking))
                                @foreach ($booking as $keysts => $val)
                                    <?php
                                    if (in_array($login_role_id, [1, 2, 6]) && $val->confirm_status == 'Yes' && $val->driver_process_status_id != 8) {
                                        $driver_process_status_check = '';
                                    } elseif (in_array($login_role_id, [4]) && $val->confirm_status == 'Yes' && $val->pick_up_date == date('Y-m-d') && $val->driver_process_status_id >= 2 && $val->driver_process_status_id != 8) {
                                        $driver_process_status_check = '';
                                    } elseif (in_array($login_role_id, [5]) && $val->confirm_status == 'Yes' && $val->driver_process_status_id == 1) {
                                        $driver_process_status_check = '';
                                    } elseif (in_array($login_role_id, [1, 2, 6, 3, 4, 5]) && $val->confirm_status == 'Yes' && $val->driver_process_status_id == 8) {
                                        $driver_process_status_check = 'disabled=""';
                                    } else {
                                        $driver_process_status_check = 'disabled=""';
                                    }

                                    if (in_array($login_role_id, [1, 2, 6]) && $val->confirm_status == 'Yes' && $val->driver_id != '' && $val->driver_id != null && $val->driver_process_status_id != 8) {
                                        $driver_process_status_check_driver = '';
                                    } elseif (in_array($login_role_id, [4]) && $val->confirm_status == 'Yes' && $val->pick_up_date == date('Y-m-d') && $val->driver_id != '' && $val->driver_id != null && $val->driver_process_status_id >= 2 && $val->driver_process_status_id != 8) {
                                        $driver_process_status_check_driver = '';
                                    } elseif (in_array($login_role_id, [5]) && $val->confirm_status == 'Yes' && $val->driver_id != '' && $val->driver_id != null && $val->driver_process_status_id == 1) {
                                        $driver_process_status_check_driver = '';
                                    } elseif (in_array($login_role_id, [1, 2, 6, 3, 4, 5]) && $val->confirm_status == 'Yes' && $val->driver_process_status_id == 8) {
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

                                    $driver_process_status = \App\Libraries\Globallibrary::driverProcessStatusGreaterList($val->driver_process_status_id);
                                    $driverLocationTrackList = \App\Libraries\Globallibrary::driverLocationTrackList($val->id);
                                    $bookingInfo = $bookingObj->bookingDetail($val->id);
                                    $vehicleTypeInfo = $vehicleTypeObj->vehicle_typeSel($val->vehicle_type_id);
                                    $suppliers = \App\Libraries\Globallibrary::vehicleTypeRelatedSupplierList(5, $val->vehicle_type_id);
                                    $driverMessageInfo = \App\Libraries\Globallibrary::driverMessageList($val->id);
                                    $additionalLocationList = \App\Libraries\Globallibrary::additionalLocationList($val->id);

                                    $bookingSel = $bookingInfo;
                                    $partner_info = \App\Libraries\Globallibrary::getUserSel($bookingSel->partner_id);
                                    ?>
                                    <tr id="tr_{{ $val->id }}">
                                        <td><input type="checkbox" name="row_sel[]" class="checkboxes row_sel"
                                                value="{{ $val->id }}" id="row_sel_{{ $val->id }}" /></td>
                                        {{-- <td><a class="stat font-green" href="#bookingDetail_{{ $val->id }}" data-status="0"
                                        data-ids="{{ $val->id }}"
                                        data-toggle="modal">{{$val->id ?? ''}}</a></td> --}}
                                        <td><a class="stat font-green"
                                                href="{{ url(ADMIN . '/booking/detail/' . $val->id) }}"
                                                target="_blank">{{ $val->id ?? '' }}</a></td>
                                        <td>
                                            {!! Form::open([
                                                'url' => ADMIN . '/booking/admin_confirm_update/' . $val->id,
                                                'class' => 'form-horizontal',
                                                'id' => 'booking_list',
                                                'method' => 'post',
                                            ]) !!}

                                            <select class="form-control select2me" name="confirm_status"
                                                {{ $confirm_status_check }}
                                                id="confirm_status_booking_{{ $val->id }}">
                                                <option value="">Select One</option>
                                                <option value="Yes" @if (isset($val->confirm_status) && $val->confirm_status == 'Yes') selected @endif>
                                                    Confirmed
                                                </option>
                                                <option value="No" @if (isset($val->confirm_status) && $val->confirm_status == 'No') selected @endif>
                                                    Pending
                                                </option>
                                                <option value="Cancel" @if (isset($val->confirm_status) && $val->confirm_status == 'Cancel') selected @endif>
                                                    Cancel
                                                </option>
                                            </select>

                                            <button type="submit" class="btn green"
                                                {{ $confirm_status_check }}>Submit</button>
                                            {!! Form::close() !!}

                                            <span id="status_place_{{ $val->id }}">
                                                @if (isset($val->confirm_status) && $val->confirm_status == 'Yes')
                                                    {{-- <a class="stat font-green" href="#confirmStatus" data-status="No" --}}
                                                    {{-- data-ids="{{ $val->id }}" --}}
                                                    {{-- data-user="{{ $val->partner ?? '' }}" data-rel="status" --}}
                                                    {{-- data-toggle="modal" --}}
                                                    {{-- data-title="Status" --}}
                                                    {{-- data-message='Are you sure you want to change status for this booking ?'><span class="label label-sm label-success">Confirmed</span></a> --}}
                                                    <span class="label label-sm label-success">Confirmed</span>
                                                    <hr>
                                                    {{ $val->admin_name ?? '' }} <br>
                                                    @if (isset($val->admin_email) && !is_null($val->admin_email))
                                                        <b>Email : </b><i>{{ $val->admin_email ?? '' }}</i>
                                                    @endif
                                                    @if (isset($val->confirm_date) && !is_null($val->confirm_date))
                                                        <br><br>
                                                        <i><strong>Confirmed Date :</strong><br>
                                                            {{ \App\Libraries\Globallibrary::dateFormat_jsfy_d_smallAMPMs_Format($val->confirm_date) }}<br>
                                                        </i>
                                                    @endif
                                                @elseif(isset($val->confirm_status) && $val->confirm_status == 'Cancel')
                                                    <span class="label label-sm label-warning">Cancel</span>
                                                @else
                                                    {{-- <a class="stat font-red-thunderbird" href="#confirmStatus" --}}
                                                    {{-- data-status="Yes" --}}
                                                    {{-- data-ids="{{ $val->id }}" --}}
                                                    {{-- data-user="{{ $val->partner ?? '' }}" data-rel="status" --}}
                                                    {{-- data-toggle="modal" --}}
                                                    {{-- data-title="Status" --}}
                                                    {{-- data-message='Are you sure you want to change status for this booking ?'><span class="label label-sm label-danger">Pending</span></a> --}}
                                                    <span class="label label-sm label-danger">Pending</span>
                                                @endif
                                            </span>
                                        </td>
                                        {{-- <td> {{$val->admin_name ?? '' }}
                                    @if (isset($val->confirm_date) && !is_null($val->confirm_date))
                                    <br><br>
                                    <i><strong>Confirmed Date :</strong><br>
                                        {{ \App\Libraries\Globallibrary::dateFormat_jsfy_d_smallAMPMs_Format($val->confirm_date)}}<br>
                                    </i>
                                    @endif
                                </td> --}}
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
                                        @endif
                                        <td>
                                            @if (isset($login_role_id) && in_array($login_role_id, [1, 2, 6]))
                                                <a href="{{ url(ADMIN . '/booking/edit/' . $val->id) }}">{{ $val->c_title ?? '' }}
                                                    {{ $val->c_first_name ?? '' }} {{ $val->c_last_name ?? '' }}</a>
                                            @elseif(isset($login_role_id) && in_array($login_role_id, [3]))
                                                @if (isset($val->confirm_status) && $val->confirm_status == 'No')
                                                    <a href="{{ url(ADMIN . '/booking/edit/' . $val->id) }}">{{ $val->c_title ?? '' }}
                                                        {{ $val->c_first_name ?? '' }} {{ $val->c_last_name ?? '' }}</a>
                                                @else
                                                    <a href="{{ url(ADMIN . '/booking/detail/' . $val->id) }}">{{ $val->c_title ?? '' }}
                                                        {{ $val->c_first_name ?? '' }} {{ $val->c_last_name ?? '' }}</a>
                                                @endif
                                            @else
                                                <a href="{{ url(ADMIN . '/booking/detail/' . $val->id) }}">{{ $val->c_title ?? '' }}
                                                    {{ $val->c_first_name ?? '' }} {{ $val->c_last_name ?? '' }}</a>
                                            @endif
                                            <br><b>Contact :
                                            </b><i>({{ $val->dialing_code ?? '' }}){{ $val->c_mobile ?? '' }}</i>
                                        </td>
                                        {{-- <td> {{$val->driver_process_status ?? ''}}</td> --}}
                                        {{--                                    <td> {{$val->c_email ?? '' }} </td> --}}
                                        {{-- <td> {{$val->partner_res_no ?? ''}}</td> --}}
                                        <td><b>Body Style Type:</b> {{ $val->body_style_type ?? '' }}
                                            {{-- - {{ $val->body_style_type_id ?? '' }} --}}
                                            <br><br>
                                            <b>Vehicle:</b> {{ $val->vehicle_type ?? '' }}
                                            {{-- - {{ $val->vehicle_type_id ?? '' }}  --}}
                                            <br><br>
                                            {{-- <b>Vehicle:</b> {{ $vehicleTypeInfo->title ?? '' }} - {{ $val->vehicle_type_id ?? '' }} <br><br> --}}
                                            {{-- <b>Name:</b>{{$val->vehicle_name ?? ''}} <br><br>
                                        <b><i>Plate No.:</b> {{$val->registration_no ?? ''}}</i> --}}
                                        </td>
                                        <td>
                                            {{-- {{ \App\Libraries\Globallibrary::dateFormat_mjy($val->pick_up_date)}} {{ \App\Libraries\Globallibrary::datetimeMinAMPMFormat($val->pick_up_time)}} --}}
                                            {{ \App\Libraries\Globallibrary::normalDateFormat($val->pick_up_date) }}<br>{{ \App\Libraries\Globallibrary::datetimeMinAMPMFormat($val->pick_up_time) }}
                                        </td>
                                        <td>
                                            <b>Pickup Location : </b>{{ $val->pick_up_location ?? '' }}<br><br>
                                            @if (isset($bookingInfo->additional_stop) &&
                                                    !empty($bookingInfo->additional_stop) &&
                                                    (!empty($bookingInfo->additional_stop_location_main) || count($additionalLocationList) > 0))
                                                <b>Additional Stop : </b><a
                                                    href="#bookingAdditionalStop_{{ $val->id }}"
                                                    data-ids="{{ $val->id }}" data-toggle="modal"> See More
                                                </a><br><br>
                                            @endif
                                            <b>Drop Off Location : </b>{{ $val->drop_off_location ?? '' }}
                                        </td>
                                        @if (isset($login_role_id) && in_array($login_role_id, [1, 2, 6]))
                                            <td>
                                                {!! Form::open([
                                                    'url' => ADMIN . '/booking/admin_assign_to_supplier_update/' . $val->id,
                                                    'class' => 'form-horizontal',
                                                    'id' => 'suppplier_list',
                                                    'method' => 'post',
                                                ]) !!}
                                                <select name="supplier_id" id="supplier_check_id_{{ $val->id }}"
                                                    class="form-control select2me" {{ $confirm_status_check }}
                                                    {{ $driver_process_status_check }}>
                                                    @if (isset($suppliers) && !empty($suppliers))
                                                        <optgroup label="Supplier">
                                                            <option value="">Select One</option>
                                                            @foreach ($suppliers as $ks => $s)
                                                                <option value="{{ $s->id }}"
                                                                    @if (isset($val->supplier_id) && $val->supplier_id == $s->id) selected @endif>
                                                                    {{ $s->name ?? '' }}({{ $s->email ?? '' }})</option>
                                                            @endforeach
                                                            @if (isset($val->supplier_id) && $val->supplier_id != 0 && $val->supplier_id != null)
                                                                <option value="0"
                                                                    @if (isset($val->supplier_id) && $val->supplier_id == 0) selected @endif>
                                                                    Cancel</option>
                                                            @endif
                                                        </optgroup>
                                                    @endif
                                                </select>
                                                <button type="submit" class="btn green" {{ $confirm_status_check }}
                                                    {{ $driver_process_status_check }}>Submit</button>
                                                {!! Form::close() !!}

                                                <a
                                                    href="{{ url(ADMIN . '/user/viewdetail/' . \App\Libraries\Globallibrary::encode($val->supplier_id)) }}">{{ $val->supplier ?? '' }}</a><br>
                                                @if (isset($val->supplier_id) && !empty($val->supplier_id))
                                                    <b>Email : </b><i>{{ $val->supplier_email ?? '' }}
                                                        {{-- - {{ $val->supplier_id ?? '' }} --}}
                                                    </i>
                                                @endif
                                            </td>
                                        @else
                                            <input type="hidden" name="supplie_id"
                                                id="supplier_check_id_{{ $val->id }}"
                                                value="{{ $val->supplier_id ?? 0 }}">
                                        @endif
                                        {{-- @if (isset($login_role_id) && !in_array($login_role_id, [4])) --}}
                                        <td>
                                            @if (isset($login_role_id) && in_array($login_role_id, [1, 2, 6, 5]))
                                                {!! Form::open([
                                                    'url' => ADMIN . '/booking/' . $assign_to_driver_update_action . '/' . $val->id,
                                                    'class' => 'form-horizontal',
                                                    'id' => 'driver_list',
                                                    'method' => 'post',
                                                ]) !!}
                                                <input type="hidden" name="supplier_id" id="supplier_id"
                                                    value="{{ $val->supplier_id ?? 0 }}">
                                                <select name="driver_id" id="driver_check_id_{{ $val->id }}"
                                                    class="form-control select2me" {{ $driver_select_check }}>
                                                    @if (isset($drivers) && !empty($drivers))
                                                        <optgroup label="Driver">
                                                            <option value="">Select One</option>
                                                            @foreach ($drivers as $kd => $d)
                                                                <option value="{{ $d->id }}"
                                                                    @if (isset($val->driver_id) && $val->driver_id == $d->id) selected @endif>
                                                                    {{ $d->name ?? '' }}({{ $d->email ?? '' }})</option>
                                                            @endforeach
                                                            {{-- @if (isset($val->driver_id) && $val->driver_id != 0 && $val->driver_id != null)
                                                        <option value="0" @if (isset($val->driver_id) && $val->driver_id == 0) selected @endif>Cancel</option>
                                                        @endif --}}
                                                        </optgroup>
                                                    @endif
                                                </select>
                                                <button type="submit" class="btn green"
                                                    {{ $driver_select_check }}>Submit</button>
                                                {!! Form::close() !!}
                                                <a
                                                    href="{{ url(ADMIN . '/user/viewdetail/' . \App\Libraries\Globallibrary::encode($val->driver_id)) }}">{{ $val->driver ?? '' }}</a><br>
                                            @else
                                                @if (isset($login_role_id) && in_array($login_role_id, [1, 2, 6, 3]))
                                                    {{ $val->driver ?? '' }}
                                                    @if (isset($val->driver_id) && !empty($val->driver_id))
                                                        <b>Contact : </b><i>{{ $val->driver_phone ?? '' }}</i>
                                                    @else
                                                        <input type="hidden" name="driver_id"
                                                            id="driver_check_id_{{ $val->id }}"
                                                            value="{{ $val->driver_id ?? 0 }}">
                                                    @endif
                                                    <hr>
                                                @endif
                                            @endif

                                            Driver Status Change :
                                            {!! Form::open([
                                                'url' => ADMIN . '/booking/driver_status_update/booking_list/' . $val->id,
                                                'class' => 'form-horizontal',
                                                'id' => 'booking_list',
                                                'method' => 'post',
                                            ]) !!}
                                            <select name="driver_process_status_id"
                                                id="driver_process_status_id_{{ $val->id }}"
                                                class="form-control select2me" {{ $driver_process_status_check }}
                                                {{ $driver_process_status_check_driver }}>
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
                                                    class="form-control" placeholder="Enter Driver Message"
                                                    value="" {{ $driver_process_status_check }}
                                                    {{ $driver_process_status_check_driver }} />
                                            @endif
                                            <button type="submit" class="btn green" {{ $driver_process_status_check }}
                                                {{ $driver_process_status_check_driver }}>Submit</button>
                                            {!! Form::close() !!}
                                            <b>Status : </b><i>{{ $val->driver_process_status ?? '' }}</i>

                                            @if (isset($login_role_id) && in_array($login_role_id, [1, 2, 6, 3, 5]))
                                                @if (isset($driverLocationTrackList) && !empty($driverLocationTrackList) && count($driverLocationTrackList) > 0)
                                                    <hr><b>Driver Location : </b><a
                                                        href="{{ url(ADMIN . '/booking/location/' . $val->id) }}"> Click
                                                        Here</a>
                                                @endif
                                            @endif
                                            @if (isset($driverMessageInfo) && !empty($driverMessageInfo) && count($driverMessageInfo) > 0)
                                                <div class="mt-comment-info">
                                                    <span class="mt-comment-author">Driver Message : </span> <i><a
                                                            href="#driverMessageList_{{ $val->id }}"
                                                            data-ids="{{ $val->id }}" data-toggle="modal"> Click
                                                            Here to Display Driver Message</a></i>
                                                </div>
                                            @endif
                                        </td>
                                        {{-- @endif --}}


                                        <?php /* ?> ?>
                                        <td> {{ $val->pick_up_location ?? '' }}</td>
                                        <td> {{ $val->arr_flight_no ?? '' }}</td>
                                        {{--                                    <td> {{ \App\Libraries\Globallibrary::dateFormat_mjy($val->arr_flight_date)}}</td> --}}
                                        {{--                                    <td> {{ \App\Libraries\Globallibrary::datetimeMinAMPMFormat($val->arr_flight_time)}}</td> --}}
                                        <td> {{ isset($val->additional_stop) && $val->additional_stop == 'Yes' ? $val->additional_stop_location : 'No' }}
                                        </td>
                                        <td> {{ $val->drop_off_location ?? '' }}</td>
                                        <td> {{ $val->dep_flight_no ?? '' }}</td>
                                        {{--                                    <td> {{ \App\Libraries\Globallibrary::dateFormat_mjy($val->dep_flight_date)}}</td> --}}
                                        {{--                                    <td> {{ \App\Libraries\Globallibrary::datetimeMinAMPMFormat($val->dep_flight_time)}}</td> --}}
                                        <td> {{ $val->no_of_passengers ?? '' }}</td>
                                        <td> {{ $val->luggage_count ?? '' }}</td>
                                        {{--                                    <td> {{$val->accessibles ?? ''}}</td> --}}
                                        <?php */ ?>
                                        {{-- <td> {{$val->extra_charge_request ?? ''}}</td> --}}
                                        {{--                                    <td> --}}
                                        {{--                                        {{isset($val->driver_issues) && $val->driver_issues!=NULL?$val->driver_issues:'No'}} --}}
                                        {{--                                    </td> --}}

                                        @if (isset($login_role_id) && in_array($login_role_id, [1, 2, 6]))
                                            <td><span id="payment_status_place_{{ $val->id }}">
                                                    @if (isset($val->payment_status) && $val->payment_status == 1)
                                                        <a class="stat font-green" href="#confirmStatus" data-status="0"
                                                            data-ids="{{ $val->id }}"
                                                            data-user="{{ $val->partner ?? '' }}" data-rel="status"
                                                            data-toggle="modal" data-title="Status"
                                                            data-message='Are you sure you want to change status for this booking payment status ?'><span
                                                                class="label label-sm label-success">Payment
                                                                Done</span></a>
                                                    @else
                                                        <a class="stat font-red-thunderbird" href="#confirmStatus"
                                                            data-status="1" data-ids="{{ $val->id }}"
                                                            data-user="{{ $val->partner ?? '' }}" data-rel="status"
                                                            data-toggle="modal" data-title="Status"
                                                            data-message='Are you sure you want to change status for this booking payment status ?'><span
                                                                class="label label-sm label-danger">Payment
                                                                Pending</span></a>
                                                    @endif
                                                </span>
                                                <hr>

                                                <span id="payment_invoice_status_place_{{ $val->id }}">
                                                    @if (isset($val->payment_invoice_status) && $val->payment_invoice_status == 1)
                                                        <span class="label label-sm label-success">Invoiced</span>
                                                    @else
                                                        <span class="label label-sm label-danger">Not Invoice</span>
                                                    @endif
                                                </span>
                                                <hr>

                                                @if (!empty($val->extra_charge_request) && $val->extra_charge_request != '')
                                                    <i><strong>Driver Extra Charge Request :</strong><br>
                                                        {{ $val->extra_charge_request ?? '' }}br>
                                                    </i>
                                                    <hr>
                                                @endif

                                                {{ $val->p_u_admin_name ?? '' }}
                                                @if (isset($val->payment_status_updated_date) && !is_null($val->payment_status_updated_date))
                                                    <br><br>
                                                    <i><strong>Payment Date :</strong><br>
                                                        {{ \App\Libraries\Globallibrary::dateFormat_jsfy_d_smallAMPMs_Format($val->payment_status_updated_date) }}<br>
                                                    </i>
                                                @endif
                                            </td>
                                            {{-- <td> {{$val->p_u_admin_name ?? '' }}
                                            @if (isset($val->payment_status_updated_date) && !is_null($val->payment_status_updated_date))
                                                <br><br>
                                                <i><strong>Payment Date :</strong><br>
                                                    {{ \App\Libraries\Globallibrary::dateFormat_jsfy_d_smallAMPMs_Format($val->payment_status_updated_date)}}<br>
                                                </i>
                                            @endif
                                        </td> --}}
                                        @endif

                                        <?php /* ?> ?>
                                        <td> {{ $val->admin_role ?? '' }} </td>
                                        <td><span id="payment_status_place_{{ $val->id }}">
                                                @if (isset($val->payment_status) && $val->payment_status == 1)
                                                    <a class="stat font-green" href="#confirmStatus" data-status="0"
                                                        data-ids="{{ $val->id }}"
                                                        data-user="{{ $val->partner ?? '' }}" data-rel="status"
                                                        data-toggle="modal" data-title="Status"
                                                        data-message='Are you sure you want to change status for this booking payment status ?'><span
                                                            class="label label-sm label-success">Confirmed</span></a>
                                                @else
                                                    <a class="stat font-red-thunderbird" href="#confirmStatus"
                                                        data-status="1" data-ids="{{ $val->id }}"
                                                        data-user="{{ $val->partner ?? '' }}" data-rel="status"
                                                        data-toggle="modal" data-title="Status"
                                                        data-message='Are you sure you want to change status for this booking payment status ?'><span
                                                            class="label label-sm label-danger">Pending</span></a>
                                                @endif
                                            </span>
                                        </td>
                                        <td> {{ $val->p_u_admin_name ?? '' }} </td>
                                        <td> {{ $val->p_u_admin_role ?? '' }} </td>
                                        <td> {{ $val->payment_status_updated_date ?? '' }} </td>
                                        <?php */ ?>
                                        {{-- <td>{{ \App\Libraries\Globallibrary::dateFormat_jsfy_d_smallAMPMs_Format($val->requested_date)}}</td> --}}
                                        @if (isset($login_role_id) &&
                                                in_array($login_role_id, [1, 2, 5, 6]) &&
                                                $segment_3 == 'completed' &&
                                                $val->driver_process_status_id == 8)
                                            <td>{{ CURRENCY_SYMBOL }}{{ $val->supplier_charge_amt ?? 0 }} <br>
                                                Tolls : {{ CURRENCY_SYMBOL }}{{ $val->supplier_tolls_amt ?? 0 }} <br>
                                                Parking : {{ CURRENCY_SYMBOL }}{{ $val->supplier_parking_amt ?? 0 }}
                                            </td>
                                        @endif
                                        @if (in_array($login_role_id, [1, 2, 3, 6]) &&
                                                $val->driver_process_status_id == 8 &&
                                                $val->confirm_status == 'Yes' &&
                                                $segment_3 == 'completed')
                                            <td>{{ CURRENCY_SYMBOL }}{{ $val->admin_charge_amt ?? 0 }}</td>
                                        @endif
                                        <td>
                                            @if (isset($login_role_id) && in_array($login_role_id, [1, 2, 3, 5, 6]))
                                                <div class="btn-group pull-right">
                                                    <button class="btn green  btn-outline dropdown-toggle"
                                                        data-toggle="dropdown"> Actions <i
                                                            class="fa fa-angle-down"></i></button>
                                                    <ul class="dropdown-menu pull-right">

                                                        <li><a href="{{ url(ADMIN . '/booking/detail/' . $val->id) }}"
                                                                target="_blank"><i class="fa fa-eye"></i> Detail </a></li>
                                                        @if (in_array($login_role_id, [3]) &&
                                                                $val->driver_process_status_id == 8 &&
                                                                $val->confirm_status == 'Yes' &&
                                                                $segment_3 == 'completed' &&
                                                                $val->admin_charge_amt > 0)
                                                            <li><a href="{{ url(ADMIN . '/booking/invoice/' . $val->id) }}"><i
                                                                        class="fa fa-file"></i> Invoice </a></li>
                                                        @elseif(isset($login_role_id) && in_array($login_role_id, [1, 2, 6]))
                                                            <li><a href="{{ url(ADMIN . '/booking/invoice/' . $val->id) }}"><i
                                                                        class="fa fa-file"></i> Invoice </a></li>
                                                        @endif
                                                        {{-- <li><a href="#bookingDetail_{{ $val->id }}" data-ids="{{ $val->id }}" data-toggle="modal"> <i class="fa fa-eye"></i> Detail </a></li> --}}
                                                        @if (isset($login_role_id) && in_array($login_role_id, [1, 2, 6]))
                                                            <li><a href="{{ url(ADMIN . '/booking/edit/' . $val->id) }}"> <i
                                                                        class="fa fa-edit"></i> Edit </a></li>
                                                        @elseif(isset($login_role_id) && in_array($login_role_id, [3]))
                                                            @if (isset($val->confirm_status) && $val->confirm_status == 'No')
                                                                <li><a href="{{ url(ADMIN . '/booking/edit/' . $val->id) }}">
                                                                        <i class="fa fa-edit"></i> Edit </a></li>
                                                            @endif
                                                        @else
                                                        @endif

                                                        @if (isset($login_role_id) && in_array($login_role_id, [1, 2, 6]))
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
                                                        @elseif(isset($login_role_id) && in_array($login_role_id, [3]))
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
                                                        @if (in_array($login_role_id, [1, 2, 6, 5]) &&
                                                                $val->driver_process_status_id == 8 &&
                                                                $val->confirm_status == 'Yes' &&
                                                                $segment_3 == 'completed')
                                                            <li><a href="#confirmAddChargetoAdmin"
                                                                    data-ids="{{ $val->id }}"
                                                                    data-admin_ids="{{ $val->confirm_by }}"
                                                                    data-user="{{ $val->admin_name ?? '' }}"
                                                                    data-supplier_charge_amt="{{ $val->supplier_charge_amt ?? '' }}"
                                                                    data-supplier_tolls_amt="{{ $val->supplier_tolls_amt ?? '' }}"
                                                                    data-supplier_parking_amt="{{ $val->supplier_parking_amt ?? '' }}"
                                                                    data-rel="supplier_charge" data-toggle="modal"
                                                                    data-title="Add Charge to {{ $val->admin_name ?? '' }}"
                                                                    data-message='Are you sure you want to add charge amount ?'><i
                                                                        class="fa fa-money"></i> Add Charge to Admin by
                                                                    Supplier</a>
                                                            </li>
                                                        @endif
                                                        @if (in_array($login_role_id, [1, 2, 6]) &&
                                                                $val->driver_process_status_id == 8 &&
                                                                $val->confirm_status == 'Yes' &&
                                                                $segment_3 == 'completed')
                                                            <li><a href="#confirmAddChargetoPartner"
                                                                    data-ids="{{ $val->id }}"
                                                                    data-admin_ids="{{ $val->confirm_by }}"
                                                                    data-partner_ids="{{ $val->partner_id }}"
                                                                    data-user="{{ $val->admin_name ?? '' }}"
                                                                    data-admin_charge_amt="{{ $val->admin_charge_amt ?? '' }}"
                                                                    data-rel="admin_charge" data-toggle="modal"
                                                                    data-title="Add Charge to {{ $val->partner ?? '' }} {{ $val->partner_email ?? '' }}"
                                                                    data-message='Are you sure you want to add charge amount ?'><i
                                                                        class="fa fa-money"></i> Add Charge to Partner</a>
                                                            </li>
                                                            <li><a href="#confirmPayment" data-ids="{{ $val->id }}"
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
                                                            '<option value="">No Driver Available</option>');
                                                    } else {
                                                        $('#driver_check_id_{{ $val->id }}').html('');
                                                        $('#driver_check_id_{{ $val->id }}').append(
                                                            '<option value="">-Select Driver-</option>');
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
                                            if (supplier_id != '') {
                                                $("#supplier_check_id_preview_{{ $val->id }}").val(supplier_id);
                                                $("#supplier_check_id_previews_{{ $val->id }}").html(supplier_id);
                                                $('#ajax_supplier_check_id_booking_email_preview_modal_{{ $val->id }}').modal('show');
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
                                                            '<option value="">No Driver Available</option>');
                                                    } else {
                                                        $('#driver_check_id_{{ $val->id }}').html('');
                                                        $('#driver_check_id_{{ $val->id }}').append(
                                                            '<option value="">-Select Driver-</option>');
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
                                        $("#driver_process_status_id_{{ $val->id }}").change(function() {
                                            var ids = {{ $val->id }};
                                            var driver_process_status_ids = $("#driver_process_status_id_{{ $val->id }}").val();
                                            if (driver_process_status_ids == 7) {
                                                $("#ids").val(ids);
                                                $("#driver_process_status_ids").val(driver_process_status_ids);
                                                $('#additionalStopModal').modal('show');
                                            }
                                        });
                                        $("#confirm_status_booking_{{ $val->id }}").change(function() {
                                            var confirm_status_booking = $("#confirm_status_booking_{{ $val->id }}").val();
                                            if (confirm_status_booking == 'Yes') {
                                                $('#ajax_confirm_status_booking_email_preview_modal_{{ $val->id }}').modal('show');
                                            } else if (confirm_status_booking == 'Cancel') {
                                                $('#ajax_cancel_status_booking_email_preview_modal_{{ $val->id }}').modal('show');
                                            } else {}
                                        });
                                    </script>

                                    @include('backend.booking.ajax_booking_detail_modal')
                                    @if (in_array($login_role_id, [1, 2, 6, 3, 4, 5]))
                                        @include('backend.booking.ajax_booking_driver_message_list_modal')
                                    @endif
                                    @if (in_array($login_role_id, [1, 2, 6, 5]))
                                        @include('backend.booking.ajax_booking_supplier_charge_to_admin_modal')
                                    @endif
                                    @if (in_array($login_role_id, [1, 2, 6]))
                                        @include('backend.booking.ajax_booking_admin_charge_to_partner_modal')
                                        @include('backend.booking.ajax_booking_admin_payment_status_to_partner_modal')
                                        @include('backend.booking.ajax_confirm_status_booking_email_preview_modal')
                                        @include('backend.booking.ajax_cancel_status_booking_email_preview_modal')
                                        @include('backend.booking.ajax_supplier_choose_booking_email_preview_modal')
                                    @endif

                                    @include('backend.booking.ajax_booking_additional_stop_modal')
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
