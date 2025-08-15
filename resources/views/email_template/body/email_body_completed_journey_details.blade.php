{{-- <tr>
    <td><strong>Chauffeur Status</strong></td>
</tr>
--}}
<tr>
    {{-- <td><strong><u>Job number & clients name</u></strong></td> --}}
    <td><strong><u>Partner Booking No.: {{ $bookingSel->partner_booking_no ?? '' }} & Passenger Name: {{ $bookingSel->c_title ?? '' }} {{ $bookingSel->c_first_name ?? '' }} {{ $bookingSel->c_last_name ?? '' }}</u></strong></td>
</tr><br>

@if($bookingSel->driver_process_status_id == 2)
<tr>
    <td><strong>1. Dispatched</strong></td>
</tr>
<tr>
    <td>The Chauffeur Dispatched : {{ \App\Libraries\Globallibrary::datetimeMinFullAMPMFormat($bookingSel->driver_dispatch_date)}}</td>
</tr><br>
@endif
@if(isset($bookingDriverLocationTrackList) && !empty($bookingDriverLocationTrackList) && count($bookingDriverLocationTrackList)>0)
    @foreach($bookingDriverLocationTrackList as $key=>$val)
        @if(isset($val->driver_process_status_id))
            <tr>
                <td><strong>{{$key + 2}}. {{$val->driver_process_status ?? ''}}</strong></td>
            </tr>
            @if($val->driver_process_status_id == 3)
            <tr>
                <td>The Chauffeur is on the way now : {{ \App\Libraries\Globallibrary::datetimeMinFullAMPMFormat($val->status_changed_datetime)}}</td>
            </tr><br>
            @endif
            @if($val->driver_process_status_id == 4)
            <tr>
                <td>The Chauffeur is on site at : {{ \App\Libraries\Globallibrary::datetimeMinFullAMPMFormat($val->status_changed_datetime)}}</td>
            </tr><br>
            @endif
            @if($val->driver_process_status_id == 5)
            <tr>
                <td>The Chauffeur met the pax at : {{ \App\Libraries\Globallibrary::datetimeMinFullAMPMFormat($val->status_changed_datetime)}}</td>
            </tr><br>
            @endif
            @if($val->driver_process_status_id == 6)
            <tr>
                <td>The Pax on Board : {{ \App\Libraries\Globallibrary::datetimeMinFullAMPMFormat($val->status_changed_datetime)}}</td>
            </tr><br>
            @endif
            @if($val->driver_process_status_id == 7)
            <tr>
                <td>There is additional stop on the way to final destination</td>
            </tr><br>
            @endif
            @if($val->driver_process_status_id == 8)
            <tr>
                <td>This service is completed well at {{ \App\Libraries\Globallibrary::datetimeMinFullAMPMFormat($val->status_changed_datetime)}}</td>
            </tr><br>
            @endif
        @endif
    @endforeach
@endif
