<?php /* ?>
@include('email_template.inc.header')

<strong>Dear Team,</strong><br>
<p>Thank you for this new booking.</p>
{{-- <p>We have confirmed this job with the following details.</p> --}}
<p>Booking Confirmation by 株式会社JPS Momento jP</p>
<p style="color: green;">Reservation details.</p>
{{-- <p>Confirm Status : <button type="button" class="btn green" style="background-color: #f58320 !important;
                border: 1px solid #f58320 !important;
                padding: 5px !important;
                color: #FFFFFF !important;
                font-weight: bold;"> {{$confirm_status ?? ''}}</button></p>
</p> --}}
@include('email_template.body.email_body')
<div class="thank-you">
    We will send you the chauffer's details shortly.<br>
    Thank you.<br>
    Reservation Team
</div>
<?php */ ?>

{{-- @include('email_template.inc.footer_for_partner') --}}

@if(isset($bookingSel->email_description) && $bookingSel->email_description != '')
    {!! $bookingSel->email_description ?? '' !!}
@endif
<?php 
$baseUrl = url('/');
?>
{{ $baseUrl }}
<?php //die(); ?>


