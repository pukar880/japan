@include('email_template.inc.header')

<strong>Dear Sir/Madam,</strong><br>
<div class="table" style="margin: 20px 0;">
    <table style="width: 100%; border:1px solid #eeeeee; margin-bottom: 20px;">
    <?php
    if($payment_status_check == 1){
        $payment_status = 'Paid';
    }else{
        $payment_status = 'Pending/Unpaid';
    }
    ?>
        <tr>
            <td><strong>Payment status is {{ $payment_status ?? '' }} for this Booking ID#: {{ $booking_id ?? '' }}</strong></td>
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
{{-- @include('email_template.inc.footer') --}}
@include('email_template.inc.footer_for_partner')
{{-- @include('email_template.inc.footer_for_supplier') --}}
<?php //die(); ?>


