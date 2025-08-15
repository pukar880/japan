/**
 * Created by Dell on 2016-07-05.
 */

$("#btnRefresh").click(function() {
//            $('#data-table').DataTable().ajax.reload();
//            $(".portlet-body").load(location.href + " .portlet-body", "");
    location.reload();
    toastr.success('Reloaded', '', positionsClass);
});
function cache_clear(val) {
    // location.href = js_base_url + "/cache/" + val;
    $.ajax({
        type: "POST",
        url: js_base_url+"/cache/clear",
        headers: {
            'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
        },
        data: "slug=" + val,
        success: function (msg) {
            toastr.success(msg, '', positionsClass);
        }
    });

}
