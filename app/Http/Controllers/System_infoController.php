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
use App\Models\System_info;
use App\Models\Page_limit;
use Input;
use Image;
use Mandrill;


class System_infoController extends Controller
{
    private $system_info;
    private $page_limit;
    public function __construct()
    {
//        $this->middleware('auth');
        $this->title = "System Info";
        $this->system_info = new System_info();
        $this->page_limit = new Page_limit();
        $this->page_limit_default = Globallibrary::pageLimitDefault(1);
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
        $data['system_info'] = $this->system_info->system_infoListing($limit);
        $data['page_limit'] = $this->page_limit->page_limitListing();
        if ($request->isMethod('post')) {
            Globallibrary::changeShorting('system_info',$datas);
            Globallibrary::getFlashSessionMessage('success','','Updated Shorting successfully');
            return redirect(ADMIN.'/system_info/list');
        }
        return view('backend.system_info.index', $data);
    }
    // end of index

    // start of Form
    public function Form(Request $request,$id=false)
    {
        // start of heading title dispaly configuration
        if($id==false) {
            $data['title'] = $this->title . ' - Add';
            $data['btn'] = 'Add';
        }else{
            $data['title'] = $this->title . ' - Update';
            $data['btn'] = 'Update';
            $data['system_infoSel'] = $this->system_info->system_infoSel($id);
            $data['uri_id'] = $id;
        }
        if ($request->isMethod('post')) {
            $datas = $request->all();
            $validator = Validator::make($request->all(), [
                'config_name' => 'required|unique:system_info,config_name,'.$id,
                'config_value' => 'required'
                // 'status' => 'required',
            ]);
            $datas['status'] = 1;
            if($id==false) {
                if ($validator->fails()) {
                    return redirect(ADMIN.'/system_info/add')
                        ->withErrors($validator)
                        ->withInput();
                }
                $this->system_info->saveSystem_info($datas);
                Globallibrary::getFlashSessionMessage('success','','Added "'.$datas['config_name'].'" successfully');
            }
            else{
                if ($validator->fails()) {
                    return redirect(ADMIN.'/system_info/edit/'.$id)
                        ->withErrors($validator)
                        ->withInput();
                }
                $this->system_info->editSystem_info($datas,$id);
                Globallibrary::getFlashSessionMessage('success','','Updated "'.$datas['config_name'].'" successfully');
            }
            return redirect(ADMIN.'/system_info/list');
        }
        // end of heading title dispaly configuration
        return view('backend.system_info.form', $data);
    }
    // end of form

    // start of updateStatus
    public function updateStatus(Request $request)
    {
        return $this->system_info->updateStatus($request->id, $request->act);
    }
    // end of updateStatus

    // start of delete
    public function delete(Request $request)
    {
        return $this->system_info->system_infoDelete($request->id);
    }
    // end of delete

    // start of delete_selected
    public function delete_selected(Request $request)
    {
        $selected_id = $this->system_info->delete_selected($request->selected_row);
        return \GuzzleHttp\json_encode($selected_id);
    }
    // end of delete_selected

    ////// END FOR BACKEND SENCTION PART /////////////
}
