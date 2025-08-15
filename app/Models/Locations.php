<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use DB;

class Locations extends Model
{
    protected $table = 'tbl_location';

    // start of locationListing
    public function locationListing($limit)
    {
        $sql = DB::table('tbl_location')
            ->orderBy('id', 'asc')
            ->paginate($limit);
        return $sql;
    }
    // end of locationListing

    // start of locationSel
    public function locationSel($id)
    {
        $sql = DB::table('tbl_location')
            ->where('id', $id)
            ->first();
        return $sql;
    }
    // end of LocationSel

    // start of saveLocation
    public function saveLocation($datas)
    {
        $sql = DB::table('tbl_location')->insert([
            'types' => isset($datas['types'])?$datas['types']:'airport',
            'location_name' => isset($datas['location_name'])?$datas['location_name']:'',
            'latitude' => isset($datas['latitude'])?$datas['latitude']:'',
            'longitude' => isset($datas['longitude'])?$datas['longitude']:'',
            'display_order' => isset($datas['display_order'])?$datas['display_order']:'',
            'status' => isset($datas['status'])?$datas['status']:''
        ]);
        return $sql;
    }
    // end of saveLocation

    // start of editLocation
    public function editLocation($datas, $id)
    {
        $sql = DB::table('tbl_location')
            ->where('id', $id)
            ->update([
                'types' => isset($datas['types'])?$datas['types']:'airport',
                'location_name' => isset($datas['location_name'])?$datas['location_name']:'',
                'latitude' => isset($datas['latitude'])?$datas['latitude']:'',
                'longitude' => isset($datas['longitude'])?$datas['longitude']:'',
                'display_order' => isset($datas['display_order'])?$datas['display_order']:'',
                'status' => isset($datas['status'])?$datas['status']:''
            ]);
        return $sql;
    }// end of editLocation

    // start of updateStatus
    public function updateStatus($id, $status_val)
    {
        DB::table('tbl_location')
            ->where('id', $id)
            ->update([
                'status' => $status_val
            ]);
        return $status_val;
    }// end of updateStatus

    // start of locationDelete
    public function locationDelete($id)
    {
        $sql = DB::table('tbl_location')->where('id', $id)->delete();
        return $sql;
    }
    // end of locationDelete

    // start of delete_selected
    public function delete_selected($selected_row)
    {
        foreach ($selected_row as $key=>$val){
            DB::table('tbl_location')->where('id', $val)->delete();
            $selected_id[] = $val;
        }
        return $selected_id;
    }
    // end of delete_selected

}
