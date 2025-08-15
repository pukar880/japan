@extends('backend.template.main_template')
@section('site_title')<title>{{ $title ?? config('app.name') }}</title>@endsection
@section('css')
    <link href="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/bootstrap-fileinput/bootstrap-fileinput.css')}}"
          rel="stylesheet" type="text/css"/>
    <link href="{{url(RESOURCES_BACK_ASSETS.'/layouts/layout/css/bootstrap-lightbox.min.css')}}" rel="stylesheet"
          type="text/css"/>
@endsection

@section('left-button')
    <div class="table-toolbar">
        <div class="row">
            <div class="col-md-6">
                <div class="btn-group">&nbsp;</div>
            </div>
        </div>
    </div>
@endsection
@section('right-button')
    <span class="pullRight">
        <a class="btn green btn-sm btn-outline sbold" href="{{ URL::previous() }}"><i class="icon-action-undo"></i> Back
        </a>
    </span>
@endsection
@section('search-block')
@endsection
@section('content')
    @include('backend.flash_message.errors')
    @include('backend.flash_message.flash_message')
    <span id="message_container"></span>
    {!! Form::open(['class'=>'form-horizontal','id'=>'seo','method'=>'post', 'enctype'=>"multipart/form-data"]) !!}
    <div class="row">
        <div class="portlet-body">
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
                            <button type="submit" name="btn_submit" value="save" class="btn green">{{$btn}}</button>
                            <a href="javascript:;" class="reload" id="btnRefresh" data-original-title="" title=""> </a>
                        </div>
                        <div class="actions pull-right"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="portlet light portlet-fit portlet-form bordered">
                <div class="portlet-body">
                    <!-- BEGIN FORM-->
                    <div class="form-body">
                        <div class="alert alert-danger display-hide">
                            <button class="close" data-close="alert"></button>
                            You have some form errors. Please check below.
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="portlet light bordered">
                                    <div class="portlet-title">
                                        <div class="caption">
                                            <i class="fa fa-search"></i>Search Engine Optimize
                                        </div>
                                        <div class="tools">
                                            <a href="javascript:;" class="collapse" data-original-title="" title=""></a>
                                        </div>
                                    </div>
                                    <div class="portlet-body form">
                                        <div class="form-body">
                                            <div class="row">
                                                <div class="form-group">
                                                    <label class="control-label col-md-2">Meta Title
                                                        <span class="required"> * </span>
                                                    </label>
                                                    <div class="col-md-10">
                                                        <input type="text" name="meta_title" id="meta_title"
                                                               data-required="1" class="form-control" required
                                                               placeholder="Enter Meta Title"
                                                               value="{{ $seoSel->meta_title ?? '' }}"
                                                               onkeyup="return metaTitleChange(this.value);"/>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label col-md-2">Meta Description
                                                        <span class="required"> * </span>
                                                    </label>
                                                    <div class="col-md-10">
                                <textarea name="meta_description" id="meta_description" rows="3" required
                                          placeholder="Enter Meta Description"
                                          style="width: 100%;"
                                          onkeyup="return metaDescriptionChange(this.value);">{{ $seoSel->meta_description ?? '' }}</textarea>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label col-md-2">Share Image
                                                        <span class="required"> * </span>
                                                    </label>
                                                    <div class="col-md-10">
                                                        <div class="fileinput fileinput-new" data-provides="fileinput">
                                                            <div class="fileinput-new thumbnail"
                                                                 style="width: 200px; height: 150px;">
                                                                <?php
                                                                $myfile = (isset($seoSel->seo_image)) ? $seoSel->seo_image : '';
                                                                ?>
                                                                @if (File::exists($myfile))
                                                                    <a data-toggle="lightbox"
                                                                       href="#demoLightbox_{{$seoSel->id}}"><img
                                                                            src="{!! url($myfile) !!}"
                                                                            alt="{{$seoSel->meta_title ?? '' }}"
                                                                            title="{{$seoSel->meta_title ?? '' }}"
                                                                            class="img-responsive"/></a>
                                                                    <div id="demoLightbox_{{$seoSel->id}}"
                                                                         class="lightbox fade" tabindex="-1"
                                                                         role="dialog" aria-hidden="true">
                                                                        <div class="lightbox-dialog">
                                                                            <div class="lightbox-content">
                                                                                <img src="{!! url($myfile) !!}">
                                                                                <div class="lightbox-caption">
                                                                                    {{$seoSel->meta_title ?? '' }}
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <input type="hidden" name="seo_image"
                                                                           value="{{ $myfile  }}">
                                                                @else
                                                                    <img src="{{ url(DEFAULT_IMAGE)}}"
                                                                         alt="{{ $seoSel->meta_title ?? '' }}"
                                                                         title="{{ $seoSel->meta_title ?? '' }}"/>
                                                                @endif
                                                            </div>
                                                            <div class="fileinput-preview fileinput-exists thumbnail"
                                                                 style="max-width: 200px; max-height: 150px;"></div>
                                                            <div>
                                          <span class="btn default btn-file" style="width: 200px;">
                                            <span class="fileinput-new"> Select share image </span>
                                            <span class="fileinput-exists"> Change </span>
                                            <input type="file" id="seo_image" name="seo_image"
                                                   data-allowed-file-extensions='["png", "jpg"]'/> </span>
                                                                <a href="javascript:;" class="btn red fileinput-exists"
                                                                   data-dismiss="fileinput"> Remove </a>
                                                            </div>
                                                            <div style="max-width: 500px; padding-top: 10px;">
                                                                Approprate Size : <span
                                                                    class="displaySize" style="color: #D06733;"> W:1140px , H:636px</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <hr>
                                                <div class="form-group">
                                                    <label class="control-label col-md-2">&nbsp;</label>
                                                    <div class="col-md-10">
                                                        <p class="default-seo-description">Setup meta title &amp;
                                                            description to make
                                                            your site easy to discovered on search engines such as
                                                            Google</p>
                                                    </div>
                                                </div>
                                                <label class="control-label col-md-2">Preview</label>
                                                <div class="col-md-10">
                                                    <div class="seo-preview">
                                                        <div class="existed-seo-meta">
                                                            <div class="page-url-seo ws-nm">
                                                                <a href="{{ url('/') }}"
                                                                   target="_blank"
                                                                   class="page-url-seo">{{ url('/') }}</a>
                                                            </div>
                                                            <span
                                                                class="metaTitleSeo meta-title-seo">{{ $seoSel->meta_title ?? '' }}</span>
                                                            <div class="ws-nm">
                                                                <span style="color: #70757a;">{{ \App\Libraries\Globallibrary::dateFormat_mjy(date('Y-m-d')) }}
                                                                    - <span
                                                                        class="metaDescriptionSeo meta-description-seo">{{ $seoSel->meta_description ?? '' }}</span></span>
                                                                <span class="page-description-seo"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-actions">
                        <div class="row">
                            <div class="col-md-offset-2 col-md-10">
                                <button type="submit" name="btn_submit" value="save" class="btn green">{{ $btn }}</button>
                                <a class="btn default" href="{{ URL::previous() }}">Cancel</a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- END FORM-->
            </div>
        </div>
    </div>
    {!! Form::close() !!}
@endsection

@section('script')
    <script src="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/jquery-validation/js/jquery.validate.min.js')}}"
            type="text/javascript"></script>
    <script src="{{url('resources/views/backend/seo/validation.js')}}" type="text/javascript"></script>
    <script src="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/bootstrap-fileinput/bootstrap-fileinput.js')}}"
            type="text/javascript"></script>
    <script src="{{url(RESOURCES_BACK_ASSETS.'/layouts/layout/scripts/bootstrap-lightbox.min.js')}}"
            type="text/javascript"></script>
    <script>
        $("#btnRefresh").click(function () {
            location.reload();
            toastr.success('Reloaded', '', positionsClass);
        });
    </script>
    <script>
        function metaTitleChange(meta_title) {
            $('.meta-title-seo').html(meta_title);
        }
        function metaDescriptionChange(meta_description) {
            $('span.meta-description-seo').html(meta_description);
        }
    </script>
@endsection
