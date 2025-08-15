<div class="row">
    <div class="col-md-5 col-sm-5">
        <div class="dataTables_info" id="data-table_info" role="status" aria-live="polite">Showing {{$driver_process_status->currentPage()}} to {{$driver_process_status->count()}} of {{$driver_process_status->total()}}
            records
        </div>
    </div>
    <div class="col-md-7 col-sm-7">
        <div class="dataTables_paginate paging_bootstrap_number" id="data-table_paginate">
            <ul class="pagination" style="visibility: visible;">
                <li class="prev disabled"><a href="#" title="Prev"><i class="fa fa-angle-left"></i></a></li>
                <li class="active"><a href="#">1</a></li>
                <li class="next disabled"><a href="#" title="Next"><i class="fa fa-angle-right"></i></a></li>
            </ul>
        </div>
    </div>
</div>