<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Libraries\Globallibrary;

class BackErrorController extends Controller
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
     * @return \Illuminate\Http\Response
     */

    public function back_error_401()
    {
        $data['title'] = 'Error 401';
        return view(VIEWS_BACKEND.'.errors.error_401',$data);
    }
    public function back_error_404()
    {
        $data['title'] = 'Error 404';
        return view(VIEWS_BACKEND.'.errors.error_404',$data);
    }
    public function back_error_419()
    {
        $data['title'] = 'Error 419';
        return view(VIEWS_BACKEND.'.errors.error_419',$data);
    }
    public function back_error_429()
    {
        $data['title'] = 'Error 429';
        return view(VIEWS_BACKEND.'.errors.error_429',$data);
    }
    public function back_error_500()
    {
        $data['title'] = 'Error 500';
        return view(VIEWS_BACKEND.'.errors.error_500',$data);
    }
    public function back_error_503()
    {
        $data['title'] = 'Error 503';
        return view(VIEWS_BACKEND.'.errors.error_503',$data);
    }



}
