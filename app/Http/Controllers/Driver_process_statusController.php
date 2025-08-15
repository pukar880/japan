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
use App\Models\Driver_process_status;
use App\Models\Page_limit;
use Input;
use Image;
use Mandrill;


class Driver_process_statusController extends Controller
{
    private $driver_process_status;
    private $page_limit;
    public function __construct()
    {
//        $this->middleware('auth');
        $this->title = "Child Type";
        $this->driver_process_status = new Driver_process_status();
        $this->page_limit = new Page_limit();
        $this->page_limit_default = Globallibrary::pageLimitDefault(1);
        $this->table_name = 'tbl_driver_process_status';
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
        $data['driver_process_status'] = $this->driver_process_status->driver_process_statusListing($limit);
        $data['page_limit'] = $this->page_limit->page_limitListing();
        if ($request->isMethod('post')) {
            Globallibrary::changeShorting('tbl_driver_process_status',$datas);
            Globallibrary::getFlashSessionMessage('success','','Updated Shorting successfully');
            return redirect(ADMIN.'/driver_process_status/list');
        }
        return view('backend.driver_process_status.index', $data);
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
            $data['driver_process_statusSel'] = $this->driver_process_status->driver_process_statusSel($id);
            $data['uri_id'] = $id;
        }
        if ($request->isMethod('post')) {
            $datas = $request->all();
            $validator = Validator::make($request->all(), [
                'title' => 'required|unique:tbl_driver_process_status,title,'.$id,
                'display_order' => 'required',
                'status' => 'required',
            ]);
            if($id==false) {
                if ($validator->fails()) {
                    return redirect(ADMIN.'/driver_process_status/add')
                        ->withErrors($validator)
                        ->withInput();
                }
                $this->driver_process_status->saveDriver_process_status($datas);
                Globallibrary::getFlashSessionMessage('success','','Added "'.$datas['title'].'" successfully');
            }
            else{
                if ($validator->fails()) {
                    return redirect(ADMIN.'/driver_process_status/edit/'.$id)
                        ->withErrors($validator)
                        ->withInput();
                }
                $this->driver_process_status->editDriver_process_status($datas,$id);
                Globallibrary::getFlashSessionMessage('success','','Updated "'.$datas['title'].'" successfully');
            }
            return redirect(ADMIN.'/driver_process_status/list');
        }
        // end of heading title dispaly configuration
        return view('backend.driver_process_status.form', $data);
    }
    // end of form

    // start of updateStatus
    public function updateStatus(Request $request)
    {
        return $this->driver_process_status->updateStatus($request->id, $request->act);
    }
    // end of updateStatus

    // start of delete
    public function delete(Request $request)
    {
        return $this->driver_process_status->driver_process_statusDelete($request->id);
    }
    // end of delete

    // start of delete_selected
    public function delete_selected(Request $request)
    {
        $selected_id = $this->driver_process_status->delete_selected($request->selected_row);
        return \GuzzleHttp\json_encode($selected_id);
    }
    // end of delete_selected

    ////// END FOR BACKEND SENCTION PART /////////////
}
