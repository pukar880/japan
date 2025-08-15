<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use DB;

class Passenger extends Model
{
    protected $table = 'tbl_passenger';

    // start of passengerListing
    public function passengerListing($limit)
    {
        $sql = DB::table('tbl_passenger as p');
        $sql = $sql->leftJoin('users as u', 'p.user_id', '=', 'u.id');
        $sql = $sql->select(
                            'p.id',
                            'p.user_id',
                            'u.name',
                            'p.fullname',
                            'p.contact_no',
                            'p.email',
                            'p.status',
                            'p.display_order');
        $sql = $sql->orderBy('p.id', 'asc');
        $sql = $sql->paginate($limit);
        return $sql;
    }
    // end of passengerListing

    // start of passengerSel
    public function passengerSel($id)
    {
        $sql = DB::table('tbl_passenger')
            ->where('id', $id)
            ->first();
        return $sql;
    }
    // end of PassengerSel

    // start of savePassenger
    public function savePassenger($datas)
    {
        $sql = DB::table('tbl_passenger')->insert([
            'user_id' => isset($datas['user_id'])?$datas['user_id']:'',
            'fullname' => isset($datas['fullname'])?$datas['fullname']:'',
            'contact_no' => isset($datas['contact_no'])?$datas['contact_no']:'',
            'email' => isset($datas['email'])?$datas['email']:'',
            'display_order' => isset($datas['display_order'])?$datas['display_order']:'',
            'status' => isset($datas['status'])?$datas['status']:''
        ]);
        return $sql;
    }
    // end of savePassenger

    // start of editPassenger
    public function editPassenger($datas, $id)
    {
        $sql = DB::table('tbl_passenger')
            ->where('id', $id)
            ->update([
                'user_id' => isset($datas['user_id'])?$datas['user_id']:'',
                'fullname' => isset($datas['fullname'])?$datas['fullname']:'',
                'contact_no' => isset($datas['contact_no'])?$datas['contact_no']:'',
                'email' => isset($datas['email'])?$datas['email']:'',
                'display_order' => isset($datas['display_order'])?$datas['display_order']:'',
                'status' => isset($datas['status'])?$datas['status']:''
            ]);
        return $sql;
    }// end of editPassenger

    // start of updateStatus
    public function updateStatus($id, $status_val)
    {
        DB::table('tbl_passenger')
            ->where('id', $id)
            ->update([
                'status' => $status_val
            ]);
        return $status_val;
    }// end of updateStatus

    // start of passengerDelete
    public function passengerDelete($id)
    {
        $sql = DB::table('tbl_passenger')->where('id', $id)->delete();
        return $sql;
    }
    // end of passengerDelete

    // start of delete_selected
    public function delete_selected($selected_row)
    {
        foreach ($selected_row as $key=>$val){
            DB::table('tbl_passenger')->where('id', $val)->delete();
            $selected_id[] = $val;
        }
        return $selected_id;
    }
    // end of delete_selected


}
