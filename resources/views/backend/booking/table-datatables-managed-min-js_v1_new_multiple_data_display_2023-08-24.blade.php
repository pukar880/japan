<?php
if(isset($login_role_id) && in_array($login_role_id,[1,2,6])){
    $ordering = 6;
    $ordering2 = 1;
    $targets = 11;
}
elseif(isset($login_role_id) && in_array($login_role_id,[1,2,6]) && $segment_3 == 'completed'){
    $ordering = 6;
    $ordering2 = 1;
    $targets = 13;
}
elseif(isset($login_role_id) && in_array($login_role_id,[3])){
    $ordering = 5;
    $ordering2 = 1;
    $targets = 8;
}
elseif(isset($login_role_id) && in_array($login_role_id,[3]) && $segment_3 == 'completed'){
    $ordering = 5;
    $ordering2 = 1;
    $targets = 9;
}
elseif(isset($login_role_id) && in_array($login_role_id,[4])){
    $ordering = 5;
    $ordering2 = 1;
    $targets = 8;
}
elseif(isset($login_role_id) && in_array($login_role_id,[5])){
    $ordering = 5;
    $ordering2 = 1;
    $targets = 8;
}
elseif(isset($login_role_id) && in_array($login_role_id,[5]) && $segment_3 == 'completed'){
    $ordering = 5;
    $ordering2 = 1;
    $targets = 9;
}
else{
    $ordering = 6;
    $ordering2 = 1;
    $targets = 11;
}


?>

<script>
    var TableDatatablesManaged = function () {
        var a = function () {
                    var e = $("#data-table");
                    App.getViewPort().width < App.getResponsiveBreakpoint("md") ? $(".page-header").hasClass("page-header-fixed-mobile") && (a = $(".page-header").outerHeight(!0)) : $(".page-header").hasClass("navbar-fixed-top") && (a = $(".page-header").outerHeight(!0));
                    var oTable = e.dataTable({
                        fixedHeader: {header: !0, footer: !0, headerOffset: a},
                        autoWidth: true,
                        // order: [[{{ $ordering }}, "asc"],[{{ $ordering2 }}, "desc"]],
                        order: [[{{ $ordering }}, "asc"]],
                        // aLengthMenu: [[5, 15, 20, -1], [5, 15, 20, "All"]],
                         iDisplayLength: {{$limit}},
                        orderClasses: false,
                        columnDefs: [
                            {targets: [0, {{$targets}}], orderable: false}
                        ],
                        language: {
                            aria: {
                                sortAscending: ": activate to sort column ascending",
                                sortDescending: ": activate to sort column descending"
                            },
                            emptyTable: "No data available in table",
                            info: "Showing _START_ to _END_ of _TOTAL_ records",
                            infoEmpty: "No entries found",
                            infoFiltered: "(filtered1 from _MAX_ total records)",
                            lengthMenu: "_MENU_ records",
                            search: "Search:",
                            zeroRecords: "No matching records found",
                            processing: "loading"
                        },

                        buttons: [
                            { extend: 'print', className: 'btn dark btn-outline' },
                            { extend: 'copy', className: 'btn red btn-outline' },
                            { extend: 'pdf', className: 'btn green btn-outline' },
                            { extend: 'excel', className: 'btn yellow btn-outline ' },
                            { extend: 'csv', className: 'btn purple btn-outline ' },
                            { extend: 'colvis', className: 'btn dark btn-outline', text: 'Columns'},
                            {
                                text: 'Reload',
                                className: 'btn default',
                                action: function ( e, dt, node, config ) {
                                    //dt.ajax.reload();
//                                    alert('Custom Button Reload here');
                                    location.reload();
                                    toastr.success('Reloaded', '', positionsClass);
                                }
                            }
                        ],

//                        buttons: [
//                            { extend: 'print', className: 'btn default' },
//                            { extend: 'copy', className: 'btn default' },
//                            { extend: 'pdf', className: 'btn default' },
//                            { extend: 'excel', className: 'btn default' },
//                            { extend: 'csv', className: 'btn default' },
//                            {
//                                text: 'Reload',
//                                className: 'btn default',
//                                action: function ( e, dt, node, config ) {
//                                    //dt.ajax.reload();
//                                    alert('Custom Button');
//                                }
//                            }
//                        ],
                        // setup responsive extension: http://datatables.net/extensions/responsive/
//                        responsive: true,
//                        "dom": "<'row' <'col-md-12'B>><'row'<'col-md-6 col-sm-12'l><'col-md-6 col-sm-12'f>r><'table-scrollable't><'row'<'col-md-5 col-sm-12'i><'col-md-7 col-sm-12'p>>",
                    });

                    $('#data_table_tools > li > a.tool-action').on('click', function() {
                        var action = $(this).attr('data-action');
                        oTable.DataTable().button(action).trigger();
                    });

                    jQuery("#data-table_wrapper");
                    e.find(".group-checkable").change(function () {
                        var e = jQuery(this).attr("data-set"), a = jQuery(this).is(":checked");
                        jQuery(e).each(function () {
                            a ? $(this).prop("checked", !0) : $(this).prop("checked", !1)
                        }), jQuery.uniform.update(e);

                        if($('.row_sel:checked').length > 0){
                            $('.selectedItemsNumber').show();
                            $('.selectedItemsNumber').html($('.row_sel:checked').length + ' rows selected');
                            $('.delete_option').show();
                        }else {
                            $('.selectedItemsNumber').hide();
                            $('.delete_option').hide();
                        }
                    })
                };
        return {
            init: function () {
                jQuery().dataTable && (a())
            }
        }
    }();
    App.isAngularJsApp() === !1 && jQuery(document).ready(function () {
        TableDatatablesManaged.init()
    });
</script>
