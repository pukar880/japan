<?php
// $additional_location_list = $this->booking->additionalLocationList($bookingSel->id);
$partners = \App\Libraries\Globallibrary::userRoleList(3);
$bodyStyleType = \App\Libraries\Globallibrary::bodyStyleTypeList();
$vehicleType = \App\Libraries\Globallibrary::vehicleTypeList();
$vehicles = \App\Libraries\Globallibrary::vehicleList();
$dialing_codes = \App\Libraries\Globallibrary::dialingCodes();
$suppliers = \App\Libraries\Globallibrary::vehicleTypeRelatedSupplierList(5,$bookingSel->vehicle_type_id);
// $drivers = \App\Libraries\Globallibrary::supplierDriverList(4,$this->login_id);
$driver_process_status = \App\Libraries\Globallibrary::driverProcessStatusList();
$locations = \App\Libraries\Globallibrary::locationList();

?>
<link href="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/jquery-multi-select/css/multi-select.css')}}"
rel="stylesheet" type="text/css"/>
<link href="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/select2/css/select2.min.css')}}" rel="stylesheet"
type="text/css">
<link href="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/select2/css/select2-bootstrap.min.css')}}" rel="stylesheet"
type="text/css">
<link href="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/bootstrap-touchspin/bootstrap.touchspin.css')}}"
rel="stylesheet" type="text/css"/>

<link href="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/bootstrap-switch/css/bootstrap-switch.min.css')}}" rel="stylesheet" type="text/css" />


