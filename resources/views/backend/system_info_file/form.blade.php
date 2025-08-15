@extends('backend.template.main_template')
@section('site_title')<title>{{ $title ?? config('app.name') }}</title>@endsection
@section('css')
    <link href="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/bootstrap-fileinput/bootstrap-fileinput.css')}}"
          rel="stylesheet" type="text/css"/>
    <link href="{{url(RESOURCES_BACK_ASSETS.'/layouts/layout/css/bootstrap-lightbox.min.css')}}" rel="stylesheet"
          type="text/css"/>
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
                    {!! Form::open(['class'=>'form-horizontal','id'=>'system_info_file','method'=>'post', 'enctype'=>"multipart/form-data"]) !!}
                    <div class="form-body">
                        <div class="alert alert-danger display-hide">
                            <button class="close" data-close="alert"></button>
                            You have some form errors. Please check below.
                        </div>
                        @include('backend.system_info_file.features_image')
                        <div class="form-group">
                            <label class="control-label col-md-2">Config Name
                                <span class="required"> * </span>
                            </label>
                            <div class="col-md-10">
                                <input type="text" name="config_name" data-required="1" class="form-control"
                                       required placeholder="Enter Config Name" readonly
                                       value="{{ $system_info_fileSel->config_name ?? '' }}"/></div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-2">Config Caption
                                <span class="required"> * </span>
                            </label>
                            <div class="col-md-10">
                                <input type="text" name="config_caption" data-required="1" class="form-control"
                                       required placeholder="Enter Config Caption"
                                       value="{{ $system_info_fileSel->config_caption ?? '' }}"/></div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-2">Size
                                <span class="required"> * </span>
                            </label>
                            <div class="col-md-10">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="input-group input-medium">
                                            <div class="input-group-btn">
                                                <button type="button" class="btn green dropdown-toggle" data-toggle="dropdown">Width</button>
                                            </div>
                                            <input type="number" name="width" class="form-control" id="width_calculate" placeholder="Width" value="{{ $system_info_fileSel->width ?? '' }}" required>
                                        </div>
                                    </div>
                                    <!-- /.col-md-4 -->
                                    <div class="col-md-4">
                                        <div class="input-group input-medium">
                                            <div class="input-group-btn">
                                                <button type="button" class="btn yellow dropdown-toggle" data-toggle="dropdown">Height</button>
                                            </div>
                                            <input type="number" name="height" class="form-control" id="height_calculate" placeholder="Height" value="{{ $system_info_fileSel->height ?? '' }}" required>
                                        </div>
                                    </div>
                                    <!-- /.col-md-4 -->
                                    <div class="col-md-4">
                                        <div class="input-group input-medium">
                                            <div class="input-group-btn">
                                                <button type="button" class="btn red dropdown-toggle" id="total_calculate" data-toggle="dropdown">Size : <span id="width_calculate_display">{{ $system_info_fileSel->width ?? '' }}</span> x <span id="height_calculate_display">{{ $system_info_fileSel->height ?? '' }}</span></button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php /* ?>
                        <div class="form-group">
                            <label class="control-label col-md-2">Status
                                <span class="required"> * </span>
                            </label>
                            <div class="col-md-2">
                                <select class="form-control select2me" name="status">
                                    <option value="">Select Status</option>
                                    <option value="1"
                                            @if(isset($system_info_fileSel->status) && $system_info_fileSel->status==1) selected @endif>
                                        Active
                                    </option>
                                    <option value="0"
                                            @if(isset($system_info_fileSel->status) && $system_info_fileSel->status==0) selected @endif>
                                        Inactive
                                    </option>
                                </select>
                            </div>
                        </div>
                        <?php */ ?>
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
    <script src="{{url('resources/views/backend/system_info_file/validation.js')}}" type="text/javascript"></script>

    <script src="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/bootstrap-fileinput/bootstrap-fileinput.js')}}"
            type="text/javascript"></script>
    <script src="{{url(RESOURCES_BACK_ASSETS.'/layouts/layout/scripts/bootstrap-lightbox.min.js')}}"
            type="text/javascript"></script>
    <script>
        $( "#width_calculate,#height_calculate" ).keyup(function() {
            var width_value = $( "#width_calculate" ).val();
            var height_value = $( "#height_calculate" ).val();
            $( "#width_calculate_display" ).html(width_value);
            $( "#height_calculate_display" ).html(height_value);
        });
    </script>

@endsection
