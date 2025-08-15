<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Support\Facades\Auth;
use App\Libraries\Globallibrary;
use DB;

class System_info extends Model
{
    protected $table = 'system_info';

    // start of system_infoListing
    public function system_infoListing($limit)
    {
        $sql = DB::table('system_info')
            ->orderBy('id', 'asc')
            ->paginate($limit);
        return $sql;
    }
    // end of system_infoListing

    // start of system_infoSel
    public function system_infoSel($id)
    {
        $sql = DB::table('system_info')
            ->where('id', $id)
            ->first();
        return $sql;
    }
    // end of System_infoSel

    // start of saveSystem_info
    public function saveSystem_info($datas)
    {
        $sql = DB::table('system_info')->insert([
//            'config_name' => isset($datas['config_name'])?$datas['config_name']:'',
            'config_value' => isset($datas['config_value'])?$datas['config_value']:'',
            'status' => isset($datas['status'])?$datas['status']:''
        ]);
        return $sql;
    }
    // end of saveSystem_info

    // start of editSystem_info
    public function editSystem_info($datas, $id)
    {
        $sql = DB::table('system_info')
            ->where('id', $id)
            ->update([
//                'config_name' => isset($datas['config_name'])?$datas['config_name']:'',
                'config_value' => isset($datas['config_value'])?$datas['config_value']:'',
                'status' => isset($datas['status'])?$datas['status']:''
            ]);
        return $sql;
    }// end of editSystem_info

    // start of updateStatus
    public function updateStatus($id, $status_val)
    {
        DB::table('system_info')
            ->where('id', $id)
            ->update([
                'status' => $status_val
            ]);
        return $status_val;
    }// end of updateStatus

    // start of system_infoDelete
    public function system_infoDelete($id)
    {
        $sql = DB::table('system_info')->where('id', $id)->delete();
        return $sql;
    }
    // end of system_infoDelete

    // start of delete_selected
    public function delete_selected($selected_row)
    {
        foreach ($selected_row as $key=>$val){
            DB::table('system_info')->where('id', $val)->delete();
            $selected_id[] = $val;
        }
        return $selected_id;
    }
    // end of delete_selected

}
