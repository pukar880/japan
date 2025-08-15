<div class="modal fade bs-modal-lg" id="btn_submit_preview" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
                <h4 class="modal-title"><i class="fa fa-info-circle" style="color: #F9E491;"></i> Booking Preview Detail </h4>
            </div>
            {{-- {!! Form::open(['class'=>'form-horizontal','id'=>'booking','method'=>'post', 'enctype'=>"multipart/form-data"]) !!} --}}
            <div class="modal-body">
                <div class="portlet blue-hoki box">
                    <div class="portlet-body">
                        <div class="row static-info partner_id_row">
                            <div class="col-md-5 name">Booking Request By(Partner):</div>
                            <div class="col-md-7 value"><span class="partner_id"></span><input type="hidden" name="partner_id" id="partner_id_val"></div>
                        </div>
                        {{-- <span class="partner_id_row_hr"></span> --}}
                        <div class="row static-info partner_booking_no_row">
                            <div class="col-md-5 name">Your Booking No.:</div>
                            <div class="col-md-7 value"><span class="partner_booking_no"></span><input type="hidden" name="partner_booking_no" id="partner_booking_no_val"></div>
                        </div>
                        <div class="row static-info body_style_type_id_row">
                            <div class="col-md-5 name">Vehicle Type:<span class="required"> * </span></div>
                            <div class="col-md-7 value"><span class="body_style_type_id"></span><span class="body_style_type_id_required" style="color:#cf2121;"></span><input type="hidden" name="body_style_type_id" id="body_style_type_id_val"></div>
                        </div>
                        <div class="row static-info vehicle_type_id_row">
                            <div class="col-md-5 name">Car Model:<span class="required"> * </span></div>
                            <div class="col-md-7 value"><span class="vehicle_type_id"></span><span class="vehicle_type_id_required" style="color:#cf2121;"></span><input type="hidden" name="vehicle_type_id" id="vehicle_type_id_val"></div>
                        </div>
                        {{-- <div class="row static-info">
                            <div class="col-md-5 name">Vehicle:<span class="required"> * </span></div>
                            <div class="col-md-7 value"><span class="vehicle_info_id"></span><span class="vehicle_info_id_required" style="color:#cf2121;"></span><input type="hidden" name="vehicle_info_id" id="vehicle_info_id_val"></div>
                        </div>
                        <div class="row static-info">
                            <div class="col-md-5 name">Make:</div>
                            <div class="col-md-7 value"><span class="manufacturer"></span><input type="hidden" name="manufacturer" id="manufacturer_val"></div>
                        </div>
                        <div class="row static-info">
                            <div class="col-md-5 name">Model:</div>
                            <div class="col-md-7 value"><span class="model"></span><input type="hidden" name="model" id="model_val"></div>
                        </div> --}}
                        <div class="row static-info pick_up_date_row">
                            <div class="col-md-5 name">Pick Up Date:<span class="required"> * </span></div>
                            <div class="col-md-7 value"><span class="pick_up_date"></span><span class="pick_up_date_required" style="color:#cf2121;"></span><input type="hidden" name="pick_up_date" id="pick_up_date_val"></div>
                        </div>
                        <div class="row static-info pick_up_time_row">
                            <div class="col-md-5 name">Pick Up Time:<span class="required"> * </span></div>
                            <div class="col-md-7 value"><span class="pick_up_time"></span><span class="pick_up_time_required" style="color:#cf2121;"></span><input type="hidden" name="pick_up_time" id="pick_up_time_val"></div>
                        </div>
                        <div class="row static-info pick_up_location_id_row">
                            <div class="col-md-5 name">Pick Up Location:<span class="required"> * </span></div>
                            <div class="col-md-7 value"><span class="pick_up_location_id"></span><span class="pick_up_location_id_required" style="color:#cf2121;"></span><input type="hidden" name="pick_up_location_id" id="pick_up_location_id_val"></div>
                        </div>
                        <div class="row static-info arr_flight_no_row">
                            <div class="col-md-5 name">Arr Flight No.:</div>
                            <div class="col-md-7 value"><span class="arr_flight_no"></span><input type="hidden" name="arr_flight_no" id="arr_flight_no_val"></div>
                        </div>
                        <div class="row static-info pickup_terminal_row">
                            <div class="col-md-5 name">Pick Up Terminal:</div>
                            <div class="col-md-7 value"><span class="pickup_terminal"></span><input type="hidden" name="pickup_terminal" id="pickup_terminal_val"></div>
                        </div>
                        <div class="row static-info arr_flight_date_row">
                            <div class="col-md-5 name">Arr Flight Date.:</div>
                            <div class="col-md-7 value"><span class="arr_flight_date"></span><input type="hidden" name="arr_flight_date" id="arr_flight_date_val"></div>
                        </div>
                        <div class="row static-info arr_flight_time_row">
                            <div class="col-md-5 name">Arr Flight Time.:</div>
                            <div class="col-md-7 value"><span class="arr_flight_time"></span><input type="hidden" name="arr_flight_time" id="arr_flight_time_val"></div>
                        </div>
                        <div class="row static-info additional_stop_row">
                            <div class="col-md-5 name">Additional Stop:</div>
                            <div class="col-md-7 value"><span class="additional_stop"></span><input type="hidden" name="additional_stop" id="additional_stop_val"></div>
                        </div>
                        <div class="row static-info additional_stop_location_main_row">
                            <div class="col-md-5 name">Additional Stop Location:</div>
                            <div class="col-md-7 value"><span class="additional_stop_location_main"></span><input type="hidden" name="additional_stop_location_main" id="additional_stop_location_main_val"></div>
                        </div>
                        <div class="row static-info drop_off_location_id_row">
                            <div class="col-md-5 name">Drop Off Location:<span class="required"> * </span></div>
                            <div class="col-md-7 value"><span class="drop_off_location_id"></span><span class="drop_off_location_id_required" style="color:#cf2121;"></span><input type="hidden" name="drop_off_location_id" id="drop_off_location_id_val"></div>
                        </div>
                        <div class="row static-info dep_flight_no_row">
                            <div class="col-md-5 name">Dep Flight No.:</div>
                            <div class="col-md-7 value"><span class="dep_flight_no"></span><input type="hidden" name="dep_flight_no" id="dep_flight_no_val"></div>
                        </div>
                        <div class="row static-info drop_off_terminal_row">
                            <div class="col-md-5 name">Drop Off Terminal:<span class="required"> * </span></div>
                            <div class="col-md-7 value"><span class="drop_off_terminal"></span><span class="drop_off_terminal_required" style="color:#cf2121;"></span><input type="hidden" name="drop_off_terminal" id="drop_off_terminal_val"></div>
                        </div>
                        <div class="row static-info dep_flight_date_row">
                            <div class="col-md-5 name">Dep Flight Date.:</div>
                            <div class="col-md-7 value"><span class="dep_flight_date"></span><input type="hidden" name="dep_flight_date" id="dep_flight_date_val"></div>
                        </div>
                        <div class="row static-info dep_flight_time_row">
                            <div class="col-md-5 name">Dep Flight Time.:</div>
                            <div class="col-md-7 value"><span class="dep_flight_time"></span><input type="hidden" name="dep_flight_time" id="dep_flight_time_val"></div>
                        </div>
                        <div class="row static-info touchspin_5_row">
                            <div class="col-md-5 name">No. of passenger:<span class="required"> * </span></div>
                            <div class="col-md-7 value"><span class="touchspin_5"></span><span class="no_of_passengers_required" style="color:#cf2121;"></span><input type="hidden" name="no_of_passengers" id="touchspin_5_val"></div>
                        </div>
                        <div class="row static-info touchspin_6_row">
                            <div class="col-md-5 name">No. of luggage:</div>
                            <div class="col-md-7 value"><span class="touchspin_6"></span><input type="hidden" name="luggage_count" id="touchspin_6_val"></div>
                        </div>
                        <div class="row static-info accessibles_row">
                            <div class="col-md-5 name">Accessibles:</div>
                            <div class="col-md-7 value"><span class="accessibles"></span><input type="hidden" name="accessibles" id="accessibles_val"></div>
                        </div>
                        {{-- <div class="row static-info">
                            <div class="col-md-5 name">Passenger Title:<span class="required"> * </span></div>
                            <div class="col-md-7 value"><span class="c_title"></span><span class="c_title_required" style="color:#cf2121;"></span><input type="hidden" name="c_title" id="c_title_val"></div>
                        </div> --}}
                        <div class="row static-info c_first_name_row">
                            <div class="col-md-5 name">Passenger First Name:<span class="required"> * </span></div>
                            <div class="col-md-7 value"><span class="c_title"></span> <span class="c_first_name"></span><span class="c_first_name_required" style="color:#cf2121;"></span><input type="hidden" name="c_first_name" id="c_first_name_val"></div>
                        </div>
                        <div class="row static-info c_last_name_row">
                            <div class="col-md-5 name">Passenger Last Name:<span class="required"> * </span></div>
                            <div class="col-md-7 value"><span class="c_last_name"></span><span class="c_last_name_required" style="color:#cf2121;"></span><input type="hidden" name="c_last_name" id="c_last_name_val"></div>
                        </div>
                        <div class="row static-info c_display_name_row">
                            <div class="col-md-5 name">Passenger Display Name:<span class="required"> * </span></div>
                            <div class="col-md-7 value"><span class="c_display_name"></span><span class="c_display_name_required" style="color:#cf2121;"></span><input type="hidden" name="c_display_name" id="c_display_name_val"></div>
                        </div>
                        <div class="row static-info c_mobile_row">
                            <div class="col-md-5 name">Mobile:</div>
                            <div class="col-md-7 value"><span class="dialing_code_id"></span><input type="hidden" name="dialing_code_id" id="dialing_code_id_val"> <span class="c_mobile"></span><input type="hidden" name="c_mobile" id="c_mobile_val"></div>
                        </div>
                        <div class="row static-info c_email_row">
                            <div class="col-md-5 name">Email:</div>
                            <div class="col-md-7 value"><span class="c_email"></span><input type="hidden" name="c_email" id="c_email_val"></div>
                        </div>
                        @if(isset($login_role_id) && in_array($login_role_id,[1,2,6]))
                        <div class="row static-info">
                            <div class="col-md-5 name">Payment Status</div>
                            <div class="col-md-7 value"><span class="payment_status"></span><input type="hidden" name="payment_status" id="payment_status_val"></div>
                        </div>
                        @else
                        <input type="hidden" name="payment_status" id="payment_status_val" value="0">
                        @endif
                        <div class="row static-info other_request_row">
                            <div class="col-md-5 name">Any Other Request?:</div>
                            <div class="col-md-7 value"><span class="other_request"></span><input type="hidden" name="other_request" id="other_request_val"></div>
                        </div>
                        {{-- <div class="row static-info">
                            <div class="col-md-5 name">Chauffeur Issues:</div>
                            <div class="col-md-7 value"><span class="driver_issues"></span><input type="hidden" id="driver_issues_val"></div>
                        </div> --}}
                        <div class="row static-info">
                            <div class="col-md-5 name"></div>
                            <div class="col-md-7 value"><input type="hidden" name="confirm_status" id="confirm_status_val" value="No"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                @if($btn == 'Update')
                <a href="{{ url(ADMIN.'/booking/edit/'.$bookingSel->id) }}" class="btn red"><i class="fa fa-edit"></i> Edit</a>
                @endif
                {{-- <button type="submit" name="btn_submit" id="preview_btn_submit" value="published" class="btn green">Submit</button> --}}
                <button type="button" class="btn green confirm_yes confirm_submit_button" id="confirm_yes"><i class="icon-check"></i> Submit </button>
                <button type="button" class="btn dark btn-outline" data-dismiss="modal"><i class="icon-action-undo"></i>
                    Back
                </button>
            </div>
            {{-- {!! Form::close() !!} --}}
        </div>
        <!-- /.modal-content -->
    </div>
</div>
