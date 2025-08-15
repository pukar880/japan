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
use App\Models\Passenger;
use App\Models\Page_limit;
use Input;
use Image;
use Mandrill;


class PassengerController extends Controller
{
    private $passenger;
    private $page_limit;
    public function __construct()
    {
//        $this->middleware('auth');
        $this->title = "Passenger";
        $this->passenger = new Passenger();
        $this->page_limit = new Page_limit();
        $this->page_limit_default = Globallibrary::pageLimitDefault(1);
        $this->table_name = 'tbl_passenger';
    }

    ////// START FOR BACKEND SENCTION PART /////////////

    // start of index
    public function index(Request $request){
        // start of heading title dispaly configuration
        $datas = $request->all();
        if(isset($datas) && !empty($datas)){
            if (isset($datas['limit']) && !empty($datas['limit'])){
                $limit = $datas['limit'];
            }else{
                $limit = $this->page_limit_default;
            }
        }
        else{
            $limit = $this->page_limit_default;
        }
        $data['limit'] = $limit;
        $data['title'] = $this->title;
        $data['n'] = "1";
        // end of heading title dispaly configuration
        $data['passenger'] = $this->passenger->passengerListing($limit);
        $data['page_limit'] = $this->page_limit->page_limitListing();
        if ($request->isMethod('post')) {
            Globallibrary::changeShorting('tbl_passenger',$datas);
            Globallibrary::getFlashSessionMessage('success','','Updated Shorting successfully');
            return redirect(ADMIN.'/passenger/list');
        }
        return view('backend.passenger.index', $data);
    }
    // end of index

    // start of Form
    public function Form(Request $request,$id=false)
    {
        // start of heading title dispaly configuration
        if($id==false) {
            $data['max_order_no'] = Globallibrary::maxShortingNo($this->table_name);
            $data['title'] = $this->title . ' - Add';
            $data['btn'] = 'Add';
        }else{
            $data['title'] = $this->title . ' - Update';
            $data['btn'] = 'Update';
            $data['passengerSel'] = $this->passenger->passengerSel($id);
            $data['uri_id'] = $id;
        }
        $data['vendors'] = Globallibrary::userRoleList(3);
        if ($request->isMethod('post')) {
            $datas = $request->all();
            $validator = Validator::make($request->all(), [
                'fullname' => 'required|unique:tbl_passenger,fullname,'.$id,
                'display_order' => 'required',
                'status' => 'required',
            ]);
            if($id==false) {
                if ($validator->fails()) {
                    return redirect(ADMIN.'/passenger/add')
                        ->withErrors($validator)
                        ->withInput();
                }
                $this->passenger->savePassenger($datas);
                Globallibrary::getFlashSessionMessage('success','','Added "'.$datas['fullname'].'" successfully');
            }
            else{
                if ($validator->fails()) {
                    return redirect(ADMIN.'/passenger/edit/'.$id)
                        ->withErrors($validator)
                        ->withInput();
                }
                $this->passenger->editPassenger($datas,$id);
                Globallibrary::getFlashSessionMessage('success','','Updated "'.$datas['fullname'].'" successfully');
            }
            return redirect(ADMIN.'/passenger/list');
        }
        // end of heading title dispaly configuration
        return view('backend.passenger.form', $data);
    }
    // end of form

    // start of updateStatus
    public function updateStatus(Request $request)
    {
        return $this->passenger->updateStatus($request->id, $request->act);
    }
    // end of updateStatus

    // start of delete
    public function delete(Request $request)
    {
        return $this->passenger->passengerDelete($request->id);
    }
    // end of delete

    // start of delete_selected
    public function delete_selected(Request $request)
    {
        $selected_id = $this->passenger->delete_selected($request->selected_row);
        return \GuzzleHttp\json_encode($selected_id);
    }
    // end of delete_selected

    ////// END FOR BACKEND SENCTION PART /////////////
}
