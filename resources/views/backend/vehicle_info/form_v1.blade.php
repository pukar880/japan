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
                    {!! Form::open(['class'=>'form-horizontal','id'=>'vehicle_type','method'=>'post', 'enctype'=>"multipart/form-data"]) !!}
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
                                <input type="text" name="title" data-required="1" class="form-control"
                                       required placeholder="Enter Fleet"
                                       value="{{ $vehicle_infoSel->title ?? '' }}"/></div>

                            <label class="control-label col-md-2">Make
                                <span class="required"> * </span>
                            </label>
                            <div class="col-md-3">
                                <input type="text" name="manufacturer" data-required="1" class="form-control"
                                       required placeholder="Enter Make"
                                       value="{{ $vehicle_infoSel->manufacturer ?? ''  }}"/>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-2">Model
                                <span class="required"> * </span>
                            </label>
                            <div class="col-md-3">
                                <input type="text" name="model" data-required="1" class="form-control"
                                       required placeholder="Enter model"
                                       value="{{ $vehicle_infoSel->model ?? ''  }}"/>
                            </div>

                            <label class="control-label col-md-2">Color
                                <span class="required"> * </span>
                            </label>
                            <div class="col-md-3">
                                <input type="text" name="colour" data-required="1" class="form-control"
                                       required placeholder="Enter color"
                                       value="{{ $vehicle_infoSel->colour ?? ''  }}"/>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-2">Vehicle Type
                                <span class="required"> * </span>
                            </label>
                            <div class="col-md-3">
                                <select id="vehicle_type_id"
                                        name="vehicle_type_id"
                                        class="form-control">
                                    <optgroup label="Select Vehicle Type">
                                        @if(isset($vehicle_type_list) && !empty($vehicle_type_list))
                                            @foreach($vehicle_type_list as $key=>$vt)
                                                <option value="{{ $vt->id }}" @if(isset($vehicle_infoSel)  && $vehicle_infoSel->vehicle_type_id == $vt->id) selected @endif>{!! $vt->title ?? '' !!}</option>
                                            @endforeach
                                        @endif
                                    </optgroup>
                                </select>
                            </div>

                        </div>
                        <div class="form-group">


                            <label class="control-label col-md-2">Engine Size
                                <span class="required"> * </span>
                            </label>
                            <div class="col-md-3">
                                <input type="text" name="engine_size" data-required="1" class="form-control"
                                       required placeholder="Enter Engine Size"
                                       value="{{ $vehicle_infoSel->engine_size ?? '' }}"/></div>
                        </div>
                        <div class="form-group">

                            <label class="control-label col-md-2">Euro Stat
                                <span class="required"> * </span>
                            </label>
                            <div class="col-md-3">
                                <input type="text" name="euro_stat" data-required="1" class="form-control"
                                       required placeholder="Enter Euro Stat"
                                       value="{{ $vehicle_infoSel->euro_stat ?? '' }}"/></div>


                            <label class="control-label col-md-2">Vehicle Age
                                <span class="required"> * </span>
                            </label>
                            <div class="col-md-3">
                                <input type="text" name="vehicle_age" data-required="1" class="form-control"
                                       required placeholder="Enter Vehicle Age"
                                       value="{{ $vehicle_infoSel->vehicle_age ?? '' }}"/></div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-2">Date of registration
                                <span class="required"> * </span>
                            </label>
                            <div class="col-md-3">
                                <input type="text" class="form-control form-control-inline input-medium date-picker"
                                       {{--data-date-start-date="+d"--}}
                                       data-date-start-date=""
                                       data-date-format="yyyy-mm-dd" id="date_of_registration" name="date_of_registration"
                                       placeholder="yyyy-mm-dd" required
                                       value="{{ $vehicle_infoSel->date_of_registration ?? old('date_of_registration') }}">
                            </div>


                            <label class="control-label col-md-2">V5C Issue Date
                                <span class="required"> * </span>
                            </label>
                            <div class="col-md-3">
                                <input type="text" class="form-control form-control-inline input-medium date-picker"
                                       {{--data-date-start-date="+d"--}}
                                       data-date-start-date=""
                                       data-date-format="yyyy-mm-dd" id="v5c_issue_date" name="v5c_issue_date"
                                       placeholder="yyyy-mm-dd" required
                                       value="{{ $vehicle_infoSel->v5c_issue_date ?? old('v5c_issue_date') }}">
                            </div>

                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-2">Year of manufacture (yyyy)
                                <span class="required"> * </span>
                            </label>
                            <div class="col-md-3">
                                <input type="text" class="form-control" id="year_of_manufacture" name="year_of_manufacture"
                                       placeholder="yyyy" required
                                       value="{{ $vehicle_infoSel->year_of_manufacture ?? old('year_of_manufacture') }}">
                            </div>

                            <label class="control-label col-md-2">Display Order
                                <span class="required"> * </span>
                            </label>
                            <div class="col-md-3">
                                <input type="number" name="display_order" data-required="1" class="form-control"
                                       required placeholder="Enter Display Order"
                                       value="{{ $vehicle_infoSel->display_order ?? $max_order_no }}"/></div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-2">Status
                                <span class="required"> * </span>
                            </label>
                            <div class="col-md-3">
                                <select class="form-control select2me" name="status">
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
@endsection
