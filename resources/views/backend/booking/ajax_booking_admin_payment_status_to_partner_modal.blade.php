<div class="modal fade bs-modal-lg" id="confirmPayment_{{$val->id }}" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
                <h4 class="modal-title"><i class="fa fa-info-circle" style="color: #F9E491;"></i> Admin Payment Status </h4>
            </div>
            <div class="modal-body">
                <div class="portlet blue-hoki box">
                    <div class="portlet-body">
                        <div class="row static-info">
                            <div class="col-md-5 name">Booking ID#:</div>
                            <div class="col-md-5 value"><span class="hidden_booking_ids_{{ $val->id }}"></span></div>
                        </div><hr>
                        <input type="hidden" id="hidden_booking_id_admin_{{ $val->id }}">
                        <input type="hidden" id="hidden_admin_ids_admin_{{ $val->id }}">
                        <input type="hidden" id="hidden_partner_ids_admin_{{ $val->id }}">
                        <div class="row static-info">
                            <div class="col-md-5 name">Admin Payment Status:</div>
                            <div class="col-md-5 value">
                                <select class="form-control select2me" name="payment_status_check" id="payment_status_check_{{ $val->id }}">
                                    <option value="1" @if(isset($val->payment_status) && $val->payment_status==1) selected @endif>Paid</option>
                                    <option value="0" @if(isset($val->payment_status) && $val->payment_status==0) selected @endif>Pending</option>
                                </select>
                            </div>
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
