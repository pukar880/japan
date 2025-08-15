<?php
$title = (\Session::get('title'))?\Session::get('title'):'';
$manufacturer = (\Session::get('manufacturer'))?\Session::get('manufacturer'):'';
$model = (\Session::get('model'))?\Session::get('model'):'';
$colour = (\Session::get('colour'))?\Session::get('colour'):'';
$vehicle_age = (\Session::get('vehicle_age'))?\Session::get('vehicle_age'):'';
$date_of_registration = (\Session::get('date_of_registration'))?\Session::get('date_of_registration'):'';
$year_of_manufacture = (\Session::get('year_of_manufacture'))?\Session::get('year_of_manufacture'):'';
$registration_no = (\Session::get('registration_no'))?\Session::get('registration_no'):'';
$display_order = (\Session::get('display_order'))?\Session::get('display_order'):'';
?>
@extends('backend.template.main_template')
@section('site_title')<title>{{ $title ?? config('app.name') }}</title>@endsection
@section('css')
    <link href="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/bootstrap-colorpicker/css/colorpicker.css')}}" rel="stylesheet" type="text/css"/>
    <link href="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/jquery-minicolors/jquery.minicolors.css')}}" rel="stylesheet" type="text/css"/>
    <link href="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/bootstrap-datepicker/css/bootstrap-datepicker3.min.css')}}" rel="stylesheet" type="text/css"/>
