<div class="modal fade bs-modal-sm" id="confirmStatus" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
                <h4 class="modal-title"><i class="fa fa-info-circle" style="color: #F9E491;"></i> <span class="modal_title"></span>
                </h4>
            </div>
            {{--<div class="modal-body"> Do you want to change status of <span class="hidden_title"></span> ?</div>--}}
            <div class="modal-body"> <span class="hidden_message"></span></div>
            <input type="hidden" id="hidden_id">
            <input type="hidden" id="hidden_title">
            <input type="hidden" id="hidden_status">
            <div class="modal-footer">
                <button type="button" class="btn green confirm_yes" id="confirm_yes"><i class="icon-check"></i> Yes
                </button>
                <button type="button" class="btn dark btn-outline" data-dismiss="modal"><i class="icon-close"></i>
                    No
                </button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
</div>