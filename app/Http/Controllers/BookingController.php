<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Http\Requests;
use Auth;
use DB;
use Mail;
use File;
use Response;
use App\Libraries\Globallibrary;
use App\Models\Booking;
use App\Models\Vehicle_info;
use App\Models\User;
use App\Models\Body_style_type;
use App\Models\Vehicle_type;
use App\Models\Locations;
use App\Models\Page_limit;
use Input;
use Image;
use Mandrill;

use Stevebauman\Location\Facades\Location;
use Jenssegers\Agent\Agent;
use Illuminate\Support\Str;
use Carbon\Carbon;



class BookingController extends Controller
{
    private $booking;
    private $vehicle_info;
    private $body_style_type;
    private $vehicle_type;
    private $location;
    private $user;
    private $page_limit;
    public function __construct()
    {
            $this->middleware('auth');
            $this->title = "Booking";
            $this->booking = new Booking();
            $this->user = new User();
            $this->vehicle_info = new Vehicle_info();
            $this->body_style_type = new Body_style_type();
            $this->vehicle_type = new Vehicle_type();
            $this->location = new Locations();
            $this->page_limit = new Page_limit();
            $this->page_limit_default = Globallibrary::pageLimitDefault(1);
            $this->table_name = 'tbl_booking';
            $this->current_date = Globallibrary::normalCurrentDate();
            $this->current_time = Globallibrary::normalCurrentTime();
            $this->login_role_id = isset(Auth::user()->role_id) ? Auth::user()->role_id : '';
            $this->login_id = isset(Auth::user()->id) ? Auth::user()->id : '';

            $this->segment_2 = request()->segment(2);
            $this->segment_3 = request()->segment(3);
            $this->segment_4 = request()->segment(4);

            $this->agent = new Agent();


            $ipAddress = $_SERVER['REMOTE_ADDR'];
            $this->ip_address = $ipAddress;
            // $this->ip_address = '27.34.20.157';
            $this->location = Location::get($this->ip_address);

    }

    ////// START FOR BACKEND SENCTION PART /////////////



    public function supplierBooking(Request $request, $supplier_id)
    {
        // start of heading title dispaly configuration
        $datas = $request->all();
        $limit = isset($datas['limit']) ? $datas['limit'] : $this->page_limit_default;
        $data['limit'] = $limit;
        $data['title'] = $this->title;
        $data['n'] = "1";
        // end of heading title dispaly configuration
        $data['login_role_id'] = $this->login_role_id;
        $data['login_id'] = $this->login_id;

        $data['partners'] = Globallibrary::userRoleList(3);
        $data['suppliers'] = Globallibrary::userRoleList(5);
        $data['vehicles'] = Globallibrary::vehicleList();
        $data['drivers'] = Globallibrary::supplierDriverList(4, $this->login_id);
        $data['driver_process_status'] = Globallibrary::driverProcessStatusList();
        $data['datas'] = $datas;
        $data['segment_2'] = $this->segment_2;
        $data['segment_3'] = $this->segment_3;
        $data['segment_4'] = $this->segment_4;
        if (isset($this->login_role_id) && in_array($this->login_role_id, [1, 2, 6])) {
            $data['assign_to_driver_update_action'] = 'admin_assign_to_driver_update';
        } elseif (isset($this->login_role_id) && in_array($this->login_role_id, [5])) {
            $data['assign_to_driver_update_action'] = 'supplier_assign_to_driver_update';
        } else {
            $data['assign_to_driver_update_action'] = '';
        }
        $datas['supplier_id'] = isset($supplier_id) ? $supplier_id : null;
        $data['booking'] = $this->booking->bookingListing($limit, $this->segment_2, $this->segment_3, $datas);
        $data['page_limit'] = $this->page_limit->page_limitListing();


        return view('backend.booking.index', $data);
    }




    public function sendEmail($bookingSel, $additionalLocationList, $partner_info, $supplier_email, $partner_email, $super_admin_email, $admin_email, $driver_info, $driverProcessStatus, $clients_file_name, $subject, $driverMessageSel)
    {
        Mail::send('email_template.' . $clients_file_name, [
            'partner_info' => $partner_info,
            'driver_info' => $driver_info,
            'driver_process_status' => $driverProcessStatus,
            'bookingSel' => $bookingSel,
            'additionalLocationList' => $additionalLocationList,
            'driverMessageSel' => $driverMessageSel
        ], function ($message) use ($supplier_email,$partner_info, $partner_email, $super_admin_email, $admin_email, $subject) {
            $message->from(ADMIN_EMAIL_FROM, COMPANY_NAME);
            $message->to($partner_email);
            $message->cc(CC_EMAIL);
            $message->replyTo(COMPANY_EMAIL);
            $message->subject($subject);
        });

        if(isset($partner_info->multiple_email) && !empty($partner_info->multiple_email)){
            $multipleArr = Globallibrary::multipleEmailArrListing($partner_info->multiple_email);
        }else{
            $multipleArr = '';
        }
        if(isset($multipleArr) && !empty($multipleArr) && $multipleArr != null && $multipleArr != ''){
            foreach ($multipleArr as $key => $value) {
                if(isset($value) && !empty($value) && $value != null && $value != ''){
                    Mail::send('email_template.' . $clients_file_name, [
                        'partner_info' => $partner_info,
                        'driver_info' => $driver_info,
                        'driver_process_status' => $driverProcessStatus,
                        'bookingSel' => $bookingSel,
                        'additionalLocationList' => $additionalLocationList,
                        'driverMessageSel' => $driverMessageSel
                    ], function ($message) use ($value,$supplier_email,$partner_info, $partner_email, $super_admin_email, $admin_email, $subject) {
                        $message->from(ADMIN_EMAIL_FROM, COMPANY_NAME);
                        $message->to($value);
                        $message->replyTo(COMPANY_EMAIL);
                        $message->subject($subject);
                    });
                }
            }
        }

    }

    public function sendEmailCompletedJourney($datas,$bookingSel, $additionalLocationList, $partner_info, $supplier_email, $partner_email, $super_admin_email, $admin_email, $driver_info, $driverProcessStatus, $clients_file_name, $subject, $driverMessageSel,$bookingDriverLocationTrackList)
    {
        Mail::send('email_template.' . $clients_file_name, [
            'datas' => $datas,
            'partner_info' => $partner_info,
            'driver_info' => $driver_info,
            'driver_process_status' => $driverProcessStatus,
            'bookingSel' => $bookingSel,
            'additionalLocationList' => $additionalLocationList,
            'driverMessageSel' => $driverMessageSel,
            'bookingDriverLocationTrackList' => $bookingDriverLocationTrackList
        ], function ($message) use ($supplier_email, $partner_email,$partner_info, $super_admin_email, $admin_email, $subject) {
            $message->from(ADMIN_EMAIL_FROM, COMPANY_NAME);
            $message->to($partner_email);
            $message->cc(CC_EMAIL);
            $message->bcc($super_admin_email);
            $message->replyTo(COMPANY_EMAIL);
            $message->subject($subject);
        });

        if(isset($partner_info->multiple_email) && !empty($partner_info->multiple_email)){
            $multipleArr = Globallibrary::multipleEmailArrListing($partner_info->multiple_email);
        }else{
            $multipleArr = '';
        }
        if(isset($multipleArr) && !empty($multipleArr) && $multipleArr != null && $multipleArr != ''){
            foreach ($multipleArr as $key => $value) {
                if(isset($value) && !empty($value) && $value != null && $value != ''){
                    Mail::send('email_template.' . $clients_file_name, [
                        'datas' => $datas,
                        'partner_info' => $partner_info,
                        'driver_info' => $driver_info,
                        'driver_process_status' => $driverProcessStatus,
                        'bookingSel' => $bookingSel,
                        'additionalLocationList' => $additionalLocationList,
                        'driverMessageSel' => $driverMessageSel,
                        'bookingDriverLocationTrackList' => $bookingDriverLocationTrackList
                    ], function ($message) use ($value,$supplier_email, $partner_email,$partner_info, $super_admin_email, $admin_email, $subject) {
                        $message->from(ADMIN_EMAIL_FROM, COMPANY_NAME);
                        $message->to($value);
                        $message->replyTo(COMPANY_EMAIL);
                        $message->subject($subject);
                    });
                }
            }
        }

    }

    public function show_vehicle_type_list(Request $request)
    {
        return json_encode($this->vehicle_info->vehicleTypeListing($request->id));
    }
    public function show_vehicle_list(Request $request)
    {
        return json_encode($this->vehicle_info->vehicleListing($request->id));
    }
    public function show_vehicle_list_by_supplier(Request $request)
    {
        return json_encode($this->vehicle_info->vehicleInfoLisBySupplier($request->supplier_id, $request->vehicle_type_id));
    }
    public function show_vehicle_list_by_driver(Request $request)
    {
        return json_encode($this->vehicle_info->vehicleInfoLisByDriver($request->driver_id));
    }
    public function show_driver_available(Request $request)
    {
        return json_encode($this->vehicle_info->showDriverAvailable($request->pick_up_date_time, $request->supplier_id, $request->driver_id));
    }
    public function show_vehicle_registration_no_available(Request $request)
    {
        return json_encode($this->vehicle_info->checkVehicleRegistrationNoExist($request->pick_up_date_time, $request->supplier_id, $request->vehicle_registration_no));
    }

    public function show_vehicle_detail(Request $request)
    {
        return json_encode($this->vehicle_info->vehicle_infoSel($request->id));
    }

    public function show_user(Request $request)
    {
        return json_encode($this->user->userSel($request->id));
    }
    public function show_body_style_type(Request $request)
    {
        return json_encode($this->body_style_type->body_style_typeSel($request->id));
    }
    public function vehicle_sel(Request $request)
    {
        return json_encode($this->vehicle_info->vehicle_infoSel($request->id));
    }
    public function show_vehicle_type(Request $request)
    {
        return json_encode($this->vehicle_type->vehicle_typeSel($request->vehicle_type_id));
    }
    public function location_sel(Request $request)
    {
        return json_encode($this->booking->locationSel($request->id));
    }
    public function countrycode_sel(Request $request)
    {
        return json_encode($this->booking->countrycode_sel($request->id));
    }
    public function location_type_sel(Request $request)
    {
        return json_encode($this->booking->location_type_sel($request->id));
    }



    // start of Form
    public function Form(Request $request, $id = false)
    {
        // start of heading title dispaly configuration
        if ($id == false) {
            $data['title'] = $this->title . ' - Add';
            $data['btn'] = 'Add';
        } else {
            $data['title'] = $this->title . ' - Update';
            $data['btn'] = 'Update';
            $data['bookingSel'] = $this->booking->bookingSel($id);
            $data['body_style_typeSel'] = $this->body_style_type->body_style_typeSel($data['bookingSel']->body_style_type_id);
            $data['additional_location_list'] = $this->booking->additionalLocationList($id);
            $data['uri_id'] = $id;
        }
        $data['login_role_id'] = $this->login_role_id;
        $data['login_id'] = $this->login_id;
        $data['partners'] = Globallibrary::userRoleList(3);
        $data['bodyStyleType'] = Globallibrary::bodyStyleTypeList();
        $data['vehicleType'] = Globallibrary::vehicleTypeList();
        $data['vehicles'] = Globallibrary::vehicleList();
        $data['dialing_codes'] = Globallibrary::dialingCodes();
        $data['drivers'] = Globallibrary::supplierDriverList(4, $this->login_id);
        $data['driver_process_status'] = Globallibrary::driverProcessStatusList();
        $data['locations'] = Globallibrary::locationList();
        if ($request->isMethod('post')) {
            $datas = $request->all();

            $validator = Validator::make($request->all(), [
                'partner_booking_no' => 'required',
                'body_style_type_id' => 'required',
                'vehicle_type_id' => 'required',
                'pick_up_date' => 'required',
                'pick_up_time' => 'required',
                'pick_up_location_id' => 'required',
                'drop_off_location_id' => 'required',
                'no_of_passengers' => 'required',
                'c_first_name' => 'required'
            ]);

            $partner_booking_no = isset($datas['partner_booking_no']) ? $datas['partner_booking_no'] : '';
            $partner_id = isset($datas['partner_id']) ? $datas['partner_id'] : '';
            $body_style_type_id = isset($datas['body_style_type_id']) ? $datas['body_style_type_id'] : '';
            $vehicle_type_id = isset($datas['vehicle_type_id']) ? $datas['vehicle_type_id'] : '';
            $vehicle_info_id = isset($datas['vehicle_info_id']) ? $datas['vehicle_info_id'] : '';
            $pick_up_date = isset($datas['pick_up_date']) ? $datas['pick_up_date'] : '';
            $pick_up_time = isset($datas['pick_up_time']) ? $datas['pick_up_time'] : '';
            $pick_up_date_time = isset($datas['pick_up_date']) ? $datas['pick_up_date'] . ' ' . $datas['pick_up_time'] . ': 00' : '';

            $pick_up_date_time_input = Globallibrary::normalDateTimeMinFormat($datas['pick_up_date_time']);
            $current_date_time_input = Globallibrary::afterHours(date('Y-m-d H:i'),6);

            $pick_up_location_id = isset($datas['pick_up_location_id']) ? $datas['pick_up_location_id'] : '';
            $pickup_terminal = isset($datas['pickup_terminal']) ? $datas['pickup_terminal'] : '';
            $arr_flight_no = isset($datas['arr_flight_no']) ? $datas['arr_flight_no'] : '';
            $arr_flight_date = isset($datas['arr_flight_date']) ? $datas['arr_flight_date'] : '';
            $arr_flight_time = isset($datas['arr_flight_time']) ? $datas['arr_flight_time'] : '';
            $additional_stop = isset($datas['additional_stop']) ? $datas['additional_stop'] : '';
            $additional_stop_location = isset($datas['additional_stop_location_main']) ? $datas['additional_stop_location_main'] : '';
            $additional_stop_location_2 = isset($datas['additional_stop_location_2']) ? $datas['additional_stop_location_2'] : '';
            $additional_stop_location_3 = isset($datas['additional_stop_location_3']) ? $datas['additional_stop_location_3'] : '';
            $additional_stop_location_4 = isset($datas['additional_stop_location_4']) ? $datas['additional_stop_location_4'] : '';
            $additional_stop_location_5 = isset($datas['additional_stop_location_5']) ? $datas['additional_stop_location_5'] : '';
            $drop_off_location_id = isset($datas['drop_off_location_id']) ? $datas['drop_off_location_id'] : '';
            $drop_off_terminal = isset($datas['drop_off_terminal']) ? $datas['drop_off_terminal'] : '';
            $dep_flight_no = isset($datas['dep_flight_no']) ? $datas['dep_flight_no'] : '';
            $dep_flight_date = isset($datas['dep_flight_date']) ? $datas['dep_flight_date'] : '';
            $dep_flight_time = isset($datas['dep_flight_time']) ? $datas['dep_flight_time'] : '';
            $no_of_passengers = isset($datas['no_of_passengers']) ? $datas['no_of_passengers'] : '';
            $luggage_count = isset($datas['luggage_count']) ? $datas['luggage_count'] : '';
            $accessibles = isset($datas['accessibles']) ? $datas['accessibles'] : '';
            $c_title = isset($datas['c_title']) ? $datas['c_title'] : '';
            $c_first_name = isset($datas['c_first_name']) ? $datas['c_first_name'] : '';
            $c_last_name = isset($datas['c_last_name']) ? $datas['c_last_name'] : '';
            $c_display_name = isset($datas['c_display_name']) ? $datas['c_display_name'] : '';
            $dialing_code_id = isset($datas['dialing_code_id']) ? $datas['dialing_code_id'] : '';
            $c_mobile = isset($datas['c_mobile']) ? $datas['c_mobile'] : '';
            $c_email = isset($datas['c_email']) ? $datas['c_email'] : '';
            $other_request = isset($datas['other_request']) ? $datas['other_request'] : '';
            $driver_issues = isset($datas['driver_issues']) ? $datas['driver_issues'] : '';

            $request->session()->put('partner_booking_no', $partner_booking_no);
            $request->session()->put('partner_id', $partner_id);
            $request->session()->put('body_style_type_id', $body_style_type_id);
            $request->session()->put('vehicle_type_id', $vehicle_type_id);
            $request->session()->put('vehicle_info_id', $vehicle_info_id);
            $request->session()->put('pick_up_date', $pick_up_date);
            $request->session()->put('pick_up_time', $pick_up_time);
            $request->session()->put('pick_up_date_time', $pick_up_date_time);
            $request->session()->put('pick_up_location_id', $pick_up_location_id);
            $request->session()->put('pickup_terminal', $pickup_terminal);
            $request->session()->put('arr_flight_no', $arr_flight_no);
            $request->session()->put('arr_flight_date', $arr_flight_date);
            $request->session()->put('arr_flight_time', $arr_flight_time);
            $request->session()->put('additional_stop', $additional_stop);
            $request->session()->put('additional_stop_location_main', $additional_stop_location);
            $request->session()->put('additional_stop_location_2', $additional_stop_location_2);
            $request->session()->put('additional_stop_location_3', $additional_stop_location_3);
            $request->session()->put('additional_stop_location_4', $additional_stop_location_4);
            $request->session()->put('additional_stop_location_5', $additional_stop_location_5);
            $request->session()->put('drop_off_location_id', $drop_off_location_id);
            $request->session()->put('drop_off_terminal', $drop_off_terminal);
            $request->session()->put('dep_flight_no', $dep_flight_no);
            $request->session()->put('dep_flight_date', $dep_flight_date);
            $request->session()->put('dep_flight_time', $dep_flight_time);
            $request->session()->put('no_of_passengers', $no_of_passengers);
            $request->session()->put('luggage_count', $luggage_count);
            $request->session()->put('accessibles', $accessibles);
            $request->session()->put('c_title', $c_title);
            $request->session()->put('c_first_name', $c_first_name);
            $request->session()->put('c_last_name', $c_last_name);
            $request->session()->put('c_display_name', $c_display_name);
            $request->session()->put('dialing_code_id', $dialing_code_id);
            $request->session()->put('c_mobile', $c_mobile);
            $request->session()->put('c_email', $c_email);
            $request->session()->put('other_request', $other_request);
            $request->session()->put('driver_issues', $driver_issues);

            if ($id == false) {
                // if ($validator->fails()) {
                //     return redirect(ADMIN.'/booking/add')
                //         ->withErrors($validator)
                //         ->withInput()->with('error','* Signed fields are required');
                // }
                if ($datas['partner_booking_no'] == '') {
                    Globallibrary::getFlashSessionMessage('error', '', 'Please enter the booking no.');
                    return redirect(ADMIN . '/booking/add');
                }
                if ($datas['partner_id'] == '') {
                    Globallibrary::getFlashSessionMessage('error', '', 'Please select the partner');
                    return redirect(ADMIN . '/booking/add');
                }
                if ($datas['body_style_type_id'] == '') {
                    Globallibrary::getFlashSessionMessage('error', '', 'Please select the vehicle type');
                    return redirect(ADMIN . '/booking/add');
                }
                if ($datas['vehicle_type_id'] == '') {
                    Globallibrary::getFlashSessionMessage('error', '', 'Please select the car model');
                    return redirect(ADMIN . '/booking/add');
                }
                if(!in_array(Auth::user()->role_id,[1,2,6])){
                    if ($pick_up_date_time_input < $current_date_time_input) {
                        Globallibrary::getFlashSessionMessage('error', '', 'Can not select less than current date time must be greater than current date time.');
                        return redirect(ADMIN . '/booking/add');
                    }
                }

                if ($datas['pick_up_location_id'] == '') {
                    Globallibrary::getFlashSessionMessage('error', '', 'Please select the Pickup location');
                    return redirect(ADMIN . '/booking/add');
                }
                if ($datas['drop_off_location_id'] == '') {
                    Globallibrary::getFlashSessionMessage('error', '', 'Please select the Drop off location');
                    return redirect(ADMIN . '/booking/add');
                }
                // if ($datas['pick_up_location_id'] == $datas['drop_off_location_id']) {
                //     Globallibrary::getFlashSessionMessage('error', '', 'Can not choose same Pick Up Location and Drop Off Location');
                //     return redirect(ADMIN . '/booking/add');
                // }
                if ($datas['no_of_passengers'] == '') {
                    Globallibrary::getFlashSessionMessage('error', '', 'Please enter the passenger no.');
                    return redirect(ADMIN . '/booking/add');
                }
                if ($datas['c_first_name'] == '') {
                    Globallibrary::getFlashSessionMessage('error', '', 'Please enter the passenger first name.');
                    return redirect(ADMIN . '/booking/add');
                }
                if (isset($datas['c_email']) && !empty($datas['c_email']) && !Globallibrary::validEmail($datas['c_email'])) {
                    // echo "Invalid email address.";
                    Globallibrary::getFlashSessionMessage('error', '', 'Invalid email address.');
                    return redirect()->back();
                }
                if (isset($datas['c_mobile']) && !empty($datas['c_mobile']) && !Globallibrary::validMobile($datas['c_mobile']) && strlen($datas['c_mobile'])!=10) {
                    Globallibrary::getFlashSessionMessage('error', '', 'Invalid contact no.');
                    return redirect()->back();
                }
                $current_id = $this->booking->saveBooking($datas);
                $this->booking->updateBookingUnique($current_id);
                $this->booking->saveAdditionalStopLocation($datas, $current_id);

                $bookingSel = $this->booking->bookingDetail($current_id);
                if (in_array(Auth::user()->role_id, [1, 2, 3, 6])) {
                    if (isset($bookingSel) && $bookingSel->confirm_status == 'No') {
                        $subject = 'New Booking Request From Partner';
                        $clients_file_name = 'clients_admin_pending_status';
                        $confirm_status = 'No';
                        $bookingSel = $this->booking->bookingDetail($bookingSel->id);
                        $additionalLocationList = $this->booking->additionalLocationList($bookingSel->id);
                        $partner_info = Globallibrary::getUserSel($bookingSel->partner_id);
                        $super_admin_info = Globallibrary::getUserSel(1);
                        $admin_info = Globallibrary::getUserSel(2);
                        // self::sendEmailBookingRequest($bookingSel, $additionalLocationList, $partner_info, $partner_info->email, $super_admin_info->email, $admin_info->email, $confirm_status, $clients_file_name, $subject);
                    }
                }

                $request->session()->forget('partner_booking_no');
                $request->session()->forget('body_style_type_id');
                $request->session()->forget('vehicle_type_id');
                $request->session()->forget('vehicle_info_id');
                $request->session()->forget('pick_up_date');
                $request->session()->forget('pick_up_time');
                $request->session()->forget('pick_up_date_time');
                $request->session()->forget('pick_up_location_id');
                $request->session()->forget('pickup_terminal');
                $request->session()->forget('arr_flight_no');
                $request->session()->forget('arr_flight_date');
                $request->session()->forget('arr_flight_time');
                $request->session()->forget('additional_stop');
                $request->session()->forget('additional_stop_location_main');
                $request->session()->forget('additional_stop_location_2');
                $request->session()->forget('additional_stop_location_3');
                $request->session()->forget('additional_stop_location_4');
                $request->session()->forget('additional_stop_location_5');
                $request->session()->forget('drop_off_location_id');
                $request->session()->forget('drop_off_terminal');
                $request->session()->forget('dep_flight_no');
                $request->session()->forget('dep_flight_date');
                $request->session()->forget('dep_flight_time');
                $request->session()->forget('no_of_passengers');
                $request->session()->forget('luggage_count');
                $request->session()->forget('accessibles');
                $request->session()->forget('c_title');
                $request->session()->forget('c_first_name');
                $request->session()->forget('c_last_name');
                $request->session()->forget('c_display_name');
                $request->session()->forget('dialing_code_id');
                $request->session()->forget('c_mobile');
                $request->session()->forget('c_email');
                $request->session()->forget('other_request');
                $request->session()->forget('driver_issues');

                Globallibrary::getFlashSessionMessage('success', '', 'Added "' . $datas['c_first_name'] . '" successfully');
            } else {
                if ($datas['partner_booking_no'] == '') {
                    Globallibrary::getFlashSessionMessage('error', '', 'Please enter the booking no.');
                    return redirect(ADMIN . '/booking/edit/' . $id);
                }
                if ($datas['partner_id'] == '') {
                    Globallibrary::getFlashSessionMessage('error', '', 'Please select the partner');
                    return redirect(ADMIN . '/booking/edit/' . $id);
                }
                if ($datas['body_style_type_id'] == '') {
                    Globallibrary::getFlashSessionMessage('error', '', 'Please select the vehicle type and all * Signed fields are required');
                    return redirect(ADMIN . '/booking/edit/' . $id);
                }
                if ($datas['vehicle_type_id'] == '') {
                    Globallibrary::getFlashSessionMessage('error', '', 'Please select the car model and all * Signed fields are required');
                    return redirect(ADMIN . '/booking/edit/' . $id);
                }
                if(!in_array(Auth::user()->role_id,[1,2,6])){
                    if ($pick_up_date_time_input < $current_date_time_input) {
                        Globallibrary::getFlashSessionMessage('error', '', 'Can not select less than current date time must be greater than current date time.');
                        return redirect(ADMIN . '/booking/edit/' . $id);
                    }
                }
                if ($datas['pick_up_location_id'] == '') {
                    Globallibrary::getFlashSessionMessage('error', '', 'Please select the Pickup location and all * Signed fields are required');
                    return redirect(ADMIN . '/booking/edit/' . $id);
                }
                if ($datas['drop_off_location_id'] == '') {
                    Globallibrary::getFlashSessionMessage('error', '', 'Please select the Dropoff location and all * Signed fields are required');
                    return redirect(ADMIN . '/booking/edit/' . $id);
                }
                if ($datas['no_of_passengers'] == '') {
                    Globallibrary::getFlashSessionMessage('error', '', 'Please enter the passenger no. and all * Signed fields are required');
                    return redirect(ADMIN . '/booking/edit/' . $id);
                }
                if ($datas['c_first_name'] == '') {
                    Globallibrary::getFlashSessionMessage('error', '', 'Please enter the passenger first name. and all * Signed fields are required');
                    return redirect(ADMIN . '/booking/edit/' . $id);
                }
                if (isset($datas['c_mobile']) && !empty($datas['c_mobile']) && !Globallibrary::validMobile($datas['c_mobile']) && strlen($datas['c_mobile'])!=10) {
                    Globallibrary::getFlashSessionMessage('error', '', 'Invalid contact no.');
                    return redirect()->back();
                }
                $this->booking->editBooking($datas, $id);
                // $this->booking->updateBookingUnique($id);
                $this->booking->saveAdditionalStopLocation($datas, $id);
                $bookingSel = $this->booking->bookingDetail($id);
                if (in_array(Auth::user()->role_id, [1, 2, 3, 6])) {
                    if (isset($bookingSel) && $bookingSel->confirm_status == 'No') {
                        $bookingSel = $this->booking->bookingDetail($bookingSel->id);
                        $subject = 'Booking Modified Request - '.$bookingSel->booking_no;
                        $clients_file_name = 'clients_admin_pending_status';
                        $confirm_status = 'No';

                        $additionalLocationList = $this->booking->additionalLocationList($bookingSel->id);
                        $partner_info = Globallibrary::getUserSel($bookingSel->partner_id);
                        $super_admin_info = Globallibrary::getUserSel(1);
                        $admin_info = Globallibrary::getUserSel(2);
                        // self::sendEmailBookingRequest($bookingSel, $additionalLocationList, $partner_info, $partner_info->email, $super_admin_info->email, $admin_info->email, $confirm_status, $clients_file_name, $subject);

                        if(isset($bookingSel->supplier_id) && !empty($bookingSel->supplier_id)){
                            $supplier_email = Globallibrary::getUserSel($bookingSel->supplier_id)->email;
                            $clients_file_name_for_supplier = 'clients_admin_pending_status_for_supplier';
                            if(isset($supplier_email) && !empty($supplier_email)){
                                // self::sendEmailToSupplierBookingRequest($bookingSel, $additionalLocationList, $partner_info,$supplier_email, $partner_info->email, $super_admin_info->email, $admin_info->email, $confirm_status, $clients_file_name_for_supplier, $subject);
                            }
                        }


                    }
                    if (isset($bookingSel) && $bookingSel->confirm_status == 'Yes') {
                        $subject = 'Booking Modified Request -'.$this->booking->bookingDetail($bookingSel->id)->booking_no;
                        $clients_file_name = 'clients_admin_pending_status';
                        $confirm_status = 'Yes';
                        $bookingSel = $this->booking->bookingDetail($bookingSel->id);
                        $additionalLocationList = $this->booking->additionalLocationList($bookingSel->id);
                        $partner_info = Globallibrary::getUserSel($bookingSel->partner_id);
                        $super_admin_info = Globallibrary::getUserSel(1);
                        $admin_info = Globallibrary::getUserSel(2);
                        // self::sendEmailBookingRequest($bookingSel, $additionalLocationList, $partner_info, $partner_info->email, $super_admin_info->email, $admin_info->email, $confirm_status, $clients_file_name, $subject);

                        if(isset($bookingSel->supplier_id) && !empty($bookingSel->supplier_id)){
                                $supplier_email = Globallibrary::getUserSel($bookingSel->supplier_id)->email;
                                $clients_file_name_for_supplier = 'clients_admin_pending_status_for_supplier';
                                if(isset($supplier_email) && !empty($supplier_email)){
                                    // self::sendEmailToSupplierBookingRequest($bookingSel, $additionalLocationList, $partner_info,$supplier_email, $partner_info->email, $super_admin_info->email, $admin_info->email, $confirm_status, $clients_file_name_for_supplier, $subject);
                                }
                        }
                    }
                }

                $request->session()->forget('partner_booking_no');
                $request->session()->forget('partner_id');
                $request->session()->forget('body_style_type_id');
                $request->session()->forget('vehicle_type_id');
                $request->session()->forget('vehicle_info_id');
                $request->session()->forget('pick_up_date');
                $request->session()->forget('pick_up_time');
                $request->session()->forget('pick_up_date_time');
                $request->session()->forget('pick_up_location_id');
                $request->session()->forget('pickup_terminal');
                $request->session()->forget('arr_flight_no');
                $request->session()->forget('arr_flight_date');
                $request->session()->forget('arr_flight_time');
                $request->session()->forget('additional_stop');
                $request->session()->forget('additional_stop_location_main');
                $request->session()->forget('additional_stop_location_2');
                $request->session()->forget('additional_stop_location_3');
                $request->session()->forget('additional_stop_location_4');
                $request->session()->forget('additional_stop_location_5');
                $request->session()->forget('drop_off_location_id');
                $request->session()->forget('drop_off_terminal');
                $request->session()->forget('dep_flight_no');
                $request->session()->forget('dep_flight_date');
                $request->session()->forget('dep_flight_time');
                $request->session()->forget('no_of_passengers');
                $request->session()->forget('luggage_count');
                $request->session()->forget('accessibles');
                $request->session()->forget('c_title');
                $request->session()->forget('c_first_name');
                $request->session()->forget('c_last_name');
                $request->session()->forget('c_display_name');
                $request->session()->forget('dialing_code_id');
                $request->session()->forget('c_mobile');
                $request->session()->forget('c_email');
                $request->session()->forget('other_request');
                $request->session()->forget('driver_issues');

                Globallibrary::getFlashSessionMessage('success', '', 'Updated "' . $datas['c_first_name'] . '" successfully');
            }
            return redirect(ADMIN . '/booking/pending');
        }
        // end of heading title dispaly configuration
        return view('backend.booking.form', $data);
    }
    // end of form

