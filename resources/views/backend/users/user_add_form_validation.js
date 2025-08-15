/**
 * Created by Dell on 2016-07-05.
 */

//custom validation rule - text only




var FormValidation = function () {
    i = function () {
        var e = $("#add_user"), r = $(".alert-danger", e), i = $(".alert-success", e);
        e.validate({
            errorElement: "span",
            errorClass: "help-block help-block-error",
            focusInvalid: !1,
            ignore: "",
            rules: {
                name: {required: !0},
                email: {
                    // required: !0,
                    email: true
                },
                contact_no: {required: !0},
                password: {required: !0},
                retype_password: {
                    required: !0,
                    equalTo: "#password"
                },
                role_id: { required: !0},
                status: { required: !0}
            },
            messages: {
                name: {required: "Enter the name"},
                email: {required: "Enter the valid email"},
                contact_no: {required: "Enter the valid contact no."},
                role_id: {required: "Select Role"},
                status: {required: "Select Status"},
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