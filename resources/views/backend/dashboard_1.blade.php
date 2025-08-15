@extends('backend.template.main_template')
@section('site_title')<title>{{ $title ?? config('app.name') }}</title>@endsection
@section('css')
@endsection
@section('content')

        {{--<h3 class="page-title">--}}
            {{--Dashboard--}}
            {{--<small>dashboard & statistics</small>--}}
        {{--</h3>--}}


        <div class="col-md-6 col-sm-6">
            <div class="portlet light bordered">
                <div class="portlet-title tabbable-line">
                    <div class="caption">
                        <i class="icon-bubbles font-yellow"></i>
                        <span class="caption-subject font-yellow bold uppercase">Today's Passenger Pickup</span>
                    </div>
                    <ul class="nav nav-tabs">
                    <li class="active">
                    <a href="#portlet_comments_1" data-toggle="tab"> Today </a>
                    </li>
                    </ul>
                </div>
                <div class="portlet-body">
                    <div class="tab-content">
                        <div class="tab-pane active" id="portlet_comments_1">
                            <!-- BEGIN: Comments -->
                            <div class="mt-comments">
                                @if(isset($booking) && !empty($booking) && count($booking))
                                    @foreach($booking as $key=>$val)
                                    <?php
                                    if(in_array($login_role_id,[1,2,6]) && $val->confirm_status == 'Yes' && $val->pick_up_date == date('Y-m-d') && $val->driver_process_status_id != 8){
                                        $driver_process_status_check = '';
                                    }
                                    elseif (in_array($login_role_id,[4]) && $val->confirm_status == 'Yes' && $val->pick_up_date == date('Y-m-d') && $val->driver_process_status_id >= 2) {
                                        $driver_process_status_check = '';
                                    }
                                    elseif (in_array($login_role_id,[5]) && $val->confirm_status == 'Yes' && $val->pick_up_date == date('Y-m-d') && $val->driver_process_status_id == 1) {
                                        $driver_process_status_check = '';
                                    }
                                    else{
                                    $driver_process_status_check = 'disabled=""';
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

                                        $driver_process_status = \App\Libraries\Globallibrary::driverProcessStatusGreaterList($val->driver_process_status_id);
                                    ?>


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
                                                    <span class="mt-comment-author">Pax Name : </span> {{ $val->c_first_name ?? '' }} {{ $val->c_last_name ?? '' }}
                                                </div>
                                                <div class="mt-comment-info">
                                                    <span class="mt-comment-author">Mobile : </span> ({{$val->dialing_code ?? '' }}){{$val->c_mobile ?? '' }}
                                                </div>
                                                <div class="mt-comment-info">
                                                    <span class="mt-comment-author">Pickup Location : </span> {{$val->pick_up_location ?? '' }}
                                                </div>
                                                <div class="mt-comment-info">
                                                    <span class="mt-comment-author">Drop Off Location : </span> {{$val->drop_off_location ?? '' }}
                                                </div>
                                                <div class="mt-comment-info">
                                                    <span class="mt-comment-author">Driver Name : </span>
                                                    @if(isset($login_role_id) && in_array($login_role_id,[1,2,6]))
                                                    <a href="{{ url(ADMIN.'/user/viewdetail/'.\App\Libraries\Globallibrary::encode($val->driver_id)) }}">{{$val->driver ?? '' }}</a>
                                                    @else
                                                    {{$val->driver ?? '' }}
                                                    @endif
                                                </div>
                                                @if(isset($val->driver_id) && !empty($val->driver_id))
                                                <div class="mt-comment-info">
                                                    <span class="mt-comment-author">Driver Contact : </span> <i>{{$val->driver_phone ?? ''}}</i>
                                                </div>
                                                <div class="mt-comment-info">
                                                    <span class="mt-comment-author">Driver Email : </span> <i>{{$val->driver_email ?? ''}}</i>
                                                </div>
                                                @endif

                                                <hr>
                                                <div class="row">
                                                    <div class="col-md-4 col-sm-4">
                                                        <div class="mt-comment-info">
                                                            <span class="mt-comment-author">Change Status</span>
                                                        </div>
                                                        {!! Form::open(['url'=>ADMIN.'/booking/admin_confirm_update/'.$val->id,'class'=>'form-horizontal','id'=>'booking_list','method'=>'post']) !!}
                                                        <select class="form-control select2me" name="confirm_status" {{$confirm_status_check}}>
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
                                                                <span class="mt-comment-author">Driver</span>
                                                            </div>
                                                            <input type="hidden" name="supplier_id" id="supplier_id" value="{{ $val->supplier_id ?? 0 }}">
                                                            <select name="driver_id" id="driver_check_id_{{ $val->id }}" class="form-control select2me" {{$driver_select_check}}>
                                                                @if(isset($drivers) && !empty($drivers))
                                                                    <optgroup label="Driver">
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

                                                    <div class="col-md-4 col-sm-4">
                                                        <div class="mt-comment-info">
                                                            <span class="mt-comment-author">Driver Status</span>
                                                        </div>
                                                        {!! Form::open(['url'=>ADMIN.'/booking/driver_status_update/dashboard/'.$val->id,'class'=>'form-horizontal','id'=>'booking_list','method'=>'post']) !!}
                                                        <select name="driver_process_status_id" id="driver_process_status_id" class="form-control select2me" {{$driver_process_status_check}}>
                                                            @if(isset($driver_process_status) && !empty($driver_process_status))
                                                                <optgroup label="Status">
                                                                    <option value="">Select One</option>
                                                                    @foreach($driver_process_status as $ks=>$dps)
                                                                        <option value="{{$dps->id}}" @if(isset($val->driver_process_status_id) && $val->driver_process_status_id==$dps->id) selected @endif>{{$dps->title ?? ''}}</option>
                                                                    @endforeach
                                                                </optgroup>
                                                            @endif
                                                        </select>
                                                        <button type="submit" class="btn green" {{$driver_process_status_check}}>Submit</button>
                                                        {!! Form::close() !!}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <hr>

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
                                                            $('#driver_check_id_{{ $val->id }}').append('<option value="">No Driver Available</option>');
                                                        }
                                                        else {
                                                            $('#driver_check_id_{{ $val->id }}').html('');
                                                            $('#driver_check_id_{{ $val->id }}').append('<option value="">-Select Driver-</option>');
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
                                                            $('#driver_check_id_{{ $val->id }}').append('<option value="">No Driver Available</option>');
                                                        }
                                                        else {
                                                            $('#driver_check_id_{{ $val->id }}').html('');
                                                            $('#driver_check_id_{{ $val->id }}').append('<option value="">-Select Driver-</option>');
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
                                        </script>
                                    @endforeach
                                @endif
                                {{-- {{ $booking->appends(Request::all())->render() }} --}}
                            </div>
                            <!-- END: Comments -->
                        </div>
                    </div>
                </div>
            </div>
        </div>






        <div class="col-md-6 col-sm-6">
            <div class="portlet light bordered">
                <div class="portlet-title tabbable-line">
                    <div class="caption">
                        <i class="icon-bubbles font-yellow"></i>
                        <span class="caption-subject font-yellow bold uppercase">Tomorrow's Passenger Pickup</span>
                    </div>
                    <ul class="nav nav-tabs">
                    <li class="active">
                    <a href="#portlet_comments_1" data-toggle="tab"> Tomorrow </a>
                    </li>
                    </ul>
                </div>
                <div class="portlet-body">
                    <div class="tab-content">
                        <div class="tab-pane active" id="portlet_comments_1">
                            <!-- BEGIN: Comments -->
                            <div class="mt-comments">
                                @if(isset($booking_tomorrow) && !empty($booking_tomorrow) && count($booking_tomorrow))
                                    @foreach($booking_tomorrow as $keytm=>$valtm)
                                    <?php
                                    if(in_array($login_role_id,[1,2,6]) && $valtm->confirm_status == 'Yes' && $valtm->pick_up_date == date('Y-m-d') && $valtm->driver_process_status_id != 8){
                                        $driver_process_status_check_tm = '';
                                    }
                                    elseif (in_array($login_role_id,[4]) && $valtm->confirm_status == 'Yes' && $valtm->pick_up_date == date('Y-m-d') && $valtm->driver_process_status_id >= 2) {
                                        $driver_process_status_check_tm = '';
                                    }
                                    elseif (in_array($login_role_id,[5]) && $valtm->confirm_status == 'Yes' && $valtm->pick_up_date == date('Y-m-d') && $valtm->driver_process_status_id == 1) {
                                        $driver_process_status_check_tm = '';
                                    }
                                    else{
                                    $driver_process_status_check = 'disabled=""';
                                    }

                                    if(in_array($login_role_id,[1,2,6]) && $valtm->driver_process_status_id ==1){
                                        $confirm_status_check_tm = '';
                                    }else{
                                        $confirm_status_check_tm = 'disabled=""';
                                    }

                                    if(in_array($login_role_id,[1,2,6,5]) && $valtm->confirm_status == 'Yes' && isset($valtm->supplier_id) && !empty($valtm->supplier_id) && $valtm->driver_process_status_id == 1){
                                        $driver_select_check_tm = '';
                                    }else{
                                        $driver_select_check_tm = 'disabled=""';
                                    }

                                        $driver_process_status_tm = \App\Libraries\Globallibrary::driverProcessStatusGreaterList($valtm->driver_process_status_id);
                                    ?>


                                        <div class="mt-comment">
                                            <div class="mt-comment-body">
                                                <div class="mt-comment-info">
                                                    <span class="mt-comment-author">ID# : {{ $valtm->id ?? '' }}</span>
                                                    <span class="mt-comment-date"><span class="mt-comment-author">Rquested Date : </span>&nbsp;{{ \App\Libraries\Globallibrary::dateFormat_mjy($valtm->requested_date) }}</span>
                                                </div>
                                                <div class="mt-comment-info">
                                                    <span class="mt-comment-author">&nbsp;</span>
                                                    <span class="mt-comment-date"><span class="mt-comment-author">Pickup Date : </span>&nbsp;{{ \App\Libraries\Globallibrary::dateFormat_mjy($valtm->pick_up_date) }} {{ \App\Libraries\Globallibrary::datetimeMinAMPMFormat($valtm->pick_up_time)}}</span>
                                                </div>

                                                <div class="mt-comment-info">
                                                    <span class="mt-comment-author">Pax Name : </span> {{ $valtm->c_first_name ?? '' }} {{ $valtm->c_last_name ?? '' }}
                                                </div>
                                                <div class="mt-comment-info">
                                                    <span class="mt-comment-author">Mobile : </span> ({{$valtm->dialing_code ?? '' }}){{$valtm->c_mobile ?? '' }}
                                                </div>
                                                <div class="mt-comment-info">
                                                    <span class="mt-comment-author">Pickup Location : </span> {{$valtm->pick_up_location ?? '' }}
                                                </div>
                                                <div class="mt-comment-info">
                                                    <span class="mt-comment-author">Drop Off Location : </span> {{$valtm->drop_off_location ?? '' }}
                                                </div>



                                                <div class="mt-comment-info">
                                                    <span class="mt-comment-author">Driver Name : </span>
                                                    @if(isset($login_role_id) && in_array($login_role_id,[1,2,6]))
                                                    <a href="{{ url(ADMIN.'/user/viewdetail/'.\App\Libraries\Globallibrary::encode($valtm->driver_id)) }}">{{$valtm->driver ?? '' }}</a>
                                                    @else
                                                    {{$val->driver ?? '' }}
                                                    @endif
                                                </div>
                                                @if(isset($valtm->driver_id) && !empty($valtm->driver_id))
                                                <div class="mt-comment-info">
                                                    <span class="mt-comment-author">Driver Contact : </span> <i>{{$val->driver_phone ?? ''}}</i>
                                                </div>
                                                <div class="mt-comment-info">
                                                    <span class="mt-comment-author">Driver Email : </span> <i>{{$valtm->driver_email ?? ''}}</i>
                                                </div>
                                                @endif

                                                <hr>
                                                <div class="row">
                                                    <div class="col-md-4 col-sm-4">
                                                        <div class="mt-comment-info">
                                                            <span class="mt-comment-author">Change Status</span>
                                                        </div>
                                                        {!! Form::open(['url'=>ADMIN.'/booking/admin_confirm_update/'.$valtm->id,'class'=>'form-horizontal','id'=>'status_list_tm','method'=>'post']) !!}
                                                        <select class="form-control select2me" name="confirm_status" {{$confirm_status_check_tm}}>
                                                            <option value="">Select One</option>
                                                            <option value="Yes"
                                                                    @if(isset($valtm->confirm_status) && $valtm->confirm_status=='Yes') selected @endif>
                                                                Confirmed
                                                            </option>
                                                            <option value="No"
                                                                    @if(isset($valtm->confirm_status) && $valtm->confirm_status=='No') selected @endif>
                                                                Pending
                                                            </option>
                                                            <option value="Cancel"
                                                                    @if(isset($valtm->confirm_status) && $valtm->confirm_status=='Cancel') selected @endif>
                                                                Cancel
                                                            </option>
                                                        </select>
                                                        <button type="submit" class="btn green" {{$confirm_status_check_tm}}>Submit</button>
                                                        {!! Form::close() !!}
                                                    </div>
                                                    @if(isset($login_role_id) && in_array($login_role_id,[1,2,6]))
                                                        <div class="col-md-4 col-sm-4">
                                                            {!! Form::open(['url'=>ADMIN.'/booking/admin_assign_to_supplier_update/'.$valtm->id,'class'=>'form-horizontal','id'=>'suppplier_list_tm','method'=>'post']) !!}
                                                            <div class="mt-comment-info">
                                                                <span class="mt-comment-author">Supplier</span>
                                                            </div>
                                                            <select name="supplier_id" id="supplier_check_id_tm_{{ $valtm->id }}" class="form-control select2me" {{$confirm_status_check_tm}} {{ $driver_process_status_check_tm }}>
                                                                @if(isset($suppliers) && !empty($suppliers))
                                                                    <optgroup label="Supplier">
                                                                        <option value="">Select One</option>
                                                                        @foreach($suppliers as $ks=>$s)
                                                                            <option value="{{$s->id}}" @if(isset($valtm->supplier_id) && $valtm->supplier_id==$s->id) selected @endif>{{$s->name ?? ''}}({{ $s->email ?? '' }})</option>
                                                                        @endforeach
                                                                    </optgroup>
                                                                @endif
                                                            </select>
                                                            <button type="submit" class="btn green" {{$confirm_status_check_tm}} {{ $driver_process_status_check_tm }}>Submit</button>
                                                            {!! Form::close() !!}
                                                        </div>
                                                    @else
                                                        <input type="hidden" name="supplie_id" id="supplier_check_id_tm_{{ $valtm->id }}" value="{{ $valtm->supplier_id ?? 0 }}">
                                                    @endif

                                                    @if(isset($login_role_id) && in_array($login_role_id,[1,2,6,5]))
                                                        <div class="col-md-4 col-sm-4">
                                                            {!! Form::open(['url'=>ADMIN.'/booking/'.$assign_to_driver_update_action.'/'.$valtm->id,'class'=>'form-horizontal','id'=>'driver_list_tm','method'=>'post']) !!}
                                                            <div class="mt-comment-info">
                                                                <span class="mt-comment-author">Driver</span>
                                                            </div>
                                                            <input type="hidden" name="supplier_id" id="supplier_id_tm" value="{{ $valtm->supplier_id ?? 0 }}">
                                                            <select name="driver_id" id="driver_check_id_tm_{{ $valtm->id }}" class="form-control select2me" {{$driver_select_check_tm}}>
                                                                @if(isset($drivers) && !empty($drivers))
                                                                    <optgroup label="Driver">
                                                                        <option value="">Select One</option>
                                                                        @foreach($drivers as $kd=>$d)
                                                                        <option value="{{$d->id}}" @if(isset($valtm->driver_id) && $valtm->driver_id==$d->id) selected @endif>{{$d->name ?? ''}}({{ $d->email ?? '' }})</option>
                                                                    @endforeach
                                                                    </optgroup>
                                                                @endif
                                                            </select>
                                                            <button type="submit" class="btn green" {{$driver_select_check_tm}}>Submit</button>
                                                            {!! Form::close() !!}
                                                        </div>
                                                    @else
                                                        <input type="hidden" name="driver_id" id="driver_check_id_tm_{{ $valtm->id }}" value="{{ $valtm->driver_id ?? 0 }}">
                                                    @endif

                                                    <div class="col-md-4 col-sm-4">
                                                        <div class="mt-comment-info">
                                                            <span class="mt-comment-author">Driver Status</span>
                                                        </div>
                                                        {!! Form::open(['url'=>ADMIN.'/booking/driver_status_update/dashboard/'.$valtm->id,'class'=>'form-horizontal','id'=>'driver_process_list_tm','method'=>'post']) !!}
                                                        <select name="driver_process_status_id" id="driver_process_status_id_tm" class="form-control select2me" {{$driver_process_status_check_tm}}>
                                                            @if(isset($driver_process_status_tm) && !empty($driver_process_status_tm))
                                                                <optgroup label="Status">
                                                                    <option value="">Select One</option>
                                                                    @foreach($driver_process_status as $ks=>$dps)
                                                                        <option value="{{$dps->id}}" @if(isset($valtm->driver_process_status_id) && $valtm->driver_process_status_id==$dps->id) selected @endif>{{$dps->title ?? ''}}</option>
                                                                    @endforeach
                                                                </optgroup>
                                                            @endif
                                                        </select>
                                                        <button type="submit" class="btn green" {{$driver_process_status_check_tm}}>Submit</button>
                                                        {!! Form::close() !!}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <hr>

                                        <script>

                                            $( document ).ready(function() {
                                                var supplier_id_tm = $("#supplier_check_id_tm_{{ $valtm->id }}").val();
                                                var driver_id_tm = $("#driver_check_id_tm_{{ $valtm->id }}").val();
                                                $.ajax({
                                                    type: "POST",
                                                    url: js_base_url + "/booking/show_driver_list",
                                                    headers: {
                                                        'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
                                                    },
                                                    data: {'supplier_id': supplier_id_tm},
                                                    success: function (response) {
                                                        if (Object.keys(response).length === 0) {
                                                            $('#driver_check_id_tm_{{ $valtm->id }}').append('<option value="">No Driver Available</option>');
                                                        }
                                                        else {
                                                            $('#driver_check_id_tm_{{ $valtm->id }}').html('');
                                                            $('#driver_check_id_tm_{{ $valtm->id }}').append('<option value="">-Select Driver-</option>');
                                                            $.each(JSON.parse(response), function (key, val) {
                                                                if (val.id == driver_id_tm) {
                                                                    var select_item_tm = 'selected';
                                                                } else {
                                                                    var select_item_tm = '';
                                                                }
                                                                // $('#driver_check_id_tm_{{ $valtm->id }}').append('<option value="' + val.id + '" ' + select_item_tm + ' >' + val.id + ' - ' + val.name + ' - '+driver_id_tm + '</option>');
                                                                $('#driver_check_id_tm_{{ $valtm->id }}').append('<option value="' + val.id + '" ' + select_item_tm + ' >' + val.name + '</option>');
                                                            })
                                                        }
                                                    }
                                                });
                                            });

                                            $("#supplier_check_id_tm_{{ $valtm->id }}").change(function(){
                                                var supplier_id_tm = $("#supplier_check_id_tm_{{ $valtm->id }}").val();
                                                var driver_id_tm = $("#driver_check_id_tm_{{ $valtm->id }}").val();
                                                $.ajax({
                                                    type: "POST",
                                                    url: js_base_url + "/booking/show_driver_list",
                                                    headers: {
                                                        'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
                                                    },
                                                    data: {'supplier_id': supplier_id_tm},

                                                    success: function (response) {
                                                        if (Object.keys(response).length === 0) {
                                                            $('#driver_check_id_tm_{{ $valtm->id }}').append('<option value="">No Driver Available</option>');
                                                        }
                                                        else {
                                                            $('#driver_check_id_tm_{{ $valtm->id }}').html('');
                                                            $('#driver_check_id_tm_{{ $valtm->id }}').append('<option value="">-Select Driver-</option>');
                                                            $.each(JSON.parse(response), function (key, val) {
                                                                if (val.id == driver_id_tm) {
                                                                    var select_item_tm = 'selected';
                                                                } else {
                                                                    var select_item_tm = '';
                                                                }
                                                                // $('#driver_check_id_tm_{{ $valtm->id }}').append('<option value="' + val.id + '" ' + select_item_tm + ' >' + val.id + ' - ' + val.name + ' - '+driver_id_tm + '</option>');
                                                                $('#driver_check_id_tm_{{ $valtm->id }}').append('<option value="' + val.id + '" ' + select_item_tm + ' >' + val.name + '</option>');
                                                            })
                                                        }
                                                    }
                                                });
                                            });
                                        </script>
                                    @endforeach
                                @endif
                                {{-- {{ $booking_tomorrow->appends(Request::all())->render() }} --}}
                            </div>
                            <!-- END: Comments -->
                        </div>
                    </div>
                </div>
            </div>
        </div>




    <div class="clearfix"></div>
{{--    {{ my_base_url() }}--}}
@endsection
@section('script')
    {{-- <script src="https://code.highcharts.com/highcharts.js"></script> --}}
    {{--    <script type="text/javascript" src="{{asset('assets/js/echarts.min.js')}}"></script>--}}
    {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/echarts/5.2.0/echarts.min.js"
            integrity="sha512-UN8wX5Zf4Af6/2UJOYTYyWLHdua4SWMd1pnIxNoDCtqdaAMk1TQdvwwgoG7ShvuOS1d9jCerLNzwfvRmL7N4iA=="
            crossorigin="anonymous" referrerpolicy="no-referrer"></script> --}}

@endsection
