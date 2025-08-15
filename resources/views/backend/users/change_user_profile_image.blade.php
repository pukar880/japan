@extends('backend.template.main_template')
@section('site_title')<title>{{ $title ?? config('app.name') }}</title>@endsection
@section('css')
    <link href="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/bootstrap-fileinput/bootstrap-fileinput.css')}}"
          rel="stylesheet"
          type="text/css"/>
    <style>
    </style>
@endsection

@section('content')
    @include('backend.flash_message.errors')
    @include('backend.flash_message.flash_message')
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
                        <span class="caption-subject bold uppercase"> {{$title ?? ''}} for ({{$user_name ?? ''}})</span>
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
                    {!! Form::open(['class'=>'form-horizontal','id'=>'change_user_profile_image','method'=>'post', 'enctype'=>"multipart/form-data"]) !!}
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
                                        <?php $myfile = (isset($userSel->image)) ? $userSel->image : ''?>

                                        @if (File::exists($myfile))
                                            <img src="{!! url($myfile) !!}"
                                                 alt=""/>
                                            <input type="hidden" name="image"
                                                   value="{{ $myfile ?? 'default' }}">

                                        @else
                                            <img src="{{ url(DEFAULT_IMAGE)}}"
                                                 alt=""/>
                                        @endif
                                    </div>
                                    <div class="fileinput-preview fileinput-exists thumbnail"
                                         style="max-width: 324px; max-height: 150px;"></div>
                                    <div>
                                          <span class="btn default btn-file" style="width: 200px;">
                                            <span class="fileinput-new"> Select image </span>
                                            <span class="fileinput-exists"> Change </span>
                                            <input type="file" id="img" name="image"
                                                   data-allowed-file-extensions='["png", "jpg"]'/> </span>
                                        <a href="javascript:;" class="btn red fileinput-exists"
                                           data-dismiss="fileinput"> Remove </a>
                                    </div>
                                    <div style="max-width: 500px; padding-top: 10px;"> Note : <span class="approprate_size">The image must be a file of type: jpeg, png, jpg.</span></div>
                                    <div style="max-width: 500px; padding-top: 10px;"> Approprate Size : <span class="approprate_size">W:324px, H:150px </span></div>
                                </div>
                            </div>
                        </div>

                        <div class="form-actions">
                            <div class="row">
                                <div class="col-md-offset-3 col-md-9">
                                    <button type="submit" class="btn green">{{ $btn }}</button>
                                    <a class="btn default" href="{{ URL::previous() }}">Back</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    {!! Form::close() !!}
                            <!-- END FORM-->
                    <!-- END VALIDATION STATES-->
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/bootstrap-fileinput/bootstrap-fileinput.js')}}"
            type="text/javascript"></script>
    <script src="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/jquery-validation/js/jquery.validate.min.js')}}"
            type="text/javascript"></script>

    <script>
        var FormValidation = function () {
            i = function () {
                var e = $("#change_user_profile_image"), r = $(".alert-danger", e), i = $(".alert-success", e);
                e.validate({
                    errorElement: "span",
                    errorClass: "help-block help-block-error",
                    focusInvalid: !1,
                    ignore: "",
                    rules: {
                        image: {required: !0}
                    },
                    messages: {
                        image: {required: "Please select the profile image"}
//                        service: {
//                            required: "Please select  at least 2 types of Service",
//                            minlength: jQuery.validator.format("Please select  at least {0} types of Service")
//                        },
//                        retype_password: {
//                            equalTo: "Please type the same password again"
//                        }

                    },
                    errorPlacement: function (e, r) {
                        r.parent(".input-group").size() > 0 ? e.insertAfter(r.parent(".input-group")) : r.attr("data-error-container") ? e.appendTo(r.attr("data-error-container")) : r.parents(".radio-list").size() > 0 ? e.appendTo(r.parents(".radio-list").attr("data-error-container")) : r.parents(".radio-inline").size() > 0 ? e.appendTo(r.parents(".radio-inline").attr("data-error-container")) : r.parents(".checkbox-list").size() > 0 ? e.appendTo(r.parents(".checkbox-list").attr("data-error-container")) : r.parents(".checkbox-inline").size() > 0 ? e.appendTo(r.parents(".checkbox-inline").attr("data-error-container")) : e.insertAfter(r)
                    },
                    invalidHandler: function (e, t) {
                        i.hide(), r.show(), App.scrollTo(r, -200)
                    },
                    highlight: function (e) {
                        $(e).closest(".form-group").addClass("has-error")
                    },
                    unhighlight: function (e) {
                        $(e).closest(".form-group").removeClass("has-error")
                    },
                    success: function (e) {
                        e.closest(".form-group").removeClass("has-error")
                    },
                    submitHandler: function (e) {
                        i.show(), r.hide(), e[0].submit()
                    }
                })
            }
            return {
                init: function () {
                    i()
                }
            }
        }();
        jQuery(document).ready(function () {
            FormValidation.init()
        });
        //end of custom jquery validation Checkfromdate
    </script>

@endsection
