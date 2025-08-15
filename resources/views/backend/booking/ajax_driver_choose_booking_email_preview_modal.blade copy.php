<?php
// $drivers = \App\Libraries\Globallibrary::vehicleTypeRelatedSupplierList(5,$bookingSel->vehicle_type_id);
?>
<div class="modal fade bs-modal-lg" id="ajax_driver_check_id_booking_email_preview_modal_{{ $bookingInfo->id }}" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
                <h4 class="modal-title"><i class="fa fa-info-circle" style="color: #F9E491;"></i> Driver Email Preview </h4>
            </div>
            {{-- {!! Form::open(['url'=>url(ADMIN.'/booking/admin_assign_to_driver_update_data/'.$bookingSel->id),'class'=>'form-horizontal','id'=>'booking_form_driver_choose','method'=>'post']) !!} --}}

            {!! Form::open(['url'=>ADMIN.'/booking/'.$assign_to_driver_update_action.'/'.$bookingSel->id,'class'=>'form-horizontal','id'=>'booking_form_driver_choose','method'=>'post']) !!}
            <input type="hidden" name="pick_up_date_time" id="pick_up_date_time_{{ $bookingSel->id }}" value="{{ $bookingSel->pick_up_date_time ?? 0 }}">
            <input type="hidden" name="supplier_id" id="supplier_id_{{ $bookingSel->id }}" value="{{ $bookingSel->supplier_id ?? 0 }}">
            <input type="hidden" name="vehicle_type_id" id="vehicle_type_id_{{ $bookingSel->id }}" value="{{ $bookingSel->vehicle_type_id ?? 0 }}">

            <div class="modal-body">
                <div class="portlet blue-hoki box">
                    <div class="portlet-body">
                        <textarea name="email_description" id="email_description_driver_{{ $bookingInfo->id }}" rows="5" placeholder="Enter Description" required style="width: 100%">
                            @include('email_template.inc.header')
                             <strong>{{ $bookingSel->supplier}} </strong>

<!--                            {{-- <strong>Dear Team,</strong><br> --}}-->
                            <strong>ご担当様,</strong><br>
                        {{-- <p>件名に　新規予約/日にち {{ $bookingSel->pick_up_date ?? '' }}）/時間 {{ $bookingSel->pick_up_time ?? '' }}）/お客様のお名前{{ $bookingSel->c_first_name ?? '' }} {{ $bookingSel->c_last_name ?? '' }}</p> --}}
                        <p>新規予約/{{ $bookingSel->pick_up_date ?? '' }} {{ $bookingSel->c_first_name ?? '' }} {{ $bookingSel->c_last_name ?? '' }} 様 {{ $bookingSel->vehicle_type_name ?? '' }}</p>
                        {{-- <p>↓本文</p> --}}
                        <p>いつも大変お世話になっております。</p>
                        <p>下記の手配をお願い致します。</p>
                        <p>
                        <ul>
                            {{-- <li>車種は（トヨタアルファード {{ $bookingSel->vehicle_type_name ?? '' }}）黒指定でお願い致します。</li> --}}
                            <li>車種は（{{ $bookingSel->vehicle_type_name ?? '' }}）黒指定でお願い致します。</li>
                            <li>お客様ご乗車時に、送り先の再確認をお願い致します。</li>
                            <li>車内に人数分＋１本くらいのお水をご用意して頂ければ幸いです。</li>
                            <li>ネームボードのご用意をお願いします。</li>
                            <li>当日担当の乗務員様は、①車庫出るとき、②現地に着いたとき、③お客様ミートした時、④終了時に、弊社（03 6823 3626）宛てにご連絡をお願い致します。</li>
                        </ul>
                        </p>
                        <p style="color: green;">予約詳細　Reservation details.</p>
                        {{-- @include('email_template.body.email_body') --}}
                        {{-- @include('email_template.body.email_body_for_driver') --}}
                        @include('email_template.inc.footer')
                    </textarea>
                    <input type="hidden" value="" id="driver_check_id_{{ $bookingSel->id }}_{{ $bookingSel->id }}" name="driver_id">
                    {{-- <p style="padding: 5px;"><strong>Driver : </strong>
                     <input type="text" value="Yes" id="driver_check_id_{{ $bookingSel->id }}_{{ $bookingSel->id }}" name="driver_id">
                        <select name="driver_id" id="driver_check_id_{{ $bookingSel->id }}_{{ $bookingSel->id }}" class="" {{$confirm_status_check}} {{ $driver_process_status_check }} required>
                            @if(isset($drivers) && !empty($drivers))
                                <optgroup label="Driver">
                                    <option value="">Select One</option>
                                    @foreach($drivers as $ks=>$s)
                                        <option value="{{$s->id}}" @if(isset($bookingSel->driver_id) && $bookingSel->driver_id==$s->id) selected @endif>{{$s->name ?? ''}}({{ $s->email ?? '' }})</option>
                                    @endforeach
                                    @if(isset($bookingSel->driver_id) && $bookingSel->driver_id!=0  && $bookingSel->driver_id!=null)
                                    <option value="0" @if(isset($bookingSel->driver_id) && $bookingSel->driver_id==0) selected @endif>Cancel</option>
                                    @endif
                                </optgroup>
                            @endif
                        </select>
                    </p> --}}

                    <hr>
                    Plate No.:
                    <select name="vehicle_registration_no" id="vehicle_registration_no_{{ $val->id }}" class="form-control select2me" {{$driver_select_check}} required>
                        @if(isset($vehicleTypeWiseRegistratioNoList) && !empty($vehicleTypeWiseRegistratioNoList))
                        <optgroup label="Plate No.">
                            <option value="">Select One</option>
                            @foreach($vehicleTypeWiseRegistratioNoList as $kvrn=>$vrn)
                            <option value="{{$vrn->registration_no}}" @if(isset($val->vehicle_registration_no) && $val->vehicle_registration_no==$vrn->registration_no) selected @endif>{{$vrn->driver ?? ''}} -> {{$vrn->registration_no ?? ''}}</option>
                            @endforeach
                        </optgroup>
                        @endif
                    </select><br>

                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn green">Submit</button>
                <button type="button" class="btn dark btn-outline" data-dismiss="modal"><i class="icon-close"></i>
                    Cancel
                </button>
            </div>
            {!! Form::close() !!}
        </div>
        <!-- /.modal-content -->
    </div>
