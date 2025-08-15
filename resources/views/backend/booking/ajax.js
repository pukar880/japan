/**
 * Created by Dell on 2016-07-05.
 */

// AJAX STATUS CHANGE
$("#confirmStatus").on("show.bs.modal", function (e) {
    //e.preventDefault();
    var button = $(e.relatedTarget);
    //console.log(button.data('ids'));
    var ids = button.data("ids");
    var title = button.data("user");
    var status = button.data("status");
    // Pass form reference to modal for submission on yes/ok
    var form = $(e.relatedTarget).closest("form");
    $(this).find(".modal-footer #confirm").data("form", form);
    $("#hidden_id").val(ids);
    $(".hidden_title").html(' "' + title + '" ');
    $("#hidden_title").val(title);
    $("#hidden_status").val(status);
});

$("#confirmStatus")
    .find(".modal-footer #confirm_yes")
    .on("click", function () {
        //$(this).data('form').submit();
        var id = $("#hidden_id").val();
        var hidden_title = $("#hidden_title").val();
        var status_val = $("#hidden_status").val();
        var thi = $(this);

        $.ajax({
            type: "POST",
            url: js_base_url + "/booking/status_update",
            headers: {
                "X-CSRF-Token": $('meta[name="csrf-token"]').attr("content"),
            },
            data: "id=" + id + "&act=" + status_val,
            success: function (response) {
                $("#confirmStatus").modal("hide");
                if (response == "Yes") {
                    $("#status_place_" + id).replaceWith(
                        '<span id="status_place_' +
                            id +
                            '"><a class="stat font-green" href="#confirmStatus" data-status="No" data-ids="' +
                            id +
                            '" data-user="' +
                            hidden_title +
                            '" data-rel="status" data-toggle="modal" data-title="Status" data-message="Are you sure you want to change status for this Booking ?"><span class="label label-sm label-success">Confirm</span></a></span>'
                    );
                } else {
                    $("#status_place_" + id).replaceWith(
                        '<span id="status_place_' +
                            id +
                            '"><a class="stat font-red-thunderbird" href="#confirmStatus" data-status="Yes" data-ids="' +
                            id +
                            '" data-user="' +
                            hidden_title +
                            '" data-rel="status" data-toggle="modal" data-title="Status" data-message="Are you sure you want to change status for this Booking ?"><span class="label label-sm label-danger">Pending</span></a></span>'
                    );
                }
                toastr.success(
                    "Status has been successfully changed.",
                    "",
                    positionsClass
                );
                location.reload();
            },
        });
    });

// AJAX DELETE BANNER
$("#confirmDelete").on("show.bs.modal", function (e) {
    //e.preventDefault();

    var button = $(e.relatedTarget);
    //console.log(button.data('ids'));
    var ids = button.data("ids");
    var user = button.data("user");

    // Pass form reference to modal for submission on yes/ok
    var form = $(e.relatedTarget).closest("form");
    $(this).find(".modal-footer #confirm").data("form", form);
    $("#hidden_id").val(ids);
    $(".hidden_title").html(' "' + user + '" ');
});
$("#confirmDelete")
    .find(".modal-footer #confirm_yes")
    .on("click", function () {
        //$(this).data('form').submit();
        var id = $("#hidden_id").val();
        $.ajax({
            type: "POST",
            url: js_base_url + "/booking/delete",
            headers: {
                "X-CSRF-Token": $('meta[name="csrf-token"]').attr("content"),
            },
            data: "id=" + id,
            success: function (msg) {
                $("#confirmDelete").modal("hide");
                $("#tr_" + id).fadeOut(300, 0, function () {
                    $(this).remove();
                });
                toastr.success(
                    "Booking has been successfully deleted.",
                    "",
                    positionsClass
                );
                location.reload();
            },
        });
    });

$("#confirmAddChargetoAdmin").on("show.bs.modal", function (e) {
    //e.preventDefault();
    var button = $(e.relatedTarget);
    // alert(button);
    // console.log(button.data('ids'));
    var ids = button.data("ids");
    var admin_ids = button.data("admin_ids");
    // var title = button.data('user');

    var supplier_charge_amt = button.data("supplier_charge_amt");
    var supplier_tolls_amt = button.data("supplier_tolls_amt");
    var supplier_parking_amt = button.data("supplier_parking_amt");
    // Pass form reference to modal for submission on yes/ok
    var form = $(e.relatedTarget).closest("form");
    $(this).find(".modal-footer #confirm").data("form", form);
    $(".hidden_booking_ids").html(ids);
    $("#hidden_booking_id").val(ids);
    $("#hidden_admin_ids").val(admin_ids);

    $("#supplier_charge_amt").val(supplier_charge_amt);
    $("#supplier_tolls_amt").val(supplier_tolls_amt);
    $("#supplier_parking_amt").val(supplier_parking_amt);
});

