@extends('backend.template.main_template')
@section('site_title')<title>{{ $title ?? config('app.name') }}</title>@endsection
@section('css')
<link href="{{url(RESOURCES_BACK_ASSETS.'/pages/css/invoice.min.css')}}" rel="stylesheet" type="text/css" />
<style>
    body:before {
        content: '株式会社JPS';
        background-image: url(jps.jpg);
        background-size: 190px;
        background-position: center;
        background-repeat: no-repeat;
        position: absolute;
        top: -30%;
        bottom: 0;
        left: 0;
        right: 0;
        font-size: 80px;
        font-weight: 500px;
        display: grid;
        justify-content: center;
        align-content: center;
        opacity: 0.2;
    }

</style>
@endsection
@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="portlet light bordered">
            <div class="portlet-body">
                <div class="invoice">
                    <table width="100%" border="0" summary="Vehicle Booking Invoice to Partner">
                        <tr>
                            {{-- <td height="37" colspan="2">株式会社JPS / Japan</td> --}}
                            <td height="37" colspan="2">{{ INVOICE_TITLE }}</td>
                            <td colspan="3" style="background-color:#5A9BD5; color:#FFF; font-weight:bold;">
                                <div align="right" style="padding-right:10px; font-size: 30px;">INVOICE</div>
                            </td>
                        </tr>
                        <tr>
                            {{-- <td colspan="2"><strong>Company Nmae :</strong> momentojp</td> --}}
                            <td colspan="2"><strong>Company Name :</strong> {{ COMPANY_NAME }}</td>
                            <td width="13%">&nbsp;</td>
                            <td width="9%">&nbsp;</td>
                            <td width="12%">&nbsp;</td>
                        </tr>
                        <tr>
                            <td colspan="2"><strong>Address :</strong> {{ COMPANY_ADDRESS }}</td>
                            <td width="13%">&nbsp;</td>
                            <td width="9%">&nbsp;</td>
                            <td width="12%">&nbsp;</td>
                        </tr>
                        <tr>
                            {{-- <td colspan="2"><strong>Email :</strong> info@momentojp.com</td> --}}
                            <td colspan="2"><strong>Email :</strong> {{ INVOICE_EMAIL }}</td>
                            <td width="13%">&nbsp;</td>
                            <td width="9%">&nbsp;</td>
                            <td width="12%">&nbsp;</td>
                        </tr>
                        <tr>
                            {{-- <td colspan="2"><strong>Phone :</strong> 03-6823-3626</td> --}}
                            <td colspan="2"><strong>Phone :</strong> {{ INVOICE_PHONE }}</td>
                            <td style="background-color:#5A9BD5; color:#00000; font-weight:bold;">
                                <div align="center">Invoice No</div>
                            </td>
                            <td>&nbsp;</td>
                            <td style="background-color:#5A9BD5; color:#00000; font-weight:bold;">
                                <div align="center">Date</div>
                            </td>
                        </tr>
                        <tr>
                            <td></td>
                            <td></td>
                            <td style="background-color:#DBEBF9; color:#00000;">
                                <div align="center">{{ $bookingSel->invoice_no ?? ''}}</div>
                            </td>
                            <td>&nbsp;</td>
                            <td style="background-color:#DBEBF9; color:#00000;">
                                <div align="center">2-{{ \App\Libraries\Globallibrary::dateFormat_mjy($bookingSel->requested_date)}}</div>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2"><strong>Bill to</strong> (Partners Info): </td>
                            <td>&nbsp;</td>
                            <td>&nbsp;</td>
                            <td>&nbsp;</td>
                        </tr>
                        <tr>
                            <td colspan="2"><strong>Name :</strong> {{ $partnerSel->name ?? '' }}</td>
                            <td style="background-color:#5A9BD5; color:#00000; font-weight:bold;">
                                <div align="center">Your Res. No</div>
                            </td>
                            <td>&nbsp;</td>
                            <td style="background-color:#5A9BD5; color:#00000; font-weight:bold;">
                                <div align="center">Our Conf. No</div>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2"><strong>Address :</strong> {{ $partnerSel->address ?? '' }}</td>
                            <td style="background-color:#DBEBF9; color:#00000;">
                                {{-- <div align="center">{{ $bookingSel->booking_no ?? ''}}</div> --}}
                                <div align="center">{{ $bookingSel->partner_booking_no ?? ''}}</div>
                            </td>
                            <td>&nbsp;</td>
                            <td style="background-color:#DBEBF9; color:#00000;">
                                <div align="center">{{ $bookingSel->confirmation_no ?? ''}}</div>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2"><strong>Billing Address :</strong> {{ $partnerSel->billing_address ?? '' }}</td>
                            <td>&nbsp;</td>
                            <td>&nbsp;</td>
                            <td>&nbsp;</td>
                        </tr>
                        <tr>
                            <td colspan="2"><strong>Phone :</strong> {{ $partnerSel->contact_no ?? '' }}</td>
                            <td>&nbsp;</td>
                            <td>&nbsp;</td>
                            <td>&nbsp;</td>
                        </tr>
                        <tr>
                            <td colspan="2"><strong>Email :</strong> {{ $partnerSel->email ?? '' }}</td>
                            <td>&nbsp;</td>
                            <td>&nbsp;</td>
                            <td>&nbsp;</td>
                        </tr>
                        <?php /* ?>
                        <tr>
                            <td colspan="5" style="background-color:#D0CECF; color:#00000; font-weight:bold;">
                                <div align="center">Total : {{CURRENCY_SYMBOL}}{{ $bookingSel->admin_charge_amt + $bookingSel->supplier_tolls_amt + $bookingSel->supplier_parking_amt  ?? 0 }}</div>
                            </td>
                        </tr>
                        <?php */ ?>
                        <tr>
                            <td colspan="5">
                                <div align="center">
                                    @if($bookingSel->arr_flight_date != null && $bookingSel->arr_flight_date != '0000-00-00')
                                    Service : Airport Transfer <span style="font-weight: bold;">Flight Date : </span> {{ \App\Libraries\Globallibrary::dateFormat_mjy($bookingSel->arr_flight_date)}}, <span style="font-weight: bold;">Flight No. : </span>{{ $bookingSel->arr_flight_no ?? '' }}
                                    @endif
                                </div>
                            </td>
                        </tr>
                        <tr style="background-color:#ABD2F9; color:#00000; font-weight:bold;">
                            <td>
                                <div align="left">Description</div>
                            </td>
                            <td>
                                <div align="left">Service Date</div>
                            </td>
                            <td>
                                <div align="left">Vehicle</div>
                            </td>
                            <td>
                                <div align="center">Item</div>
                            </td>
                            <td>
                                <div align="left">Amount</div>
                            </td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid black; padding:5px; margin:5px;"> {{ $pickupLocation->location_name ?? ''}} {{ \App\Libraries\Globallibrary::dateFormat_mjy($bookingSel->pick_up_date)}} <b>to</b> {{ $dropoffLocation->location_name ?? ''}}</td>
                            <td>{{ \App\Libraries\Globallibrary::dateFormat_mjy($bookingSel->pick_up_date)}}</td>
                            <td>{{$vehicleInfo->title ?? ''}} , {{ $vehicleTypeInfo->title ?? '' }} , {{$vehicleInfo->registration_no ?? ''}}</i></td>
                            <td style="text-align: center;">1</td>
                            <td style="background-color: darkgray;">&nbsp;</td>
                        </tr>

                        <?php
                        $admin_charge_amt = isset($bookingSel->admin_charge_amt)?$bookingSel->admin_charge_amt:0;
                        $supplier_charge_amt = isset($bookingSel->supplier_charge_amt)?$bookingSel->supplier_charge_amt:0;

                        $driver_waiting_charge_amt_title = isset($bookingSel->driver_waiting_charge_amt_title)?$bookingSel->driver_waiting_charge_amt_title:'';
                        $driver_waiting_charge_amt = isset($bookingSel->driver_waiting_charge_amt) && ($bookingSel->driver_waiting_charge_amt_title!='' && $bookingSel->driver_waiting_charge_amt_title != null)?$bookingSel->driver_waiting_charge_amt:0;
                        $driver_additional_amt_title = isset($bookingSel->driver_additional_amt_title)?$bookingSel->driver_additional_amt_title:'';
                        $driver_additional_amt = isset($bookingSel->driver_additional_amt) && ($bookingSel->driver_additional_amt_title!='' && $bookingSel->driver_additional_amt_title != null)?$bookingSel->driver_additional_amt:0;
                        $driver_airport_transfer_charge_title = isset($bookingSel->driver_airport_transfer_charge_title)?$bookingSel->driver_airport_transfer_charge_title:'';
                        $driver_airport_transfer_charge = isset($bookingSel->driver_airport_transfer_charge) && ($bookingSel->driver_airport_transfer_charge_title!='' && $bookingSel->driver_airport_transfer_charge_title != null)?$bookingSel->driver_airport_transfer_charge:0;
                        $driver_disposal_charge_title = isset($bookingSel->driver_disposal_charge_title)?$bookingSel->driver_disposal_charge_title:'';
                        $driver_disposal_charge = isset($bookingSel->driver_disposal_charge) && ($bookingSel->driver_disposal_charge_title!='' && $bookingSel->driver_disposal_charge_title != null)?$bookingSel->driver_disposal_charge:0;
                        $driver_tolls_charge_title = isset($bookingSel->driver_tolls_charge_title)?$bookingSel->driver_tolls_charge_title:0;
                        $driver_tolls_charge = isset($bookingSel->driver_tolls_charge) && ($bookingSel->driver_tolls_charge_title!='' && $bookingSel->driver_tolls_charge_title != null)?$bookingSel->driver_tolls_charge:0;
                        $driver_parking_charge_title = isset($bookingSel->driver_parking_charge_title)?$bookingSel->driver_parking_charge_title:'';
                        $driver_parking_charge = isset($bookingSel->driver_parking_charge) && ($bookingSel->driver_parking_charge_title!='' && $bookingSel->driver_parking_charge_title != null)?$bookingSel->driver_parking_charge:0;
                        $driver_late_night_surcharge_title = isset($bookingSel->driver_late_night_surcharge_title)?$bookingSel->driver_late_night_surcharge_title:'';
                        $driver_late_night_surcharge = isset($bookingSel->driver_late_night_surcharge) && ($bookingSel->driver_late_night_surcharge_title!='' && $bookingSel->driver_late_night_surcharge_title != null)?$bookingSel->driver_late_night_surcharge:0;
                        $driver_early_morning_surcharge_title = isset($bookingSel->driver_early_morning_surcharge_title)?$bookingSel->driver_early_morning_surcharge_title:'';
                        $driver_early_morning_surcharge = isset($bookingSel->driver_early_morning_surcharge) && ($bookingSel->driver_early_morning_surcharge_title!='' && $bookingSel->driver_early_morning_surcharge_title != null)?$bookingSel->driver_early_morning_surcharge:0;
                        $driver_other_charge_title = isset($bookingSel->driver_other_charge_title)?$bookingSel->driver_other_charge_title:'';
                        $driver_other_charge = isset($bookingSel->driver_other_charge) && ($bookingSel->driver_other_charge_title!='' && $bookingSel->driver_other_charge_title != null)?$bookingSel->driver_other_charge:0;
                        $driver_tax_title = isset($bookingSel->driver_tax_title)?$bookingSel->driver_tax_title:'';
                        $driver_tax = isset($bookingSel->driver_tax) && ($bookingSel->driver_tax_title!='' && $bookingSel->driver_tax_title != null)?$bookingSel->driver_tax:0;

                        if($login_role_id != 5){
                        $total_charge = $admin_charge_amt + 
                                        $supplier_charge_amt + 
                                        $driver_waiting_charge_amt + 
                                        $driver_additional_amt + 
                                        $driver_airport_transfer_charge + 
                                        $driver_disposal_charge +  
                                        $driver_tolls_charge +  
                                        $driver_parking_charge +  
                                        $driver_late_night_surcharge + 
                                        $driver_early_morning_surcharge +  
                                        $driver_other_charge + 
                                        $driver_tax;
                                        }
                        if($login_role_id == 5){
                            $total_charge = $supplier_charge_amt + 
                                            $driver_waiting_charge_amt + 
                                            $driver_additional_amt + 
                                            $driver_airport_transfer_charge + 
                                            $driver_disposal_charge +  
                                            $driver_tolls_charge +  
                                            $driver_parking_charge +  
                                            $driver_late_night_surcharge + 
                                            $driver_early_morning_surcharge +  
                                            $driver_other_charge + 
                                            $driver_tax;
                                            }
                        ?>
                        @if($login_role_id != 5)
                            @if(isset($admin_charge_amt) && $admin_charge_amt != '')
                            <tr>
                                <td>&nbsp;</td>
                                <td colspan=3 style="text-align:right; padding-right:10px;">Service Charge Amount </td>
                                <td style="background-color: darkgray;">&nbsp;{{CURRENCY_SYMBOL}}{{ $admin_charge_amt + $supplier_charge_amt ?? 0 }}</td>
                            </tr>
                            @endif
                        @endif
                        @if($login_role_id == 5)
                            @if(isset($supplier_charge_amt) && $supplier_charge_amt != '')
                            <tr>
                                <td></td>
                                <td colspan=3 style="text-align:right; padding-right:10px;">Service Charge Amount </td>
                                <td style="background-color: darkgray;">&nbsp;{{CURRENCY_SYMBOL}}{{ $supplier_charge_amt ?? 0 }}</td>
                            </tr>
                            @endif
                        @endif
                        <?php
                        $waiting_on_site_date_time = \App\Libraries\Globallibrary::waitingOnSiteDateTime($bookingSel->id);                        
                        $pax_met_date_time = \App\Libraries\Globallibrary::paxMetDateTime($bookingSel->id);                        
                        $pick_up_date_time = $bookingSel->pick_up_date.' '.$bookingSel->pick_up_time;
                        ?>
                        @if(isset($driver_waiting_charge_amt) && $driver_waiting_charge_amt != '' && $driver_waiting_charge_amt_title != '' && $driver_waiting_charge_amt_title != null && $driver_waiting_charge_amt_title != 0)
                        <tr>
                            <td>&nbsp;</td>
                            <td colspan=3 style="text-align:right; padding-right:10px;">{{ $driver_waiting_charge_amt_title ?? '' }} </td>
                            <td style="background-color: darkgray;">&nbsp;{{CURRENCY_SYMBOL}}{{ $driver_waiting_charge_amt ?? 0 }}</td>
                        </tr>
                        @endif

                        @if(isset($driver_additional_amt) && $driver_additional_amt != '' && $driver_additional_amt_title != '' && $driver_additional_amt_title != null && $driver_additional_amt_title != 0)
                        <tr>
                            <td>&nbsp;</td>
                            <td colspan=3 style="text-align:right; padding-right:10px;">{{ $driver_additional_amt_title ?? '' }} </td>
                            <td style="background-color: darkgray;">&nbsp;{{CURRENCY_SYMBOL}}{{ $driver_additional_amt ?? 0 }}</td>
                        </tr>
                        @endif
                        @if(isset($driver_airport_transfer_charge) && $driver_airport_transfer_charge != '' && $driver_airport_transfer_charge_title != '' && $driver_airport_transfer_charge_title != null && $driver_airport_transfer_charge_title != 0))
                        <tr>
                            <td>&nbsp;</td>
                            <td colspan=3 style="text-align:right; padding-right:10px;">{{ $driver_airport_transfer_charge_title ?? '' }} </td>
                            <td style="background-color: darkgray;">&nbsp;{{CURRENCY_SYMBOL}}{{ $driver_airport_transfer_charge ?? 0 }}</td>
                        </tr>
                        @endif
                        @if(isset($driver_disposal_charge) && $driver_disposal_charge != '' && $driver_disposal_charge_title != '' && $driver_disposal_charge_title != null && $driver_disposal_charge_title != 0)
                        <tr>
                            <td>&nbsp;</td>
                            <td colspan=3 style="text-align:right; padding-right:10px;">{{ $driver_disposal_charge_title ?? '' }} </td>
                            <td style="background-color: darkgray;">&nbsp;{{CURRENCY_SYMBOL}}{{ $driver_disposal_charge ?? 0 }}</td>
                        </tr>
                        @endif
                        @if(isset($driver_tolls_charge) && $driver_tolls_charge != '' && $driver_tolls_charge_title != '' && $driver_tolls_charge_title != null && $driver_tolls_charge_title != 0)
                        <tr>
                            <td>&nbsp;</td>
                            <td colspan=3 style="text-align:right; padding-right:10px;">{{ $driver_tolls_charge_title ?? '' }} </td>
                            <td style="background-color: darkgray;">&nbsp;{{CURRENCY_SYMBOL}}{{ $driver_tolls_charge ?? 0 }}</td>
                        </tr>
                        @endif
                        @if(isset($driver_parking_charge) && $driver_parking_charge != '' && $driver_parking_charge_title != '' && $driver_parking_charge_title != null && $driver_parking_charge_title != 0)
                        <tr>
                            <td>&nbsp;</td>
                            <td colspan=3 style="text-align:right; padding-right:10px;">{{ $driver_parking_charge_title ?? '' }} </td>
                            <td style="background-color: darkgray;">&nbsp;{{CURRENCY_SYMBOL}}{{ $driver_parking_charge ?? 0 }}</td>
                        </tr>
                        @endif
                        @if(isset($driver_late_night_surcharge) && $driver_late_night_surcharge != '' && $driver_late_night_surcharge_title != '' && $driver_late_night_surcharge_title != null && $driver_late_night_surcharge_title != 0)
                        <tr>
                            <td>&nbsp;</td>
                            <td colspan=3 style="text-align:right; padding-right:10px;">{{ $driver_late_night_surcharge_title ?? '' }} </td>
                            <td style="background-color: darkgray;">&nbsp;{{CURRENCY_SYMBOL}}{{ $driver_late_night_surcharge ?? 0 }}</td>
                        </tr>
                        @endif
                        @if(isset($driver_early_morning_surcharge) && $driver_early_morning_surcharge != '' && $driver_early_morning_surcharge_title != '' && $driver_early_morning_surcharge_title != null && $driver_early_morning_surcharge_title != 0)
                        <tr>
                            <td>&nbsp;</td>
                            <td colspan=3 style="text-align:right; padding-right:10px;">{{ $driver_early_morning_surcharge_title ?? '' }} </td>
                            <td style="background-color: darkgray;">&nbsp;{{CURRENCY_SYMBOL}}{{ $driver_early_morning_surcharge ?? 0 }}</td>
                        </tr>
                        @endif
                        @if(isset($driver_other_charge) && $driver_other_charge != '' && $driver_other_charge_title != '' && $driver_other_charge_title != null && $driver_other_charge_title != 0))
                        <tr>
                            <td>&nbsp;</td>
                            <td colspan=3 style="text-align:right; padding-right:10px;">{{ $driver_other_charge_title ?? '' }}</td>
                            <td style="background-color: darkgray;">&nbsp;{{CURRENCY_SYMBOL}}{{ $driver_other_charge ?? 0 }}</td>
                        </tr>
                        @endif
                        @if(isset($driver_tax) && $driver_tax != '' && $driver_tax_title != '' && $driver_tax_title != null && $driver_tax_title != 0)
                        <tr>
                            <td>&nbsp;</td>
                            <td colspan=3 style="text-align:right; padding-right:10px;">{{ $driver_tax_title ?? '' }}</td>
                            <td style="background-color: darkgray;">&nbsp;{{CURRENCY_SYMBOL}}{{ $driver_tax ?? 0 }}</td>
                        </tr>
                        @endif

                        
                        {{-- <tr>
                            <td><strong>On Location : </strong></td>
                            <td colspan=3 style="text-align:right; padding-right:10px;">Tolls Amount </td>
                            <td style="background-color: darkgray;">&nbsp;{{CURRENCY_SYMBOL}}{{ $supplier_tolls_amt ?? 0 }}</td>
                        </tr>
                        <tr>
                            <td colspan=2><strong>Pick Up : </strong> {{ $pickupLocation->location_name ?? ''}}</td>
                            <td colspan=2 style="text-align:right; padding-right:10px;">Parking Amount </td>
                            <td style="background-color: darkgray;">&nbsp;{{CURRENCY_SYMBOL}}{{ $supplier_parking_amt ?? 0 }}</td>
                        </tr> --}}
                        <tr>
                            <td colspan=2 style="border-top: 1px solid black; padding:5px; margin:5px;"><strong>Drop Off : </strong> {{ $dropoffLocation->location_name ?? ''}}</td>
                            <td colspan=2 style="text-align:right; padding-right:10px;">*Tolls/parking all inclusive</td>
                            <td>&nbsp;</td>
                        </tr>

                        @if($waiting_on_site_date_time != 0 && ($waiting_on_site_date_time < $pick_up_date_time)) <tr>
                            <td colspan=2 style="background-color: darkgray;">Pick Up Date Time : {{ $pick_up_date_time }}</td>
                            <td colspan=3>&nbsp;</td>
                            </tr>

                            <tr>
                                <td colspan=2 style="background-color: darkgray;">Waiting On Site Date Time : {{ $waiting_on_site_date_time }}</td>
                                <td colspan=3>&nbsp;</td>
                            </tr>
                            <tr>
                                <td colspan=2 style="background-color: darkgray;">PAX Met Date Time : {{ $pax_met_date_time }}</td>
                                <td colspan=3>&nbsp;</td>
                            </tr>
                            <?php                        
                        $driver_waiting_time = \App\Libraries\Globallibrary::dateDiffShow($pick_up_date_time,$waiting_on_site_date_time);
                        ?>
                            <tr>
                                <td colspan=2 style="background-color: darkgray;">Waiting Time Approximately : {{ $driver_waiting_time ?? '' }}</td>
                                <td colspan=3>&nbsp;</td>
                            </tr>
                            @else
                            <tr>
                                <td colspan=2>&nbsp;</td>
                                <td colspan=3>&nbsp;</td>
                            </tr>
                            @endif


                            <tr>
                                <td colspan="2"><strong>Additional Stop Location Primary : </strong> {{ $bookingSel->additional_stop_location_main ?? ''}}</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                            </tr>
                            @if(isset($additional_location_list))
                            @foreach($additional_location_list as $key=>$val)
                            <tr>
                                <td colspan="5"><strong>Additional Stop Location {{ $key+1 }} : </strong> {{ $val->additional_stop_location ?? '' }}</td>
                            </tr>
                            @endforeach
                            @endif
                            <td colspan="2" style="border-top: 1px solid black;">&nbsp;</td>
                            <td colspan="3">&nbsp;</td>

                            <tr>
                                <td colspan="2">&nbsp;</td>
                                <td colspan="3"><strong>Bank Details</strong></td>
                            </tr>

                            <tr>
                                <td colspan="2"><strong>Pax name :</strong> {{ $bookingSel->c_first_name ?? '' }} {{ $bookingSel->c_last_name ?? '' }}</td>
                                {{-- <td colspan="3">Bank Name : SBI SUMINSHIN NET BANK, LTD.TOKYO (0038)</td> --}}
                                <td colspan="3">Bank Name : {{ INVOICE_BANK_NAME }}</td>
                            </tr>
                            <tr>
                                <td colspan="2"><strong>Total pax</strong> {{ $bookingSel->no_of_passengers ?? '' }}</td>
                                {{-- <td colspan="3">Branch : HOUJINDAIICHI (106)</td> --}}
                                <td colspan="3">Branch : {{ INVOICE_BANK_BRANCH }}</td>
                            </tr>
                            <tr>
                                <td colspan="2"><strong>No. of Luggage :</strong> {{ $bookingSel->luggage_count ?? '' }}</td>
                                {{-- <td colspan="3">SWIFT Code : NTSSJPJT</td> --}}
                                <td colspan="3">SWIFT Code : {{ INVOICE_BANK_SWIFT_CODE }}</td>
                            </tr>
                            <tr>
                                <td colspan="2"><strong>Phone :</strong> {{ $bookingSel->dialing_code ?? '' }} {{ $bookingSel->c_mobile ?? '' }}</td>
                                {{-- <td colspan="3">Account no : 1870553</td> --}}
                                <td colspan="3">Account no : {{ INVOICE_BANK_ACCOUNT_NO }}</td>
                            </tr>
                            <tr>
                                <td colspan="2"><strong>Email :</strong> {{ $bookingSel->c_email ?? '' }}</td>
                                {{-- <td colspan="3">Payee : JPS Inc.</td> --}}
                                <td colspan="3">Payee : {{ INVOICE_BANK_ACCOUNT_PAYEE }}</td>
                            </tr>
                            <tr>
                                <td colspan="2">&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                            </tr>
                            <tr>
                                {{-- <td>SWIFT Code : NTSSJPJT</td> --}}
                                <td></td>
                                <td><strong><u>Or</u></strong></td>
                                <td>&nbsp;</td>
                                <td style="background-color: darkgray;"><strong>Subtotal : </strong></td>
                                <td style="background-color: darkgray;">&nbsp;{{CURRENCY_SYMBOL}}{{ $total_charge ?? 0 }}</td>
                            </tr>
                            <?php $tax = 0; ?>
                            <tr>
                                {{-- <td>Account no : 1870553</td> --}}
                                <td></td>
                                {{-- <td><strong>Request for the Credit card payment link by email</strong></td> --}}
                                <td><strong>{{ CREDIT_CARD_PAYMENT_MESSAGE }}</strong></td>
                                <td>&nbsp;</td>
                                <td style="background-color: darkgray;"><strong>Tax : </strong></td>
                                <td style="background-color: darkgray;">&nbsp;{{CURRENCY_SYMBOL}}{{ $tax }}</td>
                            </tr>
                            <tr>
                                {{-- <td>Payee : JPS Inc.</td> --}}
                                <td></td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td style="background-color: darkgray;"><strong>Total : </strong></td>
                                <td style="background-color: darkgray;"><strong>&nbsp;{{CURRENCY_SYMBOL}}{{ $total_charge + $tax  ?? 0 }}</strong></td>
                            </tr>
                    </table>
                    <div class="row">
                        <div class="col-xs-3 invoice-block">
                            <a class="btn btn-lg red hidden-print margin-bottom-5" href="{{ URL::previous() }}"> Back
                                <i class="fa fa-back"></i>
                            </a>
                        </div>
                        <div class="col-xs-3 invoice-block">
                            @if(in_array($login_role_id,[1,2,5,8]) && $bookingSel->driver_process_status_id==8 && $bookingSel->confirm_status=='Yes')
                            <a href="#confirmAddChargetoPartner_{{$bookingSel->id }}" 
                                data-ids="{{ $bookingSel->id }}" 
                                data-admin_ids="{{ $bookingSel->confirm_by }}" 
                                data-partner_ids="{{ $bookingSel->partner_id }}" 
                                data-user="{{$bookingSel->admin_name ?? '' }}" 
                                data-admin_charge_amt="{{$bookingSel->admin_charge_amt ?? '' }}" 
                                data-supplier_charge_amt="{{$bookingSel->supplier_charge_amt ?? '' }}" 

                                data-supplier_driver_waiting_charge_amt_title="{{$bookingSel->driver_waiting_charge_amt_title ?? '' }}" 
                                data-supplier_driver_waiting_charge_amt="{{$bookingSel->driver_waiting_charge_amt ?? '' }}" 
                                data-supplier_driver_additional_amt_title="{{$bookingSel->driver_additional_amt_title ?? '' }}" 
                                data-supplier_driver_additional_amt="{{$bookingSel->driver_additional_amt ?? '' }}" 
                                data-supplier_driver_airport_transfer_charge_title="{{$bookingSel->driver_airport_transfer_charge_title ?? '' }}" 
                                data-supplier_driver_airport_transfer_charge="{{$bookingSel->driver_airport_transfer_charge ?? '' }}" 
                                data-supplier_driver_disposal_charge_title="{{$bookingSel->driver_disposal_charge_title ?? '' }}" 
                                data-supplier_driver_disposal_charge="{{$bookingSel->driver_disposal_charge ?? '' }}" 
                                data-supplier_driver_tolls_charge_title="{{$bookingSel->driver_tolls_charge_title ?? '' }}" 
                                data-supplier_driver_tolls_charge="{{$bookingSel->driver_tolls_charge ?? '' }}" 
                                data-supplier_driver_parking_charge_title="{{$bookingSel->driver_parking_charge_title ?? '' }}" 
                                data-supplier_driver_parking_charge="{{$bookingSel->driver_parking_charge ?? '' }}" 
                                data-supplier_driver_late_night_surcharge_title="{{$bookingSel->driver_late_night_surcharge_title ?? '' }}" 
                                data-supplier_driver_late_night_surcharge="{{$bookingSel->driver_late_night_surcharge ?? '' }}" 
                                data-supplier_driver_early_morning_surcharge_title="{{$bookingSel->driver_early_morning_surcharge_title ?? '' }}" 
                                data-supplier_driver_early_morning_surcharge="{{$bookingSel->driver_early_morning_surcharge ?? '' }}" 
                                data-supplier_driver_other_charge_title="{{$bookingSel->driver_other_charge_title ?? '' }}" 
                                data-supplier_driver_other_charge="{{$bookingSel->driver_other_charge ?? '' }}" 
                                data-supplier_driver_tax_title="{{$bookingSel->driver_tax_title ?? '' }}"  
                                data-supplier_driver_tax="{{$bookingSel->driver_tax ?? '' }}"                                        
                                data-rel="admin_charge" data-toggle="modal" data-title="Create Invoice to {{$bookingSel->partner ?? '' }} {{$bookingSel->partner_email ?? '' }}" data-message='Are you sure you want to add charge amount ?' class="btn btn-lg blue hidden-print margin-bottom-5"> Edit Invoice Charge</a>
                            @endif
                        </div>
                        <div class="col-xs-3 invoice-block">
                            @if(in_array($login_role_id,[1,2,8]))
                            <a class="btn btn-lg blue hidden-print margin-bottom-5" href="{{ url(ADMIN.'/booking/invoice-send/'.$bookingSel->id) }}"> Invoice Send
                                <i class="fa fa-file"></i>
                            </a>
                            @endif
                        </div>
                        
                        <div class="col-xs-3 invoice-block">
                            <a class="btn btn-lg blue hidden-print margin-bottom-5" onclick="javascript:window.print();"> Print
                                <i class="fa fa-print"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@if(in_array($login_role_id,[1,2,6,5,7,8]))