</div>
<script>
    CKEDITOR.replace('email_description_driver_{{ $bookingInfo->id }}' ,{
        filebrowserBrowseUrl : '{{RESOURCES_GLOBAL_ASSETS }}/responsive_filemanager/filemanager/dialog.php?type=2&editor=ckeditor&fldr=',
        filebrowserUploadUrl : '{{RESOURCES_GLOBAL_ASSETS }}/responsive_filemanager/filemanager/dialog.php?type=2&editor=ckeditor&fldr=',
        filebrowserImageBrowseUrl : '{{RESOURCES_GLOBAL_ASSETS }}/responsive_filemanager/filemanager/dialog.php?type=1&editor=ckeditor&fldr=',
        width: '100%',
        height: 500
    });

    $("#confirmAddChargetoPartner_{{ $val->id }}").on("show.bs.modal", function(e) {
                                //e.preventDefault();
                                var button = $(e.relatedTarget);
                                //console.log(button.data('ids'));
                                // alert(button.data('ids'));
                                var ids = button.data("ids");
                                var admin_ids = button.data("admin_ids");
                                var partner_ids = button.data("partner_ids");
                                var title = button.data("user");

                                var admin_charge_amt = button.data("admin_charge_amt");
                                var supplier_charge_amt = button.data("supplier_charge_amt");

                                var driver_waiting_charge_amt_title = button.data("supplier_driver_waiting_charge_amt_title");
                                var driver_waiting_charge_amt = button.data("supplier_driver_waiting_charge_amt");
                                var driver_additional_amt_title = button.data("supplier_driver_additional_amt_title");
                                var driver_additional_amt = button.data("supplier_driver_additional_amt");
                                var driver_airport_transfer_charge_title = button.data("supplier_driver_airport_transfer_charge_title");
                                var driver_airport_transfer_charge = button.data("supplier_driver_airport_transfer_charge");
                                var driver_disposal_charge_title = button.data("supplier_driver_disposal_charge_title");
                                var driver_disposal_charge = button.data("supplier_driver_disposal_charge");
                                var driver_tolls_charge_title = button.data("supplier_driver_tolls_charge_title");
                                var driver_tolls_charge = button.data("supplier_driver_tolls_charge");
                                var driver_parking_charge_title = button.data("supplier_driver_parking_charge_title");
                                var driver_parking_charge = button.data("supplier_driver_parking_charge");
                                var driver_late_night_surcharge_title = button.data("supplier_driver_late_night_surcharge_title");
                                var driver_late_night_surcharge = button.data("supplier_driver_late_night_surcharge");
                                var driver_early_morning_surcharge_title = button.data("supplier_driver_early_morning_surcharge_title");
                                var driver_early_morning_surcharge = button.data("supplier_driver_early_morning_surcharge");
                                var driver_other_charge_title = button.data("supplier_driver_other_charge_title");
                                var driver_other_charge = button.data("supplier_driver_other_charge");
                                var driver_tax_title = button.data("supplier_driver_tax_title");
                                var driver_tax = button.data("supplier_driver_tax");

                                // Pass form reference to modal for submission on yes/ok
                                var form = $(e.relatedTarget).closest("form");
                                $(this).find(".modal-footer #confirm").data("form", form);
                                $(".hidden_booking_ids_{{ $val->id }}").html(ids);
                                $("#hidden_booking_id_admin_{{ $val->id }}").val(ids);
                                $("#hidden_admin_ids_admin_{{ $val->id }}").val(admin_ids);
                                $("#hidden_partner_ids_admin_{{ $val->id }}").val(partner_ids);
                                $(".hidden_title_admin_{{ $val->id }}").html(' "' + title + '" ');
                                $("#hidden_title_admin_{{ $val->id }}").val(title);

                                $("#acp_admin_charge_amt_{{ $val->id }}").val(admin_charge_amt);
                                $("#acp_supplier_charge_amt_{{ $val->id }}").val(supplier_charge_amt);

                                $("#acp_supplier_driver_waiting_charge_amt_title_{{ $val->id }}").val(driver_waiting_charge_amt_title);
                                $("#acp_supplier_driver_waiting_charge_amt_{{ $val->id }}").val(driver_waiting_charge_amt);
                                $("#acp_supplier_driver_additional_amt_title_{{ $val->id }}").val(driver_additional_amt_title);
                                $("#acp_supplier_driver_additional_amt_{{ $val->id }}").val(driver_additional_amt);
                                $("#acp_supplier_driver_airport_transfer_charge_title_{{ $val->id }}").val(driver_airport_transfer_charge_title);
                                $("#acp_supplier_driver_airport_transfer_charge_{{ $val->id }}").val(driver_airport_transfer_charge);
                                $("#acp_supplier_driver_disposal_charge_title_{{ $val->id }}").val(driver_disposal_charge_title);
                                $("#acp_supplier_driver_disposal_charge_{{ $val->id }}").val(driver_disposal_charge);
                                $("#acp_supplier_driver_tolls_charge_title_{{ $val->id }}").val(driver_tolls_charge_title);
                                $("#acp_supplier_driver_tolls_charge_{{ $val->id }}").val(driver_tolls_charge);
                                $("#acp_supplier_driver_parking_charge_title_{{ $val->id }}").val(driver_parking_charge_title);
                                $("#acp_supplier_driver_parking_charge_{{ $val->id }}").val(driver_parking_charge);
                                $("#acp_supplier_driver_late_night_surcharge_title_{{ $val->id }}").val(driver_late_night_surcharge_title);
                                $("#acp_supplier_driver_late_night_surcharge_{{ $val->id }}").val(driver_late_night_surcharge);
                                $("#acp_supplier_driver_early_morning_surcharge_title_{{ $val->id }}").val(driver_early_morning_surcharge_title);
                                $("#acp_supplier_driver_early_morning_surcharge_{{ $val->id }}").val(driver_early_morning_surcharge);
                                $("#acp_supplier_driver_other_charge_title_{{ $val->id }}").val(driver_other_charge_title);
                                $("#acp_supplier_driver_other_charge_{{ $val->id }}").val(driver_other_charge);
                                $("#acp_supplier_driver_tax_title_{{ $val->id }}").val(driver_tax_title);
                                $("#acp_supplier_driver_tax_{{ $val->id }}").val(driver_tax);

                            });
                            $("#confirmAddChargetoPartner_{{ $val->id }}")
                                .find(".modal-footer #confirm_yes")
                                .on("click", function() {
                                    //$(this).data('form').submit();
                                    var id = $("#hidden_booking_id_admin_{{ $val->id }}").val();
                                    var admin_ids = $("#hidden_admin_ids_admin_{{ $val->id }}").val();
                                    var partner_ids = $("#hidden_partner_ids_admin_{{ $val->id }}").val();
                                    var hidden_title = $("#hidden_title_admin_{{ $val->id }}").val();

                                    var admin_charge_amt = $("#acp_admin_charge_amt_{{ $val->id }}").val();
                                    var supplier_charge_amt = $("#acp_supplier_charge_amt_{{ $val->id }}").val();

                                    var driver_waiting_charge_amt_title = $("#acp_supplier_driver_waiting_charge_amt_title_{{ $val->id }}").val();
                                    var driver_waiting_charge_amt = $("#acp_supplier_driver_waiting_charge_amt_{{ $val->id }}").val();
                                    var driver_additional_amt_title = $("#acp_supplier_driver_additional_amt_title_{{ $val->id }}").val();
                                    var driver_additional_amt = $("#acp_supplier_driver_additional_amt_{{ $val->id }}").val();
                                    var driver_airport_transfer_charge_title = $("#acp_supplier_driver_airport_transfer_charge_title_{{ $val->id }}").val();
                                    var driver_airport_transfer_charge = $("#acp_supplier_driver_airport_transfer_charge_{{ $val->id }}").val();
                                    var driver_disposal_charge_title = $("#acp_supplier_driver_disposal_charge_title_{{ $val->id }}").val();
                                    var driver_disposal_charge = $("#acp_supplier_driver_disposal_charge_{{ $val->id }}").val();
                                    var driver_tolls_charge_title = $("#acp_supplier_driver_tolls_charge_title_{{ $val->id }}").val();
                                    var driver_tolls_charge = $("#acp_supplier_driver_tolls_charge_{{ $val->id }}").val();
                                    var driver_parking_charge_title = $("#acp_supplier_driver_parking_charge_title_{{ $val->id }}").val();
                                    var driver_parking_charge = $("#acp_supplier_driver_parking_charge_{{ $val->id }}").val();
                                    var driver_late_night_surcharge_title = $("#acp_supplier_driver_late_night_surcharge_title_{{ $val->id }}").val();
                                    var driver_late_night_surcharge = $("#acp_supplier_driver_late_night_surcharge_{{ $val->id }}").val();
                                    var driver_early_morning_surcharge_title = $("#acp_supplier_driver_early_morning_surcharge_title_{{ $val->id }}").val();
                                    var driver_early_morning_surcharge = $("#acp_supplier_driver_early_morning_surcharge_{{ $val->id }}").val();
                                    var driver_other_charge_title = $("#acp_supplier_driver_other_charge_title_{{ $val->id }}").val();
                                    var driver_other_charge = $("#acp_supplier_driver_other_charge_{{ $val->id }}").val();
                                    var driver_tax_title = $("#acp_supplier_driver_tax_title_{{ $val->id }}").val();
                                    var driver_tax = $("#acp_supplier_driver_tax_{{ $val->id }}").val();

                                    var thi = $(this);
                                    // console.log('id : '+id);
                                    // console.log('admin_ids : '+admin_ids);
                                    // console.log('partner_ids : '+partner_ids);
                                    // console.log('hidden_title : '+hidden_title);
                                    // console.log('admin_charge_amt : '+admin_charge_amt);
                                    // console.log('supplier_charge_amt : '+supplier_charge_amt);
                                    // console.log('driver_waiting_charge_amt : '+driver_waiting_charge_amt);
                                    // console.log('driver_additional_amt : '+driver_additional_amt);
                                    // console.log('driver_airport_transfer_charge : '+driver_airport_transfer_charge);
                                    // console.log('driver_disposal_charge : '+driver_disposal_charge);
                                    // console.log('driver_tolls_charge : '+driver_tolls_charge);
                                    // console.log('driver_parking_charge : '+driver_parking_charge);
                                    // console.log('driver_late_night_surcharge : '+driver_late_night_surcharge);
                                    // console.log('driver_early_morning_surcharge : '+driver_early_morning_surcharge);
                                    // console.log('driver_other_charge : '+driver_other_charge);
                                    // console.log('driver_tax : '+driver_tax);
                                    // return false;

                                    if(admin_charge_amt == ''){
                                        toastr.error("This field is required", "", positionsClass);
                                        $('#acp_admin_charge_amt_{{ $val->id }}').css('border-color', "red");
                                        return false;
                                    }else{
                                        $('#acp_admin_charge_amt_{{ $val->id }}').removeAttr("style");
                                    }
                                    if(supplier_charge_amt == ''){
                                        toastr.error("This field is required", "", positionsClass);
                                        $('#acp_supplier_charge_amt_{{ $val->id }}').css('border-color', "red");
                                        return false;
                                    }else{
                                        $('#acp_supplier_charge_amt_{{ $val->id }}').removeAttr("style");
                                    }
                                    if((driver_waiting_charge_amt_title == '' && (driver_waiting_charge_amt !='' && driver_waiting_charge_amt != 0)) || (driver_waiting_charge_amt_title != '' && (driver_waiting_charge_amt == ''))){
                                        toastr.error("This field is required", "", positionsClass);
                                        if(driver_waiting_charge_amt_title == ''){
                                            $('#acp_supplier_driver_waiting_charge_amt_title_{{ $val->id }}').css('border-color', "red");
                                            return false;
                                        }
                                        if(driver_waiting_charge_amt == ''){
                                            $('#acp_supplier_driver_waiting_charge_amt_{{ $val->id }}').css('border-color', "red");
                                            return false;
                                        }
                                    }else{
                                        $('#acp_supplier_driver_waiting_charge_amt_title_{{ $val->id }}').removeAttr("style");
                                        $('#acp_supplier_driver_waiting_charge_amt_{{ $val->id }}').removeAttr("style");
                                    }
                                    if((driver_additional_amt_title == '' && (driver_additional_amt !='' && driver_additional_amt != 0)) || (driver_additional_amt_title != '' && (driver_additional_amt == ''))){
                                        toastr.error("This field is required", "", positionsClass);
                                        if(driver_additional_amt_title == ''){
                                            $('#acp_supplier_driver_additional_amt_title_{{ $val->id }}').css('border-color', "red");
                                            return false;
                                        }
                                        if(driver_additional_amt == ''){
                                            $('#acp_supplier_driver_additional_amt_{{ $val->id }}').css('border-color', "red");
                                            return false;
                                        }
                                    }else{
                                            $('#acp_supplier_driver_additional_amt_title_{{ $val->id }}').removeAttr("style");
                                            $('#acp_supplier_driver_additional_amt_{{ $val->id }}').removeAttr("style");
                                        }
                                    if((driver_airport_transfer_charge_title == '' && (driver_airport_transfer_charge !='' && driver_airport_transfer_charge != 0)) || (driver_airport_transfer_charge_title != '' && (driver_airport_transfer_charge == ''))){
                                        toastr.error("This field is required", "", positionsClass);
                                        if(driver_airport_transfer_charge_title == ''){
                                            $('#acp_supplier_driver_airport_transfer_charge_title_{{ $val->id }}').css('border-color', "red");
                                            return false;
                                        }
                                        if(driver_airport_transfer_charge == ''){
                                            $('#acp_supplier_driver_airport_transfer_charge_{{ $val->id }}').css('border-color', "red");
                                            return false;
                                        }
                                    }else{
                                            $('#acp_supplier_driver_airport_transfer_charge_title_{{ $val->id }}').removeAttr("style");
                                            $('#acp_supplier_driver_airport_transfer_charge_{{ $val->id }}').removeAttr("style");
                                        }
                                    if((driver_disposal_charge_title == '' && (driver_disposal_charge !='' && driver_disposal_charge != 0)) || (driver_disposal_charge_title != '' && (driver_disposal_charge == ''))){
                                        toastr.error("This field is required", "", positionsClass);
                                        if(driver_disposal_charge_title == ''){
                                            $('#acp_supplier_driver_disposal_charge_title_{{ $val->id }}').css('border-color', "red");
                                            return false;
                                        }
                                        if(driver_disposal_charge == ''){
                                            $('#acp_supplier_driver_disposal_charge_{{ $val->id }}').css('border-color', "red");
                                            return false;
                                        }
                                    }else{
                                            $('#acp_supplier_driver_disposal_charge_title_{{ $val->id }}').removeAttr("style");
                                            $('#acp_supplier_driver_disposal_charge_{{ $val->id }}').removeAttr("style");
                                        }
                                    if((driver_tolls_charge_title == '' && (driver_tolls_charge !='' && driver_tolls_charge != 0)) || (driver_tolls_charge_title != '' && (driver_tolls_charge == ''))){
                                        toastr.error("This field is required", "", positionsClass);
                                        if(driver_tolls_charge_title == ''){
                                            $('#acp_supplier_driver_tolls_charge_title_{{ $val->id }}').css('border-color', "red");
                                            return false;
                                        }
                                        if(driver_tolls_charge == ''){
                                            $('#acp_supplier_driver_tolls_charge_{{ $val->id }}').css('border-color', "red");
                                            return false;
                                        }
                                    }else{
                                            $('#acp_supplier_driver_tolls_charge_title_{{ $val->id }}').removeAttr("style");
                                            $('#acp_supplier_driver_tolls_charge_{{ $val->id }}').removeAttr("style");
                                        }
                                    if((driver_parking_charge_title == '' && (driver_parking_charge !='' && driver_parking_charge != 0)) || (driver_parking_charge_title != '' && (driver_parking_charge == ''))){
                                        toastr.error("This field is required", "", positionsClass);
                                        if(driver_parking_charge_title == ''){
                                            $('#acp_supplier_driver_parking_charge_title_{{ $val->id }}').css('border-color', "red");
                                            return false;
                                        }
                                        if(driver_parking_charge == ''){
                                            $('#acp_supplier_driver_parking_charge_{{ $val->id }}').css('border-color', "red");
                                            return false;
                                        }
                                    }else{
                                            $('#acp_supplier_driver_parking_charge_title_{{ $val->id }}').removeAttr("style");
                                            $('#acp_supplier_driver_parking_charge_{{ $val->id }}').removeAttr("style");
                                        }
                                    if((driver_late_night_surcharge_title == '' && (driver_late_night_surcharge !='' && driver_late_night_surcharge != 0)) || (driver_late_night_surcharge_title != '' && (driver_late_night_surcharge == ''))){
                                        toastr.error("This field is required", "", positionsClass);
                                        if(driver_late_night_surcharge_title == ''){
                                            $('#acp_supplier_driver_late_night_surcharge_title_{{ $val->id }}').css('border-color', "red");
                                            return false;
                                        }
                                        if(driver_late_night_surcharge == ''){
                                            $('#acp_supplier_driver_late_night_surcharge_{{ $val->id }}').css('border-color', "red");
                                            return false;
                                        }
                                    }else{
                                            $('#acp_supplier_driver_late_night_surcharge_title_{{ $val->id }}').removeAttr("style");
                                            $('#acp_supplier_driver_late_night_surcharge_{{ $val->id }}').removeAttr("style");
                                        }
                                    if((driver_early_morning_surcharge_title == '' && (driver_early_morning_surcharge !='' && driver_early_morning_surcharge != 0)) || (driver_early_morning_surcharge_title != '' && (driver_early_morning_surcharge == ''))){
                                        toastr.error("This field is required", "", positionsClass);
                                        if(driver_early_morning_surcharge_title == ''){
                                            $('#acp_supplier_driver_early_morning_surcharge_title_{{ $val->id }}').css('border-color', "red");
                                            return false;
                                        }
                                        if(driver_early_morning_surcharge == ''){
                                            $('#acp_supplier_driver_early_morning_surcharge_{{ $val->id }}').css('border-color', "red");
                                            return false;
                                        }
                                    }else{
                                            $('#acp_supplier_driver_early_morning_surcharge_title_{{ $val->id }}').removeAttr("style");
                                            $('#acp_supplier_driver_early_morning_surcharge_{{ $val->id }}').removeAttr("style");
                                        }
                                    if((driver_other_charge_title == '' && (driver_other_charge !='' && driver_other_charge != 0)) || (driver_other_charge_title != '' && (driver_other_charge == ''))){
                                        toastr.error("This field is required", "", positionsClass);
                                        if(driver_other_charge_title == ''){
                                            $('#acp_supplier_driver_other_charge_title_{{ $val->id }}').css('border-color', "red");
                                            return false;
                                        }
                                        if(driver_other_charge == ''){
                                            $('#acp_supplier_driver_other_charge_{{ $val->id }}').css('border-color', "red");
                                            return false;
                                        }
                                    }else{
                                            $('#acp_supplier_driver_other_charge_title_{{ $val->id }}').removeAttr("style");
                                            $('#acp_supplier_driver_other_charge_{{ $val->id }}').removeAttr("style");
                                        }
                                    if((driver_tax_title == '' && (driver_tax !='' && driver_tax != 0)) || (driver_tax_title != '' && (driver_tax == ''))){
                                        toastr.error("This field is required", "", positionsClass);
                                        if(driver_tax_title == ''){
                                            $('#acp_supplier_driver_tax_title_{{ $val->id }}').css('border-color', "red");
                                            return false;
                                        }
                                        if(driver_tax == ''){
                                            $('#acp_supplier_driver_tax_{{ $val->id }}').css('border-color', "red");
                                            return false;
                                        }
                                    }else{
                                            $('#acp_supplier_driver_tax_title_{{ $val->id }}').removeAttr("style");
                                            $('#acp_supplier_driver_tax_{{ $val->id }}').removeAttr("style");
                                        }

                                    if (confirm("Are you sure you want to update?")) {
                                        $.ajax({
                                            type: "POST"
                                            , url: js_base_url + "/booking/admin_charge_amount_update"
                                            , headers: {
                                                "X-CSRF-Token": $('meta[name="csrf-token"]').attr("content")
                                            , }
                                            , data: "id=" + id + "&admin_ids=" + admin_ids + "&partner_ids=" + partner_ids +
                                            "&admin_charge_amt=" + admin_charge_amt +
                                            "&supplier_charge_amt=" + supplier_charge_amt +

                                            "&driver_waiting_charge_amt_title=" + driver_waiting_charge_amt_title +
                                            "&driver_waiting_charge_amt=" + driver_waiting_charge_amt +
                                            "&driver_additional_amt_title=" + driver_additional_amt_title +
                                            "&driver_additional_amt=" + driver_additional_amt +
                                            "&driver_airport_transfer_charge_title=" + driver_airport_transfer_charge_title +
                                            "&driver_airport_transfer_charge=" + driver_airport_transfer_charge +
                                            "&driver_disposal_charge_title=" + driver_disposal_charge_title +
                                            "&driver_disposal_charge=" + driver_disposal_charge +
                                            "&driver_tolls_charge_title=" + driver_tolls_charge_title +
                                            "&driver_tolls_charge=" + driver_tolls_charge +
                                            "&driver_parking_charge_title=" + driver_parking_charge_title +
                                            "&driver_parking_charge=" + driver_parking_charge +
                                            "&driver_late_night_surcharge_title=" + driver_late_night_surcharge_title +
                                            "&driver_late_night_surcharge=" + driver_late_night_surcharge +
                                            "&driver_early_morning_surcharge_title=" + driver_early_morning_surcharge_title +
                                            "&driver_early_morning_surcharge=" + driver_early_morning_surcharge +
                                            "&driver_other_charge_title=" + driver_other_charge_title +
                                            "&driver_other_charge=" + driver_other_charge +
                                            "&driver_tax_title=" + driver_tax_title +
                                            "&driver_tax=" + driver_tax

                                            , success: function(response) {
                                                // console.log(response);
                                                $("#confirmAddChargetoPartner_{{ $val->id }}").modal("hide");
                                                toastr.success("Momento jP charge amount has been successfully updated.", "", positionsClass);
                                                // location.reload();
                                                window.location.href =
                                                    js_base_url + "/booking/invoice/" + id;
                                            }
                                        , });
                                    } else {
                                        return false;
                                    }
                                });
</script>
