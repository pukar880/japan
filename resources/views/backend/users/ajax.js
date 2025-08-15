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
    var modal_title = button.data('title');
    var message = button.data('message');
    var status = button.data('status');
    // Pass form reference to modal for submission on yes/ok
    var form = $(e.relatedTarget).closest('form');
    $(this).find('.modal-footer #confirm').data('form', form);
    $("#hidden_id").val(ids);
    // $(".hidden_title").html(' "' + title + '" ');
    $(".modal_title").html(modal_title);
    $(".hidden_message").html(message);
    $("#hidden_title").val(title);
    $("#hidden_status").val(status);
});
<!-- Form confirm (yes/ok) handler, submits form -->
$('#confirmStatus').find('.modal-footer #confirm_yes').on('click', function () {
    //$(this).data('form').submit();
    var id = $("#hidden_id").val();
    var hidden_title = $("#hidden_title").val();
    var status_val = $("#hidden_status").val();
    // console.log(id);
    // console.log(status_val);
    // return false;
    $.ajax({
        type: "POST",
        url: js_base_url+"/user/status_update",
        headers: {
            'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
        },
        data: "id=" + id + "&act=" + status_val,
        success: function (response) {
            $("#confirmStatus").modal("hide");
            if(response == 1){
                $("#status_place_"+id).replaceWith('<span id="status_place_'+id+'"><a class="stat font-green" href="#confirmStatus" data-status="0" data-ids="'+id+'" data-user="'+hidden_title+'" data-rel="status" data-toggle="modal" data-title="Change Status" data-message="Are you sure you want to change status for this User '+hidden_title+' ?"><span class="label label-sm label-success">Active</span></a></span>');
                $("#action_place_"+id).replaceWith('<span id="action_place_'+id+'"><a href="#confirmStatus" data-status="0" data-ids="'+id+'" data-user="'+hidden_title+'" data-rel="delete" data-toggle="modal" data-title="Terminate '+hidden_title+' ?" data-message="Are you sure you want to terminate for this User '+hidden_title+' ?"><i class="fa fa-trash"></i> Terminate</a></span>');
            }else {
                $("#status_place_"+id).replaceWith('<span id="status_place_'+id+'"><a class="stat font-red-thunderbird" href="#confirmStatus" data-status="1" data-ids="'+id+'" data-user="'+hidden_title+'" data-rel="status" data-toggle="modal" data-title="Change Status" data-message="Are you sure you want to change status for this User '+hidden_title+' ?"><span class="label label-sm label-danger">Inactive</span></a></span>');
                $("#action_place_"+id).replaceWith('<span id="action_place_'+id+'"><a href="#confirmStatus" data-status="1" data-ids="'+id+'" data-user="'+hidden_title+'" data-rel="restore" data-toggle="modal" data-title="Restore '+hidden_title+' ?" data-message="Are you sure you want to restore for this User '+hidden_title+' ?"><i class="fa fa-refresh"></i> Restore</a></span>');
            }
            // $(".portlet-body").load(location.href + " .portlet-body", "");
            toastr.success('Status has been successfully changed.', '', positionsClass);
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
        url: js_base_url + "/user/delete",
        headers: {
            'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
        },
        data: "id=" + id,
        success: function (response) {
            $("#confirmDelete").modal("hide");
            if(response == 1){
                // $("#message_container").append("<div class='alert alert-danger alert-dismissable'><button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>You can not delete this super admin. </div>");
                // setTimeout(function () {
                //     $(".alert").slideUp(500)
                // }, 5000);
                //window.location.reload();
                toastr.error('You can not delete this super admin.', '', positionsClass);
            }else{
                $('#tr_' + id).fadeOut(300, 0, function () {
                    $(this).remove();
                });
                // $("#message_container").append("<div class='alert alert-success alert-dismissable'><button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>User has been successfully deleted. </div>");
                // setTimeout(function () {
                //     $(".alert").slideUp(500)
                // }, 5000);
                //window.location.reload();
                toastr.success('User has been successfully deleted.', '', positionsClass);
            }

        }
    });


});