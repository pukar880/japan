@include('email_template.inc.header')

<strong>Dear Sir/Madam,</strong><br>
<div class="table" style="margin: 20px 0;">
    <table style="width: 100%; border:1px solid #eeeeee; margin-bottom: 20px;">
        <tr>
            <td><strong>Charge amount to supplier detail for this Booking ID#: {{ $booking_id ?? '' }}</strong></td>
        </tr>
        @if(isset($driver_waiting_charge_amt) && $driver_waiting_charge_amt != 0)
            <tr>
            <td><strong>{{ $driver_waiting_charge_amt_title ?? '' }} {{ CURRENCY_SYMBOL }}{{ $driver_waiting_charge_amt ?? 0 }}</strong></td>
        </tr>
        @endif
        @if(isset($driver_additional_amt) && $driver_additional_amt != 0)
        <tr>
            <td><strong>{{ $driver_additional_amt_title ?? '' }} {{ CURRENCY_SYMBOL }}{{ $driver_additional_amt ?? 0 }}</strong></td>
        </tr>
        @endif
        @if(isset($driver_airport_transfer_charge) && $driver_airport_transfer_charge != 0)
        <tr>
            <td><strong>{{ $driver_airport_transfer_charge_title ?? '' }} {{ CURRENCY_SYMBOL }}{{ $driver_airport_transfer_charge ?? 0 }}</strong></td>
        </tr>
        @endif
        @if(isset($driver_disposal_charge) && $driver_disposal_charge != 0)
        <tr>
            <td><strong>{{ $driver_disposal_charge_title ?? ''}} {{ CURRENCY_SYMBOL }}{{ $driver_disposal_charge ?? 0 }}</strong></td>
        </tr>
        @endif
        @if(isset($driver_tolls_charge) && $driver_tolls_charge != 0)
        <tr>
            <td><strong>{{ $driver_tolls_charge_title ?? '' }} {{ CURRENCY_SYMBOL }}{{ $driver_tolls_charge ?? 0 }}</strong></td>
        </tr>
        @endif
        @if(isset($driver_parking_charge) && $driver_parking_charge != 0)
        <tr>
            <td><strong>{{ $driver_parking_charge_title ?? '' }} {{ CURRENCY_SYMBOL }}{{ $driver_parking_charge ?? 0 }}</strong></td>
        </tr>
        @endif
        @if(isset($driver_late_night_surcharge) && $driver_late_night_surcharge != 0)
        <tr>
            <td><strong>{{ $driver_late_night_surcharge_title ?? '' }} {{ CURRENCY_SYMBOL }}{{ $driver_late_night_surcharge ?? 0 }}</strong></td>
        </tr>
        @endif
        @if(isset($driver_early_morning_surcharge) && $driver_early_morning_surcharge != 0)
        <tr>
            <td><strong>{{ $driver_early_morning_surcharge_title ?? '' }} {{ CURRENCY_SYMBOL }}{{ $driver_early_morning_surcharge ?? 0 }}</strong></td>
        </tr>
        @endif
        @if(isset($driver_other_charge) && $driver_other_charge != 0)
        <tr>
            <td><strong>{{ $driver_other_charge_title ?? '' }} {{ CURRENCY_SYMBOL }}{{ $driver_other_charge ?? 0 }}</strong></td>
        </tr>
        @endif
        @if(isset($driver_tax) && $driver_tax != 0)
        <tr>
            <td><strong>{{ $driver_tax_title ?? '' }} {{ CURRENCY_SYMBOL }}{{ $driver_tax ?? 0 }}</strong></td>
        </tr>
        @endif
    </table>

    <?php /* ?>
    <table style="width: 100%; border:1px solid #eeeeee; margin-bottom: 20px;">
        <tr>
            <td><button type="button" class="btn green" style="background-color: #f58320 !important;
                border: 1px solid #f58320 !important;
                padding: 5px !important;
                color: #FFFFFF !important;
                font-weight: bold;"> Note</button> : <span style="color: #4a83b6"> This is an auto generated message. Please do not reply back to this email. Use below emails for further inquiries. Thank you.</span></td>
        </tr>
    </table>
    <?php */ ?>
</div>
@include('email_template.inc.footer')
<?php //die(); ?>


