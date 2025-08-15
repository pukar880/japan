<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use DB;
use Auth;

class Vehicle_info extends Model
{
    protected $table = 'tbl_vehicle_info';

    // start of vehicle_infoListing
    public function vehicle_infoListing($limit)
    {
        $sql = DB::table('tbl_vehicle_info as vi');
        $sql = $sql->leftJoin('users as u', 'u.id', '=', 'vi.user_id');
        $sql = $sql->leftJoin('users as su', 'su.id', '=', 'vi.created_by');
        $sql = $sql->leftJoin('tbl_vehicle_type as vt', 'vt.id', '=', 'vi.vehicle_type_id');
        $sql = $sql->leftJoin('tbl_luggage_type as lt', 'lt.id', '=', 'vi.luggage_type_id');
        $sql = $sql->leftJoin('tbl_fuel_type as ft', 'ft.id', '=', 'vi.fuel_type_id');
        $sql = $sql->leftJoin('tbl_body_style_type as bst', 'bst.id', '=', 'vi.body_style_type_id');
        if(!in_array(Auth::user()->role_id,[1,2,6])){
            $sql = $sql->where('vi.created_by', Auth::user()->id);
        }
        $sql = $sql->select(
            'vi.id',
            'vi.title',
            'vi.manufacturer',
            'vi.model',
            'vi.colour',
            'vi.vehicle_type_id',
            'su.name as supplier_name',
            'u.name as driver_name',
            'vt.title as vehicle_type',
            'lt.title as luggage_type',
            'vi.fuel_type_id',
            'ft.title as fuel_type',
            'vi.body_style_type_id',
            'bst.title as body_style_type',
            'vi.engine_size',
            'vi.child_seat',
            'vi.disable',
            'vi.euro_stat',
            'vi.vehicle_age',
            'vi.date_of_registration',
            'vi.registration_no',
            'vi.v5c_issue_date',
            'vi.year_of_manufacture',
            'vi.display_order',
            'vi.status'
        );
        $sql = $sql->orderBy('vi.id', 'asc')
            ->paginate($limit);
        return $sql;
    }
    // end of vehicle_infoListing

    // start of vehicle_infoSel
    public function vehicle_infoSel($id)
    {
        $sql = DB::table('tbl_vehicle_info')
            ->where('id', $id)
            ->first();
        return $sql;
    }
    public function vehicle_infoResigtratinCount($registration_no)
    {
        $sql = DB::table('tbl_vehicle_info')
            ->where('registration_no', $registration_no)
            ->count();
        return $sql;
    }
    // end of Vehicle_infoSel

    // start of saveVehicle_info
    public function saveVehicle_info($datas)
    {
        $id = DB::table('tbl_vehicle_info')->insertGetId([
            'user_id' => isset($datas['user_id'])?$datas['user_id']:'',
            'title' => isset($datas['title'])?$datas['title']:'',
            'manufacturer' => isset($datas['manufacturer'])?$datas['manufacturer']:'',
            'model' => isset($datas['model'])?$datas['model']:'',
            'colour' => isset($datas['colour'])?$datas['colour']:'',
            'vehicle_type_id' => isset($datas['vehicle_type_id'])?$datas['vehicle_type_id']:'',
            'luggage_type_id' => isset($datas['luggage_type_id'])?$datas['luggage_type_id']:'',
            'fuel_type_id' => isset($datas['fuel_type_id'])?$datas['fuel_type_id']:'',
            'body_style_type_id' => isset($datas['body_style_type_id'])?$datas['body_style_type_id']:'',
            'engine_size' => isset($datas['engine_size'])?$datas['engine_size']:'',
            'euro_stat' => isset($datas['euro_stat'])?$datas['euro_stat']:'',
            'vehicle_age' => isset($datas['vehicle_age'])?$datas['vehicle_age']:'',
            'child_seat' => isset($datas['child_seat'])?$datas['child_seat']:'',
            'disable' => isset($datas['disable'])?$datas['disable']:'',
            'date_of_registration' => isset($datas['date_of_registration'])?$datas['date_of_registration']:null,
            'registration_no' => isset($datas['registration_no'])?$datas['registration_no']:'',
            'v5c_issue_date' => isset($datas['v5c_issue_date'])?$datas['v5c_issue_date']:'',
            'year_of_manufacture' => isset($datas['year_of_manufacture'])?$datas['year_of_manufacture']:'',
            'display_order' => isset($datas['display_order'])?$datas['display_order']:'',
            'status' => isset($datas['status'])?$datas['status']:''
        ]);
        if(in_array(Auth::user()->role_id,[1,2,6])){
            DB::table('tbl_vehicle_info')
                ->where('id', $id)
                ->update([
                    'created_by' => $datas['supplier_id'],
                    'updated_by' => $datas['supplier_id']
                ]);
        }else{
            DB::table('tbl_vehicle_info')
            ->where('id', $id)
            ->update([
                'created_by' => Auth::user()->id,
                'updated_by' => Auth::user()->id
            ]);
        }
        return $id;
    }
    // end of saveVehicle_info