    public function Update(Request $request, $id = false)
    {
        // start of heading title dispaly configuration
        if ($request->isMethod('post')) {
            $datas = $request->all();
            $validator = Validator::make($request->all(), [
                'body_style_type_id' => 'required',
                'vehicle_type_id' => 'required',
                'pick_up_date' => 'required',
                'pick_up_time' => 'required',
                'pick_up_location_id' => 'required',
                'drop_off_location_id' => 'required',
                'no_of_passengers' => 'required',
                'c_first_name' => 'required',
                'c_last_name' => 'required'
            ]);
            if ($datas['partner_booking_no'] == '') {
                Globallibrary::getFlashSessionMessage('error', '', 'Please enter the booking no.');
                return redirect(ADMIN . '/booking/edit/' . $id);
            }
            if ($datas['partner_id'] == '') {
                Globallibrary::getFlashSessionMessage('error', '', 'Please select the partner');
                return redirect(ADMIN . '/booking/edit/' . $id);
            }
            if ($datas['body_style_type_id'] == '') {
                Globallibrary::getFlashSessionMessage('error', '', 'Please select the vehicle type and all * Signed fields are required');
                return redirect(ADMIN . '/booking/edit/' . $id);
            }
            if ($datas['vehicle_type_id'] == '') {
                Globallibrary::getFlashSessionMessage('error', '', 'Please select the car model and all * Signed fields are required');
                return redirect(ADMIN . '/booking/edit/' . $id);
            }
            $pick_up_date_time_input = Globallibrary::normalDateTimeMinFormat($datas['pick_up_date_time']);
            $current_date_time_input = Globallibrary::afterHours(date('Y-m-d H:i'),6);


            if(!in_array(Auth::user()->role_id,[1,2,6])){
                if ($pick_up_date_time_input < $current_date_time_input) {
                    Globallibrary::getFlashSessionMessage('error', '', 'Can not select less than current date time must be greater than current date time.');
                    return redirect(ADMIN . '/booking/edit/' . $id);
                }
            }
            if ($datas['pick_up_location_id'] == '') {
                Globallibrary::getFlashSessionMessage('error', '', 'Please select the Pickup location and all * Signed fields are required');
                return redirect(ADMIN . '/booking/edit/' . $id);
            }
            if ($datas['drop_off_location_id'] == '') {
                Globallibrary::getFlashSessionMessage('error', '', 'Please select the Dropoff location and all * Signed fields are required');
                return redirect(ADMIN . '/booking/edit/' . $id);
            }
            if ($datas['no_of_passengers'] == '') {
                Globallibrary::getFlashSessionMessage('error', '', 'Please enter the passenger no. and all * Signed fields are required');
                return redirect(ADMIN . '/booking/edit/' . $id);
            }
            if ($datas['c_first_name'] == '') {
                Globallibrary::getFlashSessionMessage('error', '', 'Please enter the passenger first name. and all * Signed fields are required');
                return redirect(ADMIN . '/booking/edit/' . $id);
            }
            if (isset($datas['c_email']) && !empty($datas['c_email']) && !Globallibrary::validEmail($datas['c_email'])) {

                Globallibrary::getFlashSessionMessage('error', '', 'Invalid email address.');
                return redirect()->back();
            }
            if (isset($datas['c_mobile']) && !empty($datas['c_mobile']) && !Globallibrary::validMobile($datas['c_mobile']) && strlen($datas['c_mobile'])!=10) {
                Globallibrary::getFlashSessionMessage('error', '', 'Invalid contact no.');
                return redirect()->back();
            }


            $this->booking->updateBooking($datas, $id);
            // $this->booking->saveAdditionalStopLocation($datas,$id);
            $bookingSel = $this->booking->bookingDetail($id);
            if (in_array(Auth::user()->role_id, [1, 2, 6])) {
                if (isset($bookingSel) && $bookingSel->confirm_status == 'Yes') {
                    $subject = 'Booking Confirmed By Momento jP -'.$this->booking->bookingDetail($bookingSel->id)->booking_no;
                    $clients_file_name = 'clients_admin_confirm_status';
                    $clients_file_name_check = 'clients_admin_confirm_status_check';
                    $confirm_status = $datas['confirm_status'];
                    $bookingSel = $this->booking->bookingDetail($id);
                    $additionalLocationList = $this->booking->additionalLocationList($id);
                    $partner_info = Globallibrary::getUserSel($bookingSel->partner_id);
                    $super_admin_info = Globallibrary::getUserSel(1);
                    $admin_info = Globallibrary::getUserSel(2);
                    // self::sendEmailConfirmStatus($bookingSel, $additionalLocationList, $partner_info, $partner_info->email, $super_admin_info->email, $admin_info->email, $confirm_status, $clients_file_name, $subject);
                    // self::sendEmailConfirmStatusCheck($bookingSel, $additionalLocationList, $partner_info, $partner_info->email, $super_admin_info->email, $admin_info->email, $confirm_status, $clients_file_name_check, $subject);
                }
                if (isset($bookingSel) && $bookingSel->confirm_status == 'Cancel') {
                    $subject = 'Booking Cancel By Momento jP -'.$this->booking->bookingDetail($bookingSel->id)->booking_no;
                    $clients_file_name = 'clients_admin_cancel_status';
                    $clients_file_name_check = 'clients_admin_confirm_status_check';
                    $confirm_status = $datas['confirm_status'];
                    $bookingSel = $this->booking->bookingDetail($id);
                    $additionalLocationList = $this->booking->additionalLocationList($id);
                    $partner_info = Globallibrary::getUserSel($bookingSel->partner_id);
                    $super_admin_info = Globallibrary::getUserSel(1);
                    $admin_info = Globallibrary::getUserSel(2);
                    // self::sendEmailConfirmStatus($bookingSel, $additionalLocationList, $partner_info, $partner_info->email, $super_admin_info->email, $admin_info->email, $confirm_status, $clients_file_name, $subject);
                    // self::sendEmailConfirmStatusCheck($bookingSel, $additionalLocationList, $partner_info, $partner_info->email, $super_admin_info->email, $admin_info->email, $confirm_status, $clients_file_name_check, $subject);
                }
            }
                $request->session()->forget('partner_booking_no');
                $request->session()->forget('body_style_type_id');
                $request->session()->forget('vehicle_type_id');
                $request->session()->forget('vehicle_info_id');
                $request->session()->forget('pick_up_date');
                $request->session()->forget('pick_up_time');
                $request->session()->forget('pick_up_date_time');
                $request->session()->forget('pick_up_location_id');
                $request->session()->forget('pickup_terminal');
                $request->session()->forget('arr_flight_no');
                $request->session()->forget('arr_flight_date');
                $request->session()->forget('arr_flight_time');
                $request->session()->forget('additional_stop');
                $request->session()->forget('additional_stop_location_main');
                $request->session()->forget('additional_stop_location_2');
                $request->session()->forget('additional_stop_location_3');
                $request->session()->forget('additional_stop_location_4');
                $request->session()->forget('additional_stop_location_5');
                $request->session()->forget('drop_off_location_id');
                $request->session()->forget('drop_off_terminal');
                $request->session()->forget('dep_flight_no');
                $request->session()->forget('dep_flight_date');
                $request->session()->forget('dep_flight_time');
                $request->session()->forget('no_of_passengers');
                $request->session()->forget('luggage_count');
                $request->session()->forget('accessibles');
                $request->session()->forget('c_title');
                $request->session()->forget('c_first_name');
                $request->session()->forget('c_last_name');
                $request->session()->forget('c_display_name');
                $request->session()->forget('dialing_code_id');
                $request->session()->forget('c_mobile');
                $request->session()->forget('c_email');
                $request->session()->forget('other_request');
                $request->session()->forget('driver_issues');

            Globallibrary::getFlashSessionMessage('success', '', 'Booking "' . $bookingSel->confirm_status . '" successfully');
            return redirect(ADMIN . '/booking/pending');
        }
    }

    public function UpdateEmailDescription(Request $request, $id = false)
    {
        // start of heading title dispaly configuration
        if ($request->isMethod('post')) {
            $datas = $request->all();
            $validator = Validator::make($request->all(), [
                'email_description' => 'required',
                'confirm_status' => 'required'
            ]);
            if ($validator->fails()) {
                return redirect(ADMIN . '/booking/pending')
                    ->withErrors($validator)
                    ->withInput();
            }
            $this->booking->editAdminConfirmStatus($datas, $id);
            $this->booking->updateBookingEmailDescriptionData($datas, $id);
            // $this->booking->saveAdditionalStopLocation($datas,$id);
            $bookingSel = $this->booking->bookingDetail($id);
            $super_admin_info = Globallibrary::getUserSel(1);
            $admin_info = Globallibrary::getUserSel(2);
            if (in_array(Auth::user()->role_id, [1, 2, 3, 5,6])) {
                if (isset($bookingSel) && $bookingSel->confirm_status == 'Yes') {
                    $subject = 'Booking Confirmed By Momento jP -'.$this->booking->bookingDetail($bookingSel->id)->booking_no;
                    $clients_file_name = 'clients_admin_confirm_status';
                    $clients_file_name_check = 'clients_admin_confirm_status_check';
                    $confirm_status = $datas['confirm_status'];
                    // $bookingSel = $this->booking->bookingDetail($id);
                    $additionalLocationList = $this->booking->additionalLocationList($id);
                    $partner_info = Globallibrary::getUserSel($bookingSel->partner_id);
                    // self::sendEmailConfirmStatus($bookingSel, $additionalLocationList, $partner_info, $partner_info->email, $super_admin_info->email, $admin_info->email, $confirm_status, $clients_file_name, $subject);
                    // self::sendEmailConfirmStatusCheck($bookingSel, $additionalLocationList, $partner_info, $partner_info->email, $super_admin_info->email, $admin_info->email, $confirm_status, $clients_file_name_check, $subject);
                }
                if (isset($bookingSel) && $bookingSel->confirm_status == 'Cancel') {


                    if (in_array(Auth::user()->role_id, [1, 2, 6])) {
                        $subject = 'Booking Cancel By Momento jP -'.$this->booking->bookingDetail($bookingSel->id)->booking_no;
                        $clients_file_name = 'clients_admin_cancel_status';
                        $clients_file_name_check = 'clients_admin_confirm_status_check';
                        $confirm_status = $datas['confirm_status'];
                        // $bookingSel = $this->booking->bookingDetail($id);
                        $additionalLocationList = $this->booking->additionalLocationList($id);
                        $partner_info = Globallibrary::getUserSel($bookingSel->partner_id);
                        if(isset($bookingSel->supplier_id) && $bookingSel->supplier_id != 0 && $bookingSel->supplier_id != null){
                            $supplierInfo = Globallibrary::getUserSel($bookingSel->supplier_id);
                            // self::sendEmailConfirmStatusforSupplier($bookingSel, $additionalLocationList, $partner_info, $partner_info->email,$supplierInfo, $super_admin_info->email, $admin_info->email, $confirm_status, $clients_file_name, $subject);
                        }
                        $super_admin_info = Globallibrary::getUserSel(1);
                        $admin_info = Globallibrary::getUserSel(2);
                        // self::sendEmailConfirmStatus($bookingSel, $additionalLocationList, $partner_info, $partner_info->email, $super_admin_info->email, $admin_info->email, $confirm_status, $clients_file_name, $subject);
                        // self::sendEmailConfirmStatusCheck($bookingSel, $additionalLocationList, $partner_info, $partner_info->email, $super_admin_info->email, $admin_info->email, $confirm_status, $clients_file_name_check, $subject);
                    }
                    if (in_array(Auth::user()->role_id, [3])) {
                        $subject = 'Booking Cancel By Partner -'.$this->booking->bookingDetail($bookingSel->id)->booking_no;
                        $clients_file_name = 'clients_admin_cancel_status';
                        $clients_file_name_check = 'clients_admin_confirm_status_check';
                        $confirm_status = $datas['confirm_status'];
                        // $bookingSel = $this->booking->bookingDetail($id);
                        $additionalLocationList = $this->booking->additionalLocationList($id);
                        $partner_info = Globallibrary::getUserSel($bookingSel->partner_id);
                        if(isset($bookingSel->supplier_id) && $bookingSel->supplier_id != 0 && $bookingSel->supplier_id != null){
                            $supplierInfo = Globallibrary::getUserSel($bookingSel->supplier_id);
                            // self::sendEmailConfirmStatusforSupplier($bookingSel, $additionalLocationList, $partner_info, $partner_info->email,$supplierInfo, $super_admin_info->email, $admin_info->email, $confirm_status, $clients_file_name, $subject);
                        }
                        // self::sendEmailConfirmStatus($bookingSel, $additionalLocationList, $partner_info, $partner_info->email, $super_admin_info->email, $admin_info->email, $confirm_status, $clients_file_name, $subject);
                        // self::sendEmailConfirmStatusCheck($bookingSel, $additionalLocationList, $partner_info, $partner_info->email, $super_admin_info->email, $admin_info->email, $confirm_status, $clients_file_name_check, $subject);
                    }
                    if (in_array(Auth::user()->role_id, [5])) {
                        $subject = 'Booking Cancel By Supplier -'.$this->booking->bookingDetail($bookingSel->id)->booking_no;
                        $clients_file_name = 'clients_admin_cancel_status';
                        $clients_file_name_check = 'clients_admin_confirm_status_check';
                        $confirm_status = $datas['confirm_status'];
                        // $bookingSel = $this->booking->bookingDetail($id);
                        $additionalLocationList = $this->booking->additionalLocationList($id);
                        $partner_info = Globallibrary::getUserSel($bookingSel->partner_id);
                        if(isset($bookingSel->supplier_id) && $bookingSel->supplier_id != 0 && $bookingSel->supplier_id != null){
                            $supplierInfo = Globallibrary::getUserSel($bookingSel->supplier_id);
                            // self::sendEmailConfirmStatusforSupplier($bookingSel, $additionalLocationList, $partner_info, $partner_info->email,$supplierInfo, $super_admin_info->email, $admin_info->email, $confirm_status, $clients_file_name, $subject);
                        }
                        $super_admin_info = Globallibrary::getUserSel(1);
                        $admin_info = Globallibrary::getUserSel(2);
                        // self::sendEmailConfirmStatus($bookingSel, $additionalLocationList, $partner_info, $partner_info->email, $super_admin_info->email, $admin_info->email, $confirm_status, $clients_file_name, $subject);
                        // self::sendEmailConfirmStatusCheck($bookingSel, $additionalLocationList, $partner_info, $partner_info->email, $super_admin_info->email, $admin_info->email, $confirm_status, $clients_file_name_check, $subject);
                    }


                }
            }
            Globallibrary::getFlashSessionMessage('success', '', 'Booking "' . $bookingSel->confirm_status . '" successfully');
            if (isset($datas['confirm_status']) && $datas['confirm_status'] == 'Yes') {
                return redirect(ADMIN . '/booking/confirm');
            } elseif (isset($datas['confirm_status']) && $datas['confirm_status'] == 'No') {
                return redirect(ADMIN . '/booking/pending');
            } elseif (isset($datas['confirm_status']) && $datas['confirm_status'] == 'Cancel') {
                return redirect(ADMIN . '/booking/cancel');
            } else {
                return redirect(ADMIN . '/booking/pending');
            }
        }
    }

    // end of update
    public function adminAssignToSupplierUpdate(Request $request, $id = false)
    {
        // start of heading title dispaly configuration
        if ($request->isMethod('post')) {
            $datas = $request->all();

            $validator = Validator::make($request->all(), [
                'email_description' => 'required',
                'supplier_id' => 'required'
            ]);
            if (isset($datas['supplier_id']) && $datas['supplier_id'] == '') {
                Globallibrary::getFlashSessionMessage('error', '', 'You must select the supplier');
                return redirect(ADMIN . '/booking/supplier_assigned');
            }
            if ($validator->fails()) {
                return redirect(ADMIN . '/booking/pending')
                    ->withErrors($validator)
                    ->withInput();
            }
            if (in_array(Auth::user()->role_id, [1, 2, 6])) {
                if (isset($datas['supplier_id']) && $datas['supplier_id'] == 0) {
                    $preBookingSel = $this->booking->bookingDetail($id);
                    $preAdditionalLocationList = $this->booking->additionalLocationList($id);
                    $subject = 'Momento jP Cancel The Supplier (キャンセル) - '.$preBookingSel->booking_no;
                    $clients_file_name = 'clients_admin_assign_to_supplier_cancel';
                    $supplier_id = $preBookingSel->supplier_id;
                    $supplier_info = Globallibrary::getUserSel($preBookingSel->supplier_id);
                    $partner_info = Globallibrary::getUserSel($preBookingSel->partner_id);
                    $super_admin_info = Globallibrary::getUserSel(1);
                    $admin_info = Globallibrary::getUserSel(2);
                    // self::sendEmailAdminAssignToSupplierCancel($preBookingSel, $preAdditionalLocationList, $partner_info, $supplier_info->email, $partner_info->email, $super_admin_info->email, $admin_info->email, $supplier_id, $clients_file_name, $subject);
                    Globallibrary::getFlashSessionMessage('success', '', 'Momento jP Canceled Supplier Successfully');
                    $this->booking->editAdminAssignToSupplier($datas, $id);
                }
                $this->booking->updateBookingEmailDescriptionData($datas, $id);
                // $this->booking->saveAdditionalStopLocation($datas,$id);
                $bookingSel = $this->booking->bookingDetail($id);
                if (isset($datas['supplier_id']) && !empty($datas['supplier_id'] && $datas['supplier_id'] != 0) && isset($bookingSel->confirm_status) && $bookingSel->confirm_status != 'No') {
                    $this->booking->editAdminAssignToSupplier($datas, $id);
                    $bookingPostSel = $this->booking->bookingDetail($id);
                    $additionalLocationList = $this->booking->additionalLocationList($id);
                    $subject = 'Momento jP Assign to Supplier -'.$this->booking->bookingDetail($bookingSel->id)->booking_no;
                    $clients_file_name = 'clients_admin_assign_to_supplier';
                    $supplier_id = $datas['supplier_id'];
                    $supplier_info = Globallibrary::getUserSel($bookingPostSel->supplier_id);
                    $partner_info = Globallibrary::getUserSel($bookingPostSel->partner_id);
                    $super_admin_info = Globallibrary::getUserSel(1);
                    $admin_info = Globallibrary::getUserSel(2);
                    // self::sendEmailAdminAssignToSupplier($bookingSel, $additionalLocationList, $partner_info, $supplier_info->email, $partner_info->email, $super_admin_info->email, $admin_info->email, $supplier_id, $clients_file_name, $subject);
                    Globallibrary::getFlashSessionMessage('success', '', 'Momento jP Assigned to Supplier Successfully');
                }
            }

            return redirect(ADMIN . '/booking/supplier_assigned');
        }
    }
    // end of adminAssignToSupplierUpdate
    public function sendEmailBookingRequest($bookingSel, $additionalLocationList, $partner_info, $partner_email, $super_admin_email, $admin_email, $confirmStatus, $clients_file_name, $subject)
    {
        Mail::send('email_template.' . $clients_file_name, [
            'partner_info' => $partner_info,
            'bookingSel' => $bookingSel,
            'additionalLocationList' => $additionalLocationList,
            'confirm_status' => $confirmStatus
        ], function ($message) use ($partner_email, $super_admin_email, $admin_email, $subject) {
            $message->from(ADMIN_EMAIL_FROM, COMPANY_NAME);
            $message->to([$partner_email, $admin_email, $super_admin_email]);
            $message->cc(CC_EMAIL);
            $message->replyTo(COMPANY_EMAIL);
            $message->subject($subject);
        });


        if(isset($partner_info->multiple_email) && !empty($partner_info->multiple_email)){
            $multipleArr = Globallibrary::multipleEmailArrListing($partner_info->multiple_email);
        }else{
            $multipleArr = '';
        }
        if(isset($multipleArr) && !empty($multipleArr) && $multipleArr != null && $multipleArr != ''){
            foreach ($multipleArr as $key => $value) {
                if(isset($value) && !empty($value) && $value != null && $value != ''){
                    Mail::send('email_template.' . $clients_file_name, [
                        'partner_info' => $partner_info,
                        'bookingSel' => $bookingSel,
                        'additionalLocationList' => $additionalLocationList,
                        'confirm_status' => $confirmStatus
                    ], function ($message) use ($value, $subject) {
                        $message->from(ADMIN_EMAIL_FROM, COMPANY_NAME);
                        $message->to($value);
                        $message->replyTo(COMPANY_EMAIL);
                        $message->subject($subject);
                    });
                }
            }
        }


    }

    public function sendEmailToSupplierBookingRequest($bookingSel, $additionalLocationList, $partner_info, $supplier_email, $partner_email, $super_admin_email, $admin_email, $supplier_id, $clients_file_name, $subject)
    {
        $supplierInfo = Globallibrary::getUserSelByEmail($supplier_email);
        Mail::send('email_template.' . $clients_file_name, [
            'partner_info' => $partner_info,
            'supplier_id' => $supplier_id,
            'bookingSel' => $bookingSel,
            'additionalLocationList' => $additionalLocationList
        ], function ($message) use ($supplierInfo,$supplier_email, $partner_email, $super_admin_email, $admin_email, $subject) {
            $message->from(ADMIN_EMAIL_FROM, COMPANY_NAME);
            $message->to($supplier_email);
            // $message->cc(CC_EMAIL);
            $message->replyTo(COMPANY_EMAIL);
            $message->subject($subject);
        });

        if(isset($supplierInfo->multiple_email) && !empty($supplierInfo->multiple_email)){
            $multipleArr = Globallibrary::multipleEmailArrListing($supplierInfo->multiple_email);
        }else{
            $multipleArr = '';
        }
        if(isset($multipleArr) && !empty($multipleArr) && $multipleArr != null && $multipleArr != ''){
            foreach ($multipleArr as $key => $value) {
                if(isset($value) && !empty($value) && $value != null && $value != ''){
                    Mail::send('email_template.' . $clients_file_name, [
                        'partner_info' => $partner_info,
                        'supplier_id' => $supplier_id,
                        'bookingSel' => $bookingSel,
                        'additionalLocationList' => $additionalLocationList
                    ], function ($message) use ($value,$supplierInfo,$supplier_email, $partner_email, $super_admin_email, $admin_email, $subject) {
                        $message->from(ADMIN_EMAIL_FROM, COMPANY_NAME);
                        $message->to($value);
                        $message->replyTo(COMPANY_EMAIL);
                        $message->subject($subject);
                    });
                }
            }
        }

    }


    public function show_driver_list(Request $request)
    {
        return $this->booking->showDriverList($request->supplier_id);
    }


