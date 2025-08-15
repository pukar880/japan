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
        url: js_base_url+"/roles/status_update",
        headers: {
            'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
        },
        data: "id=" + id + "&act=" + status_val,
        success: function (response) {
            $("#confirmStatus").modal("hide");
            if(response == 1){
                $("#status_place_"+id).replaceWith('<span id="status_place_'+id+'"><a class="stat font-green" href="#confirmStatus" data-status="0" data-ids="'+id+'" data-user="'+hidden_title+'" data-rel="status" data-toggle="modal" data-title="Status" data-message="Are you sure you want to change status for this Category ?"><span class="label label-sm label-success">Publish</span></a></span>');
            }else {
                $("#status_place_"+id).replaceWith('<span id="status_place_'+id+'"><a class="stat font-red-thunderbird" href="#confirmStatus" data-status="1" data-ids="'+id+'" data-user="'+hidden_title+'" data-rel="status" data-toggle="modal" data-title="Status" data-message="Are you sure you want to change status for this Category ?"><span class="label label-sm label-danger">Unpublish</span></a></span>');
            }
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
    if(id == 1){
        $("#confirmDelete").modal("hide");
        toastr.error('You can not delete this role.', '', positionsClass);
    }else{
        $.ajax({
            type: "POST",
            url: js_base_url+"/roles/delete",
            headers: {
                'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
            },
            data: "id=" + id,
            success: function (response) {
                $("#confirmDelete").modal("hide");
                if(response == 'error') {
                    toastr.error('You can not delete this role.', '', positionsClass);
                }else{
                    $('#tr_' + id).fadeOut(300, 0, function () {
                        $(this).remove();
                    });
                    toastr.success('Role has been successfully deleted.', '', positionsClass);
                }
            }
        });
    }




});