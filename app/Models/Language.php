<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Support\Facades\Auth;
use App\Libraries\Globallibrary;
use DB;

class Language extends Model
{
    protected $table = 'tbl_language';

    // start of languageListing
    public function languageListing($limit)
    {
        $sql = DB::table('tbl_language')
            ->orderBy('id', 'asc')
            ->paginate($limit);
        return $sql;
    }
    // end of languageListing

    // start of languageSel
    public function languageSel($id)
    {
        $sql = DB::table('tbl_language')
            ->where('id', $id)
            ->first();
        return $sql;
    }
    // end of LanguageSel

    // start of saveLanguage
    public function saveLanguage($datas)
    {
        $slug = Globallibrary::make_slug($datas['title']);
        $sql = DB::table('tbl_language')->insertGetId([
            'title' => isset($datas['title'])?$datas['title']:'',
            'slug' => isset($datas['title'])?$slug:'',
            'image' => isset($datas['image'])?$datas['image']:'',
            'display_order' => isset($datas['display_order'])?$datas['display_order']:'',
            'status' => isset($datas['status'])?$datas['status']:''
        ]);
        return $sql;
    }
    // end of saveLanguage

    // start of editLanguage
    public function editLanguage($datas, $id)
    {
        $slug = Globallibrary::make_slug($datas['title']);
        $sql = DB::table('tbl_language')
            ->where('id', $id)
            ->update([
                'title' => isset($datas['title'])?$datas['title']:'',
                'slug' => isset($datas['title'])?$slug:'',
                'image' => isset($datas['image'])?$datas['image']:'',
                'display_order' => isset($datas['display_order'])?$datas['display_order']:'',
                'status' => isset($datas['status'])?$datas['status']:''
            ]);
        return $sql;
    }// end of editLanguage

    // start of updateStatus
    public function updateStatus($id, $status_val)
    {
        DB::table('tbl_language')
            ->where('id', $id)
            ->update([
                'status' => $status_val
            ]);
        return $status_val;
    }// end of updateStatus



    // start of updateDefaultStatus
    public function updateDefaultStatus($id, $status_val)
    {
        if(isset($status_val) && $status_val == 1){
            $status = 1;
            DB::table('tbl_language')
                ->where('id', $id)
                ->update([
                    'status' => $status,
                    'default_status' => $status_val
                ]);
            DB::table('tbl_language')
                ->where('id','!=',$id)
                ->update([
                    'default_status' => 0
                ]);
        }else{
            DB::table('tbl_language')
                ->where('id', $id)
                ->update([
                    'default_status' => $status_val
                ]);
            DB::table('tbl_language')
                ->where('id','!=',$id)
                ->update([
                    'default_status' => $status_val
                ]);
        }

        $active_status = DB::table('tbl_language')
//            ->where('id','!=',$id)
            ->pluck('status','id')->all();
//        dd($active_status);
        $inactive = DB::table('tbl_language')
            ->where('id','!=',$id)
            ->pluck('id')->all();
//        dd($inactive);
        return array('id'=>$id,'default_status'=>$status_val,'inactive'=>$inactive,'status'=>$active_status);
    }// end of updateStatus

    // start of languageDelete
    public function languageDelete($id)
    {
        $file = DB::table('tbl_language')->where('id', $id)->value('image');
        try {
            unlink($file);
        } catch (\ErrorException $e) {
        }
        $sql = DB::table('tbl_product_language')->where('language_id', $id)->delete();
        $sql = DB::table('tbl_language')->where('id', $id)->delete();
        return $sql;
    }
    // end of languageDelete

    // start of delete_selected
    public function delete_selected($selected_row)
    {
        foreach ($selected_row as $key=>$val){
            $file = DB::table('tbl_language')->where('id', $val)->value('image');
            try {
                unlink($file);
            } catch (\ErrorException $e) {
            }
            DB::table('tbl_product_language')->where('language_id', $val)->delete();
            DB::table('tbl_language')->where('id', $val)->delete();
            $selected_id[] = $val;
        }
        return $selected_id;
    }
    // end of delete_selected

    public function getLanguageInfo()
    {
        return DB::table('tbl_language')->where('default_status', 1)->first();
    }

}
