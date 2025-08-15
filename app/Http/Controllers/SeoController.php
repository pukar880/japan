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
use App\Models\Seo;



class SeoController extends Controller
{
    private $seo;
    public function __construct()
    {
        $this->title = "SEO";
        $this->seo = new Seo();
    }

    ////// START FOR BACKEND SENCTION PART /////////////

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
            $data['seoSel'] = $this->seo->seoSel($id);
            $data['uri_id'] = $id;
        }
        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'meta_title' => 'required|unique:tbl_seo,meta_title,'.$id,
                'meta_description' => 'required',
                'seo_image' => 'required'
            ]);

            $datas = $request->all();
            if ($validator->fails()) {
                return redirect(ADMIN . '/seo/edit/' . $id)
                    ->withErrors($validator)
                    ->withInput();
            }

            if (Input::hasFile('seo_image')) {
                $file = Input::file('seo_image');
                $randomgen = Globallibrary::random_keys(15);
                $ext = $file->getClientOriginalExtension();
                if (!in_array($ext, ['jpg', 'JPG', 'jpeg', 'JPEG', 'png', 'PNG', 'gif', 'GIF'])) {
                    Globallibrary::getFlashSessionMessage('error', '', 'Invalid Share Image. Format should be .jpg, .JPG, .jpeg, .JPEG, .png, .PNG');
                    return redirect(ADMIN . '/seo/edit/' . $id);
                }
                $seo_image = "seo_image_" . date('YmdHis') . "_" . $randomgen . ".{$ext}";

                //  IMAGE RESIZE START HERE  //
                $img = Image::make($file->getRealPath())->orientate();
                $directory = RESOURCES_UPLOADS.'/seo/';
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
//                        return redirect(ADMIN . '/seo/edit/' . $id);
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
                $file = DB::table('tbl_seo')->where('id', $id)->value('seo_image');
                try {
                    unlink($file);
                } catch (\ErrorException $e) {
                }
            }
            $this->seo->editSeo($datas, $id);
            Globallibrary::getFlashSessionMessage('success','','Updated ' . $datas['meta_title'] . ' successfully');
            return redirect(ADMIN.'/seo/edit/'.$id);
        }
        // end of heading title dispaly configuration
        return view('backend.seo.form', $data);
    }
    // end of form

////// END FOR BACKEND SENCTION PART /////////////


////// START FOR FRONTEND SENCTION PART /////////////

////// END FOR FRONTEND SENCTION PART /////////////

}