$("#confirmAddChargetoAdmin")
    .find(".modal-footer #confirm_yes")
    .on("click", function () {
        //$(this).data('form').submit();
        var id = $("#hidden_booking_id").val();
        var admin_ids = $("#hidden_admin_ids").val();
        // var hidden_title = $("#hidden_title").val();
        var supplier_charge_amt = $("#supplier_charge_amt").val();
        var supplier_tolls_amt = $("#supplier_tolls_amt").val();
        var supplier_parking_amt = $("#supplier_parking_amt").val();
        // var thi = $(this);

        // console.log(id);
        // console.log(admin_ids);
        // return false;

        if (confirm("Are you sure you want to update?")) {
            $.ajax({
                type: "POST",
                url: js_base_url + "/booking/supplier_charge_amount_update",
                headers: {"X-CSRF-Token": $('meta[name="csrf-token"]').attr("content"),},
                data:
                    "id=" +
                    id +
                    "&admin_ids=" +
                    admin_ids +
                    "&supplier_charge_amt=" +
                    supplier_charge_amt +
                    "&supplier_tolls_amt=" +
                    supplier_tolls_amt +
                    "&supplier_parking_amt=" +
                    supplier_parking_amt,
                success: function (response) {
                    $("#confirmAddChargetoAdmin").modal("hide");
                    toastr.success(
                        "Supplier charge amount has been successfully updated.",
                        "",
                        positionsClass
                    );
                    // location.reload();
                    window.location.href =
                        js_base_url + "/booking/invoice/" + id;
                },
            });
        } else {
            return false;
        }
    });

$("#confirmAddChargetoSupplierByDriver").on("show.bs.modal", function (e) {
    //e.preventDefault();
    var button = $(e.relatedTarget);
    // alert(button);
    // console.log(button.data('ids'));
    var ids = button.data("ids");
    // console.log(ids);
    // return false;
    var admin_ids = button.data("admin_ids");
    // var title = button.data('user');

    var driver_waiting_charge_amt = button.data("driver_waiting_charge_amt");
    var driver_additional_amt = button.data("driver_additional_amt");

    var driver_airport_transfer_charge = button.data(
        "driver_airport_transfer_charge"
    );
    var driver_disposal_charge = button.data("driver_disposal_charge");
    var driver_tolls_charge = button.data("driver_tolls_charge");
    var driver_parking_charge = button.data("driver_parking_charge");
    var driver_late_night_surcharge = button.data(
        "driver_late_night_surcharge"
    );
    var driver_early_morning_surcharge = button.data(
        "driver_early_morning_surcharge"
    );
    var driver_other_charge = button.data("driver_other_charge");
    var driver_tax = button.data("driver_tax");
    // Pass form reference to modal for submission on yes/ok
    var form = $(e.relatedTarget).closest("form");
    $(this).find(".modal-footer #confirm").data("form", form);
    $(".hidden_booking_ids").html(ids);
    $("#hidden_booking_id").val(ids);
    $("#hidden_admin_ids").val(admin_ids);

    $("#driver_waiting_charge_amt").val(driver_waiting_charge_amt);
    $("#driver_additional_amt").val(driver_additional_amt);

    $("#driver_airport_transfer_charge").val(driver_airport_transfer_charge);
    $("#driver_disposal_charge").val(driver_disposal_charge);
    $("#driver_tolls_charge").val(driver_tolls_charge);
    $("#driver_parking_charge").val(driver_parking_charge);
    $("#driver_late_night_surcharge").val(driver_late_night_surcharge);
    $("#driver_early_morning_surcharge").val(driver_early_morning_surcharge);
    $("#driver_other_charge").val(driver_other_charge);
    $("#driver_tax").val(driver_tax);
});

