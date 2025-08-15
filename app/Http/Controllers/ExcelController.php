<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Arr;
use App\Http\Controllers\Controller;
use Auth;
use App\Libraries\Globallibrary;

use App;
use Excel;
//use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;
use App\Page_limit;
use DB;

use Illuminate\Support\Facades\Hash;



class ExcelController extends Controller
{


    public function __construct()
    {
        $this->title = "Shipping";
        $this->page_limit_default = Globallibrary::pageLimitDefault(1);
        $this->current_date = date("Y-m-d H:i:s");
    }



}
