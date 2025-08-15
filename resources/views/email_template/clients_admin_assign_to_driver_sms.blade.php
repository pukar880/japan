@include('email_template.inc.header')

<strong>Dear Team,</strong><br>
<div class="table" style="margin: 20px 0;">
    <table style="width: 100%; border:1px solid #eeeeee; margin-bottom: 20px;">
        <tr>
            <td><strong>Momento jP has been assigned to Chauffeur sms to pickup the passenger</strong> {{ $bookingSel->partner_booking_no ?? '' }} , {{ $bookingSel->pick_up_date ?? '' }}）/時間 {{ $bookingSel->pick_up_time ?? '' }}）/お客様のお名前{{ $bookingSel->c_first_name ?? '' }} {{ $bookingSel->c_last_name ?? '' }}</td>
        </tr>
    </table>
</div>
<?php
use App\Libraries\Globallibrary;
$globalObj = new Globallibrary();
$en_en_code_user_id = $globalObj->en_en_code($driver_info->id);
$en_en_code_user_booking_id = $globalObj->en_en_code($bookingSel->id);
?>
<div class="table" style="margin: 20px 0;">
    <table style="width: 100%; border:1px solid #eeeeee;">
        <tr style="background-color: #9BC2E6;">
            <td style="padding: 5px; font-weight: bold;"></td>
            <td style="padding: 5px;"><a href="{{ url('user_auto_login/'.$en_en_code_user_id.'/'.$en_en_code_user_booking_id) }}">Click here to login</a></td>
        </tr>
    </table>
</div>
@include('email_template.inc.footer')
<?php //die(); ?>


