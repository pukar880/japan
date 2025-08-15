@include('email_template.inc.header')

<strong>親愛なるチームの皆様</strong><br>
<p>情報をありがとうございました。</p>
<p>私たちはこれに注目し、確認しました {{ $bookingSel->booking_no ?? '' }} / {{ $bookingSel->c_first_name ?? '' }} {{ $bookingSel->c_last_name ?? '' }} / {{ $bookingSel->pick_up_date ?? '' }}/{{ $bookingSel->pick_up_time ?? '' }}</p>
<p>よろしく、</p>
    <p style="color: green;">保留中の予約の詳細。</p>
{{-- <p>Confirm Status : <button type="button" class="btn green" style="background-color: #f58320 !important;
                border: 1px solid #f58320 !important;
                padding: 5px !important;
                color: #FFFFFF !important;
                font-weight: bold;"> {{$confirm_status ?? ''}}</button></p>
</p> --}}
@include('email_template.body.email_body_for_supplier')
<div class="thank-you">
    予約チーム
</div>
@include('email_template.inc.footer_for_supplier')
<?php //die(); ?>


