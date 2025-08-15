/**
 * Created by Dell on 2016-07-05.
 */
var FormValidation = function () {
     i = function () {
        var e = $("#system_info_file"), r = $(".alert-danger", e), i = $(".alert-success", e);
        e.validate({
            errorElement: "span",
            errorClass: "help-block help-block-error",
            focusInvalid: !1,
            ignore: "",
            rules: {
                features_image: {required: !0},
                config_name: {required: !0},
                config_caption: {required: !0},
                width: {required: !0},
                height: {required: !0},
                status: {required: !0}
            },
            messages: {
                features_image: {required: "Please upload the image file"},
                config_name: {required: "Please enter the config name"},
                config_caption: {required: "Please enter the config caption"},
                width: {required: "Please enter the width"},
                height: {required: "Please enter the height"},
                service: {
                    required: "Please select  at least 2 types of Service",
                    minlength: jQuery.validator.format("Please select  at least {0} types of Service")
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