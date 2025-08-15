<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Support\Facades\Auth;
use App\Libraries\Globallibrary;
use DB;

class Page_limit extends Model
{
    protected $table = 'tbl_page_limit_list';

    // start of page_limitListing
    public function page_limitListing()
    {
        $sql = DB::table('tbl_page_limit_list')
            ->orderBy('limit_no', 'asc')
            ->get();
        return $sql;
    }
    // end of page_limitListing

    // start of page_limitSel
    public function page_limitSel($id)
    {
        $sql = DB::table('tbl_page_limit_list')
            ->where('id', $id)
            ->first();
        return $sql;
    }
    // end of Page_limitSel

    // start of page_limit_first
    public function page_limit_first()
    {
        $sql = DB::table('tbl_page_limit_list')
            ->orderBy('limit_no','asc')
            ->first()->limit_no;
        return $sql;
    }
    // end of page_limit_first
    // start of page_limit_last
    public function page_limit_last()
    {
        $sql = DB::table('tbl_page_limit_list')
            ->orderBy('limit_no','desc')
            ->first()->limit_no;
        return $sql;
    }
    // end of page_limit_last

    // start of savePage_limit
    public function savePage_limit($datas)
    {
        $sql = DB::table('tbl_page_limit_list')->insert([
            'limit_no' => isset($datas['limit_no'])?$datas['limit_no']:''
        ]);
        return $sql;
    }
    // end of savePage_limit

    // start of editPage_limit
    public function editPage_limit($datas, $id, $page_limit_id)
    {
        $sql = DB::table('tbl_page_limit_list')
            ->where('id', $id)
            ->update([
                'limit_no' => isset($datas['limit_no'])?$datas['limit_no']:''
            ]);

        $page_limit_first = self::page_limit_first();
        if($datas['limit_no'] < $page_limit_first){
            $sql = DB::table('tbl_page_limit_default')
                ->where('id', $page_limit_id)
                ->update([
                    'limit_no' => isset($page_limit_first)?$page_limit_first:''
                ]);
        }
        return $sql;
    }// end of editPage_limit

    // start of page_limitDelete
    public function page_limitDelete($id)
    {
        $old_limit_no = self::page_limitSel($id)->limit_no;
//        dd($old_limit_no);
        $sql = DB::table('tbl_page_limit_list')->where('id', $id)->delete();
        $page_limit_first = self::page_limit_first();
        if($old_limit_no < $page_limit_first){
            $sql = DB::table('tbl_page_limit_default')
                ->where('id', 1)
                ->update([
                    'limit_no' => isset($page_limit_first)?$page_limit_first:''
                ]);
        }
        return $sql;
    }
    // end of page_limitDelete



    // start of edit_page_limit_default
    public function edit_page_limit_default($datas,$page_limit_id)
    {
        $sql = DB::table('tbl_page_limit_default')
            ->where('id', $page_limit_id)
            ->update([
                'limit_no' => isset($datas['limit_no'])?$datas['limit_no']:''
            ]);
        return $sql;
    }// end of edit_page_limit_default

    // start of edit_toastr_notification_default
    public function edit_toastr_notification_default($datas,$id)
    {
        $sql = DB::table('tbl_toastr_notification')
            ->where('id', $id)
            ->update([
                'position' => isset($datas['position'])?$datas['position']:''
            ]);
        return $sql;
    }// end of edit_toastr_notification_default
}