    public function driverAssigned(Request $request, $encoded_booking_id = null)
    {
        $datas = $request->all();
        $limit = isset($datas['limit']) ? $datas['limit'] : $this->page_limit_default;
        $data['limit'] = $limit;
        $data['title'] = $this->title;
        $data['n'] = "1";
        // end of heading title dispaly configuration
        $data['login_role_id'] = $this->login_role_id;
        $data['login_id'] = $this->login_id;

        $data['partners'] = Globallibrary::userRoleList(3);
        $data['vehicles'] = Globallibrary::vehicleList();
        $data['drivers'] = Globallibrary::supplierDriverList(4, $this->login_id);
        $data['driver_process_status'] = Globallibrary::driverProcessStatusList();
        $data['driver_process_status_all'] = Globallibrary::driverProcessStatusAll();
        $data['datas'] = $datas;
        $data['segment_2'] = $this->segment_2;
        $data['segment_3'] = $this->segment_3;
        $data['segment_4'] = $this->segment_4;
        $segment_2 = $this->segment_2;
        $segment_3 = $this->segment_3;
        $booking_id = Globallibrary::de_de_code($encoded_booking_id);
        // $data['booking'] = $this->booking->bookingList($limit,$booking_id);
        $data['previous_date'] = Carbon::now()->subHours(24);
        $data['booking'] = $this->booking->dashboardRiderBookingList($limit, $booking_id, $segment_2, $segment_3, $datas = null);
        $data['page_limit'] = $this->page_limit->page_limitListing();
        return view(VIEWS_BACKEND . '.booking.index_rider', $data);
    }
    // start of index
    public function index(Request $request)
    {
        // start of heading title dispaly configuration
        $datas = $request->all();
        $limit = isset($datas['limit']) ? $datas['limit'] : $this->page_limit_default;
        $data['limit'] = $limit;
        $data['title'] = $this->title;
        $data['n'] = "1";
        // end of heading title dispaly configuration
        $data['login_role_id'] = $this->login_role_id;
        $data['login_id'] = $this->login_id;

        $data['partners'] = Globallibrary::userRoleList(3);
        $data['suppliers'] = Globallibrary::userRoleList(5);
        $data['vehicles'] = Globallibrary::vehicleList();
        $data['drivers'] = Globallibrary::supplierDriverList(4, $this->login_id);
        $data['driver_process_status'] = Globallibrary::driverProcessStatusList();
        $data['datas'] = $datas;
        $data['segment_2'] = $this->segment_2;
        $data['segment_3'] = $this->segment_3;
        $data['segment_4'] = $this->segment_4;
        if (isset($this->login_role_id) && in_array($this->login_role_id, [1, 2, 6])) {
            $data['assign_to_driver_update_action'] = 'admin_assign_to_driver_update';
        } elseif (isset($this->login_role_id) && in_array($this->login_role_id, [5])) {
            $data['assign_to_driver_update_action'] = 'supplier_assign_to_driver_update';
        } else {
            $data['assign_to_driver_update_action'] = '';
        }
        $data['previous_date'] = Carbon::now()->subHours(24);
        $data['booking'] = $this->booking->bookingListing($limit, $this->segment_2, $this->segment_3, $datas);
        $data['page_limit'] = $this->page_limit->page_limitListing();


        return view('backend.booking.index', $data);
    }
    // end of index
    public function confirm(Request $request)
    {
        // start of heading title dispaly configuration
        $datas = $request->all();
        if (isset($datas) && !empty($datas)) {
            if (isset($datas['limit']) && !empty($datas['limit'])) {
                $limit = $datas['limit'];
            } else {
                $limit = $this->page_limit_default;
            }
        } else {
            $limit = $this->page_limit_default;
        }
        $data['limit'] = $limit;
        $data['title'] = $this->title;
        $data['n'] = "1";
        // end of heading title dispaly configuration
        $data['login_role_id'] = $this->login_role_id;
        $data['login_id'] = $this->login_id;
        $data['partners'] = Globallibrary::userRoleList(3);
        $data['vehicles'] = Globallibrary::vehicleList();
        // $data['drivers'] = Globallibrary::userRoleList(4);
        $data['drivers'] = Globallibrary::supplierDriverList(4, $this->login_id);
        $data['suppliers'] = Globallibrary::userRoleList(5);
        $data['driver_process_status'] = Globallibrary::driverProcessStatusList();
        $data['datas'] = $datas;
        $data['segment_2'] = $this->segment_2;
        $data['segment_3'] = $this->segment_3;
        $data['segment_4'] = $this->segment_4;
        if (isset($this->login_role_id) && in_array($this->login_role_id, [1, 2, 6])) {
            $data['assign_to_driver_update_action'] = 'admin_assign_to_driver_update';
        } elseif (isset($this->login_role_id) && in_array($this->login_role_id, [5])) {
            $data['assign_to_driver_update_action'] = 'supplier_assign_to_driver_update';
        } else {
            $data['assign_to_driver_update_action'] = '';
        }
        $data['previous_date'] = Carbon::now()->subHours(24);
        $data['booking'] = $this->booking->bookingListing($limit, $this->segment_2, $this->segment_3, $datas);
        $data['page_limit'] = $this->page_limit->page_limitListing();
        return view('backend.booking.index', $data);
    }
    public function pending(Request $request)
    {
        // start of heading title dispaly configuration
        $datas = $request->all();
        if (isset($datas) && !empty($datas)) {
            if (isset($datas['limit']) && !empty($datas['limit'])) {
                $limit = $datas['limit'];
            } else {
                $limit = $this->page_limit_default;
            }
        } else {
            $limit = $this->page_limit_default;
        }
        $data['limit'] = $limit;
        $data['title'] = $this->title;
        $data['n'] = "1";
        // end of heading title dispaly configuration
        $data['login_role_id'] = $this->login_role_id;
        $data['login_id'] = $this->login_id;
        $data['partners'] = Globallibrary::userRoleList(3);
        $data['vehicles'] = Globallibrary::vehicleList();
        // $data['drivers'] = Globallibrary::userRoleList(4);
        $data['drivers'] = Globallibrary::supplierDriverList(4, $this->login_id);
        $data['suppliers'] = Globallibrary::userRoleList(5);
        $data['driver_process_status'] = Globallibrary::driverProcessStatusList();
        $data['datas'] = $datas;
        $data['segment_2'] = $this->segment_2;
        $data['segment_3'] = $this->segment_3;
        $data['segment_4'] = $this->segment_4;
        if (isset($this->login_role_id) && in_array($this->login_role_id, [1, 2, 6])) {
            $data['assign_to_driver_update_action'] = 'admin_assign_to_driver_update';
        } elseif (isset($this->login_role_id) && in_array($this->login_role_id, [5])) {
            $data['assign_to_driver_update_action'] = 'supplier_assign_to_driver_update';
        } else {
            $data['assign_to_driver_update_action'] = '';
        }
        $data['previous_date'] = Carbon::now()->subHours(24);
        $data['booking'] = $this->booking->bookingListing($limit, $this->segment_2, $this->segment_3, $datas);
        $data['page_limit'] = $this->page_limit->page_limitListing();
        return view('backend.booking.index', $data);
    }
    public function expired(Request $request)
    {
        // start of heading title dispaly configuration
        $datas = $request->all();
        if (isset($datas) && !empty($datas)) {
            if (isset($datas['limit']) && !empty($datas['limit'])) {
                $limit = $datas['limit'];
            } else {
                $limit = $this->page_limit_default;
            }
        } else {
            $limit = $this->page_limit_default;
        }
        $data['limit'] = $limit;
        $data['title'] = $this->title;
        $data['n'] = "1";
        // end of heading title dispaly configuration
        $data['login_role_id'] = $this->login_role_id;
        $data['login_id'] = $this->login_id;
        $data['partners'] = Globallibrary::userRoleList(3);
        $data['vehicles'] = Globallibrary::vehicleList();
        // $data['drivers'] = Globallibrary::userRoleList(4);
        $data['drivers'] = Globallibrary::supplierDriverList(4, $this->login_id);
        $data['suppliers'] = Globallibrary::userRoleList(5);
        $data['driver_process_status'] = Globallibrary::driverProcessStatusList();
        $data['datas'] = $datas;
        $data['segment_2'] = $this->segment_2;
        $data['segment_3'] = $this->segment_3;
        $data['segment_4'] = $this->segment_4;
        if (isset($this->login_role_id) && in_array($this->login_role_id, [1, 2, 6])) {
            $data['assign_to_driver_update_action'] = 'admin_assign_to_driver_update';
        } elseif (isset($this->login_role_id) && in_array($this->login_role_id, [5])) {
            $data['assign_to_driver_update_action'] = 'supplier_assign_to_driver_update';
        } else {
            $data['assign_to_driver_update_action'] = '';
        }
        $data['previous_date'] = Carbon::now()->subHours(24);
        $data['booking'] = $this->booking->bookingListing($limit, $this->segment_2, $this->segment_3, $datas);
        $data['page_limit'] = $this->page_limit->page_limitListing();
        return view('backend.booking.index', $data);
    }
    public function expired_confirmed(Request $request)
    {
        // start of heading title dispaly configuration
        $datas = $request->all();
        if (isset($datas) && !empty($datas)) {
            if (isset($datas['limit']) && !empty($datas['limit'])) {
                $limit = $datas['limit'];
            } else {
                $limit = $this->page_limit_default;
            }
        } else {
            $limit = $this->page_limit_default;
        }
        $data['limit'] = $limit;
        $data['title'] = $this->title;
        $data['n'] = "1";
        // end of heading title dispaly configuration
        $data['login_role_id'] = $this->login_role_id;
        $data['login_id'] = $this->login_id;
        $data['partners'] = Globallibrary::userRoleList(3);
        $data['vehicles'] = Globallibrary::vehicleList();
        // $data['drivers'] = Globallibrary::userRoleList(4);
        $data['drivers'] = Globallibrary::supplierDriverList(4, $this->login_id);
        $data['suppliers'] = Globallibrary::userRoleList(5);
        $data['driver_process_status'] = Globallibrary::driverProcessStatusList();
        $data['datas'] = $datas;
        $data['segment_2'] = $this->segment_2;
        $data['segment_3'] = $this->segment_3;
        $data['segment_4'] = $this->segment_4;
        if (isset($this->login_role_id) && in_array($this->login_role_id, [1, 2, 6])) {
            $data['assign_to_driver_update_action'] = 'admin_assign_to_driver_update';
        } elseif (isset($this->login_role_id) && in_array($this->login_role_id, [5])) {
            $data['assign_to_driver_update_action'] = 'supplier_assign_to_driver_update';
        } else {
            $data['assign_to_driver_update_action'] = '';
        }
        $data['previous_date'] = Carbon::now()->subHours(24);
        $data['booking'] = $this->booking->bookingListing($limit, $this->segment_2, $this->segment_3, $datas);
        $data['page_limit'] = $this->page_limit->page_limitListing();
        $data['previous_date'] = Carbon::now()->subHours(24);

        return view('backend.booking.index', $data);
    }
    public function cancel(Request $request)
    {
        // start of heading title dispaly configuration
        $datas = $request->all();
        if (isset($datas) && !empty($datas)) {
            if (isset($datas['limit']) && !empty($datas['limit'])) {
                $limit = $datas['limit'];
            } else {
                $limit = $this->page_limit_default;
            }
        } else {
            $limit = $this->page_limit_default;
        }
        $data['limit'] = $limit;
        $data['title'] = $this->title;
        $data['n'] = "1";
        // end of heading title dispaly configuration
        $data['login_role_id'] = $this->login_role_id;
        $data['login_id'] = $this->login_id;
        $data['partners'] = Globallibrary::userRoleList(3);
        $data['vehicles'] = Globallibrary::vehicleList();
        // $data['drivers'] = Globallibrary::userRoleList(4);
        $data['drivers'] = Globallibrary::supplierDriverList(4, $this->login_id);
        $data['suppliers'] = Globallibrary::userRoleList(5);
        $data['driver_process_status'] = Globallibrary::driverProcessStatusList();
        $data['datas'] = $datas;
        $data['segment_2'] = $this->segment_2;
        $data['segment_3'] = $this->segment_3;
        $data['segment_4'] = $this->segment_4;
        if (isset($this->login_role_id) && in_array($this->login_role_id, [1, 2, 6])) {
            $data['assign_to_driver_update_action'] = 'admin_assign_to_driver_update';
        } elseif (isset($this->login_role_id) && in_array($this->login_role_id, [5])) {
            $data['assign_to_driver_update_action'] = 'supplier_assign_to_driver_update';
        } else {
            $data['assign_to_driver_update_action'] = '';
        }
        $data['previous_date'] = Carbon::now()->subHours(24);
        $data['booking'] = $this->booking->bookingListing($limit, $this->segment_2, $this->segment_3, $datas);
        $data['page_limit'] = $this->page_limit->page_limitListing();
        return view('backend.booking.index', $data);
    }
    public function supplier_assigned(Request $request)
    {
        // start of heading title dispaly configuration
        $datas = $request->all();
        if (isset($datas) && !empty($datas)) {
            if (isset($datas['limit']) && !empty($datas['limit'])) {
                $limit = $datas['limit'];
            } else {
                $limit = $this->page_limit_default;
            }
        } else {
            $limit = $this->page_limit_default;
        }
        $data['limit'] = $limit;
        $data['title'] = $this->title;
        $data['n'] = "1";
        // end of heading title dispaly configuration
        $data['login_role_id'] = $this->login_role_id;
        $data['login_id'] = $this->login_id;
        $data['partners'] = Globallibrary::userRoleList(3);
        $data['vehicles'] = Globallibrary::vehicleList();
        // $data['drivers'] = Globallibrary::userRoleList(4);
        $data['drivers'] = Globallibrary::supplierDriverList(4, $this->login_id);
        $data['suppliers'] = Globallibrary::userRoleList(5);
        $data['driver_process_status'] = Globallibrary::driverProcessStatusList();
        $data['datas'] = $datas;
        $data['segment_2'] = $this->segment_2;
        $data['segment_3'] = $this->segment_3;
        $data['segment_4'] = $this->segment_4;
        if (isset($this->login_role_id) && in_array($this->login_role_id, [1, 2, 6])) {
            $data['assign_to_driver_update_action'] = 'admin_assign_to_driver_update';
        } elseif (isset($this->login_role_id) && in_array($this->login_role_id, [5])) {
            $data['assign_to_driver_update_action'] = 'supplier_assign_to_driver_update';
        } else {
            $data['assign_to_driver_update_action'] = '';
        }
        $data['previous_date'] = Carbon::now()->subHours(24);
        $data['booking'] = $this->booking->bookingListing($limit, $this->segment_2, $this->segment_3, $datas);
        $data['page_limit'] = $this->page_limit->page_limitListing();
        return view('backend.booking.index', $data);
    }
    public function supplier_unassigned(Request $request)
    {
        // start of heading title dispaly configuration
        $datas = $request->all();
        if (isset($datas) && !empty($datas)) {
            if (isset($datas['limit']) && !empty($datas['limit'])) {
                $limit = $datas['limit'];
            } else {
                $limit = $this->page_limit_default;
            }
        } else {
            $limit = $this->page_limit_default;
        }
        $data['limit'] = $limit;
        $data['title'] = $this->title;
        $data['n'] = "1";
        // end of heading title dispaly configuration
        $data['login_role_id'] = $this->login_role_id;
        $data['login_id'] = $this->login_id;
        $data['partners'] = Globallibrary::userRoleList(3);
        $data['vehicles'] = Globallibrary::vehicleList();
        // $data['drivers'] = Globallibrary::userRoleList(4);
        $data['drivers'] = Globallibrary::supplierDriverList(4, $this->login_id);
        $data['suppliers'] = Globallibrary::userRoleList(5);
        $data['driver_process_status'] = Globallibrary::driverProcessStatusList();
        $data['datas'] = $datas;
        $data['segment_2'] = $this->segment_2;
        $data['segment_3'] = $this->segment_3;
        $data['segment_4'] = $this->segment_4;
        if (isset($this->login_role_id) && in_array($this->login_role_id, [1, 2, 6])) {
            $data['assign_to_driver_update_action'] = 'admin_assign_to_driver_update';
        } elseif (isset($this->login_role_id) && in_array($this->login_role_id, [5])) {
            $data['assign_to_driver_update_action'] = 'supplier_assign_to_driver_update';
        } else {
            $data['assign_to_driver_update_action'] = '';
        }
        $data['previous_date'] = Carbon::now()->subHours(24);
        $data['booking'] = $this->booking->bookingListing($limit, $this->segment_2, $this->segment_3, $datas);
        $data['page_limit'] = $this->page_limit->page_limitListing();
        return view('backend.booking.index', $data);
    }
    public function driver_assigned(Request $request)
    {
        // start of heading title dispaly configuration
        $datas = $request->all();
        if (isset($datas) && !empty($datas)) {
            if (isset($datas['limit']) && !empty($datas['limit'])) {
                $limit = $datas['limit'];
            } else {
                $limit = $this->page_limit_default;
            }
        } else {
            $limit = $this->page_limit_default;
        }
        $data['limit'] = $limit;
        $data['title'] = $this->title;
        $data['n'] = "1";
        // end of heading title dispaly configuration
        $data['login_role_id'] = $this->login_role_id;
        $data['login_id'] = $this->login_id;
        $data['partners'] = Globallibrary::userRoleList(3);
        $data['vehicles'] = Globallibrary::vehicleList();
        // $data['drivers'] = Globallibrary::userRoleList(4);
        $data['drivers'] = Globallibrary::supplierDriverList(4, $this->login_id);
        $data['suppliers'] = Globallibrary::userRoleList(5);
        $data['driver_process_status'] = Globallibrary::driverProcessStatusList();
        $data['datas'] = $datas;
        $data['segment_2'] = $this->segment_2;
        $data['segment_3'] = $this->segment_3;
        $data['segment_4'] = $this->segment_4;
        if (isset($this->login_role_id) && in_array($this->login_role_id, [1, 2, 6])) {
            $data['assign_to_driver_update_action'] = 'admin_assign_to_driver_update';
        } elseif (isset($this->login_role_id) && in_array($this->login_role_id, [5])) {
            $data['assign_to_driver_update_action'] = 'supplier_assign_to_driver_update';
        } else {
            $data['assign_to_driver_update_action'] = '';
        }
        $data['previous_date'] = Carbon::now()->subHours(24);
        $data['booking'] = $this->booking->bookingListing($limit, $this->segment_2, $this->segment_3, $datas);
        $data['page_limit'] = $this->page_limit->page_limitListing();
        return view('backend.booking.index', $data);
    }
    public function driver_unassigned(Request $request)
    {
        // start of heading title dispaly configuration
        $datas = $request->all();
        if (isset($datas) && !empty($datas)) {
            if (isset($datas['limit']) && !empty($datas['limit'])) {
                $limit = $datas['limit'];
            } else {
                $limit = $this->page_limit_default;
            }
        } else {
            $limit = $this->page_limit_default;
        }
        $data['limit'] = $limit;
        $data['title'] = $this->title;
        $data['n'] = "1";
        // end of heading title dispaly configuration
        $data['login_role_id'] = $this->login_role_id;
        $data['login_id'] = $this->login_id;
        $data['partners'] = Globallibrary::userRoleList(3);
        $data['vehicles'] = Globallibrary::vehicleList();
        // $data['drivers'] = Globallibrary::userRoleList(4);
        $data['drivers'] = Globallibrary::supplierDriverList(4, $this->login_id);
        $data['suppliers'] = Globallibrary::userRoleList(5);
        $data['driver_process_status'] = Globallibrary::driverProcessStatusList();
        $data['datas'] = $datas;
        $data['segment_2'] = $this->segment_2;
        $data['segment_3'] = $this->segment_3;
        $data['segment_4'] = $this->segment_4;
        if (isset($this->login_role_id) && in_array($this->login_role_id, [1, 2, 6])) {
            $data['assign_to_driver_update_action'] = 'admin_assign_to_driver_update';
        } elseif (isset($this->login_role_id) && in_array($this->login_role_id, [5])) {
            $data['assign_to_driver_update_action'] = 'supplier_assign_to_driver_update';
        } else {
            $data['assign_to_driver_update_action'] = '';
        }
        $data['previous_date'] = Carbon::now()->subHours(24);
        $data['booking'] = $this->booking->bookingListing($limit, $this->segment_2, $this->segment_3, $datas);
        $data['page_limit'] = $this->page_limit->page_limitListing();
        return view('backend.booking.index', $data);
    }
    public function driver_dispatch(Request $request)
    {
        // start of heading title dispaly configuration
        $datas = $request->all();
        if (isset($datas) && !empty($datas)) {
            if (isset($datas['limit']) && !empty($datas['limit'])) {
                $limit = $datas['limit'];
            } else {
                $limit = $this->page_limit_default;
            }
        } else {
            $limit = $this->page_limit_default;
        }
        $data['limit'] = $limit;
        $data['title'] = $this->title;
        $data['n'] = "1";
        // end of heading title dispaly configuration
        $data['login_role_id'] = $this->login_role_id;
        $data['login_id'] = $this->login_id;
        $data['partners'] = Globallibrary::userRoleList(3);
        $data['vehicles'] = Globallibrary::vehicleList();
        // $data['drivers'] = Globallibrary::userRoleList(4);
        $data['drivers'] = Globallibrary::supplierDriverList(4, $this->login_id);
        $data['suppliers'] = Globallibrary::userRoleList(5);
        $data['driver_process_status'] = Globallibrary::driverProcessStatusList();
        $data['datas'] = $datas;
        $data['segment_2'] = $this->segment_2;
        $data['segment_3'] = $this->segment_3;
        $data['segment_4'] = $this->segment_4;
        if (isset($this->login_role_id) && in_array($this->login_role_id, [1, 2, 6])) {
            $data['assign_to_driver_update_action'] = 'admin_assign_to_driver_update';
        } elseif (isset($this->login_role_id) && in_array($this->login_role_id, [5])) {
            $data['assign_to_driver_update_action'] = 'supplier_assign_to_driver_update';
        } else {
            $data['assign_to_driver_update_action'] = '';
        }
        $data['previous_date'] = Carbon::now()->subHours(24);
        $data['booking'] = $this->booking->bookingListing($limit, $this->segment_2, $this->segment_3, $datas);
        //        dd($data['booking']);
        $data['page_limit'] = $this->page_limit->page_limitListing();
        return view('backend.booking.index', $data);
    }
    public function on_the_way(Request $request)
    {
        // start of heading title dispaly configuration
        $datas = $request->all();
        if (isset($datas) && !empty($datas)) {
            if (isset($datas['limit']) && !empty($datas['limit'])) {
                $limit = $datas['limit'];
            } else {
                $limit = $this->page_limit_default;
            }
        } else {
            $limit = $this->page_limit_default;
        }
        $data['limit'] = $limit;
        $data['title'] = $this->title;
        $data['n'] = "1";
        // end of heading title dispaly configuration
        $data['login_role_id'] = $this->login_role_id;
        $data['login_id'] = $this->login_id;
        $data['partners'] = Globallibrary::userRoleList(3);
        $data['vehicles'] = Globallibrary::vehicleList();
        // $data['drivers'] = Globallibrary::userRoleList(4);
        $data['drivers'] = Globallibrary::supplierDriverList(4, $this->login_id);
        $data['suppliers'] = Globallibrary::userRoleList(5);
        $data['driver_process_status'] = Globallibrary::driverProcessStatusList();
        $data['datas'] = $datas;
        $data['segment_2'] = $this->segment_2;
        $data['segment_3'] = $this->segment_3;
        $data['segment_4'] = $this->segment_4;
        if (isset($this->login_role_id) && in_array($this->login_role_id, [1, 2, 6])) {
            $data['assign_to_driver_update_action'] = 'admin_assign_to_driver_update';
        } elseif (isset($this->login_role_id) && in_array($this->login_role_id, [5])) {
            $data['assign_to_driver_update_action'] = 'supplier_assign_to_driver_update';
        } else {
            $data['assign_to_driver_update_action'] = '';
        }
        $data['previous_date'] = Carbon::now()->subHours(24);
        $data['booking'] = $this->booking->bookingListing($limit, $this->segment_2, $this->segment_3, $datas);
        $data['page_limit'] = $this->page_limit->page_limitListing();
        return view('backend.booking.index', $data);
    }
    public function on_location(Request $request)
    {
        // start of heading title dispaly configuration
        $datas = $request->all();
        if (isset($datas) && !empty($datas)) {
            if (isset($datas['limit']) && !empty($datas['limit'])) {
                $limit = $datas['limit'];
            } else {
                $limit = $this->page_limit_default;
            }
        } else {
            $limit = $this->page_limit_default;
        }
        $data['limit'] = $limit;
        $data['title'] = $this->title;
        $data['n'] = "1";
        // end of heading title dispaly configuration
        $data['login_role_id'] = $this->login_role_id;
        $data['login_id'] = $this->login_id;
        $data['partners'] = Globallibrary::userRoleList(3);
        $data['vehicles'] = Globallibrary::vehicleList();
        // $data['drivers'] = Globallibrary::userRoleList(4);
        $data['drivers'] = Globallibrary::supplierDriverList(4, $this->login_id);
        $data['suppliers'] = Globallibrary::userRoleList(5);
        $data['driver_process_status'] = Globallibrary::driverProcessStatusList();
        $data['datas'] = $datas;
        $data['segment_2'] = $this->segment_2;
        $data['segment_3'] = $this->segment_3;
        $data['segment_4'] = $this->segment_4;
        if (isset($this->login_role_id) && in_array($this->login_role_id, [1, 2, 6])) {
            $data['assign_to_driver_update_action'] = 'admin_assign_to_driver_update';
        } elseif (isset($this->login_role_id) && in_array($this->login_role_id, [5])) {
            $data['assign_to_driver_update_action'] = 'supplier_assign_to_driver_update';
        } else {
            $data['assign_to_driver_update_action'] = '';
        }
        $data['previous_date'] = Carbon::now()->subHours(24);
        $data['booking'] = $this->booking->bookingListing($limit, $this->segment_2, $this->segment_3, $datas);
        $data['page_limit'] = $this->page_limit->page_limitListing();
        return view('backend.booking.index', $data);
    }
    public function meet(Request $request)
    {
        // start of heading title dispaly configuration
        $datas = $request->all();
        if (isset($datas) && !empty($datas)) {
            if (isset($datas['limit']) && !empty($datas['limit'])) {
                $limit = $datas['limit'];
            } else {
                $limit = $this->page_limit_default;
            }
        } else {
            $limit = $this->page_limit_default;
        }
        $data['limit'] = $limit;
        $data['title'] = $this->title;
        $data['n'] = "1";
        // end of heading title dispaly configuration
        $data['login_role_id'] = $this->login_role_id;
        $data['login_id'] = $this->login_id;
        $data['partners'] = Globallibrary::userRoleList(3);
        $data['vehicles'] = Globallibrary::vehicleList();
        // $data['drivers'] = Globallibrary::userRoleList(4);
        $data['drivers'] = Globallibrary::supplierDriverList(4, $this->login_id);
        $data['suppliers'] = Globallibrary::userRoleList(5);
        $data['driver_process_status'] = Globallibrary::driverProcessStatusList();
        $data['datas'] = $datas;
        $data['segment_2'] = $this->segment_2;
        $data['segment_3'] = $this->segment_3;
        $data['segment_4'] = $this->segment_4;
        if (isset($this->login_role_id) && in_array($this->login_role_id, [1, 2, 6])) {
            $data['assign_to_driver_update_action'] = 'admin_assign_to_driver_update';
        } elseif (isset($this->login_role_id) && in_array($this->login_role_id, [5])) {
            $data['assign_to_driver_update_action'] = 'supplier_assign_to_driver_update';
        } else {
            $data['assign_to_driver_update_action'] = '';
        }
        $data['previous_date'] = Carbon::now()->subHours(24);
        $data['booking'] = $this->booking->bookingListing($limit, $this->segment_2, $this->segment_3, $datas);
        $data['page_limit'] = $this->page_limit->page_limitListing();
        return view('backend.booking.index', $data);
    }
    public function on_boarding(Request $request)
    {
        // start of heading title dispaly configuration
        $datas = $request->all();
        if (isset($datas) && !empty($datas)) {
            if (isset($datas['limit']) && !empty($datas['limit'])) {
                $limit = $datas['limit'];
            } else {
                $limit = $this->page_limit_default;
            }
        } else {
            $limit = $this->page_limit_default;
        }
        $data['limit'] = $limit;
        $data['title'] = $this->title;
        $data['n'] = "1";
        // end of heading title dispaly configuration
        $data['login_role_id'] = $this->login_role_id;
        $data['login_id'] = $this->login_id;
        $data['partners'] = Globallibrary::userRoleList(3);
        $data['vehicles'] = Globallibrary::vehicleList();
        // $data['drivers'] = Globallibrary::userRoleList(4);
        $data['drivers'] = Globallibrary::supplierDriverList(4, $this->login_id);
        $data['suppliers'] = Globallibrary::userRoleList(5);
        $data['driver_process_status'] = Globallibrary::driverProcessStatusList();
        $data['datas'] = $datas;
        $data['segment_2'] = $this->segment_2;
        $data['segment_3'] = $this->segment_3;
        $data['segment_4'] = $this->segment_4;
        if (isset($this->login_role_id) && in_array($this->login_role_id, [1, 2, 6])) {
            $data['assign_to_driver_update_action'] = 'admin_assign_to_driver_update';
        } elseif (isset($this->login_role_id) && in_array($this->login_role_id, [5])) {
            $data['assign_to_driver_update_action'] = 'supplier_assign_to_driver_update';
        } else {
            $data['assign_to_driver_update_action'] = '';
        }
        $data['previous_date'] = Carbon::now()->subHours(24);
        $data['booking'] = $this->booking->bookingListing($limit, $this->segment_2, $this->segment_3, $datas);
        $data['page_limit'] = $this->page_limit->page_limitListing();
        return view('backend.booking.index', $data);
    }
    public function additional_stop(Request $request)
    {
        // start of heading title dispaly configuration
        $datas = $request->all();
        if (isset($datas) && !empty($datas)) {
            if (isset($datas['limit']) && !empty($datas['limit'])) {
                $limit = $datas['limit'];
            } else {
                $limit = $this->page_limit_default;
            }
        } else {
            $limit = $this->page_limit_default;
        }
        $data['limit'] = $limit;
        $data['title'] = $this->title;
        $data['n'] = "1";
        // end of heading title dispaly configuration
        $data['login_role_id'] = $this->login_role_id;
        $data['login_id'] = $this->login_id;
        $data['partners'] = Globallibrary::userRoleList(3);
        $data['vehicles'] = Globallibrary::vehicleList();
        // $data['drivers'] = Globallibrary::userRoleList(4);
        $data['drivers'] = Globallibrary::supplierDriverList(4, $this->login_id);
        $data['suppliers'] = Globallibrary::userRoleList(5);
        $data['driver_process_status'] = Globallibrary::driverProcessStatusList();
        $data['datas'] = $datas;
        $data['segment_2'] = $this->segment_2;
        $data['segment_3'] = $this->segment_3;
        $data['segment_4'] = $this->segment_4;
        if (isset($this->login_role_id) && in_array($this->login_role_id, [1, 2, 6])) {
            $data['assign_to_driver_update_action'] = 'admin_assign_to_driver_update';
        } elseif (isset($this->login_role_id) && in_array($this->login_role_id, [5])) {
            $data['assign_to_driver_update_action'] = 'supplier_assign_to_driver_update';
        } else {
            $data['assign_to_driver_update_action'] = '';
        }
        $data['previous_date'] = Carbon::now()->subHours(24);
        $data['booking'] = $this->booking->bookingListing($limit, $this->segment_2, $this->segment_3, $datas);
        $data['page_limit'] = $this->page_limit->page_limitListing();
        return view('backend.booking.index', $data);
    }
    public function completed(Request $request)
    {
        // start of heading title dispaly configuration
        $datas = $request->all();
        if (isset($datas) && !empty($datas)) {
            if (isset($datas['limit']) && !empty($datas['limit'])) {
                $limit = $datas['limit'];
            } else {
                $limit = $this->page_limit_default;
            }
        } else {
            $limit = $this->page_limit_default;
        }
        $data['limit'] = $limit;
        $data['title'] = $this->title;
        $data['n'] = "1";
        // end of heading title dispaly configuration
        $data['login_role_id'] = $this->login_role_id;
        $data['login_id'] = $this->login_id;
        $data['partners'] = Globallibrary::userRoleList(3);
        // $data['vehicles'] = Globallibrary::vehicleList();
        // $data['drivers'] = Globallibrary::userRoleList(4);
        $data['drivers'] = Globallibrary::supplierDriverList(4, $this->login_id);
        $data['suppliers'] = Globallibrary::userRoleList(5);
        $data['driver_process_status'] = Globallibrary::driverProcessStatusList();
        $data['datas'] = $datas;
        $data['segment_2'] = $this->segment_2;
        $data['segment_3'] = $this->segment_3;
        $data['segment_4'] = $this->segment_4;
        if (isset($this->login_role_id) && in_array($this->login_role_id, [1, 2, 6])) {
            $data['assign_to_driver_update_action'] = 'admin_assign_to_driver_update';
        } elseif (isset($this->login_role_id) && in_array($this->login_role_id, [5])) {
            $data['assign_to_driver_update_action'] = 'supplier_assign_to_driver_update';
        } else {
            $data['assign_to_driver_update_action'] = '';
        }
        $data['previous_date'] = Carbon::now()->subHours(24);
        $data['booking'] = $this->booking->bookingListing($limit, $this->segment_2, $this->segment_3, $datas);
        $data['page_limit'] = $this->page_limit->page_limitListing();
        return view('backend.booking.index', $data);
    }

    public function not_invoice(Request $request)
    {
        // start of heading title dispaly configuration
        $datas = $request->all();
        if (isset($datas) && !empty($datas)) {
            if (isset($datas['limit']) && !empty($datas['limit'])) {
                $limit = $datas['limit'];
            } else {
                $limit = $this->page_limit_default;
            }
        } else {
            $limit = $this->page_limit_default;
        }
        $data['limit'] = $limit;
        $data['title'] = $this->title;
        $data['n'] = "1";
        // end of heading title dispaly configuration
        $data['login_role_id'] = $this->login_role_id;
        $data['login_id'] = $this->login_id;
        $data['partners'] = Globallibrary::userRoleList(3);
        // $data['vehicles'] = Globallibrary::vehicleList();
        // $data['drivers'] = Globallibrary::userRoleList(4);
        $data['drivers'] = Globallibrary::supplierDriverList(4, $this->login_id);
        $data['suppliers'] = Globallibrary::userRoleList(5);
        $data['driver_process_status'] = Globallibrary::driverProcessStatusList();
        $data['datas'] = $datas;
        $data['segment_2'] = $this->segment_2;
        $data['segment_3'] = $this->segment_3;
        $data['segment_4'] = $this->segment_4;
        if (isset($this->login_role_id) && in_array($this->login_role_id, [1, 2, 8])) {
            $data['assign_to_driver_update_action'] = 'admin_assign_to_driver_update';
        } elseif (isset($this->login_role_id) && in_array($this->login_role_id, [5])) {
            $data['assign_to_driver_update_action'] = 'supplier_assign_to_driver_update';
        } else {
            $data['assign_to_driver_update_action'] = '';
        }
        $data['previous_date'] = Carbon::now()->subHours(24);
        $data['booking'] = $this->booking->bookingListing($limit, $this->segment_2, $this->segment_3, $datas);
        $data['page_limit'] = $this->page_limit->page_limitListing();
        return view('backend.booking.index', $data);
    }
    public function invoiced(Request $request)
    {
        // start of heading title dispaly configuration
        $datas = $request->all();
        if (isset($datas) && !empty($datas)) {
            if (isset($datas['limit']) && !empty($datas['limit'])) {
                $limit = $datas['limit'];
            } else {
                $limit = $this->page_limit_default;
            }
        } else {
            $limit = $this->page_limit_default;
        }
        $data['limit'] = $limit;
        $data['title'] = $this->title;
        $data['n'] = "1";
        // end of heading title dispaly configuration
        $data['login_role_id'] = $this->login_role_id;
        $data['login_id'] = $this->login_id;
        $data['partners'] = Globallibrary::userRoleList(3);
        // $data['vehicles'] = Globallibrary::vehicleList();
        // $data['drivers'] = Globallibrary::userRoleList(4);
        $data['drivers'] = Globallibrary::supplierDriverList(4, $this->login_id);
        $data['suppliers'] = Globallibrary::userRoleList(5);
        $data['driver_process_status'] = Globallibrary::driverProcessStatusList();
        $data['datas'] = $datas;
        $data['segment_2'] = $this->segment_2;
        $data['segment_3'] = $this->segment_3;
        $data['segment_4'] = $this->segment_4;
        if (isset($this->login_role_id) && in_array($this->login_role_id, [1, 2, 8])) {
            $data['assign_to_driver_update_action'] = 'admin_assign_to_driver_update';
        } elseif (isset($this->login_role_id) && in_array($this->login_role_id, [5])) {
            $data['assign_to_driver_update_action'] = 'supplier_assign_to_driver_update';
        } else {
            $data['assign_to_driver_update_action'] = '';
        }
        $data['previous_date'] = Carbon::now()->subHours(24);
        $data['booking'] = $this->booking->bookingListing($limit, $this->segment_2, $this->segment_3, $datas);
        $data['page_limit'] = $this->page_limit->page_limitListing();
        return view('backend.booking.index', $data);
    }


