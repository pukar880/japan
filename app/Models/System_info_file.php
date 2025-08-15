<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Support\Facades\Auth;
use App\Libraries\Globallibrary;
use DB;

class System_info_file extends Model
{
    protected $table = 'system_info_file';

    // start of system_info_fileListing
    public function system_info_fileListing($limit)
    {
        $sql = DB::table('system_info_file')
            ->orderBy('id', 'asc')
            ->paginate($limit);
        return $sql;
    }
    // end of system_info_fileListing

    // start of system_info_fileSel
    public function system_info_fileSel($id)
    {
        $sql = DB::table('system_info_file')
            ->where('id', $id)
            ->first();
        return $sql;
    }
    // end of System_info_fileSel

    // start of saveSystem_info_file
    public function saveSystem_info_file($datas)
    {
        $sql = DB::table('system_info_file')->insert([
//            'config_name' => isset($datas['config_name'])?$datas['config_name']:'',
            'features_image' => isset($datas['features_image'])?$datas['features_image']:'',
            'config_caption' => isset($datas['config_caption'])?$datas['config_caption']:'',
            'width' => isset($datas['width'])?$datas['width']:'',
            'height' => isset($datas['height'])?$datas['height']:'',
            'status' => isset($datas['status'])?$datas['status']:''
        ]);
        return $sql;
    }
    // end of saveSystem_info_file

    // start of editSystem_info_file
    public function editSystem_info_file($datas, $id)
    {
        $sql = DB::table('system_info_file')
            ->where('id', $id)
            ->update([
//                'config_name' => isset($datas['config_name'])?$datas['config_name']:'',
                'features_image' => isset($datas['features_image'])?$datas['features_image']:'',
                'config_caption' => isset($datas['config_caption'])?$datas['config_caption']:'',
                'width' => isset($datas['width'])?$datas['width']:'',
                'height' => isset($datas['height'])?$datas['height']:'',
                'status' => isset($datas['status'])?$datas['status']:''
            ]);
        return $sql;
    }// end of editSystem_info_file

    // start of updateStatus
    public function updateStatus($id, $status_val)
    {
        DB::table('system_info_file')
            ->where('id', $id)
            ->update([
                'status' => $status_val
            ]);
        return $status_val;
    }// end of updateStatus

    // start of system_info_fileDelete
    public function system_info_fileDelete($id)
    {
        $file = DB::table('system_info_file')->where('id', $id)->value('features_image');
        try {
            unlink($file);
        } catch (\ErrorException $e) {
        }
        $sql = DB::table('system_info_file')->where('id', $id)->delete();
        return $sql;
    }
    // end of system_info_fileDelete

    // start of delete_selected
    public function delete_selected($selected_row)
    {
        foreach ($selected_row as $key=>$val){
            $file = DB::table('system_info_file')->where('id', $val)->value('features_image');
            try {
                unlink($file);
            } catch (\ErrorException $e) {
            }
            DB::table('system_info_file')->where('id', $val)->delete();
            $selected_id[] = $val;
        }
        return $selected_id;
    }
    // end of delete_selected

}
