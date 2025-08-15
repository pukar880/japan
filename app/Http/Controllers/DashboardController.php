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
use App\Models\Vehicle_type;
use App\Models\Page_limit;
use Input;
use Image;
use Mandrill;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    private $booking;
    private $vehicle_type;
    private $page_limit;

    public function __construct()
    {
        $this->middleware('auth');
        $this->current_date = Globallibrary::normalCurrentDate();
        $this->current_time = Globallibrary::normalCurrentTime();

        $this->title = "Booking";
        $this->booking = new Booking();
        $this->vehicle_type = new Vehicle_type();
        $this->page_limit = new Page_limit();
        $this->page_limit_default = Globallibrary::pageLimitDefault(1);
        $this->table_name = 'tbl_booking';
        $this->current_date = Globallibrary::normalCurrentDate();
        $this->current_time = Globallibrary::normalCurrentTime();
        $this->login_role_id = isset(Auth::user()->role_id)?Auth::user()->role_id:'';
        $this->login_id = isset(Auth::user()->id)?Auth::user()->id:'';

        $this->segment_2 = request()->segment(2);
        $this->segment_3 = request()->segment(3);


    }


    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\Response
     */


    public function index2()
    {
        $data['title'] = 'Dashboard';
        // $data['login_role_id'] = $this->login_role_id;
        // $data['login_id'] = $this->login_id;
        return view(VIEWS_BACKEND . '.dashboard', $data);
    }

    public function index(Request $request){


        $encode_id = Globallibrary::en_en_code(131);
        $encode_booking_id = Globallibrary::en_en_code(31);

        // echo 'user_id : '.$encode_id.'<br>';
        // echo 'booking_id : '.$encode_booking_id.'<br>';
        // die();

        $datas = $request->all();
        $limit = isset($datas['limit'])?$datas['limit']:$this->page_limit_default;

        $data['limit'] = $limit;
        $data['title'] = 'Dashboard';
        $data['n'] = "1";
        // end of heading title dispaly configuration
        $data['login_role_id'] = $this->login_role_id;
        $data['login_id'] = $this->login_id;

        $data['partners'] = Globallibrary::userRoleList(3);
        $data['vehicles'] = Globallibrary::vehicleList();
        // $data['drivers'] = Globallibrary::userRoleList(4);
        $data['drivers'] = Globallibrary::supplierDriverList(4,$this->login_id);
        // dd($data['drivers']);
        // $data['suppliers'] = Globallibrary::userRoleList(5);
        $data['driver_process_status_all'] = Globallibrary::driverProcessStatusAll();

//        $data['driver_process_status'] = Globallibrary::driverProcessStatusList();
        // dd($data['driver_process_status']);
        $data['datas'] = $datas;
        $data['segment_3'] = $this->segment_3;
        // $data['driver_id'] = '';
        if(isset($this->login_role_id) && in_array($this->login_role_id,[1,2,6])){
            $data['assign_to_driver_update_action'] = 'admin_assign_to_driver_update';
        }
        elseif(isset($this->login_role_id) && in_array($this->login_role_id,[5])){
            $data['assign_to_driver_update_action'] = 'supplier_assign_to_driver_update';
        }
        else{
            $data['assign_to_driver_update_action'] = '';
        }
        $data['previous_date'] = Carbon::now()->subHours(24);
        $data['booking'] = $this->booking->dashboardBookingListing($limit,$this->segment_2,$this->segment_3,$datas);
        $data['booking_tomorrow'] = $this->booking->dashboardBookingTomorrowListing($limit,$this->segment_2,$this->segment_3,$datas);
    //    dd($data['booking']);
        $data['page_limit'] = $this->page_limit->page_limitListing();
        return view(VIEWS_BACKEND . '.dashboard', $data);
    }
    // end of index

    public function about()
    {
        return view(VIEWS_BACKEND . '.pages.about');
    }

    public function services()
    {
        return view(VIEWS_BACKEND . '.pages.service');
    }

}
