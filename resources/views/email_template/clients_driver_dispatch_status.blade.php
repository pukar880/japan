
<?php if (in_array(Auth::user()->role_id, [1,2,6,5]) && isset($datas['modal_ids']) && $datas['modal_ids']!='') { ?>
    {!! $bookingSel->email_description ?? '' !!}
<?php } else { ?>
    @include('email_template.inc.header')
    <strong>Chauffeur Status</strong> {{ $bookingSel->partner_booking_no ?? '' }} , {{ $bookingSel->pick_up_date ?? '' }}）/Pick Up Time {{ $bookingSel->pick_up_time ?? '' }}）/Client Name{{ $bookingSel->c_first_name ?? '' }} {{ $bookingSel->c_last_name ?? '' }}<br>
    <div class="table" style="margin: 20px 0;">
        <table style="width: 100%; border:1px solid #eeeeee; margin-bottom: 20px;">
            @if(isset($driverMessageSel->message) && !empty($driverMessageSel->message))
            <tr>
                <td>Chauffeur Message : <strong>{{ $driverMessageSel->message ?? '' }}</strong></td>
            </tr>
            <tr>
                <td>&nbsp;</td>
            </tr>
            @endif
            @if(isset($bookingSel) && $bookingSel->driver_process_status_id != 8)
                @include('email_template.body.email_body_completed_journey_details')
            @elseif(isset($bookingSel) && $bookingSel->driver_process_status_id == 8)
                @include('email_template.body.email_body_completed_journey_details_summary')
                <tr>
                    {{-- <td>Our billing team will send you invoice accordingly.</td> --}}
                    <td>Thank you & our billing team will send you invoice accordingly.</td>
                </tr>
                @if(isset($bookingSel) && $bookingSel->driver_process_status_id == 8)
                {{-- @include('email_template.body.email_body') --}}
                @endif
            @endif
        </table>
    </div>
    <p>Thank you.</p>
    <p>Regards,</p>
    @include('email_template.inc.footer_for_partner')
    {{-- @include('email_template.inc.footer_for_supplier') --}}
<?php } ?>
<?php //die(); ?>


