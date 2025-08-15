/**
 * Created by Dell on 2016-07-05.
 */

var FormValidation = function () {
     i = function () {
        var e = $("#booking"), r = $(".alert-danger", e), i = $(".alert-success", e);
        e.validate({
            errorElement: "span",
            errorClass: "help-block help-block-error",
            focusInvalid: !1,
            ignore: "",
            rules: {
                partner_id: {required: !0},
                body_style_type_id: {required: !0},
                vehicle_type_id: {required: !0},
                vehicle_info_id: {required: !0},
                pick_up_date: {required: !0},
                pick_up_time: {required: !0},
                pick_up_location_id: {required: !0},
                drop_off_location_id: {required: !0},
                no_of_passengers: {required: !0},
                driver_id: {required: !0},
                c_first_name: {required: !0},
                c_last_name: {required: !0}
            },
            messages: {
                partner_id: {required: "Please select a Partner"},
                vehicle_type_id: {required: "Please select a Vehicle Type"},
                vehicle_info_id: {required: "Please select a Vehicle"},
                pick_up_date: {required: "Please select a Pick Up Date"},
                pick_up_time: {required: "Please select a Pick Up Time"},
                pick_up_location_id: {required: "Please select a Pick Up Location"},
                drop_off_location_id: {required: "Please select a Drop Off Location"},
                no_of_passengers: {required: "Please enter the no. of PAX"},
                driver_id: {required: "Please select a Chauffeur"},
                c_first_name: {required: "Please enter the Passnenger first name"},
                c_last_name: {required: "Please enter the Passnenger last name"}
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