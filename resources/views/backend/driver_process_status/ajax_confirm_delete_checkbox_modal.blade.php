<div id="deleteMessageBox" class="modal fade" tabindex="-1" data-width="200">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
                <h4 class="modal-title">Permanent Delete</h4>
            </div>

            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        {{--<h4>Message</h4>--}}
                        <span class="hidden_selected_row"></span>
                        <p>Are you sure want to delete selected chauffeur process status rows ?</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn green confirm_yes" id="confirm_yes" data-backdrop="static"
                        data-keyboard="false"><i class="fa fa-check"></i> Yes
                </button>
                <button type="button" class="btn dark btn-outline" data-dismiss="modal"><i class="icon-close"></i>
                    No
                </button>
            </div>
        </div>
    </div>
</div>