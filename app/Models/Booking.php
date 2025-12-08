<?php

namespace App\Models;

use App\Libraries\Globallibrary;
use Illuminate\Database\Eloquent\Model;
use DB;
use Auth;
use Carbon\Carbon;

class Booking extends Model
{
    protected $table = 'tbl_booking';

    public function dashboardRiderBookingList($limit, $booking_id, $segment_2, $segment_3, $datas = null)
    {

        $sql = DB::table('tbl_booking as b');
        $sql = $sql->leftJoin('users as up', 'b.partner_id', '=', 'up.id');
        $sql = $sql->leftJoin('tbl_roles as rp', 'b.partner_role_id', '=', 'rp.id');

        $sql = $sql->leftJoin('users as us', 'b.supplier_id', '=', 'us.id');
        $sql = $sql->leftJoin('users as ud', 'b.driver_id', '=', 'ud.id');

        $sql = $sql->leftJoin('tbl_body_style_type as bst', 'b.body_style_type_id', '=', 'bst.id');
        $sql = $sql->leftJoin('tbl_vehicle_type as vt', 'b.vehicle_type_id', '=', 'vt.id');
        $sql = $sql->leftJoin('tbl_vehicle_info as vi', 'b.vehicle_info_id', '=', 'vi.id');

        $sql = $sql->leftJoin('tbl_driver_process_status as dps', 'b.driver_process_status_id', '=', 'dps.id');

        $sql = $sql->leftJoin('tbl_location as pul', 'b.pick_up_location_id', '=', 'pul.id');
        $sql = $sql->leftJoin('tbl_location as dol', 'b.drop_off_location_id', '=', 'dol.id');

        $sql = $sql->leftJoin('users as uc', 'b.confirm_by', '=', 'uc.id');
        $sql = $sql->leftJoin('tbl_roles as rc', 'b.confirm_by_role_id', '=', 'rc.id');

        $sql = $sql->leftJoin('users as ups', 'b.payment_status_updated_by', '=', 'ups.id');
        $sql = $sql->leftJoin('tbl_roles as rps', 'b.payment_status_updated_by_role_id', '=', 'rps.id');
        $sql = $sql->where('b.id', $booking_id);
        $sql = $sql->where('b.confirm_status', 'Yes');
        if (in_array(Auth::user()->role_id, [1, 2, 6])) {
        } elseif (in_array(Auth::user()->role_id, [3])) {
            $sql = $sql->where('b.partner_id', Auth::user()->id);
        } elseif (in_array(Auth::user()->role_id, [4])) {
            $sql = $sql->where('b.driver_id', Auth::user()->id);
        } elseif (in_array(Auth::user()->role_id, [5])) {
            $sql = $sql->where('b.supplier_id', Auth::user()->id);
        } else {
            // $sql = $sql->where('b.driver_id', Auth::user()->id);
        }


        // $sql = $sql->where('b.driver_process_status_id','!=', 8);
        // $sql = $sql->whereDate('b.pick_up_date', Carbon::now());

        // $sql = $sql->where('b.pick_up_date_time', '>=',Carbon::now());
        // $sql = $sql->where('b.pick_up_date_time', '<=', date("Y-m-d H:i:s", strtotime('+24 hours')));
        $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now()->subDays(1));

