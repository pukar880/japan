<div class="modal fade bs-modal-sm" id="confirmAddPickupLocation" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
                <h4 class="modal-title"><i class="fa fa-info-circle" style="color: #F9E491;"></i> Add Location
                </h4>
            </div>
            <div class="modal-body"> Do you want to add location?<span class="required"> * </span><br>
                <input type="text" name="pick_up_location_name" id="pick_up_location_name" class="form-control" required="" placeholder="Enter Location" value="" style="margin-top: 10px;">
            </div>

            <div class="form-group" style="display: none;">
                <label class="control-label col-md-2">Latitude</label>
                <div class="col-md-3">
                    <input type="hidden" name="pick_up_latitude" id="pick_up_latitude" class="form-control"
                           placeholder="Enter Location Latitude" value=""/>
                </div>
                <label class="control-label col-md-2">Longitude</label>
                <div class="col-md-3">
                    <input type="hidden" name="pick_up_longitude" id="pick_up_longitude" class="form-control"
                           placeholder="Enter Location Longitude" value=""/>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn green confirm_yes" id="confirm_yes"><i class="icon-check"></i> Yes
                </button>
                <button type="button" class="btn dark btn-outline" data-dismiss="modal"><i class="icon-close"></i>
                    No
                </button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
</div>


<div class="modal fade bs-modal-sm" id="confirmAddDropoffLocation" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
                <h4 class="modal-title"><i class="fa fa-info-circle" style="color: #F9E491;"></i> Add Location
                </h4>
            </div>
            <div class="modal-body"> Do you want to add location?<span class="required"> * </span><br>
                <input type="text" name="drop_off_location_name" id="drop_off_location_name" class="form-control" required="" placeholder="Enter Location" value="" style="margin-top: 10px;">
            </div>

            <div class="form-group" style="display: none;">
                <label class="control-label col-md-2">Latitude</label>
                <div class="col-md-3">
                    <input type="hidden" name="drop_off_latitude" id="drop_off_latitude" class="form-control"
                           placeholder="Enter Location Latitude" value=""/>
                </div>
                <label class="control-label col-md-2">Longitude</label>
                <div class="col-md-3">
                    <input type="hidden" name="drop_off_longitude" id="drop_off_longitude" class="form-control"
                           placeholder="Enter Location Longitude" value=""/>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn green confirm_yes" id="confirm_yes"><i class="icon-check"></i> Yes
                </button>
                <button type="button" class="btn dark btn-outline" data-dismiss="modal"><i class="icon-close"></i>
                    No
                </button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
</div>

<?php /* ?>
{{-- <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyApIXDHi6K55vbjjSJjXIcJyc8_7rbGlfM&v=3.exp&libraries=places,drawing"></script> --}}
    <script>
        $(document).ready(function () {
            // var pick_up_location = document.getElementById('pick_up_location_name');
            // var autocomplete = new google.maps.places.Autocomplete(pick_up_location);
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
                $('#pick_up_latitude').val(latitude);
                $('#pick_up_longitude').val(longitude);

            });
        });
    </script>
    <script>
        $(document).ready(function () {
            // var drop_off_location = document.getElementById('drop_off_location_name');
            // var autocomplete = new google.maps.places.Autocomplete(drop_off_location);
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
                $('#drop_off_latitude').val(latitude);
                $('#drop_off_longitude').val(longitude);

            });
        });
    </script>
    <?php */ ?>
