<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use DB;

class Luggage_type extends Model
{
    protected $table = 'tbl_luggage_type';

    // start of luggage_typeListing
    public function luggage_typeListing($limit)
    {
        $sql = DB::table('tbl_luggage_type')
            ->orderBy('id', 'asc')
            ->paginate($limit);
        return $sql;
    }
    // end of luggage_typeListing

    // start of luggage_typeSel
    public function luggage_typeSel($id)
    {
        $sql = DB::table('tbl_luggage_type')
            ->where('id', $id)
            ->first();
        return $sql;
    }
    // end of Luggage_typeSel

    // start of saveLuggage_type
    public function saveLuggage_type($datas)
    {
        $sql = DB::table('tbl_luggage_type')->insert([
            'title' => isset($datas['title'])?$datas['title']:'',
            'display_order' => isset($datas['display_order'])?$datas['display_order']:'',
            'status' => isset($datas['status'])?$datas['status']:''
        ]);
        return $sql;
    }
    // end of saveLuggage_type

    // start of editLuggage_type
    public function editLuggage_type($datas, $id)
    {
        $sql = DB::table('tbl_luggage_type')
            ->where('id', $id)
            ->update([
                'title' => isset($datas['title'])?$datas['title']:'',
                'display_order' => isset($datas['display_order'])?$datas['display_order']:'',
                'status' => isset($datas['status'])?$datas['status']:''
            ]);
        return $sql;
    }// end of editLuggage_type

    // start of updateStatus
    public function updateStatus($id, $status_val)
    {
        DB::table('tbl_luggage_type')
            ->where('id', $id)
            ->update([
                'status' => $status_val
            ]);
        return $status_val;
    }// end of updateStatus

    // start of luggage_typeDelete
    public function luggage_typeDelete($id)
    {
        $sql = DB::table('tbl_luggage_type')->where('id', $id)->delete();
        return $sql;
    }
    // end of luggage_typeDelete

    // start of delete_selected
    public function delete_selected($selected_row)
    {
        foreach ($selected_row as $key=>$val){
            DB::table('tbl_luggage_type')->where('id', $val)->delete();
            $selected_id[] = $val;
        }
        return $selected_id;
    }
    // end of delete_selected

}
