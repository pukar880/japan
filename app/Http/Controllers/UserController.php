<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Auth;
use DB;
use Mail;
use File;

use App\Libraries\Globallibrary;
use App\Models\User;
use App\Models\Page_limit;
use Input;
use Image;

class UserController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    private $user;
    private $page_limit;
    public function __construct()
    {
        $this->title = "Users";
        $this->tbl_name = "users";
        $this->user = new User();
        $this->page_limit = new Page_limit();
        $this->page_limit_default = Globallibrary::pageLimitDefault(1);
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $datas = $request->all();
        if (isset($datas) && !empty($datas)) {
            if (isset($datas['limit']) && !empty($datas['limit'])) {
                $limit = $datas['limit'];
            } else {
                $limit = $this->page_limit_default;
            }
        } else {
            $limit = $this->page_limit_default;
        }
        $data['limit'] = $limit;

        if (in_array(Auth::user()->role_id, [1, 2])) {
            $data['title'] = $this->title;
            $data['n'] = "1";
            $data['users'] = $this->user->userListing($limit);
            $data['page_limit'] = $this->page_limit->page_limitListing();
            return view('backend.users.index', $data);
        } else {
            return redirect(ADMIN);
        }
    }

    public function form(Request $request, $id = false)
    {
        $datas = $request->all();
        $data['roleuri'] = isset($datas['role']) ? (int) $datas['role'] : '';
        $dcid = Globallibrary::decode($id);
        $role_id = Globallibrary::getRoleId($dcid);
        $data['roleList'] = Globallibrary::roleList();
        $data['supplierList'] = Globallibrary::userRoleList(5);
        // dd($data['supplierList']);
        if ($id == false) {
            $data['title'] = $this->title . ' - Add';
            $data['btn'] = 'Add';
        } else {
            $data['title'] = $this->title . ' - Update';
            $data['btn'] = 'Update';
            $data['userSel'] = $this->user->userSel($dcid);
            $data['uri_id'] = $id;
        }
        if(isset($data['roleuri']) && empty($data['roleuri']) && $data['roleuri'] == ''){
            $request->session()->forget('name');
            $request->session()->forget('email');
            $request->session()->forget('multiple_email');
            $request->session()->forget('contact_no');
            $request->session()->forget('multiple_contact_no');
            $request->session()->forget('address');
            $request->session()->forget('billing_address');
            $request->session()->forget('license_no');
            $request->session()->forget('license_expired_date');
            $request->session()->forget('website');
        }
        if ($id == false) {
            if (in_array(Auth::user()->role_id, [1, 2, 5])) {
                return view(VIEWS_BACKEND . '.users.add_form', $data);
            } else {
                return redirect(ADMIN);
            }
        } else {
            // Roles : 1 = Super Admin
            if (in_array(Auth::user()->role_id, [1])) {
                return view(VIEWS_BACKEND . '.users.form', $data);
            }
            // Roles : 2 =  Admin
            elseif (in_array(Auth::user()->role_id, [2]) && $role_id >= 2) {
                return view(VIEWS_BACKEND . '.users.form', $data);
            } elseif (!in_array(Auth::user()->role_id, [1, 2]) && Auth::user()->id == $dcid) {
                return view(VIEWS_BACKEND . '.users.form', $data);
            } else {
                return redirect(ADMIN);
            }
        }


    }

    public function add_user(Request $request)
    {
        if ($request->isMethod('post')) {
            $datas = $request->all();
            // dd($datas);
            // dd($datas['role_id_uri']);
            $validator = Validator::make($request->all(), [
                'name' => 'required',
                // 'email' => 'required|email|unique:users,email',
                'contact_no' => 'required|unique:users,contact_no',
                'password' => 'required|string|min:6',
                'retype_password' => 'required|string|min:6|same:password',
                'role_id' => 'required',
                'status' => 'required'
            ]);
            if($datas['role_id'] != 4){
                $validator = Validator::make($request->all(), [
                    'email' => 'required|email|unique:users,email'
                ]);
            }

            $name = isset($datas['name']) ? $datas['name'] : '';
            $request->session()->put('name', $name);
            // $request->session()->flash('name', $name);
            // \Session::flash('name', $name);

            $email = isset($datas['email']) ? $datas['email'] : '';
            $request->session()->put('email', $email);
            // $request->session()->flash('email', $email);
            // \Session::flash('email', $email);

            $multiple_email = isset($datas['multiple_email']) ? $datas['multiple_email'] : '';
            $request->session()->put('multiple_email', $multiple_email);
            // $request->session()->flash('multiple_email', $multiple_email);
            // \Session::flash('multiple_email', $multiple_email);

            $contact_no = isset($datas['contact_no']) ? $datas['contact_no'] : '';
            $request->session()->put('contact_no', $contact_no);
            // $request->session()->flash('contact_no', $contact_no);
            // \Session::flash('contact_no', $contact_no);

            $multiple_contact_no = isset($datas['multiple_contact_no']) ? $datas['multiple_contact_no'] : '';
            $request->session()->put('multiple_contact_no', $multiple_contact_no);
            // $request->session()->flash('multiple_contact_no', $multiple_contact_no);
            // \Session::flash('multiple_contact_no', $multiple_contact_no);

            $address = isset($datas['address']) ? $datas['address'] : '';
            $request->session()->put('address', $address);
            // $request->session()->flash('address', $address);
            // \Session::flash('address', $address);

            $billing_address = isset($datas['billing_address']) ? $datas['billing_address'] : '';
            $request->session()->put('billing_address', $billing_address);
            // $request->session()->flash('billing_address', $billing_address);
            // \Session::flash('billing_address', $billing_address);

            $license_no = isset($datas['license_no']) ? $datas['license_no'] : '';
            $request->session()->put('license_no', $license_no);
            // $request->session()->flash('license_no', $license_no);
            // \Session::flash('license_no', $license_no);

            $license_expired_date = isset($datas['license_expired_date']) ? $datas['license_expired_date'] : '';
            $request->session()->put('license_expired_date', $license_expired_date);
            // $request->session()->flash('license_expired_date', $license_expired_date);
            // \Session::flash('license_expired_date', $license_expired_date);

            $website = isset($datas['website']) ? $datas['website'] : '';
            $request->session()->put('website', $website);
            // $request->session()->flash('website', $website);
            // \Session::flash('website', $website);
            
            
            if (Str::length($datas['contact_no']) < 10 || Str::length($datas['contact_no']) > 15) {
                Globallibrary::getFlashSessionMessage('error', '', 'Contact No. length must be between 10 - 15');
                if(isset($datas['role_id_uri']) && !empty($datas['role_id_uri']) && $datas['role_id_uri'] != null){
                    return redirect(ADMIN . '/user/add?role='.$datas['role_id_uri']);
                }
                elseif(!isset($datas['role_id_uri']) && isset($datas['role_id']) && !empty($datas['role_id']) && $datas['role_id'] != null){
                    return redirect(ADMIN . '/user/add?role='.$datas['role_id']);
                }
                else{
                    return redirect(ADMIN . '/user/add');
                }                
                // return redirect()->back();
            }

            if (Str::length($datas['password']) < 6) {
                Globallibrary::getFlashSessionMessage('error', '', 'Password length must be minimum 6');
                if(isset($datas['role_id_uri']) && !empty($datas['role_id_uri']) && $datas['role_id_uri'] != null){
                    return redirect(ADMIN . '/user/add?role='.$datas['role_id_uri']);
                }
                elseif(!isset($datas['role_id_uri']) && isset($datas['role_id']) && !empty($datas['role_id']) && $datas['role_id'] != null){
                    return redirect(ADMIN . '/user/add?role='.$datas['role_id']);
                }
                else{
                    return redirect(ADMIN . '/user/add');
                }                
                // return redirect()->back();
            }

            if($datas['role_id'] != 4){
            if (!Globallibrary::validEmail($datas['email'])) {
                Globallibrary::getFlashSessionMessage('error', '', 'Invalid email address.');
                if(isset($datas['role_id_uri']) && !empty($datas['role_id_uri']) && $datas['role_id_uri'] != null){
                    return redirect(ADMIN . '/user/add?role='.$datas['role_id_uri']);
                }
                elseif(!isset($datas['role_id_uri']) && isset($datas['role_id']) && !empty($datas['role_id']) && $datas['role_id'] != null){
                    return redirect(ADMIN . '/user/add?role='.$datas['role_id']);
                }
                else{
                    return redirect(ADMIN . '/user/add');
                }                
                // return redirect()->back();
            }
        }
            
            // $checkExistEmailCount = $this->user->checkEmail($datas['email']);
            // if ($checkExistEmailCount > 0) {
            //     Globallibrary::getFlashSessionMessage('error', '', 'Your input email is already used by another.');
            //     if(isset($datas['role_id_uri']) && !empty($datas['role_id_uri']) && $datas['role_id_uri'] != null){
            //         return redirect(ADMIN . '/user/add?role='.$datas['role_id_uri']);
            //     }
            //     elseif(!isset($datas['role_id_uri']) && isset($datas['role_id']) && !empty($datas['role_id']) && $datas['role_id'] != null){
            //         return redirect(ADMIN . '/user/add?role='.$datas['role_id']);
            //     }
            //     else{
            //         return redirect(ADMIN . '/user/add');
            //     }                
            //     // return redirect()->back();
            // }

            if (isset($datas['license_no']) && !empty($datas['license_no'])) {
                $checkExistLicenseCount = $this->user->checkExistLicenseCount($datas['license_no']);
                if ($checkExistLicenseCount > 0) {
                    Globallibrary::getFlashSessionMessage('error', '', 'Your input license is already used by another.');
                    if(isset($datas['role_id_uri']) && !empty($datas['role_id_uri']) && $datas['role_id_uri'] != null){
                        return redirect(ADMIN . '/user/add?role='.$datas['role_id_uri']);
                    }
                    elseif(!isset($datas['role_id_uri']) && isset($datas['role_id']) && !empty($datas['role_id']) && $datas['role_id'] != null){
                        return redirect(ADMIN . '/user/add?role='.$datas['role_id']);
                    }
                    else{
                        return redirect(ADMIN . '/user/add');
                    }                
                    // return redirect()->back();
                }
            }
            
            if ($validator->fails()) {             
                Globallibrary::getFlashSessionMessage('error', '', $validator);                
                if(isset($datas['role_id_uri']) && !empty($datas['role_id_uri']) && $datas['role_id_uri'] != null){
                    return redirect(ADMIN . '/user/add?role='.$datas['role_id_uri']);
                }
                elseif(!isset($datas['role_id_uri']) && isset($datas['role_id']) && !empty($datas['role_id']) && $datas['role_id'] != null){
                    return redirect(ADMIN . '/user/add?role='.$datas['role_id']);
                }
                else{
                    return redirect(ADMIN . '/user/add');
                }
                // return redirect()->back();
                // return redirect(ADMIN . '/user/add')
                //     ->withErrors($validator)
                //     ->withInput()->with('error', $validator);
                
            }
            if ($datas['role_id'] == 4) {
                if (in_array(Auth::user()->role_id, [1, 2, 6])) {
                    if (!isset($datas['supplier_id']) || empty($datas['supplier_id'])) {
                        Globallibrary::getFlashSessionMessage('error', '', 'Please select the supplier first.');
                        if(isset($datas['role_id_uri']) && !empty($datas['role_id_uri']) && $datas['role_id_uri'] != null){
                            return redirect(ADMIN . '/user/add?role='.$datas['role_id_uri']);
                        }
                        elseif(!isset($datas['role_id_uri']) && isset($datas['role_id']) && !empty($datas['role_id']) && $datas['role_id'] != null){
                            return redirect(ADMIN . '/user/add?role='.$datas['role_id']);
                        }
                        else{
                            return redirect(ADMIN . '/user/add');
                        }                
                        // return redirect()->back();
                    }
                    $validator = Validator::make($request->all(), [
                        'supplier_id' => 'required'
                    ]);
                }
                $validator = Validator::make($request->all(), [
                    'license_no' => 'required',
                    'license_expired_date' => 'required'
                ]);
            }
            
            if ($validator->fails()) {
                Globallibrary::getFlashSessionMessage('error', '', $validator);
                if(isset($datas['role_id_uri']) && !empty($datas['role_id_uri']) && $datas['role_id_uri'] != null){
                    return redirect(ADMIN . '/user/add?role='.$datas['role_id_uri']);
                }
                elseif(!isset($datas['role_id_uri']) && !empty($datas['role_id']) && $datas['role_id'] != null){
                    return redirect(ADMIN . '/user/add?role='.$datas['role_id']);
                }
                else{
                    return redirect(ADMIN . '/user/add');
                }                
                // return redirect()->back();
                // return redirect(ADMIN.'/user/add')
                //     ->withErrors($validator)
                //     ->withInput()->with('error', $validator);
            }
            
            if (Input::hasFile('image')) {
                $file = Input::file('image');
                $ext = $file->getClientOriginalExtension();
                if (!in_array($ext, ['jpg', 'JPG', 'jpeg', 'JPEG', 'png', 'PNG'])) {
                    // Globallibrary::getFlashSessionMessage('error', '', 'Invalid Image. Format should be .jpg, .JPG, .jpeg, .JPEG, .png, .PNG');
                    Globallibrary::getFlashSessionMessage('error', '', 'Invalid Image Format');
                    if(isset($datas['role_id_uri']) && !empty($datas['role_id_uri']) && $datas['role_id_uri'] != null){
                        return redirect(ADMIN . '/user/add?role='.$datas['role_id_uri']);
                    }
                    elseif(!isset($datas['role_id_uri']) && !empty($datas['role_id']) && $datas['role_id'] != null){
                        return redirect(ADMIN . '/user/add?role='.$datas['role_id']);
                    }
                    else{
                        return redirect(ADMIN . '/user/add');
                    } 
                }
                $image_name = "profile_" . date('YmdHis') . ".{$ext}";
                $directory = RESOURCES_UPLOADS . '/profile/';
                if (!file_exists($directory)) {
                    $dir_mode = 0777;
                    $dir_recursive = false;
                    @mkdir($directory, $dir_mode, $dir_recursive);
                }
                //                    $file->move($directory, $image_name);
                //  IMAGE RESIZE START HERE  //
                $destination_path = $directory . $image_name;
                $img = Image::make($file->getRealPath());
                //                    $img->fit(1349, 759, function($constraint){
//                        $constraint->aspectRatio();
//                    })->save($thumbnail_path);
                // resize image instance
                $img->fit(500, 500);  // W:324px, H:150px
//                    $img->fit(324, 300);  // W:324px, H:300px
                // insert a watermark
//                    $watermark = Image::make(SYSTEM_LOGO_ICON)->opacity(10);
//                    $img->insert($watermark, 'center');
//                    $img->insert($watermark, 'bottom-right');
                $img->save($destination_path);
                //  IMAGE RESIZE END HERE  //
//                    $file->move($directory, $image_name);
            }
            if (isset($image_name))
                $datas['image'] = $destination_path;

            $this->user->addUser($datas);

            $request->session()->forget('name');
            $request->session()->forget('email');
            $request->session()->forget('multiple_email');
            $request->session()->forget('contact_no');
            $request->session()->forget('multiple_contact_no');
            $request->session()->forget('address');
            $request->session()->forget('billing_address');
            $request->session()->forget('license_no');
            $request->session()->forget('license_expired_date');
            $request->session()->forget('website');

            Globallibrary::getFlashSessionMessage('success', '', 'Added "' . $datas['name'] . '" successfully');
            if (isset($datas['role_id']) && in_array($datas['role_id'], [1, 2, 6])) {
                return redirect(ADMIN . '/user/list');
            } elseif (in_array($datas['role_id'], [3])) {
                return redirect(ADMIN . '/vendor');
            } elseif (in_array($datas['role_id'], [4])) {
                return redirect(ADMIN . '/driver');
            } elseif (in_array($datas['role_id'], [5])) {
                return redirect(ADMIN . '/supplier');
            } else {
                return redirect(ADMIN . '/user/list');
            }
        }
    }


    public function edit_user(Request $request)
    {
        if ($request->isMethod('post')) {
            $datas = $request->all();
            // dd($datas);
            $id = Globallibrary::decode($datas['user_id']);
            // $validator = Validator::make($request->all(), [
            //     'name' => 'required',
            //     'email' => 'required|email:rfc|unique:users,email,' . $id,                
            //     'contact_no' => 'required|numeric|min:10|max:10'
            // ]);

            $validator = Validator::make($request->all(), [
                'name' => 'required',
                // 'email' => 'required|email|unique:users,email',
                'contact_no' => 'required|unique:users,contact_no'. $id,
            ]);
            if($datas['role_id'] != 4){
                $validator = Validator::make($request->all(), [
                    'email' => 'required|email:rfc|unique:users,email,' . $id, 
                ]);
            }

            if (Auth::user()->id != $id) {
                $validator = Validator::make($request->all(), [
                    'role_id' => 'required',
                    'status' => 'required'
                ]);
            }
            if (Str::length($datas['contact_no']) < 10 || Str::length($datas['contact_no']) > 15) {
                Globallibrary::getFlashSessionMessage('error', '', 'Contact No. length must be between 10 - 15');
                if(isset($datas['role_id_uri']) && !empty($datas['role_id_uri']) && $datas['role_id_uri'] != null){
                    return redirect(ADMIN . '/user/edit/' . $datas['user_id']);
                }
                elseif(!isset($datas['role_id_uri']) && isset($datas['role_id']) && !empty($datas['role_id']) && $datas['role_id'] != null){
                    return redirect(ADMIN . '/user/edit/' . $datas['user_id']);
                }
                else{
                    return redirect(ADMIN . '/user/edit/' . $datas['user_id']);
                }                
                // return redirect()->back();
            }

            if (isset($datas['role_id']) && $datas['role_id'] == 4) {
                if (in_array(Auth::user()->role_id, [1, 2, 6])) {
                    if (!isset($datas['supplier_id']) || empty($datas['supplier_id'])) {
                        Globallibrary::getFlashSessionMessage('error', '', 'Please select the supplier first.');
                        return redirect(ADMIN . '/user/edit/' . $datas['user_id']);
                    }
                    $validator = Validator::make($request->all(), [
                        'supplier_id' => 'required'
                    ]);
                }

                if ((!isset($datas['license_no']) || empty($datas['license_no']) || $datas['license_no'] == '')) {
                    Globallibrary::getFlashSessionMessage('error', '', 'Required License No. and Vehicle Registration No.');
                    return redirect(ADMIN . '/user/edit/' . $datas['user_id']);
                }
                if ((!isset($datas['license_no']) || empty($datas['license_no']) || $datas['license_no'] == '')) {
                    Globallibrary::getFlashSessionMessage('error', '', 'Required License No.');
                    return redirect(ADMIN . '/user/edit/' . $datas['user_id']);
                }
                $validator = Validator::make($request->all(), [
                    'license_no' => 'required|unique:users,license_no,' . $id,
                    'license_expired_date' => 'required'
                ]);
            }
            if ($validator->fails()) {
                Globallibrary::getFlashSessionMessage('error', '', $validator);
                return redirect(ADMIN . '/user/edit/' . $datas['user_id'])
                    ->withErrors($validator)
                    ->withInput()->with('error', $validator);
            }
            if (!Globallibrary::validEmail($datas['email'])) {
                echo "Invalid email address.";
                Globallibrary::getFlashSessionMessage('error', '', 'Invalid email address.');
                return redirect(ADMIN . '/user/edit/' . $datas['user_id']);
            }
            // $dcid = Globallibrary::decode($datas['user_id']);
            // $data['userSel'] = $this->user->userSel($dcid);
            // if ($data['userSel']->email != $datas['email']) {
            //     $checkExistEmailCount = $this->user->checkEmail($datas['email']);
            //     if ($checkExistEmailCount > 0) {
            //         Globallibrary::getFlashSessionMessage('error', '', 'Your input email is already used by another.');
            //         return redirect(ADMIN . '/user/edit/' . $datas['user_id']);
            //     }
            // }

            if (Input::hasFile('image')) {
                $file = Input::file('image');
                $ext = $file->getClientOriginalExtension();
                if (!in_array($ext, ['jpg', 'JPG', 'jpeg', 'JPEG', 'png', 'PNG'])) {
                    // Globallibrary::getFlashSessionMessage('error', '', 'Invalid Image. Format should be .jpg, .JPG, .jpeg, .JPEG, .png, .PNG');
                    Globallibrary::getFlashSessionMessage('error', '', 'Invalid Image Format');
                    return redirect(ADMIN . '/user/edit/' . $datas['user_id']);
                }
                $image_name = "profile_" . date('YmdHis') . ".{$ext}";
                $directory = RESOURCES_UPLOADS . '/profile/';
                if (!file_exists($directory)) {
                    $dir_mode = 0777;
                    $dir_recursive = false;
                    @mkdir($directory, $dir_mode, $dir_recursive);
                }
                //                    $file->move($directory, $image_name);
                //  IMAGE RESIZE START HERE  //
                $destination_path = $directory . $image_name;
                $img = Image::make($file->getRealPath());
                //                    $img->fit(1349, 759, function($constraint){
//                        $constraint->aspectRatio();
//                    })->save($thumbnail_path);
                // resize image instance
                $img->fit(500, 500);  // W:324px, H:150px
//                    $img->fit(324, 300);  // W:324px, H:300px
                // insert a watermark
//                    $watermark = Image::make(SYSTEM_LOGO_ICON)->opacity(10);
//                    $img->insert($watermark, 'center');
//                    $img->insert($watermark, 'bottom-right');
                $img->save($destination_path);
                //  IMAGE RESIZE END HERE  //
//                    $file->move($directory, $image_name);
            }
            if (isset($image_name))
                $datas['image'] = $destination_path;

            if (isset($image_name)) {
                $file = DB::table('users')->where('id', $id)->value('image');
                try {
                    unlink($file);
                } catch (\ErrorException $e) {
                }
            }

            $this->user->editUser($datas, $id);
            Globallibrary::getFlashSessionMessage('success', '', 'Updated "' . $datas['name'] . '" successfully');

            if (isset($datas['role_id']) && in_array($datas['role_id'], [1, 2, 6])) {
                return redirect(ADMIN . '/user/list');
            } elseif (in_array($datas['role_id'], [3])) {
                return redirect(ADMIN . '/vendor');
            } elseif (in_array($datas['role_id'], [4])) {
                return redirect(ADMIN . '/driver');
            } elseif (in_array($datas['role_id'], [5])) {
                return redirect(ADMIN . '/supplier');
            } else {
                return redirect(ADMIN . '/user/list');
            }
        }
    }

    public function viewdetail($id)
    {
        // start of heading title dispaly configuration
        $data['title'] = $this->title;
        $data['n'] = "1";
        // end of heading title dispaly configuration
        $dcid = Globallibrary::decode($id);
        $data['userSel'] = $this->user->userSel($dcid);
        $data['uri_id'] = $id;
        return view(VIEWS_BACKEND . '.users.viewdetail', $data);
    }


    // start of updateStatus
    public function updateStatus(Request $request)
    {
        $user_id = Globallibrary::decode($request->id);
        if (in_array(Auth::user()->role_id, [1, 2])) {
            return $this->user->updateStatus($user_id, $request->act);
        } else {
            return redirect(ADMIN);
        }
    }
    public function reset(Request $request)
    {
        $request->session()->forget('name');
        $request->session()->forget('email');
        $request->session()->forget('multiple_email');
        $request->session()->forget('contact_no');
        $request->session()->forget('multiple_contact_no');
        $request->session()->forget('address');
        $request->session()->forget('billing_address');
        $request->session()->forget('license_no');
        $request->session()->forget('license_expired_date');
        $request->session()->forget('website');
        return redirect()->back();
    }
    // end of updateStatus


    // start of delete
    public function delete(Request $request)
    {
        $decoded_id = Globallibrary::decode($request->id);
        if (Auth::user()->id == 1) {
            if ($decoded_id == 1) {
                Globallibrary::getFlashSessionMessage('error', '', 'You can not delete this super admin.');
                return $decoded_id;
            } else {
                $this->user->userDelete($decoded_id);
                return $decoded_id;
            }
        } else {
            if ($decoded_id == 1) {
                Globallibrary::getFlashSessionMessage('error', '', 'You can not delete this super admin.');
                return $decoded_id;
            } else {
                $this->user->userDelete($decoded_id);
                return $decoded_id;
            }
        }
    }
    // end of delete

    // start of delete_selected
    public function delete_selected(Request $request)
    {
        $selected_id = $this->user->delete_selected($request->selected_row);
        return \GuzzleHttp\json_encode($selected_id);
    }
    // end of delete_selected


    public function newPassword($email)
    {
        // $data['enc_email'] = encrypt('rjn.s2009@gmail.com');
        $data['enc_email'] = $email;

        $data['email'] = decrypt($email);
        $checkTerminate = $this->user->checkTerminate($data['email']);
        if ($checkTerminate == 0) {
            Globallibrary::getFlashSessionMessage('error', '', 'You can not access, you are terminated');
            return redirect('/');
        }
        return view(VIEWS_BACKEND . '.reset_password', $data);
    } // end of newPassword

    public function change_profile_password(Request $request)
    {
        $datas = $request->all();
        //        dd($datas);
        $login_user_id = Auth::user()->id;
        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'old_password' => 'required|string|min:6|max:50',
                'new_password' => 'required|string|min:6|max:50',
                'retype_password' => 'required|string|min:6|same:new_password'
            ]);
            if(isset($datas['new_password']) && !empty($datas['new_password']) && strlen($datas['new_password']) < 6){
                Globallibrary::getFlashSessionMessage('error', '', 'Password must not be length less than 6 characters');
                return redirect(ADMIN . '/user/change_profile_password');
            }
            if ($validator->fails()) {
                Globallibrary::getFlashSessionMessage('error','',$validator->errors());
                return redirect(ADMIN . '/user/change_profile_password')
                    ->withErrors($validator)
                    ->withInput();
            }
            $checkOldPassword = $this->user->checkpassword($datas['old_password'], $login_user_id);
            //            dd($checkOldPassword);
            if ($checkOldPassword == "true") {
                $this->user->reset_new_password($datas, $login_user_id);
                Globallibrary::getFlashSessionMessage('success', '', 'Password has been changed successfully');
                // return redirect(ADMIN . '/user/change_profile_password');
                return redirect(ADMIN . '/dashboard');
            } else {
                Globallibrary::getFlashSessionMessage('error', '', 'Old Password Does Not Matched, Please Try Again!');
                return redirect(ADMIN . '/user/change_profile_password');
            }
        } // end of change_profile_password

        $data['title'] = 'Change Password';
        $data['btn'] = 'Change';
        return view(VIEWS_BACKEND . '.users.change_profile_password', $data);
    }

    public function checkpassword(Request $request)
    {
        $login_user_id = Auth::user()->id;
        return $this->user->checkpassword($request->old_password, $login_user_id);
    }


    public function change_user_profile_password(Request $request, $user_id = null)
    {
        $datas = $request->all();
        //        dd($datas);
        $login_user_id = Globallibrary::decode($user_id);
        $data['user_name'] = Globallibrary::getname($login_user_id);
        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'new_password' => 'required|string|min:6|max:50',
                'retype_password' => 'required|string|min:6|same:new_password'
            ]);
            if(isset($datas['new_password']) && !empty($datas['new_password']) && strlen($datas['new_password']) < 6){
                Globallibrary::getFlashSessionMessage('error', '', 'Password must not be length less than 6 characters');
                return redirect(ADMIN . '/user/change_user_profile_password/' . $user_id);
            }
            if ($validator->fails()) {
                return redirect(ADMIN . '/user/change_user_profile_password/' . $user_id)
                    ->withErrors($validator)
                    ->withInput();
            }
            $this->user->reset_new_password($datas, $login_user_id);
            Globallibrary::getFlashSessionMessage('success', '', 'Password has been changed successfully for ' . $data['user_name']);
            return redirect(ADMIN . '/user/change_user_profile_password/' . $user_id);
        } // end of change_profile_password

        $data['title'] = 'Change Password';
        $data['btn'] = 'Change';

        return view(VIEWS_BACKEND . '.users.change_user_profile_password', $data);
    }

    public function change_user_profile_image(Request $request, $user_id = null)
    {

        $login_user_id = Globallibrary::decode($user_id);
        $data['user_name'] = Globallibrary::getname($login_user_id);
        $data['userSel'] = $this->user->userSel($login_user_id);
        if ($request->isMethod('post')) {
            $datas = $request->all();
                //    dd($datas);
            $validator = Validator::make($request->all(), [
                'image' => 'required|mimes:jpeg,png,jpg'
            ]);
            if ($validator->fails()) {
                Globallibrary::getFlashSessionMessage('error','',$validator->errors());
                return redirect(ADMIN . '/user/change_user_profile_image/' . $user_id)
                    ->withErrors($validator)
                    ->withInput();
            }
            // echo 'test';
            // dd(Input::hasFile('image'));
            if (Input::hasFile('image')) {
                $file = Input::file('image');
                $ext = $file->getClientOriginalExtension();
                // dd($ext);
                if (!in_array($ext, ['jpg', 'JPG', 'jpeg', 'JPEG', 'png', 'PNG'])) {
                    // Globallibrary::getFlashSessionMessage('error', '', 'Invalid Image. Format should be .jpg, .JPG, .jpeg, .JPEG, .png, .PNG');
                    Globallibrary::getFlashSessionMessage('error', '', 'Invalid Image Format');
                    return redirect(ADMIN . '/user/change_user_profile_image/' . $user_id);
                }
                $image_name = "profile_" . date('YmdHis') . ".{$ext}";
                $directory = RESOURCES_UPLOADS . '/profile/';
                if (!file_exists($directory)) {
                    $dir_mode = 0777;
                    $dir_recursive = false;
                    @mkdir($directory, $dir_mode, $dir_recursive);
                }
                //                    $file->move($directory, $image_name);
                //  IMAGE RESIZE START HERE  //
                $destination_path = $directory . $image_name;
                $img = Image::make($file->getRealPath());
                //                    $img->fit(1349, 759, function($constraint){
//                        $constraint->aspectRatio();
//                    })->save($thumbnail_path);
                // resize image instance
                $img->fit(500, 500);  // W:324px, H:150px
//                    $img->fit(324, 300);  // W:324px, H:300px
                // insert a watermark
//                    $watermark = Image::make(SYSTEM_LOGO_ICON)->opacity(10);
//                    $img->insert($watermark, 'center');
//                    $img->insert($watermark, 'bottom-right');
                $img->save($destination_path);
                //  IMAGE RESIZE END HERE  //
//                    $file->move($directory, $image_name);
            }
            if (isset($image_name))
                $datas['image'] = $destination_path;

            if (isset($image_name)) {
                $file = DB::table('users')->where('id', $login_user_id)->value('image');
                try {
                    unlink($file);
                } catch (\ErrorException $e) {
                }
            }

            $this->user->change_user_profile_image($datas, $login_user_id);
            Globallibrary::getFlashSessionMessage('success', '', 'Profile image has been changed successfully for ' . $data['user_name']);
            return redirect(ADMIN . '/user/change_user_profile_image/' . $user_id);
        } // end of change_user_profile_image

        $data['title'] = 'Change Profile Image';
        $data['btn'] = 'Change';

        return view(VIEWS_BACKEND . '.users.change_user_profile_image', $data);
    }


    // start of rolechange
    public function rolechange(Request $request)
    {
        if (Auth::user()->id == 1) {
            $this->user->rolechange($request->id, $request->role_id);
        } else {
            return redirect(ADMIN);
        }
    }
    // end of rolechange



}
