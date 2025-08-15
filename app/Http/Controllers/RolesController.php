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
use App\Models\Roles;
use Input;
use Image;
use Mandrill;


class RolesController extends Controller
{
    private $roles;
    public function __construct()
    {
//        $this->middleware('auth');
        $this->title = "Roles";
        $this->roles = new Roles();
        $this->table_name = 'tbl_roles';
    }

    ////// START FOR BACKEND SENCTION PART /////////////

    
    public function roles_api(){
        $success= $this->roles->rolesListing();
        return Globallibrary::sendDataResponse($success);
    }
    // start of index
    public function index(Request $request){
        // start of heading title dispaly configuration
        $data['title'] = $this->title;
        $data['n'] = "1";
        // end of heading title dispaly configuration
        $data['roles'] = $this->roles->rolesListing();
        if ($request->isMethod('post')) {
            $datas = $request->all();
//            dd($datas);
            Globallibrary::changeShorting('tbl_roles',$datas);
            Globallibrary::getFlashSessionMessage('success','','Updated Shorting successfully');
            return redirect(ADMIN.'/roles/list');
        }
        return view('backend.roles.index', $data);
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
            $data['rolesSel'] = $this->roles->rolesSel($id);
            $data['uri_id'] = $id;
        }
        if ($request->isMethod('post')) {
            $datas = $request->all();
//            dd($datas);
//            dd(Response::make(json_encode($datas, JSON_PRETTY_PRINT))->header('Content-Type', "application/json"));
//            die();
            $validator = Validator::make($request->all(), [
                'title' => 'required|unique:tbl_roles,title,'.$id,
                'display_order' => 'required',
                'status' => 'required',
            ]);
            if($id==false) {
                if ($validator->fails()) {
                    return redirect(ADMIN.'/roles/add')
                        ->withErrors($validator)
                        ->withInput();
                }
                $this->roles->saveRoles($datas);
                Globallibrary::getFlashSessionMessage('success','','Added "'.$datas['title'].'" successfully');
            }
            else{
//                return Response::make(json_encode($datas, JSON_PRETTY_PRINT))->header('Content-Type', "application/json");
//                die();
                if ($validator->fails()) {
                    return redirect(ADMIN.'/roles/edit/'.$id)
                        ->withErrors($validator)
                        ->withInput();
                }
                $this->roles->editRoles($datas,$id);
                Globallibrary::getFlashSessionMessage('success','','Updated "'.$datas['title'].'" successfully');
            }
            return redirect(ADMIN.'/roles/list');
        }
        // end of heading title dispaly configuration
        return view('backend.roles.form', $data);
    }
    // end of form

    // start of updateStatus
    public function updateStatus(Request $request)
    {
        return $this->roles->updateStatus($request->id, $request->act);
    }
    // end of updateStatus

    // start of delete
    public function delete(Request $request)
    {
        if(in_array($request->id,[1,2])){
            Globallibrary::getFlashSessionMessage('error','','You can not delete this role.');
            return 'error';
        }else{
            return $this->roles->rolesDelete($request->id);
        }

    }
    // end of delete

    ////// END FOR BACKEND SENCTION PART /////////////
}
