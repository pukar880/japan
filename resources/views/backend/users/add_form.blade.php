<?php
$name = (\Session::get('name'))?\Session::get('name'):'';
$email = (\Session::get('email'))?\Session::get('email'):'';
$multiple_email = (\Session::get('multiple_email'))?\Session::get('multiple_email'):'';
$contact_no = (\Session::get('contact_no'))?\Session::get('contact_no'):'';
$multiple_contact_no = (\Session::get('multiple_contact_no'))?\Session::get('multiple_contact_no'):'';
$address = (\Session::get('address'))?\Session::get('address'):'';
$billing_address = (\Session::get('billing_address'))?\Session::get('billing_address'):'';
$license_no = (\Session::get('license_no'))?\Session::get('license_no'):'';
$license_expired_date = (\Session::get('license_expired_date'))?\Session::get('license_expired_date'):'';
$vehicle_registration_no = (\Session::get('vehicle_registration_no'))?\Session::get('vehicle_registration_no'):'';
$website = (\Session::get('website'))?\Session::get('website'):'';

//$name = (Session::get('name'))?Session::get('name'):'';
//$email = (Session::get('email'))?Session::get('email'):'';
//$multiple_email = (Session::get('multiple_email'))?Session::get('multiple_email'):'';
//$contact_no = (Session::get('contact_no'))?Session::get('contact_no'):'';
//$multiple_contact_no = (Session::get('multiple_contact_no'))?Session::get('multiple_contact_no'):'';
//$address = (Session::get('address'))?Session::get('address'):'';
//$billing_address = (Session::get('billing_address'))?Session::get('billing_address'):'';
//$license_no = (Session::get('license_no'))?Session::get('license_no'):'';
//$license_expired_date = (Session::get('license_expired_date'))?Session::get('license_expired_date'):'';
//$vehicle_registration_no = (Session::get('vehicle_registration_no'))?Session::get('vehicle_registration_no'):'';
//$website = (Session::get('website'))?Session::get('website'):'';
?>
@extends('backend.template.main_template')
@section('site_title')<title>{{ $title ?? config('app.name') }}</title>@endsection
@section('css')
<link href="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/bootstrap-fileinput/bootstrap-fileinput.css')}}" rel="stylesheet" type="text/css" />

<link href="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/bootstrap-datepicker/css/bootstrap-datepicker3.min.css')}}" rel="stylesheet" type="text/css" />
<style>
</style>
@endsection