$("#confirmAddChargetoSupplierByDriver")
    .find(".modal-footer #confirm_yes")
    .on("click", function () {
        //$(this).data('form').submit();
        var id = $("#hidden_booking_id").val();
        var admin_ids = $("#hidden_admin_ids").val();
        // var hidden_title = $("#hidden_title").val();
        var driver_waiting_charge_amt = $("#driver_waiting_charge_amt").val();
        var driver_additional_amt = $("#driver_additional_amt").val();

        var driver_airport_transfer_charge = $(
            "#driver_airport_transfer_charge"
        ).val();
        var driver_disposal_charge = $("#driver_disposal_charge").val();
        var driver_tolls_charge = $("#driver_tolls_charge").val();
        var driver_parking_charge = $("#driver_parking_charge").val();
        var driver_late_night_surcharge = $(
            "#driver_late_night_surcharge"
        ).val();
        var driver_early_morning_surcharge = $(
            "#driver_early_morning_surcharge"
        ).val();
        var driver_other_charge = $("#driver_other_charge").val();
        var driver_tax = $("#driver_tax").val();
        // var thi = $(this);

        if (confirm("Are you sure you want to update?")) {
            // console.log(id);
            // console.log(admin_ids);
            // console.log(driver_waiting_charge_amt);
            // console.log(driver_additional_amt);
            // console.log(driver_airport_transfer_charge);
            // console.log(driver_disposal_charge);
            // console.log(driver_tolls_charge);
            // console.log(driver_parking_charge);
            // console.log(driver_late_night_surcharge);
            // console.log(driver_early_morning_surcharge);
            // console.log(driver_other_charge);
            // console.log(driver_tax);
            // return false;

            $.ajax({
                type: "POST",
                url: js_base_url + "/booking/driver_charge_amount_update",
                headers: {
                    "X-CSRF-Token": $('meta[name="csrf-token"]').attr(
                        "content"
                    ),
                },
                data:
                    "id=" +
                    id +
                    "&admin_ids=" +
                    admin_ids +
                    "&driver_waiting_charge_amt=" +
                    driver_waiting_charge_amt +
                    "&driver_additional_amt=" +
                    driver_additional_amt +
                    "&driver_airport_transfer_charge=" +
                    driver_airport_transfer_charge +
                    "&driver_disposal_charge=" +
                    driver_disposal_charge +
                    "&driver_tolls_charge=" +
                    driver_tolls_charge +
                    "&driver_parking_charge=" +
                    driver_parking_charge +
                    "&driver_late_night_surcharge=" +
                    driver_late_night_surcharge +
                    "&driver_early_morning_surcharge=" +
                    driver_early_morning_surcharge +
                    "&driver_other_charge=" +
                    driver_other_charge +
                    "&driver_tax=" +
                    driver_tax,
                success: function (response) {
                    $("#confirmAddChargetoSupplierByDriver").modal("hide");
                    toastr.success(
                        "Chauffeur extra charge amount has been successfully updated.",
                        "",
                        positionsClass
                    );
                    location.reload();
                    // window.location.href = js_base_url+"/booking/invoice/"+id;
                },
            });
        } else {
            return false;
        }
    });

$("#confirmAddChargetoPartner").on("show.bs.modal", function (e) {
    //e.preventDefault();
    var button = $(e.relatedTarget);
    //console.log(button.data('ids'));
    // alert(button.data('ids'));
    var ids = button.data("ids");
    var admin_ids = button.data("admin_ids");
    var partner_ids = button.data("partner_ids");
    var title = button.data("user");
    // Pass form reference to modal for submission on yes/ok
    var form = $(e.relatedTarget).closest("form");
    $(this).find(".modal-footer #confirm").data("form", form);
    $(".hidden_booking_ids").html(ids);
    $("#hidden_booking_id_admin").val(ids);
    $("#hidden_admin_ids_admin").val(admin_ids);
    $("#hidden_partner_ids_admin").val(partner_ids);
    $(".hidden_title_admin").html(' "' + title + '" ');
    $("#hidden_title_admin").val(title);
});
$("#confirmAddChargetoPartner")
    .find(".modal-footer #confirm_yes")
    .on("click", function () {
        //$(this).data('form').submit();
        var id = $("#hidden_booking_id_admin").val();
        var admin_ids = $("#hidden_admin_ids_admin").val();
        var partner_ids = $("#hidden_partner_ids_admin").val();
        var hidden_title = $("#hidden_title_admin").val();
        var admin_charge_amt = $("#admin_charge_amt").val();
        var thi = $(this);

        // console.log(id);
        // console.log(admin_ids);
        // return false;

        if (confirm("Are you sure you want to update?")) {
            $.ajax({
                type: "POST",
                url: js_base_url + "/booking/admin_charge_amount_update",
                headers: {
                    "X-CSRF-Token": $('meta[name="csrf-token"]').attr(
                        "content"
                    ),
                },
                data:
                    "id=" +
                    id +
                    "&admin_ids=" +
                    admin_ids +
                    "&partner_ids=" +
                    partner_ids +
                    "&admin_charge_amt=" +
                    admin_charge_amt,
                success: function (response) {
                    // console.log(response);
                    $("#confirmAddChargetoPartner").modal("hide");
                    toastr.success(
                        "Momento jP charge amount has been successfully updated.",
                        "",
                        positionsClass
                    );
                    // location.reload();
                    window.location.href =
                        js_base_url + "/booking/invoice/" + id;
                },
            });
        } else {
            return false;
        }
    });

