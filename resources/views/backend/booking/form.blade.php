<?php
// $vehicle_type_id = '';
$partner_booking_no = (\Session::get('partner_booking_no'))?\Session::get('partner_booking_no'):'';
$partner_id = (\Session::get('partner_id'))?\Session::get('partner_id'):'';
$body_style_type_id = (\Session::get('body_style_type_id'))?\Session::get('body_style_type_id'):'';
$vehicle_type_id = (\Session::get('vehicle_type_id'))?\Session::get('vehicle_type_id'):'';
$vehicle_info_id = (\Session::get('vehicle_info_id'))?\Session::get('vehicle_info_id'):'';

{{-- $pick_up_date = (\Session::get('pick_up_date'))?\Session::get('pick_up_date'):date('Y-m-d');
$pick_up_time = (\Session::get('pick_up_time'))?\Session::get('pick_up_time'):date('H:i', strtotime('+6 hours')); --}}

if(!in_array(Auth::user()->role_id,[1,2,6])){
$pick_up_date_time = date('Y-m-d H:i', strtotime('+6 hours'));
// $current_date_time = date('Y-m-d H:i');
$current_date_time = date('Y-m-d H:i', strtotime('+6 hours'));
}else {
    $pick_up_date_time = date('Y-m-d H:i');
    $current_date_time = date('Y-m-d H:i');
}

$pick_up_date_time_arr = explode(' ',$pick_up_date_time);
$pick_up_date = $pick_up_date_time_arr[0];
$pick_up_time = $pick_up_date_time_arr[1];

// if(isset(\Session::get('pick_up_time')) && \Session::get('pick_up_time') > date('H:i', strtotime('+15 minute'))){
//     $pick_up_time = \Session::get('pick_up_time');
// }else{
//     $pick_up_time = date('H:i', strtotime('+15 minute'));
// }
$pick_up_location_id = (\Session::get('pick_up_location_id'))?\Session::get('pick_up_location_id'):'';
$pickup_terminal = (\Session::get('pickup_terminal'))?\Session::get('pickup_terminal'):'';
$arr_flight_no = (\Session::get('arr_flight_no'))?\Session::get('arr_flight_no'):'';
$arr_flight_date = (\Session::get('arr_flight_date'))?\Session::get('arr_flight_date'):'';
$arr_flight_time = (\Session::get('arr_flight_time'))?\Session::get('arr_flight_time'):'';
$additional_stop = (\Session::get('additional_stop'))?\Session::get('additional_stop'):'No';
$additional_stop_location_main = (\Session::get('additional_stop_location_main'))?\Session::get('additional_stop_location_main'):'';
$additional_stop_location_2 = (\Session::get('additional_stop_location_2'))?\Session::get('additional_stop_location_2'):'';
$additional_stop_location_3 = (\Session::get('additional_stop_location_3'))?\Session::get('additional_stop_location_3'):'';
$additional_stop_location_4 = (\Session::get('additional_stop_location_4'))?\Session::get('additional_stop_location_4'):'';
$additional_stop_location_5 = (\Session::get('additional_stop_location_5'))?\Session::get('additional_stop_location_5'):'';
$drop_off_location_id = (\Session::get('drop_off_location_id'))?\Session::get('drop_off_location_id'):'';
$drop_off_terminal = (\Session::get('drop_off_terminal'))?\Session::get('drop_off_terminal'):'';
$dep_flight_no = (\Session::get('dep_flight_no'))?\Session::get('dep_flight_no'):'';
$dep_flight_date = (\Session::get('dep_flight_date'))?\Session::get('dep_flight_date'):'';
$dep_flight_time = (\Session::get('dep_flight_time'))?\Session::get('dep_flight_time'):'';
$no_of_passengers = (\Session::get('no_of_passengers'))?\Session::get('no_of_passengers'):'';
$luggage_count = (\Session::get('luggage_count'))?\Session::get('luggage_count'):'';
$accessibles = (\Session::get('accessibles'))?\Session::get('accessibles'):'No';
$c_title = (\Session::get('c_title'))?\Session::get('c_title'):'';
$c_first_name = (\Session::get('c_first_name'))?\Session::get('c_first_name'):'';
$c_last_name = (\Session::get('c_last_name'))?\Session::get('c_last_name'):'';
$c_display_name = (\Session::get('c_display_name'))?\Session::get('c_display_name'):'';
$dialing_code_id = (\Session::get('dialing_code_id'))?\Session::get('dialing_code_id'):'';
$c_mobile = (\Session::get('c_mobile'))?\Session::get('c_mobile'):'';
$c_email = (\Session::get('c_email'))?\Session::get('c_email'):'';
$other_request = (\Session::get('other_request'))?\Session::get('other_request'):'';
$driver_issues = (\Session::get('driver_issues'))?\Session::get('driver_issues'):'';
?>
@extends('backend.template.main_template')
@section('site_title')
    <title>{{ $title ?? config('app.name') }}</title>
@endsection
@section('css')
    <link href="{{ asset('backend_assets/global/plugins/jquery-multi-select/css/multi-select.css') }}" rel="stylesheet"
        type="text/css" />
    <link href="{{ asset('backend_assets/global/plugins/select2/css/select2.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('backend_assets/global/plugins/select2/css/select2-bootstrap.min.css') }}" rel="stylesheet"
        type="text/css">
    <link href="{{ asset('backend_assets/global/plugins/bootstrap-touchspin/bootstrap.touchspin.css') }}" rel="stylesheet"
        type="text/css" />

    <link href="{{ asset('backend_assets/global/plugins/bootstrap-switch/css/bootstrap-switch.min.css') }}" rel="stylesheet"
        type="text/css" />


    <link href="{{ asset('backend_assets/global/plugins/bootstrap-datepicker/css/bootstrap-datepicker3.min.css') }}"
        rel="stylesheet" type="text/css" />
    <link href="{{ asset('backend_assets/global/plugins/bootstrap-timepicker/css/bootstrap-timepicker.min.css') }}"
        rel="stylesheet" type="text/css" />
    <link href="{{ asset('backend_assets/global/css/plugins.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('layouts/layout/css/bootstrap-lightbox.min.css') }}" rel="stylesheet" type="text/css" />

    <style>
        /*Set the size of the div element that contains the map */
        #map {
            height: 400px;
            /* The height is 400 pixels */
            width: 100%;
            /* The width is the width of the web page */
        }

        .handicap-privacy-policy-btn {
            background: transparent;
            box-shadow: none;
            outline: none;
            border: none;
            outline: none;
            padding: 0;
            width: 50px;
        }

        .handicap-privacy-policy-btn>span {
            border: 2px solid #337ab7;
            color: #337ab7;
        }

        .handicap-privacy-policy-btn>span {
            display: inline-block;
            line-height: 14px;
            vertical-align: top;
            width: 18px;
        }

        i.fa.fa-wheelchair {
            color: #337ab7;
        }

        .help-block-error {
            color: #e73d4a;
        }

        .help-block {
            color: #FFAA3E;
        }

        .thumbnail a>img,
        .thumbnail>img {
            max-width: 56%;
        }
    </style>
