<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use DB;

class Vehicle_type extends Model
{
    protected $table = 'tbl_vehicle_type';

    // start of vehicle_typeListing
    public function vehicle_typeListing($limit)
    {
        $sql = DB::table('tbl_vehicle_type as vt')
            ->leftJoin('tbl_body_style_type as bst', 'vt.body_style_type_id', '=', 'bst.id')
            ->select(
                'vt.id',
                'vt.body_style_type_id',
                'bst.title as body_style_type',
                'vt.title',
                'vt.pax_capacity',
                'vt.luggege_capacity',
                'vt.status',
                'vt.display_order'
                )
            ->orderBy('vt.id', 'asc')
            ->paginate($limit);
        return $sql;
    }
    // end of vehicle_typeListing

    // start of vehicle_typeSel
    public function vehicle_typeSel($id)
    {
        $sql = DB::table('tbl_vehicle_type')
            ->where('id', $id)
            ->first();
        return $sql;
    }
    // end of Vehicle_typeSel

    // start of saveVehicle_type
    public function saveVehicle_type($datas)
    {
        $sql = DB::table('tbl_vehicle_type')->insert([
            'body_style_type_id' => isset($datas['body_style_type_id'])?$datas['body_style_type_id']:'',
            'title' => isset($datas['title'])?$datas['title']:'',
            'pax_capacity' => isset($datas['pax_capacity'])?$datas['pax_capacity']:'',
            'luggege_capacity' => isset($datas['luggege_capacity'])?$datas['luggege_capacity']:'',
            'display_order' => isset($datas['display_order'])?$datas['display_order']:'',
            'status' => isset($datas['status'])?$datas['status']:''
        ]);
        return $sql;
    }
    // end of saveVehicle_type

    // start of editVehicle_type
    public function editVehicle_type($datas, $id)
    {
        $sql = DB::table('tbl_vehicle_type')
            ->where('id', $id)
            ->update([
                'body_style_type_id' => isset($datas['body_style_type_id'])?$datas['body_style_type_id']:'',
                'title' => isset($datas['title'])?$datas['title']:'',
                'pax_capacity' => isset($datas['pax_capacity'])?$datas['pax_capacity']:'',
                'luggege_capacity' => isset($datas['luggege_capacity'])?$datas['luggege_capacity']:'',
                'display_order' => isset($datas['display_order'])?$datas['display_order']:'',
                'status' => isset($datas['status'])?$datas['status']:''
            ]);
        return $sql;
    }// end of editVehicle_type

    // start of updateStatus
    public function updateStatus($id, $status_val)
    {
        DB::table('tbl_vehicle_type')
            ->where('id', $id)
            ->update([
                'status' => $status_val
            ]);
        return $status_val;
    }// end of updateStatus

    // start of vehicle_typeDelete
    public function vehicle_typeDelete($id)
    {
        $sql = DB::table('tbl_vehicle_type')->where('id', $id)->delete();
        return $sql;
    }
    // end of vehicle_typeDelete

    // start of delete_selected
    public function delete_selected($selected_row)
    {
        foreach ($selected_row as $key=>$val){
            DB::table('tbl_vehicle_type')->where('id', $val)->delete();
            $selected_id[] = $val;
        }
        return $selected_id;
    }
    // end of delete_selected

}