    // start of editVehicle_info
    public function editVehicle_info($datas, $id)
    {
        $sql = DB::table('tbl_vehicle_info')
            ->where('id', $id)
            ->update([
                'user_id' => isset($datas['user_id'])?$datas['user_id']:'',
                'title' => isset($datas['title'])?$datas['title']:'',
                'manufacturer' => isset($datas['manufacturer'])?$datas['manufacturer']:'',
                'model' => isset($datas['model'])?$datas['model']:'',
                'colour' => isset($datas['colour'])?$datas['colour']:'',
                'vehicle_type_id' => isset($datas['vehicle_type_id'])?$datas['vehicle_type_id']:'',
                'luggage_type_id' => isset($datas['luggage_type_id'])?$datas['luggage_type_id']:'',
                'fuel_type_id' => isset($datas['fuel_type_id'])?$datas['fuel_type_id']:'',
                'body_style_type_id' => isset($datas['body_style_type_id'])?$datas['body_style_type_id']:'',
                'engine_size' => isset($datas['engine_size'])?$datas['engine_size']:'',
                'euro_stat' => isset($datas['euro_stat'])?$datas['euro_stat']:'',
                'vehicle_age' => isset($datas['vehicle_age'])?$datas['vehicle_age']:'',
                'child_seat' => isset($datas['child_seat'])?$datas['child_seat']:'',
                'disable' => isset($datas['disable'])?$datas['disable']:'',
                'date_of_registration' => isset($datas['date_of_registration'])?$datas['date_of_registration']:null,
                'registration_no' => isset($datas['registration_no'])?$datas['registration_no']:'',
                'v5c_issue_date' => isset($datas['v5c_issue_date'])?$datas['v5c_issue_date']:'',
                'year_of_manufacture' => isset($datas['year_of_manufacture'])?$datas['year_of_manufacture']:'',
                'display_order' => isset($datas['display_order'])?$datas['display_order']:'',
                'status' => isset($datas['status'])?$datas['status']:''
            ]);
            if(in_array(Auth::user()->role_id,[1,2,6])){
                DB::table('tbl_vehicle_info')
                    ->where('id', $id)
                    ->update([
                        'updated_by' => $datas['supplier_id']
                    ]);
            }else{
                DB::table('tbl_vehicle_info')
                ->where('id', $id)
                ->update([
                    'updated_by' => Auth::user()->id
                ]);
            }
        return $sql;
    }// end of editVehicle_info

    // start of updateStatus
    public function updateStatus($id, $status_val)
    {
        DB::table('tbl_vehicle_info')
            ->where('id', $id)
            ->update([
                'status' => $status_val
            ]);
        return $status_val;
    }// end of updateStatus

    // start of vehicle_infoDelete
    public function vehicle_infoDelete($id)
    {
        $sql = DB::table('tbl_vehicle_info')->where('id', $id)->delete();
        return $sql;
    }
    // end of vehicle_infoDelete

    // start of delete_selected
    public function delete_selected($selected_row)
    {
        foreach ($selected_row as $key=>$val){
            DB::table('tbl_vehicle_info')->where('id', $val)->delete();
            $selected_id[] = $val;
        }
        return $selected_id;
    }
    // end of delete_selected

    public function driver_list($created_by)
    {
        $sql = DB::table('users')
            ->where('role_id', 4)
            ->where('created_by', $created_by)
            ->where('status', 1)
            ->orderBy('id', 'asc')
            ->get();
        return $sql;
    }

    public function vehicle_type_list()
    {
        $sql = DB::table('tbl_vehicle_type')
            ->where('status', 1)
            ->orderBy('display_order', 'asc')
            ->get();
        return $sql;
    }

    public function luggage_type_list()
    {
        $sql = DB::table('tbl_luggage_type')
            ->where('status', 1)
            ->orderBy('display_order', 'asc')
            ->get();
        return $sql;
    }

    public function fuel_type_list()
    {
        $sql = DB::table('tbl_fuel_type')
            ->where('status', 1)
            ->orderBy('display_order', 'asc')
            ->get();
        return $sql;
    }

    public function body_style_type_list()
    {
        $sql = DB::table('tbl_body_style_type')
            ->where('status', 1)
            ->orderBy('display_order', 'asc')
            ->get();
        return $sql;
    }
    public function vehicleTypeListing($body_style_type_id)
    {
        $sql = DB::table('tbl_vehicle_type')
            ->where('body_style_type_id', $body_style_type_id)
            ->where('status', 1)
            ->orderBy('display_order', 'asc')
            ->get();
        return $sql;
    }
    public function vehicleListing($vehicle_type_id)
    {
        $sql = DB::table('tbl_vehicle_info')
            ->where('vehicle_type_id', $vehicle_type_id)
            ->where('status', 1)
            ->orderBy('display_order', 'asc')
            ->get();
        return $sql;
    }
    public function vehicleInfoLisBySupplier($supplier_id,$vehicle_type_id)
    {
        $sql = DB::table('tbl_vehicle_info')
            ->where('vehicle_type_id', $vehicle_type_id)
            ->where('created_by', $supplier_id)
            ->where('status', 1)
            ->orderBy('display_order', 'asc')
            ->get();
        return $sql;
    }
    public function vehicleInfoLisByDriver($driver_id)
    {
        $sql = DB::table('tbl_vehicle_info')
            ->where('user_id', $driver_id)
            ->where('status', 1)
            ->orderBy('display_order', 'asc')
            ->get();
        return $sql;
    }
    public function showDriverAvailable($pick_up_date_time,$supplier_id,$driver_id)
    {
        $sql = DB::table('tbl_booking')
            ->where('pick_up_date_time', $pick_up_date_time)
            ->where('supplier_id', $supplier_id)
            ->where('driver_id', $driver_id)
            ->count();
        return $sql;
    }
    public function checkVehicleRegistrationNoExist($pick_up_date_time,$supplier_id,$vehicle_registration_no)
    {
        $sql = DB::table('tbl_booking')
            ->where('pick_up_date_time', $pick_up_date_time)
            ->where('supplier_id', $supplier_id)
            ->where('vehicle_registration_no', $vehicle_registration_no)
            ->count();
        return $sql;
    }
    

}
