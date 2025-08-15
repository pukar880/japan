<div class="modal fade bs-modal-lg" id="confirmUpdateAdminNote" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
                <h4 class="modal-title"><i class="fa fa-info-circle" style="color: #F9E491;"></i> Admin Note </h4>
            </div>
            <div class="modal-body">
                <div class="portlet blue-hoki box">
                    <div class="portlet-body">

                        <div class="row static-info">
                            <div class="col-md-5 name">Booking ID#:</div>
                            <div class="col-md-5 value"><span id="booking_id">{{ $val->id ?? '' }}</span></div>
                        </div><hr>
                        <input type="hidden" id="hidden_booking_id_admin_note">
                        <input type="hidden" id="hidden_admin_ids_admin_note">
                        <input type="hidden" id="hidden_partner_ids_admin_note">
                        <div class="row static-info">
                            <div class="col-md-5 name">Admin Note:</div>
                            <div class="col-md-5 value"><input type="text" name="admin_note" id="admin_note" value="{{ $val->admin_note ?? '' }}" class="form-control"></div>
                        </div><hr>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn green confirm_yes" id="confirm_yes" data-backdrop="static"
                        data-keyboard="false"><i class="fa fa-check"></i> Yes
                </button>
                <button type="button" class="btn dark btn-outline" data-dismiss="modal"><i class="icon-close"></i>
                    Cancel
                </button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
</div>
