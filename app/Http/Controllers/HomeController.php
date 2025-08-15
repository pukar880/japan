<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Libraries\Globallibrary;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Stevebauman\Location\Facades\Location;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */

    public function clearCache()
    {
        Artisan::call('cache:clear');
        Artisan::call('config:clear');
        Artisan::call('view:clear');
        Artisan::call('debugbar:clear');
        Artisan::call('route:clear');
        Artisan::call('optimize:clear');
//        Artisan::call('key:generate');
        Cache::flush();
//        echo Artisan::output(); die();
        Globallibrary::getFlashSessionMessage('success','','Cache Cleared successfully');
        return redirect()->back();
    }
    public function index()
    {
        return redirect(ADMIN);
    }
}
