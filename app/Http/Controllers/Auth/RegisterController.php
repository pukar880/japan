<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

use Auth;
use App\Libraries\Globallibrary;
use DB;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        $user_id = Globallibrary::decode($data['user_id']);
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users',''.$user_id],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role_id' => 'required',
            'status' => 'required',
        ]);
    }

    protected function validator_edit(array $data)
    {
        $user_id = Globallibrary::decode($data['user_id']);
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users',''.$user_id],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role_id' => 'required',
            'status' => 'required',
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    protected function create(array $data)
    {
        return User::create([
            'security_key' => Globallibrary::random_keys(50),
            'name' => isset($data['name'])?$data['name']:'',
            'email' => isset($data['email'])?$data['email']:'',
            'description' => isset($data['description'])?$data['description']:'',
            'facebook_link' => isset($data['facebook_link'])?$data['facebook_link']:'',
            'twitter_link' => isset($data['twitter_link'])?$data['twitter_link']:'',
            'password' => isset($data['password'])?Hash::make($data['password']):'',
            'real_password' => isset($data['password'])?$data['password']:'',
            'role_id' => isset($data['role_id'])?$data['role_id']:3,
            'created_by' => Auth::user()->id,
            'status' => isset($data['status'])?$data['status']:0,
        ]);
    }

    protected function update(array $data)
    {
//        dd('update');
        $dcid = Globallibrary::decode($data['user_id']);
        return User::where('id', $dcid)
            ->update([
                'security_key' => Globallibrary::random_keys(50),
                'name' => isset($data['name'])?$data['name']:'',
                'email' => isset($data['email'])?$data['email']:'',
                'description' => isset($data['description'])?$data['description']:'',
                'facebook_link' => isset($data['facebook_link'])?$data['facebook_link']:'',
                'twitter_link' => isset($data['twitter_link'])?$data['twitter_link']:'',
                'password' => isset($data['password'])?Hash::make($data['password']):'',
                'real_password' => isset($data['password'])?$data['password']:'',
                'role_id' => isset($data['role_id'])?$data['role_id']:3,
                'updated_by' => Auth::user()->id,
                'status' => isset($data['status'])?$data['status']:0,
            ]);
    }

}
