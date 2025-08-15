<?php
$segment_2 = Request::segment(2);
$segment_3 = Request::segment(3);
$segment_4 = Request::segment(4);
?>
@if($segment_3 != 'rider')
    <div class="page-sidebar-wrapper">
    <div class="page-sidebar navbar-collapse collapse">
        <ul class="page-sidebar-menu  page-header-fixed " data-keep-expanded="false" data-auto-scroll="true" data-slide-speed="200" style="padding-top: 20px">
            <li class="sidebar-toggler-wrapper hide">
                <div class="sidebar-toggler"></div>
            </li>
            <li class="nav-item start">
                <a href="javascript:void(0);">
                    <i class="fa fa-group"></i>
                    <span class="title text-capitalize"><strong>[{{isset(Auth::user()->id)?\App\Libraries\Globallibrary::getuserrole(Auth::user()->id)->title:''}}
                            ]</strong> </span>
                </a>
            </li>
            <li class="nav-item start @if($segment_2 == '' || $segment_2 == 'dashboard') active open @else @endif">
                <a href="{{url(ADMIN.'/dashboard')}}" class="nav-link nav-toggle"><i class="icon-home"></i><span class="title text-capitalize">Dashboard </span>
                    @if($segment_2 == '' || $segment_2 == 'dashboard')
                    <span class="selected"></span>
                    @else
                    @endif
                </a>
            </li>
            @if(isset(Auth::user()->id)?in_array(Auth::user()->role_id,[1,2,6,7,8]):'')
            {{-- <li class="nav-item start @if($segment_2 == 'note') active open @else @endif">
                <a href="{{url(ADMIN.'/note?note_date=0')}}" class="nav-link nav-toggle"><i class="fa fa-sticky-note"></i><span class="title text-capitalize">Note </span>
                    @if($segment_2 == '' || $segment_2 == 'note')
                    <span class="selected"></span>
                    @else
                    @endif
                </a>
            </li> --}}
            <li class="nav-item start @if($segment_2 == 'note') active open @else @endif">
                <a href="{{url(ADMIN.'/note/date-list')}}" class="nav-link nav-toggle"><i class="fa fa-sticky-note"></i><span class="title text-capitalize">Note </span>
                    @if($segment_2 == '' || $segment_2 == 'note')
                    <span class="selected"></span>
                    @else
                    @endif
                </a>
            </li>
            @endif
            {{-- start not for account role --}}

            <li class="nav-item start @if(in_array($segment_2,['booking'])) active open <?php $setting_active_open = 'open'; ?> @else @endif">
                <a href="javascript:;" class="nav-link nav-toggle">
                    <i class="fa fa-bullhorn"></i>
                    <span class="title text-capitalize">Booking</span>
                    <span class="arrow {{ $setting_active_open ?? '' }}"></span>
                    <span class="selected"></span>
                </a>
                <ul class="sub-menu">
                    @if(isset(Auth::user()->id)?!in_array(Auth::user()->role_id,[8]):'')
                    <li class="nav-item @if($segment_2 == 'booking' && $segment_3 == 'list') active <?php $booking_list_selected = 'selected'; ?> @else @endif">
                        <a href="{{url(ADMIN.'/booking/list')}}" class="nav-link">
                            <i class="fa fa-th"></i>
                            <span class="title text-capitalize">Booking List </span>
                            <span class="badge badge-danger">{{ $booking_list_count ?? 0 }}</span>
                            <span class="{{ $booking_list_selected ?? '' }}"></span>
                        </a>
                    </li>

                    @if(isset(Auth::user()->id)?in_array(Auth::user()->role_id,[1,2,6,7,3]):'')
                    <li class="nav-item @if($segment_2 == 'booking' && $segment_3 == 'add') active <?php $booking_add_selected = 'selected'; ?> @else @endif">
                        <a href="{{url(ADMIN.'/booking/add')}}" class="nav-link">
                            <i class="fa fa-th"></i>
                            <span class="title text-capitalize">Booking Request </span>
                            <span class="{{ $booking_add_selected ?? '' }}"></span>
                        </a>
                    </li>
                    @endif

                    @if(isset(Auth::user()->id)?in_array(Auth::user()->role_id,[1,2,6,3]):'')
                    <li class="nav-item @if($segment_2 == 'booking' && $segment_3 == 'pending') active <?php $pending_list_selected = 'selected'; ?> @else @endif">
                        <a href="{{url(ADMIN.'/booking/pending')}}" class="nav-link">
                            <i class="fa fa-th"></i>
                            <span class="title text-capitalize">New Booking </span>
                            <span class="badge badge-danger">{{ $pending_list_count ?? 0 }}</span>
                            <span class="{{ $pending_list_selected ?? '' }}"></span>
                        </a>
                    </li>
                    @endif
                    <li class="nav-item @if($segment_2 == 'booking' && $segment_3 == 'confirm') active <?php $confirm_list_selected = 'selected'; ?> @else @endif">
                        <a href="{{url(ADMIN.'/booking/confirm')}}" class="nav-link">
                            <i class="fa fa-list-ol"></i>
                            <span class="title text-capitalize">Booking confirmed</span>
                            <span class="badge badge-danger">{{ $confirm_list_count ?? 0 }}</span>
                            <span class="{{ $confirm_list_selected ?? '' }}"></span>
                        </a>
                    </li>

                    @if(isset(Auth::user()->id)?in_array(Auth::user()->role_id,[1,2,6,7,3]):'')
                    <li class="nav-item @if($segment_2 == 'booking' && $segment_3 == 'supplier_unassigned') active <?php $supplier_unassigned_list_selected = 'selected'; ?> @else @endif">
                        <a href="{{url(ADMIN.'/booking/supplier_unassigned')}}" class="nav-link">
                            <i class="fa fa-list-ol"></i>
                            <span class="title text-capitalize" style="font-size: 12px;">Supplier Unassigned</span>
                            <span class="badge badge-danger">{{ $supplier_unassigned_list_count ?? 0 }}</span>
                            <span class="{{ $supplier_unassigned_list_selected ?? '' }}"></span>
                        </a>
                    </li>
                    <li class="nav-item @if($segment_2 == 'booking' && $segment_3 == 'supplier_assigned') active <?php $supplier_assigned_list_selected = 'selected'; ?> @else @endif">
                        <a href="{{url(ADMIN.'/booking/supplier_assigned')}}" class="nav-link">
                            <i class="fa fa-list-ol"></i>
                            <span class="title text-capitalize" style="font-size: 12px;">Supplier Assigned</span>
                            <span class="badge badge-danger">{{ $supplier_assigned_list_count ?? 0 }}</span>
                            <span class="{{ $supplier_assigned_list_selected ?? '' }}"></span>
                        </a>
                    </li>
                    @endif
                    @if(isset(Auth::user()->id)?in_array(Auth::user()->role_id,[1,2,6,7,3,5]):'')
                    <li class="nav-item @if($segment_2 == 'booking' && $segment_3 == 'driver_unassigned') active <?php $driver_unassigned_list_selected = 'selected'; ?> @else @endif">
                        <a href="{{url(ADMIN.'/booking/driver_unassigned')}}" class="nav-link">
                            <i class="fa fa-list-ol"></i>
                            <span class="title text-capitalize" style="font-size: 12px;">Chauffeur Unassigned</span>
                            <span class="badge badge-danger">{{ $driver_unassigned_list_count ?? 0 }}</span>
                            <span class="{{ $driver_unassigned_list_selected ?? '' }}"></span>
                        </a>
                    </li>
                    <li class="nav-item @if($segment_2 == 'booking' && $segment_3 == 'driver_assigned') active <?php $driver_assigned_list_selected = 'selected'; ?> @else @endif">
                        <a href="{{url(ADMIN.'/booking/driver_assigned')}}" class="nav-link">
                            <i class="fa fa-list-ol"></i>
                            <span class="title text-capitalize" style="font-size: 12px;">Chauffeur Assigned</span>
                            <span class="badge badge-danger">{{ $driver_assigned_list_count ?? 0 }}</span>
                            <span class="{{ $driver_assigned_list_selected ?? '' }}"></span>
                        </a>
                    </li>
                    @endif
                    @if(isset(Auth::user()->id)?in_array(Auth::user()->role_id,[1,2,6,7,3,5]):'')
                    <li class="nav-item @if($segment_2 == 'booking' && $segment_3 == 'cancel') active <?php $cancel_list_selected = 'selected'; ?> @else @endif">
                        <a href="{{url(ADMIN.'/booking/cancel')}}" class="nav-link">
                            <i class="fa fa-list-ol"></i>
                            <span class="title text-capitalize">Booking cancelled</span>
                            <span class="badge badge-danger">{{ $cancel_list_count ?? 0 }}</span>
                            <span class="{{ $cancel_list_selected ?? '' }}"></span>
                        </a>
                    </li>
                    @endif

                    <li class="nav-item start @if($segment_2 == 'booking' && in_array($segment_3,['expired','expired_confirmed'])) active open <?php $booking_expired_active_open = 'open'; ?> @else @endif">
                        <a href="javascript:;" class="nav-link nav-toggle">
                            <i class="fa fa-list-ol"></i>
                            <span class="title text-capitalize">Booking expired</span>
                            <span class="arrow {{ $booking_expired_active_open ?? '' }}"></span>
                            <span class="selected"></span>
                        </a>
                        <ul class="sub-menu">
                            <li class="nav-item start @if($segment_3 == 'expired') active <?php $expired_list_selected = 'selected'; ?> @else @endif">
                                <a href="{{url(ADMIN.'/booking/expired')}}" class="nav-link nav-toggle">
                                    <i class="icon-list"></i>
                                    <span class="title text-capitalize">Pending</span>
                                    <span class="badge badge-danger">{{ $expired_list_count ?? 0 }}</span>
                                    <span class="{{ $expired_list_selected ?? '' }}"></span>
                                </a>
                            </li>
                            <li class="nav-item start @if($segment_3 == 'expired_confirmed') active <?php $expired_confirmed_list_selected = 'selected'; ?> @else @endif">
                                <a href="{{url(ADMIN.'/booking/expired_confirmed')}}" class="nav-link nav-toggle">
                                    <i class="icon-list"></i>
                                    <span class="title text-capitalize">Confirmed</span>
                                    <span class="badge badge-danger">{{ $expired_confirmed_list_count ?? 0 }}</span>
                                    <span class="{{ $expired_confirmed_list_selected ?? '' }}"></span>
                                </a>
                            </li>
                        </ul>
                    </li>

                    
                    <?php /* ?>
                    <li class="nav-item @if($segment_2 == 'booking' && $segment_3 == 'expired') active <?php $expired_list_selected = 'selected'; ?> @else @endif">
                        <a href="{{url(ADMIN.'/booking/expired')}}" class="nav-link">
                            <i class="fa fa-list-ol"></i>
                            <span class="title text-capitalize">Pending expired</span>
                            <span class="badge badge-danger">{{ $expired_list_count ?? 0 }}</span>
                            <span class="{{ $expired_list_selected ?? '' }}"></span>
                        </a>
                    </li>
                    <li class="nav-item @if($segment_2 == 'booking' && $segment_3 == 'expired_confirmed') active <?php $expired_confirmed_list_selected = 'selected'; ?> @else @endif">
                        <a href="{{url(ADMIN.'/booking/expired_confirmed')}}" class="nav-link">
                            <i class="fa fa-list-ol"></i>
                            <span class="title text-capitalize">Confirmed expired</span>
                            <span class="badge badge-danger">{{ $expired_confirmed_list_count ?? 0 }}</span>
                            <span class="{{ $expired_confirmed_list_selected ?? '' }}"></span>
                        </a>
                    </li>
                    <?php */ ?>

                    <li class="nav-item @if($segment_2 == 'booking' && $segment_3 == 'driver_dispatch') active <?php $driver_dispatch_list_selected = 'selected'; ?> @else @endif">
                        <a href="{{url(ADMIN.'/booking/driver_dispatch')}}" class="nav-link">
                            <i class="fa fa-th"></i>
                            <span class="title text-capitalize">Chauffeur Dispatch </span>
                            <span class="badge badge-danger">{{ $driver_dispatch_list_count ?? 0 }}</span>
                            <span class="{{ $driver_dispatch_list_selected ?? '' }}"></span>
                        </a>
                    </li>
                    <li class="nav-item @if($segment_2 == 'booking' && $segment_3 == 'on_the_way') active <?php $on_the_way_list_selected = 'selected'; ?> @else @endif">
                        <a href="{{url(ADMIN.'/booking/on_the_way')}}" class="nav-link">
                            <i class="fa fa-th"></i>
                            <span class="title text-capitalize">On the way </span>
                            <span class="badge badge-danger">{{ $on_the_way_list_count ?? 0 }}</span>
                            <span class="{{ $on_the_way_list_selected ?? '' }}"></span>
                        </a>
                    </li>
                    <li class="nav-item @if($segment_2 == 'booking' && $segment_3 == 'on_location') active <?php $on_location_list_selected = 'selected'; ?> @else @endif">
                        <a href="{{url(ADMIN.'/booking/on_location')}}" class="nav-link">
                            <i class="fa fa-th"></i>
                            <span class="title text-capitalize">Waiting On Site </span>
                            <span class="badge badge-danger">{{ $on_location_list_count ?? 0 }}</span>
                            <span class="{{ $on_location_list_selected ?? '' }}"></span>
                        </a>
                    </li>
                    <li class="nav-item @if($segment_2 == 'booking' && $segment_3 == 'meet') active <?php $meet_list_selected = 'selected'; ?> @else @endif">
                        <a href="{{url(ADMIN.'/booking/meet')}}" class="nav-link">
                            <i class="fa fa-th"></i>
                            <span class="title text-capitalize">PAX Met </span>
                            <span class="badge badge-danger">{{ $meet_list_count ?? 0 }}</span>
                            <span class="{{ $meet_list_selected ?? '' }}"></span>
                        </a>
                    </li>
                    <li class="nav-item @if($segment_2 == 'booking' && $segment_3 == 'on_boarding') active <?php $on_boarding_list_selected = 'selected'; ?> @else @endif">
                        <a href="{{url(ADMIN.'/booking/on_boarding')}}" class="nav-link">
                            <i class="fa fa-th"></i>
                            <span class="title text-capitalize">PAX On Board</span>
                            <span class="badge badge-danger">{{ $on_boarding_list_count ?? 0 }}</span>
                            <span class="{{ $on_boarding_list_selected ?? '' }}"></span>
                        </a>
                    </li>
                    <li class="nav-item @if($segment_2 == 'booking' && $segment_3 == 'additional_stop') active <?php $additional_stop_list_selected = 'selected'; ?> @else @endif">
                        <a href="{{url(ADMIN.'/booking/additional_stop')}}" class="nav-link">
                            <i class="fa fa-th"></i>
                            <span class="title text-capitalize">Additional Stop</span>
                            <span class="badge badge-danger">{{ $additional_stop_list_count ?? 0 }}</span>
                            <span class="{{ $additional_stop_list_selected ?? '' }}"></span>
                        </a>
                    </li>
                    <li class="nav-item @if($segment_2 == 'booking' && $segment_3 == 'completed') active <?php $completed_list_selected = 'selected'; ?> @else @endif">
                        <a href="{{url(ADMIN.'/booking/completed')}}" class="nav-link">
                            <i class="fa fa-th"></i>
                            <span class="title text-capitalize">Completed</span>
                            <span class="badge badge-danger">{{ $completed_list_count ?? 0 }}</span>
                            <span class="{{ $completed_list_selected ?? '' }}"></span>
                        </a>
                    </li>
                    @endif
                    @if(isset(Auth::user()->id)?in_array(Auth::user()->role_id,[1,2,8]):'')

                    <li class="nav-item start @if($segment_2 == 'booking' && in_array($segment_3,['not_invoice','invoiced'])) active open <?php $booking_invoice_active_open = 'open'; ?> @else @endif">
                        <a href="javascript:;" class="nav-link nav-toggle">
                            <i class="fa fa-list-ol"></i>
                            <span class="title text-capitalize">Invoice</span>
                            <span class="arrow {{ $booking_invoice_active_open ?? '' }}"></span>
                            <span class="selected"></span>
                        </a>
                        <ul class="sub-menu">
                            <li class="nav-item start @if($segment_3 == 'not_invoice') active <?php $not_invoice_list_selected = 'selected'; ?> @else @endif">
                                <a href="{{url(ADMIN.'/booking/not_invoice')}}" class="nav-link nav-toggle">
                                    <i class="icon-list"></i>
                                    <span class="title text-capitalize">Not Invoice</span>
                                    <span class="badge badge-danger">{{ $not_invoice_list_count ?? 0 }}</span>
                                    <span class="{{ $not_invoice_list_selected ?? '' }}"></span>
                                </a>
                            </li>
                            <li class="nav-item start @if($segment_3 == 'invoiced') active <?php $invoiced_list_selected = 'selected'; ?> @else @endif">
                                <a href="{{url(ADMIN.'/booking/invoiced')}}" class="nav-link nav-toggle">
                                    <i class="icon-list"></i>
                                    <span class="title text-capitalize">Invoiced</span>
                                    <span class="badge badge-danger">{{ $invoiced_list_count ?? 0 }}</span>
                                    <span class="{{ $invoiced_list_selected ?? '' }}"></span>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <?php /* ?>
                    <li class="nav-item @if($segment_2 == 'booking' && $segment_3 == 'not_invoice') active <?php $not_invoice_list_selected = 'selected'; ?> @else @endif">
                        <a href="{{url(ADMIN.'/booking/not_invoice')}}" class="nav-link">
                            <i class="fa fa-th"></i>
                            <span class="title text-capitalize">Not Invoice</span>
                            <span class="badge badge-danger">{{ $not_invoice_list_count ?? 0 }}</span>
                            <span class="{{ $not_invoice_list_selected ?? '' }}"></span>
                        </a>
                    </li>
                    <li class="nav-item @if($segment_2 == 'booking' && $segment_3 == 'invoiced') active <?php $invoiced_list_selected = 'selected'; ?> @else @endif">
                        <a href="{{url(ADMIN.'/booking/invoiced')}}" class="nav-link">
                            <i class="fa fa-th"></i>
                            <span class="title text-capitalize">Invoiced</span>
                            <span class="badge badge-danger">{{ $invoiced_list_count ?? 0 }}</span>
                            <span class="{{ $invoiced_list_selected ?? '' }}"></span>
                        </a>
                    </li>
                    <?php */ ?>

                    <li class="nav-item start @if($segment_2 == 'booking' && in_array($segment_3,['payment_pending','payment_confirmed'])) active open <?php $booking_payment_active_open = 'open'; ?> @else @endif">
                        <a href="javascript:;" class="nav-link nav-toggle">
                            <i class="fa fa-list-ol"></i>
                            <span class="title text-capitalize">Payment</span>
                            <span class="arrow {{ $booking_payment_active_open ?? '' }}"></span>
                            <span class="selected"></span>
                        </a>
                        <ul class="sub-menu">
                            <li class="nav-item start @if($segment_3 == 'payment_pending') active <?php $payment_pending_list_selected = 'selected'; ?> @else @endif">
                                <a href="{{url(ADMIN.'/booking/payment_pending')}}" class="nav-link nav-toggle">
                                    <i class="icon-list"></i>
                                    <span class="title text-capitalize">Pending</span>
                                    <span class="badge badge-danger">{{ $payment_pending_list_count ?? 0 }}</span>
                                    <span class="{{ $payment_pending_list_selected ?? '' }}"></span>
                                </a>
                            </li>
                            <li class="nav-item start @if($segment_3 == 'payment_confirmed') active <?php $payment_confirmed_list_selected = 'selected'; ?> @else @endif">
                                <a href="{{url(ADMIN.'/booking/payment_confirmed')}}" class="nav-link nav-toggle">
                                    <i class="icon-list"></i>
                                    <span class="title text-capitalize">Confirmed</span>
                                    <span class="badge badge-danger">{{ $payment_paid_list_count ?? 0 }}</span>
                                    <span class="{{ $payment_confirmed_list_selected ?? '' }}"></span>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <?php /* ?>
                    <li class="nav-item @if($segment_2 == 'booking' && $segment_3 == 'payment_pending') active <?php $payment_pending_list_selected = 'selected'; ?> @else @endif">
                        <a href="{{url(ADMIN.'/booking/payment_pending')}}" class="nav-link">
                            <i class="fa fa-money"></i>
                            <span class="title text-capitalize">Payment Pending</span>
                            <span class="badge badge-danger">{{ $payment_pending_list_count ?? 0 }}</span>
                            <span class="{{ $payment_pending_list_selected ?? '' }}"></span>
                        </a>
                    </li>
                    <li class="nav-item @if($segment_2 == 'booking' && $segment_3 == 'payment_confirmed') active <?php $payment_confirmed_list_selected = 'selected'; ?> @else @endif">
                        <a href="{{url(ADMIN.'/booking/payment_confirmed')}}" class="nav-link">
                            <i class="fa fa-money"></i>
                            <span class="title text-capitalize" style="font-size: 12px;">Payment Confirmed</span>
                            <span class="badge badge-danger">{{ $payment_paid_list_count ?? 0 }}</span>
                            <span class="{{ $payment_confirmed_list_selected ?? '' }}"></span>
                        </a>
                    </li>
                    <?php */ ?>
                    @endif
                </ul>
            </li>

            @if(isset(Auth::user()->id)?in_array(Auth::user()->role_id,[1,2,8]):'')
            <li class="nav-item start @if($segment_2 == 'account') active open @else @endif">
                <a href="{{url(ADMIN.'/account')}}" class="nav-link nav-toggle"><i class="fa fa-calculator"></i><span class="title text-capitalize">Account </span>
                    @if($segment_2 == '' || $segment_2 == 'account')
                    <span class="selected"></span>
                    @else
                    @endif
                </a>
            </li>
            @endif

            @if(isset(Auth::user()->id)?in_array(Auth::user()->role_id,[1,2,6]):'')
            <li class="nav-item start @if($segment_2 == 'vendor') active open @else @endif">
                <a href="{{url(ADMIN.'/vendor')}}" class="nav-link nav-toggle"><i class="fa fa-building"></i><span class="title text-capitalize">Partner </span>
                    @if($segment_2 == '' || $segment_2 == 'vendor')
                    <span class="selected"></span>
                    @else
                    @endif
                </a>
            </li>
            <li class="nav-item start @if($segment_2 == 'supplier') active open @else @endif">
                <a href="{{url(ADMIN.'/supplier')}}" class="nav-link nav-toggle"><i class="fa fa-user"></i><span class="title text-capitalize">Supplier </span>
                    @if($segment_2 == '' || $segment_2 == 'supplier')
                    <span class="selected"></span>
                    @else
                    @endif
                </a>
            </li>
            @endif
            @if(isset(Auth::user()->id)?in_array(Auth::user()->role_id,[1,2,5]):'')
            <li class="nav-item start @if($segment_2 == 'driver') active open @else @endif">
                <a href="{{url(ADMIN.'/driver')}}" class="nav-link nav-toggle"><i class="fa fa-user"></i><span class="title text-capitalize">Chauffeur </span>
                    @if($segment_2 == '' || $segment_2 == 'driver')
                    <span class="selected"></span>
                    @else
                    @endif
                </a>
            </li>
            @endif
            @if(isset(Auth::user()->id)?in_array(Auth::user()->role_id,[1,2,6]):'')
            <li class="nav-item start @if($segment_2 == 'body_style_type') active open @else @endif">
                <a href="{{url(ADMIN.'/body_style_type')}}" class="nav-link nav-toggle"><i class="fa fa-bus"></i><span class="title text-capitalize">Vehicle Type </span>
                    @if($segment_2 == '' || $segment_2 == 'body_style_type')
                    <span class="selected"></span>
                    @else
                    @endif
                </a>
            </li>
            <li class="nav-item start @if($segment_2 == 'vehicle_type') active open @else @endif">
                <a href="{{url(ADMIN.'/vehicle_type')}}" class="nav-link nav-toggle"><i class="fa fa-bus"></i><span class="title text-capitalize">Car Model </span>
                    @if($segment_2 == '' || $segment_2 == 'vehicle_type')
                    <span class="selected"></span>
                    @else
                    @endif
                </a>
            </li>
            @endif
            @if(isset(Auth::user()->id)?in_array(Auth::user()->role_id,[1,2,5]):'')
            <li class="nav-item start @if($segment_2 == 'vehicle_info') active open @else @endif">
                <a href="{{url(ADMIN.'/vehicle_info')}}" class="nav-link nav-toggle"><i class="fa fa-bus"></i><span class="title text-capitalize">Vehicle </span>
                    @if($segment_2 == '' || $segment_2 == 'vehicle_info')
                    <span class="selected"></span>
                    @else
                    @endif
                </a>
            </li>
            @endif
            @if(isset(Auth::user()->id)?in_array(Auth::user()->role_id,[1,2,6]):'')
            <li class="nav-item start @if($segment_2 == 'luggage_type') active open @else @endif">
                <a href="{{url(ADMIN.'/luggage_type')}}" class="nav-link nav-toggle"><i class="fa fa-bus"></i><span class="title text-capitalize">Luggage Type </span>
                    @if($segment_2 == '' || $segment_2 == 'luggage_type')
                    <span class="selected"></span>
                    @else
                    @endif
                </a>
            </li>
            <li class="nav-item start @if($segment_2 == 'child_type') active open @else @endif">
                <a href="{{url(ADMIN.'/child_type')}}" class="nav-link nav-toggle"><i class="fa fa-bus"></i><span class="title text-capitalize">Child Type </span>
                    @if($segment_2 == '' || $segment_2 == 'child_type')
                    <span class="selected"></span>
                    @else
                    @endif
                </a>
            </li>
            <li class="nav-item start @if($segment_2 == 'location') active open @else @endif">
                <a href="{{url(ADMIN.'/location')}}" class="nav-link nav-toggle"><i class="fa fa-location-arrow"></i><span class="title text-capitalize">Location </span>
                    @if($segment_2 == '' || $segment_2 == 'location')
                    <span class="selected"></span>
                    @else
                    @endif
                </a>
            </li>
            <li class="nav-item start @if($segment_2 == 'driver_process_status') active open @else @endif">
                <a href="{{url(ADMIN.'/driver_process_status')}}" class="nav-link nav-toggle"><i class="fa fa-bus"></i><span class="title text-capitalize">Chauffeur Process Status </span>
                    @if($segment_2 == '' || $segment_2 == 'driver_process_status')
                    <span class="selected"></span>
                    @else
                    @endif
                </a>
            </li>
            @endif
            @if(isset(Auth::user()->id)?in_array(Auth::user()->role_id,[1,2,6]):'')
            <li class="nav-item start @if(in_array($segment_2,['roles','user'])) active open <?php $users_active_open = 'open'; ?> @else @endif">
                <a href="javascript:;" class="nav-link nav-toggle">
                    <i class="icon-users"></i>
                    <span class="title text-capitalize">Users <span class="badge badge-danger">{{ count($user_count)}}</span></span>
                    <span class="arrow {{ $users_active_open ?? '' }}"></span>
                    <span class="selected"></span>
                </a>
                <ul class="sub-menu">
                    <li class="nav-item start @if($segment_2 == 'roles') active <?php $roles_list_selected = 'selected'; ?> @else @endif">
                        <a href="{{url(ADMIN.'/roles/list')}}" class="nav-link nav-toggle">
                            <i class="fa fa-street-view"></i>
                            <span class="title text-capitalize">Roles</span>
                            <span class="{{ $roles_list_selected ?? '' }}"></span>
                        </a>
                    </li>

                    <li class="nav-item start @if($segment_2 == 'user') active <?php $user_list_selected = 'selected'; ?> @else @endif">
                        <a href="{{url(ADMIN.'/user/list')}}" class="nav-link nav-toggle">
                            <i class="icon-list"></i>
                            <span class="title text-capitalize">List </span><span class="badge badge-danger">{{ count($user_count)}}</span>
                            <span class="{{ $user_list_selected ?? '' }}"></span>
                        </a>
                    </li>
                </ul>
            </li>
            <li class="nav-item start @if(in_array($segment_2,['page_limit','system_info','system_info_file'])) active open <?php $setting_active_open = 'open'; ?> @else @endif">
                <a href="javascript:;" class="nav-link nav-toggle">
                    <i class="fa fa-cogs"></i>
                    <span class="title text-capitalize">Settings</span>
                    <span class="arrow {{ $setting_active_open ?? '' }}"></span>
                    <span class="selected"></span>
                </a>
                <ul class="sub-menu">
                    <li class="nav-item @if($segment_2 == 'page_limit') active <?php $page_limit_list_selected = 'selected'; ?> @else @endif">
                        <a href="{{url(ADMIN.'/page_limit/list')}}" class="nav-link">
                            <i class="fa fa-list-ol"></i>
                            <span class="title text-capitalize">Page Limit</span>
                            <span class="{{ $page_limit_list_selected ?? '' }}"></span>
                        </a>
                    </li>
                    <li class="nav-item @if($segment_2 == 'system_info') active <?php $system_info_list_selected = 'selected'; ?> @else @endif">
                        <a href="{{url(ADMIN.'/system_info/list')}}" class="nav-link">
                            <i class="fa fa-th"></i>
                            <span class="title text-capitalize">System Info </span><span class="badge badge-danger">{{ count($system_info_count)}}</span>
                            <span class="{{ $system_info_list_selected ?? '' }}"></span>
                        </a>
                    </li>
                    <li class="nav-item @if($segment_2 == 'system_info_file') active <?php $system_info_file_list_selected = 'selected'; ?> @else @endif">
                        <a href="{{url(ADMIN.'/system_info_file/list')}}" class="nav-link">
                            <i class="fa fa-th"></i>
                            <span class="title text-capitalize">System File Info </span>
                            <span class="badge badge-danger">{{ count($system_info_file_count)}}</span>
                            <span class="{{ $system_info_file_list_selected ?? '' }}"></span>
                        </a>
                    </li>
                </ul>
            </li>
            @endif
            <li class="nav-item">
                <a href="{{url(ADMIN.'/cache/list')}}" class="nav-link nav-toggle">
                    <i class="fa fa-recycle"></i>
                    <span class="title text-capitalize">Cache Management </span>
                </a>
            </li>
        </ul>
    </div>
</div>
@endif

<script>
</script>
