<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

use Illuminate\Support\Facades\Hash;
use Auth;
use App\Libraries\Globallibrary;
use DB;

use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'security_key',
        'name',
        'email',
        'description',
        'image',
        'facebook_link',
        'twitter_link',
        'password',
        'real_password',
        'role_id',
        'status',
        'created_by',
        'updated_by'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * Get the identifier that will be stored in the subject claim of the JWT.
     *
     * @return mixed
     */
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    /**
     * Return a key value array, containing any custom claims to be added to the JWT.
     *
     * @return array
     */
    public function getJWTCustomClaims()
    {
        return [];
    }

    // start of userListing
    public function userListing($limit)
    {
        $sql = DB::table('users as u');
        $sql = $sql->leftjoin('tbl_roles as r', 'u.role_id', '=', 'r.id');
        if (!in_array(Auth::user()->role_id, [1])) {
            $sql = $sql->where('u.id', '!=', 1);
            $sql = $sql->where('u.id', '!=', Auth::user()->id);
        }
        $sql = $sql->select(
            'u.id',
            'u.role_id',
            'r.title as role_name',
            'u.name',
            'u.email',
            'u.contact_no',
            'u.image',
            'u.status',
            'u.license_expired_date'
        );
        $sql = $sql->orderBy('u.id', 'asc');
        $sql = $sql->paginate($limit);
        return $sql;
    }
    // end of userListing

    public function userSel($id)
    {
        $sql = DB::table('users')
            ->where('id', $id)
            ->first();
        return $sql;
    }

    // start of updateStatus
    public function updateStatus($id, $status_val)
    {
        DB::table('users')
            ->where('id', $id)
            ->update([
                'status' => $status_val
            ]);
        return $status_val;
    } // end of updateStatus

    // start of addUser
    public function addUser($datas)
    {
        //        dd($datas);
        $license_no = null;
        $license_expired_date = null;
        $vehicle_registration_no = null;
        if (isset($datas['role_id']) && $datas['role_id'] == 4) {
            $license_no = isset($datas['license_no']) ? $datas['license_no'] : null;
            $license_expired_date = isset($datas['license_expired_date']) ? $datas['license_expired_date'] : null;
            $vehicle_registration_no = isset($datas['vehicle_registration_no']) ? $datas['vehicle_registration_no'] : null;
        }
        $current_id = DB::table('users')->insertGetId([
            'security_key' => Globallibrary::random_keys(50),
            'name' => isset($datas['name']) ? $datas['name'] : null,
            'email' => isset($datas['email']) ? $datas['email'] : null,
            'image' => isset($datas['image']) ? $datas['image'] : '',
            'multiple_email' => isset($datas['multiple_email']) ? $datas['multiple_email'] : null,
            'contact_no' => isset($datas['contact_no']) ? $datas['contact_no'] : null,
            'multiple_contact_no' => isset($datas['multiple_contact_no']) ? $datas['multiple_contact_no'] : null,
            'address' => isset($datas['address']) ? $datas['address'] : null,
            'billing_address' => isset($datas['billing_address']) ? $datas['billing_address'] : null,
            // 'description' => isset($datas['description'])?$datas['description']:null,
            'website' => isset($datas['website']) ? $datas['website'] : null,
            // 'facebook_link' => isset($datas['facebook_link'])?$datas['facebook_link']:null,
            // 'twitter_link' => isset($datas['twitter_link'])?$datas['twitter_link']:null,
            'password' => isset($datas['password']) ? Hash::make($datas['password']) : null,
            'real_password' => isset($datas['password']) ? $datas['password'] : null,
            'role_id' => isset($datas['role_id']) ? $datas['role_id'] : 2,
            'license_no' => $license_no,
            'license_expired_date' => $license_expired_date,
            'vehicle_registration_no' => $vehicle_registration_no,
            'status' => isset($datas['status']) ? $datas['status'] : 0,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);
        if (in_array(Auth::user()->role_id, [1, 2, 6])) {
            if (isset($datas['role_id']) && $datas['role_id'] == 4) {
                DB::table('users')
                    ->where('id', $current_id)
                    ->update([
                        'created_by' => $datas['supplier_id'],
                        'updated_by' => $datas['supplier_id']
                    ]);
            }
            else{
                DB::table('users')
                    ->where('id', $current_id)
                    ->update([
                        'created_by' => Auth::user()->id,
                        'updated_by' => Auth::user()->id
                    ]);
            }
        } else {
            DB::table('users')
                ->where('id', $current_id)
                ->update([
                    'created_by' => Auth::user()->id,
                    'updated_by' => Auth::user()->id
                ]);
        }
        return $current_id;
    } // end of addUser

    // start of editUser
    public function editUser($datas, $id)
    {

        $license_no = null;
        $license_expired_date = null;
        $vehicle_registration_no = null;
        if (isset($datas['role_id']) && $datas['role_id'] == 3) {
        }
        if (isset($datas['role_id']) && $datas['role_id'] == 4) {
            $license_no = isset($datas['license_no']) ? $datas['license_no'] : null;
            $license_expired_date = isset($datas['license_expired_date']) ? $datas['license_expired_date'] : null;
            $vehicle_registration_no = isset($datas['vehicle_registration_no']) ? $datas['vehicle_registration_no'] : null;
        }
        $sql = DB::table('users')
            ->where('id', $id)
            ->update([
                'security_key' => Globallibrary::random_keys(50),
                'name' => isset($datas['name']) ? $datas['name'] : null,
                'email' => isset($datas['email']) ? $datas['email'] : null,
                'image' => isset($datas['image']) ? $datas['image'] : '',
                'multiple_email' => isset($datas['multiple_email']) ? $datas['multiple_email'] : null,
                'contact_no' => isset($datas['contact_no']) ? $datas['contact_no'] : null,
                'multiple_contact_no' => isset($datas['multiple_contact_no']) ? $datas['multiple_contact_no'] : null,
                'address' => isset($datas['address']) ? $datas['address'] : null,
                'billing_address' => isset($datas['billing_address']) ? $datas['billing_address'] : null,
                // 'description' => isset($datas['description'])?$datas['description']:null,
                'website' => isset($datas['website']) ? $datas['website'] : null,
                // 'facebook_link' => isset($datas['facebook_link'])?$datas['facebook_link']:null,
                // 'twitter_link' => isset($datas['twitter_link'])?$datas['twitter_link']:null,
                'role_id' => isset($datas['role_id']) ? $datas['role_id'] : 2,
                'license_no' => $license_no,
                'license_expired_date' => $license_expired_date,
                'vehicle_registration_no' => $vehicle_registration_no,
                'status' => isset($datas['status']) ? $datas['status'] : 0
            ]);

        if (in_array(Auth::user()->role_id, [1, 2, 6])) {
            if (isset($datas['role_id']) && $datas['role_id'] == 4) {
                DB::table('users')
                    ->where('id', $id)
                    ->update([
                        'created_by' => $datas['supplier_id'],
                        'updated_at' => date('Y-m-d H:i:s'),
                        'updated_by' => Auth::user()->id
                    ]);
            } else {
                DB::table('users')
                    ->where('id', $id)
                    ->update([
                        'updated_at' => date('Y-m-d H:i:s'),
                        'updated_by' => Auth::user()->id
                    ]);
            }
        } else {
            DB::table('users')
                ->where('id', $id)
                ->update([
                    'updated_at' => date('Y-m-d H:i:s'),
                    'updated_by' => Auth::user()->id
                ]);
        }
        return $sql;
    } // end of editUser

    // start of change_user_profile_image
    public function change_user_profile_image($datas, $id)
    {
        $sql = DB::table('users')
            ->where('id', $id)
            ->update([
                'image' => isset($datas['image']) ? $datas['image'] : '',
                'updated_at' => date('Y-m-d H:i:s'),
                'updated_by' => Auth::user()->id
            ]);
        return $sql;
    } // end of change_user_profile_image


    public function checkpassword($old_password, $login_user_id)
    {
        $sql = DB::table('users')->where('id', $login_user_id)->first();
        $input_password = $old_password;
        $exist_password = $sql->password;
        if (Hash::check($input_password, $exist_password)) {
            $response = 'true';
        } else {
            $response = 'false';
        }
        return $response;
    }

    public function reset_new_password($datas, $id)
    {
        $getpassword = DB::table('users')
            ->where('id', $id)
            ->update([
                'password' => isset($datas['new_password']) ? Hash::make($datas['new_password']) : '',
                'real_password' => isset($datas['new_password']) ? $datas['new_password'] : '',
                'updated_at' => date('Y-m-d H:i:s'),
                'updated_by' => Auth::user()->id
            ]);
        return $getpassword;

    }

    // start of reset_password
    public function reset_password($datas)
    {
        $sql = DB::table('users')
            ->where('id', Auth::user()->id)
            ->update([
                'password' => Hash::make($datas['new_password']),
                'real_password' => $datas['new_password'],
                'updated_at' => date('Y-m-d H:i:s'),
                'updated_by' => Auth::user()->id
            ]);
        return $sql;
    } // end of reset_password


    // start of userDelete
    public function userDelete($id)
    {
        if ($id == 1) {
            \Session::flash('action_info', 'error');
            \Session::flash('message_title', '');
            \Session::flash('message_info', 'You can not delete this super admin.');
            return $id;
        } else {
            DB::table('users')
                ->where('id', $id)
                ->update([
                    'status' => 0,
                    'updated_at' => date('Y-m-d H:i:s'),
                    'updated_by' => Auth::user()->id
                ]);
            //            DB::table('users')->where('id', $id)->delete();
            return $id;
        }

    }
    // end of userDelete

    // start of delete_selected
    public function delete_selected($selected_row)
    {
        foreach ($selected_row as $key => $val) {
            if ($val == 1) {
                \Session::flash('action_info', 'error');
                \Session::flash('message_title', '');
                \Session::flash('message_info', 'You can not delete this super admin.');
                $selected_id[] = $val;
            } else {
                DB::table('users')
                    ->where('id', $val)
                    ->update([
                        'status' => 0,
                        'updated_at' => date('Y-m-d H:i:s'),
                        'updated_by' => Auth::user()->id
                    ]);
                //                DB::table('users')->where('id', $val)->delete();
                $selected_id[] = $val;
            }
        }
        return $selected_id;
    }
    // end of delete_selected




    public function checkTerminate($email)
    {
        $sql = DB::table('users')
            ->where('email', $email)
            ->where('status', '!=', 0)
            ->count();
        return $sql;
    } // end of checkTerminate
    // start of checkEmail
    public function checkEmail($email)
    {
        $sql = DB::table('users')
            ->where('email', $email)
            ->count();
        return $sql;
    } // end of checkEmail
    public function checkExistLicenseCount($license_no)
    {
        $sql = DB::table('users')
            ->where('license_no', $license_no)
            ->count();
        return $sql;
    } // end of checkEmail

    // start of rolechange
    public function rolechange($id, $role_id)
    {
        DB::table('users')
            ->where('id', $id)
            ->update([
                'role_id' => $role_id
            ]);
        return true;
    } // end of rolechange


}
