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
use App\Models\Locations;
use App\Models\Page_limit;
use Input;
use Image;
use Mandrill;


class LocationController extends Controller
{
    private $location;
    private $page_limit;
    public function __construct()
    {
//        $this->middleware('auth');
        $this->title = "Location";
        $this->location = new Locations();
        $this->page_limit = new Page_limit();
        $this->page_limit_default = Globallibrary::pageLimitDefault(1);
        $this->table_name = 'tbl_location';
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
        $data['location'] = $this->location->locationListing($limit);
        $data['page_limit'] = $this->page_limit->page_limitListing();
        if ($request->isMethod('post')) {
            Globallibrary::changeShorting('tbl_location',$datas);
            Globallibrary::getFlashSessionMessage('success','','Updated Shorting successfully');
            return redirect(ADMIN.'/location/list');
        }
        return view('backend.location.index', $data);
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
            $data['locationSel'] = $this->location->locationSel($id);
            $data['uri_id'] = $id;
        }
        if ($request->isMethod('post')) {
            $datas = $request->all();
            $validator = Validator::make($request->all(), [
                'location_name' => 'required|unique:tbl_location,location_name,'.$id,
                'types' => 'required',
                'display_order' => 'required',
                'status' => 'required',
            ]);
            if($id==false) {
                if ($validator->fails()) {
                    return redirect(ADMIN.'/location/add')
                        ->withErrors($validator)
                        ->withInput();
                }
                $this->location->saveLocation($datas);
                Globallibrary::getFlashSessionMessage('success','','Added "'.$datas['location_name'].'" successfully');
            }
            else{
                if ($validator->fails()) {
                    return redirect(ADMIN.'/location/edit/'.$id)
                        ->withErrors($validator)
                        ->withInput();
                }
                $this->location->editLocation($datas,$id);
                Globallibrary::getFlashSessionMessage('success','','Updated "'.$datas['location_name'].'" successfully');
            }
            return redirect(ADMIN.'/location/list');
        }
        // end of heading title dispaly configuration
        return view('backend.location.form', $data);
    }
    // end of form

    // start of updateStatus
    public function updateStatus(Request $request)
    {
        return $this->location->updateStatus($request->id, $request->act);
    }
    // end of updateStatus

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
