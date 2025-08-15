@extends('backend.template.main_template')
@section('site_title')
    <title>{{ $title ?? config('app.name') }}</title>
@endsection
@section('css')
    <link href="{{ url(RESOURCES_BACK_ASSETS . '/global/plugins/jquery-multi-select/css/multi-select.css') }}" rel="stylesheet"
        type="text/css" />
    <link href="{{ url(RESOURCES_BACK_ASSETS . '/global/plugins/select2/css/select2.min.css') }}" rel="stylesheet"
        type="text/css">
    <link href="{{ url(RESOURCES_BACK_ASSETS . '/global/plugins/select2/css/select2-bootstrap.min.css') }}" rel="stylesheet"
        type="text/css">
    <link href="{{ url(RESOURCES_BACK_ASSETS . '/global/plugins/bootstrap-touchspin/bootstrap.touchspin.css') }}"
        rel="stylesheet" type="text/css" />

    <link href="{{ url(RESOURCES_BACK_ASSETS . '/global/plugins/bootstrap-switch/css/bootstrap-switch.min.css') }}"
        rel="stylesheet" type="text/css" />


    <link href="{{ url(RESOURCES_BACK_ASSETS . '/global/plugins/bootstrap-datepicker/css/bootstrap-datepicker3.min.css') }}"
        rel="stylesheet" type="text/css" />
    <link href="{{ url(RESOURCES_BACK_ASSETS . '/global/plugins/bootstrap-timepicker/css/bootstrap-timepicker.min.css') }}"
        rel="stylesheet" type="text/css" />
    <link href="{{ url(RESOURCES_BACK_ASSETS . '/global/css/plugins.min.css') }}" rel="stylesheet" type="text/css" />

    <link href="{{ url(RESOURCES_BACK_ASSETS . '/global/plugins/bootstrap-fileinput/bootstrap-fileinput.css') }}"
        rel="stylesheet" type="text/css" />
    <link href="{{ url(RESOURCES_BACK_ASSETS . '/layouts/layout/css/bootstrap-lightbox.min.css') }}" rel="stylesheet"
        type="text/css" />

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
    </style>
