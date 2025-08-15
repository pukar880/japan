@extends('backend.template.main_template')
@section('site_title')<title>{{ $title ?? config('app.name') }}</title>@endsection
@section('css')
<link href="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/bootstrap-fileinput/bootstrap-fileinput.css')}}" rel="stylesheet" type="text/css"/>
<link href="{{url(RESOURCES_BACK_ASSETS.'/layouts/layout/css/bootstrap-lightbox.min.css')}}" rel="stylesheet" type="text/css"/>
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
                    {!! Form::open(['class'=>'form-horizontal','id'=>'body_style_type','method'=>'post', 'enctype'=>"multipart/form-data"]) !!}
                    <div class="form-body">
                        <div class="alert alert-danger display-hide">
                            <button class="close" data-close="alert"></button>
                            You have some form errors. Please check below.
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-2">Image
                                <span class="required"> * </span>
                            </label>
                            <div class="col-md-10">
                                <div class="fileinput fileinput-new" data-provides="fileinput">
                                    <div class="fileinput-new thumbnail" style="width: 200px; height: 150px;">
                                        <?php $myfile = (isset($body_style_typeSel->image)) ? $body_style_typeSel->image : ''?>

                                        @if (File::exists($myfile))
                                                <a data-toggle="lightbox" href="#demoLightbox_{{$body_style_typeSel->id}}"><img
                                                        src="{!! url($myfile) !!}" alt="{{$body_style_typeSel->title ?? '' }}"
                                                        title="{{$body_style_typeSel->title ?? '' }}" class="img-responsive"/></a>
                                                <div id="demoLightbox_{{$body_style_typeSel->id}}" class="lightbox fade" tabindex="-1"
                                                     role="dialog" aria-hidden="true">
                                                    <div class="lightbox-dialog">
                                                        <div class="lightbox-content">
                                                            <img src="{!! url($myfile) !!}">
                                                            <div class="lightbox-caption">
                                                                {{$body_style_typeSel->title ?? '' }}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            <input type="hidden" name="image" value="{{ $myfile }}">
                                        @else
                                            <img src="{{ url(DEFAULT_IMAGE)}}" alt="{{ $body_style_typeSel->title ?? '' }}" title="{{ $body_style_typeSel->title ?? '' }}"/>
                                        @endif

                                    </div>
                                    <div class="fileinput-preview fileinput-exists thumbnail"
                                         style="max-width: 200px; max-height: 150px;"></div>
                                    <div>
                                          <span class="btn default btn-file" style="width: 200px;">
                                            <span class="fileinput-new"> Select image </span>
                                            <span class="fileinput-exists"> Change </span>
                                            <input type="file" id="img" name="image" required
                                                   data-allowed-file-extensions='["png", "jpg"]'/> </span>
                                        <a href="javascript:;" class="btn red fileinput-exists"
                                           data-dismiss="fileinput"> Remove </a>
                                    </div>
                                    <div style="max-width: 500px; padding-top: 10px;"> Approprate Size : <span
                                            style="color: #FF7D01;">W:1904px, H:550px </span></div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-2">Title
                                <span class="required"> * </span>
                            </label>
                            <div class="col-md-3">
                                <input type="text" name="title" data-required="1" class="form-control"
                                       required placeholder="Enter Title"
                                       value="{{ $body_style_typeSel->title ?? '' }}"/></div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-2">Display Order
                                <span class="required"> * </span>
                            </label>
                            <div class="col-md-3">
                                <input type="number" name="display_order" data-required="1" class="form-control"
                                       required placeholder="Enter Display Order"
                                       value="{{ $body_style_typeSel->display_order ?? $max_order_no }}"/></div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-2">Status
                                <span class="required"> * </span>
                            </label>
                            <div class="col-md-2">
                                <select class="form-control select2me" name="status">
                                    <option value="">Select Status</option>
                                    <option value="1"
                                            @if(isset($body_style_typeSel->status) && $body_style_typeSel->status==1) selected @endif>
                                        Active
                                    </option>
                                    <option value="0"
                                            @if(isset($body_style_typeSel->status) && $body_style_typeSel->status==0) selected @endif>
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
    <script src="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/jquery-validation/js/jquery.validate.min.js')}}" type="text/javascript"></script>
    <script src="{{url('resources/views/backend/body_style_type/validation.js')}}" type="text/javascript"></script>
    <script src="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/bootstrap-fileinput/bootstrap-fileinput.js')}}" type="text/javascript"></script>
    <script src="{{url(RESOURCES_BACK_ASSETS.'/layouts/layout/scripts/bootstrap-lightbox.min.js')}}" type="text/javascript"></script>
@endsection
