<div class="modal fade bs-modal-lg" id="bookingAdditionalStop_{{ $bookingInfo->id }}" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
                <h4 class="modal-title"><i class="fa fa-info-circle" style="color: #F9E491;"></i> Additional Stops Location </h4>
            </div>
            <div class="modal-body">
                <div class="portlet blue-hoki box">
                    <div class="portlet-body">

                        @if(isset($bookingInfo->additional_stop_location_main) && !empty($bookingInfo->additional_stop_location_main))
                        <div class="row static-info">
                            <div class="col-md-5 name">Additional Stop Location:</div>
                            <div class="col-md-7 value">{{ $bookingInfo->additional_stop_location_main ?? '' }}</div>
                        </div><hr>
                        @endif

                        @if(isset($additionalLocationList) && !empty($additionalLocationList) && count($additionalLocationList)>0)
                            @foreach ($additionalLocationList as $adloc)
                            <div class="row static-info">
                                <div class="col-md-5 name">Additional Stop  Location:</div>
                                <div class="col-md-7 value">{{ $adloc->additional_stop_location ?? '' }}</div>
                            </div><hr>
                            @endforeach
                        @endif

                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn dark btn-outline" data-dismiss="modal"><i class="icon-close"></i>
                    Cancel
                </button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
</div>
