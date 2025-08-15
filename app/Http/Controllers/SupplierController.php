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
use App\Models\Supplier;
use App\Models\Page_limit;
use Input;
use Image;
use Mandrill;


class SupplierController extends Controller
{
    private $supplier;
    private $page_limit;
    public function __construct()
    {
        //        $this->middleware('auth');
        $this->title = "Supplier";
        $this->supplier = new Supplier();
        $this->page_limit = new Page_limit();
        $this->page_limit_default = Globallibrary::pageLimitDefault(1);
        $this->table_name = 'users';
    }

    ////// START FOR BACKEND SENCTION PART /////////////

    // start of index
    public function index(Request $request)
    {
        // start of heading title dispaly configuration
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
        $data['title'] = $this->title;
        $data['n'] = "1";
        // end of heading title dispaly configuration
        $data['users'] = $this->supplier->supplierListing($limit);
        //        dd($data['users']);
        $data['page_limit'] = $this->page_limit->page_limitListing();
        return view('backend.supplier.index', $data);
    }
    // end of index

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



    ////// END FOR BACKEND SENCTION PART /////////////
}
