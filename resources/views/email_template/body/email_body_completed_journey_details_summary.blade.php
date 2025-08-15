<tr>
    <td><hr></td>
</tr>
<tr>
    <td>Job Summary: : <strong><u>Partner Booking No.: {{ $bookingSel->partner_booking_no ?? '' }} & Passenger Name: {{ $bookingSel->c_title ?? '' }} {{ $bookingSel->c_first_name ?? '' }} {{ $bookingSel->c_last_name ?? '' }}</u></strong></td>
</tr>
<tr>
    <td><strong>Dispatched :</strong> {{ \App\Libraries\Globallibrary::datetimeMinFullAMPMFormat($bookingSel->driver_dispatch_date)}}</td>
</tr>
@if(isset($bookingDriverLocationTrackList) && !empty($bookingDriverLocationTrackList) && count($bookingDriverLocationTrackList)>0)
    @foreach($bookingDriverLocationTrackList as $val)
        @if(isset($val->driver_process_status_id))
            <tr>
                <td><strong>{{$val->driver_process_status ?? ''}} :</strong> {{ \App\Libraries\Globallibrary::datetimeMinFullAMPMFormat($val->status_changed_datetime )}}</td>
            </tr>
        @endif
    @endforeach
@endif