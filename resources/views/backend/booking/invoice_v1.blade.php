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
                            <td height="37" colspan="2">株式会社JPS / Japan</td>
                            <td colspan="3" style="background-color:#5A9BD5; color:#FFF; font-weight:bold;">
                                <div align="right" style="padding-right:10px; font-size: 30px;">INVOICE</div>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2"><strong>Company Nmae :</strong> momentojp</td>
                            <td width="13%">&nbsp;</td>
                            <td width="9%">&nbsp;</td>
                            <td width="12%">&nbsp;</td>
                        </tr>
                        <tr>
                            <td colspan="2"><strong>Address :</strong> JAPAN</td>
                            <td width="13%">&nbsp;</td>
                            <td width="9%">&nbsp;</td>
                            <td width="12%">&nbsp;</td>
                        </tr>
                        <tr>
                            <td colspan="2"><strong>Email :</strong> info@momentojp.com</td>
                            <td width="13%">&nbsp;</td>
                            <td width="9%">&nbsp;</td>
                            <td width="12%">&nbsp;</td>
                        </tr>
                        <tr>
                            <td colspan="2"><strong>Phone :</strong> 03-6823-3626</td>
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
                                <div align="center">{{ $bookingSel->booking_no ?? ''}}</div>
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
                            <td> {{ $pickupLocation->location_name ?? ''}} {{ \App\Libraries\Globallibrary::dateFormat_mjy($bookingSel->pick_up_date)}} <b>to</b> {{ $dropoffLocation->location_name ?? ''}}</td>
                            <td>{{ \App\Libraries\Globallibrary::dateFormat_mjy($bookingSel->pick_up_date)}}</td>
                            <td>{{$vehicleInfo->title ?? ''}} , {{ $vehicleTypeInfo->title ?? '' }} , {{$vehicleInfo->registration_no ?? ''}}</i></td>
                            <td style="text-align: center;">1</td>
                            <td style="background-color: darkgray;">&nbsp;</td>
                        </tr>
                        @if(isset($bookingSel->admin_charge_amt) && $bookingSel->admin_charge_amt != 0)
                        <tr>
                            <td>&nbsp;</td>
                            <td colspan=3 style="text-align:right; padding-right:10px;">Service Charge Amount </td>
                            <td style="background-color: darkgray;">&nbsp;{{CURRENCY_SYMBOL}}{{ $bookingSel->admin_charge_amt ?? 0 }}</td>
                        </tr>
                        @endif
                        @if(isset($bookingSel->supplier_charge_amt) && $bookingSel->supplier_charge_amt != 0)
                        {{-- <tr>
                            <td></td>
                            <td colspan=3 style="text-align:right; padding-right:10px;">Supplier Charge Amount </td>
                            <td style="background-color: darkgray;">&nbsp;{{CURRENCY_SYMBOL}}{{ $bookingSel->supplier_charge_amt ?? 0 }}</td>
                        </tr> --}}
                        @endif
                        <?php
                        $waiting_on_site_date_time = \App\Libraries\Globallibrary::waitingOnSiteDateTime($bookingSel->id);                        
                        $pax_met_date_time = \App\Libraries\Globallibrary::paxMetDateTime($bookingSel->id);                        
                        $pick_up_date_time = $bookingSel->pick_up_date.' '.$bookingSel->pick_up_time;
                        ?>
                        @if(isset($bookingSel->driver_waiting_charge_amt) && $bookingSel->driver_waiting_charge_amt != 0)
                        <tr>
                            <td>&nbsp;</td>
                            <td colspan=3 style="text-align:right; padding-right:10px;">Waiting On Site Charge Amount </td>
                            <td style="background-color: darkgray;">&nbsp;{{CURRENCY_SYMBOL}}{{ $bookingSel->driver_waiting_charge_amt ?? 0 }}</td>
                        </tr>
                        @endif

                        @if(isset($bookingSel->driver_additional_amt) && $bookingSel->driver_additional_amt != 0)
                        <tr>
                            <td>&nbsp;</td>
                            <td colspan=3 style="text-align:right; padding-right:10px;">Additional Stop Charge Amount </td>
                            <td style="background-color: darkgray;">&nbsp;{{CURRENCY_SYMBOL}}{{ $bookingSel->driver_additional_amt ?? 0 }}</td>
                        </tr>
                        @endif
                        @if(isset($bookingSel->driver_airport_transfer_charge) && $bookingSel->driver_airport_transfer_charge != 0)
                        <tr>
                            <td>&nbsp;</td>
                            <td colspan=3 style="text-align:right; padding-right:10px;">Airport Transfer Charge Amount </td>
                            <td style="background-color: darkgray;">&nbsp;{{CURRENCY_SYMBOL}}{{ $bookingSel->driver_airport_transfer_charge ?? 0 }}</td>
                        </tr>
                        @endif
                        @if(isset($bookingSel->driver_disposal_charge) && $bookingSel->driver_disposal_charge != 0)
                        <tr>
                            <td>&nbsp;</td>
                            <td colspan=3 style="text-align:right; padding-right:10px;">Disposal Charge Amount </td>
                            <td style="background-color: darkgray;">&nbsp;{{CURRENCY_SYMBOL}}{{ $bookingSel->driver_disposal_charge ?? 0 }}</td>
                        </tr>
                        @endif
                        @if(isset($bookingSel->driver_tolls_charge) && $bookingSel->driver_tolls_charge != 0)
                        <tr>
                            <td>&nbsp;</td>
                            <td colspan=3 style="text-align:right; padding-right:10px;">Tolls Charge Amount </td>
                            <td style="background-color: darkgray;">&nbsp;{{CURRENCY_SYMBOL}}{{ $bookingSel->driver_tolls_charge ?? 0 }}</td>
                        </tr>
                        @endif
                        @if(isset($bookingSel->driver_parking_charge) && $bookingSel->driver_parking_charge != 0)
                        <tr>
                            <td>&nbsp;</td>
                            <td colspan=3 style="text-align:right; padding-right:10px;">Parking Charge Amount </td>
                            <td style="background-color: darkgray;">&nbsp;{{CURRENCY_SYMBOL}}{{ $bookingSel->driver_parking_charge ?? 0 }}</td>
                        </tr>
                        @endif
                        @if(isset($bookingSel->driver_late_night_surcharge) && $bookingSel->driver_late_night_surcharge != 0)
                        <tr>
                            <td>&nbsp;</td>
                            <td colspan=3 style="text-align:right; padding-right:10px;">Late Night Sur Charge Amount </td>
                            <td style="background-color: darkgray;">&nbsp;{{CURRENCY_SYMBOL}}{{ $bookingSel->driver_late_night_surcharge ?? 0 }}</td>
                        </tr>
                        @endif
                        @if(isset($bookingSel->driver_early_morning_surcharge) && $bookingSel->driver_early_morning_surcharge != 0)
                        <tr>
                            <td>&nbsp;</td>
                            <td colspan=3 style="text-align:right; padding-right:10px;">Early Morning Sur Charge Amount </td>
                            <td style="background-color: darkgray;">&nbsp;{{CURRENCY_SYMBOL}}{{ $bookingSel->driver_early_morning_surcharge ?? 0 }}</td>
                        </tr>
                        @endif
                        @if(isset($bookingSel->driver_other_charge) && $bookingSel->driver_other_charge != 0)
                        <tr>
                            <td>&nbsp;</td>
                            <td colspan=3 style="text-align:right; padding-right:10px;">Other Charge Amount </td>
                            <td style="background-color: darkgray;">&nbsp;{{CURRENCY_SYMBOL}}{{ $bookingSel->driver_other_charge ?? 0 }}</td>
                        </tr>
                        @endif
                        @if(isset($bookingSel->driver_tax) && $bookingSel->driver_tax != 0)
                        <tr>
                            <td>&nbsp;</td>
                            <td colspan=3 style="text-align:right; padding-right:10px;">Tax Amount </td>
                            <td style="background-color: darkgray;">&nbsp;{{CURRENCY_SYMBOL}}{{ $bookingSel->driver_tax ?? 0 }}</td>
                        </tr>
                        @endif

                        
                        {{-- <tr>
                            <td><strong>On Location : </strong></td>
                            <td colspan=3 style="text-align:right; padding-right:10px;">Tolls Amount </td>
                            <td style="background-color: darkgray;">&nbsp;{{CURRENCY_SYMBOL}}{{ $bookingSel->supplier_tolls_amt ?? 0 }}</td>
                        </tr>
                        <tr>
                            <td colspan=2><strong>Pick Up : </strong> {{ $pickupLocation->location_name ?? ''}}</td>
                            <td colspan=2 style="text-align:right; padding-right:10px;">Parking Amount </td>
                            <td style="background-color: darkgray;">&nbsp;{{CURRENCY_SYMBOL}}{{ $bookingSel->supplier_parking_amt ?? 0 }}</td>
                        </tr> --}}
                        <tr>
                            <td colspan=2><strong>Drop Off : </strong> {{ $dropoffLocation->location_name ?? ''}}</td>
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

                            <tr>
                                <td colspan="2">&nbsp;</td>
                                <td colspan="3"><strong>Bank Details</strong></td>
                            </tr>

                            <tr>
                                <td colspan="2"><strong>Pax name :</strong> {{ $bookingSel->c_first_name ?? '' }} {{ $bookingSel->c_last_name ?? '' }}</td>
                                <td colspan="3">Bank Name : SBI SUMINSHIN NET BANK, LTD.TOKYO (0038)</td>
                            </tr>
                            <tr>
                                <td colspan="2"><strong>Total pax</strong> {{ $bookingSel->no_of_passengers ?? '' }}</td>
                                <td colspan="3">Branch : HOUJINDAIICHI (106)</td>
                            </tr>
                            <tr>
                                <td colspan="2"><strong>No. of Luggage :</strong> {{ $bookingSel->luggage_count ?? '' }}</td>
                                <td colspan="3">SWIFT Code : NTSSJPJT</td>
                            </tr>
                            <tr>
                                <td colspan="2"><strong>Phone :</strong> {{ $bookingSel->dialing_code ?? '' }} {{ $bookingSel->c_mobile ?? '' }}</td>
                                <td colspan="3">Account no : 1870553</td>
                            </tr>
                            <tr>
                                <td colspan="2"><strong>Email :</strong> {{ $bookingSel->c_email ?? '' }}</td>
                                <td colspan="3">Payee : JPS Inc.</td>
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
                                <td style="background-color: darkgray;">&nbsp;{{CURRENCY_SYMBOL}}
                                    {{ $bookingSel->admin_charge_amt + 
                          //$bookingSel->supplier_charge_amt + 
                          //$bookingSel->supplier_tolls_amt + 
                          //$bookingSel->supplier_parking_amt + 
                          $bookingSel->driver_waiting_charge_amt + 
                          $bookingSel->driver_additional_amt +
                          $bookingSel->driver_airport_transfer_charge + 
                          $bookingSel->driver_disposal_charge +
                          $bookingSel->driver_tolls_charge +
                          $bookingSel->driver_parking_charge +
                          $bookingSel->driver_late_night_surcharge +
                          $bookingSel->driver_early_morning_surcharge +
                          $bookingSel->driver_other_charge +
                          $bookingSel->driver_tax
                            ?? 0 }}
                                </td>
                            </tr>
                            <?php $tax = 0; ?>
                            <tr>
                                {{-- <td>Account no : 1870553</td> --}}
                                <td></td>
                                <td><strong>Request for the Credit card payment link by email</strong></td>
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
                                <td style="background-color: darkgray;"><strong>&nbsp;{{CURRENCY_SYMBOL}}
                                        {{ $bookingSel->admin_charge_amt + 
                          //$bookingSel->supplier_charge_amt + 
                          //$bookingSel->supplier_tolls_amt + 
                          //$bookingSel->supplier_parking_amt + 
                          $bookingSel->driver_waiting_charge_amt + 
                          $bookingSel->driver_additional_amt + 
                          $bookingSel->driver_airport_transfer_charge + 
                          $bookingSel->driver_disposal_charge +
                          $bookingSel->driver_tolls_charge +
                          $bookingSel->driver_parking_charge +
                          $bookingSel->driver_late_night_surcharge +
                          $bookingSel->driver_early_morning_surcharge +
                          $bookingSel->driver_other_charge +
                          $bookingSel->driver_tax +
                          $tax  ?? 0 }}</strong>
                                </td>
                            </tr>
                    </table>
                    <div class="row">
                        <div class="col-xs-4 invoice-block">
                            <a class="btn btn-lg red hidden-print margin-bottom-5" href="{{ URL::previous() }}"> Back
                                <i class="fa fa-back"></i>
                            </a>
                        </div>
                        <div class="col-xs-4 invoice-block">
                            @if(in_array($login_role_id,[1,2,8]))
                            <a class="btn btn-lg blue hidden-print margin-bottom-5" href="{{ url(ADMIN.'/booking/invoice-send/'.$bookingSel->id) }}"> Invoice Send
                                <i class="fa fa-file"></i>
                            </a>
                            @endif
                        </div>
                        <div class="col-xs-4 invoice-block">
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
@endsection
@section('script')
@endsection
