<div class="modal fade bs-modal-lg" id="bookingDetail_{{ $bookingInfo->id }}" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
                <h4 class="modal-title"><i class="fa fa-info-circle" style="color: #F9E491;"></i> Booking Detail </h4>
            </div>
            <div class="modal-body">
                <div class="portlet blue-hoki box">
                    <div class="portlet-body">
                        <div class="row static-info">
                            <div class="col-md-5 name">Booking ID#:</div>
                            <div class="col-md-7 value">{{ $bookingInfo->id }}</div>
                        </div><hr>
                        <div class="row static-info">
                            <div class="col-md-5 name">Partern's Booking No.:</div>
                            <div class="col-md-7 value">{{ $bookingInfo->partner_booking_no }}</div>
                        </div><hr>
                        <div class="row static-info">
                            <div class="col-md-5 name">Booking No.:</div>
                            <div class="col-md-7 value">{{ $bookingInfo->booking_no }}</div>
                        </div><hr>
                        <div class="row static-info">
                            <div class="col-md-5 name">Confirmation No.:</div>
                            <div class="col-md-7 value">{{ $bookingInfo->confirmation_no }}</div>
                        </div><hr>
                        @if(in_array($login_role_id,[1,2,6,3]) && $bookingInfo->driver_process_status_id==8 && $bookingInfo->confirm_status=='Yes' && $bookingInfo->payment_invoice_status==1)
                        <div class="row static-info">
                            <div class="col-md-5 name">Invoice No.:</div>
                            <div class="col-md-7 value">{{ $bookingInfo->invoice_no }}</div>
                        </div><hr>
                        @endif
                        @if(isset($bookingInfo->confirm_status) && !empty($bookingInfo->confirm_status))
                            <div class="row static-info">
                                <div class="col-md-5 name">Status:</div>
                                <div class="col-md-7 value"><span id="status_place_{{$bookingInfo->id}}">
                                    @if(isset($bookingInfo->confirm_status) && $bookingInfo->confirm_status=='Yes')
                                        <span class="label label-sm label-success">Confirmed</span>
                                    @elseif(isset($bookingInfo->confirm_status) && $bookingInfo->confirm_status=='Cancel')
                                        <span class="label label-sm label-warning">Cancel</span>
                                    @else
                                        <span class="label label-sm label-danger">Pending</span>
                                    @endif
                                        </span>
                                </div>
                            </div><hr>
                        @endif
                        @if(isset($login_role_id) && in_array($login_role_id,[1,2,6]))
                            @if(isset($bookingInfo->partner) && !empty($bookingInfo->partner))
                                <div class="row static-info">
                                    <div class="col-md-5 name">Partner:</div>
                                    <div class="col-md-7 value">{{$bookingInfo->partner ?? '' }}<br><b>Email : </b><i>{{$bookingInfo->partner_email ?? ''}}</i></div>
                                </div><hr>
                            @endif
                        @endif
                        @if(isset($login_role_id) && in_array($login_role_id,[1,2,6]))
                            @if(isset($bookingInfo->supplier_id) && !empty($bookingInfo->supplier_id))
                                <div class="row static-info">
                                    <div class="col-md-5 name">Supplier:</div>
                                    <div class="col-md-7 value">{{$bookingInfo->supplier ?? '' }}<br><b>Email : </b><i>{{$bookingInfo->supplier_email ?? ''}}</i></div>
                                </div><hr>
                            @endif
                        @endif
                        @if(isset($login_role_id) && in_array($login_role_id,[1,2,6]))
                            @if(isset($bookingInfo->driver_id) && !empty($bookingInfo->driver_id))
                                <div class="row static-info">
                                    <div class="col-md-5 name">Chauffeur:</div>
                                    <div class="col-md-7 value">{{$bookingInfo->driver ?? '' }}<br><b>Contact : </b><i>{{$bookingInfo->driver_phone ?? ''}}</i></div>
                                </div><hr>
                            @endif
                        @endif
                        @if(isset($bookingInfo->c_first_name) && !empty($bookingInfo->c_first_name))
                            <div class="row static-info">
                                <div class="col-md-5 name">PAX Name:</div>
                                <div class="col-md-7 value">{{$bookingInfo->c_title ?? '' }} {{$bookingInfo->c_first_name ?? '' }} {{$bookingInfo->c_last_name ?? '' }}</div>
                            </div><hr>
                        @endif
                        @if(isset($bookingInfo->c_display_name) && !empty($bookingInfo->c_display_name))
                            <div class="row static-info">
                                <div class="col-md-5 name">PAX Display Name:</div>
                                <div class="col-md-7 value">{{$bookingInfo->c_display_name ?? '' }}</div>
                            </div><hr>
                        @endif
                        @if(isset($bookingInfo->c_mobile) && !empty($bookingInfo->c_mobile))
                        <div class="row static-info">
                            <div class="col-md-5 name">PAX Contact:</div>
                            <div class="col-md-7 value">{{$bookingInfo->dialing_code ?? '' }} {{$bookingInfo->c_mobile ?? '' }}</div>
                        </div><hr>
                        @endif
                        @if(isset($bookingInfo->c_email) && !empty($bookingInfo->c_email))
                        <div class="row static-info">
                            <div class="col-md-5 name">PAX Email:</div>
                            <div class="col-md-7 value">{{ $bookingInfo->c_email ?? '' }}</div>
                        </div><hr>
                        @endif
                        @if(isset($bookingInfo->other_request) && !empty($bookingInfo->other_request))
                        <div class="row static-info">
                            <div class="col-md-5 name">PAX Any Other Reqeust:</div>
                            <div class="col-md-7 value">{{ $bookingInfo->other_request ?? '' }}</div>
                        </div><hr>
                        @endif
                        @if(isset($bookingInfo->body_style_type) && !empty($bookingInfo->body_style_type))
                        <div class="row static-info">
                            <div class="col-md-5 name">Body Style Type:</div>
                            <div class="col-md-7 value">{{ $bookingInfo->body_style_type ?? '' }}</div>
                        </div><hr>
                        @endif
                        @if(isset($bookingInfo->vehicle_type_id) && !empty($bookingInfo->vehicle_type_id))
                        <div class="row static-info">
                            <div class="col-md-5 name">Vehicle Type:</div>
                            <div class="col-md-7 value">{{ $vehicleTypeInfo->title ?? '' }}</div>
                        </div><hr>
                        @endif
                        @if(isset($bookingInfo->colour) && !empty($bookingInfo->colour))
                        <div class="row static-info">
                            <div class="col-md-5 name">Vehicle Color:</div>
                            <div class="col-md-7 value">{{ $bookingInfo->colour ?? '' }}</div>
                        </div><hr>
                        @endif
                        @if(isset($bookingInfo->vehicle_name) && !empty($bookingInfo->vehicle_name))
                        <div class="row static-info">
                            <div class="col-md-5 name">Vehicle:</div>
                            <div class="col-md-7 value">{{ $bookingInfo->vehicle_name ?? '' }}</div>
                        </div><hr>
                        @endif
                        @if(isset($bookingInfo->pick_up_date) && !empty($bookingInfo->pick_up_date))
                        <div class="row static-info">
                            <div class="col-md-5 name">Pick Up Date:</div>
                            <div class="col-md-7 value">{{ \App\Libraries\Globallibrary::dateFormat_mjy($bookingInfo->pick_up_date)}}</div>
                        </div><hr>
                        @endif
                        @if(isset($bookingInfo->pick_up_time) && !empty($bookingInfo->pick_up_time))
                        <div class="row static-info">
                            <div class="col-md-5 name">Pick Up Time:</div>
                            <div class="col-md-7 value">{{ \App\Libraries\Globallibrary::datetimeMinAMPMFormat($bookingInfo->pick_up_time)}}</div>
                        </div><hr>
                        @endif
                        @if(isset($bookingInfo->pick_up_location) && !empty($bookingInfo->pick_up_location))
                        <div class="row static-info">
                            <div class="col-md-5 name">Pick Up Location:</div>
                            <div class="col-md-7 value">{{ $bookingInfo->pick_up_location ?? '' }}</div>
                        </div><hr>
                        @endif
                        @if(isset($bookingInfo->arr_flight_no) && !empty($bookingInfo->arr_flight_no))
                        <div class="row static-info">
                            <div class="col-md-5 name">Arrivel Flight No.:</div>
                            <div class="col-md-7 value">{{ $bookingInfo->arr_flight_no ?? '' }}</div>
                        </div><hr>
                        @endif
                        @if(isset($bookingInfo->pickup_terminal) && !empty($bookingInfo->pickup_terminal) && !empty($bookingInfo->arr_flight_no))
                        <div class="row static-info">
                            <div class="col-md-5 name">Pick Up Terminal:</div>
                            <div class="col-md-7 value">{{ $bookingInfo->pickup_terminal ?? '' }}</div>
                        </div><hr>
                        @endif
                        @if(isset($bookingInfo->arr_flight_date) && !empty($bookingInfo->arr_flight_date) && !empty($bookingInfo->arr_flight_no))
                        <div class="row static-info">
                            <div class="col-md-5 name">Arrivel Flight Date.:</div>
                            <div class="col-md-7 value">
                                @if($bookingInfo->arr_flight_date != '0000-00-00')
                                {{ $bookingInfo->arr_flight_date ?? '' }}
                                @else
                                -
                                @endif
                            </div>
                        </div><hr>
                        @endif
                        @if(isset($bookingInfo->arr_flight_time) && !empty($bookingInfo->arr_flight_time) && !empty($bookingInfo->arr_flight_no))
                        <div class="row static-info">
                            <div class="col-md-5 name">Arrivel Flight Time.:</div>
                            <div class="col-md-7 value">
                                @if($bookingInfo->arr_flight_date != '0000-00-00')
                                {{ $bookingInfo->arr_flight_time ?? '' }}
                                @else
                                -
                                @endif
                            </div>
                        </div><hr>
                        @endif
                        @if(isset($bookingInfo->additional_stop) && !empty($bookingInfo->additional_stop))
                        <div class="row static-info">
                            <div class="col-md-5 name">Additional Stop:</div>
                            <div class="col-md-7 value">{{isset($bookingInfo->additional_stop) && $bookingInfo->additional_stop=='Yes'?$bookingInfo->additional_stop:'No'}}</div>
                        </div><hr>
                        @endif

                        @if(isset($bookingInfo->additional_stop_location_main) && !empty($bookingInfo->additional_stop_location_main))
                        <div class="row static-info">
                            <div class="col-md-5 name">Additional Stop Location:</div>
                            <div class="col-md-7 value">{{ $bookingInfo->additional_stop_location_main ?? '' }}</div>
                        </div><hr>
                        @endif

                        @if(isset($additionalLocationList) && !empty($additionalLocationList) && count($additionalLocationList)>0)
                            @foreach ($additionalLocationList as $adloc)
                            <div class="row static-info">
                                <div class="col-md-5 name">Additional Stop  Location</div>
                                <div class="col-md-7 value">{{ $adloc->additional_stop_location ?? '' }}</div>
                            </div><hr>
                            @endforeach
                        @endif

                        @if(isset($bookingInfo->drop_off_location) && !empty($bookingInfo->drop_off_location))
                        <div class="row static-info">
                            <div class="col-md-5 name">Drop Off Location:</div>
                            <div class="col-md-7 value">{{ $bookingInfo->drop_off_location ?? '' }}</div>
                        </div><hr>
                        @endif
                        @if(isset($bookingInfo->dep_flight_no) && !empty($bookingInfo->dep_flight_no))
                        <div class="row static-info">
                            <div class="col-md-5 name">Departure Flight No.:</div>
                            <div class="col-md-7 value">{{ $bookingInfo->dep_flight_no ?? '' }}</div>
                        </div><hr>
                        @endif
                        @if(isset($bookingInfo->drop_off_terminal) && !empty($bookingInfo->drop_off_terminal) && !empty($bookingInfo->dep_flight_no))
                        <div class="row static-info">
                            <div class="col-md-5 name">Drop Off Terminal:</div>
                            <div class="col-md-7 value">{{ $bookingInfo->drop_off_terminal ?? '' }}</div>
                        </div><hr>
                        @endif
                        @if(isset($bookingInfo->dep_flight_date) && !empty($bookingInfo->dep_flight_date) && !empty($bookingInfo->dep_flight_no))
                        <div class="row static-info">
                            <div class="col-md-5 name">Departure Flight Date:</div>
                            <div class="col-md-7 value">
                                @if($bookingInfo->dep_flight_date != '0000-00-00')
                                {{ $bookingInfo->dep_flight_date ?? '' }}
                                @else
                                -
                                @endif
                            </div>
                        </div><hr>
                        @endif
                        @if(isset($bookingInfo->dep_flight_time) && !empty($bookingInfo->dep_flight_time) && !empty($bookingInfo->dep_flight_no))
                        <div class="row static-info">
                            <div class="col-md-5 name">Departure Flight Time:</div>
                            <div class="col-md-7 value">
                                @if($bookingInfo->dep_flight_date != '0000-00-00')
                                {{ $bookingInfo->dep_flight_time ?? '' }}
                                @else
                                -
                                @endif
                            </div>
                        </div><hr>
                        @endif
                        @if(isset($bookingInfo->no_of_passengers) && !empty($bookingInfo->no_of_passengers))
                        <div class="row static-info">
                            <div class="col-md-5 name">No. of Passenger:</div>
                            <div class="col-md-7 value">{{ $bookingInfo->no_of_passengers ?? '' }}</div>
                        </div><hr>
                        @endif
                        @if(isset($bookingInfo->luggage_count) && !empty($bookingInfo->luggage_count))
                        <div class="row static-info">
                            <div class="col-md-5 name">No. of Luggage:</div>
                            <div class="col-md-7 value">{{ $bookingInfo->luggage_count ?? '' }}</div>
                        </div><hr>
                        @endif
                        @if(isset($bookingInfo->accessibles) && !empty($bookingInfo->accessibles))
                        <div class="row static-info">
                            <div class="col-md-5 name">Accessibles:</div>
                            <div class="col-md-7 value">{{ $bookingInfo->accessibles ?? '' }}</div>
                        </div><hr>
                        @endif
                        @if(isset($bookingInfo->requested_date) && !empty($bookingInfo->requested_date))
                        <div class="row static-info">
                            <div class="col-md-5 name">Booking Request Date:</div>
                            <div class="col-md-7 value">{{ \App\Libraries\Globallibrary::dateFormat_jsfy_d_smallAMPMs_Format($bookingInfo->requested_date)}}</div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn dark btn-outline" data-dismiss="modal"><i class="icon-close"></i>
                    Cancel
                </button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
</div>