$("#confirmPayment").on("show.bs.modal", function (e) {
    //e.preventDefault();
    var button = $(e.relatedTarget);
    //console.log(button.data('ids'));
    // alert(button.data('ids'));
    var ids = button.data("ids");
    var admin_ids = button.data("admin_ids");
    var partner_ids = button.data("partner_ids");
    var title = button.data("user");
    // var payment_status = button.data('payment_status');
    // Pass form reference to modal for submission on yes/ok
    var form = $(e.relatedTarget).closest("form");
    $(this).find(".modal-footer #confirm").data("form", form);
    $(".hidden_booking_ids").html(ids);
    $("#hidden_booking_id_admin").val(ids);
    $("#hidden_admin_ids_admin").val(admin_ids);
    $("#hidden_partner_ids_admin").val(partner_ids);
    $(".hidden_title_admin").html(' "' + title + '" ');
    $("#hidden_title_admin").val(title);
});
$("#confirmPayment")
    .find(".modal-footer #confirm_yes")
    .on("click", function () {
        //$(this).data('form').submit();
        var id = $("#hidden_booking_id_admin").val();
        var admin_ids = $("#hidden_admin_ids_admin").val();
        var partner_ids = $("#hidden_partner_ids_admin").val();
        var hidden_title = $("#hidden_title_admin").val();
        var payment_status_check = $("#payment_status_check").val();
        var thi = $(this);

        // console.log(id);
        // console.log(admin_ids);
        // return false;
        $.ajax({
            type: "POST",
            url: js_base_url + "/booking/payment_status_update",
            headers: {
                "X-CSRF-Token": $('meta[name="csrf-token"]').attr("content"),
            },
            data:
                "id=" +
                id +
                "&admin_ids=" +
                admin_ids +
                "&partner_ids=" +
                partner_ids +
                "&payment_status_check=" +
                payment_status_check,
            success: function (response) {
                // console.log(response);
                $("#confirmPayment").modal("hide");
                toastr.success(
                    "Payment Status has been successfully updated.",
                    "",
                    positionsClass
                );
                location.reload();
            },
        });
    });

$("#confirmUpdateAdminNote").on("show.bs.modal", function (e) {
    //e.preventDefault();
    var button = $(e.relatedTarget);
    //console.log(button.data('ids'));
    // alert(button.data('ids'));
    var ids = button.data("ids");
    var admin_ids = button.data("admin_ids");
    var partner_ids = button.data("partner_ids");
    var title = button.data("user");
    var admin_note = button.data("val");
    // Pass form reference to modal for submission on yes/ok
    var form = $(e.relatedTarget).closest("form");
    $(this).find(".modal-footer #confirm").data("form", form);
    $(".hidden_booking_ids").html(ids);

    $("#booking_id").html("");
    $("#hidden_booking_id_admin_note").val();
    $("#hidden_admin_ids_admin_note").val();
    $("#hidden_partner_ids_admin_note").val();
    $("#admin_note").val();

    $("#booking_id").html(ids);
    $("#hidden_booking_id_admin_note").val(ids);
    $("#hidden_admin_ids_admin_note").val(admin_ids);
    $("#hidden_partner_ids_admin_note").val(partner_ids);
    $("#admin_note").val(admin_note);
});
$("#confirmUpdateAdminNote")
    .find(".modal-footer #confirm_yes")
    .on("click", function () {
        //$(this).data('form').submit();
        var id = $("#hidden_booking_id_admin_note").val();
        var admin_ids = $("#hidden_admin_ids_admin_note").val();
        var partner_ids = $("#hidden_partner_ids_admin_note").val();
        // var hidden_title = $("#hidden_title_admin_note").val();
        var admin_note = $("#admin_note").val();
        var thi = $(this);

        // console.log(id);
        // console.log(admin_ids);
        // return false;
        $.ajax({
            type: "POST",
            url: js_base_url + "/booking/admin_note_update",
            headers: {
                "X-CSRF-Token": $('meta[name="csrf-token"]').attr("content"),
            },
            data:
                "id=" +
                id +
                "&admin_ids=" +
                admin_ids +
                "&partner_ids=" +
                partner_ids +
                "&admin_note=" +
                admin_note,
            success: function (response) {
                // console.log(response);
                $("#confirmUpdateAdminNote").modal("hide");
                toastr.success(
                    "Admin note has been successfully updated.",
                    "",
                    positionsClass
                );
                location.reload();
            },
        });
    });

