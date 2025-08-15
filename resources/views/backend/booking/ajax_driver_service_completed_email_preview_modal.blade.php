<?php
// $drivers = \App\Libraries\Globallibrary::vehicleTypeRelatedSupplierList(5,$bookingSel->vehicle_type_id);

use App\Models\Booking;
$bookingObj = new Booking();
$bookingDriverLocationTrackList = $bookingObj->bookingDriverLocationTrackDetailList($bookingInfo->id);
?>
<div class="modal fade bs-modal-lg" id="ajax_driver_service_completed_email_preview_modal_{{ $bookingInfo->id }}" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
                <h4 class="modal-title"><i class="fa fa-info-circle" style="color: #F9E491;"></i>
                    <span class="driver_process_status_title_{{ $bookingSel->id }}_{{ $bookingSel->id }}"></span>
                </h4>
            </div>
            {!! Form::open(['url'=>ADMIN.'/booking/driver_status_update_email_data/booking_list/'.$bookingSel->id,'class'=>'form-horizontal','id'=>'driver_status_update_email_data','method'=>'post']) !!}
            <input type="hidden" name="modal_ids" id="ids_service_completed_val_{{ $bookingSel->id }}_{{ $bookingSel->id }}_{{ $bookingSel->id }}" value="">
            <input type="hidden" name="driver_process_status_id" id="driver_process_status_id_service_completed_val_{{ $bookingSel->id }}_{{ $bookingSel->id }}_{{ $bookingSel->id }}" value="">

            <div class="modal-body">
                <div class="portlet blue-hoki box">
                    <div class="portlet-body">
                        <textarea name="email_description" id="email_description_driver_service_completed_process_status_{{ $bookingInfo->id }}" rows="5" placeholder="Enter Description" required style="width: 100%">
                            @include('email_template.inc.header')
                            <strong>Chauffeur Status</strong><br>
                            <tr>
                                <td><strong><u>Partner Booking No.: {{ $bookingSel->partner_booking_no ?? '' }} & Passenger Name: {{ $bookingSel->c_title ?? '' }} {{ $bookingSel->c_first_name ?? '' }} {{ $bookingSel->c_last_name ?? '' }}</u></strong></td>
                            </tr><br>

                            <tr>
                                <td><hr></td>
                            </tr><br>
                            <tr>
                                <td>Job Summary:</td>
                            </tr><br>
                            <tr>
                                <td><strong>Dispatched :</strong> {{ \App\Libraries\Globallibrary::datetimeMinFullAMPMFormat($bookingSel->driver_dispatch_date)}}</td>
                            </tr>
                            <br>

                            @if(isset($bookingDriverLocationTrackList) && !empty($bookingDriverLocationTrackList) && count($bookingDriverLocationTrackList)>0)
                                @foreach($bookingDriverLocationTrackList as $val)
                                    @if(isset($val->driver_process_status_id))
                                        <tr>
                                            <td><strong>{{$val->driver_process_status ?? ''}} :</strong> {{ \App\Libraries\Globallibrary::datetimeMinFullAMPMFormat($val->status_changed_datetime )}}</td>
                                        </tr><br>
                                    @endif
                                @endforeach
                            @endif

                            <br>
                            <tr>
                                <td>Thise service is completed well at {{ \App\Libraries\Globallibrary::datetimeMinFullAMPMFormat(now())}}</td>
                            </tr><br>
                            <tr>
                                <td>Thank you & our billing team will send you invoice accordingly.</td>
                            </tr>
                            <p>Thank you.</p>
                            <p>Regards,</p>
                            {{-- @include('email_template.inc.footer') --}}
                            @include('email_template.inc.footer_for_partner')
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
    CKEDITOR.replace('email_description_driver_service_completed_process_status_{{ $bookingInfo->id }}' ,{
        filebrowserBrowseUrl : '{{RESOURCES_GLOBAL_ASSETS }}/responsive_filemanager/filemanager/dialog.php?type=2&editor=ckeditor&fldr=',
        filebrowserUploadUrl : '{{RESOURCES_GLOBAL_ASSETS }}/responsive_filemanager/filemanager/dialog.php?type=2&editor=ckeditor&fldr=',
        filebrowserImageBrowseUrl : '{{RESOURCES_GLOBAL_ASSETS }}/responsive_filemanager/filemanager/dialog.php?type=1&editor=ckeditor&fldr=',
        width: '100%',
        height: 500
    });

   </script>