<link href="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/bootstrap-datepicker/css/bootstrap-datepicker3.min.css')}}"
rel="stylesheet" type="text/css"/>
<link href="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/bootstrap-timepicker/css/bootstrap-timepicker.min.css')}}"
rel="stylesheet" type="text/css"/>
<link href="{{url(RESOURCES_BACK_ASSETS.'/global/css/plugins.min.css')}}" rel="stylesheet" type="text/css"/>
<div class="table" style="margin: 20px 0;">
    <div style="width: 100%; border:1px solid #eeeeee;">
        <p style="padding: 5px;"><strong>Booking ID : </strong> {{ $bookingSel->id ?? '' }}</p>
            <input type="hidden" name="partner_id" value="{{ $bookingSel->partner_id ?? '' }}">
            <input type="hidden" name="supplier_id" id="supplier_check_id_preview_supplier_choose_{{ $bookingSel->id ?? '' }}">
            <p style="padding: 5px; font-weight: bold;">{{ $partner_info->name ?? '' }}</p>
            <p style="padding: 5px;"><strong>Booked Date/Request Date : </strong> {{ $bookingSel->requested_date ?? '' }}</p>
            <p style="padding: 5px;"><strong>Partner Booking no. : </strong> <input type="text" name="partner_booking_no" id="partner_booking_no_{{ $bookingSel->id }}_{{ $bookingSel->id }}" value="{{ $bookingSel->partner_booking_no ?? '' }}"> </p>
            <p style="padding: 5px;"><strong>Booking no. : </strong> {{ $bookingSel->booking_no ?? '' }}</p>
            <p style="padding: 5px;"><strong>Confirmation No. : </strong> {{ $bookingSel->confirmation_no ?? '' }}</p>
    </div>
    <div style="width: 100%; border:1px solid #eeeeee;">

        @if(isset($bookingSel->body_style_type_id) && !empty($bookingSel->body_style_type_id))
        <p style="padding: 5px;"><strong>Vehicle Type : </strong>
        <select class="" name="body_style_type_id" id="body_style_type_id_supplier_choose_{{ $bookingSel->id }}_{{ $bookingSel->id }}" required>
            <option value="">Select One</option>
            @if(isset($bodyStyleType) && !empty($bodyStyleType) && count($bodyStyleType)>0)
                @foreach($bodyStyleType as $val)
                    <option value="{{ $val->id }}"
                        @if(isset($bookingSel->body_style_type_id) && $bookingSel->body_style_type_id==$val->id)
                        selected
                        @endif
                        >{{$val->title ?? ''}}</option>
                @endforeach
            @endif
        </select>
        </p>
        @endif

        @if(isset($bookingSel->vehicle_type_id) && !empty($bookingSel->vehicle_type_id))
        <p style="padding: 5px;"><strong>Car Model : </strong>
        <select class="" name="vehicle_type_id" id="vehicle_type_id_supplier_choose_{{ $bookingSel->id }}_{{ $bookingSel->id }}" required>
            <option value="">Select One</option>
            @if(isset($vehicleType) && !empty($vehicleType) && count($vehicleType)>0)
                @foreach($vehicleType as $val)
                    <option value="{{ $val->id }}"
                        @if(isset($bookingSel->vehicle_type_id) && $bookingSel->vehicle_type_id==$val->id)
                        selected
                        @endif
                        >
                        {{$val->title ?? ''}}
                    </option>
                @endforeach
            @endif
        </select>
    </p>
    @endif
    @if(isset($bookingSel->pick_up_date) && !empty($bookingSel->pick_up_date))
        <p style="padding: 5px;"><strong>Date of Journey (Pick up date) : </strong>
            <input type="date" id="pick_up_date_supplier_choose_{{ $bookingSel->id }}_{{ $bookingSel->id }}" name="pick_up_date" class="" value="{{ $bookingSel->pick_up_date ?? '' }}" required>
            {{-- <input type="text" name="pick_up_date" value="{{ $bookingSel->pick_up_date ?? '' }}"> --}}
        </p>
        @endif
        @if(isset($bookingSel->pick_up_time) && !empty($bookingSel->pick_up_time))
        <p style="padding: 5px;"><strong>Date of Journey (Pick up time) : </strong>
            <input type="text" name="pick_up_time" value="{{ $bookingSel->pick_up_time ?? '' }}"> (Hour : Minutes : Second)
        </p>
        @endif
         @if(isset($bookingSel->c_title) && !empty($bookingSel->c_title))
        <p style="padding: 5px;"><strong>PAX Title : </strong>
            {{-- <input type="text" name="c_title" value="{{ $bookingSel->c_title ?? '' }}"> --}}
            <?php
            $titleSrr = array('Mr.','Mrs.','Dr.','Capt.','Sir');
            ?>
            <select class="" name="c_title" id="c_title_supplier_choose_{{ $bookingSel->id }}_{{ $bookingSel->id }}" required>
                <option value="">Select One</option>
                @if(isset($titleSrr) && !empty($titleSrr) && count($titleSrr)>0)
                    @foreach($titleSrr as $val)
                        <option value="{{ $val }}"
                            @if(isset($bookingSel->c_title) && $bookingSel->c_title==$val)
                            selected
                            @endif
                            >{{$val ?? ''}}</option>
                    @endforeach
                @endif
            </select>
        </p>
        @endif
        @if(isset($bookingSel->c_first_name) && !empty($bookingSel->c_first_name))
        <p style="padding: 5px;"><strong>PAX First Name : </strong> <input type="text" name="c_first_name" id="c_first_name_{{ $bookingSel->id }}_{{ $bookingSel->id }}" value="{{ $bookingSel->c_first_name ?? '' }}"></p>
        @endif
        @if(isset($bookingSel->c_last_name) && !empty($bookingSel->c_last_name))
        <p style="padding: 5px;"><strong>PAX Last Name : </strong> <input type="text" name="c_last_name" id="c_last_name_{{ $bookingSel->id }}_{{ $bookingSel->id }}" value="{{ $bookingSel->c_last_name ?? '' }}"></p>
        @endif
        @if(isset($bookingSel->c_display_name) && !empty($bookingSel->c_display_name))
        <p style="padding: 5px;"><strong>Name Board(Signage)(Display name) : </strong> <input type="text" name="c_display_name" id="c_display_name_supplier_choose_{{ $bookingSel->id }}_{{ $bookingSel->id }}" value="{{ $bookingSel->c_display_name ?? '' }}"></p>
        @endif
        @if(isset($bookingSel->dialing_code_id) && !empty($bookingSel->dialing_code_id))
        <p style="padding: 5px;"><strong>Dialing Code : </strong>
            {{-- <input type="text" name="dialing_code" value="{{ $bookingSel->dialing_code ?? '' }}"> --}}
            <select class="" name="dialing_code_id">
                <option value="">Select One</option>
                @if(isset($dialing_codes) && !empty($dialing_codes) && count($dialing_codes)>0)
                    @foreach($dialing_codes as $val)
                        <option value="{{ $val->id }}"
                                @if(isset($bookingSel->dialing_code_id) && $bookingSel->dialing_code_id==$val->id)
                                selected
                                @endif>{{$val->country ?? ''}}({{$val->intl_dialing_code ?? ''}})</option>
                    @endforeach
                @endif
            </select>
        </p>
        @endif
        @if(isset($bookingSel->c_mobile) && !empty($bookingSel->c_mobile))
        <p style="padding: 5px;"><strong>PAX Contact : </strong> <input type="text" name="c_mobile" value="{{ $bookingSel->c_mobile ?? '' }}"></p>
        @endif
        @if(isset($bookingSel->c_email) && !empty($bookingSel->c_email))
        <p style="padding: 5px;"><strong>PAX Email : </strong> <input type="email" name="c_email" value="{{ $bookingSel->c_email ?? '' }}"></p>
        @endif
        @if(isset($bookingSel->other_request) && !empty($bookingSel->other_request))
        <p style="padding: 5px;"><strong>Note/Special Instructions : </strong> <input type="text" name="other_request" value="{{ $bookingSel->other_request ?? '' }}"></p>
        @endif
        @if(isset($bookingSel->colour) && !empty($bookingSel->colour))
        <p style="padding: 5px;"><strong>Vehicle Color : </strong> <input type="text" name="colour" value="{{ $bookingSel->colour ?? '' }}"></p>
        @endif
        @if(isset($bookingSel->vehicle_name) && !empty($bookingSel->vehicle_name))
        <p style="padding: 5px;"><strong>Vehicle Name : </strong> <input type="text" name="vehicle_name" value="{{ $bookingSel->vehicle_name ?? '' }}"></p>
        @endif
        @if(isset($bookingSel->pick_up_location_id) && !empty($bookingSel->pick_up_location_id))
        <p style="padding: 5px;"><strong>Pick up location : </strong>
            {{-- <input type="text" name="pick_up_location" value="{{ $bookingSel->pick_up_location ?? '' }}"> --}}
            <select class="" name="pick_up_location_id" id="pick_up_location_id_supplier_choose_{{ $bookingSel->id }}_{{ $bookingSel->id }}" required>
                <optgroup label="Select Location">
                    <option value="">Select One</option>
                    @if(isset($locations) && !empty($locations) && count($locations)>0)
                        @foreach($locations as $pul)
                            <option value="{{ $pul->id }}"
                                @if(isset($bookingSel->pick_up_location_id) && $bookingSel->pick_up_location_id==$pul->id)
                                selected
                                @endif>{{$pul->location_name ?? ''}}</option>
                        @endforeach
                    @endif
                </optgroup>
            </select>
        </p>
        @endif
        @if(isset($bookingSel->arr_flight_no) && !empty($bookingSel->arr_flight_no))
        <p style="padding: 5px;"><strong>Arr. Flight no. : </strong> <input type="text" name="arr_flight_no" id="arr_flight_no_supplier_choose_{{ $bookingSel->id }}_{{ $bookingSel->id }}" value="{{ $bookingSel->arr_flight_no ?? '' }}"></p>
        @endif
        
        <div class="form-group arr_flight_info" style="display: none;">
            @if(isset($bookingSel->pickup_terminal) && !empty($bookingSel->pickup_terminal))
            <p style="padding: 5px;"><strong>Terminal : </strong> <input type="text" name="pickup_terminal" value="{{ $bookingSel->pickup_terminal ?? '' }}"></p>
            @endif
            @if(isset($bookingSel->arr_flight_date) && !empty($bookingSel->arr_flight_date))
            <p style="padding: 5px;"><strong>Arr. Flight Landing Date : </strong> <input type="date" name="arr_flight_date" value="{{ $bookingSel->arr_flight_date ?? '' }}">
                {{-- @if($bookingSel->arr_flight_date != '0000-00-00') {{ $bookingSel->arr_flight_date ?? '' }} @else - @endif --}}
            </p>
            @endif
            @if(isset($bookingSel->arr_flight_time) && !empty($bookingSel->arr_flight_time))
            <p style="padding: 5px;"><strong>Arr. Flight Landing Time : </strong> <input type="text" name="arr_flight_time" value="{{ $bookingSel->arr_flight_time ?? '' }}"> (Hour : Minutes : Second)
                {{-- @if($bookingSel->arr_flight_date != '0000-00-00') {{ $bookingSel->arr_flight_time ?? '' }} @else - @endif --}}
            </p>
            @endif
        </div>
        


        <p style="padding: 5px;"><strong>Additional Stop : </strong>
            {{-- <input type="text" name="additional_stop" value="{{ $bookingSel->additional_stop ?? '' }}"> --}}
            {{-- {{isset($bookingSel->additional_stop) && $bookingSel->additional_stop=='Yes'?$bookingSel->additional_stop:'No'}} --}}
            <input type="checkbox" name="additional_stop" id="additional_stop_supplier_choose_{{ $bookingSel->id }}_{{ $bookingSel->id }}" class="make-switch" data-on-text="Yes" data-off-text="No"
            @if(isset($bookingSel->additional_stop) && $bookingSel->additional_stop=='Yes')
            checked
            @endif>
        </p>
        <div class="additional_stop_location_check" style="display: none;">
        @if(isset($bookingSel->additional_stop_location_main) && !empty($bookingSel->additional_stop_location_main))
        <p style="padding: 5px;"><strong>Stops/Place of Visit/additional stop location : </strong> <input type="text" name="additional_stop_location_main" value="{{ $bookingSel->additional_stop_location_main ?? '' }}"></p>
        @endif
        @if(isset($additionalLocationList) && !empty($additionalLocationList))
            @foreach ($additionalLocationList as $key=>$val)
                <p style="padding: 5px;"><strong>Additional Stop  Location {{ $key + 1 }} : </strong> {{ $val->additional_stop_location ?? '' }}</p>
            @endforeach
        @endif
        </div>

        @if(isset($bookingSel->drop_off_location_id) && !empty($bookingSel->drop_off_location_id))
        <p style="padding: 5px;"><strong>Drop off location : </strong>
            {{-- <input type="text" name="drop_off_location" value="{{ $bookingSel->drop_off_location ?? '' }}"> --}}
            <select class="" name="drop_off_location_id" id="drop_off_location_id_supplier_choose_{{ $bookingSel->id }}_{{ $bookingSel->id }}" required>
                <optgroup label="Select Location">
                    <option value="">Select One</option>
                    @if(isset($locations) && !empty($locations) && count($locations)>0)
                        @foreach($locations as $dol)
                            <option value="{{ $dol->id }}"
                                @if(isset($bookingSel->drop_off_location_id) && $bookingSel->drop_off_location_id==$dol->id)
                                selected
                                @endif>{{$dol->location_name ?? ''}}</option>
                        @endforeach
                    @endif
                </optgroup>
            </select>
        </p>
        @endif

        @if(isset($bookingSel->dep_flight_no) && !empty($bookingSel->dep_flight_no))
        <p style="padding: 5px;"><strong>Dep. Flight no. : </strong><input type="text" name="dep_flight_no" id="dep_flight_no_supplier_choose_{{ $bookingSel->id }}_{{ $bookingSel->id }}" value="{{ $bookingSel->dep_flight_no ?? '' }}"></p>
        @endif
        <div class="form-group dep_flight_info" style="display: none;">
            @if(isset($bookingSel->drop_off_terminal) && !empty($bookingSel->drop_off_terminal))
            <p style="padding: 5px;"><strong>Drop off Terminal : </strong> <input type="text" name="drop_off_terminal" value="{{ $bookingSel->drop_off_terminal ?? '' }}"></p>
            @endif
            @if(isset($bookingSel->dep_flight_date) && !empty($bookingSel->dep_flight_date))
            <p style="padding: 5px;"><strong>Dep. Flight Date. : </strong> <input type="date" name="dep_flight_date" value="{{ $bookingSel->dep_flight_date ?? '' }}">
                {{-- @if($bookingSel->dep_flight_date != '0000-00-00') {{ $bookingSel->dep_flight_date ?? '' }} @else - @endif --}}
            </p>
            @endif
            @if(isset($bookingSel->dep_flight_time) && !empty($bookingSel->dep_flight_time))
            <p style="padding: 5px;"><strong>Dep. Flight Time. : </strong> <input type="text" name="dep_flight_time" value="{{ $bookingSel->dep_flight_time ?? '' }}"> (Hour : Minutes : Second)
                {{-- @if($bookingSel->dep_flight_date != '0000-00-00') {{ $bookingSel->dep_flight_time ?? '' }} @else - @endif --}}
            </p>
            @endif            
        </div>

        @if(isset($bookingSel->no_of_passengers) && !empty($bookingSel->no_of_passengers))
        <p style="padding: 5px;"><strong>Total number of pax : </strong> <input type="text" name="no_of_passengers" value="{{ $bookingSel->no_of_passengers ?? '' }}"></p>
        @endif 
        @if(isset($bookingSel->luggage_count) && !empty($bookingSel->luggage_count))
        <p style="padding: 5px;"><strong>No. of Luggage. : </strong> <input type="text" name="luggage_count" value="{{ $bookingSel->luggage_count ?? '' }}"></p>
        @endif 
        <p style="padding: 5px;"><strong>Accessibles : </strong>
            {{-- <input type="text" name="accessibles" value="{{ $bookingSel->accessibles ?? '' }}"> --}}
            <input type="checkbox" name="accessibles" class="make-switch" data-on-text="Yes" data-off-text="No"
            @if(isset($bookingSel->accessibles) && $bookingSel->accessibles=='Yes')
            checked
            @endif>
        </p>

        <p style="padding: 5px; display: none;"><strong>Status : </strong>
            <select class="" name="confirm_status" {{$confirm_status_check}} id="confirm_status_bookings_supplier_choose_{{ $bookingSel->id }}_{{ $bookingSel->id }}">
                <option value="">Select One</option>
                <option value="Yes"
                        @if(isset($bookingSel->confirm_status) && $bookingSel->confirm_status=='Yes') selected @endif>
                    Confirmed
                </option>
                <option value="No"
                        @if(isset($bookingSel->confirm_status) && $bookingSel->confirm_status=='No') selected @endif>
                    Pending
                </option>
                <option value="Cancel"
                        @if(isset($bookingSel->confirm_status) && $bookingSel->confirm_status=='Cancel') selected @endif>
                    Cancel
                </option>
            </select>
        </p>

        <p style="padding: 5px;"><strong>Supplier : </strong>
            <select name="supplier_id" id="supplier_check_id_{{ $bookingSel->id }}_{{ $bookingSel->id }}" class="" {{$confirm_status_check}} {{ $driver_process_status_check }} required>
                @if(isset($suppliers) && !empty($suppliers))
                    <optgroup label="Supplier">
                        <option value="">Select One</option>
                        @foreach($suppliers as $ks=>$s)
                            <option value="{{$s->id}}" @if(isset($bookingSel->supplier_id) && $bookingSel->supplier_id==$s->id) selected @endif>{{$s->name ?? ''}}({{ $s->email ?? '' }})</option>
                        @endforeach
                        @if(isset($bookingSel->supplier_id) && $bookingSel->supplier_id!=0  && $bookingSel->supplier_id!=null)
                        <option value="0" @if(isset($bookingSel->supplier_id) && $bookingSel->supplier_id==0) selected @endif>Cancel</option>
                        @endif
                    </optgroup>
                @endif
            </select>
        </p>


    </div>
