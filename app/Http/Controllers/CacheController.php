<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Libraries\Globallibrary;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;

class CacheController extends Controller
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

    public function index()
    {
        $data['title'] = "Clear cache management";
        return view('backend.cache.index', $data);
    }
    public function clearCms()
    {
        Artisan::call('cache:clear');
        Cache::flush();
//        echo Artisan::output(); die();
        Globallibrary::getFlashSessionMessage('success','','Cache cleared successfully');
        return redirect()->back();
    }
    public function clearViews()
    {
        Artisan::call('view:clear');
        Cache::flush();
//        echo Artisan::output(); die();
        Globallibrary::getFlashSessionMessage('success','','Cache views refresh successfully');
        return redirect()->back();
    }
    public function clearConfig()
    {
        Artisan::call('config:clear');
        Artisan::call('config:cache');
        Cache::flush();
//        echo Artisan::output(); die();
        Globallibrary::getFlashSessionMessage('success','','Config cache cleared successfully');
        return redirect()->back();
    }
    public function clearRoute()
    {
        Artisan::call('route:clear');
        Cache::flush();
//        echo Artisan::output(); die();
        Globallibrary::getFlashSessionMessage('success','','The route cache has been cleared successfully');
        return redirect()->back();
    }
    public function clearDebug()
    {
        Artisan::call('debugbar:clear');
        Cache::flush();
//        echo Artisan::output(); die();
        Globallibrary::getFlashSessionMessage('success','','The debug cache has been cleared successfully');
        return redirect()->back();
    }
    public function clearLog()
    {
        Artisan::call('cache:clear');
        Artisan::call('config:clear');
        Artisan::call('config:cache');
        Artisan::call('view:clear');
        Artisan::call('debugbar:clear');
        Artisan::call('route:clear');
//        Artisan::call('key:generate');
        Cache::flush();
//        echo Artisan::output(); die();
        Globallibrary::getFlashSessionMessage('success','','Cache Cleared successfully');
        return redirect()->back();
    }
    public function clearOptimize()
    {
        Artisan::call('optimize:clear');
//        Artisan::call('key:generate');
        Cache::flush();
//        echo Artisan::output(); die();

//        Compiled views cleared!
//        Application cache cleared!
//        Route cache cleared!
//        Configuration cache cleared!
//        Compiled services and packages files removed!
//        Caches cleared successfully!


        Globallibrary::getFlashSessionMessage('success','','Optimize Cleared successfully');
        return redirect()->back();
    }


    public function clearCache(Request $request){
//        dd($request->slug);
        if($request->slug == 'clear-cms'){
            Artisan::call('cache:clear');
            Cache::flush();
            $message = 'Cache cleared successfully';
        }elseif ($request->slug == 'clear-view'){
            Artisan::call('view:clear');
            Cache::flush();
            $message = 'Cache views refresh successfully';
        }elseif ($request->slug == 'clear-config'){
            Artisan::call('config:clear');
//            Artisan::call('config:cache');
            Cache::flush();
            $message = 'Config cache cleared successfully';
        }elseif ($request->slug == 'clear-route'){
            Artisan::call('route:clear');
            Cache::flush();
            $message = 'The route cache has been cleared successfully';
        }elseif ($request->slug == 'clear-debug'){
            Artisan::call('debugbar:clear');
            Cache::flush();
            $message = 'The debug cache has been cleared successfully';
        }elseif ($request->slug == 'clear-log'){
            Artisan::call('cache:clear');
            Artisan::call('config:clear');
//            Artisan::call('config:cache');
            Artisan::call('view:clear');
            Artisan::call('debugbar:clear');
            Artisan::call('route:clear');
            Cache::flush();
            $message = 'All Config Cache Cleared successfully';
        }elseif ($request->slug == 'clear-optimize'){
            Artisan::call('optimize:clear');
            Cache::flush();
            $message = 'Optimize Cleared successfully';
        }else{
            Artisan::call('cache:clear');
            Artisan::call('config:clear');
//            Artisan::call('config:cache');
            Artisan::call('view:clear');
            Artisan::call('debugbar:clear');
            Artisan::call('route:clear');
            Artisan::call('optimize:clear');
            Cache::flush();
            $message = 'Cache Cleared successfully';
        }
        return $message;
    }
}
