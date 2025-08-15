<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use DB;
use Auth;
class Seo extends Model{
    protected $table = 'tbl_seo';
    // start of seoSel
    public function seoSel($id)
    {
        $sql = DB::table('tbl_seo')
            ->where('id', $id)
            ->first();
        return $sql;
    }
    // end of seoSel

    // start of editSeo
    public function editSeo($datas, $seo_id)
    {
        $sql = DB::table('tbl_seo')
            ->where('id', $seo_id)
            ->update([
                'meta_title' => isset($datas['meta_title'])?$datas['meta_title']:$datas['title'],
                'meta_description' => isset($datas['meta_description'])?$datas['meta_description']:$datas['description'],
                'seo_image' => isset($datas['seo_image'])?$datas['seo_image']:''
            ]);
        return $sql;
    }
    // end of editSeo
}
