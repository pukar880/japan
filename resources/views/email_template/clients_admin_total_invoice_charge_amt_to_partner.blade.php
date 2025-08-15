@include('email_template.inc.header')

<strong>Dear Sir/Madam,</strong><br>
<div class="table" style="margin: 20px 0;">
    <table style="width: 100%; border:1px solid #eeeeee; margin-bottom: 20px;">
        {{-- <tr>
            <td><strong>Momento jP charge amount is {{ CURRENCY_SYMBOL }}{{ $admin_charge_amt ?? 0 }} for this Booking ID#: {{ $booking_id ?? '' }}</strong></td>
        </tr> --}}

        <tr>
            <td><strong>For this Booking ID#: {{ $booking_id ?? '' }} </strong></td>
        </tr>
        <tr>
            <td>&nbsp;</td>
        </tr>

        <?php
        $admin_charge_amt = isset($admin_charge_amt)?$admin_charge_amt:0;
        $supplier_charge_amt = isset($driver_charges['supplier_charge_amt'])?$driver_charges['supplier_charge_amt']:0;
        $driver_waiting_charge_amt_title = isset($driver_charges['driver_waiting_charge_amt_title'])?$driver_charges['driver_waiting_charge_amt_title']:'';
        $driver_waiting_charge_amt = isset($driver_charges['driver_waiting_charge_amt'])?$driver_charges['driver_waiting_charge_amt']:0;
        $driver_additional_amt_title = isset($driver_charges['driver_additional_amt_title'])?$driver_charges['driver_additional_amt_title']:'';
        $driver_additional_amt = isset($driver_charges['driver_additional_amt'])?$driver_charges['driver_additional_amt']:0;
        $driver_airport_transfer_charge_title = isset($driver_charges['driver_airport_transfer_charge_title'])?$driver_charges['driver_airport_transfer_charge_title']:'';
        $driver_airport_transfer_charge = isset($driver_charges['driver_airport_transfer_charge'])?$driver_charges['driver_airport_transfer_charge']:0;
        $driver_disposal_charge_title = isset($driver_charges['driver_disposal_charge_title'])?$driver_charges['driver_disposal_charge_title']:'';
        $driver_disposal_charge = isset($driver_charges['driver_disposal_charge'])?$driver_charges['driver_disposal_charge']:0;
        $driver_tolls_charge_title = isset($driver_charges['driver_tolls_charge_title'])?$driver_charges['driver_tolls_charge_title']:'';
        $driver_tolls_charge = isset($driver_charges['driver_tolls_charge'])?$driver_charges['driver_tolls_charge']:0;
        $driver_parking_charge_title = isset($driver_charges['driver_parking_charge_title'])?$driver_charges['driver_parking_charge_title']:'';
        $driver_parking_charge = isset($driver_charges['driver_parking_charge'])?$driver_charges['driver_parking_charge']:0;
        $driver_late_night_surcharge_title = isset($driver_charges['driver_late_night_surcharge_title'])?$driver_charges['driver_late_night_surcharge_title']:'';
        $driver_late_night_surcharge = isset($driver_charges['driver_late_night_surcharge'])?$driver_charges['driver_late_night_surcharge']:0;
        $driver_early_morning_surcharge_title = isset($driver_charges['driver_early_morning_surcharge_title'])?$driver_charges['driver_early_morning_surcharge_title']:'';
        $driver_early_morning_surcharge = isset($driver_charges['driver_early_morning_surcharge'])?$driver_charges['driver_early_morning_surcharge']:0;
        $driver_other_charge_title = isset($driver_charges['driver_other_charge_title'])?$driver_charges['driver_other_charge_title']:'';
        $driver_other_charge = isset($driver_charges['driver_other_charge'])?$driver_charges['driver_other_charge']:0;
        $driver_tax_title = isset($driver_charges['driver_tax_title'])?$driver_charges['driver_tax_title']:'';
        $driver_tax = isset($driver_charges['driver_tax'])?$driver_charges['driver_tax']:0;
        $total_admin_charge_to_partner = $admin_charge_amt + $supplier_charge_amt + $driver_waiting_charge_amt + $driver_additional_amt + $driver_airport_transfer_charge + $driver_disposal_charge +  $driver_tolls_charge +  $driver_parking_charge +  $driver_late_night_surcharge + $driver_early_morning_surcharge +  $driver_other_charge + $driver_tax
        ?>
        {{-- @if($admin_charge_amt != 0) --}}
            <tr>
            <td><strong>Momento jP charge amount is {{ CURRENCY_SYMBOL }}{{ $admin_charge_amt ?? 0 }} </strong></td>
        </tr>
        {{-- @endif --}}
        {{-- @if($supplier_charge_amt != 0) --}}
        {{-- <tr>
            <td><strong>Supplier charge amount is {{ CURRENCY_SYMBOL }}{{ $supplier_charge_amt ?? 0 }} </strong></td>
        </tr> --}}
        {{-- @endif --}}
        {{-- @if($driver_waiting_charge_amt != 0) --}}
        <tr>
            <td><strong>{{ $driver_waiting_charge_amt_title ?? '' }} {{ CURRENCY_SYMBOL }}{{ $driver_waiting_charge_amt ?? 0 }} </strong></td>
        </tr>
        {{-- @endif --}}
        {{-- @if($driver_additional_amt != 0) --}}
        <tr>
            <td><strong>{{ $driver_additional_amt_title ?? '' }} {{ CURRENCY_SYMBOL }}{{ $driver_additional_amt ?? 0 }} </strong></td>
        </tr>
        {{-- @endif --}}
        {{-- @if($driver_airport_transfer_charge != 0) --}}
        <tr>
            <td><strong>{{ $driver_airport_transfer_charge_title ?? '' }} {{ CURRENCY_SYMBOL }}{{ $driver_airport_transfer_charge ?? 0 }} </strong></td>
        </tr>
        {{-- @endif --}}
        {{-- @if($driver_disposal_charge != 0) --}}
        <tr>
            <td><strong>{{ $driver_disposal_charge_title ?? '' }} {{ CURRENCY_SYMBOL }}{{ $driver_disposal_charge ?? 0 }} </strong></td>
        </tr>
        {{-- @endif --}}
        {{-- @if($driver_tolls_charge != 0) --}}
        <tr>
            <td><strong>{{ $driver_tolls_charge_title ?? '' }} {{ CURRENCY_SYMBOL }}{{ $driver_tolls_charge ?? 0 }} </strong></td>
        </tr>
        {{-- @endif --}}
        {{-- @if($driver_parking_charge != 0) --}}
        <tr>
            <td><strong>{{ $driver_parking_charge_title ?? '' }} {{ CURRENCY_SYMBOL }}{{ $driver_parking_charge ?? 0 }} </strong></td>
        </tr>
        {{-- @endif --}}
        {{-- @if($driver_late_night_surcharge != 0) --}}
        <tr>
            <td><strong>{{ $driver_late_night_surcharge_title ?? '' }} {{ CURRENCY_SYMBOL }}{{ $driver_late_night_surcharge ?? 0 }} </strong></td>
        </tr>
        {{-- @endif --}}
        {{-- @if($driver_early_morning_surcharge != 0) --}}
        <tr>
            <td><strong>{{ $driver_early_morning_surcharge_title ?? '' }} {{ CURRENCY_SYMBOL }}{{ $driver_early_morning_surcharge ?? 0 }} </strong></td>
        </tr>
        {{-- @endif --}}
        {{-- @if($driver_other_charge != 0) --}}
        <tr>
            <td><strong>{{ $driver_other_charge_title ?? '' }} {{ CURRENCY_SYMBOL }}{{ $driver_other_charge ?? 0 }} </strong></td>
        </tr>
        {{-- @endif --}}
        {{-- @if($driver_tax != 0) --}}
        <tr>
            <td><strong>{{ $driver_tax_title ?? '' }} {{ CURRENCY_SYMBOL }}{{ $driver_tax ?? 0 }} </strong></td>
        </tr>
         {{-- @endif --}}
        <tr>
            <td style="background-color: #4a83b6;"><strong>Total charge {{ CURRENCY_SYMBOL }}{{ $total_admin_charge_to_partner ?? 0 }} </strong></td>
        </tr>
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
@include('email_template.inc.footer_for_partner')
{{-- @include('email_template.inc.footer_for_supplier') --}}
<?php //die(); ?>


