<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Http\Requests;
use Illuminate\Support\Facades\Session;
use Auth;
use DB;
use File;
use Response;
use App\Libraries\Globallibrary;
use App\Models\Currency;
use App\Models\Page_limit;
use Input;
use Image;
use Mandrill;



class CurrencyController extends Controller
{
    private $currency;
    private $page_limit;
    public function __construct()
    {
//        $this->middleware('auth');
        $this->title = "Currency";
        $this->currency = new Currency();
        $this->page_limit = new Page_limit();
        $this->page_limit_default = Globallibrary::pageLimitDefault(1);
        $this->table_name = 'tbl_currency';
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
        $data['currency'] = $this->currency->currencyListing($limit);
        $data['page_limit'] = $this->page_limit->page_limitListing();
        if ($request->isMethod('post')) {

            Globallibrary::changeShorting('tbl_currency',$datas);
            Globallibrary::getFlashSessionMessage('success','','Updated Shorting successfully');
            return redirect(ADMIN.'/currency/list');
        }
        return view('backend.currency.index', $data);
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
            $data['currencySel'] = $this->currency->currencySel($id);
            $data['uri_id'] = $id;
        }
        if ($request->isMethod('post')) {
            $datas = $request->all();
            $validator = Validator::make($request->all(), [
                'title' => 'required|unique:tbl_currency,title,'.$id,
                'symbol' => 'required',
                'display_order' => 'required',
                'status' => 'required',
            ]);
            if($id==false) {
                if ($validator->fails()) {
                    return redirect(ADMIN.'/currency/add')
                        ->withErrors($validator)
                        ->withInput();
                }
                $this->currency->saveCurrency($datas);
                Globallibrary::getFlashSessionMessage('success','','Added "'.$datas['title'].'" successfully');
            }
            else{
                if ($validator->fails()) {
                    return redirect(ADMIN.'/currency/edit/'.$id)
                        ->withErrors($validator)
                        ->withInput();
                }
                if($id == 1){
                    Globallibrary::getFlashSessionMessage('error','','You can not update this "'.$datas['title'].'" currency.');
                    return redirect(ADMIN.'/currency/edit/'.$id);
                }
                $this->currency->editCurrency($datas,$id);
                Globallibrary::getFlashSessionMessage('success','','Updated "'.$datas['title'].'" successfully');
            }
            return redirect(ADMIN.'/currency/list');
        }
        // end of heading title dispaly configuration
        return view('backend.currency.form', $data);
    }
    // end of form

    // start of updateStatus
    public function updateStatus(Request $request)
    {
        return $this->currency->updateStatus($request->id, $request->act);
    }
    // end of updateStatus

    // start of updateDefaultStatus
    public function updateDefaultStatus(Request $request)
    {
        return $this->currency->updateDefaultStatus($request->id, $request->act);
    }
    // end of updateDefaultStatus

    // start of delete
    public function delete(Request $request)
    {
        return $this->currency->currencyDelete($request->id);
    }
    // end of delete

    // start of delete_selected
    public function delete_selected(Request $request)
    {
        $selected_id = $this->currency->delete_selected($request->selected_row);
        return \GuzzleHttp\json_encode($selected_id);
    }
    // end of delete_selected

    ////// END FOR BACKEND SENCTION PART /////////////


    public function getCurrencyInfo()
    {
        return $this->currency->getCurrencyInfo();
    }


    public function currencySwitcher(){
        if(!\Session::put('currency')){
            \Session::put('currency', Input::get('currency'));
            $_SESSION['currency'] = Input::get('currency');
            $_SESSION['currency_value'] = $this->currency->currencySymbolSel(Input::get('currency'))->value;
        }else{
            \Session::put('currency', Input::get('currency'));
            $_SESSION['currency'] = Input::get('currency');
            $_SESSION['currency_value'] = $this->currency->currencySymbolSel(Input::get('currency'))->value;
        }
        return redirect()->back();
    }


    public function clearCurrency()
    {
        Session::forget('locale');
        Session::forget('currency');
        Session::forget('currency_value');
        unset($_SESSION['currency']);
        unset($_SESSION['currency_value']);
        return redirect()->back();
    }

}