    public function payment_pending(Request $request)
    {
        // start of heading title dispaly configuration
        $datas = $request->all();
        if (isset($datas) && !empty($datas)) {
            if (isset($datas['limit']) && !empty($datas['limit'])) {
                $limit = $datas['limit'];
            } else {
                $limit = $this->page_limit_default;
            }
        } else {
            $limit = $this->page_limit_default;
        }
        $data['limit'] = $limit;
        $data['title'] = $this->title;
        $data['n'] = "1";
        // end of heading title dispaly configuration
        $data['login_role_id'] = $this->login_role_id;
        $data['login_id'] = $this->login_id;
        $data['partners'] = Globallibrary::userRoleList(3);
        $data['vehicles'] = Globallibrary::vehicleList();
        $data['drivers'] = Globallibrary::userRoleList(4);
        $data['suppliers'] = Globallibrary::userRoleList(5);
        $data['driver_process_status'] = Globallibrary::driverProcessStatusList();
        $data['datas'] = $datas;
        $data['segment_2'] = $this->segment_2;
        $data['segment_3'] = $this->segment_3;
        $data['segment_4'] = $this->segment_4;
        if (isset($this->login_role_id) && in_array($this->login_role_id, [1, 2, 8])) {
            $data['assign_to_driver_update_action'] = 'admin_assign_to_driver_update';
        } elseif (isset($this->login_role_id) && in_array($this->login_role_id, [5])) {
            $data['assign_to_driver_update_action'] = 'supplier_assign_to_driver_update';
        } else {
            $data['assign_to_driver_update_action'] = '';
        }
        $data['previous_date'] = Carbon::now()->subHours(24);
        $data['booking'] = $this->booking->bookingListing($limit, $this->segment_2, $this->segment_3, $datas);
        $data['page_limit'] = $this->page_limit->page_limitListing();
        return view('backend.booking.index', $data);
    }
    public function payment_confirmed(Request $request)
    {
        // start of heading title dispaly configuration
        $datas = $request->all();
        if (isset($datas) && !empty($datas)) {
            if (isset($datas['limit']) && !empty($datas['limit'])) {
                $limit = $datas['limit'];
            } else {
                $limit = $this->page_limit_default;
            }
        } else {
            $limit = $this->page_limit_default;
        }
        $data['limit'] = $limit;
        $data['title'] = $this->title;
        $data['n'] = "1";
        // end of heading title dispaly configuration
        $data['login_role_id'] = $this->login_role_id;
        $data['login_id'] = $this->login_id;
        $data['partners'] = Globallibrary::userRoleList(3);
        $data['vehicles'] = Globallibrary::vehicleList();
        $data['drivers'] = Globallibrary::userRoleList(4);
        $data['suppliers'] = Globallibrary::userRoleList(5);
        $data['driver_process_status'] = Globallibrary::driverProcessStatusList();
        $data['datas'] = $datas;
        $data['segment_2'] = $this->segment_2;
        $data['segment_3'] = $this->segment_3;
        $data['segment_4'] = $this->segment_4;
        if (isset($this->login_role_id) && in_array($this->login_role_id, [1, 2, 8])) {
            $data['assign_to_driver_update_action'] = 'admin_assign_to_driver_update';
        } elseif (isset($this->login_role_id) && in_array($this->login_role_id, [5])) {
            $data['assign_to_driver_update_action'] = 'supplier_assign_to_driver_update';
        } else {
            $data['assign_to_driver_update_action'] = '';
        }
        $data['previous_date'] = Carbon::now()->subHours(24);
        $data['booking'] = $this->booking->bookingListing($limit, $this->segment_2, $this->segment_3, $datas);
        $data['page_limit'] = $this->page_limit->page_limitListing();
        return view('backend.booking.index', $data);
    }
    public function extra_charge_request(Request $request)
    {
        // start of heading title dispaly configuration
        $datas = $request->all();
        if (isset($datas) && !empty($datas)) {
            if (isset($datas['limit']) && !empty($datas['limit'])) {
                $limit = $datas['limit'];
            } else {
                $limit = $this->page_limit_default;
            }
        } else {
            $limit = $this->page_limit_default;
        }
        $data['limit'] = $limit;
        $data['title'] = $this->title;
        $data['n'] = "1";
        // end of heading title dispaly configuration
        $data['login_role_id'] = $this->login_role_id;
        $data['login_id'] = $this->login_id;
        $data['partners'] = Globallibrary::userRoleList(3);
        $data['vehicles'] = Globallibrary::vehicleList();
        $data['drivers'] = Globallibrary::userRoleList(4);
        $data['suppliers'] = Globallibrary::userRoleList(5);
        $data['driver_process_status'] = Globallibrary::driverProcessStatusList();
        $data['datas'] = $datas;
        $data['segment_2'] = $this->segment_2;
        $data['segment_3'] = $this->segment_3;
        $data['segment_4'] = $this->segment_4;
        if (isset($this->login_role_id) && in_array($this->login_role_id, [1, 2, 8])) {
            $data['assign_to_driver_update_action'] = 'admin_assign_to_driver_update';
        } elseif (isset($this->login_role_id) && in_array($this->login_role_id, [5])) {
            $data['assign_to_driver_update_action'] = 'supplier_assign_to_driver_update';
        } else {
            $data['assign_to_driver_update_action'] = '';
        }
        $data['previous_date'] = Carbon::now()->subHours(24);
        $data['booking'] = $this->booking->bookingListing($limit, $this->segment_2, $this->segment_3, $datas);
        $data['page_limit'] = $this->page_limit->page_limitListing();
        return view('backend.booking.index', $data);
    }

    public function sendEmailInvoiceAmountSenttoPartnerByAdmin_v1($partner_info,$super_admin_info,$admin_info, $bookingSel,$total_invoice_amount,$clients_file_name, $subject)
    {
        Mail::send('email_template.' . $clients_file_name, [
            'partner_info' => $partner_info,
            'bookingSel' => $bookingSel,
            'total_invoice_amount' => $total_invoice_amount
        ], function ($message) use ($partner_info, $super_admin_info,$admin_info, $subject) {
            $message->from(ADMIN_EMAIL_FROM, COMPANY_NAME);
            $message->to($partner_info->email);
            $message->cc(CC_EMAIL);
            $message->replyTo(COMPANY_EMAIL);
            $message->subject($subject);
        });

        if(isset($partner_info->multiple_email) && !empty($partner_info->multiple_email)){
            $multipleArr = Globallibrary::multipleEmailArrListing($partner_info->multiple_email);
        }else{
            $multipleArr = '';
        }
        if(isset($multipleArr) && !empty($multipleArr) && $multipleArr != null && $multipleArr != ''){
            foreach ($multipleArr as $key => $value) {
                if(isset($value) && !empty($value) && $value != null && $value != ''){
                    Mail::send('email_template.' . $clients_file_name, [
                        'partner_info' => $partner_info,
                        'bookingSel' => $bookingSel,
                        'total_invoice_amount' => $total_invoice_amount
                    ], function ($message) use ($value,$partner_info, $super_admin_info,$admin_info, $subject) {
                        $message->from(ADMIN_EMAIL_FROM, COMPANY_NAME);
                        $message->to($value);
                        $message->replyTo(COMPANY_EMAIL);
                        $message->subject($subject);
                    });
                }
            }
        }
    }

    public function sendEmailInvoiceAmountSenttoPartnerByAdmin($booking_id, $partner_info,$super_admin_info, $partner_email, $admin_charge_amt,$driver_charges, $clients_file_name, $subject)
    {
        Mail::send('email_template.' . $clients_file_name, [
            'partner_info' => $partner_info,
            'booking_id' => $booking_id,
            'admin_charge_amt' => $admin_charge_amt,
            'driver_charges' => $driver_charges
        ], function ($message) use ($partner_info,$partner_email,$super_admin_info, $subject) {
            $message->from(ADMIN_EMAIL_FROM, COMPANY_NAME);
            $message->to($partner_email);
            $message->cc(CC_EMAIL);
            $message->replyTo(COMPANY_EMAIL);
            $message->subject($subject);
        });

        if(isset($partner_info->multiple_email) && !empty($partner_info->multiple_email)){
            $multipleArr = Globallibrary::multipleEmailArrListing($partner_info->multiple_email);
        }else{
            $multipleArr = '';
        }
        if(isset($multipleArr) && !empty($multipleArr) && $multipleArr != null && $multipleArr != ''){
            foreach ($multipleArr as $key => $value) {
                if(isset($value) && !empty($value) && $value != null && $value != ''){
                    Mail::send('email_template.' . $clients_file_name, [
                        'partner_info' => $partner_info,
                        'booking_id' => $booking_id,
                        'admin_charge_amt' => $admin_charge_amt,
                        'driver_charges' => $driver_charges
                    ], function ($message) use ($value,$partner_info,$partner_email,$super_admin_info, $subject) {
                        $message->from(ADMIN_EMAIL_FROM, COMPANY_NAME);
                        $message->to($value);
                        $message->replyTo(COMPANY_EMAIL);
                        $message->subject($subject);
                    });
                }
            }
        }

        return true;
    }

    public function invoiceSend($booking_id)
    {
        // start of heading title dispaly configuration
        $bookingSel = $this->booking->bookingSel($booking_id);
        // dd($bookingSel);
        $partner_info = Globallibrary::getUserSel($bookingSel->partner_id);
        $super_admin_info = Globallibrary::getUserSel(1);
        $admin_info = Globallibrary::getUserSel(2);
        $subject = 'Momento jP Total Invoice Charge Amount To Partner -'.$this->booking->bookingDetail($bookingSel->id)->booking_no;
                $clients_file_name = 'clients_admin_total_invoice_charge_amt_to_partner';
                // $driver_info = Globallibrary::getUserSel($bookingSel->driver_id);
                // $supplier_info = Globallibrary::getUserSel($bookingSel->supplier_id);

                $supplier_charge_amt = isset($bookingSel->supplier_charge_amt)?$bookingSel->supplier_charge_amt:0;
                $driver_waiting_charge_amt_title = isset($bookingSel->driver_waiting_charge_amt_title)?$bookingSel->driver_waiting_charge_amt_title:'';
                $driver_waiting_charge_amt = isset($bookingSel->driver_waiting_charge_amt)?$bookingSel->driver_waiting_charge_amt:0;
                $driver_additional_amt_title = isset($bookingSel->driver_additional_amt_title)?$bookingSel->driver_additional_amt_title:'';
                $driver_additional_amt = isset($bookingSel->driver_additional_amt)?$bookingSel->driver_additional_amt:0;
                $driver_airport_transfer_charge_title = isset($bookingSel->driver_airport_transfer_charge_title)?$bookingSel->driver_airport_transfer_charge_title:'';
                $driver_airport_transfer_charge = isset($bookingSel->driver_airport_transfer_charge)?$bookingSel->driver_airport_transfer_charge:0;
                $driver_disposal_charge_title = isset($bookingSel->driver_disposal_charge_title)?$bookingSel->driver_disposal_charge_title:'';
                $driver_disposal_charge = isset($bookingSel->driver_disposal_charge)?$bookingSel->driver_disposal_charge:0;
                $driver_tolls_charge_title = isset($bookingSel->driver_tolls_charge_title)?$bookingSel->driver_tolls_charge_title:'';
                $driver_tolls_charge = isset($bookingSel->driver_tolls_charge)?$bookingSel->driver_tolls_charge:0;
                $driver_parking_charge_title = isset($bookingSel->driver_parking_charge_title)?$bookingSel->driver_parking_charge_title:'';
                $driver_parking_charge = isset($bookingSel->driver_parking_charge)?$bookingSel->driver_parking_charge:0;
                $driver_late_night_surcharge_title = isset($bookingSel->driver_late_night_surcharge_title)?$bookingSel->driver_late_night_surcharge_title:'';
                $driver_late_night_surcharge = isset($bookingSel->driver_late_night_surcharge)?$bookingSel->driver_late_night_surcharge:0;
                $driver_early_morning_surcharge_title = isset($bookingSel->driver_early_morning_surcharge_title)?$bookingSel->driver_early_morning_surcharge_title:'';
                $driver_early_morning_surcharge = isset($bookingSel->driver_early_morning_surcharge)?$bookingSel->driver_early_morning_surcharge:0;
                $driver_other_charge_title = isset($bookingSel->driver_other_charge_title)?$bookingSel->driver_other_charge_title:'';
                $driver_other_charge = isset($bookingSel->driver_other_charge)?$bookingSel->driver_other_charge:0;
                $driver_tax_title = isset($bookingSel->driver_tax_title)?$bookingSel->driver_tax_title:'';
                $driver_tax = isset($bookingSel->driver_tax)?$bookingSel->driver_tax:0;
                $driver_charges = array(
                                        'supplier_charge_amt'=>$supplier_charge_amt,
                                        'driver_waiting_charge_amt_title'=>$driver_waiting_charge_amt_title,
                                        'driver_waiting_charge_amt'=>$driver_waiting_charge_amt,
                                        'driver_additional_amt_title'=>$driver_additional_amt_title,
                                        'driver_additional_amt'=>$driver_additional_amt,
                                        'driver_airport_transfer_charge_title'=>$driver_airport_transfer_charge_title,
                                        'driver_airport_transfer_charge'=>$driver_airport_transfer_charge,
                                        'driver_disposal_charge_title'=>$driver_disposal_charge_title,
                                        'driver_disposal_charge'=>$driver_disposal_charge,
                                        'driver_tolls_charge_title'=>$driver_tolls_charge_title,
                                        'driver_tolls_charge'=>$driver_tolls_charge,
                                        'driver_parking_charge_title'=>$driver_parking_charge_title,
                                        'driver_parking_charge'=>$driver_parking_charge,
                                        'driver_late_night_surcharge_title'=>$driver_late_night_surcharge_title,
                                        'driver_late_night_surcharge'=>$driver_late_night_surcharge,
                                        'driver_early_morning_surcharge_title'=>$driver_early_morning_surcharge_title,
                                        'driver_early_morning_surcharge'=>$driver_early_morning_surcharge,
                                        'driver_other_charge_title'=>$driver_other_charge_title,
                                        'driver_other_charge'=>$driver_other_charge,
                                        'driver_tax_title'=>$driver_tax_title,
                                        'driver_tax'=>$driver_tax);
        if (isset($this->login_role_id) && in_array($this->login_role_id, [1, 2, 8])) {
            if ($bookingSel->confirm_status = 'Yes' && ($bookingSel->payment_invoice_status == 0)) {
                // self::sendEmailInvoiceAmountSenttoPartnerByAdmin($bookingSel->id, $partner_info,$super_admin_info, $partner_info->email, $bookingSel->admin_charge_amt,$driver_charges, $clients_file_name, $subject);
                $this->booking->invoiceSend($booking_id);
                Globallibrary::getFlashSessionMessage('success', '', 'Invoice Sent successfully');
                return redirect(ADMIN . '/booking/invoiced');
            } elseif ($bookingSel->confirm_status = 'Yes' && ($bookingSel->payment_invoice_status == 1)) {
                // self::sendEmailInvoiceAmountSenttoPartnerByAdmin($bookingSel->id, $partner_info,$super_admin_info, $partner_info->email, $bookingSel->admin_charge_amt,$driver_charges, $clients_file_name, $subject);
                $this->booking->invoiceSend($booking_id);
                Globallibrary::getFlashSessionMessage('error', '', 'Invoice Already Sent but again sent successfully');
                return redirect(ADMIN . '/booking/invoiced');
            } else {
                Globallibrary::getFlashSessionMessage('error', '', 'Invoice Sent unsuccessfull');
            }
        } else {
            Globallibrary::getFlashSessionMessage('error', '', 'Invoice Sent unsuccessfull');
        }
        return redirect(ADMIN . '/booking/completed');
    }



    // start of detail
    public function detail(Request $request, $id = false)
    {
        // start of heading title dispaly configuration
        $data['title'] = $this->title . ' - Detail';
        $data['btn'] = 'Update';
        $data['bookingSel'] = $this->booking->bookingDetail($id);
        $data['uri_id'] = $id;
        $data['login_role_id'] = $this->login_role_id;
        $data['login_id'] = $this->login_id;
        $data['partners'] = Globallibrary::userRoleList(3);
        $data['vehicles'] = Globallibrary::vehicleList();
        $data['dialing_codes'] = Globallibrary::dialingCodes(4);
        $data['drivers'] = Globallibrary::userRoleList(4);
        $data['driver_process_status'] = Globallibrary::driverProcessStatusList();
        $data['locations'] = Globallibrary::locationList();


        $data['bodyStyleType'] = Globallibrary::bodyStyleTypeList();
        $data['vehicleType'] = Globallibrary::vehicleTypeList();
        // $data['drivers'] = Globallibrary::supplierDriverList(4,$this->login_id);
        $data['body_style_typeSel'] = $this->body_style_type->body_style_typeSel($data['bookingSel']->body_style_type_id);
        return view('backend.booking.detail', $data);
    }
    // end of detail

    public function invoice(Request $request, $id = false)
    {
        // start of heading title dispaly configuration
        $data['title'] = $this->title . ' - invoice';
        $data['btn'] = 'Invoice';
        $data['bookingSel'] = $this->booking->bookingSel($id);
        $data['additional_location_list'] = $this->booking->additionalLocationList($id);
        $data['partnerSel'] = Globallibrary::getUserSel($data['bookingSel']->partner_id);
        $data['driverMessageList'] = Globallibrary::driverMessageList($id);
        $data['vehicleInfo'] = $this->vehicle_info->vehicle_infoSel($data['bookingSel']->vehicle_info_id);
        $data['vehicleTypeInfo'] = $this->vehicle_type->vehicle_typeSel($data['bookingSel']->vehicle_type_id);
        $data['pickupLocation'] = Globallibrary::locationSel($data['bookingSel']->pick_up_location_id);
        $data['dropoffLocation'] = Globallibrary::locationSel($data['bookingSel']->drop_off_location_id);

        $data['uri_id'] = $id;
        $data['login_role_id'] = $this->login_role_id;
        $data['login_id'] = $this->login_id;
        return view('backend.booking.invoice', $data);
    }

    public function sendEmailConfirmStatus($bookingSel, $additionalLocationList, $partner_info, $partner_email, $super_admin_email, $admin_email, $confirmStatus, $clients_file_name, $subject)
    {
        Mail::send('email_template.' . $clients_file_name, [
            'partner_info' => $partner_info,
            'bookingSel' => $bookingSel,
            'additionalLocationList' => $additionalLocationList,
            'confirm_status' => $confirmStatus
        ], function ($message) use ($partner_info,$partner_email, $super_admin_email, $admin_email, $subject) {
            $message->from(ADMIN_EMAIL_FROM, COMPANY_NAME);
            $message->to($partner_email);
            $message->cc(CC_EMAIL);
            $message->replyTo(COMPANY_EMAIL);
            $message->subject($subject);
        });

        if(isset($partner_info->multiple_email) && !empty($partner_info->multiple_email)){
            $multipleArr = Globallibrary::multipleEmailArrListing($partner_info->multiple_email);
        }else{
            $multipleArr = '';
        }
        if(isset($multipleArr) && !empty($multipleArr) && $multipleArr != null && $multipleArr != ''){
            foreach ($multipleArr as $key => $value) {
                if(isset($value) && !empty($value) && $value != null && $value != ''){
                    Mail::send('email_template.' . $clients_file_name, [
                        'partner_info' => $partner_info,
                        'bookingSel' => $bookingSel,
                        'additionalLocationList' => $additionalLocationList,
                        'confirm_status' => $confirmStatus
                    ], function ($message) use ($value,$partner_info,$partner_email, $super_admin_email, $admin_email, $subject) {
                        $message->from(ADMIN_EMAIL_FROM, COMPANY_NAME);
                        $message->to($value);
                        $message->replyTo(COMPANY_EMAIL);
                        $message->subject($subject);
                    });
                }
            }
        }

    }
    public function sendEmailConfirmStatusforSupplier($bookingSel, $additionalLocationList, $partner_info, $partner_email,$supplierInfo, $super_admin_email, $admin_email, $confirmStatus, $clients_file_name, $subject)
    {
        Mail::send('email_template.' . $clients_file_name, [
            'partner_info' => $partner_info,
            'supplier_info' => $supplierInfo,
            'bookingSel' => $bookingSel,
            'additionalLocationList' => $additionalLocationList,
            'confirm_status' => $confirmStatus
        ], function ($message) use ($partner_info,$partner_email,$supplierInfo, $super_admin_email, $admin_email, $subject) {
            $message->from(ADMIN_EMAIL_FROM, COMPANY_NAME);
            $message->to($partner_email);
            $message->cc(CC_EMAIL);
            $message->replyTo(COMPANY_EMAIL);
            $message->subject($subject);
        });

        if(isset($supplierInfo->email) && !empty($supplierInfo->email)){
            Mail::send('email_template.' . $clients_file_name, [
                'partner_info' => $partner_info,
                'supplier_info' => $supplierInfo,
                'bookingSel' => $bookingSel,
                'additionalLocationList' => $additionalLocationList,
                'confirm_status' => $confirmStatus
            ], function ($message) use ($partner_info,$partner_email,$supplierInfo, $super_admin_email, $admin_email, $subject) {
                $message->from(ADMIN_EMAIL_FROM, COMPANY_NAME);
                $message->to($supplierInfo->email);
                $message->replyTo(COMPANY_EMAIL);
                $message->subject($subject);
            });
        }

        if(isset($supplierInfo->multiple_email) && !empty($supplierInfo->multiple_email)){
            $multipleArr = Globallibrary::multipleEmailArrListing($supplierInfo->multiple_email);
        }else{
            $multipleArr = '';
        }
        if(isset($multipleArr) && !empty($multipleArr) && $multipleArr != null && $multipleArr != ''){
            foreach ($multipleArr as $key => $value) {
                if(isset($value) && !empty($value) && $value != null && $value != ''){
                    Mail::send('email_template.' . $clients_file_name, [
                        'partner_info' => $partner_info,
                        'supplier_info' => $supplierInfo,
                        'bookingSel' => $bookingSel,
                        'additionalLocationList' => $additionalLocationList,
                        'confirm_status' => $confirmStatus
                    ], function ($message) use ($value,$partner_info,$partner_email,$supplierInfo, $super_admin_email, $admin_email, $subject) {
                        $message->from(ADMIN_EMAIL_FROM, COMPANY_NAME);
                        $message->to($value);
                        $message->replyTo(COMPANY_EMAIL);
                        $message->subject($subject);
                    });
                }
            }
        }

    }
    public function sendEmailConfirmStatusCheck($bookingSel, $additionalLocationList, $partner_info, $partner_email, $super_admin_email, $admin_email, $confirmStatus, $clients_file_name, $subject)
    {
        Mail::send('email_template.' . $clients_file_name, [
            'partner_info' => $partner_info,
            'bookingSel' => $bookingSel,
            'additionalLocationList' => $additionalLocationList,
            'confirm_status' => $confirmStatus
        ], function ($message) use ($partner_email, $super_admin_email, $admin_email, $subject) {
            $message->from(ADMIN_EMAIL_FROM, COMPANY_NAME);
            $message->to('rjn.s2009@gmail.com');
            $message->replyTo(COMPANY_EMAIL);
            $message->subject($subject);
        });
    }

    public function adminConfirmStatusUpdate(Request $request, $id = false)
    {
        if ($request->isMethod('post')) {
            $datas = $request->all();
            $validator = Validator::make($request->all(), [
                'confirm_status' => 'required'
            ]);
            if ($validator->fails()) {
                return redirect(ADMIN . '/booking/pending')
                    ->withErrors($validator)
                    ->withInput();
            }
            $this->booking->editAdminConfirmStatus($datas, $id);
            if (isset($datas['confirm_status']) && $datas['confirm_status'] == 'Yes') {
                $subject = 'Booking Confirmed By Momento jP -'.$this->booking->bookingDetail($bookingSel->id)->booking_no;
                $clients_file_name = 'clients_admin_confirm_status';
                $clients_file_name_check = 'clients_admin_confirm_status_check';
                $confirm_status = $datas['confirm_status'];
                $bookingSel = $this->booking->bookingDetail($id);
                $additionalLocationList = $this->booking->additionalLocationList($id);
                $partner_info = Globallibrary::getUserSel($bookingSel->partner_id);
                $super_admin_info = Globallibrary::getUserSel(1);
                $admin_info = Globallibrary::getUserSel(2);
                // self::sendEmailConfirmStatus($bookingSel, $additionalLocationList, $partner_info, $partner_info->email, $super_admin_info->email, $admin_info->email, $confirm_status, $clients_file_name, $subject);
                // self::sendEmailConfirmStatusCheck($bookingSel, $additionalLocationList, $partner_info, $partner_info->email, $super_admin_info->email, $admin_info->email, $confirm_status, $clients_file_name_check, $subject);
                return redirect(ADMIN . '/booking/confirm');
            }
            if (isset($datas['confirm_status']) && $datas['confirm_status'] == 'No') {
                $subject = 'Booking Pending By Momento jP -'.$this->booking->bookingDetail($bookingSel->id)->booking_no;
                $clients_file_name = 'clients_admin_pending_status';
                $clients_file_name_check = 'clients_admin_confirm_status_check';
                $confirm_status = $datas['confirm_status'];
                $bookingSel = $this->booking->bookingDetail($id);
                $additionalLocationList = $this->booking->additionalLocationList($id);
                $partner_info = Globallibrary::getUserSel($bookingSel->partner_id);
                $super_admin_info = Globallibrary::getUserSel(1);
                $admin_info = Globallibrary::getUserSel(2);
                // self::sendEmailConfirmStatus($bookingSel, $additionalLocationList, $partner_info, $partner_info->email, $super_admin_info->email, $admin_info->email, $confirm_status, $clients_file_name, $subject);
                // self::sendEmailConfirmStatusCheck($bookingSel, $additionalLocationList, $partner_info, $partner_info->email, $super_admin_info->email, $admin_info->email, $confirm_status, $clients_file_name_check, $subject);
                return redirect(ADMIN . '/booking/pending');
            }
            if (isset($datas['confirm_status']) && $datas['confirm_status'] == 'Cancel') {
                $subject = 'Booking Cancel By Momento jP -'.$this->booking->bookingDetail($id)->booking_no;
                $clients_file_name = 'clients_admin_cancel_status';
                $clients_file_name_check = 'clients_admin_confirm_status_check';
                $confirm_status = $datas['confirm_status'];
                $bookingSel = $this->booking->bookingDetail($id);
                $additionalLocationList = $this->booking->additionalLocationList($id);
                $partner_info = Globallibrary::getUserSel($bookingSel->partner_id);
                $super_admin_info = Globallibrary::getUserSel(1);
                $admin_info = Globallibrary::getUserSel(2);
                // self::sendEmailConfirmStatus($bookingSel, $additionalLocationList, $partner_info, $partner_info->email, $super_admin_info->email, $admin_info->email, $confirm_status, $clients_file_name, $subject);
               // // self::sendEmailConfirmStatusCheck($bookingSel, $additionalLocationList, $partner_info, $partner_info->email, $super_admin_info->email, $admin_info->email, $confirm_status, $clients_file_name_check, $subject);
                return redirect(ADMIN . '/booking/cancel');
            }
            Globallibrary::getFlashSessionMessage('success', '', 'Updated successfully');
            if (isset($datas['confirm_status']) && $datas['confirm_status'] == 'Yes') {
                return redirect(ADMIN . '/booking/confirm');
            } elseif (isset($datas['confirm_status']) && $datas['confirm_status'] == 'No') {
                return redirect(ADMIN . '/booking/pending');
            } elseif (isset($datas['confirm_status']) && $datas['confirm_status'] == 'Cancel') {
                return redirect(ADMIN . '/booking/cancel');
            } else {
                return redirect(ADMIN . '/booking/pending');
            }
        }
    }


