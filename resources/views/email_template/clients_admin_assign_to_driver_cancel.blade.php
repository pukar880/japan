@include('email_template.inc.header')

<strong>{{$bookingSel->supplier}}</strong><br>
<div class="table" style="margin: 20px 0;">
    <table style="width: 100%; border:1px solid #eeeeee; margin-bottom: 20px;">
        <tr>
            <td><strong>Momento jPS has been CANCEL to Chauffeur to pickup the passenger.</strong> {{ $bookingSel->partner_booking_no ?? '' }} , {{ $bookingSel->pick_up_date ?? '' }}）/時間 {{ $bookingSel->pick_up_time ?? '' }}）/お客様のお名前{{ $bookingSel->c_first_name ?? '' }} {{ $bookingSel->c_last_name ?? '' }}</td>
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

<p>キャンセルの場合のメール</p>
<p>キャンセル: 新規予約　{{ $bookingSel->pick_up_date ?? '' }} {{ $bookingSel->pick_up_time ?? '' }}　{{ $bookingSel->c_first_name ?? '' }} {{ $bookingSel->c_last_name ?? '' }} 様　{{ $bookingSel->vehicle_type_name ?? '' }}</p>

<p>本文↓</p>
<p>○○会社</p>
<p>○○　様　または、ご担当者様</p>
<p>いつも大変お世話になっております。</p>
<p>先日お願いした、{{ $bookingSel->pick_up_date ?? '' }} {{ $bookingSel->pick_up_time ?? '' }}　{{ $bookingSel->c_first_name ?? '' }} {{ $bookingSel->c_last_name ?? '' }} 様　{{ $bookingSel->vehicle_type_name ?? '' }}　の本件ですが、キャンセルになりましたので、ご連絡致します。</p>
<p>キャンセルの予約内容は全部表示する？</p>
<p>また、どうぞよろしくお願い致します。</p>
<p>株式会社JPS</p>
<p>文章内の黄色部分は、予約時のREの部分</p>
<p></p>
<p style="color: green;">予約詳細　Reservation details.</p>
@include('email_template.body.email_body')
@include('email_template.inc.footer')
<?php //die(); ?>


