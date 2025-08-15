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
use App\Models\System_info_file;
use App\Models\Page_limit;
use Input;
use Image;
use Mandrill;


class System_info_fileController extends Controller
{
    private $system_info_file;
    private $page_limit;
    public function __construct()
    {
//        $this->middleware('auth');
        $this->title = "System Info File";
        $this->system_info_file = new System_info_file();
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
        $data['system_info_file'] = $this->system_info_file->system_info_fileListing($limit);
        $data['page_limit'] = $this->page_limit->page_limitListing();
        return view('backend.system_info_file.index', $data);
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
            $data['system_info_fileSel'] = $this->system_info_file->system_info_fileSel($id);
            $data['uri_id'] = $id;
        }
        if ($request->isMethod('post')) {
            $datas = $request->all();
            $validator = Validator::make($request->all(), [
                'config_name' => 'required|unique:system_info_file,config_name,'.$id,
                'features_image' => 'required',
                'config_caption' => 'required',
                'width' => 'required',
                'height' => 'required'
                // 'status' => 'required',
            ]);
            $datas['status'] = 1;
            if($id==false) {
                if ($validator->fails()) {
                    return redirect(ADMIN.'/system_info_file/add')
                        ->withErrors($validator)
                        ->withInput();
                }
                if (Input::hasFile('features_image')) {
                    $file = Input::file('features_image');
                    $ext = $file->getClientOriginalExtension();
                    if (!in_array($ext, ['jpg', 'JPG', 'jpeg', 'JPEG', 'png', 'PNG', 'gif', 'GIF'])) {
                        Globallibrary::getFlashSessionMessage('error', '', 'Invalid Image. Format should be .jpg, .JPG, .jpeg, .JPEG, .png, .PNG');
                        return redirect(ADMIN.'/system_info_file/add');
                    }
                }
                $this->system_info_file->saveSystem_info_file($datas);
                Globallibrary::getFlashSessionMessage('success','','Added "'.$datas['config_name'].'" successfully');
            }
            else{
                if ($validator->fails()) {
                    return redirect(ADMIN.'/system_info_file/edit/'.$id)
                        ->withErrors($validator)
                        ->withInput();
                }

                if (Input::hasFile('features_image')) {
                    $file = Input::file('features_image');
                    $randomgen = Globallibrary::random_keys(15);
                    $ext = $file->getClientOriginalExtension();
                    if (!in_array($ext, ['jpg', 'JPG', 'jpeg', 'JPEG', 'png', 'PNG', 'gif', 'GIF'])) {
                        Globallibrary::getFlashSessionMessage('error', '', 'Invalid Image. Format should be .jpg, .JPG, .jpeg, .JPEG, .png, .PNG');
                        return redirect(ADMIN.'/system_info_file/edit/'.$id);
                    }
                    $file_size = $file->getSize();
                    $readable_size = Globallibrary::bytesToHuman($file_size);
                    $features_image = "system_info_file_".$id.'_'.date('YmdHis') . "_" . $randomgen.'_'.$readable_size . ".{$ext}";
                    //  IMAGE RESIZE START HERE  //
                    $directory = RESOURCES_UPLOADS.'/system_info_file/';
                    if(!file_exists($directory)) {
                        $dir_mode = 0777;
                        $dir_recursive = false;
                        @mkdir($directory, $dir_mode, $dir_recursive);
                    }
                    $destination_id = $directory . $id;
                    if(!file_exists($destination_id)) {
                        $destination_id_dir_mode = 0777;
                        $destination_id_dir_recursive = false;
                        @mkdir($destination_id, $destination_id_dir_mode, $destination_id_dir_recursive);
                    }
                    $destination_path = $destination_id.'/' . $features_image;
                    $img = Image::make($file->getRealPath())->orientate();
                    $width = $img->width();
                    $height = $img->height();
//                    if ($width != $datas['image_width'] || $height != $datas['image_height']) {
//                    Globallibrary::getFlashSessionMessage('error','','image size must be a '.$datas['image_width'].' x '.$datas['image_height'].' px');//
//                        return redirect(ADMIN . '/system_info_file/add');
//                    }
//                    $img->resize($datas['features_image_width'], $datas['features_image_height']);
                    $img->save($destination_path);
                    //  IMAGE RESIZE END HERE  //
//                    $file->move($directory, $features_image);
                    $datas['features_image'] = isset($destination_path) ? $destination_path : '';
                    $features_image_name = DB::table('system_info_file')->where('id', $id)->value('features_image');
                    try {
                        $destination_id = $directory . $id;
                        $destination_features_image_path = $destination_id.'/' . $features_image_name;
                        unlink($destination_features_image_path);
                    } catch (\ErrorException $e) {
                    }
                }
                $this->system_info_file->editSystem_info_file($datas,$id);
                Globallibrary::getFlashSessionMessage('success','','Updated "'.$datas['config_name'].'" successfully');
            }
            return redirect(ADMIN.'/system_info_file/list');
        }
        // end of heading title dispaly configuration
        return view('backend.system_info_file.form', $data);
    }
    // end of form

    // start of updateStatus
    public function updateStatus(Request $request)
    {
        return $this->system_info_file->updateStatus($request->id, $request->act);
    }
    // end of updateStatus

    // start of delete
    public function delete(Request $request)
    {
        return $this->system_info_file->system_info_fileDelete($request->id);
    }
    // end of delete

    // start of delete_selected
    public function delete_selected(Request $request)
    {
        $selected_id = $this->system_info_file->delete_selected($request->selected_row);
        return \GuzzleHttp\json_encode($selected_id);
    }
    // end of delete_selected

    ////// END FOR BACKEND SENCTION PART /////////////
}