    public function sendEmailAdminAssignToSupplier($bookingSel, $additionalLocationList, $partner_info, $supplier_email, $partner_email, $super_admin_email, $admin_email, $supplier_id, $clients_file_name, $subject)
    {
        $supplierInfo = Globallibrary::getUserSelByEmail($supplier_email);
        Mail::send('email_template.' . $clients_file_name, [
            'partner_info' => $partner_info,
            'supplier_id' => $supplier_id,
            'bookingSel' => $bookingSel,
            'additionalLocationList' => $additionalLocationList
        ], function ($message) use ($supplierInfo,$supplier_email, $partner_email, $super_admin_email, $admin_email, $subject) {
            $message->from(ADMIN_EMAIL_FROM, COMPANY_NAME);
            $message->to($supplier_email);
            $message->cc(CC_EMAIL);
            $message->replyTo(COMPANY_EMAIL);
            $message->subject($subject);
        });

        if(isset($supplierInfo->multiple_email) && !empty($supplierInfo->multiple_email)){
            $multipleArr = Globallibrary::multipleEmailArrListing($supplierInfo->multiple_email);
        }else{
            $multipleArr = '';
        }
        if(isset($multipleArr) && !empty($multipleArr) && $multipleArr != null && $multipleArr != ''){
            foreach ($multipleArr as $key => $value) {
                if(isset($value) && $value != null && $value != ''){
                    Mail::send('email_template.' . $clients_file_name, [
                        'partner_info' => $partner_info,
                        'supplier_id' => $supplier_id,
                        'bookingSel' => $bookingSel,
                        'additionalLocationList' => $additionalLocationList
                    ], function ($message) use ($value,$supplierInfo,$supplier_email, $partner_email, $super_admin_email, $admin_email, $subject) {
                        $message->from(ADMIN_EMAIL_FROM, COMPANY_NAME);
                        $message->to($value);
                        $message->replyTo(COMPANY_EMAIL);
                        $message->subject($subject);
                    });
                }
            }
        }

    }

    public function sendEmailAdminAssignToSupplierCancel($bookingSel, $preAdditionalLocationList, $partner_info, $supplier_email, $partner_email, $super_admin_email, $admin_email, $supplier_id, $clients_file_name, $subject)
    {
        $supplierInfo = Globallibrary::getUserSelByEmail($supplier_email);
        Mail::send('email_template.' . $clients_file_name, [
            'partner_info' => $partner_info,
            'supplier_id' => $supplier_id,
            'bookingSel' => $bookingSel,
            'preAdditionalLocationList' => $preAdditionalLocationList
        ], function ($message) use ($supplierInfo,$supplier_email, $partner_email, $super_admin_email, $admin_email, $subject) {
            $message->from(ADMIN_EMAIL_FROM, COMPANY_NAME);
            $message->to($supplier_email);
            $message->cc(CC_EMAIL);
            $message->replyTo(COMPANY_EMAIL);
            $message->subject($subject);
        });

        if(isset($supplierInfo->multiple_email) && !empty($supplierInfo->multiple_email)){
            $multipleArr = Globallibrary::multipleEmailArrListing($supplierInfo->multiple_email);
        }else{
            $multipleArr = '';
        }
        if(isset($multipleArr) && !empty($multipleArr) && $multipleArr != null && $multipleArr != ''){
            foreach ($multipleArr as $key => $value) {
                if(isset($value) && $value != null && $value != ''){
                    Mail::send('email_template.' . $clients_file_name, [
                        'partner_info' => $partner_info,
                        'supplier_id' => $supplier_id,
                        'bookingSel' => $bookingSel,
                        'preAdditionalLocationList' => $preAdditionalLocationList
                    ], function ($message) use ($value,$supplierInfo,$supplier_email, $partner_email, $super_admin_email, $admin_email, $subject) {
                        $message->from(ADMIN_EMAIL_FROM, COMPANY_NAME);
                        $message->to($value);
                        $message->replyTo(COMPANY_EMAIL);
                        $message->subject($subject);
                    });
                }
            }
        }

    }

    public function adminAssignToSupplier(Request $request, $id = false)
    {
        if ($request->isMethod('post')) {
            $datas = $request->all();
            $validator = Validator::make($request->all(), [
                'supplier_id' => 'required'
            ]);
            if (isset($datas['supplier_id']) && $datas['supplier_id'] == '' || $datas['supplier_id'] == null) {
                Globallibrary::getFlashSessionMessage('error', '', 'You must select the supplier');
                return redirect()->back();
            }
            if ($validator->fails()) {
                return redirect(ADMIN . '/booking/pending')
                    ->withErrors($validator)
                    ->withInput();
            }
            if (isset($datas['supplier_id']) && $datas['supplier_id'] == 0) {
                $preBookingSel = $this->booking->bookingDetail($id);
                $preAdditionalLocationList = $this->booking->additionalLocationList($id);
                $subject = 'Momento jP Assign to Supplier Cancel -'.$this->booking->bookingDetail($bookingSel->id)->booking_no;
                $clients_file_name = 'clients_admin_assign_to_supplier_cancel';
                $supplier_id = $preBookingSel->supplier_id;
                $supplier_info = Globallibrary::getUserSel($preBookingSel->supplier_id);
                $partner_info = Globallibrary::getUserSel($preBookingSel->partner_id);
                $super_admin_info = Globallibrary::getUserSel(1);
                $admin_info = Globallibrary::getUserSel(2);
                // self::sendEmailAdminAssignToSupplierCancel($preBookingSel, $preAdditionalLocationList, $partner_info, $supplier_info->email, $partner_info->email, $super_admin_info->email, $admin_info->email, $supplier_id, $clients_file_name, $subject);
                Globallibrary::getFlashSessionMessage('success', '', 'Momento jP Cancelled to Supplier Successfully');
            }
            $this->booking->editAdminAssignToSupplier($datas, $id);
            $bookingSel = $this->booking->bookingDetail($id);
            $additionalLocationList = $this->booking->additionalLocationList($id);
            if (isset($datas['supplier_id']) && !empty($datas['supplier_id'] && $datas['supplier_id'] != 0) && isset($bookingSel->confirm_status) && $bookingSel->confirm_status != 'No') {
                $subject = 'Momento jP Assign to Supplier -'.$this->booking->bookingDetail($bookingSel->id)->booking_no;
                $clients_file_name = 'clients_admin_assign_to_supplier';
                $supplier_id = $datas['supplier_id'];
                $supplier_info = Globallibrary::getUserSel($bookingSel->supplier_id);
                $partner_info = Globallibrary::getUserSel($bookingSel->partner_id);
                $super_admin_info = Globallibrary::getUserSel(1);
                $admin_info = Globallibrary::getUserSel(2);
                // self::sendEmailAdminAssignToSupplier($bookingSel, $additionalLocationList, $partner_info, $supplier_info->email, $partner_info->email, $super_admin_info->email, $admin_info->email, $supplier_id, $clients_file_name, $subject);
                Globallibrary::getFlashSessionMessage('success', '', 'Momento jP Assign to Supplier Successfully');
            }
            return redirect(ADMIN . '/booking/pending');
        }
    }



    public function sendSmsAdminAssignToDriver($bookingSel, $additionalLocationList, $partner_info, $supplier_email, $partner_email, $super_admin_email, $admin_email, $driver_info, $supplier_id, $clients_file_name, $subject)
    {
        Mail::send('email_template.' . $clients_file_name, [
            'partner_info' => $partner_info,
            'driver_info' => $driver_info,
            'bookingSel' => $bookingSel,
            'additionalLocationList' => $additionalLocationList
        ], function ($message) use ($supplier_email, $partner_email, $super_admin_email, $admin_email, $driver_info, $subject) {
            $message->from(ADMIN_EMAIL_FROM, COMPANY_NAME);
            $message->to($driver_info->email);
            $message->cc(CC_EMAIL);
            $message->bcc($admin_email);
            $message->replyTo(COMPANY_EMAIL);
            $message->subject($subject);
        });

        if(isset($driver_info->multiple_email) && !empty($driver_info->multiple_email)){
            $multipleArr = Globallibrary::multipleEmailArrListing($driver_info->multiple_email);
        }else{
            $multipleArr = '';
        }
        if(isset($multipleArr) && !empty($multipleArr) && $multipleArr != null && $multipleArr != ''){
            foreach ($multipleArr as $key => $value) {
                if(isset($value) && !empty($value) && $value != null && $value != ''){
                    Mail::send('email_template.' . $clients_file_name, [
                        'partner_info' => $partner_info,
                        'driver_info' => $driver_info,
                        'bookingSel' => $bookingSel,
                        'additionalLocationList' => $additionalLocationList
                    ], function ($message) use ($value,$supplier_email, $partner_email, $super_admin_email, $admin_email, $driver_info, $subject) {
                        $message->from(ADMIN_EMAIL_FROM, COMPANY_NAME);
                        $message->to($value);
                        $message->replyTo(COMPANY_EMAIL);
                        $message->subject($subject);
                    });
                }
            }
        }

    }
    public function sendEmailAdminAssignToDriverCCPartner($bookingSel, $additionalLocationList, $partner_info, $supplier_email, $partner_email, $super_admin_email, $admin_email, $driver_info, $supplier_id, $clients_file_name, $subject)
    {
        Mail::send('email_template.' . $clients_file_name, [
            'partner_info' => $partner_info,
            'driver_info' => $driver_info,
            'bookingSel' => $bookingSel,
            'additionalLocationList' => $additionalLocationList
        ], function ($message) use ($supplier_email, $partner_info,$partner_email, $super_admin_email, $admin_email, $driver_info, $subject) {
            $message->from(ADMIN_EMAIL_FROM, COMPANY_NAME);
            $message->to($partner_email);
            $message->cc(CC_EMAIL);
            $message->bcc($admin_email);
            $message->replyTo(COMPANY_EMAIL);
            $message->subject($subject);
        });

        if(isset($partner_info->multiple_email) && !empty($partner_info->multiple_email)){
            $multipleArr = Globallibrary::multipleEmailArrListing($partner_info->multiple_email);
        }else{
            $multipleArr = '';
        }
        if(isset($multipleArr) && !empty($multipleArr) && $multipleArr != null && $multipleArr != ''){
            foreach ($multipleArr as $key => $value) {
                if(isset($value) && !empty($value) && $value != null && $value != ''){
                    Mail::send('email_template.' . $clients_file_name, [
                        'partner_info' => $partner_info,
                        'driver_info' => $driver_info,
                        'bookingSel' => $bookingSel,
                        'additionalLocationList' => $additionalLocationList
                    ], function ($message) use ($value,$supplier_email, $partner_info,$partner_email, $super_admin_email, $admin_email, $driver_info, $subject) {
                        $message->from(ADMIN_EMAIL_FROM, COMPANY_NAME);
                        $message->to($value);
                        $message->replyTo(COMPANY_EMAIL);
                        $message->subject($subject);
                    });
                }
            }
        }

    }

    public function sendEmailAdminAssignToDriver($bookingSel, $additionalLocationList, $partner_info, $supplier_email, $partner_email, $super_admin_email, $admin_email, $driver_info, $supplier_id, $clients_file_name, $subject)
    {
        Mail::send('email_template.' . $clients_file_name, [
            'partner_info' => $partner_info,
            'driver_info' => $driver_info,
            'bookingSel' => $bookingSel,
            'additionalLocationList' => $additionalLocationList
        ], function ($message) use ($supplier_email, $partner_email, $driver_info, $super_admin_email, $admin_email, $subject) {
            $message->from(ADMIN_EMAIL_FROM, COMPANY_NAME);
            $message->to($driver_info->email);
            $message->cc(CC_EMAIL);
            $message->bcc($admin_email);
            $message->replyTo(COMPANY_EMAIL);
            $message->subject($subject);
        });

        if(isset($driver_info->multiple_email) && !empty($driver_info->multiple_email)){
            $multipleArr = Globallibrary::multipleEmailArrListing($driver_info->multiple_email);
        }else{
            $multipleArr = '';
        }
        if(isset($multipleArr) && !empty($multipleArr) && $multipleArr != null && $multipleArr != ''){
            foreach ($multipleArr as $key => $value) {
                if(isset($value) && !empty($value) && $value != null && $value != ''){
                    Mail::send('email_template.' . $clients_file_name, [
                        'partner_info' => $partner_info,
                        'driver_info' => $driver_info,
                        'bookingSel' => $bookingSel,
                        'additionalLocationList' => $additionalLocationList
                    ], function ($message) use ($value,$supplier_email, $partner_email, $driver_info, $super_admin_email, $admin_email, $subject) {
                        $message->from(ADMIN_EMAIL_FROM, COMPANY_NAME);
                        $message->to($value);
                        $message->replyTo(COMPANY_EMAIL);
                        $message->subject($subject);
                    });
                }
            }
        }

    }

    public function adminAssignToDriver(Request $request, $id = false)
    {
        if ($request->isMethod('post')) {
            $datas = $request->all();
            $validator = Validator::make($request->all(), [
                'supplier_id' => 'required',
                'driver_id' => 'required'
            ]);
            if ($validator->fails()) {
                return redirect(ADMIN . '/booking/pending')
                    ->withErrors($validator)
                    ->withInput();
            }
            $preBookingSel = $this->booking->bookingDetail($id);

            $checkExistDriver = $this->vehicle_info->showDriverAvailable($request->pick_up_date_time, $request->supplier_id, $request->driver_id);
            if ($checkExistDriver > 0) {
                Globallibrary::getFlashSessionMessage('error', '', 'Selected Chauffeur is already occupied. You can not assigned in same date');
                return redirect()->back();
            }

            $checkVehicleRegistrationNoExist = $this->vehicle_info->checkVehicleRegistrationNoExist($request->pick_up_date_time, $request->supplier_id, $request->vehicle_registration_no);
            if ($checkVehicleRegistrationNoExist > 0) {
                Globallibrary::getFlashSessionMessage('error', '', 'Selected Vehicle No. Plate is already occupied. You can not assigned in same date');
                return redirect()->back();
            }

            $preAdditionalLocationList = $this->booking->additionalLocationList($id);
            if (isset($datas['driver_id']) && $datas['driver_id'] != $preBookingSel->driver_id) {
                if (isset($datas['supplier_id']) && !empty($datas['supplier_id']) && isset($datas['driver_id']) && !empty($datas['driver_id']) && isset($preBookingSel->confirm_status) && $preBookingSel->confirm_status != 'No') {
                    // $subject_cancel = 'Momento jP Assign to Chauffeur Cancel';
                    // $clients_file_name_cancel = 'clients_admin_assign_to_driver_cancel';
                    // $supplier_id_cancel = $datas['supplier_id'];
                    // $driver_info_cancel = Globallibrary::getUserSel($datas['driver_id']);
                    // $supplier_info_cancel = Globallibrary::getUserSel($preBookingSel->supplier_id);
                    // $partner_info_cancel = Globallibrary::getUserSel($preBookingSel->partner_id);
                    // $super_admin_info_cancel = Globallibrary::getUserSel(1);
                    // $admin_info_cancel = Globallibrary::getUserSel(2);
                    //    // self::sendEmailAdminAssignToDriver($preBookingSel,$preAdditionalLocationList,$partner_info_cancel,$supplier_info_cancel->email,$partner_info_cancel->email,$super_admin_info_cancel->email,$admin_info_cancel->email,$driver_info_cancel,$supplier_id_cancel,$clients_file_name_cancel,$subject_cancel);

                    $this->booking->editAdminAssignToDriver($datas, $id);
                    if(isset($datas['email_description']) && !empty($datas['email_description'])){
                        $this->booking->editAdminAssignToDriverDescription($datas, $id);
                    }

                    $bookingSel = $this->booking->bookingDetail($id);
                    $subject = 'Momento JP Assign to Chauffeur -'.$bookingSel->confirmation_no ;
                    $clients_file_name = 'clients_admin_assign_to_driver';
                    $clients_file_name_cc_partner = 'clients_admin_assign_to_driver_cc_partner';
                    $supplier_id = $datas['supplier_id'];
                    $driver_info = Globallibrary::getUserSel($bookingSel->driver_id);
                    $supplier_info = Globallibrary::getUserSel($bookingSel->supplier_id);
                    $partner_info = Globallibrary::getUserSel($bookingSel->partner_id);
                    $super_admin_info = Globallibrary::getUserSel(1);
                    $admin_info = Globallibrary::getUserSel(2);
                    // self::sendEmailAdminAssignToDriverCCPartner($bookingSel, $preAdditionalLocationList, $partner_info, $supplier_info->email, $partner_info->email, $super_admin_info->email, $admin_info->email, $driver_info, $supplier_id, $clients_file_name_cc_partner, $subject);
                    if(isset($driver_info->email) && !empty($driver_info->email)) {
                    // self::sendEmailAdminAssignToDriver($bookingSel, $preAdditionalLocationList, $partner_info, $supplier_info->email, $partner_info->email, $super_admin_info->email, $admin_info->email, $driver_info, $supplier_id, $clients_file_name, $subject);
                    $subject_sms = 'Momento jP Assign to Chauffeur SMS';
                    $clients_file_name_sms = 'clients_admin_assign_to_driver_sms';
                    self::sendSmsAdminAssignToDriver($bookingSel,$preAdditionalLocationList,$partner_info,$supplier_info->email,$partner_info->email,$super_admin_info->email,$admin_info->email,$driver_info,$supplier_id,$clients_file_name_sms,$subject_sms);
                    }
                    if(isset($driver_info->contact_no) && !empty($driver_info->contact_no) && $driver_info->contact_no !=null){
                        $en_en_code_user_id = Globallibrary::en_en_code($driver_info->id);
                        $en_en_code_user_booking_id = Globallibrary::en_en_code($bookingSel->id);
                        $data['sms_response'] = Globallibrary::gw_send_sms("APISDKY4M18Q5", "APISDKY4M18Q5SDKY4", "JPS", "+81-".$driver_info->contact_no, "<a href='http://ec2-15-152-241-226.ap-northeast-3.compute.amazonaws.com/user_auto_login/'".$en_en_code_user_id."'/'".$en_en_code_user_booking_id.">Click on link</a>");
                    }else{
                        $en_en_code_user_id = Globallibrary::en_en_code($driver_info->id);
                        $en_en_code_user_booking_id = Globallibrary::en_en_code($bookingSel->id);
                        $data['sms_response'] = Globallibrary::gw_send_sms("APISDKY4M18Q5", "APISDKY4M18Q5SDKY4", "JPS", "+81-8036935369", "<a href='http://ec2-15-152-241-226.ap-northeast-3.compute.amazonaws.com/user_auto_login/'".$en_en_code_user_id."'/'".$en_en_code_user_booking_id.">Click on link</a>");
                    }
                }
            } else {
                $this->booking->editAdminAssignToDriver($datas, $id);
                if(isset($datas['email_description']) && !empty($datas['email_description'])){
                    $this->booking->editAdminAssignToDriverDescription($datas, $id);
                }
                $bookingSel = $this->booking->bookingDetail($id);
                $additionalLocationList = $this->booking->additionalLocationList($id);
                if (isset($datas['supplier_id']) && !empty($datas['supplier_id']) && isset($datas['driver_id']) && !empty($datas['driver_id']) && isset($bookingSel->confirm_status) && $bookingSel->confirm_status != 'No') {
                    $subject = 'Momento JP Assign to Chauffeur -'.$bookingSel->confirmation_no;
                    $clients_file_name = 'clients_admin_assign_to_driver';
                    $supplier_id = $datas['supplier_id'];
                    $driver_info = Globallibrary::getUserSel($bookingSel->driver_id);
                    $supplier_info = Globallibrary::getUserSel($bookingSel->supplier_id);
                    $partner_info = Globallibrary::getUserSel($bookingSel->partner_id);
                    $super_admin_info = Globallibrary::getUserSel(1);
                    $admin_info = Globallibrary::getUserSel(2);

                    $clients_file_name_cc_partner = 'clients_admin_assign_to_driver_cc_partner';
                    // self::sendEmailAdminAssignToDriverCCPartner($bookingSel, $preAdditionalLocationList, $partner_info, $supplier_info->email, $partner_info->email, $super_admin_info->email, $admin_info->email, $driver_info, $supplier_id, $clients_file_name_cc_partner, $subject);
                    if(isset($driver_info->email) && !empty($driver_info->email)) {
                    // self::sendEmailAdminAssignToDriver($bookingSel, $additionalLocationList, $partner_info, $supplier_info->email, $partner_info->email, $super_admin_info->email, $admin_info->email, $driver_info, $supplier_id, $clients_file_name, $subject);

                    $subject_sms = 'Momento jP Assign to Chauffeur SMS';
                    $clients_file_name_sms = 'clients_admin_assign_to_driver_sms';
                    self::sendSmsAdminAssignToDriver($bookingSel,$additionalLocationList,$partner_info,$supplier_info->email,$partner_info->email,$super_admin_info->email,$admin_info->email,$driver_info,$supplier_id,$clients_file_name_sms,$subject_sms);
                    }
                    if(isset($driver_info->contact_no) && !empty($driver_info->contact_no) && $driver_info->contact_no !=null){
                        $en_en_code_user_id = Globallibrary::en_en_code($driver_info->id);
                        $en_en_code_user_booking_id = Globallibrary::en_en_code($bookingSel->id);
                        $data['sms_response'] = Globallibrary::gw_send_sms("APISDKY4M18Q5", "APISDKY4M18Q5SDKY4", "JPS", "+81-".$driver_info->contact_no, "<a href='http://ec2-15-152-241-226.ap-northeast-3.compute.amazonaws.com/user_auto_login/'".$en_en_code_user_id."'/'".$en_en_code_user_booking_id.">Click on link</a>");
                    }else{
                        $en_en_code_user_id = Globallibrary::en_en_code($driver_info->id);
                        $en_en_code_user_booking_id = Globallibrary::en_en_code($bookingSel->id);
                        $data['sms_response'] = Globallibrary::gw_send_sms("APISDKY4M18Q5", "APISDKY4M18Q5SDKY4", "JPS", "+81-8036935369", "<a href='http://ec2-15-152-241-226.ap-northeast-3.compute.amazonaws.com/user_auto_login/'".$en_en_code_user_id."'/'".$en_en_code_user_booking_id.">Click on link</a>");
                    }
                }
            }
            Globallibrary::getFlashSessionMessage('success', '', 'Assign to Chauffeur Successfully');
            return redirect(ADMIN . '/booking/driver_assigned');
        }
    }


    public function sendEmailSupplierAssignToDriver($bookingSel, $additionalLocationList, $partner_info, $supplier_email, $partner_email, $super_admin_email, $admin_email, $driver_info, $supplier_id, $clients_file_name, $subject)
    {
        Mail::send('email_template.' . $clients_file_name, [
            'partner_info' => $partner_info,
            'driver_info' => $driver_info,
            'bookingSel' => $bookingSel,
            'additionalLocationList' => $additionalLocationList
        ], function ($message) use ($supplier_email, $partner_email, $super_admin_email, $admin_email, $driver_info, $subject) {
            $message->from(ADMIN_EMAIL_FROM, COMPANY_NAME);
            $message->to($driver_info->email);
            $message->cc(CC_EMAIL);
            $message->replyTo(COMPANY_EMAIL);
            $message->subject($subject);
        });

        if(isset($driver_info->multiple_email) && !empty($driver_info->multiple_email)){
            $multipleArr = Globallibrary::multipleEmailArrListing($driver_info->multiple_email);
        }else{
            $multipleArr = '';
        }
        if(isset($multipleArr) && !empty($multipleArr) && $multipleArr != null && $multipleArr != ''){
            foreach ($multipleArr as $key => $value) {
                if(isset($value) && !empty($value) && $value != null && $value != ''){
                    Mail::send('email_template.' . $clients_file_name, [
                        'partner_info' => $partner_info,
                        'driver_info' => $driver_info,
                        'bookingSel' => $bookingSel,
                        'additionalLocationList' => $additionalLocationList
                    ], function ($message) use ($value,$supplier_email, $partner_email, $super_admin_email, $admin_email, $driver_info, $subject) {
                        $message->from(ADMIN_EMAIL_FROM, COMPANY_NAME);
                        $message->to($value);
                        $message->replyTo(COMPANY_EMAIL);
                        $message->subject($subject);
                    });
                }
            }
        }

    }
    public function sendSmsSupplierAssignToDriver($bookingSel, $additionalLocationList, $partner_info, $supplier_email, $partner_email, $super_admin_email, $admin_email, $driver_info, $supplier_id, $clients_file_name, $subject)
    {
        Mail::send('email_template.' . $clients_file_name, [
            'partner_info' => $partner_info,
            'driver_info' => $driver_info,
            'bookingSel' => $bookingSel,
            'additionalLocationList' => $additionalLocationList
        ], function ($message) use ($supplier_email, $partner_email, $super_admin_email, $admin_email, $driver_info, $subject) {
            $message->from(ADMIN_EMAIL_FROM, COMPANY_NAME);
            $message->to($driver_info->email);
            $message->cc(CC_EMAIL);
            $message->replyTo(COMPANY_EMAIL);
            $message->subject($subject);
        });

        if(isset($driver_info->multiple_email) && !empty($driver_info->multiple_email)){
            $multipleArr = Globallibrary::multipleEmailArrListing($driver_info->multiple_email);
        }else{
            $multipleArr = '';
        }
        if(isset($multipleArr) && !empty($multipleArr) && $multipleArr != null && $multipleArr != ''){
            foreach ($multipleArr as $key => $value) {
                if(isset($value) && !empty($value) && $value != null && $value != ''){
                    Mail::send('email_template.' . $clients_file_name, [
                        'partner_info' => $partner_info,
                        'driver_info' => $driver_info,
                        'bookingSel' => $bookingSel,
                        'additionalLocationList' => $additionalLocationList
                    ], function ($message) use ($value,$supplier_email, $partner_email, $super_admin_email, $admin_email, $driver_info, $subject) {
                        $message->from(ADMIN_EMAIL_FROM, COMPANY_NAME);
                        $message->to($value);
                        $message->replyTo(COMPANY_EMAIL);
                        $message->subject($subject);
                    });
                }
            }
        };


    }
    public function supplierAssignToDriver(Request $request, $id = false)
    {
        if ($request->isMethod('post')) {
            $datas = $request->all();
            $validator = Validator::make($request->all(), [
                'supplier_id' => 'required',
                'driver_id' => 'required'
            ]);
            if ($validator->fails()) {
                return redirect(ADMIN . '/booking/pending')
                    ->withErrors($validator)
                    ->withInput();
            }

            $preBookingSel = $this->booking->bookingDetail($id);

            $checkExistDriver = $this->vehicle_info->showDriverAvailable($request->pick_up_date_time, $request->supplier_id, $request->driver_id);
            if ($checkExistDriver > 0) {
                Globallibrary::getFlashSessionMessage('error', '', 'Selected Chauffeur is already occupied. You can not assigned in same date');
                return redirect()->back();
            }

            $checkVehicleRegistrationNoExist = $this->vehicle_info->checkVehicleRegistrationNoExist($request->pick_up_date_time, $request->supplier_id, $request->vehicle_registration_no);
            if ($checkVehicleRegistrationNoExist > 0) {
                Globallibrary::getFlashSessionMessage('error', '', 'Selected Vehicle No. Plate is already occupied. You can not assigned in same date');
                return redirect()->back();
            }


            $preAdditionalLocationList = $this->booking->additionalLocationList($id);
            if (isset($datas['driver_id']) && $datas['driver_id'] != $preBookingSel->driver_id && $preBookingSel->driver_id != null) {
                if (isset($datas['driver_id']) && !empty($datas['driver_id']) && isset($preBookingSel->confirm_status) && $preBookingSel->confirm_status != 'No') {
                    $subject_cancel = 'Supplier Assign to Chauffeur Cancel';
                    $clients_file_name_cancel = 'clients_supplier_assign_to_driver_cancel';
                    $supplier_id_cancel = $datas['supplier_id'];
                    $driver_info_cancel = Globallibrary::getUserSel($preBookingSel->driver_id);
                    $supplier_info_cancel = Globallibrary::getUserSel($preBookingSel->supplier_id);
                    $partner_info_cancel = Globallibrary::getUserSel($preBookingSel->partner_id);
                    $super_admin_info_cancel = Globallibrary::getUserSel(1);
                    $admin_info_cancel = Globallibrary::getUserSel(2);


                    if(isset($driver_info_cancel->email) && !empty($driver_info_cancel->email)) {
                    // self::sendEmailSupplierAssignToDriver($preBookingSel, $preAdditionalLocationList, $partner_info_cancel, $supplier_info_cancel->email, $partner_info_cancel->email, $super_admin_info_cancel->email, $admin_info_cancel->email, $driver_info_cancel, $supplier_id_cancel, $clients_file_name_cancel, $subject_cancel);
                    }
                    $this->booking->editSupplierAssignToDriver($datas, $id);
                    if(isset($datas['email_description']) && !empty($datas['email_description'])){
                        $this->booking->editAdminAssignToDriverDescription($datas, $id);
                    }
                    $bookingSel = $this->booking->bookingDetail($id);
                    $subject = 'Supplier Assign to Chauffeur -'.$this->booking->bookingDetail($bookingSel->id)->booking_no;
                    $clients_file_name = 'clients_supplier_assign_to_driver';
                    $supplier_id = $datas['supplier_id'];
                    $driver_info = Globallibrary::getUserSel($datas['driver_id']);
                    $supplier_info = Globallibrary::getUserSel($bookingSel->supplier_id);
                    $partner_info = Globallibrary::getUserSel($bookingSel->partner_id);
                    $super_admin_info = Globallibrary::getUserSel(1);
                    $admin_info = Globallibrary::getUserSel(2);

                    $clients_file_name_cc_partner = 'clients_admin_assign_to_driver_cc_partner';
                    // self::sendEmailAdminAssignToDriverCCPartner($bookingSel, $preAdditionalLocationList, $partner_info, $supplier_info->email, $partner_info->email, $super_admin_info->email, $admin_info->email, $driver_info, $supplier_id, $clients_file_name_cc_partner, $subject);
                    if(isset($driver_info->email) && !empty($driver_info->email)) {
                    // self::sendEmailSupplierAssignToDriver($bookingSel, $preAdditionalLocationList, $partner_info, $supplier_info->email, $partner_info->email, $super_admin_info->email, $admin_info->email, $driver_info, $supplier_id, $clients_file_name, $subject);
                    }
                    $subject_sms = 'Supplier Assign to Chauffeur SMS';
                    $clients_file_name_sms = 'clients_supplier_assign_to_driver_sms';
                    if(isset($driver_info->contact_no) && !empty($driver_info->contact_no)) {
                    self::sendSmsSupplierAssignToDriver($bookingSel,$preAdditionalLocationList,$partner_info,$supplier_info->email,$partner_info->email,$super_admin_info->email,$admin_info->email,$driver_info,$supplier_id,$clients_file_name_sms,$subject_sms);
                    }
                    if(isset($driver_info->contact_no) && !empty($driver_info->contact_no) && $driver_info->contact_no !=null){
                        $en_en_code_user_id = Globallibrary::en_en_code($driver_info->id);
                        $en_en_code_user_booking_id = Globallibrary::en_en_code($bookingSel->id);
                        $data['sms_response'] = Globallibrary::gw_send_sms("APISDKY4M18Q5", "APISDKY4M18Q5SDKY4", "JPS", "+81-".$driver_info->contact_no, "<a href='http://ec2-15-152-241-226.ap-northeast-3.compute.amazonaws.com/user_auto_login/'".$en_en_code_user_id."'/'".$en_en_code_user_booking_id.">Click on link</a>");
                    }else{
                        $en_en_code_user_id = Globallibrary::en_en_code($driver_info->id);
                        $en_en_code_user_booking_id = Globallibrary::en_en_code($bookingSel->id);
                        $data['sms_response'] = Globallibrary::gw_send_sms("APISDKY4M18Q5", "APISDKY4M18Q5SDKY4", "JPS", "+81-8036935369", "<a href='http://ec2-15-152-241-226.ap-northeast-3.compute.amazonaws.com/user_auto_login/'".$en_en_code_user_id."'/'".$en_en_code_user_booking_id.">Click on link</a>");
                    }
                }
            } else {
                $this->booking->editSupplierAssignToDriver($datas, $id);
                if(isset($datas['email_description']) && !empty($datas['email_description'])){
                    $this->booking->editAdminAssignToDriverDescription($datas, $id);
                }
                $bookingSel = $this->booking->bookingDetail($id);
                $additionalLocationList = $this->booking->additionalLocationList($id);
                if (isset($datas['driver_id']) && !empty($datas['driver_id']) && isset($bookingSel->confirm_status) && $bookingSel->confirm_status != 'No') {
                    $subject = 'Supplier Assign to Chauffeur -'.$this->booking->bookingDetail($bookingSel->id)->booking_no;
                    $clients_file_name = 'clients_supplier_assign_to_driver';
                    $supplier_id = $datas['supplier_id'];
                    $driver_info = Globallibrary::getUserSel($bookingSel->driver_id);
                    $supplier_info = Globallibrary::getUserSel($bookingSel->supplier_id);
                    $partner_info = Globallibrary::getUserSel($bookingSel->partner_id);
                    $super_admin_info = Globallibrary::getUserSel(1);
                    $admin_info = Globallibrary::getUserSel(2);
                    $clients_file_name_cc_partner = 'clients_admin_assign_to_driver_cc_partner';
                    // self::sendEmailAdminAssignToDriverCCPartner($bookingSel, $preAdditionalLocationList, $partner_info, $supplier_info->email, $partner_info->email, $super_admin_info->email, $admin_info->email, $driver_info, $supplier_id, $clients_file_name_cc_partner, $subject);
                    if(isset($driver_info->email) && !empty($driver_info->email)) {
                    // self::sendEmailSupplierAssignToDriver($bookingSel, $additionalLocationList, $partner_info, $supplier_info->email, $partner_info->email, $super_admin_info->email, $admin_info->email, $driver_info, $supplier_id, $clients_file_name, $subject);
                    }
                    $subject_sms = 'Supplier Assign to Chauffeur SMS';
                    $clients_file_name_sms = 'clients_supplier_assign_to_driver_sms';
                    if(isset($driver_info->contact_no) && !empty($driver_info->contact_no)) {
                    self::sendSmsSupplierAssignToDriver($bookingSel,$additionalLocationList,$partner_info,$supplier_info->email,$partner_info->email,$super_admin_info->email,$admin_info->email,$driver_info,$supplier_id,$clients_file_name_sms,$subject_sms);
                    }
                    if(isset($driver_info->contact_no) && !empty($driver_info->contact_no) && $driver_info->contact_no !=null){
                        $en_en_code_user_id = Globallibrary::en_en_code($driver_info->id);
                        $en_en_code_user_booking_id = Globallibrary::en_en_code($bookingSel->id);
                        $data['sms_response'] = Globallibrary::gw_send_sms("APISDKY4M18Q5", "APISDKY4M18Q5SDKY4", "JPS", "+81-".$driver_info->contact_no, "<a href='http://ec2-15-152-241-226.ap-northeast-3.compute.amazonaws.com/user_auto_login/'".$en_en_code_user_id."'/'".$en_en_code_user_booking_id.">Click on link</a>");
                    }else{
                        $en_en_code_user_id = Globallibrary::en_en_code($driver_info->id);
                        $en_en_code_user_booking_id = Globallibrary::en_en_code($bookingSel->id);
                        $data['sms_response'] = Globallibrary::gw_send_sms("APISDKY4M18Q5", "APISDKY4M18Q5SDKY4", "JPS", "+81-8036935369", "<a href='http://ec2-15-152-241-226.ap-northeast-3.compute.amazonaws.com/user_auto_login/'".$en_en_code_user_id."'/'".$en_en_code_user_booking_id.">Click on link</a>");
                    }
                }
            }

            Globallibrary::getFlashSessionMessage('success', '', 'Updated successfully');
            return redirect(ADMIN . '/booking/driver_assigned');
        }
    }

