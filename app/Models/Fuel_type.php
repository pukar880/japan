<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use DB;

class Fuel_type extends Model
{
    protected $table = 'tbl_fuel_type';

    // start of fuel_typeListing
    public function fuel_typeListing($limit)
    {
        $sql = DB::table('tbl_fuel_type')
            ->orderBy('id', 'asc')
            ->paginate($limit);
        return $sql;
    }
    // end of fuel_typeListing

    // start of fuel_typeSel
    public function fuel_typeSel($id)
    {
        $sql = DB::table('tbl_fuel_type')
            ->where('id', $id)
            ->first();
        return $sql;
    }
    // end of Fuel_typeSel

    // start of saveFuel_type
    public function saveFuel_type($datas)
    {
        $sql = DB::table('tbl_fuel_type')->insert([
            'title' => isset($datas['title'])?$datas['title']:'',
            'display_order' => isset($datas['display_order'])?$datas['display_order']:'',
            'status' => isset($datas['status'])?$datas['status']:''
        ]);
        return $sql;
    }
    // end of saveFuel_type

    // start of editFuel_type
    public function editFuel_type($datas, $id)
    {
        $sql = DB::table('tbl_fuel_type')
            ->where('id', $id)
            ->update([
                'title' => isset($datas['title'])?$datas['title']:'',
                'display_order' => isset($datas['display_order'])?$datas['display_order']:'',
                'status' => isset($datas['status'])?$datas['status']:''
            ]);
        return $sql;
    }// end of editFuel_type

    // start of updateStatus
    public function updateStatus($id, $status_val)
    {
        DB::table('tbl_fuel_type')
            ->where('id', $id)
            ->update([
                'status' => $status_val
            ]);
        return $status_val;
    }// end of updateStatus

    // start of fuel_typeDelete
    public function fuel_typeDelete($id)
    {
        $sql = DB::table('tbl_fuel_type')->where('id', $id)->delete();
        return $sql;
    }
    // end of fuel_typeDelete

    // start of delete_selected
    public function delete_selected($selected_row)
    {
        foreach ($selected_row as $key=>$val){
            DB::table('tbl_fuel_type')->where('id', $val)->delete();
            $selected_id[] = $val;
        }
        return $selected_id;
    }
    // end of delete_selected

}
