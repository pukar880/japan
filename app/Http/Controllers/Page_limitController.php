<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Http\Requests;
use Session;
use Auth;
use DB;
use File;
use Response;
use App\Libraries\Globallibrary;
use App\Models\Page_limit;
use Input;
use Image;
use Mandrill;


class Page_limitController extends Controller
{
    private $page_limit;
    public function __construct()
    {
//        $this->middleware('auth');
        $this->title = "Page Limit";
        $this->page_limit = new Page_limit();
        $this->page_limit_id = 1;
        $this->toastr_notification_id = 1;
    }

    ////// START FOR BACKEND SENCTION PART /////////////

    // start of index
    public function index(Request $request){
        // start of heading title dispaly configuration
        $data['title'] = $this->title;
        $data['n'] = "1";
        // end of heading title dispaly configuration
        $data['toastr_notification_default'] = Globallibrary::toastrDefaultPosition($this->toastr_notification_id);
        $data['page_limit_default'] = Globallibrary::pageLimitDefault($this->page_limit_id);
        $data['page_limit'] = $this->page_limit->page_limitListing();
        return view('backend.page_limit.index', $data);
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
            $data['page_limitSel'] = $this->page_limit->page_limitSel($id);
            $data['uri_id'] = $id;
        }
        $data['page_limit_first'] = $this->page_limit->page_limit_first();
        $data['page_limit_last'] = $this->page_limit->page_limit_last();
        if ($request->isMethod('post')) {
            $datas = $request->all();
            $validator = Validator::make($request->all(), [
                'limit_no' => 'required|unique:tbl_page_limit_list,limit_no,'.$id,
            ]);
            if($id==false) {
                if ($validator->fails()) {
                    return redirect(ADMIN.'/page_limit/add')
                        ->withErrors($validator)
                        ->withInput();
                }
                $this->page_limit->savePage_limit($datas);
                Globallibrary::getFlashSessionMessage('success','','Added "'.$datas['limit_no'].'" successfully');
            }
            else{
                if ($validator->fails()) {
                    return redirect(ADMIN.'/page_limit/edit/'.$id)
                        ->withErrors($validator)
                        ->withInput();
                }
                $this->page_limit->editPage_limit($datas,$id,$this->page_limit_id);
                Globallibrary::getFlashSessionMessage('success','','Updated "'.$datas['limit_no'].'" successfully');
            }
            return redirect(ADMIN.'/page_limit/list');
        }
        // end of heading title dispaly configuration
        return view('backend.page_limit.form', $data);
    }
    // end of form

    // start of delete
    public function delete(Request $request)
    {
        return $this->page_limit->page_limitDelete($request->id);
    }
    // end of delete

    public function default_limit(Request $request){

        if ($request->isMethod('post')) {
            $datas = $request->all();
            $validator = Validator::make($request->all(), [
                'limit_no' => 'required',
            ]);
            if ($validator->fails()) {
                return redirect(ADMIN.'/page_limit/list')
                    ->withErrors($validator)
                    ->withInput();
            }
            $this->page_limit->edit_page_limit_default($datas,$this->page_limit_id);
            Globallibrary::getFlashSessionMessage('success','','Updated Default Page Limit "'.$datas['limit_no'].'" successfully');
            return redirect(ADMIN.'/page_limit/list');
        }
    }

    public function notification(Request $request){


        if ($request->isMethod('post')) {
            $datas = $request->all();
            $validator = Validator::make($request->all(), [
                'position' => 'required',
            ]);
            if ($validator->fails()) {
                return redirect(ADMIN.'/page_limit/list')
                    ->withErrors($validator)
                    ->withInput();
            }
            if(isset($datas) && !empty($datas)){
                $this->page_limit->edit_toastr_notification_default($datas,$this->toastr_notification_id);
                if($datas['position'] == 'toast-top-right'){
                    $position_name = 'Top Right';
                }elseif ($datas['position'] == 'toast-bottom-right'){
                    $position_name = 'Bottom Right';
                }elseif ($datas['position'] == 'toast-bottom-left'){
                    $position_name = 'Bottom Left';
                }elseif ($datas['position'] == 'toast-top-left'){
                    $position_name = 'Top Left';
                }elseif ($datas['position'] == 'toast-top-full-width'){
                    $position_name = 'Top Full Width';
                }elseif ($datas['position'] == 'toast-bottom-full-width'){
                    $position_name = 'Bottom Full Width';
                }elseif ($datas['position'] == 'toast-top-center'){
                    $position_name = 'Top Center';
                }elseif ($datas['position'] == 'toast-bottom-center'){
                    $position_name = 'Bottom Center';
                }else{
                    $position_name = '';
                }
                Globallibrary::getFlashSessionMessage('success','','Updated Default Notification Position "'.$position_name.'" successfully');
            }


            return redirect(ADMIN.'/page_limit/list');
        }
    }

    // start of shorting
    public function shorting(Request $request){
        if ($request->isMethod('post')) {
            $datas = $request->all();
            Globallibrary::pageLimitShorting('tbl_page_limit_list',$datas);
            Globallibrary::getFlashSessionMessage('success','','Updated Shorting successfully');
            return redirect(ADMIN.'/page_limit/list');
        }
    }
    // end of shorting

    ////// END FOR BACKEND SENCTION PART /////////////
}