@include('backend.booking.ajax_booking_admin_edit_charge_to_partner_modal')
@endif
@endsection
@section('script')
<script>
    $("#confirmAddChargetoPartner_{{ $bookingSel->id }}").on("show.bs.modal", function(e) {
                                //e.preventDefault();
                                var button = $(e.relatedTarget);
                                //console.log(button.data('ids'));
                                // alert(button.data('ids'));
                                var ids = button.data("ids");
                                var admin_ids = button.data("admin_ids");
                                var partner_ids = button.data("partner_ids");
                                var title = button.data("user");

                                var admin_charge_amt = button.data("admin_charge_amt");
                                var supplier_charge_amt = button.data("supplier_charge_amt");

                                var driver_waiting_charge_amt_title = button.data("supplier_driver_waiting_charge_amt_title");
                                var driver_waiting_charge_amt = button.data("supplier_driver_waiting_charge_amt");
                                var driver_additional_amt_title = button.data("supplier_driver_additional_amt_title");
                                var driver_additional_amt = button.data("supplier_driver_additional_amt");
                                var driver_airport_transfer_charge_title = button.data("supplier_driver_airport_transfer_charge_title");
                                var driver_airport_transfer_charge = button.data("supplier_driver_airport_transfer_charge");
                                var driver_disposal_charge_title = button.data("supplier_driver_disposal_charge_title");
                                var driver_disposal_charge = button.data("supplier_driver_disposal_charge");
                                var driver_tolls_charge_title = button.data("supplier_driver_tolls_charge_title");
                                var driver_tolls_charge = button.data("supplier_driver_tolls_charge");
                                var driver_parking_charge_title = button.data("supplier_driver_parking_charge_title");
                                var driver_parking_charge = button.data("supplier_driver_parking_charge");
                                var driver_late_night_surcharge_title = button.data("supplier_driver_late_night_surcharge_title");
                                var driver_late_night_surcharge = button.data("supplier_driver_late_night_surcharge");
                                var driver_early_morning_surcharge_title = button.data("supplier_driver_early_morning_surcharge_title");
                                var driver_early_morning_surcharge = button.data("supplier_driver_early_morning_surcharge");
                                var driver_other_charge_title = button.data("supplier_driver_other_charge_title");
                                var driver_other_charge = button.data("supplier_driver_other_charge");
                                var driver_tax_title = button.data("supplier_driver_tax_title");
                                var driver_tax = button.data("supplier_driver_tax");

                                // Pass form reference to modal for submission on yes/ok
                                var form = $(e.relatedTarget).closest("form");
                                $(this).find(".modal-footer #confirm").data("form", form);
                                $(".hidden_booking_ids_{{ $bookingSel->id }}").html(ids);
                                $("#hidden_booking_id_admin_{{ $bookingSel->id }}").val(ids);
                                $("#hidden_admin_ids_admin_{{ $bookingSel->id }}").val(admin_ids);
                                $("#hidden_partner_ids_admin_{{ $bookingSel->id }}").val(partner_ids);
                                $(".hidden_title_admin_{{ $bookingSel->id }}").html(' "' + title + '" ');
                                $("#hidden_title_admin_{{ $bookingSel->id }}").val(title);

                                $("#acp_admin_charge_amt_{{ $bookingSel->id }}").val(admin_charge_amt);
                                $("#acp_supplier_charge_amt_{{ $bookingSel->id }}").val(supplier_charge_amt);

                                $("#acp_supplier_driver_waiting_charge_amt_title_{{ $bookingSel->id }}").val(driver_waiting_charge_amt_title);
                                $("#acp_supplier_driver_waiting_charge_amt_{{ $bookingSel->id }}").val(driver_waiting_charge_amt);
                                $("#acp_supplier_driver_additional_amt_title_{{ $bookingSel->id }}").val(driver_additional_amt_title);
                                $("#acp_supplier_driver_additional_amt_{{ $bookingSel->id }}").val(driver_additional_amt);
                                $("#acp_supplier_driver_airport_transfer_charge_title_{{ $bookingSel->id }}").val(driver_airport_transfer_charge_title);
                                $("#acp_supplier_driver_airport_transfer_charge_{{ $bookingSel->id }}").val(driver_airport_transfer_charge);
                                $("#acp_supplier_driver_disposal_charge_title_{{ $bookingSel->id }}").val(driver_disposal_charge_title);
                                $("#acp_supplier_driver_disposal_charge_{{ $bookingSel->id }}").val(driver_disposal_charge);
                                $("#acp_supplier_driver_tolls_charge_title_{{ $bookingSel->id }}").val(driver_tolls_charge_title);
                                $("#acp_supplier_driver_tolls_charge_{{ $bookingSel->id }}").val(driver_tolls_charge);
                                $("#acp_supplier_driver_parking_charge_title_{{ $bookingSel->id }}").val(driver_parking_charge_title);
                                $("#acp_supplier_driver_parking_charge_{{ $bookingSel->id }}").val(driver_parking_charge);
                                $("#acp_supplier_driver_late_night_surcharge_title_{{ $bookingSel->id }}").val(driver_late_night_surcharge_title);
                                $("#acp_supplier_driver_late_night_surcharge_{{ $bookingSel->id }}").val(driver_late_night_surcharge);
                                $("#acp_supplier_driver_early_morning_surcharge_title_{{ $bookingSel->id }}").val(driver_early_morning_surcharge_title);
                                $("#acp_supplier_driver_early_morning_surcharge_{{ $bookingSel->id }}").val(driver_early_morning_surcharge);
                                $("#acp_supplier_driver_other_charge_title_{{ $bookingSel->id }}").val(driver_other_charge_title);
                                $("#acp_supplier_driver_other_charge_{{ $bookingSel->id }}").val(driver_other_charge);
                                $("#acp_supplier_driver_tax_title_{{ $bookingSel->id }}").val(driver_tax_title);
                                $("#acp_supplier_driver_tax_{{ $bookingSel->id }}").val(driver_tax);
                                
                            });
                            $("#confirmAddChargetoPartner_{{ $bookingSel->id }}")
                                .find(".modal-footer #confirm_yes")
                                .on("click", function() {
                                    //$(this).data('form').submit();
                                    var id = $("#hidden_booking_id_admin_{{ $bookingSel->id }}").val();
                                    var admin_ids = $("#hidden_admin_ids_admin_{{ $bookingSel->id }}").val();
                                    var partner_ids = $("#hidden_partner_ids_admin_{{ $bookingSel->id }}").val();
                                    var hidden_title = $("#hidden_title_admin_{{ $bookingSel->id }}").val();

                                    var admin_charge_amt = $("#acp_admin_charge_amt_{{ $bookingSel->id }}").val();
                                    var supplier_charge_amt = $("#acp_supplier_charge_amt_{{ $bookingSel->id }}").val();

                                    var driver_waiting_charge_amt_title = $("#acp_supplier_driver_waiting_charge_amt_title_{{ $bookingSel->id }}").val();
                                    var driver_waiting_charge_amt = $("#acp_supplier_driver_waiting_charge_amt_{{ $bookingSel->id }}").val();
                                    var driver_additional_amt_title = $("#acp_supplier_driver_additional_amt_title_{{ $bookingSel->id }}").val();
                                    var driver_additional_amt = $("#acp_supplier_driver_additional_amt_{{ $bookingSel->id }}").val();
                                    var driver_airport_transfer_charge_title = $("#acp_supplier_driver_airport_transfer_charge_title_{{ $bookingSel->id }}").val();
                                    var driver_airport_transfer_charge = $("#acp_supplier_driver_airport_transfer_charge_{{ $bookingSel->id }}").val();
                                    var driver_disposal_charge_title = $("#acp_supplier_driver_disposal_charge_title_{{ $bookingSel->id }}").val();
                                    var driver_disposal_charge = $("#acp_supplier_driver_disposal_charge_{{ $bookingSel->id }}").val();
                                    var driver_tolls_charge_title = $("#acp_supplier_driver_tolls_charge_title_{{ $bookingSel->id }}").val();
                                    var driver_tolls_charge = $("#acp_supplier_driver_tolls_charge_{{ $bookingSel->id }}").val();
                                    var driver_parking_charge_title = $("#acp_supplier_driver_parking_charge_title_{{ $bookingSel->id }}").val();
                                    var driver_parking_charge = $("#acp_supplier_driver_parking_charge_{{ $bookingSel->id }}").val();
                                    var driver_late_night_surcharge_title = $("#acp_supplier_driver_late_night_surcharge_title_{{ $bookingSel->id }}").val();
                                    var driver_late_night_surcharge = $("#acp_supplier_driver_late_night_surcharge_{{ $bookingSel->id }}").val();
                                    var driver_early_morning_surcharge_title = $("#acp_supplier_driver_early_morning_surcharge_title_{{ $bookingSel->id }}").val();
                                    var driver_early_morning_surcharge = $("#acp_supplier_driver_early_morning_surcharge_{{ $bookingSel->id }}").val();
                                    var driver_other_charge_title = $("#acp_supplier_driver_other_charge_title_{{ $bookingSel->id }}").val();
                                    var driver_other_charge = $("#acp_supplier_driver_other_charge_{{ $bookingSel->id }}").val();
                                    var driver_tax_title = $("#acp_supplier_driver_tax_title_{{ $bookingSel->id }}").val();
                                    var driver_tax = $("#acp_supplier_driver_tax_{{ $bookingSel->id }}").val();

                                    var thi = $(this);
                                    // console.log('id : '+id);
                                    // console.log('admin_ids : '+admin_ids);
                                    // console.log('partner_ids : '+partner_ids);
                                    // console.log('hidden_title : '+hidden_title);
                                    // console.log('admin_charge_amt : '+admin_charge_amt);
                                    // console.log('supplier_charge_amt : '+supplier_charge_amt);
                                    // console.log('driver_waiting_charge_amt : '+driver_waiting_charge_amt);
                                    // console.log('driver_additional_amt : '+driver_additional_amt);
                                    // console.log('driver_airport_transfer_charge : '+driver_airport_transfer_charge);
                                    // console.log('driver_disposal_charge : '+driver_disposal_charge);
                                    // console.log('driver_tolls_charge : '+driver_tolls_charge);
                                    // console.log('driver_parking_charge : '+driver_parking_charge);
                                    // console.log('driver_late_night_surcharge : '+driver_late_night_surcharge);
                                    // console.log('driver_early_morning_surcharge : '+driver_early_morning_surcharge);
                                    // console.log('driver_other_charge : '+driver_other_charge);
                                    // console.log('driver_tax : '+driver_tax);
                                    // return false;

                                    if(admin_charge_amt == ''){
                                        toastr.error("This field is required", "", positionsClass);
                                        $('#acp_admin_charge_amt_{{ $bookingSel->id }}').css('border-color', "red");
                                        return false;
                                    }else{
                                        $('#acp_admin_charge_amt_{{ $bookingSel->id }}').removeAttr("style");
                                    }
                                    if(supplier_charge_amt == ''){
                                        toastr.error("This field is required", "", positionsClass);
                                        $('#acp_supplier_charge_amt_{{ $bookingSel->id }}').css('border-color', "red");
                                        return false;
                                    }else{
                                        $('#acp_supplier_charge_amt_{{ $bookingSel->id }}').removeAttr("style");
                                    }
                                    if((driver_waiting_charge_amt_title == '' && (driver_waiting_charge_amt !='' && driver_waiting_charge_amt != 0)) || (driver_waiting_charge_amt_title != '' && (driver_waiting_charge_amt == ''))){
                                        toastr.error("This field is required", "", positionsClass);
                                        if(driver_waiting_charge_amt_title == ''){
                                            $('#acp_supplier_driver_waiting_charge_amt_title_{{ $bookingSel->id }}').css('border-color', "red");
                                            return false;
                                        }
                                        if(driver_waiting_charge_amt == ''){
                                            $('#acp_supplier_driver_waiting_charge_amt_{{ $bookingSel->id }}').css('border-color', "red");
                                            return false;
                                        }
                                    }else{
                                        $('#acp_supplier_driver_waiting_charge_amt_title_{{ $bookingSel->id }}').removeAttr("style");
                                        $('#acp_supplier_driver_waiting_charge_amt_{{ $bookingSel->id }}').removeAttr("style");
                                    }
                                    if((driver_additional_amt_title == '' && (driver_additional_amt !='' && driver_additional_amt != 0)) || (driver_additional_amt_title != '' && (driver_additional_amt == ''))){
                                        toastr.error("This field is required", "", positionsClass);
                                        if(driver_additional_amt_title == ''){
                                            $('#acp_supplier_driver_additional_amt_title_{{ $bookingSel->id }}').css('border-color', "red");
                                            return false;
                                        }
                                        if(driver_additional_amt == ''){
                                            $('#acp_supplier_driver_additional_amt_{{ $bookingSel->id }}').css('border-color', "red");
                                            return false;
                                        }
                                    }else{
                                            $('#acp_supplier_driver_additional_amt_title_{{ $bookingSel->id }}').removeAttr("style");
                                            $('#acp_supplier_driver_additional_amt_{{ $bookingSel->id }}').removeAttr("style");
                                        }
                                    if((driver_airport_transfer_charge_title == '' && (driver_airport_transfer_charge !='' && driver_airport_transfer_charge != 0)) || (driver_airport_transfer_charge_title != '' && (driver_airport_transfer_charge == ''))){
                                        toastr.error("This field is required", "", positionsClass);
                                        if(driver_airport_transfer_charge_title == ''){
                                            $('#acp_supplier_driver_airport_transfer_charge_title_{{ $bookingSel->id }}').css('border-color', "red");
                                            return false;
                                        }
                                        if(driver_airport_transfer_charge == ''){
                                            $('#acp_supplier_driver_airport_transfer_charge_{{ $bookingSel->id }}').css('border-color', "red");
                                            return false;
                                        }
                                    }else{
                                            $('#acp_supplier_driver_airport_transfer_charge_title_{{ $bookingSel->id }}').removeAttr("style");
                                            $('#acp_supplier_driver_airport_transfer_charge_{{ $bookingSel->id }}').removeAttr("style");
                                        }
                                    if((driver_disposal_charge_title == '' && (driver_disposal_charge !='' && driver_disposal_charge != 0)) || (driver_disposal_charge_title != '' && (driver_disposal_charge == ''))){
                                        toastr.error("This field is required", "", positionsClass);
                                        if(driver_disposal_charge_title == ''){
                                            $('#acp_supplier_driver_disposal_charge_title_{{ $bookingSel->id }}').css('border-color', "red");
                                            return false;
                                        }
                                        if(driver_disposal_charge == ''){
                                            $('#acp_supplier_driver_disposal_charge_{{ $bookingSel->id }}').css('border-color', "red");
                                            return false;
                                        }
                                    }else{
                                            $('#acp_supplier_driver_disposal_charge_title_{{ $bookingSel->id }}').removeAttr("style");
                                            $('#acp_supplier_driver_disposal_charge_{{ $bookingSel->id }}').removeAttr("style");
                                        }
                                    if((driver_tolls_charge_title == '' && (driver_tolls_charge !='' && driver_tolls_charge != 0)) || (driver_tolls_charge_title != '' && (driver_tolls_charge == ''))){
                                        toastr.error("This field is required", "", positionsClass);
                                        if(driver_tolls_charge_title == ''){
                                            $('#acp_supplier_driver_tolls_charge_title_{{ $bookingSel->id }}').css('border-color', "red");
                                            return false;
                                        }
                                        if(driver_tolls_charge == ''){
                                            $('#acp_supplier_driver_tolls_charge_{{ $bookingSel->id }}').css('border-color', "red");
                                            return false;
                                        }
                                    }else{
                                            $('#acp_supplier_driver_tolls_charge_title_{{ $bookingSel->id }}').removeAttr("style");
                                            $('#acp_supplier_driver_tolls_charge_{{ $bookingSel->id }}').removeAttr("style");
                                        }
                                    if((driver_parking_charge_title == '' && (driver_parking_charge !='' && driver_parking_charge != 0)) || (driver_parking_charge_title != '' && (driver_parking_charge == ''))){
                                        toastr.error("This field is required", "", positionsClass);
                                        if(driver_parking_charge_title == ''){
                                            $('#acp_supplier_driver_parking_charge_title_{{ $bookingSel->id }}').css('border-color', "red");
                                            return false;
                                        }
                                        if(driver_parking_charge == ''){
                                            $('#acp_supplier_driver_parking_charge_{{ $bookingSel->id }}').css('border-color', "red");
                                            return false;
                                        }
                                    }else{
                                            $('#acp_supplier_driver_parking_charge_title_{{ $bookingSel->id }}').removeAttr("style");
                                            $('#acp_supplier_driver_parking_charge_{{ $bookingSel->id }}').removeAttr("style");
                                        }
                                    if((driver_late_night_surcharge_title == '' && (driver_late_night_surcharge !='' && driver_late_night_surcharge != 0)) || (driver_late_night_surcharge_title != '' && (driver_late_night_surcharge == ''))){
                                        toastr.error("This field is required", "", positionsClass);
                                        if(driver_late_night_surcharge_title == ''){
                                            $('#acp_supplier_driver_late_night_surcharge_title_{{ $bookingSel->id }}').css('border-color', "red");
                                            return false;
                                        }
                                        if(driver_late_night_surcharge == ''){
                                            $('#acp_supplier_driver_late_night_surcharge_{{ $bookingSel->id }}').css('border-color', "red");
                                            return false;
                                        }
                                    }else{
                                            $('#acp_supplier_driver_late_night_surcharge_title_{{ $bookingSel->id }}').removeAttr("style");
                                            $('#acp_supplier_driver_late_night_surcharge_{{ $bookingSel->id }}').removeAttr("style");
                                        }
                                    if((driver_early_morning_surcharge_title == '' && (driver_early_morning_surcharge !='' && driver_early_morning_surcharge != 0)) || (driver_early_morning_surcharge_title != '' && (driver_early_morning_surcharge == ''))){
                                        toastr.error("This field is required", "", positionsClass);
                                        if(driver_early_morning_surcharge_title == ''){
                                            $('#acp_supplier_driver_early_morning_surcharge_title_{{ $bookingSel->id }}').css('border-color', "red");
                                            return false;
                                        }
                                        if(driver_early_morning_surcharge == ''){
                                            $('#acp_supplier_driver_early_morning_surcharge_{{ $bookingSel->id }}').css('border-color', "red");
                                            return false;
                                        }
                                    }else{
                                            $('#acp_supplier_driver_early_morning_surcharge_title_{{ $bookingSel->id }}').removeAttr("style");
                                            $('#acp_supplier_driver_early_morning_surcharge_{{ $bookingSel->id }}').removeAttr("style");
                                        }
                                    if((driver_other_charge_title == '' && (driver_other_charge !='' && driver_other_charge != 0)) || (driver_other_charge_title != '' && (driver_other_charge == ''))){
                                        toastr.error("This field is required", "", positionsClass);
                                        if(driver_other_charge_title == ''){
                                            $('#acp_supplier_driver_other_charge_title_{{ $bookingSel->id }}').css('border-color', "red");
                                            return false;
                                        }
                                        if(driver_other_charge == ''){
                                            $('#acp_supplier_driver_other_charge_{{ $bookingSel->id }}').css('border-color', "red");
                                            return false;
                                        }
                                    }else{
                                            $('#acp_supplier_driver_other_charge_title_{{ $bookingSel->id }}').removeAttr("style");
                                            $('#acp_supplier_driver_other_charge_{{ $bookingSel->id }}').removeAttr("style");
                                        }
                                    if((driver_tax_title == '' && (driver_tax !='' && driver_tax != 0)) || (driver_tax_title != '' && (driver_tax == ''))){
                                        toastr.error("This field is required", "", positionsClass);
                                        if(driver_tax_title == ''){
                                            $('#acp_supplier_driver_tax_title_{{ $bookingSel->id }}').css('border-color', "red");
                                            return false;
                                        }
                                        if(driver_tax == ''){
                                            $('#acp_supplier_driver_tax_{{ $bookingSel->id }}').css('border-color', "red");
                                            return false;
                                        }
                                    }else{
                                            $('#acp_supplier_driver_tax_title_{{ $bookingSel->id }}').removeAttr("style");
                                            $('#acp_supplier_driver_tax_{{ $bookingSel->id }}').removeAttr("style");
                                        }

                                    if (confirm("Are you sure you want to update?")) {
                                        $.ajax({
                                            type: "POST"
                                            , url: js_base_url + "/booking/admin_charge_amount_update"
                                            , headers: {
                                                "X-CSRF-Token": $('meta[name="csrf-token"]').attr("content")
                                            , }
                                            , data: "id=" + id + "&admin_ids=" + admin_ids + "&partner_ids=" + partner_ids + 
                                            "&admin_charge_amt=" + admin_charge_amt + 
                                            "&supplier_charge_amt=" + supplier_charge_amt + 

                                            "&driver_waiting_charge_amt_title=" + driver_waiting_charge_amt_title + 
                                            "&driver_waiting_charge_amt=" + driver_waiting_charge_amt + 
                                            "&driver_additional_amt_title=" + driver_additional_amt_title + 
                                            "&driver_additional_amt=" + driver_additional_amt + 
                                            "&driver_airport_transfer_charge_title=" + driver_airport_transfer_charge_title + 
                                            "&driver_airport_transfer_charge=" + driver_airport_transfer_charge + 
                                            "&driver_disposal_charge_title=" + driver_disposal_charge_title + 
                                            "&driver_disposal_charge=" + driver_disposal_charge + 
                                            "&driver_tolls_charge_title=" + driver_tolls_charge_title + 
                                            "&driver_tolls_charge=" + driver_tolls_charge + 
                                            "&driver_parking_charge_title=" + driver_parking_charge_title + 
                                            "&driver_parking_charge=" + driver_parking_charge + 
                                            "&driver_late_night_surcharge_title=" + driver_late_night_surcharge_title + 
                                            "&driver_late_night_surcharge=" + driver_late_night_surcharge + 
                                            "&driver_early_morning_surcharge_title=" + driver_early_morning_surcharge_title + 
                                            "&driver_early_morning_surcharge=" + driver_early_morning_surcharge + 
                                            "&driver_other_charge_title=" + driver_other_charge_title +
                                            "&driver_other_charge=" + driver_other_charge +
                                            "&driver_tax_title=" + driver_tax_title +
                                            "&driver_tax=" + driver_tax 

                                            , success: function(response) {
                                                // console.log(response);
                                                $("#confirmAddChargetoPartner_{{ $bookingSel->id }}").modal("hide");
                                                toastr.success("Momento jP charge amount has been successfully updated.", "", positionsClass);
                                                // location.reload();
                                                window.location.href =
                                                    js_base_url + "/booking/invoice/" + id;
                                            }
                                        , });
                                    } else {
                                        return false;
                                    }
                                });
</script>
@endsection
