<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use DB;

class Child_type extends Model
{
    protected $table = 'tbl_child_type';

    // start of child_typeListing
    public function child_typeListing($limit)
    {
        $sql = DB::table('tbl_child_type')
            ->orderBy('id', 'asc')
            ->paginate($limit);
        return $sql;
    }
    // end of child_typeListing

    // start of child_typeSel
    public function child_typeSel($id)
    {
        $sql = DB::table('tbl_child_type')
            ->where('id', $id)
            ->first();
        return $sql;
    }
    // end of Child_typeSel

    // start of saveChild_type
    public function saveChild_type($datas)
    {
        $sql = DB::table('tbl_child_type')->insert([
            'title' => isset($datas['title'])?$datas['title']:'',
            'display_order' => isset($datas['display_order'])?$datas['display_order']:'',
            'status' => isset($datas['status'])?$datas['status']:''
        ]);
        return $sql;
    }
    // end of saveChild_type

    // start of editChild_type
    public function editChild_type($datas, $id)
    {
        $sql = DB::table('tbl_child_type')
            ->where('id', $id)
            ->update([
                'title' => isset($datas['title'])?$datas['title']:'',
                'display_order' => isset($datas['display_order'])?$datas['display_order']:'',
                'status' => isset($datas['status'])?$datas['status']:''
            ]);
        return $sql;
    }// end of editChild_type

    // start of updateStatus
    public function updateStatus($id, $status_val)
    {
        DB::table('tbl_child_type')
            ->where('id', $id)
            ->update([
                'status' => $status_val
            ]);
        return $status_val;
    }// end of updateStatus

    // start of child_typeDelete
    public function child_typeDelete($id)
    {
        $sql = DB::table('tbl_child_type')->where('id', $id)->delete();
        return $sql;
    }
    // end of child_typeDelete

    // start of delete_selected
    public function delete_selected($selected_row)
    {
        foreach ($selected_row as $key=>$val){
            DB::table('tbl_child_type')->where('id', $val)->delete();
            $selected_id[] = $val;
        }
        return $selected_id;
    }
    // end of delete_selected

}
