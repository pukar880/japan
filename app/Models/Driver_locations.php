<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use DB;

class Driver_locations extends Model
{
    protected $table = 'tbl_booking_driver_location_track';

    // start of locationTrackList
    public function locationTrackList($limit,$booking_id)
    {
        $sql = DB::table('tbl_booking_driver_location_track')
            ->where('booking_id', $booking_id)
            ->orderBy('id', 'asc')
            ->paginate($limit);
        return $sql;
    }

    // end of locationTrackList

    // start of locationSel
    public function locationSel($id)
    {
        $sql = DB::table('tbl_booking_driver_location_track')
            ->where('id', $id)
            ->first();
        return $sql;
    }
    // end of LocationSel

    // start of locationDelete
    public function locationDelete($id)
    {
        $sql = DB::table('tbl_booking_driver_location_track')->where('id', $id)->delete();
        return $sql;
    }
    // end of locationDelete

    // start of delete_selected
    public function delete_selected($selected_row)
    {
        foreach ($selected_row as $key=>$val){
            DB::table('tbl_booking_driver_location_track')->where('id', $val)->delete();
            $selected_id[] = $val;
        }
        return $selected_id;
    }
    // end of delete_selected

}