@section('content')
@include('backend.flash_message.errors')
@include('backend.flash_message.flash_message')
<div class="row">
    <div class="col-md-12">
        <!-- BEGIN VALIDATION STATES-->
        <div class="portlet light portlet-fit portlet-form bordered">
            <div class="portlet-title">
                <div class="caption font-dark">
                    @if($btn == 'Add')
                    <i class="fa fa-plus-square font-dark"></i>
                    @else
                    <i class="fa fa-edit font-dark"></i>
                    @endif
                    <span class="caption-subject bold uppercase"> {{$title ?? ''}}</span>
                </div>
                <div class="tools">
                    <a href="javascript:;" class="reload" id="btnRefresh" data-original-title="" title=""> </a>
                </div>
                <div class="actions">
                    <a class="btn btn-transparent dark btn-outline btn-circle btn-sm active" href="{{ URL::previous() }}"><i class="icon-action-undo"></i> Back </a>
                </div>
            </div>
            <div class="portlet-body">
                <!-- BEGIN FORM-->
                {!! Form::open(['url'=>ADMIN.'/user/add_user','class'=>'form-horizontal','id'=>'add_user','method'=>'post', 'enctype'=>"multipart/form-data"]) !!}
                <div class="form-body">
                    <div class="alert alert-danger display-hide">
                        <button class="close" data-close="alert"></button>
                        You have some form errors. Please check below.
                    </div>
                    @include('backend.users.features_image')
                    <div class="form-group">
                        <label class="control-label col-md-2">Name
                            <span class="required"> * </span>
                        </label>
                        <div class="col-md-10">
                            <input type="text" name="name" id="name" data-required="1" class="form-control" placeholder="Enter Name" value="{{ $userSel->name ?? $name }}" required autofocus />
                        </div>
                    </div>
                    @if($roleuri == 4)
                    <div class="form-group">
                        <label class="control-label col-md-2">E-Mail Address
                            {{-- <span class="required"> * </span> --}}
                        </label>
                        <div class="col-md-10">
                            <input type="email" name="email" id="email" data-required="1" class="form-control" placeholder="Enter E-Mail Address" value="{{$userSel->email ?? $email}}" />
                        </div>
                    </div>
                    @else
                    <div class="form-group">
                        <label class="control-label col-md-2">E-Mail Address
                            {{-- <span class="required"> * </span> --}}
                        </label>
                        <div class="col-md-10">
                            <input type="email" name="email" id="email" data-required="1" class="form-control" placeholder="Enter E-Mail Address" value="{{$userSel->email ?? $email}}" />
                        </div>
                    </div>
                    @endif
                    <div class="form-group">
                        <label class="control-label col-md-2">Multiple Email by comma seperate</label>
                        <div class="col-md-10">
                            <input type="text" name="multiple_email" id="multiple_email" data-required="1" class="form-control" placeholder="Enter Multiple Email by comma seperate" value="{{ $userSel->multiple_email ?? $multiple_email }}" autofocus />
                        </div>
                    </div>

                    <?php /* ?>
                    <div class="form-group">
                        <label class="control-label col-md-2">Meta Description
                            {{--<span class="required"> * </span>--}}
                        </label>
                        <div class="col-md-10">
                            <textarea name="description" id="description" rows="10" placeholder="Enter Description" style="width: 100%;" class="form-control">{{ $userSel->description ?? old('description') }}</textarea>

                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-md-2">Facebook Link
                            {{--<span class="required"> * </span>--}}
                        </label>
                        <div class="col-md-10">
                            <input type="text" name="facebook_link" id="facebook_link" data-required="1" class="form-control" placeholder="Enter Facebook Link" value="{{ $userSel->facebook_link ?? old('facebook_link') }}" autofocus />
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-md-2">Twitter Link
                            {{--<span class="required"> * </span>--}}
                        </label>
                        <div class="col-md-10">
                            <input type="text" name="twitter_link" id="twitter_link" data-required="1" class="form-control" placeholder="Enter Twitter Link" value="{{ $userSel->twitter_link ?? old('twitter_link') }}" autofocus />
                        </div>
                    </div>
                    <?php */ ?>

                    <div class="form-group">
                        <label class="control-label col-md-2">Contact No.<span class="required"> * </span></label>
                        <div class="col-md-10">
                            <input type="text" name="contact_no" id="contact_no" min="10" data-required="1" class="form-control" placeholder="Enter Contact No." value="{{ $userSel->contact_no ?? $contact_no }}" autofocus required />
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-md-2">Multiple Contact No. by comma seperate</label>
                        <div class="col-md-10">
                            <input type="text" name="multiple_contact_no" id="multiple_contact_no" data-required="1" class="form-control" placeholder="Enter Multiple Contact No. by comma seperate" value="{{ $userSel->multiple_contact_no ?? $multiple_contact_no }}" autofocus />
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-md-2">Address</label>
                        <div class="col-md-10">
                            <input type="text" name="address" id="address" data-required="1" class="form-control" placeholder="Enter Address" value="{{ $userSel->address ?? $address }}" autofocus />
                        </div>
                    </div>

                    <div class="for_partner_billing_address" style="display: none;">
                        <div class="form-group">
                            <label class="control-label col-md-2">Billing Address</label>
                            <div class="col-md-10">
                                <input type="text" name="billing_address" id="billing_address" data-required="1" class="form-control" placeholder="Enter Billing Address" value="{{ $userSel->billing_address ?? $billing_address }}" autofocus />
                            </div>
                        </div>
                    </div>

                    @if(in_array(Auth::user()->role_id,[1,2,5,6]) && $btn == 'Add')
                    @include('backend.users.password_fields')
                    {{--@include('backend.users.role_status')--}}
                    @elseif(in_array(Auth::user()->role_id,[1,2,6]) && $btn == 'Update' && Auth::user()->id != $userSel->id)
                    {{--@include('backend.users.role_status')--}}
                    @else
                    @endif

                    <div class="form-group">
                        <label class="control-label col-md-2">Roles {{ $role ?? '' }}
                            <span class="required"> * </span>
                        </label>
                        <div class="col-md-2">
                            <input type="hidden" name="role_id_uri" id="role_id_uri" value="{{ $roleuri ?? '' }}" />
                            <select class="form-control select2me" name="role_id" id="role_id" required>
                                <option value="">--Select Role--</option>
                                @foreach($roleList as $role)
                                <option value="{!! $role->id !!}" @if(isset($userSel->role_id) && ($role->id == $userSel->role_id) || ($role->id == old('role_id')) || ($role->id == $roleuri)) selected @endif>{!! $role->title ?? '' !!}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="for_driver">

                        @if(in_array(Auth::user()->role_id,[1,2,6]))
                        <div class="form-group">
                            <label class="control-label col-md-2">Supplier
                                <span class="required"> * </span>
                            </label>
                            <div class="col-md-3">
                                <select class="form-control select2me" name="supplier_id" id="supplier_id">
                                    <option value="">--Select Supplier--</option>
                                    @foreach($supplierList as $spl)
                                    <option value="{!! $spl->id !!}" @if(isset($userSel->created_by) && $spl->id == $userSel->created_by || $spl->id == old('supplier_id')) selected @endif>{!! $spl->name ?? '' !!}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        @endif

                        <div class="form-group">
                            <label class="control-label col-md-2">License No.<span class="required"> * </span></label>
                            <div class="col-md-10">
                                <input type="text" name="license_no" id="license_no" data-required="1" class="form-control" placeholder="Enter License No." value="{{ $userSel->license_no ?? $license_no }}" autofocus />
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-2">License Expired Date
                                <span class="required"> * </span>
                            </label>
                            <div class="col-md-3">
                                <input type="text" class="form-control form-control-inline input-medium date-picker" {{--data-date-start-date="+d"--}} data-date-start-date="+d" data-date-format="yyyy-mm-dd" id="license_expired_date" name="license_expired_date" placeholder="yyyy-mm-dd" value="{{ $userSel->license_expired_date ?? $license_expired_date }}">
                            </div>
                        </div>

                        {{-- <div class="form-group">
                                <label class="control-label col-md-2">Vehicle Registration No.<span class="required"> * </span></label>
                                <div class="col-md-10">
                                    <input type="text" name="vehicle_registration_no" id="vehicle_registration_no" data-required="1" class="form-control"
                                           placeholder="Enter Vehicle Registration No."
                                           value="{{ $userSel->vehicle_registration_no ?? $vehicle_registration_no }}" autofocus/>
                    </div>
                </div> --}}
            </div>

            <div class="for_partner_supplier" style="display: none;">
                <div class="form-group">
                    <label class="control-label col-md-2">Website</label>
                    <div class="col-md-10">
                        <input type="text" name="website" id="website" data-required="1" class="form-control" placeholder="Enter Website" value="{{ $userSel->website ?? $website }}" autofocus />
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label class="control-label col-md-2">Status
                    <span class="required"> * </span>
                </label>
                <div class="col-md-2">
                    <select class="form-control select2me" name="status" required>
                        <option value="">Select Status</option>
                        <option value="1" @if(isset($userSel->status) && $userSel->status==1) selected @endif>Active</option>
                        <option value="0" @if(isset($userSel->status) && $userSel->status==0) selected @endif>Inactive</option>
                    </select>
                </div>
            </div>

            <div class="form-actions">
                <div class="row">
                    <div class="col-md-offset-3 col-md-9">
                        <a class="btn default" href="{{ url(ADMIN.'/user/reset') }}">Reset</a>
                        <button type="submit" name="btn_submit" value="{{ $btn }}" class="btn green">{{ $btn }}</button>
                        <a class="btn default" href="{{ URL::previous() }}">Cancel</a>
                    </div>
                </div>
            </div>
        </div>
        {!! Form::close() !!}
        <!-- END FORM-->
        <!-- END VALIDATION STATES-->
    </div>
