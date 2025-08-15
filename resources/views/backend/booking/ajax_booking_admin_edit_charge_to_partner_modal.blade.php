<div class="modal fade bs-modal-lg" id="confirmAddChargetoPartner_{{$bookingSel->id }}" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
                <h4 class="modal-title"><i class="fa fa-info-circle" style="color: #F9E491;"></i> Edit Basic Charge Amount </h4>
            </div>
            <div class="modal-body">
                <div class="portlet blue-hoki box">
                    <div class="portlet-body">
                        <div class="row static-info">
                            <div class="col-md-10 name">Booking ID#:</div>
                            <div class="col-md-2 value"><span class="hidden_booking_ids_{{ $bookingSel->id }}"></span></div>
                        </div><hr>
                        <input type="hidden" id="hidden_booking_id_admin_{{ $bookingSel->id }}">
                        <input type="hidden" id="hidden_admin_ids_admin_{{ $bookingSel->id }}">
                        <input type="hidden" id="hidden_partner_ids_admin_{{ $bookingSel->id }}">
                        <div class="row static-info">
                            <div class="col-md-10 name"><strong>Services/Charges</strong></div>
                            <div class="col-md-2 value"><strong>Cost</strong></div>
                        </div><hr>
                        <div class="row static-info">
                            @if (in_array(Auth::user()->role_id,[1,2,6]))
                            <div class="col-md-10 name">Basic Charge Amount:</div>
                            <div class="col-md-2 value"><input type="number" name="admin_charge_amt" id="acp_admin_charge_amt_{{ $bookingSel->id }}" value="{{$bookingSel->admin_charge_amt ?? '' }}" class="form-control" required>&nbsp;</div>
                            @endif                            
                            <div class="col-md-10">Supplier Charge Amount:</div>
                            <div class="col-md-2"><input type="number" name="supplier_charge_amt" id="acp_supplier_charge_amt_{{$bookingSel->id }}" value="{{ $bookingSel->supplier_charge_amt ?? 0 }}" class="form-control" required>&nbsp;</div>
                            <div class="col-md-10"><input type="text" name="driver_waiting_charge_amt_title" id="acp_supplier_driver_waiting_charge_amt_title_{{$bookingSel->id }}" value="{{ $bookingSel->driver_waiting_charge_amt_title ?? '' }}" class="form-control">&nbsp;</div>
                            <div class="col-md-2"><input type="number" name="driver_waiting_charge_amt" id="acp_supplier_driver_waiting_charge_amt_{{$bookingSel->id }}" value="{{ $bookingSel->driver_waiting_charge_amt ?? 0 }}" class="form-control"></div>
                            <div class="col-md-10"><input type="text" name="driver_additional_amt_title" id="acp_supplier_driver_additional_amt_title_{{$bookingSel->id }}" value="{{ $bookingSel->driver_additional_amt_title ?? '' }}" class="form-control">&nbsp;</div>
                            <div class="col-md-2"><input type="number" name="driver_additional_amt" id="acp_supplier_driver_additional_amt_{{$bookingSel->id }}" value="{{ $bookingSel->driver_additional_amt ?? 0 }}" class="form-control"></div>
                            <div class="col-md-10"><input type="text" name="driver_airport_transfer_charge_title" id="acp_supplier_driver_airport_transfer_charge_title_{{$bookingSel->id }}" value="{{ $bookingSel->driver_airport_transfer_charge_title ?? '' }}" class="form-control">&nbsp;</div>
                            <div class="col-md-2"><input type="number" name="driver_airport_transfer_charge" id="acp_supplier_driver_airport_transfer_charge_{{$bookingSel->id }}" value="{{ $bookingSel->driver_airport_transfer_charge ?? 0 }}" class="form-control"></div>
                            <div class="col-md-10"><input type="text" name="driver_disposal_charge_title" id="acp_supplier_driver_disposal_charge_title_{{$bookingSel->id }}" value="{{ $bookingSel->driver_disposal_charge_title ?? '' }}" class="form-control">&nbsp;</div>
                            <div class="col-md-2"><input type="number" name="driver_disposal_charge" id="acp_supplier_driver_disposal_charge_{{$bookingSel->id }}" value="{{ $bookingSel->driver_disposal_charge ?? 0 }}" class="form-control"></div>
                            <div class="col-md-10"><input type="text" name="driver_tolls_charge_title" id="acp_supplier_driver_tolls_charge_title_{{$bookingSel->id }}" value="{{ $bookingSel->driver_tolls_charge_title ?? '' }}" class="form-control">&nbsp;</div>
                            <div class="col-md-2"><input type="number" name="driver_tolls_charge" id="acp_supplier_driver_tolls_charge_{{$bookingSel->id }}" value="{{ $bookingSel->driver_tolls_charge ?? 0 }}" class="form-control"></div>
                            <div class="col-md-10"><input type="text" name="driver_parking_charge_title" id="acp_supplier_driver_parking_charge_title_{{$bookingSel->id }}" value="{{ $bookingSel->driver_parking_charge_title ?? '' }}" class="form-control">&nbsp;</div>
                            <div class="col-md-2"><input type="number" name="driver_parking_charge" id="acp_supplier_driver_parking_charge_{{$bookingSel->id }}" value="{{ $bookingSel->driver_parking_charge ?? 0 }}" class="form-control"></div>
                            <div class="col-md-10"><input type="text" name="driver_late_night_surcharge_title" id="acp_supplier_driver_late_night_surcharge_title_{{$bookingSel->id }}" value="{{ $bookingSel->driver_late_night_surcharge_title ?? '' }}" class="form-control">&nbsp;</div>
                            <div class="col-md-2"><input type="number" name="driver_late_night_surcharge" id="acp_supplier_driver_late_night_surcharge_{{$bookingSel->id }}" value="{{ $bookingSel->driver_late_night_surcharge ?? 0 }}" class="form-control"></div>
                            <div class="col-md-10"><input type="text" name="driver_early_morning_surcharge_title" id="acp_supplier_driver_early_morning_surcharge_title_{{$bookingSel->id }}" value="{{ $bookingSel->driver_early_morning_surcharge_title ?? '' }}" class="form-control">&nbsp;</div>
                            <div class="col-md-2"><input type="number" name="driver_early_morning_surcharge" id="acp_supplier_driver_early_morning_surcharge_{{$bookingSel->id }}" value="{{ $bookingSel->driver_early_morning_surcharge ?? 0 }}" class="form-control"></div>
                            <div class="col-md-10"><input type="text" name="driver_other_charge_title" id="acp_supplier_driver_other_charge_title_{{$bookingSel->id }}" value="{{ $bookingSel->driver_other_charge_title ?? '' }}" class="form-control">&nbsp;</div>
                            <div class="col-md-2"><input type="number" name="driver_other_charge" id="acp_supplier_driver_other_charge_{{$bookingSel->id }}" value="{{ $bookingSel->driver_other_charge ?? 0 }}" class="form-control"></div>
                            <div class="col-md-10"><input type="text" name="driver_tax_title" id="acp_supplier_driver_tax_title_{{$bookingSel->id }}" value="{{ $bookingSel->driver_tax_title ?? '' }}" class="form-control">&nbsp;</div>
                            <div class="col-md-2"><input type="number" name="driver_tax" id="acp_supplier_driver_tax_{{$bookingSel->id }}" value="{{ $bookingSel->driver_tax ?? 0 }}" class="form-control"></div>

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
