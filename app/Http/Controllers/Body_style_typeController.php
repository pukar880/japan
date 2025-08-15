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
use App\Models\Body_style_type;
use App\Models\Page_limit;
use Input;
use Image;
use Mandrill;


class Body_style_typeController extends Controller
{
    private $body_style_type;
    private $page_limit;
    public function __construct()
    {
//        $this->middleware('auth');
        // $this->title = "Car Model";
        $this->title = "Vehicle Type";
        $this->body_style_type = new Body_style_type();
        $this->page_limit = new Page_limit();
        $this->page_limit_default = Globallibrary::pageLimitDefault(1);
        $this->table_name = 'tbl_body_style_type';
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
        $data['body_style_type'] = $this->body_style_type->body_style_typeListing($limit);
        $data['page_limit'] = $this->page_limit->page_limitListing();
        if ($request->isMethod('post')) {
            Globallibrary::changeShorting('tbl_body_style_type',$datas);
            Globallibrary::getFlashSessionMessage('success','','Updated Shorting successfully');
            return redirect(ADMIN.'/body_style_type/list');
        }
        return view('backend.body_style_type.index', $data);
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
            $data['body_style_typeSel'] = $this->body_style_type->body_style_typeSel($id);
            $data['uri_id'] = $id;
        }
        if ($request->isMethod('post')) {
            $datas = $request->all();
            $validator = Validator::make($request->all(), [
                'title' => 'required|unique:tbl_body_style_type,title,'.$id,
                'image' => 'required',
                'display_order' => 'required',
                'status' => 'required',
            ]);
            if($id==false) {
                if ($validator->fails()) {
                    return redirect(ADMIN.'/body_style_type/add')
                        ->withErrors($validator)
                        ->withInput();
                }
                
                if (Input::hasFile('image')) {
                    $file = Input::file('image');
                    $ext = $file->getClientOriginalExtension();
                    if (!in_array($ext, ['jpg', 'JPG', 'jpeg', 'JPEG', 'png', 'PNG', 'gif', 'GIF'])) {
                        Globallibrary::getFlashSessionMessage('error', '', 'Invalid Image. Format should be .jpg, .JPG, .jpeg, .JPEG, .png, .PNG');
                        return redirect(ADMIN . '/body_style_type/add');
                    }
                    $image_name = "body_style_type_".date('YmdHis') . ".{$ext}";
                    //  IMAGE RESIZE START HERE  //
                    $directory = RESOURCES_UPLOADS.'/body_style_type/';
                    if(!file_exists($directory)) {
                        $dir_mode = 0777;
                        $dir_recursive = false;
                        @mkdir($directory, $dir_mode, $dir_recursive);
                    }

                    $destination_path = $directory . $image_name;
                    $img = Image::make($file->getRealPath())->orientate();
                    // $img->resize(1200, 489);
                    $img->save($destination_path);
                    //  IMAGE RESIZE END HERE  //
                }
                if (isset($image_name))
                    $datas['image'] = $destination_path;
                    $this->body_style_type->saveBody_style_type($datas);
                    Globallibrary::getFlashSessionMessage('success','','Added "'.$datas['title'].'" successfully');
                }
            else{
                if ($validator->fails()) {
                    return redirect(ADMIN.'/body_style_type/edit/'.$id)
                        ->withErrors($validator)
                        ->withInput();
                }
                if (Input::hasFile('image')) {
                    $file = Input::file('image');
                    $ext = $file->getClientOriginalExtension();
                    if (!in_array($ext, ['jpg', 'JPG', 'jpeg', 'JPEG', 'png', 'PNG', 'gif', 'GIF'])) {
                        Globallibrary::getFlashSessionMessage('error', '', 'Invalid Image. Format should be .jpg, .JPG, .jpeg, .JPEG, .png, .PNG');
                        return redirect(ADMIN.'/body_style_type/edit/'.$id);
                    }
                    $image_name = "body_style_type_".date('YmdHis') . ".{$ext}";
                    //  IMAGE RESIZE START HERE  //
                    $directory = RESOURCES_UPLOADS.'/body_style_type/';
                    if(!file_exists($directory)) {
                        $dir_mode = 0777;
                        $dir_recursive = false;
                        @mkdir($directory, $dir_mode, $dir_recursive);
                    }
                    $destination_path = $directory . $image_name;
                    $img = Image::make($file->getRealPath())->orientate();
                    // $img->resize(1200, 489);
                    $img->save($destination_path);
                    //  IMAGE RESIZE END HERE  //
                }
                if (isset($image_name)) {
                    $datas['image'] = isset($destination_path) ? $destination_path : '';
                }
                else {
                }
                if (isset($image_name)) {
                    $file = DB::table('tbl_body_style_type')->where('id', $id)->value('image');
                    try {
                        unlink($file);
                    } catch (\ErrorException $e) {
                    }
                }
                $this->body_style_type->editBody_style_type($datas,$id);
                Globallibrary::getFlashSessionMessage('success','','Updated "'.$datas['title'].'" successfully');
            }
            return redirect(ADMIN.'/body_style_type/list');
        }
        // end of heading title dispaly configuration
        return view('backend.body_style_type.form', $data);
    }
    // end of form

    // start of updateStatus
    public function updateStatus(Request $request)
    {
        return $this->body_style_type->updateStatus($request->id, $request->act);
    }
    // end of updateStatus

    // start of delete
    public function delete(Request $request)
    {
        return $this->body_style_type->body_style_typeDelete($request->id);
    }
    // end of delete

    // start of delete_selected
    public function delete_selected(Request $request)
    {
        $selected_id = $this->body_style_type->delete_selected($request->selected_row);
        return \GuzzleHttp\json_encode($selected_id);
    }
    // end of delete_selected

    ////// END FOR BACKEND SENCTION PART /////////////
}