$("#confirmAddPickupLocation")
    .find(".modal-footer #confirm_yes")
    .on("click", function () {
        //$(this).data('form').submit();
        // var exist_pick_up_location_id = $("#exist_pick_up_location_id").val();
        var location_name = $("#pick_up_location_name").val();
        if (location_name == "") {
            toastr.error("Location required.", "", "toast-top-right");
        } else {
            $.ajax({
                type: "POST",
                url: js_base_url + "/booking/ajax_add_location",
                headers: {
                    "X-CSRF-Token": $('meta[name="csrf-token"]').attr(
                        "content"
                    ),
                },
                data: "location_name=" + location_name,
                success: function (current_id) {
                    $("#confirmAddPickupLocation").modal("hide");
                    // console.log(current_id);
                    // return false;
                    if (current_id == 0) {
                        // warning_modal_show('Already Exist This Location.');
                        // return false;
                        toastr.error(
                            "Already Exist This Location.",
                            "",
                            "toast-top-right"
                        );
                    } else {
                        $("#pick_up_location_id optgroup")
                            .find("option")
                            .removeAttr("selected");
                        $("#pick_up_location_id optgroup").append(
                            '<option value="' +
                                current_id +
                                '" selected="">' +
                                location_name +
                                "</option>"
                        );
                        $(
                            "#pickup_location_multi_select .select2-selection__rendered"
                        ).replaceWith(
                            '<li class="select2-selection__choice" title="' +
                                location_name +
                                '">' +
                                location_name +
                                "</li>"
                        );
                        $(
                            "#pickup_location_multi_select .select2-search--inline"
                        ).remove();
                        // $("#message_container").append("<div class='alert alert-success alert-dismissable'><button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>Location has been successfully added. </div>");
                        toastr.success(
                            "Location has been successfully added.",
                            "",
                            "toast-top-right"
                        );
                    }
                },
            });
        }
    });

$("#confirmAddDropoffLocation")
    .find(".modal-footer #confirm_yes")
    .on("click", function () {
        //$(this).data('form').submit();
        // var exist_drop_off_location_id = $("#exist_drop_off_location_id").val();
        var location_name = $("#drop_off_location_name").val();
        if (location_name == "") {
            toastr.error("Location required.", "", "toast-top-right");
        } else {
            $.ajax({
                type: "POST",
                url: js_base_url + "/booking/ajax_add_location",
                headers: {
                    "X-CSRF-Token": $('meta[name="csrf-token"]').attr(
                        "content"
                    ),
                },
                data: "location_name=" + location_name,
                success: function (current_id) {
                    $("#confirmAddDropoffLocation").modal("hide");
                    // console.log(current_id);
                    // return false;
                    if (current_id == 0) {
                        // warning_modal_show('Already Exist This Location.');
                        // return false;
                        toastr.error(
                            "Already Exist This Location.",
                            "",
                            "toast-top-right"
                        );
                    } else {
                        $("#drop_off_location_id optgroup")
                            .find("option")
                            .removeAttr("selected");
                        $("#drop_off_location_id optgroup").append(
                            '<option value="' +
                                current_id +
                                '" selected="">' +
                                location_name +
                                "</option>"
                        );
                        $(
                            "#drop_off_location_multi_select .select2-selection__rendered"
                        ).replaceWith(
                            '<li class="select2-selection__choice" title="' +
                                location_name +
                                '">' +
                                location_name +
                                "</li>"
                        );
                        $(
                            "#drop_off_location_multi_select .select2-search--inline"
                        ).remove();
                        // $("#message_container").append("<div class='alert alert-success alert-dismissable'><button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>Location has been successfully added. </div>");
                        toastr.success(
                            "Location has been successfully added.",
                            "",
                            "toast-top-right"
                        );
                    }
                },
            });
        }
    });
