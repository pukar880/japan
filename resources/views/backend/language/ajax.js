/**
 * Created by Dell on 2016-07-05.
 */

// AJAX STATUS CHANGE
$('#confirmStatus').on('show.bs.modal', function (e) {
    //e.preventDefault();
    var button = $(e.relatedTarget);
    //console.log(button.data('ids'));
    var ids = button.data('ids');
    var title = button.data('user');
    var status = button.data('status');
    // Pass form reference to modal for submission on yes/ok
    var form = $(e.relatedTarget).closest('form');
    $(this).find('.modal-footer #confirm').data('form', form);
    $("#hidden_id").val(ids);
    $(".hidden_title").html(' "' + title + '" ');
    $("#hidden_title").val(title);
    $("#hidden_status").val(status);
});
<!-- Form confirm (yes/ok) handler, submits form -->
$('#confirmStatus').find('.modal-footer #confirm_yes').on('click', function () {
    //$(this).data('form').submit();
    var id = $("#hidden_id").val();
    var hidden_title = $("#hidden_title").val();
    var status_val = $("#hidden_status").val();
    var thi = $(this);

    $.ajax({
        type: "POST",
        url: js_base_url+"/language/status_update",
        headers: {
            'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
        },
        data: "id=" + id + "&act=" + status_val,
        success: function (response) {
            $("#confirmStatus").modal("hide");
            if(response == 1){
                $("#status_place_"+id).replaceWith('<span id="status_place_'+id+'"><a class="stat font-green" href="#confirmStatus" data-status="0" data-ids="'+id+'" data-user="'+hidden_title+'" data-rel="status" data-toggle="modal" data-title="Status" data-message="Are you sure you want to change status for this Language ?"><span class="label label-sm label-success">Publish</span></a></span>');
            }else {
                $("#status_place_"+id).replaceWith('<span id="status_place_'+id+'"><a class="stat font-red-thunderbird" href="#confirmStatus" data-status="1" data-ids="'+id+'" data-user="'+hidden_title+'" data-rel="status" data-toggle="modal" data-title="Status" data-message="Are you sure you want to change status for this Language ?"><span class="label label-sm label-danger">Unpublish</span></a></span>');
            }
            toastr.success('Status has been successfully changed.', '', positionsClass);
        }
    });
});

// AJAX DEFAULT STATUS CHANGE
$('#confirmDefault_status').on('show.bs.modal', function (e) {
    //e.preventDefault();
    var button = $(e.relatedTarget);
    //console.log(button.data('ids'));
    var ids = button.data('ids');
    var title = button.data('user');
    var default_status = button.data('default_status');
    // Pass form reference to modal for submission on yes/ok
    var form = $(e.relatedTarget).closest('form');
    $(this).find('.modal-footer #confirm').data('form', form);
    $("#hidden_id").val(ids);
    $(".hidden_title").html(' "' + title + '" ');
    $("#hidden_title").val(title);
    $("#hidden_default_status").val(default_status);
});
<!-- Form confirm (yes/ok) handler, submits form -->
$('#confirmDefault_status').find('.modal-footer #confirm_yes').on('click', function () {
    //$(this).data('form').submit();
    var id = $("#hidden_id").val();
    var hidden_title = $("#hidden_title").val();
    var default_status_val = $("#hidden_default_status").val();
    var thi = $(this);

    $.ajax({
        type: "POST",
        url: js_base_url+"/language/default_status_update",
        headers: {
            'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
        },
        data: "id=" + id + "&act=" + default_status_val,
        success: function (response) {
            $("#confirmDefault_status").modal("hide");

            if(response.id == id && response.default_status == 1){
                $("#default_status_place_"+id).replaceWith('<span id="default_status_place_'+id+'"><a class="stat font-green" href="javascript:void(0);"><span class="label label-sm label-success">Default</span></a></span>');
            }else {
                $("#default_status_place_"+id).replaceWith('<span id="default_status_place_'+id+'"><a class="stat font-red-thunderbird" href="#confirmDefault_status" data-default_status="1" data-ids="'+id+'" data-user="'+hidden_title+'" data-rel="default_status" data-toggle="modal" data-title="Default Status" data-message="Are you sure you want to change default status for this Language ?"><span class="label label-sm label-danger">Not Default</span></a></span>');
            }
            $.each(response.inactive, function (key, val) {
                $("#default_status_place_"+val).replaceWith('<span id="default_status_place_'+val+'"><a class="stat font-red-thunderbird" href="#confirmDefault_status" data-default_status="1" data-ids="'+val+'" data-user="'+hidden_title+'" data-rel="default_status" data-toggle="modal" data-title="Default Status" data-message="Are you sure you want to change default status for this Language ?"><span class="label label-sm label-danger">Not Default</span></a></span>');
            });

            $.each(response.status, function (key, val) {
                if(val == 1){
                    $("#status_place_"+key).replaceWith('<span id="status_place_'+key+'"><a class="stat font-green" href="#confirmStatus" data-status="0" data-ids="'+key+'" data-user="'+hidden_title+'" data-rel="status" data-toggle="modal" data-title="Status" data-message="Are you sure you want to change status for this Language ?"><span class="label label-sm label-success">Publish</span></a></span>');
                }else {
                    $("#status_place_"+key).replaceWith('<span id="status_place_'+key+'"><a class="stat font-red-thunderbird" href="#confirmStatus" data-status="1" data-ids="'+key+'" data-user="'+hidden_title+'" data-rel="status" data-toggle="modal" data-title="Status" data-message="Are you sure you want to change status for this Language ?"><span class="label label-sm label-danger">Unpublish</span></a></span>');
                }
            });

            // $(".portlet-body").load(location.href + " .portlet-body", "");
            toastr.success('Default Status has been successfully changed.', '', positionsClass);
        }
    });
});

// AJAX DELETE BANNER
$('#confirmDelete').on('show.bs.modal', function (e) {
    //e.preventDefault();

    var button = $(e.relatedTarget);
    //console.log(button.data('ids'));
    var ids = button.data('ids');
    var user = button.data('user');

    // Pass form reference to modal for submission on yes/ok
    var form = $(e.relatedTarget).closest('form');
    $(this).find('.modal-footer #confirm').data('form', form);
    $("#hidden_id").val(ids);
    $(".hidden_title").html(' "' + user + '" ');
});
<!-- Form confirm (yes/ok) handler, submits form -->
$('#confirmDelete').find('.modal-footer #confirm_yes').on('click', function () {
    //$(this).data('form').submit();
    var id = $("#hidden_id").val();
    $.ajax({
        type: "POST",
        url: js_base_url+"/language/delete",
        headers: {
            'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
        },
        data: "id=" + id,
        success: function (msg) {
            $("#confirmDelete").modal("hide");
            $('#tr_' + id).fadeOut(300, 0, function () {
                $(this).remove();
            });
            toastr.success('Language has been successfully deleted.', '', positionsClass);
        }
    });


});