</div>


<script src="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/jquery-validation/js/jquery.validate.min.js')}}" type="text/javascript"></script>
<script src="{{url('resources/views/backend/booking/validation.js')}}" type="text/javascript"></script>
<script src="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/select2/js/select2.full.min.js')}}"
        type="text/javascript"></script>

<script src="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/bootstrap-touchspin/bootstrap.touchspin.js')}}"
        type="text/javascript"></script>
<script src="{{url('resources/views/backend/booking/components-bootstrap-touchspin.js')}}" type="text/javascript"></script>

    <script src="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/bootstrap-switch/js/bootstrap-switch.min.js')}}" type="text/javascript"></script>
<script src="{{url('resources/views/backend/booking/bootstrap-switch.js')}}" type="text/javascript"></script>

<script>
    $('#additional_stop_supplier_choose_{{ $bookingSel->id }}_{{ $bookingSel->id }}').on('change.bootstrapSwitch', function(e) {
//            console.log(e.target.checked);
        if(e.target.checked == true){
            $('.additional_stop_location_check').show();
        }else{
            $('.additional_stop_location_check').hide();
        }
    });

    $(document).ready(function() {
        $('#additional_stop_supplier_choose_{{ $bookingSel->id }}_{{ $bookingSel->id }}').bootstrapSwitch({
            on: 'Yes',
            off: 'No'
        });
        $('#accessibles').bootstrapSwitch({
            on: 'Yes',
            off: 'No'
        });

        if($('input[name="additional_stop"]').is(':checked'))
        {
            $('.additional_stop_location_check').show();
        }else
        {
            $('.additional_stop_location_check').hide();
        }
    });

    $( "#body_style_type_id_supplier_choose_{{ $bookingSel->id }}_{{ $bookingSel->id }}" ).change(function() {
        var body_style_type_id = $('#body_style_type_id_supplier_choose_{{ $bookingSel->id }}_{{ $bookingSel->id }}').val();
        // alert(vehicle_type_id);
        $('#vehicle_type_id_supplier_choose_{{ $bookingSel->id }}_{{ $bookingSel->id }}').html('');
        $.ajax({
            type: "POST",
            url: js_base_url+"/booking/show_vehicle_type_list",
            headers: {
                'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
            },
            dataType: 'JSON',
            data: {id: body_style_type_id},
            success: function (response) {
                // console.log(response);
                // console.log('response length : '+response.length);
                // console.log('response length object : '+ Object.keys(response).length);
                if (Object.keys(response).length === 0) {
                    $('#vehicle_type_id_supplier_choose_{{ $bookingSel->id }}_{{ $bookingSel->id }}').html('');
                    $('#vehicle_type_id_supplier_choose_{{ $bookingSel->id }}_{{ $bookingSel->id }}').append('<option value="">No Vehicle Type Available</option>');
                }
                else {
                    $('#vehicle_type_id_supplier_choose_{{ $bookingSel->id }}_{{ $bookingSel->id }}').html('');
                    $('#vehicle_type_id_supplier_choose_{{ $bookingSel->id }}_{{ $bookingSel->id }}').append('<option value="">Select One</option>');
                    $.each(response, function (key, val) {
                        // $('#vehicle_type_id_supplier_choose_{{ $bookingSel->id }}_{{ $bookingSel->id }}').append('<option value="' + val.id + '">'+ val.id+ '-' + val.title + '</option>');
                        $('#vehicle_type_id_supplier_choose_{{ $bookingSel->id }}_{{ $bookingSel->id }}').append('<option value="' + val.id + '">'+ val.title + '</option>');
                    })
                }
            }
        });
    });
    $( "#vehicle_type_id_supplier_choose_{{ $bookingSel->id }}_{{ $bookingSel->id }}" ).change(function() {
        var vehicle_type_id = $('#vehicle_type_id_supplier_choose_{{ $bookingSel->id }}_{{ $bookingSel->id }}').val();
        // alert(vehicle_type_id);
        $('#vehicle_info_id_supplier_choose_{{ $bookingSel->id }}_{{ $bookingSel->id }}').html('');
        $.ajax({
            type: "POST",
            url: js_base_url+"/booking/show_vehicle_list",
            headers: {
                'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
            },
            dataType: 'JSON',
            data: {id: vehicle_type_id},
            success: function (response) {
                // console.log(response);
                // console.log('response length : '+response.length);
                // console.log('response length object : '+ Object.keys(response).length);
                if (Object.keys(response).length === 0) {
                    $('#vehicle_info_id_supplier_choose_{{ $bookingSel->id }}_{{ $bookingSel->id }}').html('');
                    $('#vehicle_info_id_supplier_choose_{{ $bookingSel->id }}_{{ $bookingSel->id }}').append('<option value="">No Vehicle Available</option>');
                }
                else {
                    $('#vehicle_info_id_supplier_choose_{{ $bookingSel->id }}_{{ $bookingSel->id }}').html('');
                    $('#vehicle_info_id_supplier_choose_{{ $bookingSel->id }}_{{ $bookingSel->id }}').append('<option value="">Select One</option>');
                    $.each(response, function (key, val) {
                        // $('#vehicle_info_id_{{ $bookingSel->id }}_{{ $bookingSel->id }}').append('<option value="' + val.id + '">'+ val.id+ '-' + val.title + '</option>');
                        $('#vehicle_info_id_supplier_choose_{{ $bookingSel->id }}_{{ $bookingSel->id }}').append('<option value="' + val.id + '">'+ val.title + '</option>');
                    })
                }
            }
        });
    });

    $( "#pick_up_location_id_supplier_choose_{{ $bookingSel->id }}_{{ $bookingSel->id }}, #drop_off_location_id_supplier_choose_{{ $bookingSel->id }}_{{ $bookingSel->id }}").change(function() {
        var pick_up_location_id = $('#pick_up_location_id_{{ $bookingSel->id }}_{{ $bookingSel->id }}').val();
        var drop_off_location_id = $('#drop_off_location_id_supplier_choose_{{ $bookingSel->id }}_{{ $bookingSel->id }}').val();
        if(pick_up_location_id == drop_off_location_id){
            toastr.error('Can not choose same Pick Up Location and Drop Off Location', '', positionsClass);
        }else{
            toastr.success('You Can Proceed', '', positionsClass);
        }
    });
