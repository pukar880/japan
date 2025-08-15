<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Support\Facades\Auth;
use App\Libraries\Globallibrary;
use DB;

class Currency extends Model
{
    protected $table = 'tbl_currency';

    // start of currencyListing
    public function currencyListing($limit)
    {
        $sql = DB::table('tbl_currency')
            ->orderBy('id', 'asc')
            ->paginate($limit);
        return $sql;
    }
    // end of currencyListing

    // start of currencySel
    public function currencySel($id)
    {
        $sql = DB::table('tbl_currency')
            ->where('id', $id)
            ->first();
        return $sql;
    }
    // end of CurrencySel

    // start of currencySymbolSel
    public function currencySymbolSel($symbol)
    {
        $sql = DB::table('tbl_currency')
            ->where('symbol', $symbol)
            ->first();
        return $sql;
    }
    // end of currencySymbolSel

    // start of saveCurrency
    public function saveCurrency($datas)
    {
        $slug = Globallibrary::make_slug($datas['title']);
        $sql = DB::table('tbl_currency')->insert([
            'title' => isset($datas['title'])?$datas['title']:'',
            'slug' => isset($datas['title'])?$slug:'',
            'symbol' => isset($datas['symbol'])?$datas['symbol']:'',
            'display_order' => isset($datas['display_order'])?$datas['display_order']:'',
            'status' => isset($datas['status'])?$datas['status']:''
        ]);
        return $sql;
    }
    // end of saveCurrency

    // start of editCurrency
    public function editCurrency($datas, $id)
    {
        $slug = Globallibrary::make_slug($datas['title']);
        $sql = DB::table('tbl_currency')
            ->where('id', $id)
            ->update([
                'title' => isset($datas['title'])?$datas['title']:'',
                'slug' => isset($datas['title'])?$slug:'',
                'symbol' => isset($datas['symbol'])?$datas['symbol']:'',
                'display_order' => isset($datas['display_order'])?$datas['display_order']:'',
                'status' => isset($datas['status'])?$datas['status']:''
            ]);
        return $sql;
    }// end of editCurrency

    // start of updateStatus
    public function updateStatus_old($id, $status_val)
    {
        DB::table('tbl_currency')
            ->where('id', $id)
            ->update([
                'status' => $status_val
            ]);
        return $status_val;
    }// end of updateStatus

    // start of updateStatus
    public function updateStatus($id, $status_val)
    {
        DB::table('tbl_currency')
            ->where('id', $id)
            ->update([
                'status' => $status_val
            ]);
        return $status_val;
    }// end of updateStatus

    // start of updateDefaultStatus
    public function updateDefaultStatus($id, $status_val)
    {
        DB::table('tbl_currency')
            ->where('id', $id)
            ->update([
                'default_status' => $status_val
            ]);
        DB::table('tbl_currency')
            ->where('id','!=',$id)
            ->update([
                'default_status' => 0
            ]);
        $inactive = DB::table('tbl_currency')
            ->where('id','!=',$id)
            ->pluck('id')->all();
//        dd($inactive);
        return array('id'=>$id,'default_status'=>$status_val,'inactive'=>$inactive);
    }// end of updateStatus

    // start of currencyDelete
    public function currencyDelete($id)
    {
        $sql = DB::table('tbl_currency')->where('id', $id)->delete();
        return $sql;
    }
    // end of currencyDelete

    // start of delete_selected
    public function delete_selected($selected_row)
    {
        foreach ($selected_row as $key=>$val){
            DB::table('tbl_currency')->where('id', $val)->delete();
            $selected_id[] = $val;
        }
        return $selected_id;
    }
    // end of delete_selected


    public function getCurrencyInfo()
    {
        return DB::table('tbl_currency')->where('default_status', 1)->first();
    }

}
