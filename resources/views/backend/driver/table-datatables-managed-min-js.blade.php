<script>
    var TableDatatablesManaged = function () {
        var
                a = function () {
                    var e = $("#data-table");
                    App.getViewPort().width < App.getResponsiveBreakpoint("md") ? $(".page-header").hasClass("page-header-fixed-mobile") && (a = $(".page-header").outerHeight(!0)) : $(".page-header").hasClass("navbar-fixed-top") && (a = $(".page-header").outerHeight(!0));
                    e.dataTable({
                        fixedHeader: {header: !0, footer: !0, headerOffset: a},
                        autoWidth: true,
                        order: [[2, "asc"]],
                        // aLengthMenu: [[5, 15, 20, -1], [5, 15, 20, "All"]],
                         iDisplayLength: {{$limit}},
                        orderClasses: false,
                        columnDefs: [
                            {targets: [0, 1, 9], orderable: false}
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
                            processing: ""
                        }
                    });

                    jQuery("#data-table_wrapper");
                    e.find(".group-checkable").change(function () {
                        var e = jQuery(this).attr("data-set"), a = jQuery(this).is(":checked");
                        // console.log($('.row_sel:checked').length);
                        // console.log(e);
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