</script>
<script>
    $(document).ready(function() {
        var arr_flight_no = $('#arr_flight_no_supplier_choose_{{ $bookingSel->id }}_{{ $bookingSel->id }}').val();
        if(arr_flight_no.length > 0){
            // console.log(arr_flight_no);
            $('.arr_flight_info').show();
        }
        else{
            $('.arr_flight_info').hide();
        }

        var dep_flight_no = $('#dep_flight_no_supplier_choose_{{ $bookingSel->id }}_{{ $bookingSel->id }}').val();
        if(dep_flight_no.length > 0){
            // console.log(dep_flight_no);
            $('.dep_flight_info').show();
        }
        else{
            $('.dep_flight_info').hide();
        }
    });

    $("#arr_flight_no_supplier_choose_{{ $bookingSel->id }}_{{ $bookingSel->id }}").keyup(function(){
    var arr_flight_no = $('#arr_flight_no_supplier_choose_{{ $bookingSel->id }}_{{ $bookingSel->id }}').val();
        if(arr_flight_no.length > 0){
            // console.log(arr_flight_no);
            $('.arr_flight_info').show();
        }
        else{
            $('.arr_flight_info').hide();
        }
    });
    $("#dep_flight_no_supplier_choose_{{ $bookingSel->id }}_{{ $bookingSel->id }}").keyup(function(){
    var dep_flight_no = $('#dep_flight_no_supplier_choose_{{ $bookingSel->id }}_{{ $bookingSel->id }}').val();
        if(dep_flight_no.length > 0){
            // console.log(dep_flight_no);
            $('.dep_flight_info').show();
        }
        else{
            $('.dep_flight_info').hide();
        }
    });
