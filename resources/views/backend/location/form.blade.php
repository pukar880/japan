@extends('backend.template.main_template')
@section('site_title')<title>{{ $title ?? config('app.name') }}</title>@endsection
@section('css')
@endsection
@section('content')
    @include('backend.flash_message.errors')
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
                        <a class="btn btn-transparent dark btn-outline btn-circle btn-sm active"
                           href="{{ URL::previous() }}"><i class="icon-action-undo"></i> Back </a>
                    </div>
                </div>
                <div class="portlet-body">
                    <!-- BEGIN FORM-->
                    {!! Form::open(['class'=>'form-horizontal','id'=>'location','method'=>'post', 'enctype'=>"multipart/form-data"]) !!}
                    <div class="form-body">
                        <div class="alert alert-danger display-hide">
                            <button class="close" data-close="alert"></button>
                            You have some form errors. Please check below.
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-2">Type
                                <span class="required"> * </span>
                            </label>
                            <div class="col-md-2">
                                <select class="form-control select2me" name="types" required>
                                    <option value="">Select Types</option>
                                    <option value="airport"
                                            @if(isset($locationSel->types) && $locationSel->types=='airport') selected @endif>
                                        Airport
                                    </option>
                                    <option value="hotel"
                                            @if(isset($locationSel->types) && $locationSel->types=='hotel') selected @endif>
                                        Hotel
                                    </option>
  <option value="railstation"
                                            @if(isset($locationSel->types) && $locationSel->types=='railstation') selected @endif>
                                        Rail Station
                                    </option>
  <option value="cruiseterminal"
                                            @if(isset($locationSel->types) && $locationSel->types=='cruiseterminal') selected @endif>
                                        Cruise Terminal
                                    </option>

  <option value="others"
                                            @if(isset($locationSel->types) && $locationSel->types=='others') selected @endif>
                                        Others
                                    </option>



                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-2">Location
                                <span class="required"> * </span>
                            </label>
                            <div class="col-md-3">
                                <input type="text" name="location_name" id="location_name" data-required="1"
                                       class="form-control"
                                       required placeholder="Enter Location Name"
                                       value="{{ $locationSel->location_name ?? '' }}"/>
                            </div>
                        </div>

                        <div class="form-group" style="display: none;">
                            <label class="control-label col-md-2">Latitude</label>
                            <div class="col-md-3">
                                <input type="hidden" name="latitude" id="latitude" class="form-control"
                                       placeholder="Enter Location Latitude" value="{{ $locationSel->latitude ?? '' }}"/>
                            </div>
                            <label class="control-label col-md-2">Longitude</label>
                            <div class="col-md-3">
                                <input type="hidden" name="longitude" id="longitude" class="form-control"
                                       placeholder="Enter Location Longitude" value="{{ $locationSel->longitude ?? '' }}"/>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-2">Display Order
                                <span class="required"> * </span>
                            </label>
                            <div class="col-md-3">
                                <input type="number" name="display_order" data-required="1" class="form-control"
                                       required placeholder="Enter Display Order"
                                       value="{{ $locationSel->display_order ?? $max_order_no }}"/></div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-2">Status
                                <span class="required"> * </span>
                            </label>
                            <div class="col-md-2">
                                <select class="form-control select2me" name="status">
                                    <option value="">Select Status</option>
                                    <option value="1"
                                            @if(isset($locationSel->status) && $locationSel->status==1) selected @endif>
                                        Active
                                    </option>
                                    <option value="0"
                                            @if(isset($locationSel->status) && $locationSel->status==0) selected @endif>
                                        Inactive
                                    </option>
                                </select>
                            </div>
                        </div>

                        <div class="form-actions">
                            <div class="row">
                                <div class="col-md-offset-3 col-md-9">
                                    <button type="submit" class="btn green">{{ $btn }}</button>
                                    <a class="btn default" href="{{ URL::previous() }}">Cancel</a>
                                </div>
                            </div>
                        </div>
                        <!-- END VALIDATION STATES-->
                    </div>
                    {!! Form::close() !!}
                    <!-- END FORM-->
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/jquery-validation/js/jquery.validate.min.js')}}"
            type="text/javascript"></script>
    <script src="{{url('resources/views/backend/location/validation.js')}}" type="text/javascript"></script>

    {{-- <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCCBE4uaWttk4iPpmwgzc-PJmZqWLcU-eA&libraries=places"></script> --}}
    {{-- <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBai5rw5PFE37T18ZQmvVPIlZnEKEHU8Vw&libraries=places"></script> --}}
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyApIXDHi6K55vbjjSJjXIcJyc8_7rbGlfM&v=3.exp&libraries=places,drawing"></script>
    <script>
        $(document).ready(function () {
            var location = document.getElementById('location_name');
            var autocomplete = new google.maps.places.Autocomplete(location);
            google.maps.event.addListener(autocomplete, 'place_changed', function () {
                var place = autocomplete.getPlace();
                var address = place.formatted_address;
//                var address_name = place.address_components[0].long_name;
//                var province_name = place.address_components[2].long_name;
//                var country_name = place.address_components[3].long_name;
//                var country_code = place.address_components[3].short_name;
//                var postal_code = place.address_components[4].short_name;
                var latitude = place.geometry.location.lat();
                var longitude = place.geometry.location.lng();

                var mesg = "Address: " + address;
//                mesg += "\nAddress_name: " + address_name;
//                mesg += "\nProvince_name: " + province_name;
//                mesg += "\nCountry_name: " + country_name;
//                mesg += "\nCountry_code: " + country_code;
//                mesg += "\nPostal_code: " + postal_code;
                mesg += "\nLatitude: " + latitude;
                mesg += "\nLongitude: " + longitude;
//                alert(mesg);
                console.log(mesg);

//                $('#address').val(address);
//                $('#address_name').val(address_name);
//                $('#province_name').val(province_name);
//                $('#country_name').val(country_name);
//                $('#country_code').val(country_code);
//                $('#postal_code').val(postal_code);
                $('#latitude').val(latitude);
                $('#longitude').val(longitude);

            });
        });
    </script>

@endsection
