@extends('backend.template.main_template')
@section('site_title')<title>{{ $title ?? config('app.name') }}</title>@endsection
@section('css')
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
                            <label class="control-label col-md-2">Body Style Type
                                <span class="required"> * </span>
                            </label>
                            <div class="col-md-4">
                                <select class="form-control select2me" name="body_style_type_id" id="body_style_type_id" required>
                                    <option value="">Select One</option>
                                    @if(isset($bodyStyleType) && !empty($bodyStyleType) && count($bodyStyleType)>0)
                                        @foreach($bodyStyleType as $val)
                                            <option value="{{ $val->id }}" @if(isset($vehicle_typeSel->body_style_type_id) && $vehicle_typeSel->body_style_type_id==$val->id) selected @endif>{{$val->title ?? ''}}</option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-2">Title
                                <span class="required"> * </span>
                            </label>
                            <div class="col-md-4">
                                <input type="text" name="title" data-required="1" class="form-control"
                                       required placeholder="Enter Title"
                                       value="{{ $vehicle_typeSel->title ?? '' }}"/></div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-2">PAX Capacity in number
                                <span class="required"> * </span>
                            </label>
                            <div class="col-md-4">
                                <input type="number" name="pax_capacity" data-required="1" class="form-control"
                                       required placeholder="Enter PAX Capacity"
                                       value="{{ $vehicle_typeSel->pax_capacity ?? ''  }}"/>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-2">Luggege Capacity in number
                                <span class="required"> * </span>
                            </label>
                            <div class="col-md-4">
                                <input type="number" name="luggege_capacity" data-required="1" class="form-control"
                                       required placeholder="Enter Luggege Capacity"
                                       value="{{ $vehicle_typeSel->luggege_capacity ?? ''  }}"/>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-2">Display Order
                                <span class="required"> * </span>
                            </label>
                            <div class="col-md-4">
                                <input type="number" name="display_order" data-required="1" class="form-control"
                                       required placeholder="Enter Display Order"
                                       value="{{ $vehicle_typeSel->display_order ?? $max_order_no }}"/></div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-2">Status
                                <span class="required"> * </span>
                            </label>
                            <div class="col-md-2">
                                <select class="form-control select2me" name="status">
                                    <option value="">Select Status</option>
                                    <option value="1"
                                            @if(isset($vehicle_typeSel->status) && $vehicle_typeSel->status==1) selected @endif>
                                        Active
                                    </option>
                                    <option value="0"
                                            @if(isset($vehicle_typeSel->status) && $vehicle_typeSel->status==0) selected @endif>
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
    <script src="{{url('resources/views/backend/vehicle_type/validation.js')}}" type="text/javascript"></script>
@endsection
