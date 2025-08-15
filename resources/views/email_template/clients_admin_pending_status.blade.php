@include('email_template.inc.header')

<strong>Dear {{$bookingSel->partner}},</strong><br>
<p>Thank you for the information.</p>
<p>We will send our confirmation details shortly </p>
<p>Regards,</p>
    <p style="color: green;">Pending Reservation details.</p>
{{-- <p>Confirm Status : <button type="button" class="btn green" style="background-color: #f58320 !important;
                border: 1px solid #f58320 !important;
                padding: 5px !important;
                color: #FFFFFF !important;
                font-weight: bold;"> {{$confirm_status ?? ''}}</button></p>
</p> --}}
@include('email_template.body.email_body')
<div class="thank-you">
    Reservation Team
</div>

@include('email_template.inc.footer_for_partner')
{{-- @include('email_template.inc.footer_for_supplier') --}}
<?php //die(); ?>


