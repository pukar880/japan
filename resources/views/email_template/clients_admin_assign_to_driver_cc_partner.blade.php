<?php

use App\Models\Vehicle_type;
$vehicleTypeObj = new Vehicle_type();
$vehicleInfo = $vehicleTypeObj->vehicle_typeSel($bookingSel->vehicle_type_id);

use App\Libraries\Globallibrary;
$globalObj = new Globallibrary();
?>
@include('email_template.inc.header')

<strong>Chauffeur information</strong><br>
<div class="table" style="margin: 20px 0;">

    {{-- Chauffeur information 

Please find the chauffeur details for 
Booking number : / pick Date :/pick Time : /Pax name : 

Chauffeur name : 
Cell no : 
Vehicle : Toyota Alphard
Car Plate number : 

Thank you. --}}


    <table style="width: 100%; border:1px solid #eeeeee; margin-bottom: 20px;">
        <tr><td>Please find the chauffeur details for Booking number : {{ $bookingSel->partner_booking_no ?? '' }} / Pick Date : {{ $bookingSel->pick_up_date ?? '' }}/Pick Time : {{ $bookingSel->pick_up_time ?? '' }}）/PAX name : {{ $bookingSel->c_first_name ?? '' }} {{ $bookingSel->c_last_name ?? '' }}</td></tr>
        <tr><td>Chauffeur name : {{ $driver_info->name ?? '' }}</td></tr>
        <tr><td>Cell no : {{ $driver_info->contact_no ?? '' }}</td></tr>
        <tr><td>Vehicle : {{ $vehicleInfo->title ?? '' }}</td></tr>
        <tr><td>Car Plate number : {{ $bookingSel->vehicle_registration_no ?? '' }}</td></tr>
        <tr><td>&nbsp;</td></tr>
        <tr><td>Thank you,</td></tr>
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


{{-- <p>Please find the chauffeur details for Booking number : {{ $bookingSel->partner_booking_no ?? '' }} / Pick Date : {{ $bookingSel->pick_up_date ?? '' }}/Pick Time : {{ $bookingSel->pick_up_time ?? '' }}）/PAX name : {{ $bookingSel->c_first_name ?? '' }} {{ $bookingSel->c_last_name ?? '' }}</p>
<p>Chauffeur name : {{ $driver_info->name ?? '' }}</p>
<p>Cell no : {{ $driver_info->contact_no ?? '' }}</p>
<p>Vehicle : {{ $vehicleInfo->title ?? '' }}</p>
<p>Car Plate number : {{ $bookingSel->vehicle_registration_no ?? '' }}</p>
<p>&nbsp;</p>
<p>Thank you,</p> --}}

{{-- <p>件名に　新規予約/日にち {{ $bookingSel->pick_up_date ?? '' }}）/時間 {{ $bookingSel->pick_up_time ?? '' }}）/お客様のお名前{{ $bookingSel->c_first_name ?? '' }} {{ $bookingSel->c_last_name ?? '' }}</p>
<p>↓本文</p>
<p>いつも大変お世話になっております。</p>
<p>下記の手配をお願い致します。</p> --}}
{{-- <p>
<ul>
    <li>車種は（トヨタアルファード {{ $bookingSel->vehicle_type_name ?? '' }}）黒指定でお願い致します。</li>    
    <li>お客様ご乗車時に、送り先の再確認をお願い致します。</li>    
    <li>車内に人数分＋１本くらいのお水をご用意して頂ければ幸いです。</li>    
    <li>ネームボードのご用意をお願いします。</li>    
    <li>当日担当の乗務員様は、①車庫出るとき、②現地に着いたとき、③お客様ミートした時、④終了時に、弊社（03 6823 3626）宛てにご連絡をお願い致します。</li>    
</ul>
</p> --}}
{{-- <p style="color: green;">予約詳細　Reservation details.</p> --}}
{{-- @include('email_template.body.email_body') --}}
{{-- @include('email_template.inc.footer') --}}
{{-- @include('email_template.inc.footer_for_driver') --}}
@include('email_template.inc.footer_for_partner')
{{-- @include('email_template.inc.footer_for_supplier') --}}
<?php //die(); ?>