    public function sendEmailDriverDispatchByAdmin($datas,$loginRoleSel, $additionalLocationList, $partner_info, $bookingSel, $supplier_email, $partner_email, $super_admin_email, $admin_email, $driver_info, $driverProcessStatus, $clients_file_name, $subject)
    {
        Mail::send('email_template.' . $clients_file_name, [
            'datas' => $datas,
            'partner_info' => $partner_info,
            'driver_info' => $driver_info,
            'driver_process_status' => $driverProcessStatus,
            'bookingSel' => $bookingSel,
            'additionalLocationList' => $additionalLocationList,
            'loginRoleSel' => $loginRoleSel
        ], function ($message) use ($supplier_email,$partner_info, $partner_email, $super_admin_email, $admin_email, $subject) {
            $message->from(ADMIN_EMAIL_FROM, COMPANY_NAME);
            $message->to($partner_email);
            $message->cc(CC_EMAIL);
            $message->replyTo(COMPANY_EMAIL);
            $message->subject($subject);
        });

        if(isset($partner_info->multiple_email) && !empty($partner_info->multiple_email)){
            $multipleArr = Globallibrary::multipleEmailArrListing($partner_info->multiple_email);
        }else{
            $multipleArr = '';
        }
        if(isset($multipleArr) && !empty($multipleArr) && $multipleArr != null && $multipleArr != ''){
            foreach ($multipleArr as $key => $value) {
                if(isset($value) && !empty($value)){
                    Mail::send('email_template.' . $clients_file_name, [
                        'datas' => $datas,
                        'partner_info' => $partner_info,
                        'driver_info' => $driver_info,
                        'driver_process_status' => $driverProcessStatus,
                        'bookingSel' => $bookingSel,
                        'additionalLocationList' => $additionalLocationList,
                        'loginRoleSel' => $loginRoleSel
                    ], function ($message) use ($value,$supplier_email,$partner_info, $partner_email, $super_admin_email, $admin_email, $subject) {
                        $message->from(ADMIN_EMAIL_FROM, COMPANY_NAME);
                        $message->to($value);
                        $message->replyTo(COMPANY_EMAIL);
                        $message->subject($subject);
                    });
                }
            }
        }

    }
    public function sendEmailDriverDispatchBySupplier($loginRoleSel, $additionalLocationList, $partner_info, $bookingSel, $supplier_email, $partner_email, $super_admin_email, $admin_email, $driver_info, $driverProcessStatus, $clients_file_name, $subject)
    {
        Mail::send('email_template.' . $clients_file_name, [
            'partner_info' => $partner_info,
            'driver_info' => $driver_info,
            'driver_process_status' => $driverProcessStatus,
            'bookingSel' => $bookingSel,
            'additionalLocationList' => $additionalLocationList,
            'loginRoleSel' => $loginRoleSel
        ], function ($message) use ($supplier_email,$partner_info, $partner_email, $super_admin_email, $admin_email, $subject) {
            $message->from(ADMIN_EMAIL_FROM, COMPANY_NAME);
            $message->to($partner_email);
            $message->cc(CC_EMAIL);
            $message->replyTo(COMPANY_EMAIL);
            $message->subject($subject);
        });

        if(isset($partner_info->multiple_email) && !empty($partner_info->multiple_email)){
            $multipleArr = Globallibrary::multipleEmailArrListing($partner_info->multiple_email);
        }else{
            $multipleArr = '';
        }
        if(isset($multipleArr) && !empty($multipleArr) && $multipleArr != null && $multipleArr != ''){
            foreach ($multipleArr as $key => $value) {
                if(isset($value) && !empty($value)){
                    Mail::send('email_template.' . $clients_file_name, [
                        'partner_info' => $partner_info,
                        'driver_info' => $driver_info,
                        'driver_process_status' => $driverProcessStatus,
                        'bookingSel' => $bookingSel,
                        'additionalLocationList' => $additionalLocationList,
                        'loginRoleSel' => $loginRoleSel
                    ], function ($message) use ($value,$supplier_email,$partner_info, $partner_email, $super_admin_email, $admin_email, $subject) {
                        $message->from(ADMIN_EMAIL_FROM, COMPANY_NAME);
                        $message->to($value);
                        $message->replyTo(COMPANY_EMAIL);
                        $message->subject($subject);
                    });
                }
            }
        }

    }

    public function driverStatusUpdate(Request $request, $action_by = false, $id = false)
    {
        if ($request->isMethod('post')) {
            $datas = $request->all();
            $validator = Validator::make($request->all(), [
                'driver_process_status_id' => 'required'
            ]);
            if ($validator->fails()) {
                Globallibrary::getFlashSessionMessage('error', '', 'Chauffeur Status Choose Required');
                if ($action_by == 'dashboard') {
                    return redirect()->back();
                } elseif ($action_by == 'booking_list') {
                    return redirect()->back();
                } else {
                    return redirect()->back();
                }
            }
            $bookingSel = $this->booking->bookingDetail($id);
            if ($bookingSel->driver_process_status_id == $datas['driver_process_status_id']) {
                Globallibrary::getFlashSessionMessage('error', '', 'You Can not choose same status!');
                return redirect()->back();
            }
            if (in_array(Auth::user()->role_id, [1, 2])) {
                if (isset($datas['driver_process_status_id']) && in_array($datas['driver_process_status_id'], [1, 2, 3, 4, 5, 6, 7, 8])) {

                    if($datas['driver_process_status_id'] == 2){
                        $this->booking->adminSupplierDriverDispatchStatus($datas, $id);
                        $subject = 'Chauffeur Dispatch By Momento jP -'.$this->booking->bookingDetail($bookingSel->id)->booking_no;
                    }else{
                        $this->booking->editDriverStatus($datas, $id);
                        $subject = 'Chauffeur Status By Momento jP -'.$this->booking->bookingDetail($bookingSel->id)->booking_no;
                        //$subject = 'Chauffeur Status By Momento jP';
                    }
                    $bookingSel = $this->booking->bookingDetail($id);
                    $additionalLocationList = $this->booking->additionalLocationList($id);

                    $clients_file_name = 'clients_driver_dispatch_status';
                    $driverProcessStatusSel = Globallibrary::driverProcessStatusSel($datas['driver_process_status_id']);
                    $driver_info = Globallibrary::getUserSel($bookingSel->driver_id);
                    $supplier_info = Globallibrary::getUserSel($bookingSel->supplier_id);
                    $partner_info = Globallibrary::getUserSel($bookingSel->partner_id);
                    $super_admin_info = Globallibrary::getUserSel(1);
                    $admin_info = Globallibrary::getUserSel(2);
                    $loginRoleSel = Globallibrary::getuserrole(Auth::user()->id);
                    if($datas['driver_process_status_id'] == 2){
                        // self::sendEmailDriverDispatchByAdmin($datas,$loginRoleSel, $additionalLocationList, $partner_info, $bookingSel, $supplier_info->email, $partner_info->email, $super_admin_info->email, $admin_info->email, $driver_info, $driverProcessStatusSel->title, $clients_file_name, $subject);
                    }
                    if($datas['driver_process_status_id'] > 2){
                        $datas['user_id'] = $bookingSel->driver_id;
                        $datas['booking_id'] = $bookingSel->id;
                        $datas['ip_address'] = $this->ip_address;
                        $datas['country_name'] = isset($this->location->countryName) ? $this->location->countryName : '';
                        $datas['country_code'] = isset($this->location->countryCode) ? $this->location->countryCode : '';
                        $datas['region_code'] = isset($this->location->regionCode) ? $this->location->regionCode : '';
                        $datas['region_name'] = isset($this->location->regionName) ? $this->location->regionName : '';
                        $datas['city_name'] = isset($this->location->cityName) ? $this->location->cityName : '';
                        $datas['zipcode'] = isset($this->location->zipCode) ? $this->location->zipCode : '';
                        $datas['latitude'] = isset($this->location->latitude) ? $this->location->latitude : '';
                        $datas['longitude'] = isset($this->location->longitude) ? $this->location->longitude : '';
                        $datas['area_code'] = isset($this->location->areaCode) ? $this->location->areaCode : '';

                        $datas['agent_platform'] = $this->agent->platform();
                        $datas['agent_platform_version'] = $this->agent->version($datas['agent_platform']);
                        $datas['agent_browser'] = $this->agent->browser();
                        $datas['agent_browser_version'] = $this->agent->version($datas['agent_browser']);
                        $datas['agent_device'] = $this->agent->device();

                        $current_id = $this->booking->saveDriverLocationTrack($datas);
                        $this->booking->saveDriverStatusTrack($datas);
                        $bookingDriverLocationTrackList = $this->booking->bookingDriverLocationTrackDetailList($id);
                        // self::sendEmailCompletedJourney($datas,$bookingSel, $additionalLocationList, $partner_info, $supplier_info->email, $partner_info->email, $super_admin_info->email, $admin_info->email, $driver_info, $driverProcessStatusSel->title, $clients_file_name, $subject,'',$bookingDriverLocationTrackList);

                    }

                    Globallibrary::getFlashSessionMessage('success', '', 'Updated successfully');
                    if ($datas['driver_process_status_id'] == 1) {
                        return redirect(ADMIN . '/booking/list');
                    } elseif ($datas['driver_process_status_id'] == 2) {
                        return redirect(ADMIN . '/booking/driver_dispatch');
                    } elseif ($datas['driver_process_status_id'] == 3) {
                        return redirect(ADMIN . '/booking/on_the_way');
                    } elseif ($datas['driver_process_status_id'] == 4) {
                        return redirect(ADMIN . '/booking/on_location');
                    } elseif ($datas['driver_process_status_id'] == 5) {
                        return redirect(ADMIN . '/booking/meet');
                    } elseif ($datas['driver_process_status_id'] == 6) {
                        return redirect(ADMIN . '/booking/on_boarding');
                    } elseif ($datas['driver_process_status_id'] == 7) {
                        return redirect(ADMIN . '/booking/additional_stop');
                    } elseif ($datas['driver_process_status_id'] == 8) {
                        return redirect(ADMIN . '/booking/completed');
                    } else {
                        return redirect()->back();
                    }

                } else {
                    Globallibrary::getFlashSessionMessage('error', '', 'You Can not update of this status!');
                }
            } elseif (in_array(Auth::user()->role_id, [5])) {
                if (isset($datas['driver_process_status_id']) && in_array($datas['driver_process_status_id'], [2])) {
                    $this->booking->adminSupplierDriverDispatchStatus($datas, $id);
                    $bookingSel = $this->booking->bookingDetail($id);
                    $additionalLocationList = $this->booking->additionalLocationList($id);
                    $subject = 'Chauffeur Dispatch By Supplier -'.$this->booking->bookingDetail($bookingSel->id)->booking_no;
                    $clients_file_name = 'clients_driver_dispatch_status';
                    $driverProcessStatusSel = Globallibrary::driverProcessStatusSel($datas['driver_process_status_id']);
                    $driver_info = Globallibrary::getUserSel($bookingSel->driver_id);
                    $supplier_info = Globallibrary::getUserSel($bookingSel->supplier_id);
                    $partner_info = Globallibrary::getUserSel($bookingSel->partner_id);
                    $super_admin_info = Globallibrary::getUserSel(1);
                    $admin_info = Globallibrary::getUserSel(2);
                    $loginRoleSel = Globallibrary::getuserrole(Auth::user()->id);

                    if($datas['driver_process_status_id'] == 2){
                        // self::sendEmailDriverDispatchBySupplier($loginRoleSel, $additionalLocationList, $partner_info, $bookingSel, $supplier_info->email, $partner_info->email, $super_admin_info->email, $admin_info->email, $driver_info, $driverProcessStatusSel->title, $clients_file_name, $subject);
                    }

                    // if($datas['driver_process_status_id'] > 2){
                        // $datas['user_id'] = $bookingSel->driver_id;
                        // $datas['booking_id'] = $bookingSel->id;
                        // $datas['ip_address'] = $this->ip_address;
                    //     $current_id = $this->booking->saveDriverLocationTrack($datas);
                    //     $bookingDriverLocationTrackList = $this->booking->bookingDriverLocationTrackDetailList($id);
                    //     // self::sendEmailCompletedJourney($datas,$bookingSel, $additionalLocationList, $partner_info, $supplier_info->email, $partner_info->email, $super_admin_info->email, $admin_info->email, $driver_info, $driverProcessStatusSel->title, $clients_file_name, $subject,'',$bookingDriverLocationTrackList);
                    // }

                    Globallibrary::getFlashSessionMessage('success', '', 'Chauffeur Dispatch successfully');
                    return redirect(ADMIN . '/booking/driver_dispatch');
                } else {
                    Globallibrary::getFlashSessionMessage('error', '', 'You Can not update of this status!');
                }
            } elseif (in_array(Auth::user()->role_id, [4])) {
                if (isset($datas['driver_process_status_id']) && !in_array($datas['driver_process_status_id'], [1, 2])) {
                    if ($bookingSel->driver_process_status_id == $datas['driver_process_status_id']) {
                        Globallibrary::getFlashSessionMessage('error', '', 'You Can not choose same status as previous!');
                        return redirect()->back();
                    }
                    $this->booking->editDriverStatus($datas, $id);
                    $datas['user_id'] = Auth::user()->id;
                    $datas['booking_id'] = $id;
                    $datas['ip_address'] = $this->ip_address;

                    $datas['country_name'] = isset($this->location->countryName) ? $this->location->countryName : '';
                    $datas['country_code'] = isset($this->location->countryCode) ? $this->location->countryCode : '';
                    $datas['region_code'] = isset($this->location->regionCode) ? $this->location->regionCode : '';
                    $datas['region_name'] = isset($this->location->regionName) ? $this->location->regionName : '';
                    $datas['city_name'] = isset($this->location->cityName) ? $this->location->cityName : '';
                    $datas['zipcode'] = isset($this->location->zipCode) ? $this->location->zipCode : '';
                    $datas['latitude'] = isset($this->location->latitude) ? $this->location->latitude : '';
                    $datas['longitude'] = isset($this->location->longitude) ? $this->location->longitude : '';
                    $datas['area_code'] = isset($this->location->areaCode) ? $this->location->areaCode : '';

                    $datas['agent_platform'] = $this->agent->platform();
                    $datas['agent_platform_version'] = $this->agent->version($datas['agent_platform']);
                    $datas['agent_browser'] = $this->agent->browser();
                    $datas['agent_browser_version'] = $this->agent->version($datas['agent_browser']);
                    $datas['agent_device'] = $this->agent->device();

                    $current_id = $this->booking->saveDriverLocationTrack($datas);
                    $this->booking->saveDriverStatusTrack($datas);
                    if (isset($datas['message']) && !empty($datas['message']) && $datas['message'] != null) {
                        $this->booking->saveDriverMessage($current_id, $datas);
                    }
                    $bookingSel = $this->booking->bookingDetail($id);
                    $additionalLocationList = $this->booking->additionalLocationList($id);
                    $subject = 'Chauffeur Status -'.$this->booking->bookingDetail($bookingSel->id)->booking_no;
                    $clients_file_name = 'clients_driver_status';
                    $driverProcessStatusSel = Globallibrary::driverProcessStatusSel($datas['driver_process_status_id']);
                    $driver_info = Globallibrary::getUserSel($bookingSel->driver_id);
                    $supplier_info = Globallibrary::getUserSel($bookingSel->supplier_id);
                    $partner_info = Globallibrary::getUserSel($bookingSel->partner_id);
                    $super_admin_info = Globallibrary::getUserSel(1);
                    $admin_info = Globallibrary::getUserSel(2);
                    $driverMessageSel = $this->booking->driverMessageSel($driver_info->id, $id, $driverProcessStatusSel->id);
                    // if($datas['driver_process_status_id'] != 8){
                    //     // self::sendEmail($bookingSel, $additionalLocationList, $partner_info, $supplier_info->email, $partner_info->email, $super_admin_info->email, $admin_info->email, $driver_info, $driverProcessStatusSel->title, $clients_file_name, $subject, $driverMessageSel);
                    // }
                    if($datas['driver_process_status_id'] > 2){
                        $bookingDriverLocationTrackList = $this->booking->bookingDriverLocationTrackDetailList($id);
                        // self::sendEmailCompletedJourney($datas,$bookingSel, $additionalLocationList, $partner_info, $supplier_info->email, $partner_info->email, $super_admin_info->email, $admin_info->email, $driver_info, $driverProcessStatusSel->title, $clients_file_name, $subject, $driverMessageSel,$bookingDriverLocationTrackList);
                    }

                    Globallibrary::getFlashSessionMessage('success', '', 'Updated successfully');
                    if ($datas['driver_process_status_id'] == 1) {
                        return redirect(ADMIN . '/booking/list');
                    } elseif ($datas['driver_process_status_id'] == 2) {
                        return redirect(ADMIN . '/booking/driver_dispatch');
                    } elseif ($datas['driver_process_status_id'] == 3) {
                        return redirect(ADMIN . '/booking/on_the_way');
                    } elseif ($datas['driver_process_status_id'] == 4) {
                        return redirect(ADMIN . '/booking/on_location');
                    } elseif ($datas['driver_process_status_id'] == 5) {
                        return redirect(ADMIN . '/booking/meet');
                    } elseif ($datas['driver_process_status_id'] == 6) {
                        return redirect(ADMIN . '/booking/on_boarding');
                    } elseif ($datas['driver_process_status_id'] == 7) {
                        return redirect(ADMIN . '/booking/additional_stop');
                    } elseif ($datas['driver_process_status_id'] == 8) {
                        return redirect(ADMIN . '/booking/completed');
                    } else {
                        return redirect()->back();
                    }
                } else {
                    Globallibrary::getFlashSessionMessage('error', '', 'You Can not update of this status!');
                    return redirect()->back();
                }
            } else {
                $this->booking->editDriverStatus($datas, $id);
                Globallibrary::getFlashSessionMessage('success', '', 'Updated successfully');
            }
            if ($action_by == 'dashboard') {
                return redirect(ADMIN . '/dashboard');
            } elseif ($action_by == 'booking_list') {
                if ($datas['driver_process_status_id'] == 1) {
                    return redirect(ADMIN . '/booking/list');
                } elseif ($datas['driver_process_status_id'] == 2) {
                    return redirect(ADMIN . '/booking/driver_dispatch');
                } elseif ($datas['driver_process_status_id'] == 3) {
                    return redirect(ADMIN . '/booking/on_the_way');
                } elseif ($datas['driver_process_status_id'] == 4) {
                    return redirect(ADMIN . '/booking/on_location');
                } elseif ($datas['driver_process_status_id'] == 5) {
                    return redirect(ADMIN . '/booking/meet');
                } elseif ($datas['driver_process_status_id'] == 6) {
                    return redirect(ADMIN . '/booking/on_boarding');
                } elseif ($datas['driver_process_status_id'] == 7) {
                    return redirect(ADMIN . '/booking/additional_stop');
                } elseif ($datas['driver_process_status_id'] == 8) {
                    return redirect(ADMIN . '/booking/completed');
                } else {
                    return redirect()->back();
                }
            } else {
                return redirect()->back();
            }

        }
    }
    public function driverStatusUpdateEmailData(Request $request, $action_by = false, $id = false)
    {
        if ($request->isMethod('post')) {
            $datas = $request->all();
            $validator = Validator::make($request->all(), [
                'driver_process_status_id' => 'required'
            ]);
            if ($validator->fails()) {
                Globallibrary::getFlashSessionMessage('error', '', 'Chauffeur Status Choose Required');
                if ($action_by == 'dashboard') {
                    return redirect()->back();
                } elseif ($action_by == 'booking_list') {
                    return redirect()->back();
                } else {
                    return redirect()->back();
                }
            }
            $bookingSel = $this->booking->bookingDetail($id);
            if ($bookingSel->driver_process_status_id == $datas['driver_process_status_id']) {
                Globallibrary::getFlashSessionMessage('error', '', 'You Can not choose same status!');
                return redirect()->back();
            }
            if (in_array(Auth::user()->role_id, [1,2,6,5])) {
            $this->booking->adminSupplierDriverStatusEmailData($datas, $id);
            }
            if (in_array(Auth::user()->role_id, [1, 2])) {
                if (isset($datas['driver_process_status_id']) && in_array($datas['driver_process_status_id'], [1, 2, 3, 4, 5, 6, 7, 8])) {

                    if($datas['driver_process_status_id'] == 2){
                        $this->booking->adminSupplierDriverDispatchStatus($datas, $id);
                        $subject = 'Chauffeur Dispatch By Momento jP -'.$this->booking->bookingDetail($bookingSel->id)->booking_no;
                    }else{
                        $this->booking->editDriverStatus($datas, $id);
                        $subject = 'Chauffeur Status By Momento jP -'.$this->booking->bookingDetail($bookingSel->id)->booking_no;
                    }
                    $bookingSel = $this->booking->bookingDetail($id);
                    $additionalLocationList = $this->booking->additionalLocationList($id);

                    $clients_file_name = 'clients_driver_dispatch_status';
                    $driverProcessStatusSel = Globallibrary::driverProcessStatusSel($datas['driver_process_status_id']);
                    $driver_info = Globallibrary::getUserSel($bookingSel->driver_id);
                    $supplier_info = Globallibrary::getUserSel($bookingSel->supplier_id);
                    $partner_info = Globallibrary::getUserSel($bookingSel->partner_id);
                    $super_admin_info = Globallibrary::getUserSel(1);
                    $admin_info = Globallibrary::getUserSel(2);
                    $loginRoleSel = Globallibrary::getuserrole(Auth::user()->id);
                    if($datas['driver_process_status_id'] == 2){
                        // self::sendEmailDriverDispatchByAdmin($datas,$loginRoleSel, $additionalLocationList, $partner_info, $bookingSel, $supplier_info->email, $partner_info->email, $super_admin_info->email, $admin_info->email, $driver_info, $driverProcessStatusSel->title, $clients_file_name, $subject);
                    }
                    if($datas['driver_process_status_id'] > 2){
                        $datas['user_id'] = $bookingSel->driver_id;
                        $datas['booking_id'] = $bookingSel->id;
                        $datas['ip_address'] = $this->ip_address;
                        $current_id = $this->booking->saveDriverLocationTrack($datas);
                        $bookingDriverLocationTrackList = $this->booking->bookingDriverLocationTrackDetailList($id);
                        // self::sendEmailCompletedJourney($datas,$bookingSel, $additionalLocationList, $partner_info, $supplier_info->email, $partner_info->email, $super_admin_info->email, $admin_info->email, $driver_info, $driverProcessStatusSel->title, $clients_file_name, $subject,'',$bookingDriverLocationTrackList);
                    }

                    Globallibrary::getFlashSessionMessage('success', '', 'Updated successfully');
                    if ($datas['driver_process_status_id'] == 1) {
                        return redirect(ADMIN . '/booking/list');
                    } elseif ($datas['driver_process_status_id'] == 2) {
                        return redirect(ADMIN . '/booking/driver_dispatch');
                    } elseif ($datas['driver_process_status_id'] == 3) {
                        return redirect(ADMIN . '/booking/on_the_way');
                    } elseif ($datas['driver_process_status_id'] == 4) {
                        return redirect(ADMIN . '/booking/on_location');
                    } elseif ($datas['driver_process_status_id'] == 5) {
                        return redirect(ADMIN . '/booking/meet');
                    } elseif ($datas['driver_process_status_id'] == 6) {
                        return redirect(ADMIN . '/booking/on_boarding');
                    } elseif ($datas['driver_process_status_id'] == 7) {
                        return redirect(ADMIN . '/booking/additional_stop');
                    } elseif ($datas['driver_process_status_id'] == 8) {
                        return redirect(ADMIN . '/booking/completed');
                    } else {
                        return redirect()->back();
                    }

                } else {
                    Globallibrary::getFlashSessionMessage('error', '', 'You Can not update of this status!');
                }
            } elseif (in_array(Auth::user()->role_id, [5])) {
                if (isset($datas['driver_process_status_id']) && in_array($datas['driver_process_status_id'], [2])) {
                    $this->booking->adminSupplierDriverDispatchStatus($datas, $id);
                    $bookingSel = $this->booking->bookingDetail($id);
                    $additionalLocationList = $this->booking->additionalLocationList($id);
                    $subject = 'Chauffeur Dispatch By Supplier -'.$this->booking->bookingDetail($bookingSel->id)->booking_no;
                    $clients_file_name = 'clients_driver_dispatch_status';
                    $driverProcessStatusSel = Globallibrary::driverProcessStatusSel($datas['driver_process_status_id']);
                    $driver_info = Globallibrary::getUserSel($bookingSel->driver_id);
                    $supplier_info = Globallibrary::getUserSel($bookingSel->supplier_id);
                    $partner_info = Globallibrary::getUserSel($bookingSel->partner_id);
                    $super_admin_info = Globallibrary::getUserSel(1);
                    $admin_info = Globallibrary::getUserSel(2);
                    $loginRoleSel = Globallibrary::getuserrole(Auth::user()->id);

                    if($datas['driver_process_status_id'] == 2){
                        // self::sendEmailDriverDispatchBySupplier($loginRoleSel, $additionalLocationList, $partner_info, $bookingSel, $supplier_info->email, $partner_info->email, $super_admin_info->email, $admin_info->email, $driver_info, $driverProcessStatusSel->title, $clients_file_name, $subject);
                    }

                    // if($datas['driver_process_status_id'] > 2){
                        // $datas['user_id'] = $bookingSel->driver_id;
                        // $datas['booking_id'] = $bookingSel->id;
                        // $datas['ip_address'] = $this->ip_address;
                    //     $current_id = $this->booking->saveDriverLocationTrack($datas);
                    //     $bookingDriverLocationTrackList = $this->booking->bookingDriverLocationTrackDetailList($id);
                    //     // self::sendEmailCompletedJourney($datas,$bookingSel, $additionalLocationList, $partner_info, $supplier_info->email, $partner_info->email, $super_admin_info->email, $admin_info->email, $driver_info, $driverProcessStatusSel->title, $clients_file_name, $subject,'',$bookingDriverLocationTrackList);
                    // }

                    Globallibrary::getFlashSessionMessage('success', '', 'Chauffeur Dispatch successfully');
                    return redirect(ADMIN . '/booking/driver_dispatch');
                } else {
                    Globallibrary::getFlashSessionMessage('error', '', 'You Can not update of this status!');
                }
            } elseif (in_array(Auth::user()->role_id, [4])) {
                if (isset($datas['driver_process_status_id']) && !in_array($datas['driver_process_status_id'], [1, 2])) {
                    if ($bookingSel->driver_process_status_id == $datas['driver_process_status_id']) {
                        Globallibrary::getFlashSessionMessage('error', '', 'You Can not choose same status as previous!');
                        return redirect()->back();
                    }
                    $this->booking->editDriverStatus($datas, $id);
                    $datas['user_id'] = Auth::user()->id;
                    $datas['booking_id'] = $id;
                    $datas['ip_address'] = $this->ip_address;

                    $datas['country_name'] = isset($this->location->countryName) ? $this->location->countryName : '';
                    $datas['country_code'] = isset($this->location->countryCode) ? $this->location->countryCode : '';
                    $datas['region_code'] = isset($this->location->regionCode) ? $this->location->regionCode : '';
                    $datas['region_name'] = isset($this->location->regionName) ? $this->location->regionName : '';
                    $datas['city_name'] = isset($this->location->cityName) ? $this->location->cityName : '';
                    $datas['zipcode'] = isset($this->location->zipCode) ? $this->location->zipCode : '';
                    $datas['latitude'] = isset($this->location->latitude) ? $this->location->latitude : '';
                    $datas['longitude'] = isset($this->location->longitude) ? $this->location->longitude : '';
                    $datas['area_code'] = isset($this->location->areaCode) ? $this->location->areaCode : '';

                    $datas['agent_platform'] = $this->agent->platform();
                    $datas['agent_platform_version'] = $this->agent->version($datas['agent_platform']);
                    $datas['agent_browser'] = $this->agent->browser();
                    $datas['agent_browser_version'] = $this->agent->version($datas['agent_browser']);
                    $datas['agent_device'] = $this->agent->device();

                    $current_id = $this->booking->saveDriverLocationTrack($datas);
                    $this->booking->saveDriverStatusTrack($datas);
                    if (isset($datas['message']) && !empty($datas['message']) && $datas['message'] != null) {
                        $this->booking->saveDriverMessage($current_id, $datas);
                    }
                    $bookingSel = $this->booking->bookingDetail($id);
                    $additionalLocationList = $this->booking->additionalLocationList($id);
                    $subject = 'Chauffeur Status -'.$this->booking->bookingDetail($bookingSel->id)->booking_no;
                    $clients_file_name = 'clients_driver_status';
                    $driverProcessStatusSel = Globallibrary::driverProcessStatusSel($datas['driver_process_status_id']);
                    $driver_info = Globallibrary::getUserSel($bookingSel->driver_id);
                    $supplier_info = Globallibrary::getUserSel($bookingSel->supplier_id);
                    $partner_info = Globallibrary::getUserSel($bookingSel->partner_id);
                    $super_admin_info = Globallibrary::getUserSel(1);
                    $admin_info = Globallibrary::getUserSel(2);
                    $driverMessageSel = $this->booking->driverMessageSel($driver_info->id, $id, $driverProcessStatusSel->id);
                    // if($datas['driver_process_status_id'] != 8){
                    //     // self::sendEmail($bookingSel, $additionalLocationList, $partner_info, $supplier_info->email, $partner_info->email, $super_admin_info->email, $admin_info->email, $driver_info, $driverProcessStatusSel->title, $clients_file_name, $subject, $driverMessageSel);
                    // }
                    if($datas['driver_process_status_id'] > 2){
                        $bookingDriverLocationTrackList = $this->booking->bookingDriverLocationTrackDetailList($id);
                        // self::sendEmailCompletedJourney($datas,$bookingSel, $additionalLocationList, $partner_info, $supplier_info->email, $partner_info->email, $super_admin_info->email, $admin_info->email, $driver_info, $driverProcessStatusSel->title, $clients_file_name, $subject, $driverMessageSel,$bookingDriverLocationTrackList);
                    }

                    Globallibrary::getFlashSessionMessage('success', '', 'Updated successfully');
                    if ($datas['driver_process_status_id'] == 1) {
                        return redirect(ADMIN . '/booking/list');
                    } elseif ($datas['driver_process_status_id'] == 2) {
                        return redirect(ADMIN . '/booking/driver_dispatch');
                    } elseif ($datas['driver_process_status_id'] == 3) {
                        return redirect(ADMIN . '/booking/on_the_way');
                    } elseif ($datas['driver_process_status_id'] == 4) {
                        return redirect(ADMIN . '/booking/on_location');
                    } elseif ($datas['driver_process_status_id'] == 5) {
                        return redirect(ADMIN . '/booking/meet');
                    } elseif ($datas['driver_process_status_id'] == 6) {
                        return redirect(ADMIN . '/booking/on_boarding');
                    } elseif ($datas['driver_process_status_id'] == 7) {
                        return redirect(ADMIN . '/booking/additional_stop');
                    } elseif ($datas['driver_process_status_id'] == 8) {
                        return redirect(ADMIN . '/booking/completed');
                    } else {
                        return redirect()->back();
                    }
                } else {
                    Globallibrary::getFlashSessionMessage('error', '', 'You Can not update of this status!');
                    return redirect()->back();
                }
            } else {
                $this->booking->editDriverStatus($datas, $id);
                Globallibrary::getFlashSessionMessage('success', '', 'Updated successfully');
            }
            if ($action_by == 'dashboard') {
                return redirect(ADMIN . '/dashboard');
            } elseif ($action_by == 'booking_list') {
                if ($datas['driver_process_status_id'] == 1) {
                    return redirect(ADMIN . '/booking/list');
                } elseif ($datas['driver_process_status_id'] == 2) {
                    return redirect(ADMIN . '/booking/driver_dispatch');
                } elseif ($datas['driver_process_status_id'] == 3) {
                    return redirect(ADMIN . '/booking/on_the_way');
                } elseif ($datas['driver_process_status_id'] == 4) {
                    return redirect(ADMIN . '/booking/on_location');
                } elseif ($datas['driver_process_status_id'] == 5) {
                    return redirect(ADMIN . '/booking/meet');
                } elseif ($datas['driver_process_status_id'] == 6) {
                    return redirect(ADMIN . '/booking/on_boarding');
                } elseif ($datas['driver_process_status_id'] == 7) {
                    return redirect(ADMIN . '/booking/additional_stop');
                } elseif ($datas['driver_process_status_id'] == 8) {
                    return redirect(ADMIN . '/booking/completed');
                } else {
                    return redirect()->back();
                }
            } else {
                return redirect()->back();
            }

        }
    }

