/**
 * Created by Dell on 2016-07-05.
 */

// AJAX DELETE BANNER
$('#confirmDeletePageLimit').on('show.bs.modal', function (e) {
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
$('#confirmDeletePageLimit').find('.modal-footer #confirm_yes').on('click', function () {
    //$(this).data('form').submit();
    var id = $("#hidden_id").val();
    $.ajax({
        type: "POST",
        url: js_base_url+"/page_limit/delete",
        headers: {
            'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
        },
        data: "id=" + id,
        success: function (msg) {
            $("#confirmDeletePageLimit").modal("hide");
            // return false;
            $('#tr_' + id).fadeOut(300, 0, function () {
                $(this).remove();
            });
            toastr.success('Limit no. has been successfully deleted.', '', positionsClass);
        }
    });


});