        $sql = $sql->select(
            'b.id',
            'b.partner_booking_no',
            'b.booking_no',
            'b.confirmation_no',
            'b.invoice_no',
            'b.partner_id',
            'up.name as partner',
            'up.email as partner_email',
            'up.contact_no as partner_contact',
            'up.partner_res_no',
            'b.partner_role_id',
            'rp.title as partner_role',

            'b.body_style_type_id',
            'bst.title as body_style_type',

            'b.vehicle_type_id',
            'vt.title as vehicle_type',

            'b.vehicle_info_id',
            'vi.title as vehicle_name',
            'vi.registration_no',
            // 'vi.vehicle_type_id',

            'b.pick_up_date',
            'b.pick_up_time',
            'b.pick_up_date_time',
            'b.pick_up_location_id',

            'b.arr_flight_no',
            'b.arr_flight_date',
            'b.arr_flight_time',

            'b.additional_stop',
            'b.additional_stop_location_main',
            'pul.location_name as pick_up_location',
            'b.drop_off_location_id',
            'dol.location_name as drop_off_location',

            'b.dep_flight_no',
            'b.dep_flight_date',
            'b.dep_flight_time',

            'b.no_of_passengers',
            'b.luggage_count',
            'b.accessibles',

            'b.driver_process_status_id',
            'dps.title as driver_process_status',
            'b.supplier_charge_amt',
            'b.supplier_tolls_amt',
            'b.supplier_parking_amt',
            'b.admin_charge_amt',
            'b.driver_waiting_charge_amt_title',
            'b.driver_waiting_charge_amt',
            'b.driver_additional_amt_title',
            'b.driver_additional_amt',

            'b.driver_airport_transfer_charge_title',
            'b.driver_airport_transfer_charge',
            'b.driver_disposal_charge_title',
            'b.driver_disposal_charge',
            'b.driver_tolls_charge_title',
            'b.driver_tolls_charge',
            'b.driver_parking_charge_title',
            'b.driver_parking_charge',
            'b.driver_late_night_surcharge_title',
            'b.driver_late_night_surcharge',
            'b.driver_early_morning_surcharge_title',
            'b.driver_early_morning_surcharge',
            'b.driver_other_charge_title',
            'b.driver_other_charge',
            'b.driver_tax_title',
            'b.driver_tax',

            'b.admin_note',
            'b.extra_charge_request',

            'b.c_title',
            'b.c_first_name',
            'b.c_last_name',
            'b.c_display_name',
            'b.dialing_code_id',
            'b.dialing_code',
            'b.c_mobile',
            'b.c_email',
            'b.other_request',
            'b.email_description',

            'b.supplier_id',
            'us.name as supplier',
            'us.email as supplier_email',
            'b.driver_id',
            'b.vehicle_registration_no',
            'ud.name as driver',
            'ud.email as driver_email',
            'ud.contact_no as driver_phone',
            'b.driver_issues',

            'b.confirm_status',

            'b.confirm_by',
            'b.confirm_by_role_id',
            'b.confirm_date',
            'uc.name as admin_name',
            'uc.email as admin_email',
            'rc.title as admin_role',

            'b.payment_status',
            'ups.name as p_u_admin_name',
            'rps.title as p_u_admin_role',

            'b.payment_status_updated_date',
            'b.payment_invoice_status',
            'b.requested_date'
        );
        $sql = $sql->orderBy('b.pick_up_date_time', 'asc');
        $sql = $sql->orderBy('b.pick_up_time', 'asc');
        $sql = $sql->paginate($limit);
        return $sql;
    }

    public function dashboardBookingList($limit, $booking_id, $segment_2, $segment_3, $datas = null)
    {

        $sql = DB::table('tbl_booking as b');
        $sql = $sql->leftJoin('users as up', 'b.partner_id', '=', 'up.id');
        $sql = $sql->leftJoin('tbl_roles as rp', 'b.partner_role_id', '=', 'rp.id');

        $sql = $sql->leftJoin('users as us', 'b.supplier_id', '=', 'us.id');
        $sql = $sql->leftJoin('users as ud', 'b.driver_id', '=', 'ud.id');

        $sql = $sql->leftJoin('tbl_body_style_type as bst', 'b.body_style_type_id', '=', 'bst.id');
        $sql = $sql->leftJoin('tbl_vehicle_type as vt', 'b.vehicle_type_id', '=', 'vt.id');
        $sql = $sql->leftJoin('tbl_vehicle_info as vi', 'b.vehicle_info_id', '=', 'vi.id');

        $sql = $sql->leftJoin('tbl_driver_process_status as dps', 'b.driver_process_status_id', '=', 'dps.id');

        $sql = $sql->leftJoin('tbl_location as pul', 'b.pick_up_location_id', '=', 'pul.id');
        $sql = $sql->leftJoin('tbl_location as dol', 'b.drop_off_location_id', '=', 'dol.id');

        $sql = $sql->leftJoin('users as uc', 'b.confirm_by', '=', 'uc.id');
        $sql = $sql->leftJoin('tbl_roles as rc', 'b.confirm_by_role_id', '=', 'rc.id');

        $sql = $sql->leftJoin('users as ups', 'b.payment_status_updated_by', '=', 'ups.id');
        $sql = $sql->leftJoin('tbl_roles as rps', 'b.payment_status_updated_by_role_id', '=', 'rps.id');
        $sql = $sql->where('b.id', $booking_id);
        $sql = $sql->where('b.confirm_status', 'Yes');
        if (in_array(Auth::user()->role_id, [1, 2, 6])) {
        } elseif (in_array(Auth::user()->role_id, [3])) {
            $sql = $sql->where('b.partner_id', Auth::user()->id);
        } elseif (in_array(Auth::user()->role_id, [4])) {
            $sql = $sql->where('b.driver_id', Auth::user()->id);
        } elseif (in_array(Auth::user()->role_id, [5])) {
            $sql = $sql->where('b.supplier_id', Auth::user()->id);
        } else {
            // $sql = $sql->where('b.driver_id', Auth::user()->id);
        }

        // $sql = $sql->where('b.driver_process_status_id','!=', 8);
        // $sql = $sql->whereDate('b.pick_up_date', Carbon::now());

        $sql = $sql->where('b.pick_up_date_time', Carbon::now());

        $sql = $sql->select(
            'b.id',
            'b.partner_booking_no',
            'b.booking_no',
            'b.confirmation_no',
            'b.invoice_no',
            'b.partner_id',
            'up.name as partner',
            'up.email as partner_email',
            'up.contact_no as partner_contact',
            'up.partner_res_no',
            'b.partner_role_id',
            'rp.title as partner_role',

            'b.body_style_type_id',
            'bst.title as body_style_type',

            'b.vehicle_type_id',
            'vt.title as vehicle_type',

            'b.vehicle_info_id',
            'vi.title as vehicle_name',
            'vi.registration_no',
            // 'vi.vehicle_type_id',

            'b.pick_up_date',
            'b.pick_up_time',
            'b.pick_up_date_time',
            'b.pick_up_location_id',

            'b.arr_flight_no',
            'b.arr_flight_date',
            'b.arr_flight_time',

            'b.additional_stop',
            'b.additional_stop_location_main',
            'pul.location_name as pick_up_location',
            'b.drop_off_location_id',
            'dol.location_name as drop_off_location',

            'b.dep_flight_no',
            'b.dep_flight_date',
            'b.dep_flight_time',

            'b.no_of_passengers',
            'b.luggage_count',
            'b.accessibles',

            'b.driver_process_status_id',
            'dps.title as driver_process_status',
            'b.supplier_charge_amt',
            'b.supplier_tolls_amt',
            'b.supplier_parking_amt',
            'b.admin_charge_amt',
            'b.driver_waiting_charge_amt_title',
            'b.driver_waiting_charge_amt',
            'b.driver_additional_amt_title',
            'b.driver_additional_amt',

            'b.driver_airport_transfer_charge_title',
            'b.driver_airport_transfer_charge',
            'b.driver_disposal_charge_title',
            'b.driver_disposal_charge',
            'b.driver_tolls_charge_title',
            'b.driver_tolls_charge',
            'b.driver_parking_charge_title',
            'b.driver_parking_charge',
            'b.driver_late_night_surcharge_title',
            'b.driver_late_night_surcharge',
            'b.driver_early_morning_surcharge_title',
            'b.driver_early_morning_surcharge',
            'b.driver_other_charge_title',
            'b.driver_other_charge',
            'b.driver_tax_title',
            'b.driver_tax',

            'b.admin_note',
            'b.extra_charge_request',

            'b.c_title',
            'b.c_first_name',
            'b.c_last_name',
            'b.c_display_name',
            'b.dialing_code_id',
            'b.dialing_code',
            'b.c_mobile',
            'b.c_email',
            'b.other_request',
            'b.email_description',

            'b.supplier_id',
            'us.name as supplier',
            'us.email as supplier_email',
            'b.driver_id',
            'b.vehicle_registration_no',
            'ud.name as driver',
            'ud.email as driver_email',
            'ud.contact_no as driver_phone',
            'b.driver_issues',

            'b.confirm_status',

            'b.confirm_by',
            'b.confirm_by_role_id',
            'b.confirm_date',
            'uc.name as admin_name',
            'uc.email as admin_email',
            'rc.title as admin_role',

            'b.payment_status',
            'ups.name as p_u_admin_name',
            'rps.title as p_u_admin_role',

            'b.payment_status_updated_date',
            'b.payment_invoice_status',
            'b.requested_date'
        );
        $sql = $sql->orderBy('b.pick_up_date_time', 'asc');
        $sql = $sql->orderBy('b.pick_up_time', 'asc');
        $sql = $sql->paginate($limit);
        return $sql;
    }

    public function dashboardBookingListing($limit, $segment_2, $segment_3, $datas = null)
    {

        $sql = DB::table('tbl_booking as b');
        $sql = $sql->leftJoin('users as up', 'b.partner_id', '=', 'up.id');
        $sql = $sql->leftJoin('tbl_roles as rp', 'b.partner_role_id', '=', 'rp.id');

        $sql = $sql->leftJoin('users as us', 'b.supplier_id', '=', 'us.id');
        $sql = $sql->leftJoin('users as ud', 'b.driver_id', '=', 'ud.id');

        $sql = $sql->leftJoin('tbl_body_style_type as bst', 'b.body_style_type_id', '=', 'bst.id');
        $sql = $sql->leftJoin('tbl_vehicle_type as vt', 'b.vehicle_type_id', '=', 'vt.id');
        $sql = $sql->leftJoin('tbl_vehicle_info as vi', 'b.vehicle_info_id', '=', 'vi.id');

        $sql = $sql->leftJoin('tbl_driver_process_status as dps', 'b.driver_process_status_id', '=', 'dps.id');

        $sql = $sql->leftJoin('tbl_location as pul', 'b.pick_up_location_id', '=', 'pul.id');
        $sql = $sql->leftJoin('tbl_location as dol', 'b.drop_off_location_id', '=', 'dol.id');

        $sql = $sql->leftJoin('users as uc', 'b.confirm_by', '=', 'uc.id');
        $sql = $sql->leftJoin('tbl_roles as rc', 'b.confirm_by_role_id', '=', 'rc.id');

        $sql = $sql->leftJoin('users as ups', 'b.payment_status_updated_by', '=', 'ups.id');
        $sql = $sql->leftJoin('tbl_roles as rps', 'b.payment_status_updated_by_role_id', '=', 'rps.id');

        if (in_array(Auth::user()->role_id, [1, 2, 6])) {
        } elseif (in_array(Auth::user()->role_id, [3])) {
            $sql = $sql->where('b.partner_id', Auth::user()->id);
        } elseif (in_array(Auth::user()->role_id, [4])) {
            $sql = $sql->where('b.driver_id', Auth::user()->id);
        } elseif (in_array(Auth::user()->role_id, [5])) {
            $sql = $sql->where('b.supplier_id', Auth::user()->id);
        } else {
            // $sql = $sql->where('b.driver_id', Auth::user()->id);
        }

        $sql = $sql->where('b.pick_up_date', date('Y-m-d'));
        // $sql = $sql->where('b.pick_up_date_time', '<=', date('Y-m-d H:i:s'));

        $sql = $sql->where('b.driver_process_status_id', '!=', 8);
        // $sql = $sql->whereDate('b.pick_up_date', Carbon::now());
        // $sql = $sql->where('b.pick_up_date_time', Carbon::now());
        // $sql = $sql->where('b.pick_up_date_time', '>', date('Y-m-d H:i:s'));
        // $sql = $sql->where('b.pick_up_date_time', '<=', date('Y-m-d').'11:59:00');

        $sql = $sql->select(
            'b.id',
            'b.partner_booking_no',
            'b.booking_no',
            'b.confirmation_no',
            'b.invoice_no',
            'b.partner_id',
            'up.name as partner',
            'up.email as partner_email',
            'up.contact_no as partner_contact',
            'up.partner_res_no',
            'b.partner_role_id',
            'rp.title as partner_role',

            'b.body_style_type_id',
            'bst.title as body_style_type',

            'b.vehicle_type_id',
            'vt.title as vehicle_type',

            'b.vehicle_info_id',
            'vi.title as vehicle_name',
            'vi.registration_no',
            // 'vi.vehicle_type_id',

            'b.pick_up_date',
            'b.pick_up_time',
            'b.pick_up_date_time',
            'b.pick_up_location_id',

            'b.arr_flight_no',
            'b.arr_flight_date',
            'b.arr_flight_time',

            'b.additional_stop',
            'b.additional_stop_location_main',
            'pul.location_name as pick_up_location',
            'b.drop_off_location_id',
            'dol.location_name as drop_off_location',

            'b.dep_flight_no',
            'b.dep_flight_date',
            'b.dep_flight_time',

            'b.no_of_passengers',
            'b.luggage_count',
            'b.accessibles',

            'b.driver_process_status_id',
            'dps.title as driver_process_status',
            'b.supplier_charge_amt',
            'b.supplier_tolls_amt',
            'b.supplier_parking_amt',
            'b.admin_charge_amt',
            'b.driver_waiting_charge_amt_title',
            'b.driver_waiting_charge_amt',
            'b.driver_additional_amt_title',
            'b.driver_additional_amt',

            'b.driver_airport_transfer_charge_title',
            'b.driver_airport_transfer_charge',
            'b.driver_disposal_charge_title',
            'b.driver_disposal_charge',
            'b.driver_tolls_charge_title',
            'b.driver_tolls_charge',
            'b.driver_parking_charge_title',
            'b.driver_parking_charge',
            'b.driver_late_night_surcharge_title',
            'b.driver_late_night_surcharge',
            'b.driver_early_morning_surcharge_title',
            'b.driver_early_morning_surcharge',
            'b.driver_other_charge_title',
            'b.driver_other_charge',
            'b.driver_tax_title',
            'b.driver_tax',

            'b.admin_note',
            'b.extra_charge_request',

            'b.c_title',
            'b.c_first_name',
            'b.c_last_name',
            'b.c_display_name',
            'b.dialing_code_id',
            'b.dialing_code',
            'b.c_mobile',
            'b.c_email',
            'b.other_request',
            'b.email_description',

            'b.supplier_id',
            'us.name as supplier',
            'us.email as supplier_email',
            'b.driver_id',
            'b.vehicle_registration_no',
            'ud.name as driver',
            'ud.email as driver_email',
            'ud.contact_no as driver_phone',
            'b.driver_issues',

            'b.confirm_status',

            'b.confirm_by',
            'b.confirm_by_role_id',
            'b.confirm_date',
            'uc.name as admin_name',
            'uc.email as admin_email',
            'rc.title as admin_role',

            'b.payment_status',
            'ups.name as p_u_admin_name',
            'rps.title as p_u_admin_role',

            'b.payment_status_updated_date',
            'b.payment_invoice_status',
            'b.requested_date'
        );
        $sql = $sql->orderBy('b.pick_up_date_time', 'asc');
        $sql = $sql->orderBy('b.pick_up_time', 'asc');
        $sql = $sql->paginate($limit);
        return $sql;
    }

    public function dashboardBookingTomorrowListing($limit, $segment_2, $segment_3, $datas = null)
    {

        $sql = DB::table('tbl_booking as b');
        $sql = $sql->leftJoin('users as up', 'b.partner_id', '=', 'up.id');
        $sql = $sql->leftJoin('tbl_roles as rp', 'b.partner_role_id', '=', 'rp.id');

        $sql = $sql->leftJoin('users as us', 'b.supplier_id', '=', 'us.id');
        $sql = $sql->leftJoin('users as ud', 'b.driver_id', '=', 'ud.id');

        $sql = $sql->leftJoin('tbl_body_style_type as bst', 'b.body_style_type_id', '=', 'bst.id');
        $sql = $sql->leftJoin('tbl_vehicle_type as vt', 'b.vehicle_type_id', '=', 'vt.id');
        $sql = $sql->leftJoin('tbl_vehicle_info as vi', 'b.vehicle_info_id', '=', 'vi.id');

        $sql = $sql->leftJoin('tbl_driver_process_status as dps', 'b.driver_process_status_id', '=', 'dps.id');

        $sql = $sql->leftJoin('tbl_location as pul', 'b.pick_up_location_id', '=', 'pul.id');
        $sql = $sql->leftJoin('tbl_location as dol', 'b.drop_off_location_id', '=', 'dol.id');

        $sql = $sql->leftJoin('users as uc', 'b.confirm_by', '=', 'uc.id');
        $sql = $sql->leftJoin('tbl_roles as rc', 'b.confirm_by_role_id', '=', 'rc.id');

        $sql = $sql->leftJoin('users as ups', 'b.payment_status_updated_by', '=', 'ups.id');
        $sql = $sql->leftJoin('tbl_roles as rps', 'b.payment_status_updated_by_role_id', '=', 'rps.id');

        if (in_array(Auth::user()->role_id, [1, 2, 6])) {
        } elseif (in_array(Auth::user()->role_id, [3])) {
            $sql = $sql->where('b.partner_id', Auth::user()->id);
        } elseif (in_array(Auth::user()->role_id, [4])) {
            $sql = $sql->where('b.driver_id', Auth::user()->id);
        } elseif (in_array(Auth::user()->role_id, [5])) {
            $sql = $sql->where('b.supplier_id', Auth::user()->id);
        } else {
            // $sql = $sql->where('b.driver_id', Auth::user()->id);
        }

        $sql = $sql->where('b.driver_process_status_id', '!=', 8);
        $sql = $sql->where('b.pick_up_date', '>', date('Y-m-d'));
        // $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now()->subDays(-1));
        // $sql = $sql->where('b.pick_up_date_time', '>', Carbon::now());

        $sql = $sql->select(
            'b.id',
            'b.partner_booking_no',
            'b.booking_no',
            'b.confirmation_no',
            'b.invoice_no',

            'b.partner_id',
            'up.name as partner',
            'up.email as partner_email',
            'up.contact_no as partner_contact',
            'up.partner_res_no',
            'b.partner_role_id',
            'rp.title as partner_role',

            'b.body_style_type_id',
            'bst.title as body_style_type',

            'b.vehicle_type_id',
            'vt.title as vehicle_type',

            'b.vehicle_info_id',
            'vi.title as vehicle_name',
            'vi.registration_no',
            // 'vi.vehicle_type_id',

            'b.pick_up_date',
            'b.pick_up_time',
            'b.pick_up_date_time',
            'b.pick_up_location_id',

            'b.arr_flight_no',
            'b.arr_flight_date',
            'b.arr_flight_time',

            'b.additional_stop',
            'b.additional_stop_location_main',
            'pul.location_name as pick_up_location',
            'b.drop_off_location_id',
            'dol.location_name as drop_off_location',

            'b.dep_flight_no',
            'b.dep_flight_date',
            'b.dep_flight_time',

            'b.no_of_passengers',
            'b.luggage_count',
            'b.accessibles',

            'b.driver_process_status_id',
            'dps.title as driver_process_status',
            'b.supplier_charge_amt',
            'b.supplier_tolls_amt',
            'b.supplier_parking_amt',
            'b.admin_charge_amt',
            'b.driver_waiting_charge_amt_title',
            'b.driver_waiting_charge_amt',
            'b.driver_additional_amt_title',
            'b.driver_additional_amt',

            'b.driver_airport_transfer_charge_title',
            'b.driver_airport_transfer_charge',
            'b.driver_disposal_charge_title',
            'b.driver_disposal_charge',
            'b.driver_tolls_charge_title',
            'b.driver_tolls_charge',
            'b.driver_parking_charge_title',
            'b.driver_parking_charge',
            'b.driver_late_night_surcharge_title',
            'b.driver_late_night_surcharge',
            'b.driver_early_morning_surcharge_title',
            'b.driver_early_morning_surcharge',
            'b.driver_other_charge_title',
            'b.driver_other_charge',
            'b.driver_tax_title',
            'b.driver_tax',

            'b.admin_note',
            'b.extra_charge_request',

            'b.c_title',
            'b.c_first_name',
            'b.c_last_name',
            'b.c_display_name',
            'b.dialing_code_id',
            'b.dialing_code',
            'b.c_mobile',
            'b.c_email',
            'b.other_request',
            'b.email_description',

            'b.supplier_id',
            'us.name as supplier',
            'us.email as supplier_email',
            'b.driver_id',
            'b.vehicle_registration_no',
            'ud.name as driver',
            'ud.email as driver_email',
            'ud.contact_no as driver_phone',
            'b.driver_issues',

            'b.confirm_status',

            'b.confirm_by',
            'b.confirm_by_role_id',
            'b.confirm_date',
            'uc.name as admin_name',
            'uc.email as admin_email',
            'rc.title as admin_role',

            'b.payment_status',
            'ups.name as p_u_admin_name',
            'rps.title as p_u_admin_role',

            'b.payment_status_updated_date',
            'b.payment_invoice_status',
            'b.requested_date'
        );
        $sql = $sql->orderBy('b.pick_up_date_time', 'asc');
        $sql = $sql->orderBy('b.pick_up_time', 'asc');
        $sql = $sql->paginate($limit);
        return $sql;
    }



    public function bookingListingToday($limit, $segment_2, $segment_3, $datas = null)
    {

        $sql = DB::table('tbl_booking as b');
        $sql = $sql->leftJoin('users as up', 'b.partner_id', '=', 'up.id');
        // $sql = $sql->leftJoin('tbl_roles as rp', 'b.partner_role_id', '=', 'rp.id');

        $sql = $sql->leftJoin('users as us', 'b.supplier_id', '=', 'us.id');
        $sql = $sql->leftJoin('users as ud', 'b.driver_id', '=', 'ud.id');

        // $sql = $sql->leftJoin('tbl_body_style_type as bst', 'b.body_style_type_id', '=', 'bst.id');
        // $sql = $sql->leftJoin('tbl_vehicle_type as vt', 'b.vehicle_type_id', '=', 'vt.id');
        // $sql = $sql->leftJoin('tbl_vehicle_info as vi', 'b.vehicle_info_id', '=', 'vi.id');

        $sql = $sql->leftJoin('tbl_driver_process_status as dps', 'b.driver_process_status_id', '=', 'dps.id');

        $sql = $sql->leftJoin('tbl_location as pul', 'b.pick_up_location_id', '=', 'pul.id');
        $sql = $sql->leftJoin('tbl_location as dol', 'b.drop_off_location_id', '=', 'dol.id');

        $sql = $sql->leftJoin('users as uc', 'b.confirm_by', '=', 'uc.id');
        // $sql = $sql->leftJoin('tbl_roles as rc', 'b.confirm_by_role_id', '=', 'rc.id');

        // $sql = $sql->leftJoin('users as ups', 'b.payment_status_updated_by', '=', 'ups.id');
        // $sql = $sql->leftJoin('tbl_roles as rps', 'b.payment_status_updated_by_role_id', '=', 'rps.id');

        if (in_array(Auth::user()->role_id, [1, 2, 6])) {
        } elseif (in_array(Auth::user()->role_id, [3])) {
            $sql = $sql->where('b.partner_id', Auth::user()->id);
        } elseif (in_array(Auth::user()->role_id, [4])) {
            $sql = $sql->where('b.driver_id', Auth::user()->id);
        } elseif (in_array(Auth::user()->role_id, [5])) {
            $sql = $sql->where('b.supplier_id', Auth::user()->id);
        } else {
            // $sql = $sql->where('b.driver_id', Auth::user()->id);
        }



        if (isset($datas['key_name']) && !is_null($datas['key_name']) && $datas['key_name'] != '') {
            $sql = $sql->where('b.c_first_name', 'like', '%' . $datas['key_name'] . '%');
            $sql = $sql->orWhere('b.c_last_name', 'like', '%' . $datas['key_name'] . '%');
            $sql = $sql->orWhere('b.c_display_name', 'like', '%' . $datas['key_name'] . '%');
            $sql = $sql->orWhere('b.c_mobile', 'like', '%' . $datas['key_name'] . '%');
            $sql = $sql->orWhere('b.c_email', 'like', '%' . $datas['key_name'] . '%');
        }

        if (isset($datas['book_date']) && $datas['book_date'] == 'custom') {
            if (isset($datas['book_date_from']) && $datas['book_date_from'] != null && $datas['book_date_from'] != '' && isset($datas['book_date_to']) && $datas['book_date_to'] != null && $datas['book_date_to'] != '') {
                $sql = $sql->whereBetween('b.pick_up_date', [$datas['book_date_from'], $datas['book_date_to']]);
            } elseif (isset($datas['book_date_from']) && $datas['book_date_from'] != null && $datas['book_date_from'] != '' && isset($datas['book_date_to']) && $datas['book_date_to'] == '') {
                $sql = $sql->whereBetween('b.pick_up_date', [$datas['book_date_from'], $datas['book_date_from']]);
            } elseif (isset($datas['book_date_from']) && $datas['book_date_from'] == '' && isset($datas['book_date_to']) && $datas['book_date_to'] != null && $datas['book_date_to'] != '') {
                $sql = $sql->whereBetween('b.pick_up_date', [$datas['book_date_to'], $datas['book_date_to']]);
            } elseif (isset($datas['book_date_from']) && $datas['book_date_from'] == '' && isset($datas['book_date_to']) && $datas['book_date_to'] == '') {
                $sql = $sql->whereBetween('b.pick_up_date', [date('Y-m-d'), date('Y-m-d')]);
            } else {
                $sql = $sql->whereBetween('b.pick_up_date', [date('Y-m-d'), date('Y-m-d')]);
            }
        } elseif (isset($datas['book_date']) && $datas['book_date'] != 'custom' && $datas['book_date'] != '' && $datas['book_date'] != null && $datas['book_date'] == 0) {
            $sql = $sql->whereDate('b.pick_up_date', Carbon::now()->subDays($datas['book_date']));
        } elseif (isset($datas['book_date']) && $datas['book_date'] != 'custom' && $datas['book_date'] != '' && $datas['book_date'] != null && $datas['book_date'] == -1) {
            $sql = $sql->whereDate('b.pick_up_date', Carbon::now()->subDays($datas['book_date']));
        } elseif (isset($datas['book_date']) && $datas['book_date'] != 'custom' && $datas['book_date'] != '' && $datas['book_date'] != null && $datas['book_date'] == -14) {
            $sql = $sql->whereBetween('b.pick_up_date', [Carbon::now()->subDays(-7), Carbon::now()->subDays($datas['book_date'])]);
        } elseif (isset($datas['book_date']) && $datas['book_date'] != 'custom' && $datas['book_date'] != '' && $datas['book_date'] != null && $datas['book_date'] < -1 && $datas['book_date'] <> -14) {
            $sql = $sql->whereBetween('b.pick_up_date', [date('Y-m-d'), Carbon::now()->subDays($datas['book_date'])]);
        } else {
            // $sql = $sql->whereDate('b.pick_up_date', '>=', Carbon::now()->subDays(0));
            // $sql = $sql->whereDate('b.pick_up_date', Carbon::now());
            // $sql = $sql->whereDate('b.pick_up_date', '>=', Carbon::now()->subDays(-30));
            // $sql = $sql->whereBetween('b.pick_up_date', [Carbon::now(), Carbon::now()->subDays(-30)]);
        }

        // if (isset($datas['book_date']) && $datas['book_date'] != null) {
        //     $sql = $sql->whereDate('b.pick_up_date', '>=', Carbon::now()->subDays($datas['book_date']));
        // }
        // else{
        //     $sql = $sql->whereDate('b.pick_up_date', '>=', Carbon::now()->subDays(0));
        // }

        if (isset($datas['partner_id']) && !is_null($datas['partner_id']) && $datas['partner_id'] != '') {
            $sql = $sql->where('b.partner_id', $datas['partner_id']);
        }

        if (isset($datas['driver_id']) && !is_null($datas['driver_id']) && $datas['driver_id'] != '') {
            $sql = $sql->where('b.driver_id', $datas['driver_id']);
        }

        if (isset($datas['supplier_id']) && !is_null($datas['supplier_id']) && $datas['supplier_id'] != '') {
            $sql = $sql->where('b.supplier_id', $datas['supplier_id']);
        }

        if (isset($datas['driver_process_status_id']) && !is_null($datas['driver_process_status_id']) && $datas['driver_process_status_id'] != '') {
            $sql = $sql->where('b.driver_process_status_id', $datas['driver_process_status_id']);
        }

        if (isset($datas['confirm_status']) && !is_null($datas['confirm_status']) && $datas['confirm_status'] != '') {
            $sql = $sql->where('b.confirm_status', $datas['confirm_status']);
        }

        if (isset($datas['payment_invoice_status']) && !is_null($datas['payment_invoice_status']) && $datas['payment_invoice_status'] != '') {
            $sql = $sql->where('b.payment_invoice_status', $datas['payment_invoice_status']);
        }
        if (isset($datas['payment_status']) && !is_null($datas['payment_status']) && $datas['payment_status'] != '') {
            $sql = $sql->where('b.payment_status', $datas['payment_status']);
        }

        if ($segment_3 == 'list') {
            // $sql = $sql->whereBetween('b.pick_up_date', [Carbon::now()->subDays(7), Carbon::now()->subDays(-7)]);
            // $sql = $sql->whereDate('b.pick_up_date', '>=', Carbon::now()->subDays(0));
            // $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now());
            $sql = $sql->where('b.driver_process_status_id', '!=', 8);
            $sql = $sql->where('b.confirm_status', '!=', 'No');
            $sql = $sql->where('b.confirm_status', '!=', 'Cancel');
            $sql = $sql->whereDate('b.pick_up_date', '>=', date('Y-m-d'));
        }

        if ($segment_3 == 'pending') {
            $sql = $sql->where('b.confirm_status', 'No');
            $sql = $sql->where('b.driver_process_status_id', 1);
            $sql = $sql->where('b.payment_status', 0);
            // $sql = $sql->whereDate('b.pick_up_date', '>=', Carbon::now()->subDays(0));
            $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now());
        }
        if ($segment_3 == 'expired') {
            $sql = $sql->where('b.confirm_status', 'No');
            // $sql = $sql->where('b.supplier_id',null);
            // $sql = $sql->where('b.driver_id',null);
            // $sql = $sql->where('b.driver_process_status_id','<', 2);
            // $sql = $sql->where('b.payment_status',0);
            // $sql = $sql->where('b.pick_up_date', '<=',Carbon::now());
            $sql = $sql->where('b.pick_up_date_time', '<', Carbon::now());
            // $sql = $sql->where('b.pick_up_date_time', '<', Carbon::now()->subHours(24)));
        }
        if ($segment_3 == 'expired_confirmed') {
            // $sql = $sql->whereIn('b.confirm_status',['No','Yes']);
            $sql = $sql->where('b.confirm_status', 'Yes');
            // $sql = $sql->where('b.supplier_id',null);
            // $sql = $sql->where('b.driver_id',null);
            $sql = $sql->where('b.driver_process_status_id', '!=', 8);
            // $sql = $sql->where('b.payment_status',0);
            // $sql = $sql->where('b.pick_up_date', '<=',Carbon::now());
            // $sql = $sql->where('b.pick_up_date_time', '<', Carbon::now());
            // $sql = $sql->where('b.pick_up_date_time', '<', Carbon::now()->subHours(24));
            $sql = $sql->where('b.pick_up_date_time', '<', Carbon::now()->subDays(1));
        }

        if ($segment_3 == 'confirm') {
            $sql = $sql->where('b.confirm_status', 'Yes');
            $sql = $sql->where('b.payment_invoice_status', 0);
            $sql = $sql->where('b.payment_status', 0);
            $sql = $sql->where('b.driver_process_status_id', '!=', 8);
            // $sql = $sql->whereDate('b.pick_up_date', '>=', date('Y-m-d'));
            $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now()->subDays(1));
            // $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now());
        }
        if ($segment_3 == 'cancel') {
            $sql = $sql->where('b.confirm_status', 'Cancel');
            $sql = $sql->where('b.driver_process_status_id', 1);
            $sql = $sql->where('b.payment_status', 0);
            // $sql = $sql->whereDate('b.pick_up_date', '>=', Carbon::now()->subDays(0));
            // $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now());
            $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now()->subDays(1));
        }
        if ($segment_3 == 'supplier_assigned') {
            $sql = $sql->where('b.supplier_id', '!=', null);
            // $sql = $sql->where('b.driver_id',null);
            $sql = $sql->where('b.driver_process_status_id', '!=', 8);
            $sql = $sql->where('b.payment_status', 0);
            // $sql = $sql->whereDate('b.pick_up_date', '>=', date('Y-m-d'));
            $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now()->subDays(1));
            // $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now());
        }
        if ($segment_3 == 'supplier_unassigned') {
            $sql = $sql->where('b.confirm_status', 'Yes');
            $sql = $sql->where('b.supplier_id', null);
            $sql = $sql->where('b.driver_process_status_id', '!=', 8);
            $sql = $sql->where('b.payment_status', 0);
            // $sql = $sql->whereDate('b.pick_up_date', '>=', date('Y-m-d'));
            $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now()->subDays(1));
            // $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now());
        }
        if ($segment_3 == 'driver_assigned') {
            $sql = $sql->where('b.supplier_id', '!=', null);
            $sql = $sql->where('b.driver_id', '!=', null);
            $sql = $sql->where('b.driver_process_status_id', '!=', 8);
            $sql = $sql->where('b.payment_status', 0);
            $sql = $sql->whereDate('b.pick_up_date', date('Y-m-d'));
            // $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now()->subDays(1));
            // $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now());
        }
        if ($segment_3 == 'driver_unassigned') {
            $sql = $sql->where('b.confirm_status', 'Yes');
            $sql = $sql->where('b.supplier_id', '!=', null);
            $sql = $sql->where('b.driver_id', null);
            $sql = $sql->where('b.driver_process_status_id', '!=', 8);
            $sql = $sql->where('b.payment_status', 0);
            // $sql = $sql->whereDate('b.pick_up_date', '>=', date('Y-m-d'));
            $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now()->subDays(1));
            // $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now());
        }

        if ($segment_3 == 'driver_dispatch') {
            $sql = $sql->where('b.confirm_status', 'Yes');
            $sql = $sql->where('b.driver_process_status_id', 2);
            $sql = $sql->where('b.payment_status', 0);
            // $sql = $sql->whereDate('b.pick_up_date', '>=', date('Y-m-d'));
            $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now()->subDays(1));
            // $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now());
        }

        if ($segment_3 == 'on_the_way') {
            $sql = $sql->where('b.confirm_status', 'Yes');
            $sql = $sql->where('b.driver_process_status_id', 3);
            $sql = $sql->where('b.payment_status', 0);
            // $sql = $sql->whereDate('b.pick_up_date', '>=', date('Y-m-d'));
            $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now()->subDays(1));
            // $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now());
        }

        if ($segment_3 == 'on_location') {
            $sql = $sql->where('b.confirm_status', 'Yes');
            $sql = $sql->where('b.driver_process_status_id', 4);
            $sql = $sql->where('b.payment_status', 0);
            // $sql = $sql->whereDate('b.pick_up_date', '>=', date('Y-m-d'));
            $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now()->subDays(1));
            // $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now());
        }

        if ($segment_3 == 'meet') {
            $sql = $sql->where('b.confirm_status', 'Yes');
            $sql = $sql->where('b.driver_process_status_id', 5);
            $sql = $sql->where('b.payment_status', 0);
            // $sql = $sql->whereDate('b.pick_up_date', '>=', date('Y-m-d'));
            $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now()->subDays(1));
            // $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now());
        }

        if ($segment_3 == 'on_boarding') {
            $sql = $sql->where('b.confirm_status', 'Yes');
            $sql = $sql->where('b.driver_process_status_id', 6);
            $sql = $sql->where('b.payment_status', 0);
            // $sql = $sql->whereDate('b.pick_up_date', '>=', date('Y-m-d'));
            $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now()->subDays(1));
            // $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now());
        }

        if ($segment_3 == 'additional_stop') {
            // $sql = $sql->where('b.additional_stop','Yes');
            $sql = $sql->where('b.confirm_status', 'Yes');
            $sql = $sql->where('b.driver_process_status_id', 7);
            $sql = $sql->where('b.payment_status', 0);
            // $sql = $sql->whereDate('b.pick_up_date', '>=', date('Y-m-d'));
            $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now()->subDays(1));
            // $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now());
        }

        if ($segment_3 == 'completed') {
            $sql = $sql->where('b.confirm_status', 'Yes');
            $sql = $sql->where('b.driver_process_status_id', 8);
            // $sql = $sql->where('b.payment_invoice_status',0);
            // $sql = $sql->where('b.payment_status',0);
        }
        if ($segment_3 == 'not_invoice') {
            $sql = $sql->where('b.confirm_status', 'Yes');
            $sql = $sql->where('b.driver_process_status_id', 8);
            $sql = $sql->where('b.payment_invoice_status', 0);
            $sql = $sql->where('b.payment_status', 0);
        }
        if ($segment_3 == 'invoiced') {
            $sql = $sql->where('b.confirm_status', 'Yes');
            $sql = $sql->where('b.driver_process_status_id', 8);
            $sql = $sql->where('b.payment_invoice_status', 1);
            $sql = $sql->where('b.payment_status', 0);
        }

        if ($segment_3 == 'extra_charge_request') {
            $sql = $sql->where('b.confirm_status', 'Yes');
            $sql = $sql->where('b.driver_process_status_id', 8);
            $sql = $sql->where('b.extra_charge_request', '!=', '');
            $sql = $sql->where('b.payment_status', 0);
        }

        if ($segment_3 == 'payment_pending') {
            $sql = $sql->where('b.confirm_status', 'Yes');
            $sql = $sql->where('b.driver_process_status_id', 8);
            $sql = $sql->where('b.payment_invoice_status', 1);
            $sql = $sql->where('b.payment_status', 0);
        }

        if ($segment_3 == 'payment_confirmed') {
            $sql = $sql->where('b.confirm_status', 'Yes');
            $sql = $sql->where('b.driver_process_status_id', 8);
            $sql = $sql->where('b.payment_invoice_status', 1);
            $sql = $sql->where('b.payment_status', 1);
        }


        $sql = $sql->select(
            'b.id',
            'b.partner_booking_no',
            // 'b.booking_no',
            // 'b.confirmation_no',
            // 'b.invoice_no',

            'b.partner_id',
            'up.name as partner',
            'up.email as partner_email',
            'up.contact_no as partner_contact',
            // 'up.partner_res_no',
            // 'b.partner_role_id',
            // 'rp.title as partner_role',

            // 'b.body_style_type_id',
            // 'bst.title as body_style_type',

            'b.vehicle_type_id',
            // 'vt.title as vehicle_type',

            // 'b.vehicle_info_id',
            // 'vi.title as vehicle_name',
            // 'vi.registration_no',
            // 'vi.vehicle_type_id',

            'b.pick_up_date',
            'b.pick_up_time',
            'b.pick_up_date_time',
            // 'b.pick_up_location_id',

            // 'b.arr_flight_no',
            // 'b.arr_flight_date',
            // 'b.arr_flight_time',

            'b.additional_stop',
            'b.additional_stop_location_main',
            'pul.location_name as pick_up_location',
            // 'b.drop_off_location_id',
            'dol.location_name as drop_off_location',

            // 'b.dep_flight_no',
            // 'b.dep_flight_date',
            // 'b.dep_flight_time',

            // 'b.no_of_passengers',
            // 'b.luggage_count',
            // 'b.accessibles',

            'b.driver_process_status_id',
            'dps.title as driver_process_status',
            'b.supplier_charge_amt',
            'b.supplier_tolls_amt',
            'b.supplier_parking_amt',
            'b.admin_charge_amt',
            'b.driver_waiting_charge_amt_title',
            'b.driver_waiting_charge_amt',
            'b.driver_additional_amt_title',
            'b.driver_additional_amt',

            'b.driver_airport_transfer_charge_title',
            'b.driver_airport_transfer_charge',
            'b.driver_disposal_charge_title',
            'b.driver_disposal_charge',
            'b.driver_tolls_charge_title',
            'b.driver_tolls_charge',
            'b.driver_parking_charge_title',
            'b.driver_parking_charge',
            'b.driver_late_night_surcharge_title',
            'b.driver_late_night_surcharge',
            'b.driver_early_morning_surcharge_title',
            'b.driver_early_morning_surcharge',
            'b.driver_other_charge_title',
            'b.driver_other_charge',
            'b.driver_tax_title',
            'b.driver_tax',

            'b.admin_note',
            // 'b.extra_charge_request',

            'b.c_title',
            'b.c_first_name',
            'b.c_last_name',
            'b.c_display_name',
            'b.dialing_code_id',
            'b.dialing_code',
            'b.c_mobile',
            'b.c_email',

            'b.other_request',
            // 'b.email_description',

            'b.supplier_id',
            'us.name as supplier',
            // 'us.email as supplier_email',
            'b.driver_id',
            'b.vehicle_registration_no',
            'ud.name as driver',
            // 'ud.email as driver_email',
            // 'ud.contact_no as driver_phone',
            // 'b.driver_issues',

            'b.confirm_status',

            'b.confirm_by',
            // 'b.confirm_by_role_id',
            // 'b.confirm_date',
            'uc.name as admin_name',
            // 'uc.email as admin_email',
            // 'rc.title as admin_role',

            'b.payment_status',
            // 'ups.name as p_u_admin_name',
            // 'rps.title as p_u_admin_role',

            // 'b.payment_status_updated_date',
            'b.payment_invoice_status'

            // 'b.requested_date'
        );
        $sql = $sql->orderBy('b.pick_up_date_time', 'asc');
        $sql = $sql->orderBy('b.pick_up_time', 'asc');
        $sql = $sql->paginate($limit);
        return $sql;
    }
    // end of bookingListingToday

    // start of bookingListing
    public function bookingListing($limit, $segment_2, $segment_3, $datas = null)
    {

        $sql = DB::table('tbl_booking as b');
        $sql = $sql->leftJoin('users as up', 'b.partner_id', '=', 'up.id');
        // $sql = $sql->leftJoin('tbl_roles as rp', 'b.partner_role_id', '=', 'rp.id');

        $sql = $sql->leftJoin('users as us', 'b.supplier_id', '=', 'us.id');
        $sql = $sql->leftJoin('users as ud', 'b.driver_id', '=', 'ud.id');

        // $sql = $sql->leftJoin('tbl_body_style_type as bst', 'b.body_style_type_id', '=', 'bst.id');
        // $sql = $sql->leftJoin('tbl_vehicle_type as vt', 'b.vehicle_type_id', '=', 'vt.id');
        // $sql = $sql->leftJoin('tbl_vehicle_info as vi', 'b.vehicle_info_id', '=', 'vi.id');

        $sql = $sql->leftJoin('tbl_driver_process_status as dps', 'b.driver_process_status_id', '=', 'dps.id');

        $sql = $sql->leftJoin('tbl_location as pul', 'b.pick_up_location_id', '=', 'pul.id');
        $sql = $sql->leftJoin('tbl_location as dol', 'b.drop_off_location_id', '=', 'dol.id');

        $sql = $sql->leftJoin('users as uc', 'b.confirm_by', '=', 'uc.id');
        // $sql = $sql->leftJoin('tbl_roles as rc', 'b.confirm_by_role_id', '=', 'rc.id');

        // $sql = $sql->leftJoin('users as ups', 'b.payment_status_updated_by', '=', 'ups.id');
        // $sql = $sql->leftJoin('tbl_roles as rps', 'b.payment_status_updated_by_role_id', '=', 'rps.id');

        if (in_array(Auth::user()->role_id, [1, 2, 6])) {
        } elseif (in_array(Auth::user()->role_id, [3])) {
            $sql = $sql->where('b.partner_id', Auth::user()->id);
        } elseif (in_array(Auth::user()->role_id, [4])) {
            $sql = $sql->where('b.driver_id', Auth::user()->id);
        } elseif (in_array(Auth::user()->role_id, [5])) {
            $sql = $sql->where('b.supplier_id', Auth::user()->id);
        } else {
            // $sql = $sql->where('b.driver_id', Auth::user()->id);
        }



        if (isset($datas['key_name']) && !is_null($datas['key_name']) && $datas['key_name'] != '') {
            $sql = $sql->where('b.c_first_name', 'like', '%' . $datas['key_name'] . '%');
            $sql = $sql->orWhere('b.c_last_name', 'like', '%' . $datas['key_name'] . '%');
            $sql = $sql->orWhere('b.c_display_name', 'like', '%' . $datas['key_name'] . '%');
            $sql = $sql->orWhere('b.c_mobile', 'like', '%' . $datas['key_name'] . '%');
            $sql = $sql->orWhere('b.c_email', 'like', '%' . $datas['key_name'] . '%');
        }

        if (isset($datas['book_date']) && $datas['book_date'] == 'custom') {
            if (isset($datas['book_date_from']) && $datas['book_date_from'] != null && $datas['book_date_from'] != '' && isset($datas['book_date_to']) && $datas['book_date_to'] != null && $datas['book_date_to'] != '') {
                $sql = $sql->whereBetween('b.pick_up_date', [$datas['book_date_from'], $datas['book_date_to']]);
            } elseif (isset($datas['book_date_from']) && $datas['book_date_from'] != null && $datas['book_date_from'] != '' && isset($datas['book_date_to']) && $datas['book_date_to'] == '') {
                $sql = $sql->whereBetween('b.pick_up_date', [$datas['book_date_from'], $datas['book_date_from']]);
            } elseif (isset($datas['book_date_from']) && $datas['book_date_from'] == '' && isset($datas['book_date_to']) && $datas['book_date_to'] != null && $datas['book_date_to'] != '') {
                $sql = $sql->whereBetween('b.pick_up_date', [$datas['book_date_to'], $datas['book_date_to']]);
            } elseif (isset($datas['book_date_from']) && $datas['book_date_from'] == '' && isset($datas['book_date_to']) && $datas['book_date_to'] == '') {
                $sql = $sql->whereBetween('b.pick_up_date', [date('Y-m-d'), date('Y-m-d')]);
            } else {
                $sql = $sql->whereBetween('b.pick_up_date', [date('Y-m-d'), date('Y-m-d')]);
            }
        } elseif (isset($datas['book_date']) && $datas['book_date'] != 'custom' && $datas['book_date'] != '' && $datas['book_date'] != null && $datas['book_date'] == 0) {
            $sql = $sql->whereDate('b.pick_up_date', Carbon::now()->subDays($datas['book_date']));
        } elseif (isset($datas['book_date']) && $datas['book_date'] != 'custom' && $datas['book_date'] != '' && $datas['book_date'] != null && $datas['book_date'] == -1) {
            $sql = $sql->whereDate('b.pick_up_date', Carbon::now()->subDays($datas['book_date']));
        } elseif (isset($datas['book_date']) && $datas['book_date'] != 'custom' && $datas['book_date'] != '' && $datas['book_date'] != null && $datas['book_date'] == -14) {
            $sql = $sql->whereBetween('b.pick_up_date', [Carbon::now()->subDays(-7), Carbon::now()->subDays($datas['book_date'])]);
        } elseif (isset($datas['book_date']) && $datas['book_date'] != 'custom' && $datas['book_date'] != '' && $datas['book_date'] != null && $datas['book_date'] < -1 && $datas['book_date'] <> -14) {
            $sql = $sql->whereBetween('b.pick_up_date', [date('Y-m-d'), Carbon::now()->subDays($datas['book_date'])]);
        } else {
            // $sql = $sql->whereDate('b.pick_up_date', '>=', Carbon::now()->subDays(0));
            // $sql = $sql->whereDate('b.pick_up_date', Carbon::now());
            // $sql = $sql->whereDate('b.pick_up_date', '>=', Carbon::now()->subDays(-30));
            // $sql = $sql->whereBetween('b.pick_up_date', [Carbon::now(), Carbon::now()->subDays(-30)]);
        }

        // if (isset($datas['book_date']) && $datas['book_date'] != null) {
        //     $sql = $sql->whereDate('b.pick_up_date', '>=', Carbon::now()->subDays($datas['book_date']));
        // }
        // else{
        //     $sql = $sql->whereDate('b.pick_up_date', '>=', Carbon::now()->subDays(0));
        // }

        if (isset($datas['partner_id']) && !is_null($datas['partner_id']) && $datas['partner_id'] != '') {
            $sql = $sql->where('b.partner_id', $datas['partner_id']);
        }

        if (isset($datas['driver_id']) && !is_null($datas['driver_id']) && $datas['driver_id'] != '') {
            $sql = $sql->where('b.driver_id', $datas['driver_id']);
        }

        if (isset($datas['supplier_id']) && !is_null($datas['supplier_id']) && $datas['supplier_id'] != '') {
            $sql = $sql->where('b.supplier_id', $datas['supplier_id']);
        }

        if (isset($datas['driver_process_status_id']) && !is_null($datas['driver_process_status_id']) && $datas['driver_process_status_id'] != '') {
            $sql = $sql->where('b.driver_process_status_id', $datas['driver_process_status_id']);
        }

        if (isset($datas['confirm_status']) && !is_null($datas['confirm_status']) && $datas['confirm_status'] != '') {
            $sql = $sql->where('b.confirm_status', $datas['confirm_status']);
        }

        if (isset($datas['payment_invoice_status']) && !is_null($datas['payment_invoice_status']) && $datas['payment_invoice_status'] != '') {
            $sql = $sql->where('b.payment_invoice_status', $datas['payment_invoice_status']);
        }
        if (isset($datas['payment_status']) && !is_null($datas['payment_status']) && $datas['payment_status'] != '') {
            $sql = $sql->where('b.payment_status', $datas['payment_status']);
        }

        if ($segment_3 == 'list') {
            // $sql = $sql->whereBetween('b.pick_up_date', [Carbon::now()->subDays(7), Carbon::now()->subDays(-7)]);
            // $sql = $sql->whereDate('b.pick_up_date', '>=', Carbon::now()->subDays(0));
            // $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now());
            $sql = $sql->where('b.driver_process_status_id', '!=', 8);
            $sql = $sql->where('b.confirm_status', '!=', 'No');
            $sql = $sql->where('b.confirm_status', '!=', 'Cancel');
            $sql = $sql->whereDate('b.pick_up_date', '>=', date('Y-m-d'));
        }

        if ($segment_3 == 'pending') {
            $sql = $sql->where('b.confirm_status', 'No');
            $sql = $sql->where('b.driver_process_status_id', 1);
            $sql = $sql->where('b.payment_status', 0);
            // $sql = $sql->whereDate('b.pick_up_date', '>=', Carbon::now()->subDays(0));
            $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now());
        }
        if ($segment_3 == 'expired') {
            $sql = $sql->where('b.confirm_status', 'No');
            // $sql = $sql->where('b.supplier_id',null);
            // $sql = $sql->where('b.driver_id',null);
            // $sql = $sql->where('b.driver_process_status_id','<', 2);
            // $sql = $sql->where('b.payment_status',0);
            // $sql = $sql->where('b.pick_up_date', '<=',Carbon::now());
            $sql = $sql->where('b.pick_up_date_time', '<', Carbon::now());
            // $sql = $sql->where('b.pick_up_date_time', '<', Carbon::now()->subHours(24)));
        }
        if ($segment_3 == 'expired_confirmed') {
            // $sql = $sql->whereIn('b.confirm_status',['No','Yes']);
            $sql = $sql->where('b.confirm_status', 'Yes');
            // $sql = $sql->where('b.supplier_id',null);
            // $sql = $sql->where('b.driver_id',null);
            $sql = $sql->where('b.driver_process_status_id', '!=', 8);
            // $sql = $sql->where('b.payment_status',0);
            // $sql = $sql->where('b.pick_up_date', '<=',Carbon::now());
            // $sql = $sql->where('b.pick_up_date_time', '<', Carbon::now());
            // $sql = $sql->where('b.pick_up_date_time', '<', Carbon::now()->subHours(24));
            $sql = $sql->where('b.pick_up_date_time', '<', Carbon::now()->subDays(1));
        }

        if ($segment_3 == 'confirm') {
            $sql = $sql->where('b.confirm_status', 'Yes');
            $sql = $sql->where('b.payment_invoice_status', 0);
            $sql = $sql->where('b.payment_status', 0);
            $sql = $sql->where('b.driver_process_status_id', '!=', 8);
            // $sql = $sql->whereDate('b.pick_up_date', '>=', date('Y-m-d'));
            $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now()->subDays(1));
            // $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now());
        }
        if ($segment_3 == 'cancel') {
            $sql = $sql->where('b.confirm_status', 'Cancel');
            $sql = $sql->where('b.driver_process_status_id', 1);
            $sql = $sql->where('b.payment_status', 0);
            // $sql = $sql->whereDate('b.pick_up_date', '>=', Carbon::now()->subDays(0));
            // $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now());
            $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now()->subDays(1));
        }
        if ($segment_3 == 'supplier_assigned') {
            $sql = $sql->where('b.supplier_id', '!=', null);
            // $sql = $sql->where('b.driver_id',null);
            $sql = $sql->where('b.driver_process_status_id', '!=', 8);
            $sql = $sql->where('b.payment_status', 0);
            // $sql = $sql->whereDate('b.pick_up_date', '>=', date('Y-m-d'));
            $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now()->subDays(1));
            // $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now());
        }
        if ($segment_3 == 'supplier_unassigned') {
            $sql = $sql->where('b.confirm_status', 'Yes');
            $sql = $sql->where('b.supplier_id', null);
            $sql = $sql->where('b.driver_process_status_id', '!=', 8);
            $sql = $sql->where('b.payment_status', 0);
            // $sql = $sql->whereDate('b.pick_up_date', '>=', date('Y-m-d'));
            $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now()->subDays(1));
            // $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now());
        }
        if ($segment_3 == 'driver_assigned') {
            $sql = $sql->where('b.supplier_id', '!=', null);
            $sql = $sql->where('b.driver_id', '!=', null);
            $sql = $sql->where('b.driver_process_status_id', '!=', 8);
            $sql = $sql->where('b.payment_status', 0);
            // $sql = $sql->whereDate('b.pick_up_date', '>=', date('Y-m-d'));
            $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now()->subDays(1));
            // $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now());
        }
        if ($segment_3 == 'driver_unassigned') {
            $sql = $sql->where('b.confirm_status', 'Yes');
            $sql = $sql->where('b.supplier_id', '!=', null);
            $sql = $sql->where('b.driver_id', null);
            $sql = $sql->where('b.driver_process_status_id', '!=', 8);
            $sql = $sql->where('b.payment_status', 0);
            // $sql = $sql->whereDate('b.pick_up_date', '>=', date('Y-m-d'));
            $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now()->subDays(1));
            // $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now());
        }

        if ($segment_3 == 'driver_dispatch') {
            $sql = $sql->where('b.confirm_status', 'Yes');
            $sql = $sql->where('b.driver_process_status_id', 2);
            $sql = $sql->where('b.payment_status', 0);
            // $sql = $sql->whereDate('b.pick_up_date', '>=', date('Y-m-d'));
            $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now()->subDays(1));
            // $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now());
        }

        if ($segment_3 == 'on_the_way') {
            $sql = $sql->where('b.confirm_status', 'Yes');
            $sql = $sql->where('b.driver_process_status_id', 3);
            $sql = $sql->where('b.payment_status', 0);
            // $sql = $sql->whereDate('b.pick_up_date', '>=', date('Y-m-d'));
            $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now()->subDays(1));
            // $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now());
        }

        if ($segment_3 == 'on_location') {
            $sql = $sql->where('b.confirm_status', 'Yes');
            $sql = $sql->where('b.driver_process_status_id', 4);
            $sql = $sql->where('b.payment_status', 0);
            // $sql = $sql->whereDate('b.pick_up_date', '>=', date('Y-m-d'));
            $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now()->subDays(1));
            // $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now());
        }

        if ($segment_3 == 'meet') {
            $sql = $sql->where('b.confirm_status', 'Yes');
            $sql = $sql->where('b.driver_process_status_id', 5);
            $sql = $sql->where('b.payment_status', 0);
            // $sql = $sql->whereDate('b.pick_up_date', '>=', date('Y-m-d'));
            $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now()->subDays(1));
            // $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now());
        }

        if ($segment_3 == 'on_boarding') {
            $sql = $sql->where('b.confirm_status', 'Yes');
            $sql = $sql->where('b.driver_process_status_id', 6);
            $sql = $sql->where('b.payment_status', 0);
            // $sql = $sql->whereDate('b.pick_up_date', '>=', date('Y-m-d'));
            $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now()->subDays(1));
            // $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now());
        }

        if ($segment_3 == 'additional_stop') {
            // $sql = $sql->where('b.additional_stop','Yes');
            $sql = $sql->where('b.confirm_status', 'Yes');
            $sql = $sql->where('b.driver_process_status_id', 7);
            $sql = $sql->where('b.payment_status', 0);
            // $sql = $sql->whereDate('b.pick_up_date', '>=', date('Y-m-d'));
            $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now()->subDays(1));
            // $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now());
        }

        if ($segment_3 == 'completed') {
            $sql = $sql->where('b.confirm_status', 'Yes');
            $sql = $sql->where('b.driver_process_status_id', 8);
            // $sql = $sql->where('b.payment_invoice_status',0);
            // $sql = $sql->where('b.payment_status',0);
        }
        if ($segment_3 == 'not_invoice') {
            $sql = $sql->where('b.confirm_status', 'Yes');
            $sql = $sql->where('b.driver_process_status_id', 8);
            $sql = $sql->where('b.payment_invoice_status', 0);
            $sql = $sql->where('b.payment_status', 0);
        }
        if ($segment_3 == 'invoiced') {
            $sql = $sql->where('b.confirm_status', 'Yes');
            $sql = $sql->where('b.driver_process_status_id', 8);
            $sql = $sql->where('b.payment_invoice_status', 1);
            $sql = $sql->where('b.payment_status', 0);
        }

        if ($segment_3 == 'extra_charge_request') {
            $sql = $sql->where('b.confirm_status', 'Yes');
            $sql = $sql->where('b.driver_process_status_id', 8);
            $sql = $sql->where('b.extra_charge_request', '!=', '');
            $sql = $sql->where('b.payment_status', 0);
        }

        if ($segment_3 == 'payment_pending') {
            $sql = $sql->where('b.confirm_status', 'Yes');
            $sql = $sql->where('b.driver_process_status_id', 8);
            $sql = $sql->where('b.payment_invoice_status', 1);
            $sql = $sql->where('b.payment_status', 0);
        }

        if ($segment_3 == 'payment_confirmed') {
            $sql = $sql->where('b.confirm_status', 'Yes');
            $sql = $sql->where('b.driver_process_status_id', 8);
            $sql = $sql->where('b.payment_invoice_status', 1);
            $sql = $sql->where('b.payment_status', 1);
        }


        $sql = $sql->select(
            'b.id',
            'b.partner_booking_no',
            // 'b.booking_no',
            // 'b.confirmation_no',
            // 'b.invoice_no',

            'b.partner_id',
            'up.name as partner',
            'up.email as partner_email',
            'up.contact_no as partner_contact',
            // 'up.partner_res_no',
            // 'b.partner_role_id',
            // 'rp.title as partner_role',

            // 'b.body_style_type_id',
            // 'bst.title as body_style_type',

            'b.vehicle_type_id',
            // 'vt.title as vehicle_type',

            // 'b.vehicle_info_id',
            // 'vi.title as vehicle_name',
            // 'vi.registration_no',
            // 'vi.vehicle_type_id',

            'b.pick_up_date',
            'b.pick_up_time',
            'b.pick_up_date_time',
            // 'b.pick_up_location_id',

            // 'b.arr_flight_no',
            // 'b.arr_flight_date',
            // 'b.arr_flight_time',

            'b.additional_stop',
            'b.additional_stop_location_main',
            'pul.location_name as pick_up_location',
            // 'b.drop_off_location_id',
            'dol.location_name as drop_off_location',

            // 'b.dep_flight_no',
            // 'b.dep_flight_date',
            // 'b.dep_flight_time',

            // 'b.no_of_passengers',
            // 'b.luggage_count',
            // 'b.accessibles',

            'b.driver_process_status_id',
            'dps.title as driver_process_status',
            'b.supplier_charge_amt',
            'b.supplier_tolls_amt',
            'b.supplier_parking_amt',
            'b.admin_charge_amt',
            'b.driver_waiting_charge_amt_title',
            'b.driver_waiting_charge_amt',
            'b.driver_additional_amt_title',
            'b.driver_additional_amt',

            'b.driver_airport_transfer_charge_title',
            'b.driver_airport_transfer_charge',
            'b.driver_disposal_charge_title',
            'b.driver_disposal_charge',
            'b.driver_tolls_charge_title',
            'b.driver_tolls_charge',
            'b.driver_parking_charge_title',
            'b.driver_parking_charge',
            'b.driver_late_night_surcharge_title',
            'b.driver_late_night_surcharge',
            'b.driver_early_morning_surcharge_title',
            'b.driver_early_morning_surcharge',
            'b.driver_other_charge_title',
            'b.driver_other_charge',
            'b.driver_tax_title',
            'b.driver_tax',

            'b.admin_note',
            // 'b.extra_charge_request',

            'b.c_title',
            'b.c_first_name',
            'b.c_last_name',
            'b.c_display_name',
            'b.dialing_code_id',
            'b.dialing_code',
            'b.c_mobile',
            'b.c_email',

            'b.other_request',
            // 'b.email_description',

            'b.supplier_id',
            'us.name as supplier',
            // 'us.email as supplier_email',
            'b.driver_id',
            'b.vehicle_registration_no',
            'ud.name as driver',
            // 'ud.email as driver_email',
            // 'ud.contact_no as driver_phone',
            // 'b.driver_issues',

            'b.confirm_status',

            'b.confirm_by',
            // 'b.confirm_by_role_id',
            // 'b.confirm_date',
            'uc.name as admin_name',
            // 'uc.email as admin_email',
            // 'rc.title as admin_role',

            'b.payment_status',
            // 'ups.name as p_u_admin_name',
            // 'rps.title as p_u_admin_role',

            // 'b.payment_status_updated_date',
            'b.payment_invoice_status'

            // 'b.requested_date'
        );
        if ($segment_3 == 'completed') {
            $sql = $sql->orderBy('b.pick_up_date_time', 'desc');
        } else {
            $sql = $sql->orderBy('b.pick_up_date_time', 'asc');
        }
        $sql = $sql->orderBy('b.pick_up_time', 'asc');
        $sql = $sql->paginate($limit);
        return $sql;
    }
    // end of bookingListing


    public function bookingList($limit, $booking_id)
    {
        $sql = DB::table('tbl_booking as b');
        $sql = $sql->leftJoin('users as up', 'b.partner_id', '=', 'up.id');

        $sql = $sql->leftJoin('users as us', 'b.supplier_id', '=', 'us.id');
        $sql = $sql->leftJoin('users as ud', 'b.driver_id', '=', 'ud.id');


        $sql = $sql->leftJoin('tbl_driver_process_status as dps', 'b.driver_process_status_id', '=', 'dps.id');

        $sql = $sql->leftJoin('users as uc', 'b.confirm_by', '=', 'uc.id');
        $sql = $sql->where('b.id', $booking_id);
        $sql = $sql->select(
            'b.id',
            'b.partner_id',
            'up.name as partner',
            'up.email as partner_email',

            'b.vehicle_type_id',

            'b.pick_up_date',
            'b.pick_up_time',
            'b.pick_up_date_time',

            'b.driver_process_status_id',
            'dps.title as driver_process_status',
            'b.supplier_charge_amt',
            'b.supplier_tolls_amt',
            'b.supplier_parking_amt',
            'b.admin_charge_amt',
            'b.driver_waiting_charge_amt_title',
            'b.driver_waiting_charge_amt',
            'b.driver_additional_amt_title',
            'b.driver_additional_amt',

            'b.driver_airport_transfer_charge_title',
            'b.driver_airport_transfer_charge',
            'b.driver_disposal_charge_title',
            'b.driver_disposal_charge',
            'b.driver_tolls_charge_title',
            'b.driver_tolls_charge',
            'b.driver_parking_charge_title',
            'b.driver_parking_charge',
            'b.driver_late_night_surcharge_title',
            'b.driver_late_night_surcharge',
            'b.driver_early_morning_surcharge_title',
            'b.driver_early_morning_surcharge',
            'b.driver_other_charge_title',
            'b.driver_other_charge',
            'b.driver_tax_title',
            'b.driver_tax',

            'b.admin_note',
            'b.supplier_id',
            'b.driver_id',
            'ud.name as driver',

            'b.confirm_status',

            'b.confirm_by',
            'uc.name as admin_name',

            'b.payment_status',
            'b.payment_invoice_status',
            'b.requested_date'
        );

        $sql = $sql->orderBy('b.pick_up_date_time', 'asc');
        $sql = $sql->orderBy('b.pick_up_time', 'asc');
        $sql = $sql->paginate($limit);
        return $sql;
    }

    public function showDriverList($id)
    {
        $select_drivers = DB::table('users')->where('license_expired_date', '>=', date('Y-m-d'))->where('status', 1)->where('created_by', $id)->get();
        return json_encode($select_drivers);
    }

    public function bookingDetail($id)
    {
        $sql = DB::table('tbl_booking as b');
        $sql = $sql->leftJoin('users as up', 'b.partner_id', '=', 'up.id');
        $sql = $sql->leftJoin('tbl_roles as rp', 'b.partner_role_id', '=', 'rp.id');

        $sql = $sql->leftJoin('users as us', 'b.supplier_id', '=', 'us.id');
        $sql = $sql->leftJoin('users as ud', 'b.driver_id', '=', 'ud.id');

        $sql = $sql->leftJoin('tbl_body_style_type as bst', 'b.body_style_type_id', '=', 'bst.id');
        $sql = $sql->leftJoin('tbl_vehicle_type as vt', 'b.vehicle_type_id', '=', 'vt.id');
        $sql = $sql->leftJoin('tbl_vehicle_info as vi', 'b.vehicle_info_id', '=', 'vi.id');

        $sql = $sql->leftJoin('tbl_driver_process_status as dps', 'b.driver_process_status_id', '=', 'dps.id');

        $sql = $sql->leftJoin('tbl_location as pul', 'b.pick_up_location_id', '=', 'pul.id');
        $sql = $sql->leftJoin('tbl_location as dol', 'b.drop_off_location_id', '=', 'dol.id');

        $sql = $sql->leftJoin('users as uc', 'b.confirm_by', '=', 'uc.id');
        $sql = $sql->leftJoin('tbl_roles as rc', 'b.confirm_by_role_id', '=', 'rc.id');

        $sql = $sql->leftJoin('users as ups', 'b.payment_status_updated_by', '=', 'ups.id');
        $sql = $sql->leftJoin('tbl_roles as rps', 'b.payment_status_updated_by_role_id', '=', 'rps.id');

        $sql = $sql->where('b.id', $id);

        $sql = $sql->select(
            'b.id',
            'b.partner_booking_no',
            'b.booking_no',
            'b.confirmation_no',
            'b.invoice_no',
            'b.partner_id',
            'up.name as partner',
            'up.email as partner_email',
            'up.contact_no as partner_contact',
            'up.partner_res_no',
            'b.partner_role_id',
            'rp.title as partner_role',

            'b.body_style_type_id',
            'bst.title as body_style_type',

            'b.vehicle_type_id',
            'vt.title as vehicle_type',

            'b.vehicle_info_id',
            'vi.title as vehicle_name',
            'vi.registration_no',
            // 'vi.vehicle_type_id',
            'vi.manufacturer',
            'vi.model',
            'vi.colour',
            'vt.title as vehicle_type_name',

            'b.pick_up_date',
            'b.pick_up_time',
            'b.pick_up_date_time',
            'b.pick_up_location_id',
            'b.pickup_terminal',

            'b.arr_flight_no',
            'b.arr_flight_date',
            'b.arr_flight_time',

            'b.additional_stop',
            'b.additional_stop_location_main',
            'b.additional_stop_location_2',
            'b.additional_stop_location_3',
            'b.additional_stop_location_4',
            'b.additional_stop_location_5',
            'pul.location_name as pick_up_location',
            'b.drop_off_location_id',
            'b.drop_off_terminal',
            'dol.location_name as drop_off_location',

            'b.dep_flight_no',
            'b.dep_flight_date',
            'b.dep_flight_time',

            'b.no_of_passengers',
            'b.luggage_count',
            'b.accessibles',

            'b.driver_dispatch_date',
            'b.driver_process_status_id',
            'dps.title as driver_process_status',
            'b.supplier_charge_amt',
            'b.supplier_tolls_amt',
            'b.supplier_parking_amt',
            'b.admin_charge_amt',
            'b.driver_waiting_charge_amt_title',
            'b.driver_waiting_charge_amt',
            'b.driver_additional_amt_title',
            'b.driver_additional_amt',

            'b.driver_airport_transfer_charge_title',
            'b.driver_airport_transfer_charge',
            'b.driver_disposal_charge_title',
            'b.driver_disposal_charge',
            'b.driver_tolls_charge_title',
            'b.driver_tolls_charge',
            'b.driver_parking_charge_title',
            'b.driver_parking_charge',
            'b.driver_late_night_surcharge_title',
            'b.driver_late_night_surcharge',
            'b.driver_early_morning_surcharge_title',
            'b.driver_early_morning_surcharge',
            'b.driver_other_charge_title',
            'b.driver_other_charge',
            'b.driver_tax_title',
            'b.driver_tax',

            'b.admin_note',
            'b.extra_charge_request',

            'b.c_title',
            'b.c_first_name',
            'b.c_last_name',
            'b.c_display_name',
            'b.dialing_code_id',
            'b.dialing_code',
            'b.c_mobile',
            'b.c_email',
            'b.other_request',
            'b.email_description',

            'b.supplier_id',
            'us.name as supplier',
            'us.email as supplier_email',
            'b.driver_id',
            'b.vehicle_registration_no',
            'ud.name as driver',
            'ud.email as driver_email',
            'ud.contact_no as driver_phone',
            'b.driver_issues',

            'b.confirm_status',

            'b.confirm_by',
            'b.confirm_by_role_id',
            'b.confirm_date',
            'uc.name as admin_name',
            'uc.email as admin_email',
            'rc.title as admin_role',

            'b.payment_status',
            'ups.name as p_u_admin_name',
            'rps.title as p_u_admin_role',

            'b.payment_status_updated_date',
            'b.payment_invoice_status',
            'b.requested_date'
        );
        $sql = $sql->first();
        return $sql;
    }

    public function bookingDriverLocationTrackDetailList($booking_id)
    {
        $bookingSel = self::bookingSel($booking_id);
        if ($bookingSel->driver_process_status_id == 8) {
            $sql = DB::table('tbl_booking_driver_location_track as bdlt');
            $sql = $sql->leftJoin('tbl_driver_process_status as dps', 'bdlt.driver_process_status_id', '=', 'dps.id');
            $sql = $sql->where('booking_id', $booking_id);
            $sql = $sql->select(
                'bdlt.id',
                'bdlt.user_id',
                'bdlt.booking_id',
                'bdlt.driver_process_status_id',
                'bdlt.status_changed_datetime',
                'dps.title as driver_process_status'
            );
            $sql = $sql->orderBy('id', 'asc');
            $sql = $sql->orderBy('driver_process_status_id', 'asc');
            $sql = $sql->get();
        } else {
            $sql = DB::table('tbl_booking_driver_location_track as bdlt');
            $sql = $sql->leftJoin('tbl_driver_process_status as dps', 'bdlt.driver_process_status_id', '=', 'dps.id');
            $sql = $sql->where('booking_id', $booking_id);
            $sql = $sql->select(
                'bdlt.id',
                'bdlt.user_id',
                'bdlt.booking_id',
                'bdlt.driver_process_status_id',
                'bdlt.status_changed_datetime',
                'dps.title as driver_process_status'
            );
            $sql = $sql->orderBy('id', 'asc');
            $sql = $sql->orderBy('driver_process_status_id', 'asc');
            // $sql = $sql->limit(10);
            $sql = $sql->get();
        }

        return $sql;
    }

    // start of bookingSel
    public function bookingSel($id)
    {
        $sql = DB::table('tbl_booking')
            ->where('id', $id)
            ->first();
        return $sql;
    }
    public function vehicleInfoSel($id)
    {
        $sql = DB::table('tbl_vehicle_info')
            ->where('created_by', $id)
            ->first();
        return $sql;
    }
    // end of BookingSel


    public function additionalLocationList($booking_id)
    {
        $sql = DB::table('tbl_booking_additional_stop_location as al');
        $sql = $sql->where('al.booking_id', $booking_id);
        $sql = $sql->orderBy('al.id', 'asc');
        $sql = $sql->get();
        return $sql;
    }

    // start of saveBooking
    public function saveBooking($datas)
    {
        //        dd($datas);
        $additional_stop = isset($datas['additional_stop']) ? Globallibrary::getSwitch($datas['additional_stop']) : 'No';
        $additional_stop_location = '';
        if ($additional_stop == 'Yes') {
            $additional_stop_location = isset($datas['additional_stop_location_main']) ? $datas['additional_stop_location_main'] : '';
            $additional_stop_location_2 = isset($datas['additional_stop_location_2']) ? $datas['additional_stop_location_2'] : '';
            $additional_stop_location_3 = isset($datas['additional_stop_location_3']) ? $datas['additional_stop_location_3'] : '';
            $additional_stop_location_4 = isset($datas['additional_stop_location_4']) ? $datas['additional_stop_location_4'] : '';
            $additional_stop_location_5 = isset($datas['additional_stop_location_5']) ? $datas['additional_stop_location_5'] : '';
        }
        $accessibles = isset($datas['accessibles']) ? Globallibrary::getSwitch($datas['accessibles']) : 'No';
        $partner_role_id = Globallibrary::getRoleId($datas['partner_id']);
        if (isset($datas['driver_id'])) {
            $supplier_id = Globallibrary::getSupplierId($datas['driver_id']);
        }

        $dialing_code = isset($datas['dialing_code_id']) ? Globallibrary::getDialingCode($datas['dialing_code_id']) : '';
        $pick_up_date_time = isset($datas['pick_up_date']) ? $datas['pick_up_date'] . ' ' . $datas['pick_up_time'] . ':00' : '';
        $sql = DB::table('tbl_booking')->insertGetId([
            'partner_id' => isset($datas['partner_id']) ? $datas['partner_id'] : '',
            'partner_booking_no' => isset($datas['partner_booking_no']) ? $datas['partner_booking_no'] : '',
            'partner_role_id' => isset($partner_role_id) ? $partner_role_id : null,
            'body_style_type_id' => isset($datas['body_style_type_id']) ? $datas['body_style_type_id'] : '',
            'vehicle_type_id' => isset($datas['vehicle_type_id']) ? $datas['vehicle_type_id'] : '',
            'vehicle_info_id' => isset($datas['vehicle_info_id']) ? $datas['vehicle_info_id'] : '',
            'pick_up_date' => isset($datas['pick_up_date']) ? $datas['pick_up_date'] : '',
            'pick_up_time' => isset($datas['pick_up_time']) ? $datas['pick_up_time'] : '',
            'pick_up_date_time' => isset($datas['pick_up_date']) ? $pick_up_date_time : '',
            'pick_up_location_id' => isset($datas['pick_up_location_id']) ? $datas['pick_up_location_id'] : '',
            'pickup_terminal' => isset($datas['pickup_terminal']) ? $datas['pickup_terminal'] : '',

            'arr_flight_no' => isset($datas['arr_flight_no']) ? $datas['arr_flight_no'] : '',
            'arr_flight_date' => isset($datas['arr_flight_no']) ? $datas['arr_flight_date'] : '',
            'arr_flight_time' => isset($datas['arr_flight_no']) ? $datas['arr_flight_time'] : '',

            'additional_stop' => isset($additional_stop) ? $additional_stop : 'No',
            'additional_stop_location_main' => isset($additional_stop_location) ? $additional_stop_location : '',
            'additional_stop_location_2' => isset($additional_stop_location_2) ? $additional_stop_location_2 : '',
            'additional_stop_location_3' => isset($additional_stop_location_3) ? $additional_stop_location_3 : '',
            'additional_stop_location_4' => isset($additional_stop_location_4) ? $additional_stop_location_4 : '',
            'additional_stop_location_5' => isset($additional_stop_location_5) ? $additional_stop_location_5 : '',
            'drop_off_location_id' => isset($datas['drop_off_location_id']) ? $datas['drop_off_location_id'] : '',
            'drop_off_terminal' => isset($datas['drop_off_terminal']) ? $datas['drop_off_terminal'] : '',

            'dep_flight_no' => isset($datas['dep_flight_no']) ? $datas['dep_flight_no'] : '',
            'dep_flight_date' => isset($datas['dep_flight_no']) ? $datas['dep_flight_date'] : '',
            'dep_flight_time' => isset($datas['dep_flight_no']) ? $datas['dep_flight_time'] : '',

            'no_of_passengers' => isset($datas['no_of_passengers']) ? $datas['no_of_passengers'] : '',
            'luggage_count' => isset($datas['luggage_count']) ? $datas['luggage_count'] : '',
            'accessibles' => isset($accessibles) ? $accessibles : 'NO',
            // 'supplier_id' => isset($supplier_id) ? $supplier_id : null,
            // 'driver_id' => isset($datas['driver_id']) ? $datas['driver_id'] : null,
            'driver_issues' => isset($datas['driver_issues']) ? $datas['driver_issues'] : '',
            'driver_process_status_id' => 1,
            'c_title' => isset($datas['c_title']) ? $datas['c_title'] : '',
            'c_first_name' => isset($datas['c_first_name']) ? $datas['c_first_name'] : '',
            'c_last_name' => isset($datas['c_last_name']) ? $datas['c_last_name'] : '',
            'c_display_name' => isset($datas['c_display_name']) ? $datas['c_display_name'] : '',
            'dialing_code_id' => isset($datas['dialing_code_id']) ? $datas['dialing_code_id'] : '',
            'dialing_code' => isset($dialing_code) ? $dialing_code : '',
            'c_mobile' => isset($datas['c_mobile']) ? $datas['c_mobile'] : '',
            'c_email' => isset($datas['c_email']) ? $datas['c_email'] : '',
            'other_request' => isset($datas['other_request']) ? $datas['other_request'] : '',
            //            'confirm_status' => isset($datas['confirm_status'])?$datas['confirm_status']:'',
            //            'payment_status' => isset($datas['payment_status'])?$datas['payment_status']:'',
            'requested_date' => date('Y-m-d H:i:s')
        ]);
        return $sql;
    }
    // end of saveBooking

    public function updateBookingUnique($id)
    {
        $bookingSel = $this->bookingSel($id);
        $partner_id = $bookingSel->partner_id;

        $booking_id = $bookingSel->id;
        $pick_up_date = Globallibrary::smallDateFormat($bookingSel->pick_up_date);
        $pick_up_time = Globallibrary::smallTimeFormat($bookingSel->pick_up_time);
        // $requested_date = Globallibrary::fullDateTimeFormat($bookingSel->requested_date);
        $requested_date = Globallibrary::smallDateFormat($bookingSel->requested_date);
        $booking_year = Globallibrary::dateOnlyYearFormat($bookingSel->requested_date);
        $booking_month = Globallibrary::dateOnlyMonthFormat($bookingSel->requested_date);


        // $booking_no = 'BKN_'.$partner_id.$booking_id.$pick_up_time.$requested_date;
        $booking_no = 'BKN_' . $booking_id . '_' . $pick_up_date . '_' . $requested_date;
        $userSel = Globallibrary::getUserSel($bookingSel->partner_id);
        $words = explode(" ", $userSel->name);
        $acronym = "";
        foreach ($words as $w) {
            $acronym .= $w[0];
        }
        // $confirmation_no = strtoupper($acronym).'_'.$pick_up_date.$booking_month.$booking_year.'/'.$booking_id;
        $confirmation_no = $pick_up_date . '/' . $booking_id . '_' . strtoupper($acronym);
        // $invoice_no = 'INV_'.$partner_id.$booking_id.$pick_up_time.$requested_date;
        $invoice_no = 'INV_' . $pick_up_date . '_' . $booking_id . '_' . strtoupper($acronym);

        $sql = DB::table('tbl_booking')
            ->where('id', $id)
            ->update([
                'booking_no' => $booking_no,
                'confirmation_no' => $confirmation_no,
                'invoice_no' => $invoice_no
            ]);
        return $sql;
    }

    public function saveAdditionalStopLocation($datas, $booking_id)
    {
        $additional_stop = isset($datas['additional_stop']) ? Globallibrary::getSwitch($datas['additional_stop']) : 'No';
        $additional_stop_location = '';
        if ($additional_stop == 'Yes') {
            DB::table('tbl_booking_additional_stop_location')->where('booking_id', $booking_id)->delete();
            if (isset($datas['additional_stop_location']) && !empty($datas['additional_stop_location'])) {
                foreach ($datas['additional_stop_location'] as $key => $alv) {
                    DB::table('tbl_booking_additional_stop_location')->insert([
                        'booking_id' => $booking_id,
                        'additional_stop_location' => isset($alv) ? $alv : ''
                    ]);
                }
            }
        }
    }

    // start of editBooking
    public function editBooking($datas, $id)
    {
        $additional_stop = isset($datas['additional_stop']) ? Globallibrary::getSwitch($datas['additional_stop']) : 'No';
        $additional_stop_location = '';
        if ($additional_stop == 'Yes') {
            $additional_stop_location = isset($datas['additional_stop_location_main']) ? $datas['additional_stop_location_main'] : '';
            $additional_stop_location_2 = isset($datas['additional_stop_location_2']) ? $datas['additional_stop_location_2'] : '';
            $additional_stop_location_3 = isset($datas['additional_stop_location_3']) ? $datas['additional_stop_location_3'] : '';
            $additional_stop_location_4 = isset($datas['additional_stop_location_4']) ? $datas['additional_stop_location_4'] : '';
            $additional_stop_location_5 = isset($datas['additional_stop_location_5']) ? $datas['additional_stop_location_5'] : '';
        }
        $accessibles = isset($datas['accessibles']) ? Globallibrary::getSwitch($datas['accessibles']) : 'No';

        if (isset($datas['driver_id']) && !empty($datas['driver_id'])) {
            $supplier_id = Globallibrary::getSupplierId($datas['driver_id']);
        }

        $dialing_code = isset($datas['dialing_code_id']) ? Globallibrary::getDialingCode($datas['dialing_code_id']) : '';
        $pick_up_date_time = isset($datas['pick_up_date']) ? $datas['pick_up_date'] . ' ' . $datas['pick_up_time'] . ':00' : '';
        if (in_array(Auth::user()->role_id, [1, 2, 3, 6])) {
            $sql = DB::table('tbl_booking')
                ->where('id', $id)
                ->update([
                    //                'partner_id' => isset($datas['partner_id']) ? $datas['partner_id'] : '',
                    //                'partner_role_id' => isset($partner_role_id) ? $partner_role_id : null,
                    'partner_booking_no' => isset($datas['partner_booking_no']) ? $datas['partner_booking_no'] : '',
                    'body_style_type_id' => isset($datas['body_style_type_id']) ? $datas['body_style_type_id'] : '',
                    'vehicle_type_id' => isset($datas['vehicle_type_id']) ? $datas['vehicle_type_id'] : '',
                    'vehicle_info_id' => isset($datas['vehicle_info_id']) ? $datas['vehicle_info_id'] : '',
                    'pick_up_date' => isset($datas['pick_up_date']) ? $datas['pick_up_date'] : '',
                    'pick_up_time' => isset($datas['pick_up_time']) ? $datas['pick_up_time'] : '',
                    'pick_up_date_time' => isset($datas['pick_up_date']) ? $pick_up_date_time : '',
                    'pick_up_location_id' => isset($datas['pick_up_location_id']) ? $datas['pick_up_location_id'] : '',
                    'pickup_terminal' => isset($datas['pickup_terminal']) ? $datas['pickup_terminal'] : '',

                    'arr_flight_no' => isset($datas['arr_flight_no']) ? $datas['arr_flight_no'] : '',
                    'arr_flight_date' => isset($datas['arr_flight_no']) ? $datas['arr_flight_date'] : '',
                    'arr_flight_time' => isset($datas['arr_flight_no']) ? $datas['arr_flight_time'] : '',

                    'additional_stop' => isset($additional_stop) ? $additional_stop : 'No',
                    'additional_stop_location_main' => isset($additional_stop_location) ? $additional_stop_location : '',
                    'additional_stop_location_2' => isset($additional_stop_location_2) ? $additional_stop_location_2 : '',
                    'additional_stop_location_3' => isset($additional_stop_location_3) ? $additional_stop_location_3 : '',
                    'additional_stop_location_4' => isset($additional_stop_location_4) ? $additional_stop_location_4 : '',
                    'additional_stop_location_5' => isset($additional_stop_location_5) ? $additional_stop_location_5 : '',
                    'drop_off_location_id' => isset($datas['drop_off_location_id']) ? $datas['drop_off_location_id'] : '',
                    // 'drop_off_location_id' => isset($datas['drop_off_location_id']) ? $datas['drop_off_location_id'] : '',
                    'drop_off_terminal' => isset($datas['drop_off_terminal']) ? $datas['drop_off_terminal'] : '',

                    'dep_flight_no' => isset($datas['dep_flight_no']) ? $datas['dep_flight_no'] : '',
                    'dep_flight_date' => isset($datas['dep_flight_no']) ? $datas['dep_flight_date'] : '',
                    'dep_flight_time' => isset($datas['dep_flight_no']) ? $datas['dep_flight_time'] : '',

                    'no_of_passengers' => isset($datas['no_of_passengers']) ? $datas['no_of_passengers'] : '',
                    'luggage_count' => isset($datas['luggage_count']) ? $datas['luggage_count'] : '',
                    'accessibles' => isset($accessibles) ? $accessibles : 'NO',
                    // 'supplier_id' => isset($supplier_id) ? $supplier_id : null,
                    // 'driver_id' => isset($datas['driver_id']) ? $datas['driver_id'] : '',
                    'driver_issues' => isset($datas['driver_issues']) ? $datas['driver_issues'] : '',
                    'c_title' => isset($datas['c_title']) ? $datas['c_title'] : '',
                    'c_first_name' => isset($datas['c_first_name']) ? $datas['c_first_name'] : '',
                    'c_last_name' => isset($datas['c_last_name']) ? $datas['c_last_name'] : '',
                    'c_display_name' => isset($datas['c_display_name']) ? $datas['c_display_name'] : '',
                    'dialing_code_id' => isset($datas['dialing_code_id']) ? $datas['dialing_code_id'] : '',
                    'dialing_code' => isset($dialing_code) ? $dialing_code : '',
                    'c_mobile' => isset($datas['c_mobile']) ? $datas['c_mobile'] : '',
                    'c_email' => isset($datas['c_email']) ? $datas['c_email'] : '',
                    'other_request' => isset($datas['other_request']) ? $datas['other_request'] : '',
                    'updated_date' => date('Y-m-d H:i:s')
                ]);
        }

        // if (in_array(Auth::user()->role_id, [1, 2,6])) {
        //     $confirm_status = 'No';
        //     $confirm_by = null;
        //     $confirm_by_role_id = null;
        //     $confirm_date = null;
        //     if (isset($datas['confirm_status']) && !empty($datas['confirm_status']) && $datas['confirm_status'] == 'Yes') {
        //         $confirm_status = $datas['confirm_status'];
        //         $confirm_by = Auth::user()->id;
        //         $confirm_by_role_id = Globallibrary::getRoleId(Auth::user()->id);
        //         $confirm_date = date('Y-m-d H:i:s');
        //     }
        //     $payment_status = 0;
        //     $payment_status_updated_by = null;
        //     $payment_status_updated_by_role_id = null;
        //     $payment_status_updated_date = null;
        //     if (isset($datas['confirm_status']) && $datas['confirm_status'] == 'Yes' && isset($datas['driver_process_status_id']) && $datas['driver_process_status_id'] == 8 && isset($datas['payment_status']) && !empty($datas['payment_status']) && $datas['payment_status'] == 1) {
        //         $payment_status = $datas['payment_status'];
        //         $payment_status_updated_by = Auth::user()->id;
        //         $payment_status_updated_by_role_id = Globallibrary::getRoleId(Auth::user()->id);
        //         $payment_status_updated_date = date('Y-m-d H:i:s');
        //     }
        //     $partner_role_id = Globallibrary::getRoleId($datas['partner_id']);
        //     $sql = DB::table('tbl_booking')
        //         ->where('id', $id)
        //         ->update([
        //             'partner_id' => isset($datas['partner_id']) ? $datas['partner_id'] : '',
        //             'partner_role_id' => isset($partner_role_id) ? $partner_role_id : null,

        //             'confirm_status' => $confirm_status,
        //             'confirm_by' => $confirm_by,
        //             'confirm_by_role_id' => $confirm_by_role_id,
        //             'confirm_date' => $confirm_date,

        //             'payment_status' => $payment_status,
        //             'payment_status_updated_by' => $payment_status_updated_by,
        //             'payment_status_updated_by_role_id' => $payment_status_updated_by_role_id,
        //             'payment_status_updated_date' => $payment_status_updated_date
        //         ]);
        // }

        // if (in_array(Auth::user()->role_id, [4])) {
        //     if (isset($datas['confirm_status']) && $datas['confirm_status'] == 'Yes' && isset($datas['driver_process_status_id']) && $datas['driver_process_status_id'] == 8) {
        //         $extra_charge_request = isset($datas['extra_charge_request'])?$datas['extra_charge_request']:'';
        //     }
        //     $sql = DB::table('tbl_booking')
        //         ->where('id', $id)
        //         ->update([
        //             'additional_stop' => isset($additional_stop) ? $additional_stop : 'No',
        //             'additional_stop_location_main' => isset($additional_stop_location) ? $additional_stop_location : '',
        //             'driver_process_status_id' => isset($datas['driver_process_status_id']) ? $datas['driver_process_status_id'] : '',
        //             'extra_charge_request' => isset($extra_charge_request) ? $extra_charge_request : '',
        //             'driver_issues' => isset($datas['driver_issues']) ? $datas['driver_issues'] : '',
        //         ]);
        // }

        return $sql;
    } // end of editBooking

    public function updateBooking($datas, $id)
    {
        $partner_booking_no = isset($datas['partner_booking_no']) ? $datas['partner_booking_no'] : '';
        $body_style_type_id = isset($datas['body_style_type_id']) ? $datas['body_style_type_id'] : '';
        $vehicle_type_id = isset($datas['vehicle_type_id']) ? $datas['vehicle_type_id'] : '';
        $vehicle_info_id = isset($datas['vehicle_info_id']) ? $datas['vehicle_info_id'] : '';
        $pick_up_date = isset($datas['pick_up_date']) ? $datas['pick_up_date'] : '';
        $pick_up_time = isset($datas['pick_up_time']) ? $datas['pick_up_time'] : '';
        $pick_up_location_id = isset($datas['pick_up_location_id']) ? $datas['pick_up_location_id'] : '';
        $pickup_terminal = isset($datas['pickup_terminal']) ? $datas['pickup_terminal'] : '';
        $arr_flight_no = isset($datas['arr_flight_no']) ? $datas['arr_flight_no'] : '';
        $arr_flight_date = isset($datas['arr_flight_no']) ? $datas['arr_flight_date'] : '';
        $arr_flight_time = isset($datas['arr_flight_no']) ? $datas['arr_flight_time'] : '';
        $drop_off_location_id = isset($datas['drop_off_location_id']) ? $datas['drop_off_location_id'] : '';
        $drop_off_terminal = isset($datas['drop_off_terminal']) ? $datas['drop_off_terminal'] : '';
        $dep_flight_no = isset($datas['dep_flight_no']) ? $datas['dep_flight_no'] : '';
        $dep_flight_date = isset($datas['dep_flight_no']) ? $datas['dep_flight_date'] : '';
        $dep_flight_time = isset($datas['dep_flight_no']) ? $datas['dep_flight_time'] : '';
        $no_of_passengers = isset($datas['no_of_passengers']) ? $datas['no_of_passengers'] : '';
        $luggage_count = isset($datas['luggage_count']) ? $datas['luggage_count'] : '';
        $c_title = isset($datas['c_title']) ? $datas['c_title'] : '';
        $c_first_name = isset($datas['c_first_name']) ? $datas['c_first_name'] : '';
        $c_last_name = isset($datas['c_last_name']) ? $datas['c_last_name'] : '';
        $c_display_name = isset($datas['c_display_name']) ? $datas['c_display_name'] : '';
        $c_mobile = isset($datas['c_mobile']) ? $datas['c_mobile'] : '';
        $c_email = isset($datas['c_email']) ? $datas['c_email'] : '';
        $other_request = isset($datas['other_request']) ? $datas['other_request'] : '';
        $driver_issues = isset($datas['driver_issues']) ? $datas['driver_issues'] : '';

        $additional_stop = isset($datas['additional_stop']) ? Globallibrary::getSwitch($datas['additional_stop']) : 'No';
        $additional_stop_location = '';
        if ($additional_stop == 'Yes') {
            $additional_stop_location = isset($datas['additional_stop_location_main']) ? $datas['additional_stop_location_main'] : '';
        }
        $accessibles = isset($datas['accessibles']) ? Globallibrary::getSwitch($datas['accessibles']) : 'No';

        $dialing_code_id = isset($datas['dialing_code_id']) ? $datas['dialing_code_id'] : '';
        $dialing_code = isset($datas['dialing_code_id']) ? Globallibrary::getDialingCode($datas['dialing_code_id']) : '';
        $pick_up_date_time = isset($datas['pick_up_date']) ? $datas['pick_up_date'] . ' ' . $datas['pick_up_time'] . ':00' : '';
        if (in_array(Auth::user()->role_id, [1, 2, 6])) {
            $sql = DB::table('tbl_booking')
                ->where('id', $id)
                ->update([
                    'partner_booking_no' => $partner_booking_no,
                    'body_style_type_id' => $body_style_type_id,
                    'vehicle_type_id' => $vehicle_type_id,
                    'pick_up_date' => $pick_up_date,
                    'pick_up_time' => $pick_up_time,
                    'pick_up_date_time' => $pick_up_date_time,
                    'pick_up_location_id' => $pick_up_location_id,
                    'pickup_terminal' => $pickup_terminal,

                    'arr_flight_no' => $arr_flight_no,
                    'arr_flight_date' => $arr_flight_date,
                    'arr_flight_time' => $arr_flight_time,

                    'additional_stop' => isset($additional_stop) ? $additional_stop : 'No',
                    'drop_off_location_id' => $drop_off_location_id,
                    'drop_off_terminal' => $drop_off_terminal,

                    'dep_flight_no' => $dep_flight_no,
                    'dep_flight_date' => $dep_flight_date,
                    'dep_flight_time' => $dep_flight_time,

                    'no_of_passengers' => $no_of_passengers,
                    'luggage_count' => $luggage_count,
                    'accessibles' => isset($accessibles) ? $accessibles : 'NO',
                    'c_title' => $c_title,
                    'c_first_name' => $c_first_name,
                    'c_last_name' => $c_last_name,
                    'c_display_name' => $c_display_name,
                    'dialing_code_id' => $dialing_code_id,
                    'dialing_code' => isset($dialing_code) ? $dialing_code : '',
                    'c_mobile' => $c_mobile,
                    'c_email' => $c_email,
                    'other_request' => $other_request,
                    'updated_date' => date('Y-m-d H:i:s')
                ]);
        }

        if (in_array(Auth::user()->role_id, [1, 2, 6])) {
            $confirm_status = 'No';
            $confirm_by = null;
            $confirm_by_role_id = null;
            $confirm_date = null;
            if (isset($datas['confirm_status']) && !empty($datas['confirm_status']) && $datas['confirm_status'] == 'Yes') {
                $confirm_status = $datas['confirm_status'];
                $confirm_by = Auth::user()->id;
                $confirm_by_role_id = Globallibrary::getRoleId(Auth::user()->id);
                $confirm_date = date('Y-m-d H:i:s');
            }
            $partner_role_id = Globallibrary::getRoleId($datas['partner_id']);
            $sql = DB::table('tbl_booking')
                ->where('id', $id)
                ->update([
                    'partner_id' => isset($datas['partner_id']) ? $datas['partner_id'] : '',
                    'partner_role_id' => isset($partner_role_id) ? $partner_role_id : null,

                    'confirm_status' => $confirm_status,
                    'confirm_by' => $confirm_by,
                    'confirm_by_role_id' => $confirm_by_role_id,
                    'confirm_date' => $confirm_date,
                ]);
        }
        return $sql;
    }

    public function editAdminConfirmStatus($datas, $id)
    {
        if (in_array(Auth::user()->role_id, [1, 2, 3, 5, 6])) {
            $confirm_status = 'No';
            $confirm_by = null;
            $confirm_by_role_id = null;
            $confirm_date = null;
            if (isset($datas['confirm_status']) && !empty($datas['confirm_status']) && $datas['confirm_status'] == 'Yes' || $datas['confirm_status'] == 'Cancel') {
                $confirm_status = $datas['confirm_status'];
                $confirm_by = Auth::user()->id;
                $confirm_by_role_id = Globallibrary::getRoleId(Auth::user()->id);
                $confirm_date = date('Y-m-d H:i:s');
            }
            $sql = DB::table('tbl_booking')
                ->where('id', $id)
                ->update([
                    'confirm_status' => $confirm_status,
                    'confirm_by' => $confirm_by,
                    'confirm_by_role_id' => $confirm_by_role_id,
                    'confirm_date' => $confirm_date
                ]);
        }
        return $sql;
    }

    public function updateBookingData($datas, $id)
    {
        $partner_booking_no = isset($datas['partner_booking_no']) ? $datas['partner_booking_no'] : '';
        $body_style_type_id = isset($datas['body_style_type_id']) ? $datas['body_style_type_id'] : '';
        $vehicle_type_id = isset($datas['vehicle_type_id']) ? $datas['vehicle_type_id'] : '';
        $vehicle_info_id = isset($datas['vehicle_info_id']) ? $datas['vehicle_info_id'] : '';
        $pick_up_date = isset($datas['pick_up_date']) ? $datas['pick_up_date'] : '';
        $pick_up_time = isset($datas['pick_up_time']) ? $datas['pick_up_time'] : '';
        $pick_up_location_id = isset($datas['pick_up_location_id']) ? $datas['pick_up_location_id'] : '';
        $pickup_terminal = isset($datas['pickup_terminal']) ? $datas['pickup_terminal'] : '';
        $arr_flight_no = isset($datas['arr_flight_no']) ? $datas['arr_flight_no'] : '';
        $arr_flight_date = isset($datas['arr_flight_date']) ? $datas['arr_flight_date'] : '';
        $arr_flight_time = isset($datas['arr_flight_time']) ? $datas['arr_flight_time'] : '';
        $drop_off_location_id = isset($datas['drop_off_location_id']) ? $datas['drop_off_location_id'] : '';
        $drop_off_terminal = isset($datas['drop_off_terminal']) ? $datas['drop_off_terminal'] : '';
        $dep_flight_no = isset($datas['dep_flight_no']) ? $datas['dep_flight_no'] : '';
        $dep_flight_date = isset($datas['dep_flight_date']) ? $datas['dep_flight_date'] : '';
        $dep_flight_time = isset($datas['dep_flight_time']) ? $datas['dep_flight_time'] : '';
        $no_of_passengers = isset($datas['no_of_passengers']) ? $datas['no_of_passengers'] : '';
        $luggage_count = isset($datas['luggage_count']) ? $datas['luggage_count'] : '';
        $c_title = isset($datas['c_title']) ? $datas['c_title'] : '';
        $c_first_name = isset($datas['c_first_name']) ? $datas['c_first_name'] : '';
        $c_last_name = isset($datas['c_last_name']) ? $datas['c_last_name'] : '';
        $c_display_name = isset($datas['c_display_name']) ? $datas['c_display_name'] : '';
        $c_mobile = isset($datas['c_mobile']) ? $datas['c_mobile'] : '';
        $c_email = isset($datas['c_email']) ? $datas['c_email'] : '';
        $other_request = isset($datas['other_request']) ? $datas['other_request'] : '';
        $driver_issues = isset($datas['driver_issues']) ? $datas['driver_issues'] : '';

        $additional_stop = isset($datas['additional_stop']) ? Globallibrary::getSwitch($datas['additional_stop']) : 'No';
        $additional_stop_location = '';
        if ($additional_stop == 'Yes') {
            $additional_stop_location = isset($datas['additional_stop_location_main']) ? $datas['additional_stop_location_main'] : '';
        }
        $accessibles = isset($datas['accessibles']) ? Globallibrary::getSwitch($datas['accessibles']) : 'No';

        $dialing_code_id = isset($datas['dialing_code_id']) ? $datas['dialing_code_id'] : '';
        $dialing_code = isset($datas['dialing_code_id']) ? Globallibrary::getDialingCode($datas['dialing_code_id']) : '';
        $pick_up_date_time = isset($datas['pick_up_date']) ? $datas['pick_up_date'] . ' ' . $datas['pick_up_time'] . ':00' : '';
        if (in_array(Auth::user()->role_id, [1, 2, 6])) {
            $sql = DB::table('tbl_booking')
                ->where('id', $id)
                ->update([
                    'partner_booking_no' => $partner_booking_no,
                    'body_style_type_id' => $body_style_type_id,
                    'vehicle_type_id' => $vehicle_type_id,
                    'pick_up_date' => $pick_up_date,
                    'pick_up_time' => $pick_up_time,
                    'pick_up_date_time' => $pick_up_date_time,
                    'pick_up_location_id' => $pick_up_location_id,
                    'pickup_terminal' => $pickup_terminal,

                    'arr_flight_no' => $arr_flight_no,
                    'arr_flight_date' => $arr_flight_date,
                    'arr_flight_time' => $arr_flight_time,

                    'additional_stop' => isset($additional_stop) ? $additional_stop : 'No',
                    'drop_off_location_id' => $drop_off_location_id,
                    'drop_off_terminal' => $drop_off_terminal,

                    'dep_flight_no' => $dep_flight_no,
                    'dep_flight_date' => $dep_flight_date,
                    'dep_flight_time' => $dep_flight_time,

                    'no_of_passengers' => $no_of_passengers,
                    'luggage_count' => $luggage_count,
                    'accessibles' => isset($accessibles) ? $accessibles : 'NO',
                    'c_title' => $c_title,
                    'c_first_name' => $c_first_name,
                    'c_last_name' => $c_last_name,
                    'c_display_name' => $c_display_name,
                    'dialing_code_id' => $dialing_code_id,
                    'dialing_code' => isset($dialing_code) ? $dialing_code : '',
                    'c_mobile' => $c_mobile,
                    'c_email' => $c_email,
                    'other_request' => $other_request,
                    'updated_date' => date('Y-m-d H:i:s')
                ]);
        }
        return $sql;
    }
    public function updateBookingEmailDescriptionData($datas, $id)
    {
        $email_description = isset($datas['email_description']) ? $datas['email_description'] : '';
        if (in_array(Auth::user()->role_id, [1, 2, 3, 5, 6])) {
            $sql = DB::table('tbl_booking')
                ->where('id', $id)
                ->update([
                    'email_description' => $email_description,
                    'updated_date' => date('Y-m-d H:i:s')
                ]);
        }
        return $sql;
    }

    public function editAdminAssignToSupplier($datas, $id)
    {
        $sql = '';
        if (in_array(Auth::user()->role_id, [1, 2, 6])) {
            $supplier_id = null;
            $assign_to_supplier_date = null;
            if (isset($datas['supplier_id']) && !empty($datas['supplier_id']) && $datas['supplier_id'] != 0) {
                $assign_to_supplier_by = Auth::user()->id;
                $supplier_id = $datas['supplier_id'];
                $assign_to_supplier_date = date('Y-m-d H:i:s');
                $sql = DB::table('tbl_booking')
                    ->where('id', $id)
                    ->update([
                        'assign_to_supplier_by' => $assign_to_supplier_by,
                        'supplier_id' => $supplier_id,
                        'assign_to_supplier_date' => $assign_to_supplier_date
                    ]);
            } elseif (isset($datas['supplier_id']) && !empty($datas['supplier_id']) && $datas['supplier_id'] == 0) {
                $sql = DB::table('tbl_booking')
                    ->where('id', $id)
                    ->update([
                        'assign_to_supplier_by' => Auth::user()->id,
                        'supplier_id' => 0,
                        'assign_to_supplier_date' => date('Y-m-d H:i:s')
                    ]);
            } else {
                $sql = DB::table('tbl_booking')
                    ->where('id', $id)
                    ->update([
                        'assign_to_supplier_by' => Auth::user()->id,
                        'supplier_id' => 0,
                        'assign_to_supplier_date' => date('Y-m-d H:i:s')
                    ]);
            }
        }
        return $sql;
    }

    public function invoiceSend($booking_id)
    {
        $sql = DB::table('tbl_booking')
            ->where('id', $booking_id)
            ->update([
                'payment_invoice_status' => 1,
                'payment_invoice_updated_by' => Auth::user()->id,
                'payment_invoice_updated_date' => date('Y-m-d H:i:s')
            ]);
        return $sql;
    }

    public function editAdminAssignToDriver($datas, $id)
    {
        if (in_array(Auth::user()->role_id, [1, 2, 6])) {
            $supplier_id = null;
            $driver_id = null;
            $vehicle_registration_no = '';
            $assign_to_driver_date = null;
            if (isset($datas['supplier_id']) && !empty($datas['supplier_id']) && isset($datas['driver_id']) && !empty($datas['driver_id'])) {
                $assign_to_driver_by = Auth::user()->id;
                $supplier_id = $datas['supplier_id'];
                $driver_id = $datas['driver_id'];
                $vehicle_registration_no = isset($datas['vehicle_registration_no']) ? $datas['vehicle_registration_no'] : '';
                $assign_to_driver_date = date('Y-m-d H:i:s');
            }
            $sql = DB::table('tbl_booking')
                ->where('id', $id)
                ->update([
                    'assign_to_driver_by' => $assign_to_driver_by,
                    'supplier_id' => $supplier_id,
                    'driver_id' => $driver_id,
                    'vehicle_registration_no' => $vehicle_registration_no,
                    'assign_to_driver_date' => $assign_to_driver_date
                ]);
        }
        return $sql;
    }
    public function editAdminAssignToDriverDescription($datas, $id)
    {
        if (in_array(Auth::user()->role_id, [1, 2, 6])) {
            $email_description = '';
            if (isset($datas['supplier_id']) && !empty($datas['supplier_id']) && isset($datas['driver_id']) && !empty($datas['driver_id'])) {
                $email_description = isset($datas['email_description']) ? $datas['email_description'] : '';
            }
            $sql = DB::table('tbl_booking')
                ->where('id', $id)
                ->update([
                    'email_description' => $email_description
                ]);
        }
        return $sql;
    }

    public function editSupplierAssignToDriver($datas, $id)
    {
        $sql = '';
        if (in_array(Auth::user()->role_id, [5])) {
            $supplier_id = null;
            $driver_id = null;
            $vehicle_registration_no = '';
            $assign_to_driver_date = null;
            if (isset($datas['driver_id']) && !empty($datas['driver_id'])) {
                $assign_to_driver_by = Auth::user()->id;
                $supplier_id = Auth::user()->id;
                $driver_id = $datas['driver_id'];
                $vehicle_registration_no = isset($datas['vehicle_registration_no']) ? $datas['vehicle_registration_no'] : '';
                $assign_to_driver_date = date('Y-m-d H:i:s');
            }
            $sql = DB::table('tbl_booking')
                ->where('id', $id)
                ->update([
                    'assign_to_driver_by' => $assign_to_driver_by,
                    'supplier_id' => $supplier_id,
                    'driver_id' => $driver_id,
                    'vehicle_registration_no' => $vehicle_registration_no,
                    'assign_to_driver_date' => $assign_to_driver_date
                ]);
        }
        return $sql;
    }

    public function adminSupplierDriverDispatchStatus($datas, $id)
    {
        if (in_array(Auth::user()->role_id, [1, 2, 6, 5])) {
            $sql = DB::table('tbl_booking')
                ->where('id', $id)
                ->update([
                    'driver_dispatch_by' => Auth::user()->id,
                    'driver_dispatch_by_role_id' => Auth::user()->role_id,
                    'driver_process_status_id' => isset($datas['driver_process_status_id']) ? $datas['driver_process_status_id'] : '',
                    'driver_dispatch_date' => date('Y-m-d H:i:s')
                ]);
        }
        return $sql;
    }
    public function adminSupplierDriverStatusEmailData($datas, $id)
    {
        if (in_array(Auth::user()->role_id, [1, 2, 6, 5])) {
            $sql = DB::table('tbl_booking')
                ->where('id', $id)
                ->update([
                    'email_description' => isset($datas['email_description']) ? $datas['email_description'] : ''
                ]);
        }
        return $sql;
    }

    public function editDriverStatus($datas, $id)
    {
        if (in_array(Auth::user()->role_id, [1, 2, 6, 4])) {
            $sql = DB::table('tbl_booking')
                ->where('id', $id)
                ->update([
                    // 'additional_stop' => isset($additional_stop) ? $additional_stop : 'No',
                    // 'additional_stop_location' => isset($additional_stop_location) ? $additional_stop_location : '',
                    'driver_process_status_id' => isset($datas['driver_process_status_id']) ? $datas['driver_process_status_id'] : '',
                    // 'extra_charge_request' => isset($extra_charge_request) ? $extra_charge_request : '',
                    // 'driver_issues' => isset($datas['driver_issues']) ? $datas['driver_issues'] : '',
                ]);
        }
        return $sql;
    }

    public function saveDriverLocationTrack($datas)
    {
        //    dd($datas);
        $sql = DB::table('tbl_booking_driver_location_track')->insertGetId([
            'user_id' => isset($datas['user_id']) ? $datas['user_id'] : '',
            'booking_id' => isset($datas['booking_id']) ? $datas['booking_id'] : '',
            'driver_process_status_id' => isset($datas['driver_process_status_id']) ? $datas['driver_process_status_id'] : '',
            'ip_address' => isset($datas['ip_address']) ? $datas['ip_address'] : '',
            'country_name' => isset($datas['country_name']) ? $datas['country_name'] : '',
            'country_code' => isset($datas['country_code']) ? $datas['country_code'] : '',
            'region_code' => isset($datas['region_code']) ? $datas['region_code'] : '',
            'region_name' => isset($datas['region_name']) ? $datas['region_name'] : '',
            'city_name' => isset($datas['city_name']) ? $datas['city_name'] : '',
            'zipcode' => isset($datas['zipcode']) ? $datas['zipcode'] : '',
            'latitude' => isset($datas['latitude']) ? $datas['latitude'] : '',
            'longitude' => isset($datas['longitude']) ? $datas['longitude'] : '',
            'area_code' => isset($datas['area_code']) ? $datas['area_code'] : '',
            'agent_platform' => isset($datas['agent_platform']) ? $datas['agent_platform'] : '',
            'agent_device' => isset($datas['agent_device']) ? $datas['agent_device'] : '',
            'agent_platform_version' => isset($datas['agent_platform_version']) ? $datas['agent_platform_version'] : '',
            'agent_browser' => isset($datas['agent_browser']) ? $datas['agent_browser'] : '',
            'agent_browser_version' => isset($datas['agent_browser_version']) ? $datas['agent_browser_version'] : '',
            // 'agent_device' => isset($datas['agent_device'])?$datas['agent_device']:'',
            'status_changed_datetime' => date('Y-m-d H:i:s')
        ]);
        return $sql;
    }

    public function saveDriverStatusTrack($datas)
    {
        //    dd($datas);
        $sql = DB::table('tbl_booking_driver_status_change_history')->insertGetId([
            'user_id' => isset($datas['user_id']) ? $datas['user_id'] : '',
            'booking_id' => isset($datas['booking_id']) ? $datas['booking_id'] : '',
            'driver_process_status_id' => isset($datas['driver_process_status_id']) ? $datas['driver_process_status_id'] : '',
            'ip_address' => isset($datas['ip_address']) ? $datas['ip_address'] : '',
            'status_changed_datetime' => date('Y-m-d H:i:s')
        ]);
        return $sql;
    }

    public function saveDriverMessage($current_id, $datas)
    {
        //    dd($datas);
        $sql = DB::table('tbl_booking_driver_message')->insert([
            'user_id' => isset($datas['user_id']) ? $datas['user_id'] : '',
            'booking_id' => isset($datas['booking_id']) ? $datas['booking_id'] : '',
            'booking_driver_location_track_id' => isset($current_id) ? $current_id : '',
            'driver_process_status_id' => isset($datas['driver_process_status_id']) ? $datas['driver_process_status_id'] : '',
            'message' => isset($datas['message']) ? $datas['message'] : '',
            'message_date' => date('Y-m-d H:i:s')
        ]);
        return $sql;
    }

    // start of additionalStop
    public function additionalStop($ids, $driver_process_status_ids, $additional_stop_location)
    {
        if (in_array(Auth::user()->role_id, [1, 2, 6, 4])) {
            $bookingSel = self::bookingSel($ids);
            if (isset($bookingSel->additional_stop_location_main) && !empty($bookingSel->additional_stop_location_main)) {
                $more_additional_stop_location_main = $bookingSel->additional_stop_location_main . ', ' . $additional_stop_location;
            } else {
                $more_additional_stop_location_main = $additional_stop_location;
            }
            $sql = DB::table('tbl_booking')
                ->where('id', $ids)
                ->update([
                    'additional_stop' => 'Yes',
                    'additional_stop_location_main' => isset($more_additional_stop_location_main) ? $more_additional_stop_location_main : '',
                    'driver_process_status_id' => isset($driver_process_status_ids) ? $driver_process_status_ids : '',
                ]);
        }
        return $sql;
    } // end of additionalStop

    public static function driverMessageSel($driver_id, $booking_id, $driver_process_status_id)
    {
        $sql = DB::table('tbl_booking_driver_message as bdm');
        $sql = $sql->where('bdm.user_id', $driver_id);
        $sql = $sql->where('bdm.booking_id', $booking_id);
        $sql = $sql->where('bdm.driver_process_status_id', $driver_process_status_id);
        $sql = $sql->orderBy('bdm.id', 'desc');
        $sql = $sql->first();
        return $sql;
    }

    public function updateSupplierChargeAmount(
        $id,
        $admin_ids,
        $supplier_charge_amt,
        $supplier_tolls_amt,
        $supplier_parking_amt,
        $driver_charges
    ) {
        DB::table('tbl_booking')
            ->where('id', $id)
            // ->where('confirm_by', $admin_ids)
            ->update([
                'supplier_charge_amt' => $supplier_charge_amt,
                // 'supplier_tolls_amt' => isset($supplier_tolls_amt)?$supplier_tolls_amt:0,
                // 'supplier_parking_amt' => isset($supplier_parking_amt)?$supplier_parking_amt:0,

                'driver_waiting_charge_amt_title' => isset($driver_charges['driver_waiting_charge_amt_title']) ? $driver_charges['driver_waiting_charge_amt_title'] : '',
                'driver_waiting_charge_amt' => isset($driver_charges['driver_waiting_charge_amt']) ? $driver_charges['driver_waiting_charge_amt'] : 0,
                'driver_additional_amt_title' => isset($driver_charges['driver_additional_amt_title']) ? $driver_charges['driver_additional_amt_title'] : '',
                'driver_additional_amt' => isset($driver_charges['driver_additional_amt']) ? $driver_charges['driver_additional_amt'] : 0,
                'driver_airport_transfer_charge_title' => isset($driver_charges['driver_airport_transfer_charge_title']) ? $driver_charges['driver_airport_transfer_charge_title'] : '',
                'driver_airport_transfer_charge' => isset($driver_charges['driver_airport_transfer_charge']) ? $driver_charges['driver_airport_transfer_charge'] : 0,
                'driver_disposal_charge_title' => isset($driver_charges['driver_disposal_charge_title']) ? $driver_charges['driver_disposal_charge_title'] : '',
                'driver_disposal_charge' => isset($driver_charges['driver_disposal_charge']) ? $driver_charges['driver_disposal_charge'] : 0,
                'driver_tolls_charge_title' => isset($driver_charges['driver_tolls_charge_title']) ? $driver_charges['driver_tolls_charge_title'] : '',
                'driver_tolls_charge' => isset($driver_charges['driver_tolls_charge']) ? $driver_charges['driver_tolls_charge'] : 0,
                'driver_parking_charge_title' => isset($driver_charges['driver_parking_charge_title']) ? $driver_charges['driver_parking_charge_title'] : '',
                'driver_parking_charge' => isset($driver_charges['driver_parking_charge']) ? $driver_charges['driver_parking_charge'] : 0,
                'driver_late_night_surcharge_title' => isset($driver_charges['driver_late_night_surcharge_title']) ? $driver_charges['driver_late_night_surcharge_title'] : '',
                'driver_late_night_surcharge' => isset($driver_charges['driver_late_night_surcharge']) ? $driver_charges['driver_late_night_surcharge'] : 0,
                'driver_early_morning_surcharge_title' => isset($driver_charges['driver_early_morning_surcharge_title']) ? $driver_charges['driver_early_morning_surcharge_title'] : '',
                'driver_early_morning_surcharge' => isset($driver_charges['driver_early_morning_surcharge']) ? $driver_charges['driver_early_morning_surcharge'] : 0,
                'driver_other_charge_title' => isset($driver_charges['driver_other_charge_title']) ? $driver_charges['driver_other_charge_title'] : '',
                'driver_other_charge' => isset($driver_charges['driver_other_charge']) ? $driver_charges['driver_other_charge'] : 0,
                'driver_tax_title' => isset($driver_charges['driver_tax_title']) ? $driver_charges['driver_tax_title'] : '',
                'driver_tax' => isset($driver_charges['driver_tax']) ? $driver_charges['driver_tax'] : 0
            ]);
        return $supplier_charge_amt;
    }
    public function updateDriverChargeAmount($id, $admin_ids, $driver_waiting_charge_amt_title, $driver_waiting_charge_amt, $driver_additional_amt_title, $driver_additional_amt, $driver_airport_transfer_charge_title, $driver_airport_transfer_charge, $driver_disposal_charge_title, $driver_disposal_charge, $driver_tolls_charge_title, $driver_tolls_charge, $driver_parking_charge_title, $driver_parking_charge, $driver_late_night_surcharge_title, $driver_late_night_surcharge, $driver_early_morning_surcharge_title, $driver_early_morning_surcharge, $driver_other_charge_title, $driver_other_charge, $driver_tax_title, $driver_tax)
    {
        DB::table('tbl_booking')
            ->where('id', $id)
            // ->where('confirm_by', $admin_ids)
            ->update([
                'driver_waiting_charge_amt_title' => $driver_waiting_charge_amt_title,
                'driver_waiting_charge_amt' => $driver_waiting_charge_amt,
                'driver_additional_amt_title' => $driver_additional_amt_title,
                'driver_additional_amt' => $driver_additional_amt,
                'driver_airport_transfer_charge_title' => $driver_airport_transfer_charge_title,
                'driver_airport_transfer_charge' => $driver_airport_transfer_charge,
                'driver_disposal_charge_title' => $driver_disposal_charge_title,
                'driver_disposal_charge' => $driver_disposal_charge,
                'driver_tolls_charge_title' => $driver_tolls_charge_title,
                'driver_tolls_charge' => $driver_tolls_charge,
                'driver_parking_charge_title' => $driver_parking_charge_title,
                'driver_parking_charge' => $driver_parking_charge,
                'driver_late_night_surcharge_title' => $driver_late_night_surcharge_title,
                'driver_late_night_surcharge' => $driver_late_night_surcharge,
                'driver_early_morning_surcharge_title' => $driver_early_morning_surcharge_title,
                'driver_early_morning_surcharge' => $driver_early_morning_surcharge,
                'driver_other_charge_title' => $driver_other_charge_title,
                'driver_other_charge' => $driver_other_charge,
                'driver_tax_title' => $driver_tax_title,
                'driver_tax' => $driver_tax
            ]);
        return $driver_waiting_charge_amt;
    }

    public function updateAdminChargeAmount($id, $admin_ids, $partner_id, $admin_charge_amt, $driver_charges)
    {
        DB::table('tbl_booking')
            ->where('id', $id)
            // ->where('confirm_by', $admin_ids)
            // ->where('partner_id', $partner_id)
            ->update([
                'admin_charge_amt' => $admin_charge_amt,
                'supplier_charge_amt' => isset($driver_charges['supplier_charge_amt']) ? $driver_charges['supplier_charge_amt'] : 0,

                'driver_waiting_charge_amt_title' => isset($driver_charges['driver_waiting_charge_amt_title']) ? $driver_charges['driver_waiting_charge_amt_title'] : '',
                'driver_waiting_charge_amt' => isset($driver_charges['driver_waiting_charge_amt']) ? $driver_charges['driver_waiting_charge_amt'] : 0,
                'driver_additional_amt_title' => isset($driver_charges['driver_additional_amt_title']) ? $driver_charges['driver_additional_amt_title'] : '',
                'driver_additional_amt' => isset($driver_charges['driver_additional_amt']) ? $driver_charges['driver_additional_amt'] : 0,
                'driver_airport_transfer_charge_title' => isset($driver_charges['driver_airport_transfer_charge_title']) ? $driver_charges['driver_airport_transfer_charge_title'] : '',
                'driver_airport_transfer_charge' => isset($driver_charges['driver_airport_transfer_charge']) ? $driver_charges['driver_airport_transfer_charge'] : 0,
                'driver_disposal_charge_title' => isset($driver_charges['driver_disposal_charge_title']) ? $driver_charges['driver_disposal_charge_title'] : '',
                'driver_disposal_charge' => isset($driver_charges['driver_disposal_charge']) ? $driver_charges['driver_disposal_charge'] : 0,
                'driver_tolls_charge_title' => isset($driver_charges['driver_tolls_charge_title']) ? $driver_charges['driver_tolls_charge_title'] : '',
                'driver_tolls_charge' => isset($driver_charges['driver_tolls_charge']) ? $driver_charges['driver_tolls_charge'] : 0,
                'driver_parking_charge_title' => isset($driver_charges['driver_parking_charge_title']) ? $driver_charges['driver_parking_charge_title'] : '',
                'driver_parking_charge' => isset($driver_charges['driver_parking_charge']) ? $driver_charges['driver_parking_charge'] : 0,
                'driver_late_night_surcharge_title' => isset($driver_charges['driver_late_night_surcharge_title']) ? $driver_charges['driver_late_night_surcharge_title'] : '',
                'driver_late_night_surcharge' => isset($driver_charges['driver_late_night_surcharge']) ? $driver_charges['driver_late_night_surcharge'] : 0,
                'driver_early_morning_surcharge_title' => isset($driver_charges['driver_early_morning_surcharge_title']) ? $driver_charges['driver_early_morning_surcharge_title'] : '',
                'driver_early_morning_surcharge' => isset($driver_charges['driver_early_morning_surcharge']) ? $driver_charges['driver_early_morning_surcharge'] : 0,
                'driver_other_charge_title' => isset($driver_charges['driver_other_charge_title']) ? $driver_charges['driver_other_charge_title'] : '',
                'driver_other_charge' => isset($driver_charges['driver_other_charge']) ? $driver_charges['driver_other_charge'] : 0,
                'driver_tax_title' => isset($driver_charges['driver_tax_title']) ? $driver_charges['driver_tax_title'] : '',
                'driver_tax' => isset($driver_charges['driver_tax']) ? $driver_charges['driver_tax'] : 0
            ]);
        return $admin_charge_amt;
    }

    public function updateAdminNote($id, $admin_ids, $partner_id, $admin_note)
    {
        DB::table('tbl_booking')
            ->where('id', $id)
            // ->where('confirm_by', $admin_ids)
            // ->where('partner_id', $partner_id)
            ->update([
                'admin_note' => $admin_note
            ]);
        return $admin_note;
    }

    public function updateAdminPaymentStatus($id, $admin_ids, $partner_id, $payment_status_check)
    {
        if (in_array(Auth::user()->role_id, [1, 2, 6])) {
            $payment_status_check =  $payment_status_check;
            $payment_status_updated_by = Auth::user()->id;
            $payment_status_updated_by_role_id = Globallibrary::getRoleId(Auth::user()->id);
            $payment_status_updated_date = date('Y-m-d H:i:s');
            DB::table('tbl_booking')
                ->where('id', $id)
                // ->where('confirm_by', $admin_ids)
                // ->where('partner_id', $partner_id)
                ->update([
                    'payment_status' => $payment_status_check,
                    'payment_status_updated_by' => $payment_status_updated_by,
                    'payment_status_updated_by_role_id' => $payment_status_updated_by_role_id,
                    'payment_status_updated_date' => $payment_status_updated_date
                ]);
            $payment_status = $payment_status_check;
        } else {
            $payment_status = 'No Permission to update payment status';
        }
        return $payment_status;
    }

    // start of updateStatus
    public function updateStatus($id, $status_val)
    {
        DB::table('tbl_booking')
            ->where('id', $id)
            ->update([
                'status' => $status_val
            ]);
        return $status_val;
    } // end of updateStatus

    // start of bookingDelete
    public function bookingDelete($id)
    {
        DB::table('tbl_booking_additional_stop_location')->where('booking_id', $id)->delete();
        DB::table('tbl_booking_childs')->where('booking_id', $id)->delete();
        DB::table('tbl_booking_driver_location_track')->where('booking_id', $id)->delete();
        DB::table('tbl_booking_driver_message')->where('booking_id', $id)->delete();
        DB::table('tbl_booking_driver_status_change_history')->where('booking_id', $id)->delete();
        $sql = DB::table('tbl_booking')->where('id', $id)->delete();
        return $sql;
    }
    // end of bookingDelete

    // start of delete_selected
    public function delete_selected($selected_row)
    {
        foreach ($selected_row as $key => $val) {
            DB::table('tbl_booking_additional_stop_location')->where('booking_id', $val)->delete();
            DB::table('tbl_booking_childs')->where('booking_id', $val)->delete();
            DB::table('tbl_booking_driver_location_track')->where('booking_id', $val)->delete();
            DB::table('tbl_booking_driver_message')->where('booking_id', $val)->delete();
            DB::table('tbl_booking_driver_status_change_history')->where('booking_id', $val)->delete();
            DB::table('tbl_booking')->where('id', $val)->delete();
            $selected_id[] = $val;
        }
        return $selected_id;
    }
    // end of delete_selected


    public function locationSel($id)
    {
        $sql = DB::table('tbl_location')
            ->where('id', $id)
            ->first();
        return $sql;
    }
    public function countrycode_sel($id)
    {
        $preferredCountries = ['US', 'UK', 'FR', 'UAE', 'IT', 'JP'];

        // Get preferred country codes first
        $preferredCodes = DB::table('country_dialing_codes')
            ->whereIn('country_code', $preferredCountries)
            ->get();
        // Get the requested country code by ID
        $selectedCode = DB::table('country_dialing_codes')
            ->where('id', $id)
            ->first();

        return [
            'preferred' => $preferredCodes,
            'selected' => $selectedCode,
        ];
    }
    public function location_type_sel($id)
    {
        $sql = DB::table('tbl_location')
            ->where('id', $id)
            ->first();
        return $sql;
    }

    public function ajax_add_location($datas)
    {
        $max_display_order = DB::table('tbl_location')->orderBy('display_order', 'DESC')->first()->display_order;
        $current_id = DB::table('tbl_location')->insertGetId([
            'location_name' => isset($datas['location_name']) ? $datas['location_name'] : '',
            'latitude' => isset($datas['latitude']) ? $datas['latitude'] : '',
            'longitude' => isset($datas['longitude']) ? $datas['longitude'] : '',
            'display_order' => $max_display_order + 1,
            'status' => 1
        ]);
        return $current_id;
    }
    public function deleteAdditionalLocation($id)
    {
        $sql = DB::table('tbl_booking_additional_stop_location')->where('id', $id)->delete();
        return $sql;
    }
}
