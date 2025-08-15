<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Auth;
use DB;
use Mail;

use File;
use Input;
use Image;

use App\Libraries\Globallibrary;
use App\Models\Cms;
use App\Models\Page_limit;



class CmsController extends Controller
{
    private $cms;
    private $page_limit;

    public function __construct()
    {
        $this->title = "CMS";
        $this->cms = new Cms();
        $this->page_limit = new Page_limit();
        $this->page_limit_default = Globallibrary::pageLimitDefault(1);
    }

    ////// START FOR BACKEND SENCTION PART /////////////

    public function refreshCaptcha(){
       return response()->json(['captcha'=>captcha_img()]);
    }



    public function index(Request $request)
    {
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
        $data['cms'] = $this->cms->cmsListing($limit);
        $data['page_limit'] = $this->page_limit->page_limitListing();
//        dd($data['cms']);
        return view('backend.cms.index', $data);
    }
    public function upload_editor_files()
    {
        $data['title'] = 'Upload Editor Files/Images';
        $data['n'] = "1";
        return view('backend.cms.upload_editor_files', $data);
    }

    // start of form
    public function form(Request $request, $id = false)
    {
//        dd($request->all());
        // start of heading title dispaly configuration

        if ($id == false) {
            $data['title'] = $this->title . ' - Add';
            $data['btn'] = 'Add';

        } else {
            $data['title'] = $this->title . ' - Update';
            $data['btn'] = 'Update';
            $data['cmsSel'] = $this->cms->cmsSel($id);
            $data['uri_id'] = $id;
        }
        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'title' => 'required|unique:tbl_cms,title,'.$id,
                'description' => 'required'
            ]);

            $datas = $request->all();
            if ($id == false) {
                if ($validator->fails()) {
                    return redirect(ADMIN . '/cms/add')
                        ->withErrors($validator)
                        ->withInput();
                }
                if(Auth::user()->id == 1) {
                    if (Input::hasFile('seo_image')) {
                        $file = Input::file('seo_image');
                        $randomgen = Globallibrary::random_keys(15);
                        $ext = $file->getClientOriginalExtension();
                        if (!in_array($ext, ['jpg', 'JPG', 'jpeg', 'JPEG', 'png', 'PNG', 'gif', 'GIF'])) {
                            Globallibrary::getFlashSessionMessage('error', '', 'Invalid Share Image. Format should be .jpg, .JPG, .jpeg, .JPEG, .png, .PNG');
                            return redirect(ADMIN . '/cms/add');
                        }
                        $seo_image = "advertisements_seo_image_" . date('YmdHis') . "_" . $randomgen . ".{$ext}";

                        //  IMAGE RESIZE START HERE  //
                        $img = Image::make($file->getRealPath())->orientate();
                        $directory = RESOURCES_UPLOADS.'/cms/';
                        if(!file_exists($directory)) {
                            $dir_mode = 0777;
                            $dir_recursive = false;
                            @mkdir($directory, $dir_mode, $dir_recursive);
                        }
                        $destination_path_seo_image = $directory . $seo_image;
//                    $img->fit(700, 539);  // W:1350px, H:760px
                        $width = $img->width();
                        $height = $img->height();
//                    if ($width != 950 || $height != 1000) {
//                        Globallibrary::getFlashSessionMessage('error','','Share image size must be a 1200 x 628 px');
//                        return redirect(ADMIN . '/cms/add');
//                    }
//                        $img->resize(1200, 628);
                        $img->resize(1140, 636);
                        $img->save($destination_path_seo_image);
                        //  IMAGE RESIZE END HERE  //
                    }
                    if (isset($seo_image)) {
                        $datas['seo_image'] = isset($destination_path_seo_image) ? $destination_path_seo_image : '';
                    }
                    else {
                    }
                    $this->cms->saveCms($datas);
                    Globallibrary::getFlashSessionMessage('success','','Added ' . $datas['title'] . ' successfully');
                    if($datas['btn_submit'] == 'save'){
                        return redirect(ADMIN.'/cms/list');
                    }elseif ($datas['btn_submit'] == 'save_return'){
                        return redirect(ADMIN.'/cms/add');
                    }else{
                        return redirect(ADMIN.'/cms/list');
                    }
                }
            }
            else {
                if ($validator->fails()) {
                    return redirect(ADMIN . '/cms/edit/' . $id)
                        ->withErrors($validator)
                        ->withInput();
                }

                if (Input::hasFile('seo_image')) {
                    $file = Input::file('seo_image');
                    $randomgen = Globallibrary::random_keys(15);
                    $ext = $file->getClientOriginalExtension();
                    if (!in_array($ext, ['jpg', 'JPG', 'jpeg', 'JPEG', 'png', 'PNG', 'gif', 'GIF'])) {
                        Globallibrary::getFlashSessionMessage('error', '', 'Invalid Share Image. Format should be .jpg, .JPG, .jpeg, .JPEG, .png, .PNG');
                        return redirect(ADMIN . '/cms/edit/' . $id);
                    }
                    $seo_image = "cms_seo_image_" . date('YmdHis') . "_" . $randomgen . ".{$ext}";

                    //  IMAGE RESIZE START HERE  //
                    $img = Image::make($file->getRealPath())->orientate();
                    $directory = RESOURCES_UPLOADS.'/cms/';
                    if(!file_exists($directory)) {
                        $dir_mode = 0777;
                        $dir_recursive = false;
                        @mkdir($directory, $dir_mode, $dir_recursive);
                    }
                    $destination_path_seo_image = $directory . $seo_image;
//                    $img->fit(700, 539);  // W:1350px, H:760px
                    $width = $img->width();
                    $height = $img->height();
//                    if ($width != 950 || $height != 1000) {
//                    Globallibrary::getFlashSessionMessage('error','','Share image size must be a 1200 x 628 px');
//                        return redirect(ADMIN . '/cms/edit/' . $id);
//                    }
//                    $img->resize(1200, 628);
                    $img->resize(1140, 636);
                    $img->save($destination_path_seo_image);
                    //  IMAGE RESIZE END HERE  //
                }
                if (isset($seo_image)) {
                    $datas['seo_image'] = isset($destination_path_seo_image) ? $destination_path_seo_image : '';
                }
                else {
                }
                if (isset($seo_image)) {
                    $file = DB::table('tbl_cms')->where('id', $id)->value('seo_image');
                    try {
                        unlink($file);
                    } catch (\ErrorException $e) {
                    }
                }
                $this->cms->editCms($datas, $id);
                Globallibrary::getFlashSessionMessage('success','','Updated ' . $datas['title'] . ' successfully');
                if($datas['btn_submit'] == 'save'){
                    return redirect(ADMIN.'/cms/list');
                }elseif ($datas['btn_submit'] == 'save_return'){
                    return redirect(ADMIN.'/cms/edit/'.$id);
                }else{
                    return redirect(ADMIN.'/cms/list');
                }
            }
        }
        // end of heading title dispaly configuration
        return view('backend.cms.form', $data);
    }
    // end of form

    // start of updateStatus
    public function updateStatus(Request $request)
    {
        return $this->cms->updateStatus($request->id, $request->act);
    }
    // end of updateStatus

    // start of delete
    public function delete(Request $request)
    {
        if(Auth::user()->id == 1) {
            $this->cms->deleteCms($request->id);
        }else{
            return redirect(ADMIN . '/cms/list');
        }
    }// end of delete


