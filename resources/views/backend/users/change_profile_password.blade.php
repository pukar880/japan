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
                    {!! Form::open(['class'=>'form-horizontal','id'=>'change_profile_password','method'=>'post']) !!}
                    <div class="form-body">
                        <div class="alert alert-danger display-hide">
                            <button class="close" data-close="alert"></button>
                            You have some form errors. Please check below.
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-2">Old Password
                                <span class="required"> * </span>
                            </label>
                            <div class="col-md-10">
                                <input type="password" name="old_password" data-required="1" class="form-control"
                                       placeholder="Enter Old Password" required/>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-2">New Password
                                <span class="required"> * </span>
                            </label>
                            <div class="col-md-10">
                                <input type="password" name="new_password" id="new_password" data-required="1"
                                       class="form-control" placeholder="Enter New Password" required/>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-2">Re-Type Password
                                <span class="required"> * </span>
                            </label>
                            <div class="col-md-10">
                                <input type="password" name="retype_password" id="retype_password" data-required="1"
                                       class="form-control" placeholder="Re-Type New Password" required/>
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
    <script src="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/jquery-validation/js/jquery.validate.min.js')}}"
            type="text/javascript"></script>
    <script>
        $.validator.addMethod("checkpassword",
                function (value, element) {
                    var getresponse = function () {
                        var tmp = null;
                        $.ajax({
                            async: false,
                            global: false,
                            type: "POST",
                            url: "{!! url(ADMIN.'/user/checkpassword') !!}",
                            headers: {
                                'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: {'old_password': value},
                            'success': function (data) {
                                tmp = data;
                            },
                            'error': function (data) {
                                tmp = 'false';
                            }
                        });
                        return tmp;
                    }();
                    if (getresponse == 'false') {
                        return false;
                    }
                    else {
                        return true;
                    }
                    //   return false;
                },
                "Old Password is incorrect."
        );


        var FormValidation = function () {
            i = function () {
                var e = $("#change_profile_password"), r = $(".alert-danger", e), i = $(".alert-success", e);
                e.validate({
                    errorElement: "span",
                    errorClass: "help-block help-block-error",
                    focusInvalid: !1,
                    ignore: "",
                    rules: {
                        old_password: {
                            required: !0,
                            checkpassword: !0
                        },
                        new_password: {required: !0},
                        retype_password: {
                            required: !0,
                            equalTo: "#new_password"
                        }

                    },
                    messages: {
                        membership: {required: "Please select a Membership type"},
                        service: {
                            required: "Please select  at least 2 types of Service",
                            minlength: jQuery.validator.format("Please select  at least {0} types of Service")
                        },
                        retype_password: {
                            equalTo: "Please type the same password again"
                        }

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
