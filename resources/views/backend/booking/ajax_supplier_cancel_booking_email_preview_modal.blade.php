<?php
$suppliers = \App\Libraries\Globallibrary::vehicleTypeRelatedSupplierList(5,$bookingSel->vehicle_type_id);
?>
<div class="modal fade bs-modal-lg" id="ajax_supplier_cancel_id_booking_email_preview_modal_{{ $bookingInfo->id }}" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
                <h4 class="modal-title"><i class="fa fa-info-circle" style="color: #F9E491;"></i> Supplier Email Preview </h4>
            </div>
            {!! Form::open(['url'=>url(ADMIN.'/booking/admin_assign_to_supplier_update_data/'.$bookingSel->id),'class'=>'form-horizontal','id'=>'booking_form_supplier_choose','method'=>'post']) !!}
            <div class="modal-body">
                <div class="portlet blue-hoki box">
                    <div class="portlet-body">
                        <textarea name="email_description" id="email_description_{{ $bookingInfo->id }}" rows="5" placeholder="Enter Description" required style="width: 100%">
                            @include('email_template.inc.header_for_supplier')
                             <strong>{{ $bookingSel->supplier }} </strong><br>

                            <strong>ご担当者様,</strong><br><br>
                            お世話になっております。 <br><br>


          <p>件名に　新規予約/日にち {{ $bookingSel->pick_up_date ?? '' }}）/時間 {{ $bookingSel->pick_up_time ?? '' }}）/お客様のお名前{{ $bookingSel->c_first_name ?? '' }} {{ $bookingSel->c_last_name ?? '' }}</p>

                        <p style="color: green;">  Reservation details.</p>

                        {{-- @include('email_template.body.email_body') --}}
                        @include('email_template.body.email_body_for_supplier')
                        @include('email_template.inc.footer')
                    </textarea>
                    <input type="hidden" value="" id="supplier_check_id_{{ $bookingSel->id }}_{{ $bookingSel->id }}" name="supplier_id">
                    {{-- <p style="padding: 5px;"><strong>Supplier : </strong>
                     <input type="text" value="Yes" id="supplier_check_id_{{ $bookingSel->id }}_{{ $bookingSel->id }}" name="supplier_id">
                        <select name="supplier_id" id="supplier_check_id_{{ $bookingSel->id }}_{{ $bookingSel->id }}" class="" {{$confirm_status_check}} {{ $driver_process_status_check }} required>
                            @if(isset($suppliers) && !empty($suppliers))
                                <optgroup label="Supplier">
                                    <option value="">Select One</option>
                                    @foreach($suppliers as $ks=>$s)
                                        <option value="{{$s->id}}" @if(isset($bookingSel->supplier_id) && $bookingSel->supplier_id==$s->id) selected @endif>{{$s->name ?? ''}}({{ $s->email ?? '' }})</option>
                                    @endforeach
                                    @if(isset($bookingSel->supplier_id) && $bookingSel->supplier_id!=0  && $bookingSel->supplier_id!=null)
                                    <option value="0" @if(isset($bookingSel->supplier_id) && $bookingSel->supplier_id==0) selected @endif>Cancel</option>
                                    @endif
                                </optgroup>
                            @endif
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
    CKEDITOR.replace('email_description_{{ $bookingInfo->id }}' ,{
        filebrowserBrowseUrl : '{{ asset("global_assets/responsive_filemanager/filemanager/dialog.php") }}?type=2&editor=ckeditor&fldr=',
        filebrowserUploadUrl : '{{ asset("global_assets/responsive_filemanager/filemanager/dialog.php") }}?type=2&editor=ckeditor&fldr=',
        filebrowserImageBrowseUrl : '{{ asset("global_assets/responsive_filemanager/filemanager/dialog.php") }}?type=1&editor=ckeditor&fldr=',
        width: '100%',
        height: 500
    });
</script>