</script>
<script>
    $("#c_title_supplier_choose_{{ $bookingSel->id }}_{{ $bookingSel->id }}").change(function(){
        var c_title = $("#c_title_{{ $bookingSel->id }}_{{ $bookingSel->id }}").val();
        var c_first_name = $("#c_first_name_{{ $bookingSel->id }}_{{ $bookingSel->id }}").val();
        var c_last_name = $("#c_last_name_supplier_choose_{{ $bookingSel->id }}_{{ $bookingSel->id }}").val();
        $("#c_display_name_supplier_choose_{{ $bookingSel->id }}_{{ $bookingSel->id }}").val(c_title + ' ' + c_first_name+ ' ' + c_last_name);
    });
    $("#c_first_name_supplier_choose_{{ $bookingSel->id }}_{{ $bookingSel->id }},#c_last_name_supplier_choose_{{ $bookingSel->id }}_{{ $bookingSel->id }}").keyup(function(){
        var c_title = $("#c_title_{{ $bookingSel->id }}_{{ $bookingSel->id }}").val();
        var c_first_name = $("#c_first_name_supplier_choose_{{ $bookingSel->id }}_{{ $bookingSel->id }}").val();
        var c_last_name = $("#c_last_name_supplier_choose_{{ $bookingSel->id }}_{{ $bookingSel->id }}").val();
        $("#c_display_name_supplier_choose_{{ $bookingSel->id }}_{{ $bookingSel->id }}").val(c_title + ' ' + c_first_name+ ' ' + c_last_name);
        });
</script>