////// END FOR BACKEND SENCTION PART /////////////


////// START FOR FRONTEND SENCTION PART /////////////

    public function page($cmsSlug)
    {
        if ($cmsSlug <> ADMIN) {
            $data['cms_count'] = Globallibrary::cmsCount($cmsSlug);

            if ($data['cms_count'] > 0) {
                $data['cms'] = Globallibrary::cmsSel($cmsSlug);
                $data['slug'] = $cmsSlug;
                $data['grand_total'] = '';
                $data['title'] = $data['cms']->title;
                $data['description'] = $data['cms']->description;
                $data['meta_description'] = $data['cms']->meta_description;
                return view('frontend.cms.page', $data);
            } else {
                return response('Unauthorized.', 401);
            }

        } else {
            $data['title'] = "Login";
            return redirect(property_exists($this, 'redirectAfterLogout') ? $this->redirectAfterLogout : ADMIN . '/login');
//            return view('backend/login', $data);
        }


    }

    public function services(){
        $data['title'] = 'Services';
        $data['slug'] = 'services';
        return view('frontend.cms.services', $data);
    }

    public function teams(){
        $data['title'] = 'Teams';
        $data['slug'] = 'teams';
        return view('frontend.cms.teams', $data);
    }
    public function contact(Request $request){
        $data['title'] = 'Contact';
        $data['slug'] = 'contact';
        if ($request->isMethod('post')) {
            $datas = $request->all();
            $validator = Validator::make($request->all(), [
                'fullname' => 'required',
                'phone' => 'required',
                'email' => 'required|email',
                'subject' => 'required',
                'message' => 'required',
                'captcha' => 'required|captcha'
            ]);
            if ($validator->fails()) {
                return redirect('contact')->withErrors($validator)->withInput();
            } else {
                $this->cms->saveContact($datas);
                Globallibrary::getFlashSessionMessage('success','','Contact has been sent successfully');
                return redirect('contact');
            }
        }
        return view('frontend.cms.contact', $data);
    }

////// END FOR FRONTEND SENCTION PART /////////////

}
