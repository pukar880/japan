<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Auth;
use DB;

class Supplier extends Model
{
    protected $table = 'users';


    public function supplierListing($limit)
    {
        $sql = DB::table('users as u');
        $sql = $sql->leftjoin('tbl_roles as r', 'u.role_id', '=', 'r.id');
        if(!in_array(Auth::user()->role_id,[1])){
            $sql = $sql->where('u.id','!=',1);
            $sql = $sql->where('u.id','!=',Auth::user()->id);
        }
        $sql = $sql->where('u.role_id',5);
        $sql = $sql->select(
            'u.id',
            'u.role_id',
            'r.title as role_name',
            'u.name',
            'u.email',
            'u.contact_no',
            'u.image',
            'u.status');
        $sql = $sql->orderBy('u.id', 'asc');
        $sql = $sql->paginate($limit);
        return $sql;
    }

}
