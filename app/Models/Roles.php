<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

use App\Libraries\Globallibrary;
use Auth;
use DB;

class Roles extends Model
{
    protected $table = 'tbl_roles';


    // start of rolesListing
    public function rolesListing()
    {
        $sql = DB::table('tbl_roles');
        if(!in_array(Auth::user()->role_id,[1])){
            $sql = $sql->where('id','!=',1);
//            $sql = $sql->where('id','!=',Auth::user()->id);
        }
        $sql = $sql->orderBy('id', 'asc');
        $sql = $sql->get();
        return $sql;
    }
    // end of rolesListing

    // start of rolesSel
    public function rolesSel($id)
    {
        $sql = DB::table('tbl_roles')
            ->where('id', $id)
            ->first();
        return $sql;
    }
    // end of RolesSel

    // start of saveRoles
    public function saveRoles($datas)
    {
        $sql = DB::table('tbl_roles')->insert([
            'title' => isset($datas['title'])?$datas['title']:'',
            'display_order' => isset($datas['display_order'])?$datas['display_order']:'',
            'status' => isset($datas['status'])?$datas['status']:''
        ]);
        return $sql;
    }
    // end of saveRoles

    // start of editRoles
    public function editRoles($datas, $id)
    {
        $sql = DB::table('tbl_roles')
            ->where('id', $id)
            ->update([
                'title' => isset($datas['title'])?$datas['title']:'',
                'display_order' => isset($datas['display_order'])?$datas['display_order']:'',
                'status' => isset($datas['status'])?$datas['status']:''
            ]);
        return $sql;
    }// end of editRoles

    // start of updateStatus
    public function updateStatus($id, $status_val)
    {
        DB::table('tbl_roles')
            ->where('id', $id)
            ->update([
                'status' => $status_val
            ]);
        return $status_val;
    }// end of updateStatus

    // start of rolesDelete
    public function rolesDelete($id)
    {
        if(in_array($id,[1,2])){
            \Session::flash('action_info', 'error');
            \Session::flash('message_title', '');
            \Session::flash('message_info', 'You can not delete this role.');
            return 'error';
        }else{
            return DB::table('tbl_roles')->where('id', $id)->delete();
        }


    }
    // end of rolesDelete
}
