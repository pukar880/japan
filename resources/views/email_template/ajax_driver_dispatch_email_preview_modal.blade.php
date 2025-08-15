<?php
// $drivers = \App\Libraries\Globallibrary::vehicleTypeRelatedSupplierList(5,$bookingSel->vehicle_type_id);
?>
<div class="modal fade bs-modal-lg" id="ajax_driver_dispatch_email_preview_modal_{{ $bookingInfo->id }}" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
                <h4 class="modal-title"><i class="fa fa-info-circle" style="color: #F9E491;"></i>
                    <span class="driver_process_status_title_{{ $bookingSel->id }}_{{ $bookingSel->id }}"></span>
                </h4>
            </div>
            {!! Form::open(['url'=>ADMIN.'/booking/driver_status_update_email_data/booking_list/'.$bookingSel->id,'class'=>'form-horizontal','id'=>'driver_status_update_email_data','method'=>'post']) !!}
            <input type="hidden" name="modal_ids" id="ids_dispatch_val_{{ $bookingSel->id }}_{{ $bookingSel->id }}_{{ $bookingSel->id }}" value="">
            <input type="hidden" name="driver_process_status_id" id="driver_process_status_id_dispatch_val_{{ $bookingSel->id }}_{{ $bookingSel->id }}_{{ $bookingSel->id }}" value="">

            <div class="modal-body">
                <div class="portlet blue-hoki box">
                    <div class="portlet-body">
                        <textarea name="email_description" id="email_description_driver_dispatch_process_status_{{ $bookingInfo->id }}" rows="5" placeholder="Enter Description" required style="width: 100%">
                               <div class="clear" style="background-color: #4a83b6; padding: 8px; color:#fff; text-align:center;">Momento jP</div>
                            {{-- @include('email_template.body.email_body_for_driver_process_status') --}}
                            <strong>Chauffeursd Status</strong><br>
                            <tr>
                                <td><strong><u>Partner Booking No.: {{ $bookingSel->partner_booking_no ?? '' }} & Passenger Name: {{ $bookingSel->c_title ?? '' }} {{ $bookingSel->c_first_name ?? '' }} {{ $bookingSel->c_last_name ?? '' }}</u></strong></td>
                            </tr><br>
                            <tr>
                                <td><strong>1. Dispatched</strong></td>
                            </tr><br>
                            <tr>
                                <td>The Chauffeur Dispatched : {{ \App\Libraries\Globallibrary::datetimeMinFullAMPMFormat(now())}}</td>
                            </tr><br>
                            <p>Thank you.</p>
                            <p>Regards,</p>
                            @include('email_template.inc.footer')
                        </textarea>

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
    CKEDITOR.replace('email_description_driver_dispatch_process_status_{{ $bookingInfo->id }}' ,{
        filebrowserBrowseUrl : '{{RESOURCES_GLOBAL_ASSETS }}/responsive_filemanager/filemanager/dialog.php?type=2&editor=ckeditor&fldr=',
        filebrowserUploadUrl : '{{RESOURCES_GLOBAL_ASSETS }}/responsive_filemanager/filemanager/dialog.php?type=2&editor=ckeditor&fldr=',
        filebrowserImageBrowseUrl : '{{RESOURCES_GLOBAL_ASSETS }}/responsive_filemanager/filemanager/dialog.php?type=1&editor=ckeditor&fldr=',
        width: '100%',
        height: 500
    });

   </script>