@endsection
@section('content')
    @include('backend.flash_message.errors')
    <div class="row">
        <div class="col-md-12">
            <!-- BEGIN VALIDATION STATES-->
            <div class="portlet light portlet-fit portlet-form bordered">
                <div class="portlet-title">
                    <div class="caption font-dark">
                        @if ($btn == 'Add')
                            <i class="fa fa-plus-square font-dark"></i>
                        @else
                            <i class="fa fa-edit font-dark"></i>
                        @endif
                        <span class="caption-subject bold uppercase"> {{ $title ?? '' }}</span>
                    </div>
                    <div class="tools">
                        <a href="javascript:;" class="reload" id="btnRefresh" data-original-title="" title=""> </a>
                    </div>
                    <div class="actions">
                        <a class="btn btn-transparent dark btn-outline btn-circle btn-sm active"
                            href="{{ URL::previous() }}"><i class="icon-action-undo"></i> Back </a>
                    </div>
                </div>
                <div class="portlet-body">
                    <!-- BEGIN FORM-->
                    {!! Form::open([
                        'class' => 'form-horizontal',
                        'id' => 'booking_form',
                        'method' => 'post',
                        'enctype' => 'multipart/form-data',
                    ]) !!}
                    <div class="form-body">
                        <div class="alert alert-danger display-hide">
                            <button class="close" data-close="alert"></button>
                            You have some form errors. Please check below.
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-2">Your Booking No.<span class="required"> * </span></label>
                            <div class="col-md-2">
                                <input type="text" name="partner_booking_no" id="partner_booking_no" data-required="1"
                                    class="form-control"
                                    value="{{ $bookingSel->partner_booking_no ?? $partner_booking_no }}" required />
                            </div>
                        </div>
                        <div class="form-group">

                            @if (isset($login_role_id) && in_array($login_role_id, [1, 2, 6]))
                                <label class="control-label col-md-2">Partner <span class="required"> * </span></label>
                                <div class="col-md-2">
                                    <select class="form-control" name="partner_id" id="partner_id">
                                        <option value="">Select One</option>
                                        @if (isset($partners) && !empty($partners) && count($partners) > 0)
                                            @foreach ($partners as $val)
                                                <option value="{{ $val->id }}"
                                                    @if (isset($bookingSel->partner_id) && $bookingSel->partner_id == $val->id) selected
                                    @elseif(isset($partner_id) && $partner_id == $val->id)
                                    selected @endif>
                                                    {{ $val->name ?? '' }}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                            @elseif(isset($login_role_id) && in_array($login_role_id, [3]))
                                <input type="hidden" name="partner_id" id="partner_id" value="{{ $login_id }}">
                            @else
                            @endif

                            <label class="control-label col-md-2">Vehicle Type <span class="required"> * </span></label>
                            <div class="col-md-3">
                                <select class="form-control" name="body_style_type_id" id="body_style_type_id" required>
                                    <option value="">Select One</option>
                                    @if (isset($bodyStyleType) && !empty($bodyStyleType) && count($bodyStyleType) > 0)
                                        @foreach ($bodyStyleType as $val)
                                            <option value="{{ $val->id }}"
                                                @if (isset($bookingSel->body_style_type_id) && $bookingSel->body_style_type_id == $val->id) selected
                                    @elseif(isset($body_style_type_id) && $body_style_type_id == $val->id)
                                    selected @endif>
                                                {{ $val->title ?? '' }}</option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>

                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-2">Vehicle Image</label>
                            <div class="col-md-10">
                                <div class="fileinput fileinput-new" data-provides="fileinput">
                                    <?php $myfile = isset($body_style_typeSel->image) ? $body_style_typeSel->image : ''; ?>
                                    @if (File::exists($myfile))
                                        <div class="fileinput-new thumbnail" style="width: 200px; height: 150px;">
                                            <a data-toggle="lightbox"
                                                href="#demoLightbox_{{ $body_style_typeSel->id }}"><img
                                                    src="{!! url($myfile) !!}"
                                                    alt="{{ $body_style_typeSel->title ?? '' }}"
                                                    title="{{ $body_style_typeSel->title ?? '' }}"
                                                    class="img-responsive" /></a>
                                            <div id="demoLightbox_{{ $body_style_typeSel->id }}" class="lightbox fade"
                                                tabindex="-1" role="dialog" aria-hidden="true">
                                                <div class="lightbox-dialog">
                                                    <div class="lightbox-content">
                                                        <img src="{!! url($myfile) !!}">
                                                        <div class="lightbox-caption">
                                                            {{ $body_style_typeSel->title ?? '' }}
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <div class="fileinput-preview fileinput-exists thumbnail"
                                            style="max-width: 200px; max-height: 150px;"><img
                                                src="{{ url(DEFAULT_IMAGE) }}" /></div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="form-group">

                            <label class="control-label col-md-2">Car Model<span class="required"> * </span></label>
                            <div class="col-md-3">
                                <select class="form-control" name="vehicle_type_id" id="vehicle_type_id" required>
                                    <option value="">Select One</option>
                                    @if (isset($vehicleType) && !empty($vehicleType) && count($vehicleType) > 0)
                                        @foreach ($vehicleType as $val)
                                            <option value="{{ $val->id }}"
                                                @if (isset($bookingSel->vehicle_type_id) && $bookingSel->vehicle_type_id == $val->id) selected
                                    @elseif(isset($vehicle_type_id) && $vehicle_type_id == $val->id)
                                    selected @endif>
                                                {{ $val->title ?? '' }}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>

                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-2">Pick up Date
                                <span class="required"> * </span>
                            </label>
                            <div class="col-md-2">
                                <div class="input-group input-medium date date-picker" data-date-format="yyyy-mm-dd"
                                    data-date-start-date="d">
                                    <input type="text" id="pick_up_date" name="pick_up_date" class="form-control"
                                        value="{{ $bookingSel->pick_up_date ?? $pick_up_date }}"
                                        onchange="selectedDateDisplay(this.value)" required>
                                    <span class="input-group-btn">
                                        <button class="btn default" type="button">
                                            <i class="fa fa-calendar"></i>
                                        </button>
                                    </span>
                                </div>
                                <!-- /input-group -->
                                <span class="help-block"> Should be Japan Standard Date </span>
                            </div>
                            <label class="control-label col-md-3">Pick Up Time
                                <span class="required"> * </span>
                            </label>
                            <div class="col-md-3">
                                <div class="input-group">
                                    <input type="text" name="pick_up_time" id="pick_up_time"
                                        class="form-control timepicker timepicker-24"
                                        value="{{ $bookingSel->pick_up_time ?? $pick_up_time }}"
                                        onchange="selectedDateTimeDisplay(this.value)" required placeholder="Select Time"
                                        readonly>
                                    <span class="input-group-btn">
                                        <button class="btn default" type="button">
                                            <i class="fa fa-clock-o"></i>
                                        </button>
                                    </span>
                                </div>
                                <input type="hidden" id="pick_up_date_time" name="pick_up_date_time"
                                    value="{{ $pick_up_date_time ?? '' }}">
                                <input type="hidden" id="current_date_time" name="current_date_time"
                                    value="{{ $current_date_time ?? '' }}">
                                <span class="help-block"> Should be Japan Standard Time </span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-2">Pick up Location
                                <span class="required"> * </span>
                            </label>
                            <div class="col-md-6" id="pickup_location_multi_select">
                                <select class="form-control" name="pick_up_location_id" id="pick_up_location_id"
                                    required>
                                    <optgroup label="Select Location">
                                        @if (isset($locations) && !empty($locations) && count($locations) > 0)
                                            @foreach ($locations as $pul)
                                                <option value="{{ $pul->id }}"
                                                    @if (isset($bookingSel->pick_up_location_id) && $bookingSel->pick_up_location_id == $pul->id) selected
                                        @elseif(isset($pick_up_location_id) && $pick_up_location_id == $pul->id)
                                        selected @endif>
                                                    {{ $pul->location_name ?? '' }} - {{ $pul->types ?? 'n/a' }}</option>
                                            @endforeach
                                        @endif
                                    </optgroup>
                                </select>
                            </div>
                            <div class="form-group">
                                {{-- <label class="control-label col-md-2">&nbsp;</label> --}}
                                <div class="col-md-2">
                                    <a href="#confirmAddPickupLocation" class="btn green btn-sm btn-outline sbold"
                                        data-rel="add" data-toggle="modal"
                                        data-message='Are you sure you want to add Pickup Location ?'>
                                        <i class="icon-plus"></i> If any other </a>
                                </div>
                            </div>

                        </div>

                        <div class="pick_up_airport_location" style="display:none;">
                            <div class="form-group">
                                <label class="control-label col-md-2"><span class="pick_up_location_select">Pickup
                                        Terminal</span></label>
                                <div class="col-md-2">
                                    <input type="text" name="pickup_terminal" id="pickup_terminal" data-required="1"
                                        class="form-control pick_up_location_select"
                                        placeholder="Enter enter the pickup terminal"
                                        value="{{ $bookingSel->pickup_terminal ?? $pickup_terminal }}" />
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-2">Arr Flight No.
                                    {{-- <span class="required"> * </span> --}}
                                </label>
                                <div class="col-md-3">
                                    <input type="text" name="arr_flight_no" id="arr_flight_no" data-required="1"
                                        class="form-control" placeholder="Enter Arr Flight No."
                                        value="{{ $bookingSel->arr_flight_no ?? $arr_flight_no }}" />
                                </div>
                            </div>

                        </div>
                        <div class="form-group arr_flight_info" style="display: none;">
                            <label class="control-label col-md-2">Arr Flight Date
                                {{-- <span class="required"> * </span> --}}
                            </label>
                            <div class="col-md-2">
                                <div class="input-group input-medium date date-picker" data-date-format="yyyy-mm-dd"
                                    data-date-start-date="d">
                                    <input type="text" id="arr_flight_date" name="arr_flight_date"
                                        class="form-control selectedEndDate"
                                        value="{{ $bookingSel->arr_flight_date ?? '' }}">
                                    <span class="input-group-btn">
                                        <button class="btn default" type="button">
                                            <i class="fa fa-calendar"></i>
                                        </button>
                                    </span>
                                </div>
                                <!-- /input-group -->
                                {{-- <span class="help-block"> Select Arr Flight Date </span> --}}
                            </div>
                            <label class="control-label col-md-3">Arr Flight Time
                                {{-- <span class="required"> * </span> --}}
                            </label>
                            <div class="col-md-3">
                                <div class="input-group">
                                    <input type="text" name="arr_flight_time" id="arr_flight_time"
                                        class="form-control timepicker timepicker-24"
                                        value="{{ $bookingSel->arr_flight_time ?? '' }}"
                                        placeholder="Select Arr Flight Time" readonly>
                                    <span class="input-group-btn">
                                        <button class="btn default" type="button">
                                            <i class="fa fa-clock-o"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-md-2">Additional Stop ?</label>
                        <div class="col-md-1">
                            <input type="checkbox" name="additional_stop" id="additional_stop" class="make-switch"
                                data-on-text="Yes" data-off-text="No"
                                @if (isset($bookingSel->additional_stop) && $bookingSel->additional_stop == 'Yes') checked
                    @elseif(isset($additional_stop) && $additional_stop == 'Yes')
                    checked @endif>
                        </div>

                    </div>


                    <div class="additional_stop_location_check" style="display: none;">
                        <div class="form-group">
                            <label class="control-label col-md-2">Additional Stop Location Primary</label>
                            <div class="col-md-6">
                                <input type="text" name="additional_stop_location_main"
                                    id="additional_stop_location_main" class="form-control" data-required="1"
                                    placeholder="Enter enter the Additional Stop Location Primary"
                                    value="{{ $bookingSel->additional_stop_location_main ?? $additional_stop_location_main }}" />
                            </div>
                        </div>

                        <h3 class="form-section">More Additional Location
                            <a href="javascript:void(0);" class="add_button" title="Add field">
                                <button class="btn btn-sm green" type="button" style="">Add
                                    <i class="fa fa-plus"></i></button>
                            </a>
                        </h3>

                        <div class="field_wrapper" id="multiple_additional_location">
                            @if (isset($additional_location_list))
                                @foreach ($additional_location_list as $key => $val)
                                    <div class="group_additional_location additional_stop_location_{{ $val->id }}">
                                        <div class="form-group">
                                            <label class="control-label col-md-2">Additional Stop Location
                                                {{ $key + 1 }}</label>
                                            {{-- <label class="control-label col-md-2">Additional Stop Location</label> --}}
                                            {{-- <div class="col-md-6">
                            <input type="text" name="additional_stop_location[]" id="additional_stop_location_{{$val->id}}" class="form-control" data-required="1" placeholder="Enter enter the Additional Stop Location" value="{{ $val->additional_stop_location ?? $additional_stop_location  }}" />
                        </div> --}}

                                            <div class="col-md-6" id="drop_off_location_multi_select">
                                                <select class="form-control" name="additional_stop_location[]"
                                                    id="additional_stop_location_{{ $val->id }}">
                                                    <optgroup label="Select Location">
                                                        @if (isset($locations) && !empty($locations) && count($locations) > 0)
                                                            @foreach ($locations as $dol)
                                                                <option value="{{ $dol->location_name }}"
                                                                    @if (isset($val->additional_stop_location) && $val->additional_stop_location == $dol->location_name) selected @endif>
                                                                    {{ $dol->location_name ?? '' }} -
                                                                    {{ $dol->types ?? 'n/a' }}</option>
                                                            @endforeach
                                                        @endif
                                                    </optgroup>
                                                </select>
                                            </div>

                                            <div class="col-md-2">
                                                <a href="javascript:void(0);"
                                                    onclick="return removeAdditionalLocation({{ $val->id }})"
                                                    class="btn btn-sm red" title="Remove field">Remove <i
                                                        class="fa fa-minus"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                        <input type="hidden" name="additional_location_xCount" id="additional_location_xCount"
                            value="">
                        <input type="hidden" name="additional_location_divCount" id="additional_location_divCount"
                            value="">

                    </div>

                    <div class="form-group">
                        <label class="control-label col-md-2">Drop Off Location
                            <span class="required"> * </span>
                        </label>
                        <div class="col-md-6" id="drop_off_location_multi_select">
                            <select class="form-control" name="drop_off_location_id" id="drop_off_location_id" required>
                                <optgroup label="Select Location">
                                    @if (isset($locations) && !empty($locations) && count($locations) > 0)
                                        @foreach ($locations as $dol)
                                            <option value="{{ $dol->id }}"
                                                @if (isset($bookingSel->drop_off_location_id) && $bookingSel->drop_off_location_id == $dol->id) selected
                    @elseif(isset($drop_off_location_id) && $drop_off_location_id == $dol->id)
                    selected @endif>
                                                {{ $dol->location_name ?? '' }} - {{ $dol->types ?? 'n/a' }}</option>
                                        @endforeach
                                    @endif
                                </optgroup>
                            </select>
                            {{-- <span class="help-block"> You must select different location from above Pick Up Location </span> --}}
                        </div>
                        <div class="form-group">
                            {{-- <label class="control-label col-md-2">&nbsp;</label> --}}
                            <div class="col-md-2">
                                <a href="#confirmAddDropoffLocation" class="btn green btn-sm btn-outline sbold"
                                    data-rel="add" data-toggle="modal"
                                    data-message='Are you sure you want to add Dropoff Location ?'>
                                    <i class="icon-plus"></i> If any other </a>
                            </div>
                        </div>
                    </div>


                    <div class="drop_off_airport_location" style="display:none;">
                        <div class="form-group">
                            <label class="control-label col-md-2"><span class="drop_off_location_select">Drop Off
                                    Terminal</span></label>
                            <div class="col-md-2">
                                <input type="text" name="drop_off_terminal" id="drop_off_terminal" data-required="1"
                                    class="form-control drop_off_location_select"
                                    placeholder="Enter enter the drop off terminal"
                                    value="{{ $bookingSel->drop_off_terminal ?? $drop_off_terminal }}" />
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-2">Dep Flight No.
                                {{-- <span class="required"> * </span> --}}
                            </label>
                            <div class="col-md-3">
                                <input type="text" name="dep_flight_no" id="dep_flight_no" data-required="1"
                                    class="form-control" placeholder="Enter Dep Flight No."
                                    value="{{ $bookingSel->dep_flight_no ?? '' }}" />
                            </div>
                        </div>

                        <div class="form-group dep_flight_info" style="display: none;">
                            <label class="control-label col-md-2">Dep Flight Date
                                {{-- <span class="required"> * </span> --}}
                            </label>
                            <div class="col-md-2">
                                <div class="input-group input-medium date date-picker" data-date-format="yyyy-mm-dd"
                                    data-date-start-date="d">
                                    <input type="text" id="dep_flight_date" name="dep_flight_date"
                                        class="form-control selectedEndDate"
                                        value="{{ $bookingSel->dep_flight_date ?? '' }}">
                                    <span class="input-group-btn">
                                        <button class="btn default" type="button">
                                            <i class="fa fa-calendar"></i>
                                        </button>
                                    </span>
                                </div>
                                <!-- /input-group -->
                                {{-- <span class="help-block"> Select Dep Flight Date </span> --}}
                            </div>
                            <label class="control-label col-md-3">Dep Flight Time
                                {{-- <span class="required"> * </span> --}}
                            </label>
                            <div class="col-md-3">
                                <div class="input-group">
                                    <input type="text" name="dep_flight_time" id="dep_flight_time"
                                        class="form-control timepicker timepicker-24"
                                        value="{{ $bookingSel->dep_flight_time ?? '' }}"
                                        placeholder="Select Dep Flight Time" readonly>
                                    <span class="input-group-btn">
                                        <button class="btn default" type="button">
                                            <i class="fa fa-clock-o"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-md-2">No. of passenger <span class="required"> * </span></label>
                        <div class="col-md-3">
                            <input id="touchspin_5" type="number"
                                value="{{ $bookingSel->no_of_passengers ?? $no_of_passengers }}" name="no_of_passengers"
                                class="form-control" required>
                        </div>

                        <label class="control-label col-md-2">No. of luggage</label>
                        <div class="col-md-3">
                            <input id="touchspin_6" type="number"
                                value="{{ $bookingSel->luggage_count ?? $luggage_count }}" name="luggage_count"
                                class="form-control">
                        </div>
                    </div>

                    <div class="form-group">

                        <label class="control-label col-md-2"><i class="fa fa-wheelchair"></i> Accessible
                            <span>
                                <button type="button" data-toggle="tooltip" class="handicap-privacy-policy-btn"
                                    title=""
                                    data-original-title="We collect this data to ensure our vehicles/staff meet your individual needs.">
                                    <span>?</span>
                                </button>
                            </span>
                        </label>
                        <div class="col-md-3">
                            <input type="checkbox" name="accessibles" id="accessibles" class="make-switch"
                                data-on-text="Yes" data-off-text="No"
                                @if (isset($bookingSel->accessibles) && $bookingSel->accessibles == 'Yes') checked
        @elseif(isset($accessibles) && $accessibles == 'Yes')
        checked @endif>
                        </div>


                        <?php
         if(isset($login_role_id) && in_array($login_role_id,[4])){?>
                        <?php }
                            elseif (isset($login_role_id) && in_array($login_role_id,[5])) { ?>
                        <label class="control-label col-md-2">Chauffeur <span class="required"> * </span></label>
                        <div class="col-md-3">
                            <select class="form-control" name="driver_id" id="driver_id" required>
                                <option value="">Select One</option>
                                @if (isset($drivers) && !empty($drivers) && count($drivers) > 0)
                                    @foreach ($drivers as $val)
                                        <option value="{{ $val->id }}"
                                            @if (isset($bookingSel->driver_id) && $bookingSel->driver_id == $val->id) selected @endif>{{ $val->name ?? '' }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <?php }
                            else{ ?>
                        <?php }
                                ?>



                    </div>
                    @if (isset($login_role_id) && in_array($login_role_id, [1, 2, 4, 5, 6]))
                        @if ($btn == 'Update')
                            <div class="form-group">
                                <label class="control-label col-md-2">Chauffeur Process Status</label>
                                <div class="col-md-3">
                                    <select class="form-control" name="driver_process_status_id"
                                        id="driver_process_status_id">
                                        <option value="">Select One</option>
                                        @if (isset($driver_process_status) && !empty($driver_process_status) && count($driver_process_status) > 0)
                                            @foreach ($driver_process_status as $val)
                                                <option value="{{ $val->id }}"
                                                    @if (isset($bookingSel->driver_process_status_id) && $bookingSel->driver_process_status_id == $val->id) selected @endif>
                                                    {{ $val->title ?? '' }}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>

                                <div class="extra_charge_request">
                                    <label class="control-label col-md-2">Extra Charge Request</label>
                                    <div class="col-md-3">
                                        <textarea class="form-control" name="extra_charge_request" id="extra_charge_request" rows="3">{{ $bookingSel->extra_charge_request ?? old('extra_charge_request') }}</textarea>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endif
                    <div class="form-group">
                        <?php
                        $titleSrr = ['Mr.', 'Ms.', 'Mrs.', 'Dr.', 'Capt.', 'Sir'];
                        ?>
                        <label class="control-label col-md-2">Title</label>
                        <div class="col-md-3">
                            <select class="form-control" name="c_title" id="c_title" required>
                                <option value="">Select One</option>
                                @if (isset($titleSrr) && !empty($titleSrr) && count($titleSrr) > 0)
                                    @foreach ($titleSrr as $val)
                                        <option value="{{ $val }}"
                                            @if (isset($bookingSel->c_title) && $bookingSel->c_title == $val) selected
                @elseif(isset($c_title) && $c_title == $val)
                selected @endif>
                                            {{ $val ?? '' }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-md-2">Passenger's First Name
                            <span class="required"> * </span>
                        </label>
                        <div class="col-md-3">
                            <input type="text" name="c_first_name" id="c_first_name" data-required="1"
                                class="form-control" required placeholder="Enter Passenger's First Name"
                                value="{{ $bookingSel->c_first_name ?? $c_first_name }}" required />
                        </div>
                        <label class="control-label col-md-2">Passenger's Last Name
                        </label>
                        <div class="col-md-3">
                            <input type="text" name="c_last_name" id="c_last_name" data-required="1"
                                class="form-control" placeholder="Enter Passenger's Last Name"
                                value="{{ $bookingSel->c_last_name ?? $c_last_name }}" />
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-md-2">Passenger's Display Name</label>
                        <div class="col-md-3">
                            <input type="text" name="c_display_name" id="c_display_name" data-required="1"
                                class="form-control" placeholder="Enter Passenger's Display Name"
                                value="{{ $bookingSel->c_display_name ?? $c_display_name }}" />
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-md-2">Contact No.
                            {{-- <span class="required"> * </span> --}}
                        </label>
                        <div class="col-md-3">
                            <select class="form-control" name="dialing_code_id" id="dialing_code_id">
                                <option value="">Select One</option>
                                @if (isset($dialing_codes) && !empty($dialing_codes) && count($dialing_codes) > 0)
                                    @foreach ($dialing_codes as $val)
                                        <option value="{{ $val->id }}"
                                            @if (isset($bookingSel->dialing_code_id) && $bookingSel->dialing_code_id == $val->id) selected
                @elseif(isset($dialing_code_id) && $dialing_code_id == $val->id)
                selected @endif>
                                            {{ $val->country ?? '' }}({{ $val->intl_dialing_code ?? '' }})</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>

                        <div class="col-md-3">
                            <input type="text" name="c_mobile" id="c_mobile" data-required="1" class="form-control"
                                placeholder="Enter Contact No." value="{{ $bookingSel->c_mobile ?? $c_mobile }}" />
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-md-2">Email
                            {{-- <span class="required"> * </span> --}}
                        </label>
                        <div class="col-md-3">
                            <input type="email" name="c_email" id="c_email" data-required="1" class="form-control"
                                placeholder="Enter email" value="{{ $bookingSel->c_email ?? $c_email }}" />
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-md-2">Any special request/note</label>
                        <div class="col-md-3">
                            <textarea class="form-control" name="other_request" id="other_request" rows="3">{{ $bookingSel->other_request ?? $other_request }}</textarea>
                        </div>
                    </div>
                    @if (isset($login_role_id) && in_array($login_role_id, [1, 2, 6]))
                        <input type="hidden" name="confirm_status" value="{{ $bookingSel->confirm_status ?? 'No' }}">
                    @endif

                    @if (isset($login_role_id) && !in_array($login_role_id, [4, 5]))
                        <div class="form-actions">
                            <div class="row">
                                <div class="col-md-offset-3 col-md-9">
                                    <a class="btn green btn_submit_preview" href="#btn_submit_preview" data-ids="22"
                                        data-toggle="modal">Recheck before sending booking</a>
                                    {{-- <button type="submit" name="btn_submit" value="published" class="btn green">{{ $btn }}</button> --}}
                                    <a class="btn default" href="{{ URL::previous() }}">Cancel</a>
                                </div>
                            </div>
                        </div>
                    @endif
                    <!-- END VALIDATION STATES-->
                </div>
                {!! Form::close() !!}
                <!-- END FORM-->
            </div>
        </div>
    </div>
    </div>
    @include('backend.booking.ajax_booking_request_preview_modal')
    @include('backend.booking.ajax_confirm_location_add_modal')
@endsection


@section('script')
    <script src="{{ asset('backend_assets/global/plugins/jquery-validation/js/jquery.validate.min.js') }}"
        type="text/javascript"></script>
    <script src="{{ url('backend-js/booking/validation.js') }}" type="text/javascript"></script>
    <script src="{{ asset('backend_assets/global/plugins/select2/js/select2.full.min.js') }}" type="text/javascript">
    </script>

    <script src="{{ asset('backend_assets/global/plugins/bootstrap-touchspin/bootstrap.touchspin.js') }}"
        type="text/javascript"></script>
    <script src="{{ url('backend-js/booking/components-bootstrap-touchspin.js') }}" type="text/javascript"></script>

    {{-- <script src="{{asset('backend_assets/global/plugins/bootstrap-switch/js/bootstrap-switch.min.js')}}" type="text/javascript"></script> --}}
    <script src="{{ url('backend-js/booking/bootstrap-switch.js') }}" type="text/javascript"></script>

    <script src="{{ asset('backend_assets/global/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js') }}"
        type="text/javascript"></script>
    <script src="{{ asset('pages/scripts/components-date-time-pickers.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('backend_assets/global/plugins/bootstrap-timepicker/js/bootstrap-timepicker.min.js') }}"
        type="text/javascript"></script>
    <script src="{{ url('backend-js/booking/ajax.js') }}" type="text/javascript"></script>
    <script src="{{ asset('layouts/layout/scripts/bootstrap-lightbox.min.js') }}" type="text/javascript"></script>
    <script>
        $('#additional_stop').on('change.bootstrapSwitch', function(e) {
            //            console.log(e.target.checked);
            if (e.target.checked == true) {
                $('.additional_stop_location_check').show();
            } else {
                $('.additional_stop_location_check').hide();
            }
        });

        $(document).ready(function() {
            $('#additional_stop').bootstrapSwitch({
                on: 'Yes',
                off: 'No'
            });
            $('#accessibles').bootstrapSwitch({
                on: 'Yes',
                off: 'No'
            });

            if ($('input[name="additional_stop"]').is(':checked')) {
                $('.additional_stop_location_check').show();
            } else {
                $('.additional_stop_location_check').hide();
            }
        });


        $(document).ready(function() {
            var wrapper = $('.field_wrapper'); //Input field wrapper
            var num_group_additional_location = $('.group_additional_location').length;
            $('#additional_location_xCount').val(num_group_additional_location);
            $('#additional_location_divCount').val(num_group_additional_location);

            var y = num_group_additional_location; //Initial field counter is 1
            var addButton = $('.add_button'); //Add button selector
            $(addButton).click(function() { //Once add button is clicked

                var yy = parseInt($('#additional_location_divCount').val()) + 1;
                $('#additional_location_divCount').val(yy);

                var maxFieldY = 14; //Input fields increment limitation
                if (y < maxFieldY) {
                    y++; //Increment field counter
                    $('#additional_location_xCount').val(y);
                    // var fieldHTML = '<div class="group_additional_location additional_stop_location_temp_' + yy + '">' +
                    //     '<div class="form-group"><label class="control-label col-md-2">Additional Stop Location ' + yy + '</label><div class="col-md-6"><input type="text" name="additional_stop_location[]" id="additional_stop_location_' + yy + '" data-required="1" class="form-control additional_stop_location" placeholder="Enter Additional Location ' + yy + '" value="" aria-required="true" autocomplete="off" aria-invalid="false" aria-describedby="additional_location-error"><span id="additional_location-error" class="help-block help-block-error"></span></div><div class="col-md-2"><a href="javascript:void(0);" onclick="return removeAdditionalLocationTemp(' + yy + ')" class="btn btn-sm red" title="Remove field">Remove <i class="fa fa-minus"></i></a></div><div class="clearfix"></div>' +
                    //     // '<div class="form-group"><label class="control-label col-md-2">Additional Stop Location</label><div class="col-md-6"><input type="text" name="additional_stop_location[]" id="additional_stop_location_' + yy + '" data-required="1" class="form-control additional_stop_location" placeholder="Enter Additional Location" value="" aria-required="true" autocomplete="off" aria-invalid="false" aria-describedby="additional_location-error"><span id="additional_location-error" class="help-block help-block-error"></span></div><div class="col-md-2"><a href="javascript:void(0);" onclick="return removeAdditionalLocationTemp('+yy+')" class="btn btn-sm red" title="Remove field">Remove <i class="fa fa-minus"></i></a></div><div class="clearfix"></div>' +
                    //     '<div class="clearfix"></div></div>';

                    var fieldHTML = '<div class="group_additional_location additional_stop_location_temp_' +
                        yy + '">' +
                        '<div class="form-group"> <label class="control-label col-md-2">Additional Stop Location ' +
                        yy +
                        ' </label> <div class="col-md-6"> <select class="form-control" name="additional_stop_location[]" id="additional_stop_location_' +
                        yy +
                        '"> <optgroup label="Select Location"> @if (isset($locations) && !empty($locations) && count($locations) > 0) @foreach ($locations as $dol) <option value="{{ $dol->location_name }}">{{ $dol->location_name ?? '' }} - {{ $dol->types ?? 'n/a' }}</option> @endforeach @endif </optgroup> </select> <span id="additional_location-error" class="help-block help-block-error"></span></div><div class="col-md-2"><a href="javascript:void(0);" onclick="return removeAdditionalLocationTemp(' +
                        yy +
                        ')" class="btn btn-sm red" title="Remove field">Remove <i class="fa fa-minus"></i></a></div><div class="clearfix"></div>' +
                        '<div class="clearfix"></div></div>';

                    $(wrapper).append(fieldHTML); // Add field html
                }
            });
        });

        function removeAdditionalLocationTemp(id) {
            $('.additional_stop_location_temp_' + id).remove(); //Remove field html
            toastr.success('Remove Successfull', '', positionsClass);
        }

        function removeAdditionalLocation(id) {
            if (confirm('do you want to proceed')) {
                $.ajax({
                    type: "POST",
                    url: js_base_url + "/booking/delete_additional_location",
                    headers: {
                        'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
                    },
                    dataType: 'JSON',
                    data: {
                        id: id
                    },
                    success: function(response) {
                        $('.additional_stop_location_' + id).remove(); //Remove field html
                        toastr.success('Additional Location Delete Successfull', '', positionsClass);
                    }
                });
            }
        }

        $("#driver_process_status_id").change(function() {
            var driver_process_status_id = $('#driver_process_status_id').val();
            if (driver_process_status_id == 7) {
                $('.extra_charge_request').show();
            } else {
                $('.extra_charge_request').hide();
            }
        });
        $(document).ready(function() {
            var driver_process_status_id = $('#driver_process_status_id').val();
            if (driver_process_status_id == 7) {
                $('.extra_charge_request').show();
            } else {
                $('.extra_charge_request').hide();
            }
        });

        $("#body_style_type_id").change(function() {
            var body_style_type_id = $('#body_style_type_id').val();
            // alert(vehicle_type_id);
            $('#vehicle_type_id').html('');
            $.ajax({
                type: "POST",
                url: js_base_url + "/booking/show_vehicle_type_list",
                headers: {
                    'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
                },
                dataType: 'JSON',
                data: {
                    id: body_style_type_id
                },
                success: function(response) {
                    // console.log(response);
                    // console.log('response length : '+response.length);
                    // console.log('response length object : '+ Object.keys(response).length);
                    if (Object.keys(response).length === 0) {
                        $('#vehicle_type_id').html('');
                        $('#vehicle_type_id').append(
                            '<option value="">No Vehicle Type Available</option>');
                    } else {
                        $('#vehicle_type_id').html('');
                        $('#vehicle_type_id').append('<option value="">Select One</option>');
                        $.each(response, function(key, val) {
                            // $('#vehicle_type_id').append('<option value="' + val.id + '">'+ val.id+ '-' + val.title + '</option>');
                            $('#vehicle_type_id').append('<option value="' + val.id + '">' + val
                                .title + '</option>');
                        })
                    }
                }
            });
            $.ajax({
                type: "POST",
                url: js_base_url + "/booking/show_body_style_type",
                headers: {
                    'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
                },
                dataType: 'JSON',
                data: {
                    id: body_style_type_id
                },
                success: function(data) {
                    // console.log(js_base_url_front);
                    // console.log(js_base_url_front+'/'+data.image);
                    image_tag = '<img src="' + js_base_url_front + '/' + data.image + '"/>';
                    // console.log(image_tag);
                    $(".fileinput-preview").html(image_tag);
                    // return image_tag;

                }
            });

        });

        $("#vehicle_type_id").change(function() {
            var vehicle_type_id = $('#vehicle_type_id').val();
            // alert(vehicle_type_id);
            $('#vehicle_info_id').html('');
            $.ajax({
                type: "POST",
                url: js_base_url + "/booking/show_vehicle_list",
                headers: {
                    'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
                },
                dataType: 'JSON',
                data: {
                    id: vehicle_type_id
                },
                success: function(response) {
                    // console.log(response);
                    // console.log('response length : '+response.length);
                    // console.log('response length object : '+ Object.keys(response).length);
                    if (Object.keys(response).length === 0) {
                        $('#vehicle_info_id').html('');
                        $('#vehicle_info_id').append('<option value="">No Vehicle Available</option>');
                    } else {
                        $('#vehicle_info_id').html('');
                        $('#vehicle_info_id').append('<option value="">Select One</option>');
                        $.each(response, function(key, val) {
                            // $('#vehicle_info_id').append('<option value="' + val.id + '">'+ val.id+ '-' + val.title + '</option>');
                            $('#vehicle_info_id').append('<option value="' + val.id + '">' + val
                                .title + '</option>');
                        })
                    }
                }
            });
        });

        $("#vehicle_info_id").change(function() {
            var vehicle_info_id = $('#vehicle_info_id').val();
            // $.ajax({
            //     type: "POST",
            //     url: js_base_url+"/booking/show_vehicle_detail",
            //     headers: {
            //         'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
            //     },
            //     dataType: 'JSON',
            //     data: {id: vehicle_info_id},
            //     success: function (response) {
            //         $.ajax({
            //             type: "POST",
            //             url: js_base_url+"/booking/show_vehicle_type",
            //             headers: {
            //                 'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
            //             },
            //             dataType: 'JSON',
            //             data: {vehicle_type_id: response.vehicle_type_id},
            //             success: function (response) {
            //                 $('.vehicle_type_section').show();
            //                 $('#vehicle_type_id').val(response.title);
            //             }
            //         });
            //     }
            // });

            $.ajax({
                type: "POST",
                url: js_base_url + "/booking/vehicle_sel",
                headers: {
                    'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
                },
                dataType: 'JSON',
                data: {
                    id: vehicle_info_id
                },
                success: function(response) {
                    $('.manufacturer_selection').show();
                    $("#manufacturer").val(response.manufacturer);

                    $('.model_selection').show();
                    $("#model").val(response.model);
                }
            });

        });

        $(document).ready(function() {
            var vehicle_info_id = $('#vehicle_info_id').val();
            // $.ajax({
            //     type: "POST",
            //     url: js_base_url+"/booking/show_vehicle_detail",
            //     headers: {
            //         'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
            //     },
            //     dataType: 'JSON',
            //     data: {id: vehicle_info_id},
            //     success: function (response) {
            //         $.ajax({
            //             type: "POST",
            //             url: js_base_url+"/booking/show_vehicle_type",
            //             headers: {
            //                 'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
            //             },
            //             dataType: 'JSON',
            //             data: {vehicle_type_id: response.vehicle_type_id},
            //             success: function (response) {
            //                 $('.vehicle_type_section').show();
            //                 $('#vehicle_type_id').val(response.title);
            //             }
            //         });
            //     }
            // });
        });

        // $("#pick_up_location_id, #drop_off_location_id").change(function() {
        //     var pick_up_location_id = $('#pick_up_location_id').val();
        //     var drop_off_location_id = $('#drop_off_location_id').val();
        //     if (pick_up_location_id == drop_off_location_id) {
        //         {{-- toastr.error('Can not choose same Pick Up Location and Drop Off Location', '', positionsClass); --}}
        //     } else {
        //         // toastr.success('You Can Proceed', '', positionsClass);
        //     }
        // });

        $(document).ready(function() {
            var pick_up_location_id = $('#pick_up_location_id').val();
            if (pick_up_location_id.length > 0) {
                $.ajax({
                    type: "POST",
                    url: js_base_url + "/booking/location_type_sel",
                    headers: {
                        'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
                    },
                    dataType: 'JSON',
                    data: {
                        id: pick_up_location_id
                    },
                    success: function(response) {
                        // console.log(response.types);
                        if (response.types == 'airport') {
                            $('.pick_up_airport_location').show();
                        } else if (response.types == 'hotel') {
                            $('.pick_up_airport_location').hide();
                        } else {
                            $('.pick_up_airport_location').hide();
                        }
                    }
                });
                // $('.pick_up_airport_location').show();
            } else {
                $('.pick_up_airport_location').hide();
            }

            var drop_off_location_id = $('#drop_off_location_id').val();
            if (drop_off_location_id.length > 0) {
                $.ajax({
                    type: "POST",
                    url: js_base_url + "/booking/location_type_sel",
                    headers: {
                        'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
                    },
                    dataType: 'JSON',
                    data: {
                        id: drop_off_location_id
                    },
                    success: function(response) {
                        // console.log(response.types);
                        if (response.types == 'airport') {
                            $('.drop_off_airport_location').show();
                        } else if (response.types == 'hotel') {
                            $('.drop_off_airport_location').hide();
                        } else {
                            $('.drop_off_airport_location').hide();
                        }
                    }
                });
                // $('.drop_off_airport_location').show();
            } else {
                $('.drop_off_airport_location').hide();
            }
        });

        $("#pick_up_location_id").change(function() {
            var pick_up_location_id = $('#pick_up_location_id').val();
            if (pick_up_location_id.length > 0) {

                $.ajax({
                    type: "POST",
                    url: js_base_url + "/booking/location_type_sel",
                    headers: {
                        'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
                    },
                    dataType: 'JSON',
                    data: {
                        id: pick_up_location_id
                    },
                    success: function(response) {
                        // console.log(response.types);
                        if (response.types == 'airport') {
                            $('.pick_up_airport_location').show();
                        } else if (response.types == 'hotel') {
                            $('.pick_up_airport_location').hide();
                        } else {
                            $('.pick_up_airport_location').hide();
                        }
                    }
                });


                // $('.pick_up_airport_location').show();
            } else {
                $('.pick_up_airport_location').hide();
            }
        });
        $("#drop_off_location_id").change(function() {
            var drop_off_location_id = $('#drop_off_location_id').val();
            if (drop_off_location_id.length > 0) {
                $.ajax({
                    type: "POST",
                    url: js_base_url + "/booking/location_type_sel",
                    headers: {
                        'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
                    },
                    dataType: 'JSON',
                    data: {
                        id: drop_off_location_id
                    },
                    success: function(response) {
                        // console.log(response.types);
                        if (response.types == 'airport') {
                            $('.drop_off_airport_location').show();
                        } else if (response.types == 'hotel') {
                            $('.drop_off_airport_location').hide();
                        } else {
                            $('.drop_off_airport_location').hide();
                        }
                    }
                });
                // $('.drop_off_airport_location').show();
            } else {
                $('.drop_off_airport_location').hide();
            }
        });

        $("#partner_booking_no, #c_first_name").keyup(function() {
            var pick_up_date = $('#pick_up_date').val();
            var pick_up_time = $('#pick_up_time').val();
            var pick_up_date_time = $('#pick_up_date_time').val();

            let options = {
                    timeZone: 'Asia/Tokyo',
                    year: 'numeric',
                    month: 'numeric',
                    day: 'numeric',
                    hour: 'numeric',
                    minute: 'numeric'
                },
                formatter = new Intl.DateTimeFormat([], options);
            numbersStr = formatter.format(new Date());
            var numArray = numbersStr.split(",");
            var jpdate = numArray[0].split(",");
            var jptime = numArray[1].split(",");
            var current_date = formatDate(jpdate);
            var current_time = getTwentyFourHourTime(jpdate, jptime);

            // console.log('pick_up_date : '+pick_up_date+' , current_date : '+current_date);
            // console.log('pick_up_time : '+pick_up_time+' , current_time : '+current_time);
            // console.log('pick_up_date_time : '+pick_up_date_time);


            var partner_booking_no = $('#partner_booking_no').val();
            var partner_id = $('#partner_id').val();
            var body_style_type_id = $('#body_style_type_id').val();
            var vehicle_type_id = $('#vehicle_type_id').val();
            var pick_up_location_id = $('#pick_up_location_id').val();
            var drop_off_location_id = $('#drop_off_location_id').val();
            var touchspin_5 = $('#touchspin_5').val();
            var touchspin_6 = $('#touchspin_6').val();
            var c_first_name = $('#c_first_name').val();

            // console.log('partner_booking_no : '+partner_booking_no);
            // console.log('partner_id : '+partner_id);
            // console.log('body_style_type_id : '+body_style_type_id);
            // console.log('vehicle_type_id : '+vehicle_type_id);
            // console.log('pick_up_location_id : '+pick_up_location_id);
            // console.log('drop_off_location_id : '+drop_off_location_id);
            // console.log('touchspin_5 : '+touchspin_5);
            // console.log('touchspin_6 : '+touchspin_6);
            // console.log('c_first_name : '+c_first_name);

            if (partner_booking_no == '') {
                {{-- $(".btn_submit_preview").attr("disabled", "disabled"); --}}
                {{-- toastr.error('Please enter your booking no.', '', positionsClass); --}}
                {{-- $("#partner_booking_no").focus(); --}}
                {{-- return false; --}}
            } else if (partner_id == '') {
                {{-- $(".btn_submit_preview").attr("disabled", "disabled"); --}}
                {{-- toastr.error('Please select the partner', '', positionsClass); --}}
                {{-- return false; --}}
            } else if (body_style_type_id == '') {
                {{-- $(".btn_submit_preview").attr("disabled", "disabled"); --}}
                {{-- toastr.error('Please select the vehicle type', '', positionsClass); --}}
                {{-- return false; --}}
            } else if (vehicle_type_id == '' || vehicle_type_id == null) {
                {{-- $(".btn_submit_preview").attr("disabled", "disabled"); --}}
                {{-- toastr.error('Please select the car model', '', positionsClass); --}}
                {{-- return false; --}}
            } else if (pick_up_date < current_date) {
                {{-- $(".btn_submit_preview").attr("disabled", "disabled"); --}}
                {{-- toastr.error('Can not choose pickup date less than now', '', positionsClass); --}}
                {{-- // $("#pick_up_date").focus(); --}}
                {{-- return false; --}}
            } else if (pick_up_date == current_date && pick_up_time < current_time) {
                {{-- $(".btn_submit_preview").attr("disabled", "disabled"); --}}
                {{-- toastr.error('Can not choose pickup time less than now', '', positionsClass); --}}
                {{-- // $("#pick_up_time").focus(); --}}
                {{-- return false; --}}
            }
            // else if(pick_up_location_id == drop_off_location_id){
            //     {{-- $(".btn_submit_preview").attr("disabled", "disabled"); --}}
            //     {{-- $(".confirm_submit_button").attr("disabled", "disabled"); --}}
            //     {{-- toastr.error('Can not choose same Pick Up Location and Drop Off Location', '', positionsClass); --}}
            //     {{-- return false; --}}
            // }
            else if (c_first_name == '') {
                {{-- $(".btn_submit_preview").attr("disabled", "disabled"); --}}
                {{-- $(".confirm_submit_button").attr("disabled", "disabled"); --}}
                {{-- toastr.error('Please enter the Passenger First Name', '', positionsClass); --}}
                {{-- $("#c_first_name").focus(); --}}
                {{-- return false; --}}
            } else if (partner_booking_no == '' || partner_id == '' || body_style_type_id == '' ||
                vehicle_type_id == '' || pick_up_location_id == '' || drop_off_location_id == '' || touchspin_5 ==
                '' || touchspin_6 == '' || c_first_name == '') {
                {{-- $(".btn_submit_preview").attr("disabled", "disabled"); --}}
                {{-- $(".confirm_submit_button").attr("disabled", "disabled"); --}}
                {{-- toastr.error('All * fields are required here', '', positionsClass); --}}
                {{-- return false; --}}
            } else {
                {{-- $(".btn_submit_preview").removeAttr("disabled", "disabled"); --}}
                {{-- $(".confirm_submit_button").removeAttr("disabled", "disabled"); --}}
            }
        });

        $("#body_style_type_id, #vehicle_type_id, #pick_up_date, #pick_up_time, #partner_id, #pick_up_location_id, #drop_off_location_id")
            .change(function() {
                var pick_up_date = $('#pick_up_date').val();
                var pick_up_time = $('#pick_up_time').val();
                {{-- var pick_up_date_time = $('#pick_up_date_time').val(); --}}

                var pick_up_date_time = pick_up_date + ' ' + pick_up_time;

                $("#pick_up_date_time").val(pick_up_date_time);
                var current_date_time = $('#current_date_time').val();

                let options = {
                        timeZone: 'Asia/Tokyo',
                        year: 'numeric',
                        month: 'numeric',
                        day: 'numeric',
                        hour: 'numeric',
                        minute: 'numeric'
                    },
                    formatter = new Intl.DateTimeFormat([], options);
                numbersStr = formatter.format(new Date());
                var numArray = numbersStr.split(",");
                var jpdate = numArray[0].split(",");
                var jptime = numArray[1].split(",");
                var current_date = formatDate(jpdate);
                var current_time = getTwentyFourHourTime(jpdate, jptime);

                {{-- console.log('pick_up_date : '+pick_up_date+' , current_date : '+current_date);
             console.log('pick_up_time : '+pick_up_time+' , current_time : '+current_time);
             console.log('pick_up_date_time : '+pick_up_date_time);
             console.log('current_date_time : '+current_date_time); --}}

                var partner_booking_no = $('#partner_booking_no').val();
                var partner_id = $('#partner_id').val();
                var body_style_type_id = $('#body_style_type_id').val();
                var vehicle_type_id = $('#vehicle_type_id').val();
                var pick_up_location_id = $('#pick_up_location_id').val();
                var drop_off_location_id = $('#drop_off_location_id').val();
                var touchspin_5 = $('#touchspin_5').val();
                var touchspin_6 = $('#touchspin_6').val();
                var c_first_name = $('#c_first_name').val();

                // console.log('partner_booking_no : '+partner_booking_no);
                // console.log('partner_id : '+partner_id);
                // console.log('body_style_type_id : '+body_style_type_id);
                // console.log('vehicle_type_id : '+vehicle_type_id);
                // console.log('pick_up_location_id : '+pick_up_location_id);
                // console.log('drop_off_location_id : '+drop_off_location_id);
                // console.log('touchspin_5 : '+touchspin_5);
                // console.log('touchspin_6 : '+touchspin_6);
                // console.log('c_first_name : '+c_first_name);

                if (partner_booking_no == '') {
                    {{-- $(".btn_submit_preview").attr("disabled", "disabled"); --}}
                    {{-- toastr.error('Please enter your booking no.', '', positionsClass); --}}
                    {{-- $("#partner_booking_no").focus(); --}}
                    {{-- return false; --}}
                } else if (partner_id == '') {
                    {{-- $(".btn_submit_preview").attr("disabled", "disabled"); --}}
                    {{-- toastr.error('Please select the partner', '', positionsClass); --}}
                    {{-- return false; --}}
                } else if (body_style_type_id == '') {
                    {{-- $(".btn_submit_preview").attr("disabled", "disabled"); --}}
                    {{-- toastr.error('Please select the vehicle type', '', positionsClass); --}}
                    {{-- return false; --}}
                } else if (vehicle_type_id == '' || vehicle_type_id == null) {
                    {{-- $(".btn_submit_preview").attr("disabled", "disabled"); --}}
                    {{-- toastr.error('Please select the car model', '', positionsClass); --}}
                    {{-- return false; --}}
                } else if (pick_up_date < current_date) {
                    {{-- $(".btn_submit_preview").attr("disabled", "disabled"); --}}
                    {{-- toastr.error('Can not choose pickup date less than now', '', positionsClass); --}}
                    {{-- // $("#pick_up_date").focus(); --}}
                    {{-- return false; --}}
                } else if (pick_up_date == current_date && pick_up_time < current_time) {
                    {{-- console.log('pick_up_time '+pick_up_time);
            console.log('current_time '+current_time); --}}
                    {{-- $(".btn_submit_preview").attr("disabled", "disabled"); --}}
                    {{-- toastr.error('Can not choose pickup time less than now', '', positionsClass); --}}
                    {{-- // $("#pick_up_time").focus(); --}}
                    {{-- return false; --}}
                }
                // else if(pick_up_location_id == drop_off_location_id){
                //     {{-- $(".btn_submit_preview").attr("disabled", "disabled"); --}}
                //     {{-- $(".confirm_submit_button").attr("disabled", "disabled"); --}}
                //     {{-- toastr.error('Can not choose same Pick Up Location and Drop Off Location', '', positionsClass); --}}
                //     {{-- return false; --}}
                // }
                else if (c_first_name == '') {
                    {{-- $(".btn_submit_preview").attr("disabled", "disabled"); --}}
                    {{-- $(".confirm_submit_button").attr("disabled", "disabled"); --}}
                    {{-- toastr.error('Please enter the Passenger First Name', '', positionsClass); --}}
                    {{-- $("#c_first_name").focus(); --}}
                    {{-- return false; --}}
                } else if (partner_booking_no == '' || partner_id == '' || body_style_type_id == '' ||
                    vehicle_type_id == '' || pick_up_location_id == '' || drop_off_location_id == '' || touchspin_5 ==
                    '' || touchspin_6 == '' || c_first_name == '') {
                    {{-- $(".btn_submit_preview").attr("disabled", "disabled"); --}}
                    {{-- $(".confirm_submit_button").attr("disabled", "disabled"); --}}
                    {{-- toastr.error('All * fields are required here', '', positionsClass); --}}
                    {{-- return false; --}}
                } else {
                    {{-- $(".btn_submit_preview").removeAttr("disabled", "disabled"); --}}
                    {{-- $(".confirm_submit_button").removeAttr("disabled", "disabled"); --}}
                }
            });


        function getTwentyFourHourTime(current_date, amPmString) {
            var d = new Date(current_date + amPmString);
            return d.getHours() + ':' + d.getMinutes();
        }

        function formatDate(date) {
            var d = new Date(date),
                month = '' + (d.getMonth() + 1),
                day = '' + d.getDate(),
                year = d.getFullYear();

            if (month.length < 2)
                month = '0' + month;
            if (day.length < 2)
                day = '0' + day;

            return [year, month, day].join('-');
        }

        $('#btn_submit_preview').on('show.bs.modal', function(e) {
            //e.preventDefault();
            var button = $(e.relatedTarget);
            // console.log(button);
            var partner_booking_no = $('#partner_booking_no').val();
            var partner_id = $('#partner_id').val();
            // var partner_id = {{ Auth::user()->id }};
            var body_style_type_id = $('#body_style_type_id').val();
            var vehicle_type_id = $('#vehicle_type_id').val();
            var vehicle_info_id = $('#vehicle_info_id').val();
            var manufacturer = $('#manufacturer').val();
            var model = $('#model').val();

            var pick_up_date = $('#pick_up_date').val();
            var pick_up_time = $('#pick_up_time').val();
            {{-- var pick_up_date_time = $('#pick_up_date_time').val(); --}}

            var pick_up_date_time = pick_up_date + ' ' + pick_up_time;

            $("#pick_up_date_time").val(pick_up_date_time);
            var current_date_time = $('#current_date_time').val();

            var pick_up_location_id = $('#pick_up_location_id').val();
            var pickup_terminal = $('#pickup_terminal').val();
            var arr_flight_no = $('#arr_flight_no').val();
            var arr_flight_date = $('#arr_flight_date').val();
            var arr_flight_time = $('#arr_flight_time').val();
            var additional_stop = $('#additional_stop').val();
            var additional_stop_location_main = $('#additional_stop_location_main').val();
            var drop_off_location_id = $('#drop_off_location_id').val();
            var drop_off_terminal = $('#drop_off_terminal').val();
            var dep_flight_no = $('#dep_flight_no').val();
            var dep_flight_date = $('#dep_flight_date').val();
            var dep_flight_time = $('#dep_flight_time').val();
            var touchspin_5 = $('#touchspin_5').val();
            var touchspin_6 = $('#touchspin_6').val();
            var accessibles = $('#accessibles').val();
            var c_title = $('#c_title').val();
            var c_first_name = $('#c_first_name').val();
            var c_last_name = $('#c_last_name').val();
            var c_display_name = $('#c_display_name').val();
            var dialing_code_id = $('#dialing_code_id').val();
            var c_mobile = $('#c_mobile').val();
            var c_email = $('#c_email').val();
            var payment_status = $('#payment_status').val();
            var other_request = $('#other_request').val();
            var driver_issues = $('#driver_issues').val();

            let options = {
                    timeZone: 'Asia/Tokyo',
                    year: 'numeric',
                    month: 'numeric',
                    day: 'numeric',
                    hour: 'numeric',
                    minute: 'numeric'
                },
                formatter = new Intl.DateTimeFormat([], options);
            numbersStr = formatter.format(new Date());
            var numArray = numbersStr.split(",");
            var jpdate = numArray[0].split(",");
            var jptime = numArray[1].split(",");
            var current_date = formatDate(jpdate);
            var current_time = getTwentyFourHourTime(jpdate, jptime);


            {{-- console.log('partner_booking_no : '+partner_booking_no);
         console.log('partner_id : '+partner_id);
         console.log('body_style_type_id : '+body_style_type_id);
         console.log('vehicle_type_id : '+vehicle_type_id); --}}

            {{-- console.log('pick_up_date : '+pick_up_date+' , current_date : '+current_date);
         console.log('pick_up_time : '+pick_up_time+' , current_time : '+current_time);
         console.log('pick_up_date_time : '+pick_up_date_time);
         console.log('current_date_time : '+current_date_time); --}}

            {{--
         console.log('pick_up_location_id : '+pick_up_location_id);
         console.log('drop_off_location_id : '+drop_off_location_id);
         console.log('touchspin_5 : '+touchspin_5);
         console.log('touchspin_6 : '+touchspin_6);
         console.log('c_first_name : '+c_first_name); --}}

            if (partner_booking_no == '') {
                {{-- $(".btn_submit_preview").attr("disabled", "disabled"); --}}
                toastr.error('Please enter your booking no.', '', positionsClass);
                {{-- $("#partner_booking_no").focus(); --}}
                return false;
            } else if (partner_id == '') {
                {{-- $(".btn_submit_preview").attr("disabled", "disabled"); --}}
                toastr.error('Please select the partner', '', positionsClass);
                return false;
            } else if (body_style_type_id == '') {
                {{-- $(".btn_submit_preview").attr("disabled", "disabled"); --}}
                toastr.error('Please select the vehicle type', '', positionsClass);
                return false;
            } else if (vehicle_type_id == '' || vehicle_type_id == null) {
                {{-- $(".btn_submit_preview").attr("disabled", "disabled"); --}}
                toastr.error('Please select the car model', '', positionsClass);
                return false;
            } else if (pick_up_date < current_date) {
                {{-- $(".btn_submit_preview").attr("disabled", "disabled"); --}}
                {{-- toastr.error('Can not choose pickup date less than now', '', positionsClass); --}}
                {{-- // $("#pick_up_date").focus(); --}}
                {{-- return false; --}}
            } else if (pick_up_date == current_date && pick_up_time < current_time) {
                {{-- $(".btn_submit_preview").attr("disabled", "disabled"); --}}
                {{-- toastr.error('Can not choose pickup time less than now', '', positionsClass); --}}
                {{-- // $("#pick_up_time").focus(); --}}
                {{-- return false; --}}
            } else if (pick_up_date_time < current_date_time) {
                {{-- $(".btn_submit_preview").attr("disabled", "disabled"); --}}
                toastr.error('Can not select less than current date time must be greater than current date time.',
                    '', positionsClass);
                {{-- // $("#pick_up_date").focus(); --}}
                return false;
            }
            // else if(pick_up_location_id == drop_off_location_id){
            //     {{-- $(".btn_submit_preview").attr("disabled", "disabled"); --}}
            //     {{-- $(".confirm_submit_button").attr("disabled", "disabled"); --}}
            //     toastr.error('Can not choose same Pick Up Location and Drop Off Location', '', positionsClass);
            //     return false;
            // }
            else if (c_first_name == '') {
                {{-- $(".btn_submit_preview").attr("disabled", "disabled"); --}}
                {{-- $(".confirm_submit_button").attr("disabled", "disabled"); --}}
                toastr.error('Please enter the Passenger First Name', '', positionsClass);
                {{-- $("#c_first_name").focus(); --}}
                return false;
            } else if (partner_booking_no == '' || partner_id == '' || body_style_type_id == '' ||
                vehicle_type_id == '' || pick_up_location_id == '' || drop_off_location_id == '' || touchspin_5 ==
                '' || touchspin_6 == '' || c_first_name == '') {
                {{-- $(".btn_submit_preview").attr("disabled", "disabled"); --}}
                {{-- $(".confirm_submit_button").attr("disabled", "disabled"); --}}
                toastr.error('All * fields are required here', '', positionsClass);
                return false;
            } else {
                {{-- $(".btn_submit_preview").removeAttr("disabled", "disabled"); --}}
                {{-- $(".confirm_submit_button").removeAttr("disabled", "disabled"); --}}
            }

            // Pass form reference to modal for submission on yes/ok
            var form = $(e.relatedTarget).closest('form');
            $(this).find('.modal-footer #confirm').data('form', form);

            // $(".partner_id").html(partner_id);
            // $("#partner_id_val").val(partner_id);

            if (partner_id != '') {
                $.ajax({
                    type: "POST",
                    url: js_base_url + "/booking/show_user",
                    headers: {
                        'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
                    },
                    dataType: 'JSON',
                    data: {
                        id: partner_id
                    },
                    success: function(response) {
                        $(".partner_id_row").show();
                        /*$(".partner_id_row_hr").html('<hr>');*/
                        $(".partner_id").html(response.name);
                        $("#partner_id_val").val(response.id);
                    }
                });
            } else {
                $(".partner_id_row").hide();
                /*$(".partner_id_row_hr").hide();*/
            }

            if (body_style_type_id != '') {
                $.ajax({
                    type: "POST",
                    url: js_base_url + "/booking/show_body_style_type",
                    headers: {
                        'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
                    },
                    dataType: 'JSON',
                    data: {
                        id: body_style_type_id
                    },
                    success: function(response) {
                        $(".body_style_type_id_row").show();
                        $(".body_style_type_id").html(response.title);
                        $("#body_style_type_id_val").val(body_style_type_id);
                    }
                });
            } else {}

            if (vehicle_info_id != '') {
                $.ajax({
                    type: "POST",
                    url: js_base_url + "/booking/vehicle_sel",
                    headers: {
                        'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
                    },
                    dataType: 'JSON',
                    data: {
                        id: vehicle_info_id
                    },
                    success: function(data) {

                        $(".vehicle_info_id_row").show();
                        $(".vehicle_info_id").html(data.title);
                        $("#vehicle_info_id_val").val(vehicle_info_id);

                        $(".manufacturer").html(data.manufacturer);
                        $("#manufacturer_val").val(manufacturer);

                        $(".model").html(data.model);
                        $("#model_val").val(model);
                    }
                });
            } else {
                $(".vehicle_info_id_row").hide();
            }


            if (partner_booking_no != '') {
                $(".partner_booking_no_row").show();
                $(".partner_booking_no").html(partner_booking_no);
                $("#partner_booking_no_val").val(partner_booking_no);
            } else {
                $(".partner_booking_no_row").hide();
            }

            if (vehicle_type_id != '') {
                $.ajax({
                    type: "POST",
                    url: js_base_url + "/booking/show_vehicle_type",
                    headers: {
                        'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
                    },
                    dataType: 'JSON',
                    data: {
                        vehicle_type_id: vehicle_type_id
                    },
                    success: function(response) {
                        $(".vehicle_type_id_row").show();
                        $(".vehicle_type_id").html(response.title);
                        $("#vehicle_type_id_val").val(vehicle_type_id);
                    }
                });
            } else {}

            if (pick_up_date != '') {
                $(".pick_up_date_row").show();
                $(".pick_up_date").html(pick_up_date);
                $("#pick_up_date_val").val(pick_up_date);
            } else {}

            if (pick_up_time != '') {
                $(".pick_up_time_row").show();
                $(".pick_up_time").html(pick_up_time);
                $("#pick_up_time_val").val(pick_up_time);
            } else {}

            if (pick_up_location_id != '') {
                $.ajax({
                    type: "POST",
                    url: js_base_url + "/booking/location_sel",
                    headers: {
                        'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
                    },
                    dataType: 'JSON',
                    data: {
                        id: pick_up_location_id
                    },
                    success: function(resp) {
                        $(".pick_up_location_id_row").show();
                        $(".pick_up_location_id").html(resp.location_name);
                        $("#pick_up_location_id_val").val(pick_up_location_id);
                    }
                });
            } else {
                {{-- $(".pick_up_location_id_row").hide(); --}}
            }

            // if(pickup_terminal.length > 0){
            // $(".pickup_terminal").html(pickup_terminal);
            // $("#pickup_terminal_val").val(pickup_terminal);
            // }
            // else{
            //     $('.pickup_terminal').hide();
            // }
            if (pickup_terminal != '' && pick_up_location_id != '') {
                $(".pickup_terminal_row").show();
                $(".pickup_terminal").html(pickup_terminal);
                $("#pickup_terminal_val").val(pickup_terminal);
            } else {
                $(".pickup_terminal_row").hide();
            }

            // if(arr_flight_no.length > 0){
            //     $('.arr_flight_no').show();
            //     $(".arr_flight_no").html(arr_flight_no);
            //     $("#arr_flight_no_val").val(arr_flight_no);
            // }
            // else{
            //     $('.arr_flight_no').hide();
            // }
            if (arr_flight_no != '' && pick_up_location_id != '') {
                $(".arr_flight_no_row").show();
                $(".arr_flight_no").html(arr_flight_no);
                $("#arr_flight_no_val").val(arr_flight_no);
            } else {
                $(".arr_flight_no_row").hide();
            }

            // if(arr_flight_no.length > 0 && arr_flight_date.length > 0){
            //     $('.arr_flight_date').show();
            //     $(".arr_flight_date").html(arr_flight_date);
            //     $("#arr_flight_date_val").val(arr_flight_date);
            // }
            // else{
            //     $('.arr_flight_date').hide();
            // }
            if (arr_flight_date != '' && pick_up_location_id != '' && arr_flight_no != '') {
                $(".arr_flight_date_row").show();
                $(".arr_flight_date").html(arr_flight_date);
                $("#arr_flight_date_val").val(arr_flight_date);
            } else {
                $(".arr_flight_date_row").hide();
            }

            // if(arr_flight_no.length > 0 && arr_flight_time.length > 0){
            //     $('.arr_flight_time').show();
            //     $(".arr_flight_time").html(arr_flight_time);
            //     $("#arr_flight_time_val").val(arr_flight_time);
            // }
            // else{
            //     $('.arr_flight_time').hide();
            // }
            if (arr_flight_time != '' && pick_up_location_id != '' && arr_flight_no != '') {
                $(".arr_flight_time_row").show();
                $(".arr_flight_time").html(arr_flight_time);
                $("#arr_flight_time_val").val(arr_flight_time);
            } else {
                $(".arr_flight_time_row").hide();
            }


            // if(additional_stop == 'on'){
            //     var additional_stop_check = 'Yes';
            // }else{
            //     var additional_stop_check = 'No';
            // }

            if ($('input[name="additional_stop"]').is(':checked')) {
                $(".additional_stop").html('Yes');
                $("#additional_stop_val").val('Yes');
            } else {
                $(".additional_stop").html('No');
                $("#additional_stop_val").val('No');
            }

            // $(".additional_stop").html(additional_stop_check);
            // $("#additional_stop_val").val(additional_stop_check);

            if (additional_stop_location_main != '') {
                $(".additional_stop_location_main_row").show();
                $(".additional_stop_location_main").html(additional_stop_location_main);
                $("#additional_stop_location_main_val").val(additional_stop_location_main);
            } else {
                $(".additional_stop_location_main_row").hide();
            }

            if (drop_off_location_id != '') {
                $(".drop_off_location_id_row").show();
                $(".drop_off_location_id").html(drop_off_location_id);
                $("#drop_off_location_id_val").val(drop_off_location_id);

                $.ajax({
                    type: "POST",
                    url: js_base_url + "/booking/location_sel",
                    headers: {
                        'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
                    },
                    dataType: 'JSON',
                    data: {
                        id: drop_off_location_id
                    },
                    success: function(resp) {
                        $(".drop_off_location_id").html(resp.location_name);
                        $("#drop_off_location_id_val").val(drop_off_location_id);
                    }
                });
            } else {
                $(".drop_off_location_id_row").hide();
            }

            if (dep_flight_no != '' && drop_off_location_id != '') {
                $(".dep_flight_no_row").show();
                $(".dep_flight_no").html(dep_flight_no);
                $("#dep_flight_no_val").val(dep_flight_no);
            } else {
                $(".dep_flight_no_row").hide();
            }

            if (drop_off_terminal != '' && drop_off_location_id != '') {
                $(".drop_off_terminal_row").show();
                $(".drop_off_terminal").html(drop_off_terminal);
                $("#drop_off_terminal_val").val(drop_off_terminal);
            } else {
                $(".drop_off_terminal_row").hide();
            }

            if (dep_flight_date != '' && drop_off_location_id != '' && dep_flight_no != '') {
                $(".dep_flight_date_row").show();
                $(".dep_flight_date").html(dep_flight_date);
                $("#dep_flight_date_val").val(dep_flight_date);
            } else {
                $(".dep_flight_date_row").hide();
            }

            if (dep_flight_time != '' && drop_off_location_id != '' && dep_flight_no != '') {
                $(".dep_flight_time_row").show();
                $(".dep_flight_time").html(dep_flight_time);
                $("#dep_flight_time_val").val(dep_flight_time);
            } else {
                $(".dep_flight_time_row").hide();
            }

            if (touchspin_5 != '') {
                $(".touchspin_5_row").show();
                $(".touchspin_5").html(touchspin_5);
                $("#touchspin_5_val").val(touchspin_5);
            } else {
                $(".touchspin_5_row").hide();
            }

            if (touchspin_6 != '') {
                $(".touchspin_6_row").show();
                $(".touchspin_6").html(touchspin_6);
                $("#touchspin_6_val").val(touchspin_6);
            } else {
                $(".touchspin_6_row").hide();
            }

            // if(accessibles === 'on'){
            //     var accessibles_check = 'Yes';
            // }else{
            //     var accessibles_check = 'No';
            // }
            // $(".accessibles").html(accessibles_check);
            // $("#accessibles_val").val(accessibles_check);

            if ($('input[name="accessibles"]').is(':checked')) {
                $(".accessibles").html('Yes');
                $("#accessibles_val").val('Yes');
            } else {
                $(".accessibles").html('No');
                $("#accessibles_val").val('No');
            }

            if (c_title != '') {
                $(".c_title_row").show();
                $(".c_title").html(c_title);
                $("#c_title_val").val(c_title);
            } else {
                $(".c_title_row").hide();
            }

            if (c_first_name != '') {
                $(".c_first_name_row").show();
                $(".c_first_name").html(c_first_name);
                $("#c_first_name_val").val(c_first_name);
            } else {
                $(".c_first_name_row").hide();
            }

            if (c_last_name != '') {
                $(".c_last_name_row").show();
                $(".c_last_name").html(c_last_name);
                $("#c_last_name_val").val(c_last_name);
            } else {
                $(".c_last_name_row").hide();
            }

            if (c_display_name != '') {
                $(".c_display_name_row").show();
                $(".c_display_name").html(c_display_name);
                $("#c_display_name_val").val(c_display_name);
            } else {
                $(".c_display_name_row").hide();
            }


            if (dialing_code_id != '') {
                $.ajax({
                    type: "POST",
                    url: js_base_url + "/booking/countrycode_sel",
                    headers: {
                        'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
                    },
                    dataType: 'JSON',
                    data: {
                        id: dialing_code_id
                    },
                    success: function(resp) {
                        $(".dialing_code_id_row").show();
                        $(".dialing_code_id").html(resp.intl_dialing_code);
                        $("#dialing_code_id_val").val(intl_dialing_code);
                    }
                });
            } else {
                {{-- $(".dialing_code_id_row").hide(); --}}
            }

            {{-- if (dialing_code_id != '') {
            $(".dialing_code_id_row").show();
            $(".dialing_code_id").html(dialing_code_id);
            $("#dialing_code_id_val").val(dialing_code_id);
        } else {
            $(".dialing_code_id_row").hide();
        } --}}

            if (c_mobile != '') {
                $(".c_mobile_row").show();
                $(".c_mobile").html(c_mobile);
                $("#c_mobile_val").val(c_mobile);
            } else {
                $(".c_mobile_row").hide();
            }

            if (c_email != '') {
                $(".c_email_row").show();
                $(".c_email").html(c_email);
                $("#c_email_val").val(c_email);
            } else {
                $(".c_email_row").hide();
            }

            if (payment_status == 1) {
                $(".payment_status").html('Paid');
            } else {
                $(".payment_status").html('Pending');
            }
            $("#payment_status_val").val(payment_status);


            if (other_request != '') {
                $(".other_request_row").show();
                $(".other_request").html(other_request);
                $("#other_request_val").val(other_request);
            } else {
                $(".other_request_row").hide();
            }

            if (driver_issues != '') {
                $(".driver_issues_row").show();
                $(".driver_issues").html(driver_issues);
                $("#driver_issues_val").val(driver_issues);
            } else {
                $(".driver_issues_row").hide();
            }

            if (body_style_type_id == '' || vehicle_type_id == '' || vehicle_info_id == '' || pick_up_date == '' ||
                pick_up_time == '' || pick_up_location_id == '' || drop_off_location_id == '' || touchspin_5 ==
                '' || c_first_name == '' || c_last_name == '' || c_display_name == '') {
                if (body_style_type_id == '') {
                    $(".body_style_type_id").hide();
                    $(".body_style_type_id_required").show();
                    $(".body_style_type_id_required").html('Vehicle type should be select any one.');
                } else {
                    $(".body_style_type_id").show();
                    $(".body_style_type_id_required").hide();
                }
                if (vehicle_type_id == '') {
                    $(".vehicle_type_id").hide();
                    $(".vehicle_type_id_required").show();
                    $(".vehicle_type_id_required").html('Vehicle should be select any one.');
                } else {
                    $(".vehicle_type_id").show();
                    $(".vehicle_type_id_required").hide();
                }
                if (vehicle_info_id == '') {
                    $(".vehicle_info_id").hide();
                    $(".vehicle_info_id_required").show();
                    $(".vehicle_info_id_required").html('Vehicle should be select any one.');
                } else {
                    $(".vehicle_info_id").show();
                    $(".vehicle_info_id_required").hide();
                }
                if (pick_up_date == '') {
                    $(".pick_up_date").hide();
                    $(".pick_up_date_required").show();
                    $(".pick_up_date_required").html('Pickup date should be select.');
                } else {
                    $(".pick_up_date").show();
                    $(".pick_up_date_required").hide();
                }
                if (pick_up_time == '') {
                    $(".pick_up_time").hide();
                    $(".pick_up_time_required").show();
                    $(".pick_up_time_required").html('Pickup time should be select.');
                } else {
                    $(".pick_up_time").show();
                    $(".pick_up_time_required").hide();
                }
                if (pick_up_location_id == '') {
                    $(".pick_up_location_id").hide();
                    $(".pick_up_location_id_required").show();
                    $(".pick_up_location_id_required").html('Pickup location should be select any one.');
                } else {
                    $(".pick_up_location_id").show();
                    $(".pick_up_location_id_required").hide();
                }
                if (drop_off_location_id == '') {
                    $(".drop_off_location_id").hide();
                    $(".drop_off_location_id_required").show();
                    $(".drop_off_location_id_required").html('Drop off location should be select any one.');
                } else {
                    $(".drop_off_location_id").show();
                    $(".drop_off_location_id_required").hide();
                }
                if (touchspin_5 == '') {
                    $(".no_of_passengers").hide();
                    $(".no_of_passengers_required").show();
                    $(".no_of_passengers_required").html('No. of passengers should be enter.');
                } else {
                    $(".no_of_passengers").show();
                    $(".no_of_passengers_required").hide();
                }
                if (c_title == '') {
                    $(".c_title").hide();
                    $(".c_title_required").show();
                    $(".c_title_required").html('Passenger title should be enter.');
                } else {
                    $(".c_title").show();
                    $(".c_title_required").hide();
                }
                if (c_first_name == '') {
                    $(".c_first_name").hide();
                    $(".c_first_name_required").show();
                    $(".c_first_name_required").html('Passenger first name should be enter.');
                } else {
                    $(".c_first_name").show();
                    $(".c_first_name_required").hide();
                }
                if (c_last_name == '') {
                    $(".c_last_name").hide();
                    $(".c_last_name_required").show();
                    $(".c_last_name_required").html('Passenger last name should be enter.');
                } else {
                    $(".c_last_name").show();
                    $(".c_last_name_required").hide();
                }
                if (c_display_name == '') {
                    $(".c_display_name").hide();
                    $(".c_display_name_required").show();
                    $(".c_display_name_required").html('Passenger display name should be enter.');
                } else {
                    $(".c_display_name").show();
                    $(".c_display_name_required").hide();
                }
                $('#preview_btn_submit').hide();
            } else {
                $(".body_style_type_id").show();
                $(".body_style_type_id_required").hide();
                $(".vehicle_type_id").show();
                $(".vehicle_type_id_required").hide();
                $(".vehicle_info_id").show();
                $(".vehicle_info_id_required").hide();
                $(".pick_up_date").show();
                $(".pick_up_date_required").hide();
                $(".pick_up_time").show();
                $(".pick_up_time_required").hide();
                $(".pick_up_location_id").show();
                $(".pick_up_location_id_required").hide();
                $(".drop_off_location_id").show();
                $(".drop_off_location_id_required").hide();
                $(".no_of_passengers").show();
                $(".no_of_passengers_required").hide();
                $(".c_title").show();
                $(".c_first_name").show();
                $(".c_first_name_required").hide();
                $(".c_last_name").show();
                $(".c_last_name_required").hide();
                $(".c_display_name").show();
                $(".c_display_name_required").hide();

                $('#preview_btn_submit').show();
            }
            // return false;

        });


        $('#btn_submit_preview').find('.modal-footer #confirm_yes').on('click', function() {
            $("#btn_submit_preview").modal("hide");
            {{-- toastr.success('Booking Request successful.', '', positionsClass); --}}
            $('#booking_form').submit();
            // location.reload();
        });
    </script>

    <script>
        $(document).ready(function() {
            var arr_flight_no = $('#arr_flight_no').val();
            if (arr_flight_no.length > 0) {
                // console.log(arr_flight_no);
                $('.arr_flight_info').show();
            } else {
                $('.arr_flight_info').hide();
            }

            var dep_flight_no = $('#dep_flight_no').val();
            if (dep_flight_no.length > 0) {
                // console.log(dep_flight_no);
                $('.dep_flight_info').show();
            } else {
                $('.dep_flight_info').hide();
            }
        });

        $("#arr_flight_no").keyup(function() {
            var arr_flight_no = $('#arr_flight_no').val();
            if (arr_flight_no.length > 0) {
                // console.log(arr_flight_no);
                $('.arr_flight_info').show();
            } else {
                $('.arr_flight_info').hide();
            }
        });
        $("#dep_flight_no").keyup(function() {
            var dep_flight_no = $('#dep_flight_no').val();
            if (dep_flight_no.length > 0) {
                // console.log(dep_flight_no);
                $('.dep_flight_info').show();
            } else {
                $('.dep_flight_info').hide();
            }
        });
    </script>

    <script>
        function selectedDateDisplay(selectedStartDate) {
            $('.selectedEndDate').attr('data-date-start-date', selectedStartDate);
            $('.selectedEndDate').attr('value', selectedStartDate);
            $('.selectedEndDate').val(selectedStartDate);
            $('.selectedEndDate').attr('value', '');
            //            $('.selectedEndDate').datepicker('setStartDate', selectedStartDate);
        }

        function selectedDateTimeDisplay(selectedStartDateTime) {
            // alert(selectedStartDateTime);
            // console.log(selectedStartDateTime);
            $('#arr_flight_time').val(selectedStartDateTime);
        }


        $("#c_title").change(function() {
            var c_title = $("#c_title").val();
            var c_first_name = $("#c_first_name").val();
            var c_last_name = $("#c_last_name").val();
            $("#c_display_name").val(c_title + ' ' + c_first_name + ' ' + c_last_name);
        });
        $("#c_first_name,#c_last_name").keyup(function() {
            var c_title = $("#c_title").val();
            var c_first_name = $("#c_first_name").val();
            var c_last_name = $("#c_last_name").val();
            $("#c_display_name").val(c_title + ' ' + c_first_name + ' ' + c_last_name);
        });
    </script>
@endsection