@endsection
@section('content')
    @include('backend.flash_message.errors')
    <div class="row">
        <div class="col-md-12">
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
                    {!! Form::open(['class' => 'form-horizontal']) !!}
                    <div class="form-body">
                        <div class="form-group">
                            <label class="control-label col-md-2">Booking ID#</label>
                            <div class="col-md-2">
                                <input type="text" name="booking_id" id="booking_id" data-required="1"
                                    class="form-control" value="{{ $bookingSel->id ?? '' }}" disabled />
                            </div>
                        </div>
                        @if (isset($bookingSel->partner_booking_no) && !empty($bookingSel->partner_booking_no))
                            <div class="form-group">
                                <label class="control-label col-md-2">Partner's Booking No.</label>
                                <div class="col-md-2">
                                    <input type="text" name="partner_booking_no" id="partner_booking_no"
                                        data-required="1" class="form-control"
                                        value="{{ $bookingSel->partner_booking_no ?? '' }}" disabled />
                                </div>
                            </div>
                        @endif
                        @if (isset($bookingSel->booking_no) && !empty($bookingSel->booking_no))
                            <div class="form-group">
                                <label class="control-label col-md-2">Booking No.</label>
                                <div class="col-md-3">
                                    <input type="text" name="booking_no" id="booking_no" data-required="1"
                                        class="form-control" value="{{ $bookingSel->booking_no ?? '' }}" disabled />
                                </div>
                            </div>
                        @endif
                        @if (isset($bookingSel->confirmation_no) && !empty($bookingSel->confirmation_no))
                            <div class="form-group">
                                <label class="control-label col-md-2">Confirmation No.</label>
                                <div class="col-md-3">
                                    <input type="text" name="confirmation_no" id="confirmation_no" data-required="1"
                                        class="form-control" value="{{ $bookingSel->confirmation_no ?? '' }}" disabled />
                                </div>
                            </div>
                        @endif

                        @if (isset($partners) && !empty($partners) && count($partners) > 0)
                            <div class="form-group">
                                @if (isset($login_role_id) && in_array($login_role_id, [1, 2]))
                                    <label class="control-label col-md-2">Partner </label>
                                    <div class="col-md-3">
                                        <select class="form-control select2me" name="partner_id" id="partner_id" disabled>
                                            <option value="">Select One</option>
                                            @foreach ($partners as $val)
                                                <option value="{{ $val->id }}"
                                                    @if (isset($bookingSel->partner_id) && $bookingSel->partner_id == $val->id) selected @endif>
                                                    {{ $val->name ?? '' }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                @elseif(isset($login_role_id) && in_array($login_role_id, [3]))
                                    <input type="hidden" name="partner_id" value="{{ $login_id }}" disabled>
                                @else
                                @endif
                            </div>
                        @endif

                        @if (isset($bookingSel->partner_email) && !empty($bookingSel->partner_email))
                            <div class="form-group">
                                <label class="control-label col-md-2">Partner Email </label>
                                <div class="col-md-6">
                                    <input type="text" name="partner_email" id="partner_email" data-required="1"
                                        class="form-control" value="{{ $bookingSel->partner_email ?? '' }}" disabled />
                                </div>
                            </div>
                        @endif
                        @if (isset($bookingSel->partner_contact) && !empty($bookingSel->partner_contact))
                            <div class="form-group">
                                <label class="control-label col-md-2">Partner Contact </label>
                                <div class="col-md-2">
                                    <input type="text" name="partner_contact" id="partner_contact" data-required="1"
                                        class="form-control" value="{{ $bookingSel->partner_contact ?? '' }}" disabled />
                                </div>
                            </div>
                        @endif


                        @if (isset($bodyStyleType) && !empty($bodyStyleType) && count($bodyStyleType) > 0)
                            <div class="form-group">
                                <label class="control-label col-md-2">Vehicle Type Image
                                    <span class="required"> * </span>
                                </label>
                                <div class="col-md-10">
                                    <div class="fileinput fileinput-new" data-provides="fileinput">
                                        <div class="fileinput-new thumbnail" style="width: 200px; height: 150px;">
                                            <?php $myfile = isset($body_style_typeSel->image) ? $body_style_typeSel->image : ''; ?>
                                            @if (File::exists($myfile))
                                                <a data-toggle="lightbox"
                                                    href="#demoLightbox_{{ $body_style_typeSel->id }}"><img
                                                        src="{!! url($myfile) !!}"
                                                        alt="{{ $body_style_typeSel->title ?? '' }}"
                                                        title="{{ $body_style_typeSel->title ?? '' }}"
                                                        class="img-responsive" /></a>
                                                <div id="demoLightbox_{{ $body_style_typeSel->id }}"
                                                    class="lightbox fade" tabindex="-1" role="dialog"
                                                    aria-hidden="true">
                                                    <div class="lightbox-dialog">
                                                        <div class="lightbox-content">
                                                            <img src="{!! url($myfile) !!}">
                                                            <div class="lightbox-caption">
                                                                {{ $body_style_typeSel->title ?? '' }}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @else
                                                <img src="{{ url(DEFAULT_IMAGE) }}"
                                                    alt="{{ $body_style_typeSel->title ?? '' }}"
                                                    title="{{ $body_style_typeSel->title ?? '' }}" />
                                            @endif

                                        </div>
                                        <div class="fileinput-preview fileinput-exists thumbnail"
                                            style="max-width: 200px; max-height: 150px;"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-2">Vehicle Type </label>
                                <div class="col-md-3">
                                    <select class="form-control select2me" name="body_style_type_id"
                                        id="body_style_type_id" required disabled>
                                        <option value="">Select One</option>
                                        @foreach ($bodyStyleType as $val)
                                            <option value="{{ $val->id }}"
                                                @if (isset($bookingSel->body_style_type_id) && $bookingSel->body_style_type_id == $val->id) selected
                                                @elseif(isset($body_style_type_id) && $body_style_type_id == $val->id)
                                                selected @endif>
                                                {{ $val->title ?? '' }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        @endif

                        @if (isset($vehicleType) && !empty($vehicleType) && count($vehicleType) > 0)
                            <div class="form-group">
                                <label class="control-label col-md-2">Car Model</label>
                                <div class="col-md-3">
                                    <select class="form-control select2me" name="vehicle_type_id" id="vehicle_type_id"
                                        required disabled>
                                        <option value="">Select One</option>
                                        @foreach ($vehicleType as $val)
                                            <option value="{{ $val->id }}"
                                                @if (isset($bookingSel->vehicle_type_id) && $bookingSel->vehicle_type_id == $val->id) selected
                                                @elseif(isset($vehicle_type_id) && $vehicle_type_id == $val->id)
                                                selected @endif>
                                                {{ $val->title ?? '' }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        @endif

                        @if (isset($bookingSel->pick_up_date) && !empty($bookingSel->pick_up_date))
                            <div class="form-group">
                                <label class="control-label col-md-2">Pick up Date</label>
                                <div class="col-md-2">
                                    <div class="input-group input-medium date" data-date-format="yyyy-mm-dd"
                                        data-date-start-date="">
                                        <input type="text" id="pick_up_date" name="pick_up_date" class="form-control"
                                            value="{{ $bookingSel->pick_up_date ?? '' }}" required disabled>

                                    </div>
                                </div>
                                <label class="control-label col-md-3">Pick Up Time</label>
                                <div class="col-md-3">
                                    <div class="input-group">
                                        <input type="text" name="pick_up_time" id="pick_up_time" class="form-control"
                                            value="{{ $bookingSel->pick_up_time ?? '' }}" required placeholder=""
                                            disabled>
                                    </div>
                                </div>
                            </div>
                        @endif


                        @if (isset($locations) && !empty($locations) && count($locations) > 0)
                            <div class="form-group">
                                <label class="control-label col-md-2">Pick up Location</label>
                                <div class="col-md-3">
                                    <select class="form-control select2me" name="pick_up_location_id"
                                        id="pick_up_location_id" required disabled>
                                        <option value="">Select One</option>
                                        @foreach ($locations as $pul)
                                            <option value="{{ $pul->id }}"
                                                @if (isset($bookingSel->pick_up_location_id) && $bookingSel->pick_up_location_id == $pul->id) selected @endif>
                                                {{ $pul->location_name ?? '' }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        @endif

                        @if (isset($bookingSel->arr_flight_no) && !empty($bookingSel->arr_flight_no))
                            <div class="form-group">
                                <label class="control-label col-md-2">Arr Flight No.</label>
                                <div class="col-md-3">
                                    <input type="text" name="arr_flight_no" id="arr_flight_no" data-required="1"
                                        class="form-control" placeholder=""
                                        value="{{ $bookingSel->arr_flight_no ?? '' }}" disabled />
                                </div>
                            </div>
                        @endif
                        @if (isset($bookingSel->pickup_terminal) && !empty($bookingSel->pickup_terminal))
                            <div class="form-group arr_flight_info">
                                <label class="control-label col-md-2"><span class="pick_up_location_select">Pickup
                                        Terminal</span></label>
                                <div class="col-md-2">
                                    <input type="text" name="pickup_terminal" id="pickup_terminal" data-required="1"
                                        class="form-control pick_up_location_select" placeholder=""
                                        value="{{ $bookingSel->pickup_terminal ?? '' }}" disabled />
                                </div>
                            </div>
                        @endif
                        @if (isset($bookingSel->arr_flight_date) && !empty($bookingSel->arr_flight_date))
                            <div class="form-group arr_flight_info">
                                <label class="control-label col-md-2">Arr Flight Date</label>
                                <div class="col-md-2">
                                    <div class="input-group input-medium date" data-date-format="yyyy-mm-dd"
                                        data-date-start-date="">
                                        <input type="text" id="arr_flight_date" name="arr_flight_date"
                                            class="form-control" value="{{ $bookingSel->arr_flight_date ?? '' }}"
                                            disabled>
                                    </div>
                                </div>
                                <label class="control-label col-md-3">Arr Flight Time</label>
                                <div class="col-md-3">
                                    <div class="input-group">
                                        <input type="text" name="arr_flight_time" id="arr_flight_time"
                                            class="form-control" value="{{ $bookingSel->arr_flight_time ?? '' }}"
                                            placeholder="" disabled>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="form-group">
                            <label class="control-label col-md-2">Additional Stop ?</label>
                            <div class="col-md-1">
                                <input type="checkbox" name="additional_stop" id="additional_stop" class="make-switch"
                                    data-on-text="Yes" data-off-text="No"
                                    @if (isset($bookingSel->additional_stop) && $bookingSel->additional_stop == 'Yes') checked @endif disabled>
                            </div>
                        </div>
                        @if (isset($bookingSel->additional_stop_location_main) && !empty($bookingSel->additional_stop_location_main))
                            <div class="form-group">
                                <label class="control-label col-md-3"><span
                                        class="additional_stop_location_check">Additional Stop Location
                                        Primary</span></label>
                                <div class="col-md-4">
                                    <input type="text" name="additional_stop_location" data-required="1"
                                        class="form-control additional_stop_location_check" placeholder=""
                                        value="{{ $bookingSel->additional_stop_location_main ?? '' }}" disabled />
                                </div>
                            </div>
                        @endif

                        <?php $additionalLocationList = \App\Libraries\Globallibrary::additionalLocationList($bookingSel->id); ?>
                        @if (isset($additionalLocationList) && !empty($additionalLocationList) && count($additionalLocationList) > 0)
                            @foreach ($additionalLocationList as $key => $adloc)
                                <div class="form-group">
                                    <label class="control-label col-md-3"><span
                                            class="additional_stop_location_check">Additional Stop Location
                                            {{ $key + 1 }}</span></label>
                                    <div class="col-md-4">
                                        <input type="text" name="additional_stop_location" data-required="1"
                                            class="form-control additional_stop_location_check" placeholder=""
                                            value="{{ $adloc->additional_stop_location ?? '' }}" disabled />
                                    </div>
                                </div>
                            @endforeach
                        @endif

                        @if (isset($locations) && !empty($locations) && count($locations) > 0)
                            <div class="form-group">
                                <label class="control-label col-md-2">Drop Off Location</label>
                                <div class="col-md-3">
                                    <select class="form-control select2me" name="drop_off_location_id"
                                        id="drop_off_location_id" required disabled>
                                        <option value="">Select One</option>
                                        @foreach ($locations as $dol)
                                            <option value="{{ $dol->id }}"
                                                @if (isset($bookingSel->drop_off_location_id) && $bookingSel->drop_off_location_id == $dol->id) selected @endif>
                                                {{ $dol->location_name ?? '' }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        @endif

                        @if (isset($bookingSel->dep_flight_no) && !empty($bookingSel->dep_flight_no))
                            <div class="form-group">
                                <label class="control-label col-md-2">Dep Flight No.</label>
                                <div class="col-md-3">
                                    <input type="text" name="dep_flight_no" id="dep_flight_no" data-required="1"
                                        class="form-control" placeholder=""
                                        value="{{ $bookingSel->dep_flight_no ?? '' }}" disabled />
                                </div>
                            </div>
                        @endif

                        @if (isset($bookingSel->drop_off_terminal) && !empty($bookingSel->drop_off_terminal))
                            <div class="form-group dep_flight_info">
                                <label class="control-label col-md-2"><span class="drop_off_location_select">Drop Off
                                        Terminal</span></label>
                                <div class="col-md-2">
                                    <input type="text" name="drop_off_terminal" id="drop_off_terminal"
                                        data-required="1" class="form-control drop_off_location_select" placeholder=""
                                        value="{{ $bookingSel->drop_off_terminal ?? '' }}" disabled />
                                </div>
                            </div>
                        @endif
                        @if (isset($bookingSel->dep_flight_date) && !empty($bookingSel->dep_flight_date))
                            <div class="form-group dep_flight_info">
                                <label class="control-label col-md-2">Dep Flight Date</label>
                                <div class="col-md-2">
                                    <div class="input-group input-medium date" data-date-format="yyyy-mm-dd"
                                        data-date-start-date="">
                                        <input type="text" id="dep_flight_date" name="dep_flight_date"
                                            class="form-control" value="{{ $bookingSel->dep_flight_date ?? '' }}"
                                            disabled>
                                    </div>
                                </div>
                                <label class="control-label col-md-3">Dep Flight Time</label>
                                <div class="col-md-3">
                                    <div class="input-group">
                                        <input type="text" name="dep_flight_time" id="dep_flight_time"
                                            class="form-control" value="{{ $bookingSel->dep_flight_time ?? '' }}"
                                            placeholder="" disabled>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="form-group">
                            <label class="control-label col-md-2">No. of passenger </label>
                            <div class="col-md-3">
                                <input id="touchspin_5" type="number" value="{{ $bookingSel->no_of_passengers ?? '' }}"
                                    name="no_of_passengers" required disabled>
                            </div>

                            <label class="control-label col-md-2">No. of luggage</label>
                            <div class="col-md-3">
                                <input id="touchspin_6" type="number" value="{{ $bookingSel->luggage_count ?? '' }}"
                                    name="luggage_count" disabled>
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
                                    @if (isset($bookingSel->accessibles) && $bookingSel->accessibles == 'Yes') checked @endif disabled>
                            </div>

                            <?php
                            if(isset($login_role_id) && in_array($login_role_id,[4])){?>
                            <input type="hidden" name="driver_id" value="{{ $bookingSel->driver_id }}" disabled>
                            <?php }else{ ?>

                            @if (isset($drivers) && !empty($drivers) && count($drivers) > 0)
                                <label class="control-label col-md-2">Chauffeur </label>
                                <div class="col-md-3">
                                    <select class="form-control select2me" name="driver_id" id="driver_id" required
                                        disabled>
                                        <option value="">Select One</option>
                                        @foreach ($drivers as $val)
                                            <option value="{{ $val->id }}"
                                                @if (isset($bookingSel->driver_id) && $bookingSel->driver_id == $val->id) selected @endif>{{ $val->name ?? '' }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            @endif
                            <?php }
                            ?>


                        </div>
                        @if (isset($login_role_id) && in_array($login_role_id, [1, 2, 4, 5, 6]))
                            @if ($btn == 'Update')
                                @if (isset($driver_process_status) && !empty($driver_process_status) && count($driver_process_status) > 0)
                                    <div class="form-group">
                                        <label class="control-label col-md-2">Chauffeur Process Status</label>
                                        <div class="col-md-3">
                                            <select class="form-control select2me" name="driver_process_status_id"
                                                id="driver_process_status_id" disabled>
                                                <option value="">Select One</option>
                                                @foreach ($driver_process_status as $val)
                                                    <option value="{{ $val->id }}"
                                                        @if (isset($bookingSel->driver_process_status_id) && $bookingSel->driver_process_status_id == $val->id) selected @endif>
                                                        {{ $val->title ?? '' }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="extra_charge_request">
                                            <label class="control-label col-md-2">Extra Charge Request</label>
                                            <div class="col-md-3">
                                                <textarea class="form-control" name="extra_charge_request" id="extra_charge_request" rows="3" disabled>{{ $bookingSel->extra_charge_request ?? '' }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endif
                        @endif

                        <div class="form-group">
                            <label class="control-label col-md-2">Title
                            </label>
                            <div class="col-md-3">
                                <input type="text" name="c_title" data-required="1" class="form-control" required
                                    placeholder="Enter Passenger Title" value="{{ $bookingSel->c_title ?? '' }}"
                                    disabled />
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-2">Passenger First Name
                            </label>
                            <div class="col-md-3">
                                <input type="text" name="c_first_name" data-required="1" class="form-control"
                                    required placeholder="" value="{{ $bookingSel->c_first_name ?? '' }}" disabled />
                            </div>
                            <label class="control-label col-md-2">Passenger Last Name</label>
                            <div class="col-md-3">
                                <input type="text" name="c_last_name" data-required="1" class="form-control" required
                                    placeholder="" value="{{ $bookingSel->c_last_name ?? '' }}" disabled />
                            </div>

                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-2">Passenger Display Name</label>
                            <div class="col-md-3">
                                <input type="text" name="c_display_name" data-required="1" class="form-control"
                                    required placeholder="" value="{{ $bookingSel->c_display_name ?? '' }}" disabled />
                            </div>
                        </div>


                        @if (isset($bookingSel->c_mobile) && !empty($bookingSel->c_mobile))
                            <div class="form-group">
                                <label class="control-label col-md-2">Mobile</label>
                                <div class="col-md-2">
                                    <select class="form-control select2me" name="dialing_code_id" id="dialing_code_id"
                                        required disabled>
                                        <option value="">Select One</option>
                                        @if (isset($dialing_codes) && !empty($dialing_codes) && count($dialing_codes) > 0)
                                            @foreach ($dialing_codes as $val)
                                                <option value="{{ $val->id }}"
                                                    @if (isset($bookingSel->dialing_code_id) && $bookingSel->dialing_code_id == $val->id) selected @endif>
                                                    {{ $val->country ?? '' }}({{ $val->intl_dialing_code ?? '' }})
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>

                                <div class="col-md-3">
                                    <input type="text" name="c_mobile" data-required="1" class="form-control"
                                        required placeholder="" value="{{ $bookingSel->c_mobile ?? '' }}" disabled />
                                </div>
                            </div>
                        @endif
                        <div class="form-group">
                            <label class="control-label col-md-2">Email </label>
                            <div class="col-md-3">
                                <input type="email" name="c_email" data-required="1" class="form-control" required
                                    placeholder="" value="{{ $bookingSel->c_email ?? '' }}" disabled />
                            </div>
                        </div>
                        @if (isset($bookingSel->other_request) && !empty($bookingSel->other_request))
                            <div class="form-group">
                                <label class="control-label col-md-2">Any other request ?</label>
                                <div class="col-md-3">
                                    <textarea class="form-control" name="other_request" id="other_request" rows="3" disabled>{{ $bookingSel->other_request ?? '' }}</textarea>
                                </div>
                            </div>
                        @endif
                        @if (isset($login_role_id) && in_array($login_role_id, [1, 2, 6]))
                            @if ($btn == 'Update')
                                <div class="form-group">
                                    <label class="control-label col-md-2">Confirm Status</label>
                                    <div class="col-md-3">
                                        <select class="form-control select2me" name="confirm_status" disabled>
                                            <option value="">Select Confirm Status</option>
                                            <option value="Yes" @if (isset($bookingSel->confirm_status) && $bookingSel->confirm_status == 'Yes') selected @endif>
                                                Confirmed
                                            </option>
                                            <option value="No" @if (isset($bookingSel->confirm_status) && $bookingSel->confirm_status == 'No') selected @endif>
                                                Pending
                                            </option>
                                            <option value="Cancel" @if (isset($bookingSel->confirm_status) && $bookingSel->confirm_status == 'Cancel') selected @endif>
                                                Cancel
                                            </option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    @if (isset($bookingSel->confirm_status) && in_array($bookingSel->confirm_status, ['Yes', 'Cancel']))
                                        <label class="control-label col-md-2">Confirm/Cancel By</label>
                                        <div class="col-md-3">
                                            {{ $bookingSel->admin_name ?? '' }} <br>
                                            @if (isset($bookingSel->admin_email) && !is_null($bookingSel->admin_email))
                                                <b>Email : </b><i>{{ $bookingSel->admin_email ?? '' }}</i>
                                            @endif
                                            @if (isset($bookingSel->confirm_date) && !is_null($bookingSel->confirm_date))
                                                <br><br>
                                                <i><strong>Confirmed/Canceled Date :</strong><br>
                                                    {{ \App\Libraries\Globallibrary::dateFormat_jsfy_d_smallAMPMs_Format($bookingSel->confirm_date) }}<br>
                                                </i>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                                <div class="form-group">
                                    @if ($bookingSel->confirm_status == 'Yes' && $bookingSel->driver_process_status_id == 7)
                                        <label class="control-label col-md-2">Payment Status</label>
                                        <div class="col-md-3">
                                            <select class="form-control select2me" name="payment_status" disabled>
                                                <option value="">Select Payment Status</option>
                                                <option value="1" @if (isset($bookingSel->payment_status) && $bookingSel->payment_status == 1) selected @endif>
                                                    Paid
                                                </option>
                                                <option value="0" @if (isset($bookingSel->payment_status) && $bookingSel->payment_status == 0) selected @endif>
                                                    Pending
                                                </option>
                                            </select>
                                        </div>
                                    @endif
                                </div>
                            @endif
                        @else
                            <input type="hidden" name="confirm_status"
                                value="{{ $bookingSel->confirm_status ?? 'No' }}" disabled>
                        @endif

                        @if (isset($login_role_id) && in_array($login_role_id, [1, 2, 6]))
                            <div class="form-group">
                                <label class="control-label col-md-2">Supplier </label>
                                <div class="col-md-3">
                                    <input type="text" name="supplier" data-required="1" class="form-control"
                                        required placeholder="" value="{{ $bookingSel->supplier ?? '' }}" disabled />
                                </div>
                                <label class="control-label col-md-2">Supplier Email </label>
                                <div class="col-md-3">
                                    <input type="text" name="supplier_email" data-required="1" class="form-control"
                                        required placeholder="" value="{{ $bookingSel->supplier_email ?? '' }}"
                                        disabled />
                                </div>
                            </div>
                        @endif
                        @if (isset($login_role_id) && in_array($login_role_id, [1, 2, 6, 3, 5]))
                            <div class="form-group">
                                <label class="control-label col-md-2">Chauffeur </label>
                                <div class="col-md-2">
                                    <input type="text" name="driver" data-required="1" class="form-control" required
                                        placeholder="" value="{{ $bookingSel->driver ?? '' }}" disabled />
                                </div>
                                <label class="control-label col-md-1">Chauffeur Email </label>
                                <div class="col-md-3">
                                    <input type="text" name="driver_email" data-required="1" class="form-control"
                                        required placeholder="" value="{{ $bookingSel->driver_email ?? '' }}" disabled />
                                </div>
                                <label class="control-label col-md-2">Chauffeur Phone </label>
                                <div class="col-md-2">
                                    <input type="text" name="driver_phone" data-required="1" class="form-control"
                                        required placeholder="" value="{{ $bookingSel->driver_phone ?? '' }}" disabled />
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-2">Chauffeur status </label>
                                <div class="col-md-2">
                                    <input type="text" name="driver_process_status" data-required="1"
                                        class="form-control" required placeholder=""
                                        value="{{ $bookingSel->driver_process_status ?? '' }}" disabled />
                                </div>
                                <?php
                                $driverLocationTrackList = \App\Libraries\Globallibrary::driverLocationTrackList($bookingSel->id);
                                $driverMessageInfo = \App\Libraries\Globallibrary::driverMessageList($bookingSel->id);
                                ?>
                                @if (isset($driverLocationTrackList) && !empty($driverLocationTrackList) && count($driverLocationTrackList) > 0)
                                    <label class="control-label col-md-1">Chauffeur Location </label>
                                    <div class="col-md-3">
                                        <hr><b>Chauffeur Location : </b><a
                                            href="{{ url(ADMIN . '/booking/location/' . $bookingSel->id) }}"> Click Here</a>
                                    </div>
                                @endif
                                @if (isset($driverMessageInfo) && !empty($driverMessageInfo) && count($driverMessageInfo) > 0)
                                    <label class="control-label col-md-2">Chauffeur Message </label>
                                    <div class="col-md-2">
                                        <a href="#driverMessageDetailList_{{ $bookingSel->id }}"
                                            data-ids="{{ $bookingSel->id }}" data-toggle="modal"> Click Here to Display
                                            Driver Message</a>
                                    </div>
                                @endif
                            </div>
                        @endif

                        @if (isset($login_role_id) && in_array($login_role_id, [1, 2, 6]))
                            <div class="form-group">
                                <label class="control-label col-md-2">Payment Status </label>
                                <div class="col-md-3">
                                    @if (isset($bookingSel->payment_status) && $bookingSel->payment_status == 1)
                                        <input type="text" name="payment_status" data-required="1"
                                            class="form-control" required placeholder="" value="Payment Done" disabled />
                                    @else
                                        <input type="text" name="payment_status" data-required="1"
                                            class="form-control" required placeholder="" value="Payment Pending"
                                            disabled />
                                    @endif
                                </div>
                                <label class="control-label col-md-2">Invoice Status </label>
                                <div class="col-md-3">
                                    @if (isset($bookingSel->payment_invoice_status) && $bookingSel->payment_invoice_status == 1)
                                        <input type="text" name="invoiced" data-required="1" class="form-control"
                                            required placeholder="" value="Invoiced" disabled />
                                    @else
                                        <input type="text" name="invoiced" data-required="1" class="form-control"
                                            required placeholder="" value="Not Invoiced" disabled />
                                    @endif
                                </div>

                                @if (!empty($bookingSel->extra_charge_request) && $bookingSel->extra_charge_request != '')
                                    <label class="control-label col-md-2">Extra Charge Request </label>
                                    <div class="col-md-3">
                                        <input type="text" name="extra_charge_request" data-required="1"
                                            class="form-control" required placeholder=""
                                            value="{{ $bookingSel->extra_charge_request ?? '' }}" disabled />
                                    </div>
                                @endif
                            </div>
                            <div class="form-group">
                                @if (isset($bookingSel->payment_status_updated_date) && !is_null($bookingSel->payment_status_updated_date))
                                    <label class="control-label col-md-2">Payment Date </label>
                                    <div class="col-md-3">
                                        <input type="text" name="payment_status_updated_date" data-required="1"
                                            class="form-control" required placeholder=""
                                            value="{{ \App\Libraries\Globallibrary::dateFormat_jsfy_d_smallAMPMs_Format($bookingSel->payment_status_updated_date) }}"
                                            disabled />
                                    </div>
                                @endif

                                @if (isset($bookingSel->supplier_charge_amt) && $bookingSel->supplier_charge_amt != 0)
                                    <label class="control-label col-md-2">Basic Charge Amount </label>
                                    <div class="col-md-3">
                                        <input type="text" name="supplier_charge_amt" data-required="1"
                                            class="form-control" required placeholder=""
                                            value="{{ CURRENCY_SYMBOL }}{{ $bookingSel->supplier_charge_amt ?? 0 }}"
                                            disabled />
                                    </div>
                                @endif
                            </div>
                            <div class="form-group">
                                @if (isset($bookingSel->supplier_tolls_amt) && $bookingSel->supplier_tolls_amt != 0)
                                    <label class="control-label col-md-2">Supplier Tolls Amount </label>
                                    <div class="col-md-3">
                                        <input type="text" name="supplier_tolls_amt" data-required="1"
                                            class="form-control" required placeholder=""
                                            value="{{ CURRENCY_SYMBOL }}{{ $bookingSel->supplier_tolls_amt ?? 0 }}"
                                            disabled />
                                    </div>
                                @endif
                                @if (isset($bookingSel->supplier_parking_amt) && $bookingSel->supplier_parking_amt != 0)
                                    <label class="control-label col-md-2">Supplier Parking Amount </label>
                                    <div class="col-md-3">
                                        <input type="text" name="supplier_parking_amt" data-required="1"
                                            class="form-control" required placeholder=""
                                            value="{{ CURRENCY_SYMBOL }}{{ $bookingSel->supplier_parking_amt ?? 0 }}"
                                            disabled />
                                    </div>
                                @endif
                            </div>
                            <div class="form-group">
                                @if (isset($bookingSel->driver_waiting_charge_amt) && $bookingSel->driver_waiting_charge_amt != 0 && $bookingSel->driver_waiting_charge_amt_title != 0)
                                    <label class="control-label col-md-2">{{ $bookingSel->driver_waiting_charge_amt_title ?? '' }} </label>
                                    <div class="col-md-3">
                                        <input type="text" name="driver_waiting_charge_amt" data-required="1"
                                            class="form-control" required placeholder=""
                                            value="{{ CURRENCY_SYMBOL }}{{ $bookingSel->driver_waiting_charge_amt ?? 0 }}"
                                            disabled />
                                    </div>
                                @endif
                                @if (isset($bookingSel->driver_additional_amt) && $bookingSel->driver_additional_amt != 0 && $bookingSel->driver_additional_amt_title != 0)
                                    <label class="control-label col-md-2">{{ $bookingSel->driver_additional_amt_title ?? '' }} </label>
                                    <div class="col-md-3">
                                        <input type="text" name="driver_additional_amt" data-required="1"
                                            class="form-control" required placeholder=""
                                            value="{{ CURRENCY_SYMBOL }}{{ $bookingSel->driver_additional_amt ?? 0 }}"
                                            disabled />
                                    </div>
                                @endif
                            </div>
                            <div class="form-group">
                                @if (isset($bookingSel->driver_airport_transfer_charge) && $bookingSel->driver_airport_transfer_charge != 0 && $bookingSel->driver_airport_transfer_charge_title != 0)
                                    <label class="control-label col-md-2">{{ $bookingSel->driver_airport_transfer_charge_title ?? '' }} </label>
                                    <div class="col-md-3">
                                        <input type="text" name="driver_airport_transfer_charge" data-required="1"
                                            class="form-control" required placeholder=""
                                            value="{{ CURRENCY_SYMBOL }}{{ $bookingSel->driver_airport_transfer_charge ?? 0 }}"
                                            disabled />
                                    </div>
                                @endif
                                @if (isset($bookingSel->driver_disposal_charge) && $bookingSel->driver_disposal_charge != 0 && $bookingSel->driver_disposal_charge_title != 0)
                                    <label class="control-label col-md-2">{{ $bookingSel->driver_disposal_charge_title ?? '' }} </label>
                                    <div class="col-md-3">
                                        <input type="text" name="driver_disposal_charge" data-required="1"
                                            class="form-control" required placeholder=""
                                            value="{{ CURRENCY_SYMBOL }}{{ $bookingSel->driver_disposal_charge ?? 0 }}"
                                            disabled />
                                    </div>
                                @endif
                            </div>
                            <div class="form-group">
                                @if (isset($bookingSel->driver_tolls_charge) && $bookingSel->driver_tolls_charge != 0 && $bookingSel->driver_tolls_charge_title != 0)
                                    <label class="control-label col-md-2">{{ $bookingSel->driver_tolls_charge_title ?? '' }} </label>
                                    <div class="col-md-3">
                                        <input type="text" name="driver_tolls_charge" data-required="1"
                                            class="form-control" required placeholder=""
                                            value="{{ CURRENCY_SYMBOL }}{{ $bookingSel->driver_tolls_charge ?? 0 }}"
                                            disabled />
                                    </div>
                                @endif
                                @if (isset($bookingSel->driver_parking_charge) && $bookingSel->driver_parking_charge != 0 && $bookingSel->driver_parking_charge_title != 0)
                                    <label class="control-label col-md-2">{{ $bookingSel->driver_parking_charge_title ?? '' }} </label>
                                    <div class="col-md-3">
                                        <input type="text" name="driver_parking_charge" data-required="1"
                                            class="form-control" required placeholder=""
                                            value="{{ CURRENCY_SYMBOL }}{{ $bookingSel->driver_parking_charge ?? 0 }}"
                                            disabled />
                                    </div>
                                @endif
                            </div>
                            <div class="form-group">
                                @if (isset($bookingSel->driver_late_night_surcharge) && $bookingSel->driver_late_night_surcharge != 0 && $bookingSel->driver_late_night_surcharge_title != 0)
                                    <label class="control-label col-md-2">{{ $bookingSel->driver_late_night_surcharge_title ?? '' }} </label>
                                    <div class="col-md-3">
                                        <input type="text" name="driver_late_night_surcharge" data-required="1"
                                            class="form-control" required placeholder=""
                                            value="{{ CURRENCY_SYMBOL }}{{ $bookingSel->driver_late_night_surcharge ?? 0 }}"
                                            disabled />
                                    </div>
                                @endif
                                @if (isset($bookingSel->driver_early_morning_surcharge) && $bookingSel->driver_early_morning_surcharge != 0 && $bookingSel->driver_early_morning_surcharge_title != 0)
                                    <label class="control-label col-md-2">{{ $bookingSel->driver_early_morning_surcharge_title ?? '' }}
                                    </label>
                                    <div class="col-md-3">
                                        <input type="text" name="driver_early_morning_surcharge" data-required="1"
                                            class="form-control" required placeholder=""
                                            value="{{ CURRENCY_SYMBOL }}{{ $bookingSel->driver_early_morning_surcharge ?? 0 }}"
                                            disabled />
                                    </div>
                                @endif
                            </div>
                            <div class="form-group">
                                @if (isset($bookingSel->driver_other_charge) && $bookingSel->driver_other_charge != 0 && $bookingSel->driver_other_charge_title != 0)
                                    <label class="control-label col-md-2">{{ $bookingSel->driver_other_charge_title ?? '' }} </label>
                                    <div class="col-md-3">
                                        <input type="text" name="driver_other_charge" data-required="1"
                                            class="form-control" required placeholder=""
                                            value="{{ CURRENCY_SYMBOL }}{{ $bookingSel->driver_other_charge ?? 0 }}"
                                            disabled />
                                    </div>
                                @endif
                                @if (isset($bookingSel->driver_tax) && $bookingSel->driver_tax != 0 && $bookingSel->driver_tax_title != 0)
                                    <label class="control-label col-md-2">{{ $bookingSel->driver_tax_title ?? '' }} </label>
                                    <div class="col-md-3">
                                        <input type="text" name="driver_tax" data-required="1" class="form-control"
                                            required placeholder=""
                                            value="{{ CURRENCY_SYMBOL }}{{ $bookingSel->driver_tax ?? 0 }}" disabled />
                                    </div>
                                @endif
                            </div>
                            <div class="form-group">
                                @if (isset($bookingSel->admin_note) && $bookingSel->admin_note != '')
                                    <label class="control-label col-md-2">Admin Note </label>
                                    <div class="col-md-10">
                                        <input type="text" name="admin_note" data-required="1" class="form-control"
                                            required placeholder="" value="{{ $bookingSel->admin_note ?? '' }}"
                                            disabled />
                                    </div>
                                @endif
                            </div>
                        @endif

                    </div>
                    {!! Form::close() !!}
                    <!-- END FORM-->
                </div>
            </div>
        </div>
    </div>

    @include('backend.booking.ajax_booking_driver_message_detail_list_modal')
@endsection

@section('script')
    <script src="{{ url(RESOURCES_BACK_ASSETS . '/global/plugins/jquery-validation/js/jquery.validate.min.js') }}"
        type="text/javascript"></script>
    <script src="{{ url('resources/views/backend/booking/validation.js') }}" type="text/javascript"></script>
    <script src="{{ url(RESOURCES_BACK_ASSETS . '/global/plugins/select2/js/select2.full.min.js') }}"
        type="text/javascript"></script>

    <script src="{{ url(RESOURCES_BACK_ASSETS . '/global/plugins/bootstrap-touchspin/bootstrap.touchspin.js') }}"
        type="text/javascript"></script>
    <script src="{{ url('resources/views/backend/booking/components-bootstrap-touchspin.js') }}" type="text/javascript">
    </script>

    {{--    <script src="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/bootstrap-switch/js/bootstrap-switch.min.js')}}" type="text/javascript"></script> --}}
    <script src="{{ url('resources/views/backend/booking/bootstrap-switch.js') }}" type="text/javascript"></script>

    <script src="{{ url(RESOURCES_BACK_ASSETS . '/global/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js') }}"
        type="text/javascript"></script>
    <script src="{{ url(RESOURCES_BACK_ASSETS . '/pages/scripts/components-date-time-pickers.min.js') }}"
        type="text/javascript"></script>
    <script src="{{ url(RESOURCES_BACK_ASSETS . '/global/plugins/bootstrap-timepicker/js/bootstrap-timepicker.min.js') }}"
        type="text/javascript"></script>


    <script src="{{ url(RESOURCES_BACK_ASSETS . '/global/plugins/bootstrap-fileinput/bootstrap-fileinput.js') }}"
        type="text/javascript"></script>
    <script src="{{ url(RESOURCES_BACK_ASSETS . '/layouts/layout/scripts/bootstrap-lightbox.min.js') }}"
        type="text/javascript"></script>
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
    </script>
@endsection
