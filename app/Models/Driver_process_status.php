<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use DB;

class Driver_process_status extends Model
{
    protected $table = 'tbl_driver_process_status';

    // start of driver_process_statusListing
    public function driver_process_statusListing($limit)
    {
        $sql = DB::table('tbl_driver_process_status')
            ->orderBy('id', 'asc')
            ->paginate($limit);
        return $sql;
    }
    // end of driver_process_statusListing

    // start of driver_process_statusSel
    public function driver_process_statusSel($id)
    {
        $sql = DB::table('tbl_driver_process_status')
            ->where('id', $id)
            ->first();
        return $sql;
    }
    // end of Driver_process_statusSel

    // start of saveDriver_process_status
    public function saveDriver_process_status($datas)
    {
        $sql = DB::table('tbl_driver_process_status')->insert([
            'title' => isset($datas['title'])?$datas['title']:'',
            'display_order' => isset($datas['display_order'])?$datas['display_order']:'',
            'status' => isset($datas['status'])?$datas['status']:''
        ]);
        return $sql;
    }
    // end of saveDriver_process_status

    // start of editDriver_process_status
    public function editDriver_process_status($datas, $id)
    {
        $sql = DB::table('tbl_driver_process_status')
            ->where('id', $id)
            ->update([
                'title' => isset($datas['title'])?$datas['title']:'',
                'display_order' => isset($datas['display_order'])?$datas['display_order']:'',
                'status' => isset($datas['status'])?$datas['status']:''
            ]);
        return $sql;
    }// end of editDriver_process_status

    // start of updateStatus
    public function updateStatus($id, $status_val)
    {
        DB::table('tbl_driver_process_status')
            ->where('id', $id)
            ->update([
                'status' => $status_val
            ]);
        return $status_val;
    }// end of updateStatus

    // start of driver_process_statusDelete
    public function driver_process_statusDelete($id)
    {
        $sql = DB::table('tbl_driver_process_status')->where('id', $id)->delete();
        return $sql;
    }
    // end of driver_process_statusDelete

    // start of delete_selected
    public function delete_selected($selected_row)
    {
        foreach ($selected_row as $key=>$val){
            DB::table('tbl_driver_process_status')->where('id', $val)->delete();
            $selected_id[] = $val;
        }
        return $selected_id;
    }
    // end of delete_selected

}