    public function driverStatusUpdateByDriver(Request $request)
    {
        if ($request->isMethod('post')) {
            $datas = $request->all();
            $action_by = 'booking_auto';
            $id = $datas['booking_id'];
            $encoded_booking_id = Globallibrary::en_en_code($id);
            $validator = Validator::make($request->all(), [
                'driver_process_status_id' => 'required'
            ]);
            if ($validator->fails()) {
                Globallibrary::getFlashSessionMessage('error', '', 'Chauffeur Status Choose Required');
                if ($action_by == 'dashboard') {
                    return redirect(ADMIN . '/dashboard')
                        ->withErrors($validator)
                        ->withInput();
                } elseif ($action_by == 'booking_auto') {
                    return redirect(ADMIN . '/booking/rider/' . $encoded_booking_id)
                        ->withErrors($validator)
                        ->withInput();
                } elseif ($action_by == 'booking_list') {
                    return redirect(ADMIN . '/booking/list')
                        ->withErrors($validator)
                        ->withInput();
                } else {
                    return redirect(ADMIN . '/booking/list')
                        ->withErrors($validator)
                        ->withInput();
                }
            }
            if (in_array(Auth::user()->role_id, [1,2,6,5])) {
                $this->booking->adminSupplierDriverStatusEmailData($datas, $id);
                }
            if (in_array(Auth::user()->role_id, [1, 2])) {
                if (isset($datas['driver_process_status_id']) && in_array($datas['driver_process_status_id'], [1, 2, 3, 4, 5, 6, 7, 8])) {

                    $this->booking->adminSupplierDriverDispatchStatus($datas, $id);
                    $bookingSel = $this->booking->bookingDetail($id);
                    $additionalLocationList = $this->booking->additionalLocationList($id);
                    if($datas['driver_process_status_id'] == 2){
                    $subject = 'Chauffeur Dispatch By Momento jP -'.$this->booking->bookingDetail($bookingSel->id)->booking_no;
                    }else{
                        $this->booking->editDriverStatus($datas, $id);
                        $subject = 'Chauffeur Status By Momento jP -'.$this->booking->bookingDetail($bookingSel->id)->booking_no;
                    }
                    $clients_file_name = 'clients_driver_dispatch_status';
                    $driverProcessStatusSel = Globallibrary::driverProcessStatusSel($datas['driver_process_status_id']);
                    $driver_info = Globallibrary::getUserSel($bookingSel->driver_id);
                    $supplier_info = Globallibrary::getUserSel($bookingSel->supplier_id);
                    $partner_info = Globallibrary::getUserSel($bookingSel->partner_id);
                    $super_admin_info = Globallibrary::getUserSel(1);
                    $admin_info = Globallibrary::getUserSel(2);
                    $loginRoleSel = Globallibrary::getuserrole(Auth::user()->id);

                    if($datas['driver_process_status_id'] == 2){
                        // self::sendEmailDriverDispatchByAdmin($datas,$loginRoleSel, $additionalLocationList, $partner_info, $bookingSel, $supplier_info->email, $partner_info->email, $super_admin_info->email, $admin_info->email, $driver_info, $driverProcessStatusSel->title, $clients_file_name, $subject);
                    }
                    if($datas['driver_process_status_id'] > 2){
                        $datas['user_id'] = $bookingSel->driver_id;
                        $datas['booking_id'] = $bookingSel->id;
                        $datas['ip_address'] = $this->ip_address;
                        $current_id = $this->booking->saveDriverLocationTrack($datas);
                        $bookingDriverLocationTrackList = $this->booking->bookingDriverLocationTrackDetailList($id);
                        // self::sendEmailCompletedJourney($datas,$bookingSel, $additionalLocationList, $partner_info, $supplier_info->email, $partner_info->email, $super_admin_info->email, $admin_info->email, $driver_info, $driverProcessStatusSel->title, $clients_file_name, $subject,'',$bookingDriverLocationTrackList);
                    }

                    Globallibrary::getFlashSessionMessage('success', '', 'Updated successfully');
                    if ($datas['driver_process_status_id'] == 1) {
                        return redirect(ADMIN . '/booking/list');
                    } elseif ($datas['driver_process_status_id'] == 2) {
                        return redirect(ADMIN . '/booking/driver_dispatch');
                    } elseif ($datas['driver_process_status_id'] == 3) {
                        return redirect(ADMIN . '/booking/on_the_way');
                    } elseif ($datas['driver_process_status_id'] == 4) {
                        return redirect(ADMIN . '/booking/on_location');
                    } elseif ($datas['driver_process_status_id'] == 5) {
                        return redirect(ADMIN . '/booking/meet');
                    } elseif ($datas['driver_process_status_id'] == 6) {
                        return redirect(ADMIN . '/booking/on_boarding');
                    } elseif ($datas['driver_process_status_id'] == 7) {
                        return redirect(ADMIN . '/booking/additional_stop');
                    } elseif ($datas['driver_process_status_id'] == 8) {
                        return redirect(ADMIN . '/booking/completed');
                    } else {
                        return redirect()->back();
                    }
                } else {
                    Globallibrary::getFlashSessionMessage('error', '', 'You Can not update of this status!');
                }
            } elseif (in_array(Auth::user()->role_id, [5])) {
                if (isset($datas['driver_process_status_id']) && in_array($datas['driver_process_status_id'], [2])) {
                    $this->booking->adminSupplierDriverDispatchStatus($datas, $id);
                    $bookingSel = $this->booking->bookingDetail($id);
                    $additionalLocationList = $this->booking->additionalLocationList($id);
                    $subject = 'Chauffeur Dispatch By Supplier -'.$this->booking->bookingDetail($bookingSel->id)->booking_no;
                    $clients_file_name = 'clients_driver_dispatch_status';
                    $driverProcessStatusSel = Globallibrary::driverProcessStatusSel($datas['driver_process_status_id']);
                    $driver_info = Globallibrary::getUserSel($bookingSel->driver_id);
                    $supplier_info = Globallibrary::getUserSel($bookingSel->supplier_id);
                    $partner_info = Globallibrary::getUserSel($bookingSel->partner_id);
                    $super_admin_info = Globallibrary::getUserSel(1);
                    $admin_info = Globallibrary::getUserSel(2);
                    $loginRoleSel = Globallibrary::getuserrole(Auth::user()->id);

                    if($datas['driver_process_status_id'] == 2){
                        // self::sendEmailDriverDispatchBySupplier($loginRoleSel, $additionalLocationList, $partner_info, $bookingSel, $supplier_info->email, $partner_info->email, $super_admin_info->email, $admin_info->email, $driver_info, $driverProcessStatusSel->title, $clients_file_name, $subject);
                    }
                    // if($datas['driver_process_status_id'] > 2){
                        // $datas['user_id'] = $bookingSel->driver_id;
                        // $datas['booking_id'] = $bookingSel->id;
                        // $datas['ip_address'] = $this->ip_address;
                    //     $current_id = $this->booking->saveDriverLocationTrack($datas);
                    //     $bookingDriverLocationTrackList = $this->booking->bookingDriverLocationTrackDetailList($id);
                    //     // self::sendEmailCompletedJourney($datas,$bookingSel, $additionalLocationList, $partner_info, $supplier_info->email, $partner_info->email, $super_admin_info->email, $admin_info->email, $driver_info, $driverProcessStatusSel->title, $clients_file_name, $subject,'',$bookingDriverLocationTrackList);
                    // }
                    Globallibrary::getFlashSessionMessage('success', '', 'Chauffeur Dispatch successfully');
                    return redirect(ADMIN . '/booking/driver_dispatch');
                } else {
                    Globallibrary::getFlashSessionMessage('error', '', 'You Can not update of this status!');
                }
            } elseif (in_array(Auth::user()->role_id, [4])) {
                if (isset($datas['driver_process_status_id']) && !in_array($datas['driver_process_status_id'], [1, 2])) {
                    $this->booking->editDriverStatus($datas, $id);
                    $datas['user_id'] = Auth::user()->id;
                    $datas['booking_id'] = $id;
                    $datas['driver_process_status_id'] = $datas['driver_process_status_id'];
                    $datas['ip_address'] = $this->ip_address;

                    $datas['country_name'] = isset($this->location->countryName) ? $this->location->countryName : '';
                    $datas['country_code'] = isset($this->location->countryCode) ? $this->location->countryCode : '';
                    $datas['region_code'] = isset($this->location->regionCode) ? $this->location->regionCode : '';
                    $datas['region_name'] = isset($this->location->regionName) ? $this->location->regionName : '';
                    $datas['city_name'] = isset($this->location->cityName) ? $this->location->cityName : '';
                    $datas['zipcode'] = isset($this->location->zipCode) ? $this->location->zipCode : '';
                    $datas['latitude'] = isset($this->location->latitude) ? $this->location->latitude : '';
                    $datas['longitude'] = isset($this->location->longitude) ? $this->location->longitude : '';
                    $datas['area_code'] = isset($this->location->areaCode) ? $this->location->areaCode : '';

                    $datas['agent_platform'] = $this->agent->platform();
                    $datas['agent_platform_version'] = $this->agent->version($datas['agent_platform']);
                    $datas['agent_browser'] = $this->agent->browser();
                    $datas['agent_browser_version'] = $this->agent->version($datas['agent_browser']);
                    $datas['agent_device'] = $this->agent->device();

                    $current_id = $this->booking->saveDriverLocationTrack($datas);
                    $this->booking->saveDriverStatusTrack($datas);
                    if (isset($datas['message']) && !empty($datas['message']) && $datas['message'] != null) {
                        $this->booking->saveDriverMessage($current_id, $datas);
                    }

                    $bookingSel = $this->booking->bookingDetail($id);
                    $additionalLocationList = $this->booking->additionalLocationList($id);

                    $subject = 'Chauffeur Status -'.$this->booking->bookingDetail($bookingSel->id)->booking_no;

                    $clients_file_name = 'clients_driver_status';
                    $driverProcessStatusSel = Globallibrary::driverProcessStatusSel($datas['driver_process_status_id']);
                    $driver_info = Globallibrary::getUserSel($bookingSel->driver_id);
                    $supplier_info = Globallibrary::getUserSel($bookingSel->supplier_id);
                    $partner_info = Globallibrary::getUserSel($bookingSel->partner_id);
                    $super_admin_info = Globallibrary::getUserSel(1);
                    $admin_info = Globallibrary::getUserSel(2);
                    $driverMessageSel = $this->booking->driverMessageSel($driver_info->id, $id, $driverProcessStatusSel->id);

                    // if($datas['driver_process_status_id'] != 8){
                    //     // self::sendEmail($bookingSel, $additionalLocationList, $partner_info, $supplier_info->email, $partner_info->email, $super_admin_info->email, $admin_info->email, $driver_info, $driverProcessStatusSel->title, $clients_file_name, $subject, $driverMessageSel);
                    // }
                    if($datas['driver_process_status_id'] > 2){
                        $bookingDriverLocationTrackList = $this->booking->bookingDriverLocationTrackDetailList($id);
                        // self::sendEmailCompletedJourney($datas,$bookingSel, $additionalLocationList, $partner_info, $supplier_info->email, $partner_info->email, $super_admin_info->email, $admin_info->email, $driver_info, $driverProcessStatusSel->title, $clients_file_name, $subject, $driverMessageSel,$bookingDriverLocationTrackList);
                    }
                    Globallibrary::getFlashSessionMessage('success','','Updated successfully');
                    if ($datas['driver_process_status_id'] == 1) {
                        return redirect(ADMIN . '/booking/list');
                    } elseif ($datas['driver_process_status_id'] == 2) {
                        return redirect(ADMIN . '/booking/driver_dispatch');
                    } elseif ($datas['driver_process_status_id'] == 3) {
                        return redirect(ADMIN . '/booking/on_the_way');
                    } elseif ($datas['driver_process_status_id'] == 4) {
                        return redirect(ADMIN . '/booking/on_location');
                    } elseif ($datas['driver_process_status_id'] == 5) {
                        return redirect(ADMIN . '/booking/meet');
                    } elseif ($datas['driver_process_status_id'] == 6) {
                        return redirect(ADMIN . '/booking/on_boarding');
                    } elseif ($datas['driver_process_status_id'] == 7) {
                        return redirect(ADMIN . '/booking/additional_stop');
                    } elseif ($datas['driver_process_status_id'] == 8) {
                        return redirect(ADMIN . '/booking/completed');
                    } else {
                        return redirect()->back();
                    }
                } else {
                    return redirect()->back();
                }
            } else {
                $this->booking->editDriverStatus($datas, $id);
                return redirect()->back();
            }

            if ($action_by == 'dashboard') {
                return 'dashboard';
            } elseif ($action_by == 'booking_auto') {
                return 'rider';
            } else {
                return 'pending';
            }

        }
    }



    public function driverStatusUpdateBooking(Request $request, $action_by = false, $id = false)
    {
        if ($request->isMethod('post')) {
            $datas = $request->all();
            $encoded_booking_id = Globallibrary::en_en_code($id);
            $validator = Validator::make($request->all(), [
                'driver_process_status_id' => 'required'
            ]);
            if ($validator->fails()) {
                Globallibrary::getFlashSessionMessage('error', '', 'Chauffeur Status Choose Required');
                if ($action_by == 'dashboard') {
                    return redirect(ADMIN . '/dashboard')
                        ->withErrors($validator)
                        ->withInput();
                } elseif ($action_by == 'booking_list') {
                    return redirect(ADMIN . '/booking/list')
                        ->withErrors($validator)
                        ->withInput();
                } elseif ($action_by == 'booking_auto') {
                    return redirect(ADMIN . '/booking/rider/' . $encoded_booking_id)
                        ->withErrors($validator)
                        ->withInput();
                } else {
                    return redirect(ADMIN . '/booking/list')
                        ->withErrors($validator)
                        ->withInput();
                }
            }

            if (in_array(Auth::user()->role_id, [1, 2])) {
                if (isset($datas['driver_process_status_id']) && in_array($datas['driver_process_status_id'], [1, 2, 3, 4, 5, 6, 7, 8])) {
                    $this->booking->adminSupplierDriverDispatchStatus($datas, $id);
                    $bookingSel = $this->booking->bookingDetail($id);
                    $additionalLocationList = $this->booking->additionalLocationList($id);
                    if($datas['driver_process_status_id'] == 2){
                    $subject = 'Chauffeur Dispatch By Momento jP -'.$this->booking->bookingDetail($bookingSel->id)->booking_no;
                    }else{
                        $subject = 'Chauffeur Status By Momento jP -'.$this->booking->bookingDetail($bookingSel->id)->booking_no;
                    }

                    $clients_file_name = 'clients_driver_dispatch_status';
                    $driverProcessStatusSel = Globallibrary::driverProcessStatusSel($datas['driver_process_status_id']);
                    $driver_info = Globallibrary::getUserSel($bookingSel->driver_id);
                    $supplier_info = Globallibrary::getUserSel($bookingSel->supplier_id);
                    $partner_info = Globallibrary::getUserSel($bookingSel->partner_id);
                    $super_admin_info = Globallibrary::getUserSel(1);
                    $admin_info = Globallibrary::getUserSel(2);
                    $loginRoleSel = Globallibrary::getuserrole(Auth::user()->id);

                    if($datas['driver_process_status_id'] == 2){
                        // self::sendEmailDriverDispatchByAdmin($datas,$loginRoleSel, $additionalLocationList, $partner_info, $bookingSel, $supplier_info->email, $partner_info->email, $super_admin_info->email, $admin_info->email, $driver_info, $driverProcessStatusSel->title, $clients_file_name, $subject);
                    }
                    if($datas['driver_process_status_id'] > 2){
                        $datas['user_id'] = $bookingSel->driver_id;
                        $datas['booking_id'] = $bookingSel->id;
                        $datas['ip_address'] = $this->ip_address;
                        $current_id = $this->booking->saveDriverLocationTrack($datas);
                        $bookingDriverLocationTrackList = $this->booking->bookingDriverLocationTrackDetailList($id);
                        // self::sendEmailCompletedJourney($datas,$bookingSel, $additionalLocationList, $partner_info, $supplier_info->email, $partner_info->email, $super_admin_info->email, $admin_info->email, $driver_info, $driverProcessStatusSel->title, $clients_file_name, $subject,'',$bookingDriverLocationTrackList);
                    }
                    Globallibrary::getFlashSessionMessage('success','','Updated successfully');
                    if ($datas['driver_process_status_id'] == 1) {
                        return redirect(ADMIN . '/booking/list');
                    } elseif ($datas['driver_process_status_id'] == 2) {
                        return redirect(ADMIN . '/booking/driver_dispatch');
                    } elseif ($datas['driver_process_status_id'] == 3) {
                        return redirect(ADMIN . '/booking/on_the_way');
                    } elseif ($datas['driver_process_status_id'] == 4) {
                        return redirect(ADMIN . '/booking/on_location');
                    } elseif ($datas['driver_process_status_id'] == 5) {
                        return redirect(ADMIN . '/booking/meet');
                    } elseif ($datas['driver_process_status_id'] == 6) {
                        return redirect(ADMIN . '/booking/on_boarding');
                    } elseif ($datas['driver_process_status_id'] == 7) {
                        return redirect(ADMIN . '/booking/additional_stop');
                    } elseif ($datas['driver_process_status_id'] == 8) {
                        return redirect(ADMIN . '/booking/completed');
                    } else {
                        return redirect()->back();
                    }

                    // Globallibrary::getFlashSessionMessage('success', '', 'Chauffeur Dispatch successfully');
                    // return redirect(ADMIN . '/booking/driver_dispatch');
                } else {
                    Globallibrary::getFlashSessionMessage('error', '', 'You Can not update of this status!');
                }
            } elseif (in_array(Auth::user()->role_id, [5])) {
                if (isset($datas['driver_process_status_id']) && in_array($datas['driver_process_status_id'], [2])) {
                    $this->booking->adminSupplierDriverDispatchStatus($datas, $id);
                    $bookingSel = $this->booking->bookingDetail($id);
                    $additionalLocationList = $this->booking->additionalLocationList($id);
                    $subject = 'Chauffeur Dispatch By Supplier -'.$this->booking->bookingDetail($bookingSel->id)->booking_no;
                    $clients_file_name = 'clients_driver_dispatch_status';
                    $driverProcessStatusSel = Globallibrary::driverProcessStatusSel($datas['driver_process_status_id']);
                    $driver_info = Globallibrary::getUserSel($bookingSel->driver_id);
                    $supplier_info = Globallibrary::getUserSel($bookingSel->supplier_id);
                    $partner_info = Globallibrary::getUserSel($bookingSel->partner_id);
                    $super_admin_info = Globallibrary::getUserSel(1);
                    $admin_info = Globallibrary::getUserSel(2);
                    $loginRoleSel = Globallibrary::getuserrole(Auth::user()->id);

                    if($datas['driver_process_status_id'] == 2){
                        // self::sendEmailDriverDispatchBySupplier($loginRoleSel, $additionalLocationList, $partner_info, $bookingSel, $supplier_info->email, $partner_info->email, $super_admin_info->email, $admin_info->email, $driver_info, $driverProcessStatusSel->title, $clients_file_name, $subject);
                    }
                    // if($datas['driver_process_status_id'] > 2){
                        // $datas['user_id'] = $bookingSel->driver_id;
                        // $datas['booking_id'] = $bookingSel->id;
                        // $datas['ip_address'] = $this->ip_address;
                    //     $current_id = $this->booking->saveDriverLocationTrack($datas);
                    //     $bookingDriverLocationTrackList = $this->booking->bookingDriverLocationTrackDetailList($id);
                    //     // self::sendEmailCompletedJourney($datas,$bookingSel, $additionalLocationList, $partner_info, $supplier_info->email, $partner_info->email, $super_admin_info->email, $admin_info->email, $driver_info, $driverProcessStatusSel->title, $clients_file_name, $subject,'',$bookingDriverLocationTrackList);
                    // }

                    Globallibrary::getFlashSessionMessage('success', '', 'Chauffeur Dispatch successfully');
                    return redirect(ADMIN . '/booking/driver_dispatch');
                } else {
                    Globallibrary::getFlashSessionMessage('error', '', 'You Can not update of this status!');
                }
            } elseif (in_array(Auth::user()->role_id, [4])) {
                if (isset($datas['driver_process_status_id']) && !in_array($datas['driver_process_status_id'], [1, 2])) {

                    $bookingSel = $this->booking->bookingDetail($id);
                    if($bookingSel->driver_process_status_id == $datas['driver_process_status_id']){
                        Globallibrary::getFlashSessionMessage('error', '', 'You Can not select same status as previous status!');
                        return redirect()->back();
                    }

                    $this->booking->editDriverStatus($datas, $id);
                    $datas['user_id'] = Auth::user()->id;
                    $datas['booking_id'] = $id;
                    $datas['ip_address'] = $this->ip_address;

                    $datas['country_name'] = isset($this->location->countryName) ? $this->location->countryName : '';
                    $datas['country_code'] = isset($this->location->countryCode) ? $this->location->countryCode : '';
                    $datas['region_code'] = isset($this->location->regionCode) ? $this->location->regionCode : '';
                    $datas['region_name'] = isset($this->location->regionName) ? $this->location->regionName : '';
                    $datas['city_name'] = isset($this->location->cityName) ? $this->location->cityName : '';
                    $datas['zipcode'] = isset($this->location->zipCode) ? $this->location->zipCode : '';
                    $datas['latitude'] = isset($this->location->latitude) ? $this->location->latitude : '';
                    $datas['longitude'] = isset($this->location->longitude) ? $this->location->longitude : '';
                    $datas['area_code'] = isset($this->location->areaCode) ? $this->location->areaCode : '';

                    $datas['agent_platform'] = $this->agent->platform();
                    $datas['agent_platform_version'] = $this->agent->version($datas['agent_platform']);
                    $datas['agent_browser'] = $this->agent->browser();
                    $datas['agent_browser_version'] = $this->agent->version($datas['agent_browser']);
                    $datas['agent_device'] = $this->agent->device();

                    $current_id = $this->booking->saveDriverLocationTrack($datas);
                    $this->booking->saveDriverStatusTrack($datas);
                    if (isset($datas['message']) && !empty($datas['message']) && $datas['message'] != null) {
                        $this->booking->saveDriverMessage($current_id, $datas);
                    }

                    $bookingSel = $this->booking->bookingDetail($id);
                    $additionalLocationList = $this->booking->additionalLocationList($id);
                    $subject = 'Chauffeur Status -'.$this->booking->bookingDetail($bookingSel->id)->booking_no;
                    $clients_file_name = 'clients_driver_status';
                    $driverProcessStatusSel = Globallibrary::driverProcessStatusSel($datas['driver_process_status_id']);
                    $driver_info = Globallibrary::getUserSel($bookingSel->driver_id);
                    $supplier_info = Globallibrary::getUserSel($bookingSel->supplier_id);
                    $partner_info = Globallibrary::getUserSel($bookingSel->partner_id);
                    $super_admin_info = Globallibrary::getUserSel(1);
                    $admin_info = Globallibrary::getUserSel(2);
                    $driverMessageSel = $this->booking->driverMessageSel($driver_info->id, $id, $driverProcessStatusSel->id);

                    // if($datas['driver_process_status_id'] != 8){
                    //     // self::sendEmail($bookingSel, $additionalLocationList, $partner_info, $supplier_info->email, $partner_info->email, $super_admin_info->email, $admin_info->email, $driver_info, $driverProcessStatusSel->title, $clients_file_name, $subject, $driverMessageSel);
                    // }
                    if($datas['driver_process_status_id'] > 2){
                        $bookingDriverLocationTrackList = $this->booking->bookingDriverLocationTrackDetailList($id);
                        // self::sendEmailCompletedJourney($datas,$bookingSel, $additionalLocationList, $partner_info, $supplier_info->email, $partner_info->email, $super_admin_info->email, $admin_info->email, $driver_info, $driverProcessStatusSel->title, $clients_file_name, $subject, $driverMessageSel,$bookingDriverLocationTrackList);
                    }

                    Globallibrary::getFlashSessionMessage('success', '', 'Updated successfully');
                    return redirect()->back();
                } else {
                    Globallibrary::getFlashSessionMessage('error', '', 'You Can not update of this status!');
                    return redirect()->back();
                }
            } else {
                $this->booking->editDriverStatus($datas, $id);
                Globallibrary::getFlashSessionMessage('success', '', 'Updated successfully');
                return redirect()->back();
            }
            if ($action_by == 'dashboard') {
                return redirect(ADMIN . '/dashboard');
            } elseif ($action_by == 'booking_list') {
                return redirect(ADMIN . '/booking/list');
            } elseif ($action_by == 'booking_auto') {
                return redirect(ADMIN . '/booking/rider/' . $encoded_booking_id);
            } else {
                return redirect(ADMIN . '/booking/list');
            }

        }
    }



