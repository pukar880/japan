<div class="modal fade bs-modal-lg" id="driverMessageDetailList_{{ $bookingSel->id }}" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
                <h4 class="modal-title"><i class="fa fa-info-circle" style="color: #F9E491;"></i> Chauffeur Message List </h4>
            </div>
            <div class="modal-body">
                <div class="portlet blue-hoki box">
                    <div class="portlet-body">
                        <div class="row static-info">
                            <div class="col-md-5 name">Booking ID#:</div>
                            <div class="col-md-7 value">{{ $bookingSel->id }}</div>
                        </div><hr>
                        @if(isset($driverMessageInfo) && !empty($driverMessageInfo) && count($driverMessageInfo)>0)
                        @foreach ($driverMessageInfo as $dmsg)
                        <?php $driver_process_statusSel = \App\Libraries\Globallibrary::driver_process_statusSel($dmsg->driver_process_status_id); ?>
                        <div class="row static-info">
                            <div class="col-md-5 name">{{$driver_process_statusSel->title ?? '' }}:</div>
                            <div class="col-md-7 value">{{$dmsg->message ?? '' }}<br><b>Message Date : </b><i>{{ \App\Libraries\Globallibrary::dateFormat_jsfy_d_smallAMPMs_Format($dmsg->message_date)}}</i></div>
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
