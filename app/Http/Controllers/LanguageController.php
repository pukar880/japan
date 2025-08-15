<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Http\Requests;
use Illuminate\Support\Facades\Session;
use Auth;
use DB;
use File;
//use Response;
use App\Libraries\Globallibrary;
use App\Models\Language;
use App\Models\Page_limit;
use Input;
use Image;
//use Mandrill;


class LanguageController extends Controller
{
    private $language;
    private $page_limit;
    public function __construct()
    {
//        $this->middleware('auth');
        $this->title = "Language";
        $this->language = new Language();
        $this->page_limit = new Page_limit();
        $this->page_limit_default = Globallibrary::pageLimitDefault(1);
        $this->table_name = 'tbl_language';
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
        $data['language'] = $this->language->languageListing($limit);
        $data['page_limit'] = $this->page_limit->page_limitListing();
        if ($request->isMethod('post')) {
            Globallibrary::changeShorting('tbl_language',$datas);
            Globallibrary::getFlashSessionMessage('success','','Updated Shorting successfully');
            return redirect(ADMIN.'/language/list');
        }
        return view('backend.language.index', $data);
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
            $data['languageSel'] = $this->language->languageSel($id);
            $data['uri_id'] = $id;
        }
        if ($request->isMethod('post')) {
            $datas = $request->all();
            $slug = Globallibrary::make_slug($datas['title']);
            $validator = Validator::make($request->all(), [
                'title' => 'required|unique:tbl_language,title,'.$id,
                'image' => 'required',
                'display_order' => 'required',
                'status' => 'required',
            ]);
            if($id==false) {
                if ($validator->fails()) {
                    return redirect(ADMIN.'/language/add')
                        ->withErrors($validator)
                        ->withInput();
                }
                if (Input::hasFile('image')) {
                    $file = Input::file('image');
                    $ext = $file->getClientOriginalExtension();
                    if (!in_array($ext, ['jpg', 'JPG', 'jpeg', 'JPEG', 'png', 'PNG', 'gif', 'GIF'])) {
                        Globallibrary::getFlashSessionMessage('error', '', 'Invalid Image. Format should be .jpg, .JPG, .jpeg, .JPEG, .png, .PNG');
                        return redirect(ADMIN.'/language/add');
                    }
                }
                $current_id = $this->language->saveLanguage($datas);
                if (Input::hasFile('image')) {
                    $file = Input::file('image');
                    $ext = $file->getClientOriginalExtension();
                    if (!in_array($ext, ['jpg', 'JPG', 'jpeg', 'JPEG', 'png', 'PNG', 'gif', 'GIF'])) {
                        Globallibrary::getFlashSessionMessage('error', '', 'Invalid Image. Format should be .jpg, .JPG, .jpeg, .JPEG, .png, .PNG');
                        return redirect(ADMIN.'/language/add');
                    }
                    $image_name = "language_".$current_id.'_'.$slug.'_'.date('YmdHis') . ".{$ext}";

                    $directory = RESOURCES_UPLOADS.'/language/';
                    if(!file_exists($directory)) {
                        $dir_mode = 0777;
                        $dir_recursive = false;
                        @mkdir($directory, $dir_mode, $dir_recursive);
                    }

                    //  IMAGE RESIZE START HERE  //
                    $destination_path = $directory . $image_name;
                    $img = Image::make($file->getRealPath());
                    $width = $img->width();
                    $height = $img->height();
                    $image_width = 16;
                    $image_height = 11;
//                    if ($width != $image_width) {
//                    Globallibrary::getFlashSessionMessage('error','','image size must be a '.$image_height.' x '.$image_height.' px');
//                        return redirect(ADMIN . '/language/add');
//                    }
                    if($ext!='gif'){
//                        $img->resize(120, 80);
                        $img->resize($image_width, null, function ($constraint) {
                            $constraint->aspectRatio();
                        });
                        $img->save($destination_path);
                    }
                    if($ext=='gif'){
                        $file->move($destination_dir.'/', $image_name);
                    }
                    $datas['image'] = $destination_path;
                    //  IMAGE RESIZE END HERE  //
                }
                $this->language->editLanguage($datas,$current_id);
                Globallibrary::getFlashSessionMessage('success','','Added "'.$datas['title'].'" successfully');
            }
            else{
                if ($validator->fails()) {
                    return redirect(ADMIN.'/language/edit/'.$id)
                        ->withErrors($validator)
                        ->withInput();
                }

                if($id == 1){
                    Globallibrary::getFlashSessionMessage('error','','You can not update this "'.$datas['title'].'" language.');
                    return redirect(ADMIN.'/language/edit/'.$id);
                }
                if (Input::hasFile('image')) {
                    $file = Input::file('image');
                    $ext = $file->getClientOriginalExtension();
                    if (!in_array($ext, ['jpg', 'JPG', 'jpeg', 'JPEG', 'png', 'PNG', 'gif', 'GIF'])) {
                        Globallibrary::getFlashSessionMessage('error', '', 'Invalid Image. Format should be .jpg, .JPG, .jpeg, .JPEG, .png, .PNG');
                        return redirect(ADMIN.'/language/edit/'.$id);
                    }
                    $image_name = "language_".$id.'_'.$slug.'_'.date('YmdHis') . ".{$ext}";
                    //  IMAGE RESIZE START HERE  //
                    $directory = RESOURCES_UPLOADS.'/language/';
                    if(!file_exists($directory)) {
                        $dir_mode = 0777;
                        $dir_recursive = false;
                        @mkdir($directory, $dir_mode, $dir_recursive);
                    }
                    $destination_path = $directory . $image_name;
                    $img = Image::make($file->getRealPath());
                    $width = $img->width();
                    $height = $img->height();
                    $image_width = 16;
                    $image_height = 11;
//                    if ($width != $image_width) {
//                    Globallibrary::getFlashSessionMessage('error','','image size must be a '.$image_height.' x '.$image_height.' px');
//                        return redirect(ADMIN.'/language/edit/'.$id);
//                    }
                    if($ext!='gif'){
//                        $img->resize(120, 80);
                        $img->resize($image_width, null, function ($constraint) {
                            $constraint->aspectRatio();
                        });
                        $img->save($destination_path);
                    }
                    if($ext=='gif'){
                        $file->move($directory, $image_name);
                    }

                    $datas['image'] = $destination_path;
                    $file = DB::table('tbl_language')->where('id', $id)->value('image');
                    try {
                        unlink($file);
                    } catch (\ErrorException $e) {
                    }
                    //  IMAGE RESIZE END HERE  //
                }
                else{
                    $img = Image::make($datas['image']);
                    $width = $img->width();
                    $height = $img->height();
                    $image_width = 16;
                    $image_height = 11;
//                    if ($width != $image_width) {
//                    Globallibrary::getFlashSessionMessage('error','','image size must be a '.$image_width.' x '.$image_height.' px');
//                        return redirect(ADMIN.'/language/edit/'.$id);
//                    }
                }
                $this->language->editLanguage($datas,$id);
                Globallibrary::getFlashSessionMessage('success','','Updated '.$datas['title'].' successfully');
            }
            return redirect(ADMIN.'/language/list');
        }
        // end of heading title dispaly configuration
        return view('backend.language.form', $data);
    }
    // end of form

    // start of updateStatus
    public function updateStatus(Request $request)
    {
        return $this->language->updateStatus($request->id, $request->act);
    }
    // end of updateStatus

    // start of updateDefaultStatus
    public function updateDefaultStatus(Request $request)
    {
        return $this->language->updateDefaultStatus($request->id, $request->act);
    }
    // end of updateDefaultStatus

    // start of delete
    public function delete(Request $request)
    {
        return $this->language->languageDelete($request->id);
    }
    // end of delete

    // start of delete_selected
    public function delete_selected(Request $request)
    {
        $selected_id = $this->language->delete_selected($request->selected_row);
        return \GuzzleHttp\json_encode($selected_id);
    }
    // end of delete_selected

    public function getLanguageInfo()
    {
        return $this->language->getLanguageInfo();
    }


    public function languageSwitcher(){
        if(!\Session::put('locale')){
            \Session::put('locale', Input::get('locale'));
        }else{
            \Session::put('locale', Input::get('locale'));
        }
        return redirect()->back();
    }


    public function clearlang()
    {
        Session::forget('locale');
        Session::forget('currency');
        Session::forget('currency_value');
        unset($_SESSION['currency']);
        unset($_SESSION['currency_value']);
        return redirect()->back();
    }

    ////// END FOR BACKEND SENCTION PART /////////////
}
