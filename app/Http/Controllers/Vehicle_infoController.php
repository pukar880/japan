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
use App\Models\Vehicle_info;
use App\Models\Page_limit;
use Input;
use Image;
use Mandrill;


class Vehicle_infoController extends Controller
{
    private $vehicle_info;
    private $page_limit;
    public function __construct()
    {
//        $this->middleware('auth');
        $this->title = "Vehicle List";
        $this->vehicle_info = new Vehicle_info();
        $this->page_limit = new Page_limit();
        $this->page_limit_default = Globallibrary::pageLimitDefault(1);
        $this->table_name = 'tbl_vehicle_info';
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
        $data['vehicle_info'] = $this->vehicle_info->vehicle_infoListing($limit);
        $data['page_limit'] = $this->page_limit->page_limitListing();
        if ($request->isMethod('post')) {
            Globallibrary::changeShorting('tbl_vehicle_info',$datas);
            Globallibrary::getFlashSessionMessage('success','','Updated Shorting successfully');
            return redirect(ADMIN.'/vehicle_info/list');
        }
        return view('backend.vehicle_info.index', $data);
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
            $data['vehicle_infoSel'] = $this->vehicle_info->vehicle_infoSel($id);
            $data['uri_id'] = $id;
        }        
        $data['supplierList'] = Globallibrary::userRoleList(5);
        $data['driver_list'] = $this->vehicle_info->driver_list(Auth::user()->id);
        $data['vehicle_type_list'] = $this->vehicle_info->vehicle_type_list();
        $data['luggage_type_list'] = $this->vehicle_info->luggage_type_list();
        $data['fuel_type_list'] = $this->vehicle_info->fuel_type_list();
        $data['body_style_type_list'] = $this->vehicle_info->body_style_type_list();
        if ($request->isMethod('post')) {
            $datas = $request->all();
            // dd($datas);

            // $vehicle_infoResigtratinCount = $this->vehicle_info->vehicle_infoResigtratinCount($datas['registration_no']);
            


            $validator = Validator::make($request->all(), [
                'title' => 'required|unique:tbl_vehicle_info,title,'.$id,
                'manufacturer' => 'required',
                'model' => 'required',
                'colour' => 'required|alpha',
                'vehicle_type_id' => 'required',
                'luggage_type_id' => 'required',
                'registration_no' => 'required|unique:tbl_vehicle_info,registration_no,'.$id,
                'year_of_manufacture' => 'required',
                'status' => 'required',
            ]);

            $title = isset($datas['title'])?$datas['title']:'';
            $request->session()->put('title', $title);
            $manufacturer = isset($datas['manufacturer'])?$datas['manufacturer']:'';
            $request->session()->put('manufacturer', $manufacturer);
            $model = isset($datas['model'])?$datas['model']:'';
            $request->session()->put('model', $model);
            $colour = isset($datas['colour'])?$datas['colour']:'';
            $request->session()->put('colour', $colour);
            $vehicle_age = isset($datas['vehicle_age'])?$datas['vehicle_age']:'';
            $request->session()->put('vehicle_age', $vehicle_age);
            $date_of_registration = isset($datas['date_of_registration'])?$datas['date_of_registration']:'';
            $request->session()->put('date_of_registration', $date_of_registration);
            $year_of_manufacture = isset($datas['year_of_manufacture'])?$datas['year_of_manufacture']:'';
            $request->session()->put('year_of_manufacture', $year_of_manufacture);
            $registration_no = isset($datas['registration_no'])?$datas['registration_no']:'';
            $request->session()->put('registration_no', $registration_no);
            $display_order = isset($datas['display_order'])?$datas['display_order']:'';
            $request->session()->put('display_order', $display_order);

            if(isset($datas['date_of_registration']) && !empty($datas['date_of_registration']) && $datas['date_of_registration'] > date('Y-m-d')){
                Globallibrary::getFlashSessionMessage('error','','Date of registration must be less than today date');
                return redirect()->back();
            }

            if(isset($datas['year_of_manufacture']) && !empty($datas['year_of_manufacture']) && $datas['year_of_manufacture'] > date('Y')){
                Globallibrary::getFlashSessionMessage('error','','Year of manufacture must not be greater than today date');
                return redirect()->back();
            }

            if(!preg_match ("/^[a-zA-Z\s]+$/",$datas['colour'])) {
                Globallibrary::getFlashSessionMessage('error','','Colour must only contain letters!');
                return redirect()->back();
             }


            if(in_array(Auth::user()->role_id,[1,2,6])){
                    $validator = Validator::make($request->all(), [
                        'supplier_id' => 'required'
                    ]);
                }
            if($id==false) {
                // if($vehicle_infoResigtratinCount>0){
                //     Globallibrary::getFlashSessionMessage('error','','this registration no is already registered please try another');
                //     return redirect(ADMIN.'/vehicle_info/add');
                // }
                if ($validator->fails()) {
                    Globallibrary::getFlashSessionMessage('error','',$validator->errors());
                    return redirect(ADMIN.'/vehicle_info/add')
                        ->withErrors($validator->errors())
                        ->withInput();
                    
                    // return redirect(ADMIN.'/vehicle_info/add');
                }
                $this->vehicle_info->saveVehicle_info($datas);

                $request->session()->forget('title');
                $request->session()->forget('manufacturer');
                $request->session()->forget('model');
                $request->session()->forget('colour');
                $request->session()->forget('vehicle_age');
                $request->session()->forget('date_of_registration');
                $request->session()->forget('year_of_manufacture');
                $request->session()->forget('registration_no');
                $request->session()->forget('display_order');

                Globallibrary::getFlashSessionMessage('success','','Added "'.$datas['title'].'" successfully');
            }
            else{
                
                if ($validator->fails()) {
                    Globallibrary::getFlashSessionMessage('error','',$validator->errors());
                    return redirect(ADMIN.'/vehicle_info/edit/'.$id)
                        ->withErrors($validator)
                        ->withInput();
                        // return redirect(ADMIN.'/vehicle_info/edit/'.$id)->withErrors($validator->errors());
                    
                    // return redirect(ADMIN.'/vehicle_info/edit/'.$id);
                }
                $this->vehicle_info->editVehicle_info($datas,$id);
                Globallibrary::getFlashSessionMessage('success','','Updated "'.$datas['title'].'" successfully');
            }
            return redirect(ADMIN.'/vehicle_info/list');
        }
        // end of heading title dispaly configuration
        return view('backend.vehicle_info.form', $data);
    }
    // end of form

    // start of updateStatus
    public function updateStatus(Request $request)
    {
        return $this->vehicle_info->updateStatus($request->id, $request->act);
    }
    // end of updateStatus

    // start of delete
    public function delete(Request $request)
    {
        return $this->vehicle_info->vehicle_infoDelete($request->id);
    }
    // end of delete

    // start of delete_selected
    public function delete_selected(Request $request)
    {
        $selected_id = $this->vehicle_info->delete_selected($request->selected_row);
        return \GuzzleHttp\json_encode($selected_id);
    }
    // end of delete_selected

    ////// END FOR BACKEND SENCTION PART /////////////
}