@endsection
@section('content')
    @include('backend.flash_message.errors')
    <div class="row">
        <div class="col-md-12">
            <!-- BEGIN VALIDATION STATES-->
            <div class="portlet light portlet-fit portlet-form bordered">
                <div class="portlet-title">
                    <div class="caption font-dark">
                        @if($btn == 'Add')
                            <i class="fa fa-plus-square font-dark"></i>
                        @else
                            <i class="fa fa-edit font-dark"></i>
                        @endif
                        <span class="caption-subject bold uppercase"> {{$title ?? ''}}</span>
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
                    {!! Form::open(['class'=>'form-horizontal','id'=>'vehicle_info','method'=>'post', 'enctype'=>"multipart/form-data"]) !!}
                    <div class="form-body">
                        <div class="alert alert-danger display-hide">
                            <button class="close" data-close="alert"></button>
                            You have some form errors. Please check below.
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-2">Fleet
                                <span class="required"> * </span>
                            </label>
                            <div class="col-md-3">
                                <input type="text" name="title" id="title" data-required="1" class="form-control"
                                       required placeholder="Enter Fleet"
                                       value="{{ $vehicle_infoSel->title ?? $title }}"/></div>

                            <label class="control-label col-md-2">Make
                                <span class="required"> * </span>
                            </label>
                            <div class="col-md-3">
                                <input type="text" name="manufacturer" id="manufacturer" data-required="1" class="form-control"
                                       required placeholder="Enter Make"
                                       value="{{ $vehicle_infoSel->manufacturer ?? $manufacturer  }}"/>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-2">Model
                                <span class="required"> * </span>
                            </label>
                            <div class="col-md-3">
                                <input type="text" name="model" id="model" data-required="1" class="form-control"
                                       required placeholder="Enter model"
                                       value="{{ $vehicle_infoSel->model ?? $model  }}"/>
                            </div>

                            <label class="control-label col-md-2">Color (Colour must only contain letters!)
                                <span class="required"> * </span>
                            </label>
                            <div class="col-md-3">
                                <input type="text" name="colour" id="colour" data-required="1" class="form-control"
                                       required placeholder="Enter color"
                                       value="{{ $vehicle_infoSel->colour ?? $colour  }}"/>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-2">Car Model
                                <span class="required"> * </span>
                            </label>
                            <div class="col-md-3">
                                <select id="vehicle_type_id"
                                        name="vehicle_type_id"
                                        class="form-control" required>
                                    <optgroup label="Select Car Model">
                                        @if(isset($vehicle_type_list) && !empty($vehicle_type_list))
                                            @foreach($vehicle_type_list as $key=>$vt)
                                                <option value="{{ $vt->id }}" @if(isset($vehicle_infoSel)  && $vehicle_infoSel->vehicle_type_id == $vt->id) selected @endif>{!! $vt->title ?? '' !!}</option>
                                            @endforeach
                                        @endif
                                    </optgroup>
                                </select>
                            </div>

                            <label class="control-label col-md-2">Luggage Type
                                <span class="required"> * </span>
                            </label>
                            <div class="col-md-3">
                                <select id="luggage_type_id"
                                        name="luggage_type_id"
                                        class="form-control" required>
                                    <optgroup label="Select Luggage Type">
                                        @if(isset($luggage_type_list) && !empty($luggage_type_list))
                                            @foreach($luggage_type_list as $key=>$lt)
                                                <option value="{{ $lt->id }}" @if(isset($vehicle_infoSel)  && $vehicle_infoSel->luggage_type_id == $lt->id) selected @endif>{!! $lt->title ?? '' !!}</option>
                                            @endforeach
                                        @endif
                                    </optgroup>
                                </select>
                            </div>


                        </div>

                        <div class="form-group">
                            <?php /* ?>
                        <label class="control-label col-md-2">Engine Size
                            <span class="required"> * </span>
                        </label>
                        <div class="col-md-3">
                            <input type="text" name="engine_size" data-required="1" class="form-control"
                                   required placeholder="Enter Engine Size"
                                   value="{{ $vehicle_infoSel->engine_size ?? '' }}"/>
                        </div>
                            <?php */ ?>

                            <label class="control-label col-md-2">Vehicle Age
{{--                                <span class="required"> * </span>--}}
                            </label>
                            <div class="col-md-3">
                                <input type="text" name="vehicle_age" data-required="1" class="form-control"
                                       placeholder="Enter Vehicle Age"
                                       value="{{ $vehicle_infoSel->vehicle_age ?? $vehicle_age }}"/></div>

                        </div>




                        <div class="form-group">
                            <label class="control-label col-md-2">Child Seat
{{--                                <span class="required"> * </span>--}}
                            </label>
                            <div class="col-md-3">
                                <select class="form-control select2me" name="child_seat">
                                    <option value="">Select Child Seat</option>
                                    <option value="yes"
                                            @if(isset($vehicle_infoSel->child_seat) && $vehicle_infoSel->child_seat=='yes') selected @endif>
                                        Yes
                                    </option>
                                    <option value="no"
                                            @if(isset($vehicle_infoSel->child_seat) && $vehicle_infoSel->child_seat=='no') selected @endif>
                                        No
                                    </option>
                                </select>
                            </div>
                            <label class="control-label col-md-2">Disable
{{--                                <span class="required"> * </span>--}}
                            </label>
                            <div class="col-md-3">
                                <select class="form-control select2me" name="disable">
                                    <option value="">Select disable</option>
                                    <option value="yes"
                                            @if(isset($vehicle_infoSel->disable) && $vehicle_infoSel->disable=='yes') selected @endif>
                                        Yes
                                    </option>
                                    <option value="no"
                                            @if(isset($vehicle_infoSel->disable) && $vehicle_infoSel->disable=='no') selected @endif>
                                        No
                                    </option>
                                </select>
                            </div>
                        </div>



                        <div class="form-group">
                            <label class="control-label col-md-2">Date of registration
{{--                                <span class="required"> * </span>--}}
                            </label>
                            <div class="col-md-3">
                                <input type="text" class="form-control form-control-inline input-medium date-picker"
                                       {{--data-date-start-date="+d"--}}
                                       data-date-end-date="0d"
                                       data-date-format="yyyy-mm-dd" id="date_of_registration" name="date_of_registration"
                                       placeholder="yyyy-mm-dd"
                                       value="{{ $vehicle_infoSel->date_of_registration ?? $date_of_registration }}">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-2">Year of manufacture (yyyy)
                               <span class="required"> * </span>
                            </label>
                            <div class="col-md-3">
                                <input type="text" class="form-control" id="year_of_manufacture" name="year_of_manufacture"
                                       placeholder="yyyy" required
                                       value="{{ $vehicle_infoSel->year_of_manufacture ?? $year_of_manufacture }}">
                            </div>

                            <label class="control-label col-md-2">Registration No./Plate No.
                               <span class="required"> * </span>
                            </label>
                            <div class="col-md-3">
                                <input type="text" name="registration_no" id="registration_no" data-required="1" class="form-control"
                                       placeholder="Enter Registration No."
                                       value="{{ $vehicle_infoSel->registration_no ?? $registration_no }}" required/></div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-2">Display Order
{{--                                <span class="required"> * </span>--}}
                            </label>
                            <div class="col-md-3">
                                <input type="number" name="display_order" data-required="1" class="form-control"
                                       placeholder="Enter Display Order"
                                       value="{{ $vehicle_infoSel->display_order ?? $max_order_no }}"/></div>

                            <label class="control-label col-md-2">Status
                               <span class="required"> * </span>
                            </label>
                            <div class="col-md-3">
                                <select class="form-control select2me" name="status" id="status" required>
                                    <option value="">Select Status</option>
                                    <option value="1"
                                            @if(isset($vehicle_infoSel->status) && $vehicle_infoSel->status==1) selected @endif>
                                        Active
                                    </option>
                                    <option value="0"
                                            @if(isset($vehicle_infoSel->status) && $vehicle_infoSel->status==0) selected @endif>
                                        Inactive
                                    </option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            @if(in_array(Auth::user()->role_id,[1,2,6]))
                            <label class="control-label col-md-2">Supplier
                            <span class="required"> * </span>
                            </label>
                            <div class="col-md-3">
                                <select id="supplier_id"
                                        name="supplier_id"
                                        class="form-control">
                                    <optgroup label="Select Chauffeur">
                                        @if(isset($supplierList) && !empty($supplierList))
                                        <option value="">Select One</option>
                                            @foreach($supplierList as $ks=>$spl)
                                                <option value="{{ $spl->id }}" @if(isset($vehicle_infoSel)  && $vehicle_infoSel->created_by == $spl->id) selected @endif>{!! $spl->name ?? '' !!}</option>
                                            @endforeach
                                        @endif
                                    </optgroup>
                                </select>
                            </div>
                            @endif

                            <?php /* ?>
                            <label class="control-label col-md-2">Chauffeur
                            {{--<span class="required"> * </span>--}}
                            </label>
                            <div class="col-md-2">
                                <select id="user_id"
                                        name="user_id"
                                        class="form-control">
                                    <optgroup label="Select Chauffeur">
                                        @if(isset($driver_list) && !empty($driver_list))
                                            @foreach($driver_list as $kd=>$d)
                                                <option value="{{ $d->id }}" @if(isset($vehicle_infoSel)  && $vehicle_infoSel->user_id == $d->id) selected @endif>{!! $d->name ?? '' !!}</option>
                                            @endforeach
                                        @endif
                                    </optgroup>
                                </select>
                            </div>
                            <?php */ ?>
                         </div>

                        <div class="form-actions">
                            <div class="row">
                                <div class="col-md-offset-3 col-md-9">
                                    <button type="submit" class="btn green">{{ $btn }}</button>
                                    <a class="btn default" href="{{ URL::previous() }}">Cancel</a>
                                </div>
                            </div>
                        </div>
                        <!-- END VALIDATION STATES-->
                    </div>
                    {!! Form::close() !!}
                    <!-- END FORM-->
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/jquery-validation/js/jquery.validate.min.js')}}"
            type="text/javascript"></script>
    <script src="{{url('resources/views/backend/vehicle_info/validation.js')}}" type="text/javascript"></script>

    <script src="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js')}}" type="text/javascript"></script>
    <script src="{{url(RESOURCES_BACK_ASSETS.'/pages/scripts/components-date-time-pickers.min.js')}}" type="text/javascript"></script>
    {{--<script src="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/bootstrap-timepicker/js/bootstrap-timepicker.min.js')}}" type="text/javascript"></script>--}}
    <script type="text/javascript">
        $(document).ready(function () {
            $(".date-picker").datetimepicker({
//                format: 'yyyy-mm-dd H:i:s',
//                format: 'yyyy-mm-dd',
//                format: 'yyyy-mm-dd H:i:s',
//                format : 'yyyy-mm-dd hh:mm:ss A',
//                startDate: '-0m'
            });
        });
    </script>
@endsection
