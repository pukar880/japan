<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Auth;
use DB;

class Driver extends Model
{
    protected $table = 'users';


    public function driverListing($limit)
    {
        $sql = DB::table('users as u');
        $sql = $sql->leftjoin('tbl_roles as r', 'u.role_id', '=', 'r.id');
        if(!in_array(Auth::user()->role_id,[1,2,6])){
            $sql = $sql->where('u.id','!=',1);
            $sql = $sql->where('u.id','!=',Auth::user()->id);
            $sql = $sql->where('u.created_by',Auth::user()->id);
        }
        $sql = $sql->where('u.role_id',4);
        $sql = $sql->select(
            'u.id',
            'u.role_id',
            'r.title as role_name',
            'u.name',
            'u.email',
            'u.contact_no',
            'u.license_no',
            'u.license_expired_date',
            'u.image',
            'u.created_by',
            'u.status');
        $sql = $sql->orderBy('u.id', 'asc');
        $sql = $sql->paginate($limit);
        return $sql;
    }

    public static function userSel($id){
        $sql = DB::table('users')
            ->where('id', $id)
            ->first();
        return $sql;
    }

}
