<div class="table" style="margin: 20px 0;">
    <table style="width: 100%; border:1px solid #eeeeee;">
        <tr style="background-color: #9BC2E6;">
            <td style="padding: 5px; font-weight: bold;">{{ $partner_info->name ?? '' }}</td>
            <td style="padding: 5px;"><strong>Booked Date/Request Date : </strong> {{ $bookingSel->requested_date ?? '' }}</td>
        </tr>
        <tr style="background-color: #9BC2E6;">
            <td style="padding: 5px; font-weight: bold;">Partner Booking no.</td>
            <td style="padding: 5px;"><strong>{{ $bookingSel->partner_booking_no ?? '' }}</strong></td>
        </tr>
        <?php /* ?>
        <tr style="background-color: #9BC2E6;">
            <td style="padding: 5px; font-weight: bold;">Booking no.</td>
            <?php
            $bookingArr = explode('BKN_',$bookingSel->booking_no);
            ?>
            <td style="padding: 5px;"><strong>{{ $bookingArr[1] ?? '' }}</strong></td>
        </tr>
        <?php */ ?>
        <tr style="background-color: #9BC2E6;">
            <td style="padding: 5px; font-weight: bold;">Confirmation No..</td>
            <td style="padding: 5px;"><strong>{{ $bookingSel->confirmation_no ?? '' }}</strong></td>
        </tr>
    </table>
    <table style="width: 100%; border:1px solid #eeeeee;">
        <?php /* ?>
        <tr style="background-color: #D6DCE4;">
            <td style="padding: 5px; font-weight: bold;">Date of Journey (Pick up date time)</td>
            <td style="padding: 5px;">{{ $bookingSel->pick_up_date ?? '' }} {{ $bookingSel->pick_up_time ?? '' }}</td>
        </tr>
        <?php */ ?>
        @if(isset($bookingSel->pick_up_date) && !empty($bookingSel->pick_up_date))
        <tr style="background-color: #D6DCE4;">
            <td style="padding: 5px; font-weight: bold;">お迎え日時 (Pick up Date)</td>
            <td style="padding: 5px;">{{ $bookingSel->pick_up_date ?? '' }}</td>
        </tr>
        @endif
        @if(isset($bookingSel->pick_up_time) && !empty($bookingSel->pick_up_time))
        <tr style="background-color: #D6DCE4;">
            <td style="padding: 5px; font-weight: bold;">お迎え時間 (Pick up time)</td>
            <td style="padding: 5px;">{{ $bookingSel->pick_up_time ?? '' }}</td>
        </tr>
        @endif
        @if(isset($bookingSel->c_first_name) && !empty($bookingSel->c_first_name))
        <tr style="background-color: #D6DCE4;">
            <td style="padding: 5px; font-weight: bold;">お客様名 (PAX Name)</td>
            <td style="padding: 5px;">{{ $bookingSel->c_title ?? '' }} {{ $bookingSel->c_first_name ?? '' }} {{ $bookingSel->c_last_name ?? '' }}</td>
        </tr>
        @endif
        @if(isset($bookingSel->c_display_name) && !empty($bookingSel->c_display_name))
        <tr style="background-color: #D6DCE4;">
            <td style="padding: 5px; font-weight: bold;">ネームボード (Name Board(Signage)(Display name))</td>
            <td style="padding: 5px;">{{ $bookingSel->c_display_name ?? '' }}</td>
        </tr>
        @endif
        @if(isset($bookingSel->c_mobile) && !empty($bookingSel->c_mobile))
        <tr style="background-color: #D6DCE4;">
            <td style="padding: 5px; font-weight: bold;">連絡先 (PAX Contact.)</td>
            <td style="padding: 5px;">{{ $bookingSel->dialing_code ?? '' }} {{ $bookingSel->c_mobile ?? '' }}</td>
        </tr>
        @endif
        @if(isset($bookingSel->c_email) && !empty($bookingSel->c_email))
        <tr style="background-color: #D6DCE4;">
            <td style="padding: 5px; font-weight: bold;">メール (PAX Email)</td>
            <td style="padding: 5px;">{{ $bookingSel->c_email ?? '' }}</td>
        </tr>
        @endif
        @if(isset($bookingSel->body_style_type) && !empty($bookingSel->body_style_type))
        <tr style="background-color: #D6DCE4;">
            <td style="padding: 5px; font-weight: bold;">車種 (Car Model)</td>
            <td style="padding: 5px;">{{ $bookingSel->body_style_type ?? '' }}</td>
        </tr>
        @endif
        @if(isset($bookingSel->vehicle_type_name) && !empty($bookingSel->vehicle_type_name))
        <tr style="background-color: #D6DCE4;">
            <td style="padding: 5px; font-weight: bold;">車名 (Vehicle Type)</td>
            <td style="padding: 5px;">{{ $bookingSel->vehicle_type_name ?? '' }}</td>
        </tr>
        @endif
        @if(isset($bookingSel->colour) && !empty($bookingSel->colour))
        <tr style="background-color: #D6DCE4;">
            <td style="padding: 5px; font-weight: bold;">Vehicle Color</td>
            <td style="padding: 5px;">{{ $bookingSel->colour ?? '' }}</td>
        </tr>
        @endif
        @if(isset($bookingSel->vehicle_name) && !empty($bookingSel->vehicle_name))
        <tr style="background-color: #D6DCE4;">
            <td style="padding: 5px; font-weight: bold;">Vehicle Name</td>
            <td style="padding: 5px;">{{ $bookingSel->vehicle_name ?? '' }}</td>
        </tr>
        @endif

        @if(isset($bookingSel->pick_up_location) && !empty($bookingSel->pick_up_location))
        <tr style="background-color: #D6DCE4;">
            <td style="padding: 5px; font-weight: bold;">お迎え先 (Pick up location)</td>
            <td style="padding: 5px;">{{ $bookingSel->pick_up_location ?? '' }}</td>
        </tr>
        @endif
        @if(isset($bookingSel->pickup_terminal) && !empty($bookingSel->pickup_terminal))
        <tr style="background-color: #D6DCE4;">
            <td style="padding: 5px; font-weight: bold;">ターミナル (Terminal)</td>
            <td style="padding: 5px;">{{ $bookingSel->pickup_terminal ?? '' }}</td>
        </tr>
        @endif
        @if(isset($bookingSel->arr_flight_no) && !empty($bookingSel->arr_flight_no))
        <tr style="background-color: #D6DCE4;">
            <td style="padding: 5px; font-weight: bold;">到着便名 (Arr. Flight no.)</td>
            <td style="padding: 5px;">{{ $bookingSel->arr_flight_no ?? '' }}</td>
        </tr>
        @endif
        <?php /* ?>
        <tr style="background-color: #D6DCE4;">
            <td style="padding: 5px; font-weight: bold;">Arr. Flight Landing Date</td>
            <td style="padding: 5px;">
                @if($bookingSel->arr_flight_date != '0000-00-00')
                {{ $bookingSel->arr_flight_date ?? '' }}
                @else
                -
                @endif
            </td>
        </tr>
        <?php */ ?>
        @if(isset($bookingSel->arr_flight_date) && !empty($bookingSel->arr_flight_date))
        <tr style="background-color: #D6DCE4;">
            <td style="padding: 5px; font-weight: bold;">フライト到着時間 (Arr. Flight Landing Time)</td>
            <td style="padding: 5px;">
                @if($bookingSel->arr_flight_date != '0000-00-00')
                {{ $bookingSel->arr_flight_time ?? '' }}
                @else
                -
                @endif
            </td>
        </tr>
        @endif
        <tr style="background-color: #D6DCE4;">
            <td style="padding: 5px; font-weight: bold;">立ち寄り先 (Additional Stop)</td>
            <td style="padding: 5px;">{{isset($bookingSel->additional_stop) && $bookingSel->additional_stop=='Yes'?$bookingSel->additional_stop:'No'}}</td>
        </tr>

        @if(isset($bookingSel->additional_stop_location_main) && !empty($bookingSel->additional_stop_location_main))
            <tr style="background-color: #D6DCE4;">
                <td style="padding: 5px; font-weight: bold;">行先 (Stops/Place of Visit/additional stop location)</td>
                <td style="padding: 5px;">{{ $bookingSel->additional_stop_location_main ?? '' }}</td>
            </tr>
        @endif
        @if(isset($additionalLocationList) && !empty($additionalLocationList))
            @foreach ($additionalLocationList as $key=>$val)
                <tr style="background-color: #D6DCE4;">
                    <td style="padding: 5px; font-weight: bold;">ストップ{{ $key + 1 }} (Additional Stop  Location {{ $key + 1 }})</td>
                    {{-- <td style="padding: 5px; font-weight: bold;">Additional Stop  Location</td> --}}
                    <td style="padding: 5px;">{{ $val->additional_stop_location ?? '' }}</td>
                </tr>
            @endforeach
        @endif
        @if(isset($bookingSel->drop_off_location) && !empty($bookingSel->drop_off_location))
        <tr style="background-color: #D6DCE4;">
            <td style="padding: 5px; font-weight: bold;">お送り先 (Drop off location)</td>
            <td style="padding: 5px;">{{ $bookingSel->drop_off_location ?? '' }}</td>
        </tr>
        @endif
        @if(isset($bookingSel->drop_off_terminal) && !empty($bookingSel->drop_off_terminal))
        <tr style="background-color: #D6DCE4;">
            <td style="padding: 5px; font-weight: bold;">ターミナル (Drop off Terminal)</td>
            <td style="padding: 5px;">{{ $bookingSel->drop_off_terminal ?? '' }}</td>
        </tr>
        @endif
        @if(isset($bookingSel->dep_flight_no) && !empty($bookingSel->dep_flight_no))
        <tr style="background-color: #D6DCE4;">
            <td style="padding: 5px; font-weight: bold;">到着便名 (Dep. Flight no.)</td>
            <td style="padding: 5px;">{{ $bookingSel->dep_flight_no ?? '' }}</td>
        </tr>
        @endif
        @if(isset($bookingSel->dep_flight_date) && !empty($bookingSel->dep_flight_date))
        <tr style="background-color: #D6DCE4;">
            <td style="padding: 5px; font-weight: bold;">出発日 (Dep. Flight Date.)</td>
            <td style="padding: 5px;">
                @if($bookingSel->dep_flight_date != '0000-00-00')
                {{ $bookingSel->dep_flight_date ?? '' }}
                @else
                -
                @endif
            </td>
        </tr>
        @endif
        @if(isset($bookingSel->dep_flight_time) && !empty($bookingSel->dep_flight_time))
        <tr style="background-color: #D6DCE4;">
            <td style="padding: 5px; font-weight: bold;">フライト出発時間 (Dep. Flight Time.)</td>
            <td style="padding: 5px;">
                @if($bookingSel->dep_flight_date != '0000-00-00')
                {{ $bookingSel->dep_flight_time ?? '' }}
                @else
                -
                @endif
            </td>
        </tr>
        @endif
        @if(isset($bookingSel->no_of_passengers) && !empty($bookingSel->no_of_passengers))
        <tr style="background-color: #D6DCE4;">
            <td style="padding: 5px; font-weight: bold;">人数 (Total number of PAX)</td>
            <td style="padding: 5px;">{{ $bookingSel->no_of_passengers ?? '' }}</td>
        </tr>
        @endif
        @if(isset($bookingSel->luggage_count) && !empty($bookingSel->luggage_count))
        <tr style="background-color: #D6DCE4;">
            <td style="padding: 5px; font-weight: bold;">荷物個数 (No. of Luggage)</td>
            <td style="padding: 5px;">{{ $bookingSel->luggage_count ?? '' }}</td>
        </tr>
        @endif
        @if(isset($bookingSel->accessibles) && !empty($bookingSel->accessibles))
        <tr style="background-color: #D6DCE4;">
            <td style="padding: 5px; font-weight: bold;">Accessibles</td>
            <td style="padding: 5px;">{{ $bookingSel->accessibles ?? '' }}</td>
        </tr>
        @endif
        @if(isset($bookingSel->other_request) && !empty($bookingSel->other_request))
        <tr style="background-color: #D6DCE4;">
            <td style="padding: 5px; font-weight: bold;">注意事項 (Note/Special Instructions)</td>
            <td style="padding: 5px;">{{ $bookingSel->other_request ?? '' }}</td>
        </tr>
        @endif
    </table>
</div>
