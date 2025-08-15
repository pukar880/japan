@include('email_template.inc.header')

<strong>Dear Team,</strong><br>
<div class="table" style="margin: 20px 0;">
    <table style="width: 100%; border:1px solid #eeeeee; margin-bottom: 20px;">
        <tr>
            <td><strong>Momento jP has been assigned to Chauffeur to pickup the passenger</strong> {{ $bookingSel->partner_booking_no ?? '' }} , {{ $bookingSel->pick_up_date ?? '' }}）/時間 {{ $bookingSel->pick_up_time ?? '' }}）/お客様のお名前{{ $bookingSel->c_first_name ?? '' }} {{ $bookingSel->c_last_name ?? '' }}</td>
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

<p>件名に　新規予約/日にち  {{ $bookingSel->partner_booking_no ?? '' }} , {{ $bookingSel->pick_up_date ?? '' }}）/時間 {{ $bookingSel->pick_up_time ?? '' }}）/お客様のお名前{{ $bookingSel->c_first_name ?? '' }} {{ $bookingSel->c_last_name ?? '' }}</p>
<p>↓本文</p>
<p>いつも大変お世話になっております。</p>
<p>下記の手配をお願い致します。</p>
<p>
<ul>
    <li>車種は（ {{ $bookingSel->vehicle_type_name ?? '' }}）黒指定でお願い致します。</li>
    <li>お客様ご乗車時に、送り先の再確認をお願い致します。</li>
    <li>車内に人数分＋１本くらいのお水をご用意して頂ければ幸いです。</li>
    <li>ネームボードのご用意をお願いします。</li>
    <li>当日担当の乗務員様は、①車庫出るとき、②現地に着いたとき、③お客様ミートした時、④終了時に、弊社（03 6823 3626）宛てにご連絡をお願い致します。</li>
</ul>
</p>
<p style="color: green;">予約詳細　Reservation details.</p>
@include('email_template.body.email_body')
@include('email_template.inc.footer')
<?php //die(); ?>