    public function additionalStop(Request $request)
    {
        return $this->booking->additionalStop($request->ids, $request->driver_process_status_ids, $request->additional_stop_location);
    }

    public function sendEmailSupplierChargeToAdmin($booking_id, $partner_info, $admin_email, $supplier_charge_amt,$supplier_tolls_amt,$supplier_parking_amt,$driver_charges,$clients_file_name, $subject)
    {
        Mail::send('email_template.' . $clients_file_name, [
            'partner_info' => $partner_info,
            'booking_id' => $booking_id,
            'supplier_charge_amt' => $supplier_charge_amt,
            'supplier_tolls_amt' => $supplier_tolls_amt,
            'supplier_parking_amt' => $supplier_parking_amt,
            'driver_charges' => $driver_charges
        ], function ($message) use ($admin_email, $subject) {
            $message->from(ADMIN_EMAIL_FROM, COMPANY_NAME);
            $message->to($admin_email);
            $message->cc(CC_EMAIL);
            $message->replyTo(COMPANY_EMAIL);
            $message->subject($subject);
        });
        return true;
    }

    public function updateSupplierChargeAmount(Request $request)
    {
        $subject = 'Supplier Charge Amount ';
        $clients_file_name = 'clients_supplier_charge_amt_to_admin';
        $bookingSel = $this->booking->bookingSel($request->id);
        $driver_info = Globallibrary::getUserSel($bookingSel->driver_id);
        $supplier_info = Globallibrary::getUserSel($bookingSel->supplier_id);
        $partner_info = Globallibrary::getUserSel($bookingSel->partner_id);
        $super_admin_info = Globallibrary::getUserSel(1);
        $admin_info = Globallibrary::getUserSel($request->admin_ids);

        $supplier_tolls_amt = isset($request->supplier_tolls_amt)?$request->supplier_tolls_amt:0;
        $supplier_parking_amt = isset($request->supplier_parking_amt)?$request->supplier_parking_amt:0;

        $driver_waiting_charge_amt_title = isset($request->driver_waiting_charge_amt_title)?$request->driver_waiting_charge_amt_title:'';
        $driver_waiting_charge_amt = isset($request->driver_waiting_charge_amt)?$request->driver_waiting_charge_amt:0;
        $driver_additional_amt_title = isset($request->driver_additional_amt_title)?$request->driver_additional_amt_title:'';
        $driver_additional_amt = isset($request->driver_additional_amt)?$request->driver_additional_amt:0;
        $driver_airport_transfer_charge_title = isset($request->driver_airport_transfer_charge_title)?$request->driver_airport_transfer_charge_title:'';
        $driver_airport_transfer_charge = isset($request->driver_airport_transfer_charge)?$request->driver_airport_transfer_charge:0;
        $driver_disposal_charge_title = isset($request->driver_disposal_charge_title)?$request->driver_disposal_charge_title:'';
        $driver_disposal_charge = isset($request->driver_disposal_charge)?$request->driver_disposal_charge:0;
        $driver_tolls_charge_title = isset($request->driver_tolls_charge_title)?$request->driver_tolls_charge_title:'';
        $driver_tolls_charge = isset($request->driver_tolls_charge)?$request->driver_tolls_charge:0;
        $driver_parking_charge_title = isset($request->driver_parking_charge_title)?$request->driver_parking_charge_title:'';
        $driver_parking_charge = isset($request->driver_parking_charge)?$request->driver_parking_charge:0;
        $driver_late_night_surcharge_title = isset($request->driver_late_night_surcharge_title)?$request->driver_late_night_surcharge_title:'';
        $driver_late_night_surcharge = isset($request->driver_late_night_surcharge)?$request->driver_late_night_surcharge:0;
        $driver_early_morning_surcharge_title = isset($request->driver_early_morning_surcharge_title)?$request->driver_early_morning_surcharge_title:'';
        $driver_early_morning_surcharge = isset($request->driver_early_morning_surcharge)?$request->driver_early_morning_surcharge:0;
        $driver_other_charge_title = isset($request->driver_other_charge_title)?$request->driver_other_charge_title:'';
        $driver_other_charge = isset($request->driver_other_charge)?$request->driver_other_charge:0;
        $driver_tax_title = isset($request->driver_tax_title)?$request->driver_tax_title:'';
        $driver_tax = isset($request->driver_tax)?$request->driver_tax:0;
        $driver_charges = array(
            'driver_waiting_charge_amt_title'=>$driver_waiting_charge_amt_title,
            'driver_waiting_charge_amt'=>$driver_waiting_charge_amt,
            'driver_additional_amt_title'=>$driver_additional_amt_title,
            'driver_additional_amt'=>$driver_additional_amt,
            'driver_airport_transfer_charge_title'=>$driver_airport_transfer_charge_title,
            'driver_airport_transfer_charge'=>$driver_airport_transfer_charge,
            'driver_disposal_charge_title'=>$driver_disposal_charge_title,
            'driver_disposal_charge'=>$driver_disposal_charge,
            'driver_tolls_charge_title'=>$driver_tolls_charge_title,
            'driver_tolls_charge'=>$driver_tolls_charge,
            'driver_parking_charge_title'=>$driver_parking_charge_title,
            'driver_parking_charge'=>$driver_parking_charge,
            'driver_late_night_surcharge_title'=>$driver_late_night_surcharge_title,
            'driver_late_night_surcharge'=>$driver_late_night_surcharge,
            'driver_early_morning_surcharge_title'=>$driver_early_morning_surcharge_title,
            'driver_early_morning_surcharge'=>$driver_early_morning_surcharge,
            'driver_other_charge_title'=>$driver_other_charge_title,
            'driver_other_charge'=>$driver_other_charge,
            'driver_tax_title'=>$driver_tax_title,
            'driver_tax'=>$driver_tax);
        // self::sendEmailSupplierChargeToAdmin($request->id, $partner_info, $admin_info->email,$request->supplier_charge_amt,$supplier_tolls_amt,$supplier_parking_amt,$driver_charges,$clients_file_name, $subject);
        return $this->booking->updateSupplierChargeAmount($request->id, $request->admin_ids,$request->supplier_charge_amt,$supplier_tolls_amt,$supplier_parking_amt,$driver_charges);
    }



    public function sendEmailDriverChargeToSupplier($booking_id, $partner_info, $admin_email, $supplier_info, $driver_waiting_charge_amt_title,$driver_waiting_charge_amt, $driver_additional_amt_title,$driver_additional_amt, $driver_airport_transfer_charge_title,$driver_airport_transfer_charge, $driver_disposal_charge_title,$driver_disposal_charge, $driver_tolls_charge_title,$driver_tolls_charge, $driver_parking_charge_title,$driver_parking_charge, $driver_late_night_surcharge_title,$driver_late_night_surcharge, $driver_early_morning_surcharge_title,$driver_early_morning_surcharge, $driver_other_charge_title,$driver_other_charge, $driver_tax_title,$driver_tax, $clients_file_name, $subject)
    {
        Mail::send('email_template.' . $clients_file_name, [
            'partner_info' => $partner_info,
            'booking_id' => $booking_id,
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
        ], function ($message) use ($admin_email, $supplier_info, $subject) {
            $message->from(ADMIN_EMAIL_FROM, COMPANY_NAME);
            $message->to($supplier_info->email);
            $message->cc(CC_EMAIL);
            $message->replyTo(COMPANY_EMAIL);
            $message->subject($subject);
        });

        if(isset($supplier_info->multiple_email) && !empty($supplier_info->multiple_email)){
            $multipleArr = Globallibrary::multipleEmailArrListing($supplier_info->multiple_email);
        }else{
            $multipleArr = '';
        }
        if(isset($multipleArr) && !empty($multipleArr) && $multipleArr != null && $multipleArr != ''){
            foreach ($multipleArr as $key => $value) {
                if(isset($value) && !empty($value)){
                    Mail::send('email_template.' . $clients_file_name, [
                        'partner_info' => $partner_info,
                        'booking_id' => $booking_id,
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
                    ], function ($message) use ($value,$admin_email, $supplier_info, $subject) {
                        $message->from(ADMIN_EMAIL_FROM, COMPANY_NAME);
                        $message->to($value);
                        $message->replyTo(COMPANY_EMAIL);
                        $message->subject($subject);
                    });
                }
            }
        }


        return true;
    }
    public function updateDriverChargeAmount(Request $request)
    {
        $subject = 'Chauffeur Charge Amount';
        $clients_file_name = 'clients_driver_charge_amt_to_supplier';
        $bookingSel = $this->booking->bookingSel($request->id);
        $driver_info = Globallibrary::getUserSel($bookingSel->driver_id);
        $supplier_info = Globallibrary::getUserSel($bookingSel->supplier_id);
        $partner_info = Globallibrary::getUserSel($bookingSel->partner_id);
        $super_admin_info = Globallibrary::getUserSel(1);
        $admin_info = Globallibrary::getUserSel($request->admin_ids);

        // self::sendEmailDriverChargeToSupplier($request->id, $partner_info, $admin_info->email, $supplier_info,
        //     $request->driver_waiting_charge_amt_title,
        //     $request->driver_waiting_charge_amt,
        //     $request->driver_additional_amt_title,
        //     $request->driver_additional_amt,
        //     $request->driver_airport_transfer_charge_title,
        //     $request->driver_airport_transfer_charge,
        //     $request->driver_disposal_charge_title,
        //     $request->driver_disposal_charge,
        //     $request->driver_tolls_charge_title,
        //     $request->driver_tolls_charge,
        //     $request->driver_parking_charge_title,
        //     $request->driver_parking_charge,
        //     $request->driver_late_night_surcharge_title,
        //     $request->driver_late_night_surcharge,
        //     $request->driver_early_morning_surcharge_title,
        //     $request->driver_early_morning_surcharge,
        //     $request->driver_other_charge_title,
        //     $request->driver_other_charge,
        //     $request->driver_tax_title,
        //     $request->driver_tax,
        //     $clients_file_name, $subject
        // );

        return $this->booking->updateDriverChargeAmount($request->id, $request->admin_ids,
            $request->driver_waiting_charge_amt_title,
            $request->driver_waiting_charge_amt,
            $request->driver_additional_amt_title,
            $request->driver_additional_amt,
            $request->driver_airport_transfer_charge_title,
            $request->driver_airport_transfer_charge,
            $request->driver_disposal_charge_title,
            $request->driver_disposal_charge,
            $request->driver_tolls_charge_title,
            $request->driver_tolls_charge,
            $request->driver_parking_charge_title,
            $request->driver_parking_charge,
            $request->driver_late_night_surcharge_title,
            $request->driver_late_night_surcharge,
            $request->driver_early_morning_surcharge_title,
            $request->driver_early_morning_surcharge,
            $request->driver_other_charge_title,
            $request->driver_other_charge,
            $request->driver_tax_title,
            $request->driver_tax
        );
    }

    public function sendEmailAdminChargeToPartner($booking_id, $partner_info, $partner_email, $admin_charge_amt,$driver_charges, $clients_file_name, $subject)
    {
        Mail::send('email_template.' . $clients_file_name, [
            'partner_info' => $partner_info,
            'booking_id' => $booking_id,
            'admin_charge_amt' => $admin_charge_amt,
            'driver_charges' => $driver_charges
        ], function ($message) use ($partner_info,$partner_email, $subject) {
            $message->from(ADMIN_EMAIL_FROM, COMPANY_NAME);
            $message->to($partner_email);
            $message->cc(CC_EMAIL);
            $message->replyTo(COMPANY_EMAIL);
            $message->subject($subject);
        });

        if(isset($partner_info->multiple_email) && !empty($partner_info->multiple_email)){
            $multipleArr = Globallibrary::multipleEmailArrListing($partner_info->multiple_email);
        }else{
            $multipleArr = '';
        }
        if(isset($multipleArr) && !empty($multipleArr) && $multipleArr != null && $multipleArr != ''){
            foreach ($multipleArr as $key => $value) {
                if(isset($value) && !empty($value) && $value != null && $value != ''){
                    Mail::send('email_template.' . $clients_file_name, [
                        'partner_info' => $partner_info,
                        'booking_id' => $booking_id,
                        'admin_charge_amt' => $admin_charge_amt,
                        'driver_charges' => $driver_charges
                    ], function ($message) use ($value,$partner_info,$partner_email, $subject) {
                        $message->from(ADMIN_EMAIL_FROM, COMPANY_NAME);
                        $message->to($value);
                        $message->replyTo(COMPANY_EMAIL);
                        $message->subject($subject);
                    });
                }
            }
        }

        return true;
    }
    public function updateAdminChargeAmount(Request $request)
    {
        $subject = 'Momento jP Charge Amount';
        $clients_file_name = 'clients_admin_charge_amt_to_partner';
        $bookingSel = $this->booking->bookingSel($request->id);
        // $driver_info = Globallibrary::getUserSel($bookingSel->driver_id);
        // $supplier_info = Globallibrary::getUserSel($bookingSel->supplier_id);
        $partner_info = Globallibrary::getUserSel($bookingSel->partner_id);
        // $super_admin_info = Globallibrary::getUserSel(1);
        // $admin_info = Globallibrary::getUserSel($request->admin_ids);

        $supplier_charge_amt = isset($request->supplier_charge_amt)?$request->supplier_charge_amt:0;
        $driver_waiting_charge_amt_title = isset($request->driver_waiting_charge_amt_title)?$request->driver_waiting_charge_amt_title:'';
        $driver_waiting_charge_amt = isset($request->driver_waiting_charge_amt)?$request->driver_waiting_charge_amt:0;
        $driver_additional_amt_title = isset($request->driver_additional_amt_title)?$request->driver_additional_amt_title:'';
        $driver_additional_amt = isset($request->driver_additional_amt)?$request->driver_additional_amt:0;
        $driver_airport_transfer_charge_title = isset($request->driver_airport_transfer_charge_title)?$request->driver_airport_transfer_charge_title:'';
        $driver_airport_transfer_charge = isset($request->driver_airport_transfer_charge)?$request->driver_airport_transfer_charge:0;
        $driver_disposal_charge_title = isset($request->driver_disposal_charge_title)?$request->driver_disposal_charge_title:'';
        $driver_disposal_charge = isset($request->driver_disposal_charge)?$request->driver_disposal_charge:0;
        $driver_tolls_charge_title = isset($request->driver_tolls_charge_title)?$request->driver_tolls_charge_title:'';
        $driver_tolls_charge = isset($request->driver_tolls_charge)?$request->driver_tolls_charge:0;
        $driver_parking_charge_title = isset($request->driver_parking_charge_title)?$request->driver_parking_charge_title:'';
        $driver_parking_charge = isset($request->driver_parking_charge)?$request->driver_parking_charge:0;
        $driver_late_night_surcharge_title = isset($request->driver_late_night_surcharge_title)?$request->driver_late_night_surcharge_title:'';
        $driver_late_night_surcharge = isset($request->driver_late_night_surcharge)?$request->driver_late_night_surcharge:0;
        $driver_early_morning_surcharge_title = isset($request->driver_early_morning_surcharge_title)?$request->driver_early_morning_surcharge_title:'';
        $driver_early_morning_surcharge = isset($request->driver_early_morning_surcharge)?$request->driver_early_morning_surcharge:0;
        $driver_other_charge_title = isset($request->driver_other_charge_title)?$request->driver_other_charge_title:'';
        $driver_other_charge = isset($request->driver_other_charge)?$request->driver_other_charge:0;
        $driver_tax_title = isset($request->driver_tax_title)?$request->driver_tax_title:'';
        $driver_tax = isset($request->driver_tax)?$request->driver_tax:0;
        $driver_charges = array(
                                'supplier_charge_amt'=>$supplier_charge_amt,
                                'driver_waiting_charge_amt_title'=>$driver_waiting_charge_amt_title,
                                'driver_waiting_charge_amt'=>$driver_waiting_charge_amt,
                                'driver_additional_amt_title'=>$driver_additional_amt_title,
                                'driver_additional_amt'=>$driver_additional_amt,
                                'driver_airport_transfer_charge_title'=>$driver_airport_transfer_charge_title,
                                'driver_airport_transfer_charge'=>$driver_airport_transfer_charge,
                                'driver_disposal_charge_title'=>$driver_disposal_charge_title,
                                'driver_disposal_charge'=>$driver_disposal_charge,
                                'driver_tolls_charge_title'=>$driver_tolls_charge_title,
                                'driver_tolls_charge'=>$driver_tolls_charge,
                                'driver_parking_charge_title'=>$driver_parking_charge_title,
                                'driver_parking_charge'=>$driver_parking_charge,
                                'driver_late_night_surcharge_title'=>$driver_late_night_surcharge_title,
                                'driver_late_night_surcharge'=>$driver_late_night_surcharge,
                                'driver_early_morning_surcharge_title'=>$driver_early_morning_surcharge_title,
                                'driver_early_morning_surcharge'=>$driver_early_morning_surcharge,
                                'driver_other_charge_title'=>$driver_other_charge_title,
                                'driver_other_charge'=>$driver_other_charge,
                                'driver_tax_title'=>$driver_tax_title,
                                'driver_tax'=>$driver_tax);

        // // self::sendEmailAdminChargeToPartner($request->id, $partner_info, $partner_info->email, $request->admin_charge_amt,$driver_charges, $clients_file_name, $subject);

        return $this->booking->updateAdminChargeAmount($request->id, $request->admin_ids, $request->partner_ids, $request->admin_charge_amt,$driver_charges);
    }

    public function updateAdminNote(Request $request)
    {
        return $this->booking->updateAdminNote($request->id, $request->admin_ids, $request->partner_ids, $request->admin_note);
    }

    public function sendEmailPaymentStatusUpdate($booking_id, $partner_info, $partner_email, $payment_status_check, $clients_file_name, $subject)
    {
        Mail::send('email_template.' . $clients_file_name, [
            'partner_info' => $partner_info,
            'booking_id' => $booking_id,
            'payment_status_check' => $payment_status_check,
        ], function ($message) use ($partner_info,$partner_email, $subject) {
            $message->from(ADMIN_EMAIL_FROM, COMPANY_NAME);
            $message->to($partner_email);
            $message->cc(CC_EMAIL);
            $message->replyTo(COMPANY_EMAIL);
            $message->subject($subject);
        });

        if(isset($partner_info->multiple_email) && !empty($partner_info->multiple_email)){
            $multipleArr = Globallibrary::multipleEmailArrListing($partner_info->multiple_email);
        }else{
            $multipleArr = '';
        }
        if(isset($multipleArr) && !empty($multipleArr) && $multipleArr != null && $multipleArr != ''){
            foreach ($multipleArr as $key => $value) {
                if(isset($value) && !empty($value) && $value != null && $value != ''){
                    Mail::send('email_template.' . $clients_file_name, [
                        'partner_info' => $partner_info,
                        'booking_id' => $booking_id,
                        'payment_status_check' => $payment_status_check,
                    ], function ($message) use ($value,$partner_info,$partner_email, $subject) {
                        $message->from(ADMIN_EMAIL_FROM, COMPANY_NAME);
                        $message->to($value);
                        $message->replyTo(COMPANY_EMAIL);
                        $message->subject($subject);
                    });
                }
            }
        }

        return true;
    }
    public function paymentStatusUpdate(Request $request)
    {
        $subject = 'Payment Status';
        $clients_file_name = 'clients_admin_payment_status_to_partner';
        $bookingSel = $this->booking->bookingSel($request->id);
        $driver_info = Globallibrary::getUserSel($bookingSel->driver_id);
        $supplier_info = Globallibrary::getUserSel($bookingSel->supplier_id);
        $partner_info = Globallibrary::getUserSel($bookingSel->partner_id);
        $super_admin_info = Globallibrary::getUserSel(1);
        $admin_info = Globallibrary::getUserSel($request->admin_ids);
        // self::sendEmailPaymentStatusUpdate($request->id, $partner_info, $partner_info->email, $request->payment_status_check, $clients_file_name, $subject);

        return $this->booking->updateAdminPaymentStatus($request->id, $request->admin_ids, $request->partner_ids, $request->payment_status_check);
    }


    // start of updateStatus
    public function updateStatus(Request $request)
    {
        return $this->booking->updateStatus($request->id, $request->act);
    }
    // end of updateStatus

    // start of delete
    public function delete(Request $request)
    {
        return $this->booking->bookingDelete($request->id);
    }
    // end of delete

    // start of delete_selected
    public function delete_selected(Request $request)
    {
        $selected_id = $this->booking->delete_selected($request->selected_row);
        return \GuzzleHttp\json_encode($selected_id);
    }
    // end of delete_selected


    public function ajax_add_location(Request $request)
    {
        $datas = $request->all();
        $checkExistTitleCount = DB::table('tbl_location')->where('location_name', $request->location_name)->count();
        if ($checkExistTitleCount > 0) {
            return 0;
        } else {
            $current_id = $this->booking->ajax_add_location($datas);
            return $current_id;
        }
    }

    public function deleteAdditionalLocation(Request $request)
    {
        return $this->booking->deleteAdditionalLocation($request->id);
    }



    public function accountList(Request $request)
    {
        // start of heading title dispaly configuration
        $datas = $request->all();
        $limit = isset($datas['limit']) ? $datas['limit'] : $this->page_limit_default;
        $data['limit'] = $limit;
        $data['title'] = $this->title . '- Account';
        $data['n'] = "1";
        // end of heading title dispaly configuration
        $data['login_role_id'] = $this->login_role_id;
        $data['login_id'] = $this->login_id;

        $data['partners'] = Globallibrary::userRoleList(3);
        $data['suppliers'] = Globallibrary::userRoleList(5);
        $data['vehicles'] = Globallibrary::vehicleList();
        $data['drivers'] = Globallibrary::supplierDriverList(4, $this->login_id);
        $data['driver_process_status'] = Globallibrary::driverProcessStatusList();
        $data['datas'] = $datas;
        $data['segment_2'] = $this->segment_2;
        $data['segment_3'] = $this->segment_3;
        $data['segment_4'] = $this->segment_4;
        if (isset($this->login_role_id) && in_array($this->login_role_id, [1, 2])) {
            $data['assign_to_driver_update_action'] = 'admin_assign_to_driver_update';
        } elseif (isset($this->login_role_id) && in_array($this->login_role_id, [5])) {
            $data['assign_to_driver_update_action'] = 'supplier_assign_to_driver_update';
        } else {
            $data['assign_to_driver_update_action'] = '';
        }

        $data['booking'] = $this->booking->bookingListing($limit, $this->segment_2, 'payment_confirmed', $datas);

        $data['not_invoice'] = $this->booking->bookingListing($limit, $this->segment_2, 'not_invoice', $datas);
        $data['not_invoice_total'] =    $data['not_invoice']->pluck('admin_charge_amt')->sum() +
                                        $data['not_invoice']->pluck('driver_waiting_charge_amt')->sum() +
                                        $data['not_invoice']->pluck('driver_additional_amt')->sum() +
                                        $data['not_invoice']->pluck('driver_airport_transfer_charge')->sum() +
                                        $data['not_invoice']->pluck('driver_disposal_charge')->sum() +
                                        $data['not_invoice']->pluck('driver_tolls_charge')->sum() +
                                        $data['not_invoice']->pluck('driver_parking_charge')->sum() +
                                        $data['not_invoice']->pluck('driver_late_night_surcharge')->sum() +
                                        $data['not_invoice']->pluck('driver_early_morning_surcharge')->sum() +
                                        $data['not_invoice']->pluck('driver_other_charge')->sum() +
                                        $data['not_invoice']->pluck('driver_tax')->sum();

        $data['invoiced'] = $this->booking->bookingListing($limit, $this->segment_2, 'invoiced', $datas);
        $data['invoice_total'] =    $data['invoiced']->pluck('admin_charge_amt')->sum() +
                                    $data['invoiced']->pluck('driver_waiting_charge_amt')->sum() +
                                    $data['invoiced']->pluck('driver_additional_amt')->sum() +
                                    $data['invoiced']->pluck('driver_airport_transfer_charge')->sum() +
                                    $data['invoiced']->pluck('driver_disposal_charge')->sum() +
                                    $data['invoiced']->pluck('driver_tolls_charge')->sum() +
                                    $data['invoiced']->pluck('driver_parking_charge')->sum() +
                                    $data['invoiced']->pluck('driver_late_night_surcharge')->sum() +
                                    $data['invoiced']->pluck('driver_early_morning_surcharge')->sum() +
                                    $data['invoiced']->pluck('driver_other_charge')->sum() +
                                    $data['invoiced']->pluck('driver_tax')->sum();


        $data['payment_pending'] = $this->booking->bookingListing($limit, $this->segment_2, 'payment_pending', $datas);
        $data['payment_pending_total'] =  $data['payment_pending']->pluck('admin_charge_amt')->sum() +
                                        $data['payment_pending']->pluck('driver_waiting_charge_amt')->sum() +
                                        $data['payment_pending']->pluck('driver_additional_amt')->sum() +
                                        $data['payment_pending']->pluck('driver_airport_transfer_charge')->sum() +
                                        $data['payment_pending']->pluck('driver_disposal_charge')->sum() +
                                        $data['payment_pending']->pluck('driver_tolls_charge')->sum() +
                                        $data['payment_pending']->pluck('driver_parking_charge')->sum() +
                                        $data['payment_pending']->pluck('driver_late_night_surcharge')->sum() +
                                        $data['payment_pending']->pluck('driver_early_morning_surcharge')->sum() +
                                        $data['payment_pending']->pluck('driver_other_charge')->sum() +
                                        $data['payment_pending']->pluck('driver_tax')->sum();

        $data['payment_done'] = $this->booking->bookingListing($limit, $this->segment_2, 'payment_confirmed', $datas);
        $data['gross_profit'] = $data['payment_done']->pluck('admin_charge_amt')->sum() +
                                $data['payment_done']->pluck('driver_waiting_charge_amt')->sum() +
                                $data['payment_done']->pluck('driver_additional_amt')->sum() +
                                $data['payment_done']->pluck('driver_airport_transfer_charge')->sum() +
                                $data['payment_done']->pluck('driver_disposal_charge')->sum() +
                                $data['payment_done']->pluck('driver_tolls_charge')->sum() +
                                $data['payment_done']->pluck('driver_parking_charge')->sum() +
                                $data['payment_done']->pluck('driver_late_night_surcharge')->sum() +
                                $data['payment_done']->pluck('driver_early_morning_surcharge')->sum() +
                                $data['payment_done']->pluck('driver_other_charge')->sum() +
                                $data['payment_done']->pluck('driver_tax')->sum();

        $data['supplier_charge_inc_driver_charge'] = $data['payment_done']->pluck('supplier_charge_amt')->sum() +
                                                    $data['payment_done']->pluck('driver_waiting_charge_amt')->sum() +
                                                    $data['payment_done']->pluck('driver_additional_amt')->sum() +
                                                    $data['payment_done']->pluck('driver_airport_transfer_charge')->sum() +
                                                    $data['payment_done']->pluck('driver_disposal_charge')->sum() +
                                                    $data['payment_done']->pluck('driver_tolls_charge')->sum() +
                                                    $data['payment_done']->pluck('driver_parking_charge')->sum() +
                                                    $data['payment_done']->pluck('driver_late_night_surcharge')->sum() +
                                                    $data['payment_done']->pluck('driver_early_morning_surcharge')->sum() +
                                                    $data['payment_done']->pluck('driver_other_charge')->sum() +
                                                    $data['payment_done']->pluck('driver_tax')->sum();
        $data['total_profit_amt'] = $data['gross_profit'] - $data['supplier_charge_inc_driver_charge'];

        $data['page_limit'] = $this->page_limit->page_limitListing();
        return view('backend.booking.account', $data);
    }



    ////// END FOR BACKEND SENCTION PART /////////////
}
