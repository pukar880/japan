<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Http\Requests;
use Auth;
use DB;
use File;
use Response;
use App\Libraries\Globallibrary;
use App\Models\Booking;
use App\Models\Driver_locations;
use App\Models\Page_limit;
use Input;
use Image;
use Mandrill;


class Driver_locationController extends Controller
{
    private $booking;
    private $location;
    private $page_limit;
    public function __construct()
    {
       $this->middleware('auth');
        $this->title = "Location Track";
        $this->booking = new Booking();
        $this->location = new Driver_locations();
        $this->page_limit = new Page_limit();
        $this->page_limit_default = Globallibrary::pageLimitDefault(1);
        $this->table_name = 'tbl_booking_driver_location_track';
    }

    ////// START FOR BACKEND SENCTION PART /////////////

    // start of index
    public function index(Request $request,$booking_id){
        $datas = $request->all();
        $limit = isset($datas['limit'])?$datas['limit']:$this->page_limit_default;
        $data['limit'] = $limit;
        $data['title'] = $this->title;
        $data['n'] = "1";
        $data['bookingSel'] = $this->booking->bookingSel($booking_id);
        $data['location'] = $this->location->locationTrackList($limit,$booking_id);
        $data['page_limit'] = $this->page_limit->page_limitListing();
        return view('backend.booking.location.index', $data);
    }
    // end of index

    // start of delete
    public function delete(Request $request)
    {
        return $this->location->locationDelete($request->id);
    }
    // end of delete

    // start of delete_selected
    public function delete_selected(Request $request)
    {
        $selected_id = $this->location->delete_selected($request->selected_row);
        return \GuzzleHttp\json_encode($selected_id);
    }
    // end of delete_selected

    ////// END FOR BACKEND SENCTION PART /////////////
}