</div>
</div>
</div>
@endsection

@section('script')
<!-- BEGIN PAGE LEVEL PLUGINS -->
<script src="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js')}}" type="text/javascript"></script>
<script src="{{url(RESOURCES_BACK_ASSETS.'/pages/scripts/components-date-time-pickers.min.js')}}" type="text/javascript"></script>
<!-- END PAGE LEVEL PLUGINS -->
<script src="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/jquery-validation/js/jquery.validate.min.js')}}" type="text/javascript"></script>
<script src="{{url('resources/views/backend/users/user_add_form_validation.js')}}" type="text/javascript"></script>
<!-- END PAGE LEVEL PLUGINS -->
<script src="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/bootstrap-fileinput/bootstrap-fileinput.js')}}" type="text/javascript"></script>

<script>
    $(document).ready(function() {
        var role_id = $("#role_id").val();
        if (role_id == 4) {
            $('.for_driver').show();
            $('.for_partner_billing_address').hide();
            $('.for_partner_supplier').hide();
        } else if (role_id == 3) {
            $('.for_partner_billing_address').show();
            $('.for_driver').hide();
        } else if (role_id == 3 || role_id == 5) {
            $('.for_partner_supplier').show();
            $('.for_driver').hide();
        } else {
            $('.for_driver').hide();
            $('.for_partner_billing_address').hide();
            $('.for_partner_supplier').hide();
        }
    });

    $(document).ready(function() {
        var role_id_uri = $("#role_id_uri").val();
        if (role_id_uri == 4) {
            $('.for_driver').show();
            $('.for_partner_billing_address').hide();
            $('.for_partner_supplier').hide();
        } else if (role_id_uri == 3) {
            $('.for_partner_billing_address').show();
            $('.for_driver').hide();
        } else if (role_id_uri == 3 || role_id_uri == 5) {
            $('.for_partner_supplier').show();
            $('.for_driver').hide();
        } else {
            $('.for_driver').hide();
            $('.for_partner_billing_address').hide();
            $('.for_partner_supplier').hide();
        }
    });

    $("#role_id").change(function() {
        var role_id = $("#role_id").val();
        if (role_id == 4) {
            $('.for_driver').show();
            $('.for_partner_billing_address').hide();
            $('.for_partner_supplier').hide();
        } else if (role_id == 3) {
            $('.for_partner_billing_address').show();
            $('.for_driver').hide();
        } else if (role_id == 3 || role_id == 5) {
            $('.for_partner_supplier').show();
            $('.for_driver').hide();
        } else {
            $('.for_driver').hide();
            $('.for_partner_billing_address').hide();
            $('.for_partner_supplier').hide();
        }

    });

</script>

@endsection
