
<?php /* ?>
@include('email_template.inc.header')

<strong>Dear Team,</strong><br>
<p>Thank you for information.</p>
<p>We have noted & confirmed this cancellation {{ $bookingSel->booking_no ?? '' }} / {{ $bookingSel->c_first_name ?? '' }} {{ $bookingSel->c_last_name ?? '' }} / {{ $bookingSel->pick_up_date ?? '' }}/{{ $bookingSel->pick_up_time ?? '' }}</p>
<p>Regards,</p>
    <p style="color: green;">Cancel Reservation details.</p>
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
<?php */ ?>
{!! $bookingSel->email_description ?? '' !!}
<?php //die(); ?>


