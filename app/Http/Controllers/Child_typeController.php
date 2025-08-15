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
use App\Models\Child_type;
use App\Models\Page_limit;
use Input;
use Image;
use Mandrill;


class Child_typeController extends Controller
{
    private $child_type;
    private $page_limit;
    public function __construct()
    {
//        $this->middleware('auth');
        $this->title = "Child Type";
        $this->child_type = new Child_type();
        $this->page_limit = new Page_limit();
        $this->page_limit_default = Globallibrary::pageLimitDefault(1);
        $this->table_name = 'tbl_child_type';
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
        $data['child_type'] = $this->child_type->child_typeListing($limit);
        $data['page_limit'] = $this->page_limit->page_limitListing();
        if ($request->isMethod('post')) {
            Globallibrary::changeShorting('tbl_child_type',$datas);
            Globallibrary::getFlashSessionMessage('success','','Updated Shorting successfully');
            return redirect(ADMIN.'/child_type/list');
        }
        // $data['sms_response'] = Globallibrary::gw_send_sms("APISDKY4M18Q5", "APISDKY4M18Q5SDKY4", "JPS", "+81-7085785158", "<a href='http://ec2-15-152-241-226.ap-northeast-3.compute.amazonaws.com/user_auto_login/T0RBPQ==/TVRjNA=='>Click here to get pickup request</a>");
        //$data['sms_response'] = Globallibrary::gw_send_sms("APISDKY4M18Q5", "APISDKY4M18Q5SDKY4", "JPS", "+81-8036935369", "<a href='http://ec2-15-152-241-226.ap-northeast-3.compute.amazonaws.com/user_auto_login/T0RBPQ==/TVRjNA=='>Click above link</a>");

        return view('backend.child_type.index', $data);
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
            $data['child_typeSel'] = $this->child_type->child_typeSel($id);
            $data['uri_id'] = $id;
        }
        if ($request->isMethod('post')) {
            $datas = $request->all();
            $validator = Validator::make($request->all(), [
                'title' => 'required|unique:tbl_child_type,title,'.$id,
                'display_order' => 'required',
                'status' => 'required',
            ]);
            if($id==false) {
                if ($validator->fails()) {
                    return redirect(ADMIN.'/child_type/add')
                        ->withErrors($validator)
                        ->withInput();
                }
                $this->child_type->saveChild_type($datas);
                Globallibrary::getFlashSessionMessage('success','','Added "'.$datas['title'].'" successfully');
            }
            else{
                if ($validator->fails()) {
                    return redirect(ADMIN.'/child_type/edit/'.$id)
                        ->withErrors($validator)
                        ->withInput();
                }
                $this->child_type->editChild_type($datas,$id);
                Globallibrary::getFlashSessionMessage('success','','Updated "'.$datas['title'].'" successfully');
            }
            return redirect(ADMIN.'/child_type/list');
        }
        // end of heading title dispaly configuration
        return view('backend.child_type.form', $data);
    }
    // end of form

    // start of updateStatus
    public function updateStatus(Request $request)
    {
        return $this->child_type->updateStatus($request->id, $request->act);
    }
    // end of updateStatus

    // start of delete
    public function delete(Request $request)
    {
        return $this->child_type->child_typeDelete($request->id);
    }
    // end of delete

    // start of delete_selected
    public function delete_selected(Request $request)
    {
        $selected_id = $this->child_type->delete_selected($request->selected_row);
        return \GuzzleHttp\json_encode($selected_id);
    }
    // end of delete_selected

    ////// END FOR BACKEND SENCTION PART /////////////
}
