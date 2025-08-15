<div class="modal fade bs-modal-sm" id="additionalStopModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
                <h4 class="modal-title"><i class="fa fa-info-circle" style="color: #F9E491;"></i> Additional Stop
                </h4>
            </div>

            <div class="modal-body"> Please enter the additional stop below<br>
                <input type="text" name="additional_stop_location" id="additional_stop_location_modal" class="form-control" required="" placeholder="Enter Additional Stop" value="" style="margin-top: 10px;">
            </div>

            <input type="hidden" id="ids">
            <input type="hidden" id="driver_process_status_ids">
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
{{-- <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBai5rw5PFE37T18ZQmvVPIlZnEKEHU8Vw&libraries=places"></script> --}}
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyApIXDHi6K55vbjjSJjXIcJyc8_7rbGlfM&v=3.exp&libraries=places,drawing"></script>
<script>
    $(document).ready(function () {
        var location = document.getElementById('additional_stop_location_modal');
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
            // console.log(mesg);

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
<?php */ ?>