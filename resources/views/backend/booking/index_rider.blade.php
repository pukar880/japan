<?php
use App\Models\Booking;
$bookingObj = new Booking();

use App\Models\Vehicle_type;
$vehicleTypeObj = new Vehicle_type();
?>
@extends('backend.template.main_template')
@section('site_title')<title>{{ $title ?? config('app.name') }}</title>@endsection
@section('css')
<link rel="stylesheet" href="{{url(RESOURCES_GLOBAL_ASSETS.'/css/jquery.fancybox.min.css')}}" rel="stylesheet" type="text/css"/>
<script src="{{url(RESOURCES_GLOBAL_ASSETS.'/js/jquery.fancybox.min.js')}}" type="text/javascript"></script>
<script src="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/ckeditor/ckeditor.js')}}" type="text/javascript"></script>
@endsection
@section('content')

        {{--<h3 class="page-title">--}}
            {{--Dashboard--}}
            {{--<small>dashboard & statistics</small>--}}
        {{--</h3>--}}



        <div class="col-md-12 col-sm-12">
            <div class="portlet light bordered">
                <div class="portlet-title tabbable-line">
                    <div class="caption">
                        <i class="icon-bubbles font-yellow"></i>
                        <span class="caption-subject font-yellow bold uppercase">Passenger Pickup</span>
                    </div>
                    <ul class="nav nav-tabs">
                    <li class="active">
                    <a href="#portlet_comments_1" data-toggle="tab"> Pickup </a>
                    </li>
                    </ul>
                </div>
                <div class="portlet-body">
                    <div class="tab-content">
                        <div class="tab-pane active" id="portlet_comments_1">
                            <!-- BEGIN: Comments -->
                            <div class="mt-comments">
                                @if(isset($booking) && !empty($booking) && count($booking)>0)
                                    @foreach($booking as $key=>$val)
                                    <?php
                                    if(in_array($login_role_id,[1,2,6]) && $val->confirm_status == 'Yes' && $val->driver_process_status_id != 8){
                                        $driver_process_status_check = '';
                                    }
                                    elseif (in_array($login_role_id,[4]) && $val->confirm_status == 'Yes' && $val->pick_up_date_time >= $previous_date && $val->driver_process_status_id >= 2 && $val->driver_process_status_id != 8) {
                                        $driver_process_status_check = '';
                                    }
                                    elseif (in_array($login_role_id,[5]) && $val->confirm_status == 'Yes' && $val->driver_process_status_id == 1) {
                                        $driver_process_status_check = '';
                                    }
                                    elseif (in_array($login_role_id,[1,2,6,3,4,5]) && $val->confirm_status == 'Yes' && $val->pick_up_date_time >= $previous_date && $val->driver_process_status_id == 8) {
                                        $driver_process_status_check = 'disabled=""';
                                    }
                                    else{
                                    $driver_process_status_check = 'disabled=""';
                                    }


                                    if(in_array($login_role_id,[1,2,6]) && $val->confirm_status == 'Yes' && $val->pick_up_date_time >= $previous_date && $val->driver_id !='' && $val->driver_id !=null && $val->driver_process_status_id != 8){
                                        $driver_process_status_check_driver = '';
                                    }
                                    elseif (in_array($login_role_id,[4]) && $val->confirm_status == 'Yes' && $val->pick_up_date_time >= $previous_date && $val->driver_id !='' && $val->driver_id !=null && $val->driver_process_status_id >= 2 && $val->driver_process_status_id != 8) {
                                        $driver_process_status_check_driver = '';
                                    }
                                    elseif (in_array($login_role_id,[5]) && $val->confirm_status == 'Yes' && $val->pick_up_date_time >= $previous_date && $val->driver_id !='' && $val->driver_id !=null && $val->driver_process_status_id == 1) {
                                        $driver_process_status_check_driver = '';
                                    }
                                    elseif (in_array($login_role_id,[1,2,6,3,4,5]) && $val->confirm_status == 'Yes' && $val->pick_up_date_time >= $previous_date && $val->driver_process_status_id == 8) {
                                        $driver_process_status_check_driver = 'disabled=""';
                                    }
                                    else{
                                        $driver_process_status_check_driver = 'disabled=""';
                                    }

                                    if(in_array($login_role_id,[1,2,6]) && $val->driver_process_status_id ==1){
                                        $confirm_status_check = '';
                                    }else{
                                        $confirm_status_check = 'disabled=""';
                                    }

                                    if(in_array($login_role_id,[1,2,6,5]) && $val->confirm_status == 'Yes' && isset($val->supplier_id) && !empty($val->supplier_id) && $val->driver_process_status_id == 1){
                                        $driver_select_check = '';
                                    }else{
                                        $driver_select_check = 'disabled=""';
                                    }

                                    $datetimeDiff = \App\Libraries\Globallibrary::date_diff_time($val->pick_up_date_time);
                                    if(in_array($login_role_id,[1,2]) && $val->pick_up_date_time >= $previous_date && $val->confirm_status == 'Yes' && $val->driver_id !='' && $val->driver_id !=null && in_array($val->driver_process_status_id,[1,2]))
                                    {
                                        $dispatch_time_status_check = '';
                                        $datetimeDiffText = $datetimeDiff.' hour left';
                                    }                                                                        
                                    elseif(in_array($login_role_id,[4]) && $val->pick_up_date_time >= $previous_date && $val->confirm_status == 'Yes' && $val->driver_id !='' && $val->driver_id !=null && !in_array($val->driver_process_status_id,[1,8]))
                                    {
                                        $dispatch_time_status_check = '';
                                    }
                                    elseif(in_array($login_role_id,[5]) && $val->pick_up_date_time >= $previous_date && $val->confirm_status == 'Yes' && $val->driver_id !='' && $val->driver_id !=null && in_array($val->driver_process_status_id,[1,2]))
                                    {
                                        $dispatch_time_status_check = '';
                                    }
                                    else{
                                        $dispatch_time_status_check = 'disabled=""';
                                        $datetimeDiffText = $datetimeDiff.' Expired';
                                    }

                                    if ($val->confirm_status == 'No' && $val->pick_up_date_time < date('Y-m-d H:i:s')) {
                                        $driver_process_status_check = 'disabled=""';
                                        $driver_process_status_check_driver = 'disabled=""';
                                        $driver_select_check = 'disabled=""';
                                        $dispatch_time_status_check = 'disabled=""';
                                    }
                                    if($val->confirm_status == 'Yes' && $val->pick_up_date_time < $previous_date && $val->driver_process_status_id != 8){
                                         $driver_process_status_check = 'disabled=""';
                                         $driver_process_status_check_driver = 'disabled=""';
                                         $driver_select_check = 'disabled=""';
                                         $dispatch_time_status_check = 'disabled=""';
                                    }

                                        $driver_process_status = \App\Libraries\Globallibrary::driverProcessStatusGreaterList($val->driver_process_status_id);
                                        $driverLocationTrackList = \App\Libraries\Globallibrary::driverLocationTrackList($val->id);
                                        $bookingInfo = $bookingObj->bookingDetail($val->id);
                                        $vehicleTypeInfo = $vehicleTypeObj->vehicle_typeSel($val->vehicle_type_id);
                                        $suppliers = \App\Libraries\Globallibrary::vehicleTypeRelatedSupplierList(5,$val->vehicle_type_id);
                                        $driverMessageInfo = \App\Libraries\Globallibrary::driverMessageList($val->id);


                                        $additionalLocationList = \App\Libraries\Globallibrary::additionalLocationList($val->id);
                                        $bookingSel = $bookingInfo;
                                        $partner_info = \App\Libraries\Globallibrary::getUserSel($bookingSel->partner_id);
                                    ?>

                                        <div class="note note-success">
                                            <h3>{{ \App\Libraries\Globallibrary::dateFormat_mjy($val->pick_up_date) }} {{ \App\Libraries\Globallibrary::datetimeMinAMPMFormat($val->pick_up_time)}}</h3>
                                        </div>

                                        <div class="mt-comment">
                                            <div class="mt-comment-body">
                                                <div class="mt-comment-info">
                                                    <span class="mt-comment-author">ID# : {{ $val->id ?? '' }}</span>
                                                    <span class="mt-comment-date"><span class="mt-comment-author">Rquested Date : </span>&nbsp;{{ \App\Libraries\Globallibrary::dateFormat_mjy($val->requested_date) }}</span>
                                                </div>
                                                <div class="mt-comment-info">
                                                    <span class="mt-comment-author">&nbsp;</span>
                                                    <span class="mt-comment-date"><span class="mt-comment-author">Pickup Date : </span>&nbsp;{{ \App\Libraries\Globallibrary::dateFormat_mjy($val->pick_up_date) }} {{ \App\Libraries\Globallibrary::datetimeMinAMPMFormat($val->pick_up_time)}}</span>
                                                </div>

                                                <div class="mt-comment-info">
                                                    <span class="mt-comment-author">Passenger : </span>&nbsp;{{ $val->c_first_name ?? '' }} {{ $val->c_last_name ?? '' }}
                                                </div>
                                                <div class="mt-comment-info">
                                                    <span class="mt-comment-author">Mobile : </span>&nbsp;({{$val->dialing_code ?? '' }}){{$val->c_mobile ?? '' }}
                                                </div>
                                                <div class="mt-comment-info">
                                                    <span class="mt-comment-author">Vehicle : </span>&nbsp;{{ $val->vehicle_type ?? '' }}
                                                    {{-- - {{ $val->vehicle_type_id ?? '' }} --}}
                                                </div>
                                                {{-- <div class="mt-comment-info">
                                                    <span class="mt-comment-author">Vehicle : </span>&nbsp;{{ $val->vehicle_name ?? '' }}
                                                </div> --}}

                                                <div class="clearfix margin-top-10">
                                                    <span class="label label-danger"> Itinerary! </span>
                                                </div><br>

                                                <div class="mt-comment-info">
                                                    <span class="mt-comment-author">Pickup : </span>&nbsp;{{$val->pick_up_location ?? '' }}
                                                </div>
                                                @if(isset($val->additional_stop) && $val->additional_stop == 'Yes')
                                                <div class="mt-comment-info">
                                                    <span class="mt-comment-author">Additional Stop : </span>&nbsp;{{$val->additional_stop_location_main ?? '' }}
                                                </div>
                                                @endif

                                                <div class="mt-comment-info">
                                                    <span class="mt-comment-author">Drop Off : </span>&nbsp;{{$val->drop_off_location ?? '' }}
                                                </div>

                                            <?php /* ?>
                                                <div class="clearfix margin-top-10">
                                                    <span class="label label-primary"> Chauffeur Info! </span>
                                                </div><br>
                                                @if(isset($val->driver_id) && !empty($val->driver_id))
                                                    <div class="mt-comment-info">
                                                        <span class="mt-comment-author">Chauffeur Name : </span>
                                                        @if(isset($login_role_id) && in_array($login_role_id,[1,2,6]))
                                                        <a href="{{ url(ADMIN.'/user/viewdetail/'.\App\Libraries\Globallibrary::encode($val->driver_id)) }}">&nbsp;{{$val->driver ?? '' }}</a>
                                                        @else
                                                        &nbsp;{{$val->driver ?? '' }}
                                                        @endif
                                                    </div>
                                                    <div class="mt-comment-info">
                                                        <span class="mt-comment-author">Chauffeur Contact : </span> <i>&nbsp;{{$val->driver_phone ?? ''}}</i>
                                                    </div>
                                                    <div class="mt-comment-info">
                                                        <span class="mt-comment-author">Chauffeur Email : </span> <i>&nbsp;{{$val->driver_email ?? ''}}</i>
                                                    </div>
                                                    @if(isset($driverMessageInfo) && !empty($driverMessageInfo) && count($driverMessageInfo)>0)
                                                    <div class="mt-comment-info">
                                                        <span class="mt-comment-author">Chauffeur Message : </span> <i><a href="#driverMessageList_{{ $val->id }}" data-ids="{{ $val->id }}" data-toggle="modal"> Click Here to Display Chauffeur Message</a></i>
                                                    </div>
                                                    @endif
                                                @endif


                                                @if(isset($login_role_id) && in_array($login_role_id,[1,2,6,3,5]))
                                                    @if(isset($driverLocationTrackList) && !empty($driverLocationTrackList) && count($driverLocationTrackList)>0)
                                                        <div class="mt-comment-info">
                                                            <span class="mt-comment-author">Chauffeur Location : </span>
                                                            <a href="{{ url(ADMIN.'/booking/location/'.$val->id) }}" target="_blank">&nbsp;Click Here</a>
                                                        </div>
                                                    @endif
                                                @endif
                                                <?php */ ?>

                                                <hr>
                                                <div class="row">
                                                    @if(isset($driver_process_status_all) && !empty($driver_process_status_all))
                                                            @foreach($driver_process_status_all as $kps=>$kpsv)
                                                                <?php
                                                                $current_active_id = 0;
                                                                if(isset($val->driver_process_status_id) && $val->driver_process_status_id==$kpsv->id){
                                                                    $current_status = 'pulsate-regular';
                                                                    $current_active_id = $val->driver_process_status_id;
                                                                }else {
                                                                    $current_status = '';
                                                                }
                                                                $link_active_id = $val->driver_process_status_id + 1;
                                                                if($link_active_id==$kpsv->id){
                                                                    $current_link_active = 'active';
                                                                }else {
                                                                    $current_link_active = 'inactive';
                                                                }


                                                                if(isset($val->driver_process_status_id) && $val->driver_process_status_id>=$kpsv->id){
                                                                    $color = 'yellow';
                                                                }else{
                                                                    $color = 'blue';
                                                                }
                                                                if($kpsv->id == 1){
                                                                    $col_lg = 3;
                                                                }
                                                                elseif ($kpsv->id == 2){
                                                                    $col_lg = 2;
                                                                }
                                                                elseif ($kpsv->id == 3){
                                                                    $col_lg = 2;
                                                                }
                                                                elseif ($kpsv->id == 4){
                                                                    $col_lg = 2;
                                                                }
                                                                elseif ($kpsv->id == 5){
                                                                    $col_lg = 2;
                                                                }
                                                                elseif ($kpsv->id == 6){
                                                                    $col_lg = 2;
                                                                }
                                                                elseif ($kpsv->id == 7){
                                                                    $col_lg = 3;
                                                                }
                                                                elseif ($kpsv->id == 8){
                                                                    $col_lg = 2;
                                                                }else{
                                                                    $col_lg = 3;
                                                                }
                                                                ?>
                                                            <div class="col-lg-{{$col_lg}} col-md-3 col-sm-6 col-xs-12">
                                                                <div class="dashboard-stat {{$color}} " id="{{ $current_status }}">
                                                                    @if($current_link_active == 'active')
                                                                    <a class="more" href="javascript:void(0);" onclick="return driver_status_change({{ $val->driver_id }},{{ $val->id }},{{ $link_active_id }});">{{$kpsv->title ?? ''}}
                                                                        <i class="m-icon-swapright m-icon-white"></i>
                                                                    </a>
                                                                    @else
                                                                    <a class="more" href="javascript:void(0);">{{$kpsv->title ?? ''}}
                                                                        <i class="m-icon-swapright m-icon-white"></i>
                                                                    </a>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    @endif
                                                </div>
                                                <hr>
                                                <?php /* ?>
                                                <div class="row">
                                                    <div class="col-md-4 col-sm-4">
                                                        <div class="mt-comment-info">
                                                            <span class="mt-comment-author">Change Status</span>
                                                        </div>
                                                        {!! Form::open(['url'=>ADMIN.'/booking/admin_confirm_update/'.$val->id,'class'=>'form-horizontal','id'=>'booking_list','method'=>'post']) !!}
                                                        <select class="form-control select2me" name="confirm_status" {{$confirm_status_check}} id="confirm_status_booking_{{ $val->id }}">
                                                            <option value="">Select One</option>
                                                            <option value="Yes"
                                                                    @if(isset($val->confirm_status) && $val->confirm_status=='Yes') selected @endif>
                                                                Confirmed
                                                            </option>
                                                            <option value="No"
                                                                    @if(isset($val->confirm_status) && $val->confirm_status=='No') selected @endif>
                                                                Pending
                                                            </option>
                                                            <option value="Cancel"
                                                                    @if(isset($val->confirm_status) && $val->confirm_status=='Cancel') selected @endif>
                                                                Cancel
                                                            </option>
                                                        </select>
                                                        <button type="submit" class="btn green" {{$confirm_status_check}}>Submit</button>
                                                        {!! Form::close() !!}
                                                    </div>
                                                    @if(isset($login_role_id) && in_array($login_role_id,[1,2,6]))
                                                        <div class="col-md-4 col-sm-4">
                                                            {!! Form::open(['url'=>ADMIN.'/booking/admin_assign_to_supplier_update/'.$val->id,'class'=>'form-horizontal','id'=>'suppplier_list','method'=>'post']) !!}
                                                            <div class="mt-comment-info">
                                                                <span class="mt-comment-author">Supplier</span>
                                                            </div>
                                                            <select name="supplier_id" id="supplier_check_id_{{ $val->id }}" class="form-control select2me" {{$confirm_status_check}} {{ $driver_process_status_check }}>
                                                                @if(isset($suppliers) && !empty($suppliers))
                                                                    <optgroup label="Supplier">
                                                                        <option value="">Select One</option>
                                                                        @foreach($suppliers as $ks=>$s)
                                                                            <option value="{{$s->id}}" @if(isset($val->supplier_id) && $val->supplier_id==$s->id) selected @endif>{{$s->name ?? ''}}({{ $s->email ?? '' }})</option>
                                                                        @endforeach
                                                                    </optgroup>
                                                                @endif
                                                            </select>
                                                            <button type="submit" class="btn green" {{$confirm_status_check}} {{ $driver_process_status_check }}>Submit</button>
                                                            {!! Form::close() !!}
                                                        </div>
                                                    @else
                                                        <input type="hidden" name="supplie_id" id="supplier_check_id_{{ $val->id }}" value="{{ $val->supplier_id ?? 0 }}">
                                                    @endif

                                                    @if(isset($login_role_id) && in_array($login_role_id,[1,2,6,5]))
                                                        <div class="col-md-4 col-sm-4">
                                                            {!! Form::open(['url'=>ADMIN.'/booking/'.$assign_to_driver_update_action.'/'.$val->id,'class'=>'form-horizontal','id'=>'driver_list','method'=>'post']) !!}
                                                            <div class="mt-comment-info">
                                                                <span class="mt-comment-author">Chauffeur</span>
                                                            </div>
                                                            <input type="hidden" name="supplier_id" id="supplier_id" value="{{ $val->supplier_id ?? 0 }}">
                                                            <select name="driver_id" id="driver_check_id_{{ $val->id }}" class="form-control select2me" {{$driver_select_check}}>
                                                                @if(isset($drivers) && !empty($drivers))
                                                                    <optgroup label="Chauffeur">
                                                                        <option value="">Select One</option>
                                                                        @foreach($drivers as $kd=>$d)
                                                                        <option value="{{$d->id}}" @if(isset($val->driver_id) && $val->driver_id==$d->id) selected @endif>{{$d->name ?? ''}}({{ $d->email ?? '' }})</option>
                                                                    @endforeach
                                                                    </optgroup>
                                                                @endif
                                                            </select>
                                                            <button type="submit" class="btn green" {{$driver_select_check}}>Submit</button>
                                                            {!! Form::close() !!}
                                                        </div>
                                                    @else
                                                        <input type="hidden" name="driver_id" id="driver_check_id_{{ $val->id }}" value="{{ $val->driver_id ?? 0 }}">
                                                    @endif
                                                </div>
                                                <?php */ ?>


                                                <div class="row">
                                                    {!! Form::open(['url'=>ADMIN.'/booking/driver_status_update_booking/booking_auto/'.$val->id,'class'=>'form-horizontal','id'=>'booking_auto','method'=>'post']) !!}
                                                    <div class="col-md-4 col-sm-4">
                                                        <div class="mt-comment-info">
                                                            <span class="mt-comment-author">Chauffeur Status</span>
                                                        </div>
                                                        <select name="driver_process_status_id" id="driver_process_status_id_{{ $val->id }}" class="form-control select2me" {{$dispatch_time_status_check }}>
                                                            @if(isset($driver_process_status) && !empty($driver_process_status))
                                                                <optgroup label="Status">
                                                                    <option value="">Select One</option>
                                                                    @foreach($driver_process_status as $ks=>$dps)
                                                                        <option value="{{$dps->id}}" @if(isset($val->driver_process_status_id) && $val->driver_process_status_id==$dps->id) selected @endif>{{$dps->title ?? ''}}</option>
                                                                    @endforeach
                                                                </optgroup>
                                                            @endif
                                                        </select>
                                                    </div>

                                                    @if(isset($login_role_id) && in_array($login_role_id,[4]))
                                                    <div class="col-md-4 col-sm-4">
                                                        <div class="mt-comment-info">
                                                            <span class="mt-comment-author">Chauffeur Message</span>
                                                        </div>
                                                        <input type="text" name="message" id="message" data-required="1" class="form-control" placeholder="Enter Chauffeur Message" value="" {{$dispatch_time_status_check }} />
                                                    </div>
                                                    @endif
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-4 col-sm-4">
                                                        <button type="submit" class="btn green" {{$dispatch_time_status_check }}>Submit</button>
                                                    </div>
                                                </div>
                                                    {!! Form::close() !!}


                                            </div>
                                        </div>
                                        <hr>

                                        <?php /* ?>
                                        <div class="clearfix margin-top-10">
                                            <span class="label label-success"> Help! </span><hr>
                                            <div class="row">
                                                @if(isset($driver_process_status_all) && !empty($driver_process_status_all))
                                                        @foreach($driver_process_status_all as $kps=>$kpsv)
                                                            <?php
                                                            if(5==$kpsv->id){
                                                                $current_status = 'pulsate-regular';
                                                            }else {
                                                                $current_status = '';
                                                            }

                                                            if(5 >=$kpsv->id){
                                                                $color = 'yellow';
                                                            }else{
                                                                $color = 'blue';
                                                            }
                                                            if($kpsv->id == 1){
                                                                $col_lg = 3;
                                                            }
                                                            elseif ($kpsv->id == 2){
                                                                $col_lg = 2;
                                                            }
                                                            elseif ($kpsv->id == 3){
                                                                $col_lg = 2;
                                                            }
                                                            elseif ($kpsv->id == 4){
                                                                $col_lg = 2;
                                                            }
                                                            elseif ($kpsv->id == 5){
                                                                $col_lg = 2;
                                                            }
                                                            elseif ($kpsv->id == 6){
                                                                $col_lg = 2;
                                                            }
                                                            elseif ($kpsv->id == 7){
                                                                $col_lg = 3;
                                                            }
                                                            elseif ($kpsv->id == 8){
                                                                $col_lg = 2;
                                                            }else{
                                                                $col_lg = 3;
                                                            }
                                                            ?>
                                                        <div class="col-lg-{{$col_lg}} col-md-3 col-sm-6 col-xs-12">
                                                            <div class="dashboard-stat {{$color}} {{ $current_status }}" id="">
                                                                <a class="more" href="javascript:void(0);">{{$kpsv->title ?? ''}}
                                                                    <i class="m-icon-swapright m-icon-white"></i>
                                                                </a>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                @endif
                                            </div>
                                            <span style="padding-left: 5px;"> Each of the drop down shown above represent a Chauffeur Status. As the Chauffeur Status Progresses Choose and Submit each panel to update the staus. The background will change to yellow and pulsate to reflect the current status. In the sample above the "PAX MET" is at the current status, but the Client is not yet on "PAX ON BOARD".</span>
                                        </div><br>
                                        <?php */ ?>

                                        <script>

                                            $( document ).ready(function() {
                                                var supplier_id = $("#supplier_check_id_{{ $val->id }}").val();
                                                var driver_id = $("#driver_check_id_{{ $val->id }}").val();
                                                $.ajax({
                                                    type: "POST",
                                                    url: js_base_url + "/booking/show_driver_list",
                                                    headers: {
                                                        'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
                                                    },
                                                    data: {'supplier_id': supplier_id},
                                                    success: function (response) {
                                                        if (Object.keys(response).length === 0) {
                                                            $('#driver_check_id_{{ $val->id }}').append('<option value="">No Chauffeur Available</option>');
                                                        }
                                                        else {
                                                            $('#driver_check_id_{{ $val->id }}').html('');
                                                            $('#driver_check_id_{{ $val->id }}').append('<option value="">-Select Chauffeur-</option>');
                                                            $.each(JSON.parse(response), function (key, val) {
                                                                if (val.id == driver_id) {
                                                                    var select_item = 'selected';
                                                                } else {
                                                                    var select_item = '';
                                                                }
                                                                // $('#driver_check_id_{{ $val->id }}').append('<option value="' + val.id + '" ' + select_item + ' >' + val.id + ' - ' + val.name + ' - '+driver_id + '</option>');
                                                                $('#driver_check_id_{{ $val->id }}').append('<option value="' + val.id + '" ' + select_item + ' >' + val.name + '</option>');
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
                                                    $("#supplier_check_id_{{ $val->id }}_{{ $val->id }}").val(supplier_id);
                                                    $('#ajax_supplier_check_id_booking_email_preview_modal_{{ $val->id }}').modal('show');
                                                }
                                            });

                                            $("#supplier_check_id_{{ $val->id }}").change(function(){
                                                var supplier_id = $("#supplier_check_id_{{ $val->id }}").val();
                                                var driver_id = $("#driver_check_id_{{ $val->id }}").val();
                                                $.ajax({
                                                    type: "POST",
                                                    url: js_base_url + "/booking/show_driver_list",
                                                    headers: {
                                                        'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
                                                    },
                                                    data: {'supplier_id': supplier_id},

                                                    success: function (response) {
                                                        if (Object.keys(response).length === 0) {
                                                            $('#driver_check_id_{{ $val->id }}').append('<option value="">No Chauffeur Available</option>');
                                                        }
                                                        else {
                                                            $('#driver_check_id_{{ $val->id }}').html('');
                                                            $('#driver_check_id_{{ $val->id }}').append('<option value="">-Select Chauffeur-</option>');
                                                            $.each(JSON.parse(response), function (key, val) {
                                                                if (val.id == driver_id) {
                                                                    var select_item = 'selected';
                                                                } else {
                                                                    var select_item = '';
                                                                }
                                                                // $('#driver_check_id_{{ $val->id }}').append('<option value="' + val.id + '" ' + select_item + ' >' + val.id + ' - ' + val.name + ' - '+driver_id + '</option>');
                                                                $('#driver_check_id_{{ $val->id }}').append('<option value="' + val.id + '" ' + select_item + ' >' + val.name + '</option>');
                                                            })
                                                        }
                                                    }
                                                });
                                            });

                                            $("#driver_process_status_test_id_{{ $val->id }}").change(function(){
                                                var ids = {{ $val->id }};
                                                var driver_process_status_ids = $("#driver_process_status_id_{{ $val->id }}").val();
                                                // alert(ids);
                                                // alert(driver_process_status_ids);
                                                if(driver_process_status_ids == 7){
                                                    $("#ids").val(ids);
                                                    $("#driver_process_status_ids").val(driver_process_status_ids);
                                                    $('#additionalStopModal').modal('show');
                                                }
                                            });

                                            $("#confirm_status_booking_{{ $val->id }}").change(function(){
                                                var confirm_status_booking = $("#confirm_status_booking_{{ $val->id }}").val();
                                                if(confirm_status_booking == 'Yes'){
                                                    $('#ajax_confirm_status_booking_email_preview_modal_{{ $val->id }}').modal('show');
                                                }else if(confirm_status_booking == 'Cancel'){
                                                    $('#ajax_cancel_status_booking_email_preview_modal_{{ $val->id }}').modal('show');
                                                }else{
                                                }
                                            });
                                        </script>
                                        @if(in_array($login_role_id,[1,2,6,3,4,5]))
                                        @include('backend.booking.ajax_booking_driver_message_list_modal')
                                        @endif
                                        {{-- @include('backend.booking.ajax_confirm_status_booking_email_preview_modal')
                                        @include('backend.booking.ajax_cancel_status_booking_email_preview_modal')
                                        @include('backend.booking.ajax_supplier_choose_booking_email_preview_modal') --}}
                                    @endforeach
                                    @else
                                    <p>Nothing Booking Request Yet!</p>
                                @endif
                                {{-- {{ $booking->appends(Request::all())->render() }} --}}
                            </div>
                            <!-- END: Comments -->
                        </div>
                    </div>
                </div>
            </div>
        </div>

    <div class="clearfix"></div>
{{--    {{ my_base_url() }}--}}

@include('backend.booking.ajax_additional_stop_modal')
@endsection
@section('script')
<script>
    function driver_status_change(driver_id,booking_id,driver_process_status_id){
        $.ajax({
                type: "POST",
                url: js_base_url+"/booking/driver_status_update_by_driver",
                headers: {
                    'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
                },
                data: "driver_id=" + driver_id + "&driver_process_status_id=" + driver_process_status_id + "&booking_id=" + booking_id,
                success: function (response) {
                    toastr.success('Change Status Successfully.', '', positionsClass);                    
                    location.reload();
                }
            });
    }
</script>
@endsection
