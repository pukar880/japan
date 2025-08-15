<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Libraries\Globallibrary;
use DB;
use Auth;
class Cms extends Model
{
    protected $table = 'tbl_cms';

    // start of cmsListing
    public function cmsListing($limit)
    {
        $sql = DB::table('tbl_cms')
            ->orderBy('id', 'asc')
            ->paginate($limit);
        return $sql;
    }
    // end of cmsListing

    // start of cmsSel
    public function cmsSel($id)
    {
        $sql = DB::table('tbl_cms')
            ->where('id', $id)
            ->first();
        return $sql;
    }
    // end of cmsSel



    // start of saveCms
    public function saveCms($datas)
    {
        $slug = Globallibrary::make_slug($datas['title']);
//            $pagedesc = mysqli_real_escape_string(stripslashes(trim($datas['description'])));
        $sql = DB::table('tbl_cms')->insert([
            'title' => isset($datas['title'])?$datas['title']:'',
            'slug' => isset($datas['title'])?$slug:'',
            'description' => isset($datas['description'])?$datas['description']:'',
            'meta_title' => isset($datas['meta_title'])?$datas['meta_title']:$datas['title'],
            'meta_description' => isset($datas['meta_description'])?$datas['meta_description']:$datas['description'],
            'seo_image' => isset($datas['seo_image'])?$datas['seo_image']:$datas['image'],
            'created_date' => date('Y-m-d'),
            'status' => 1,
            'created_by' => Auth::user()->id
        ]);
        return $sql;
    }
    // end of saveCms

    // start of editCms
    public function editCms($datas, $cms_id)
    {
        $slug = Globallibrary::make_slug($datas['title']);
//            $pagedesc = stripslashes(trim($datas['description']));
        $sql = DB::table('tbl_cms')
            ->where('id', $cms_id)
            ->update([
                'title' => isset($datas['title'])?$datas['title']:'',
                'slug' => isset($datas['title'])?$slug:'',
                'description' => isset($datas['description'])?$datas['description']:'',
                'meta_title' => isset($datas['meta_title'])?$datas['meta_title']:$datas['title'],
                'meta_description' => isset($datas['meta_description'])?$datas['meta_description']:$datas['description'],
                'seo_image' => isset($datas['seo_image'])?$datas['seo_image']:$datas['image'],
                'updated_date' => date('Y-m-d'),
                'updated_by' => Auth::user()->id
            ]);
        return $sql;
    }// end of editCms

    // start of deleteCms
    public function deleteCms($id)
    {
        $sql = DB::table('tbl_cms')
            ->where('id', $id)
            ->delete();
        return $sql;
    }
    // end of deleteCms

    // start of updateStatus
    public function updateStatus($id, $status_val)
    {
        DB::table('tbl_cms')
            ->where('id', $id)
            ->update([
                'status' => $status_val
            ]);
        return $status_val;
    }// end of updateStatus




    // start of saveContact
    public function saveContact($datas)
    {
        $sql = DB::table('tbl_contact')->insert([
            'fullname' => isset($datas['fullname'])?$datas['fullname']:'',
            'phone' => isset($datas['phone'])?$datas['phone']:'',
            'mobile' => isset($datas['mobile'])?$datas['mobile']:'',
            'email' => isset($datas['email'])?$datas['email']:'',
            'country' => isset($datas['country'])?$datas['country']:'',
            'subject' => isset($datas['subject'])?$datas['subject']:'',
            'message' => isset($datas['message'])?$datas['message']:'',
            'status' => 0,
            'created_date' => date('Y-m-d')
        ]);
        return $sql;
    }
    // end of saveContact
}
