<div class="modal fade bs-modal-lg" id="ajax_confirm_status_booking_email_preview_modal_{{ $bookingInfo->id }}" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
                <h4 class="modal-title"><i class="fa fa-info-circle" style="color: #F9E491;"></i> Confirm Email Preview </h4>
            </div>
            {!! Form::open(['url'=>url(ADMIN.'/booking/update/'.$bookingSel->id),'class'=>'form-horizontal','id'=>'booking_form_confirm','method'=>'post']) !!}
            <div class="modal-body">
                <div class="portlet blue-hoki box">
                    <div class="portlet-body">
                        <textarea name="email_description" id="email_description_confirm_{{ $bookingInfo->id }}" rows="5" placeholder="Enter Description" required style="width: 100%">
                            @include('email_template.inc.header')
                            <strong>Dear {{$bookingSel->partner}},</strong><br>
                            <p>Thank you for this new reservation ({{ $bookingSel->partner_booking_no ?? '' }}).</p>
                            <p>We have confirmed this job with the details below. </p>
                            <p style="color: green;">Reservation details.</p>
                        @include('email_template.body.email_body')
                        <div class="thank-you">
                            We will send you the chauffeur's details shortly.<br>
                            Thank you.<br>
                            Kind Regards,<br>
                            Reservation Team
                        </div>
                        @include('email_template.inc.footer_for_partner')
                    </textarea>
                    <input type="hidden" value="Yes" id="confirm_status_bookings_{{ $bookingSel->id }}_{{ $bookingSel->id }}" name="confirm_status">
                    {{-- <p style="padding: 5px;"><strong>Status : </strong>
                        <select class="" name="confirm_status" {{$confirm_status_check}} id="confirm_status_bookings_{{ $bookingSel->id }}_{{ $bookingSel->id }}">
                            <option value="">Select One</option>
                            <option value="Yes"
                                    @if(isset($bookingSel->confirm_status) && $bookingSel->confirm_status=='Yes') selected @endif>
                                Confirmed
                            </option>
                            <option value="No"
                                    @if(isset($bookingSel->confirm_status) && $bookingSel->confirm_status=='No') selected @endif>
                                Pending
                            </option>
                            <option value="Cancel"
                                    @if(isset($bookingSel->confirm_status) && $bookingSel->confirm_status=='Cancel') selected @endif>
                                Cancel
                            </option>
                        </select>
                    </p> --}}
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
    CKEDITOR.replace('email_description_confirm_{{ $bookingInfo->id }}' ,{
        filebrowserBrowseUrl : '{{RESOURCES_GLOBAL_ASSETS }}/responsive_filemanager/filemanager/dialog.php?type=2&editor=ckeditor&fldr=',
        filebrowserUploadUrl : '{{RESOURCES_GLOBAL_ASSETS }}/responsive_filemanager/filemanager/dialog.php?type=2&editor=ckeditor&fldr=',
        filebrowserImageBrowseUrl : '{{RESOURCES_GLOBAL_ASSETS }}/responsive_filemanager/filemanager/dialog.php?type=1&editor=ckeditor&fldr=',
        width: '100%',
        height: 500
    });
</script>
