<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use DB;
use Auth;
use Carbon;

class Note extends Model
{
    protected $table = 'tbl_note';

    public function noteDateListing($limit)
    {
        $sql = DB::table('tbl_note as n');
        $sql = $sql->select(
            'n.id',
            'n.created_date',
            'n.created_at');
        $sql = $sql->groupBy('created_date');
        $sql = $sql->orderBy('created_date', 'desc');
        $sql = $sql->paginate($limit);
        return $sql;
    }
    // start of noteListing
    public function noteListing($limit,$datas = null)
    {
        $sql = DB::table('tbl_note as n');
        $sql = $sql->leftJoin('users as uc', 'n.created_by', '=', 'uc.id');
        $sql = $sql->leftJoin('users as uu', 'n.updated_by', '=', 'uu.id');

        if (isset($datas['note_date']) && $datas['note_date'] == 'custom') {
            if (isset($datas['note_date_from']) && $datas['note_date_from'] != null && $datas['note_date_from'] != '' && isset($datas['note_date_to']) && $datas['note_date_to'] != null && $datas['note_date_to'] != '') {
                $sql = $sql->whereBetween('n.created_at', [$datas['note_date_from'].' 01:00:00', $datas['note_date_to'].' 23:59:59']);
            }
            elseif (isset($datas['note_date_from']) && $datas['note_date_from'] != null && $datas['note_date_from'] != '' && isset($datas['note_date_to']) && $datas['note_date_to'] == '') {
                $sql = $sql->whereBetween('n.created_at', [$datas['note_date_from'].' 01:00:00', $datas['note_date_from'].' 23:59:59']);
            }
            elseif (isset($datas['note_date_from']) && $datas['note_date_from'] == '' && isset($datas['note_date_to']) && $datas['note_date_to'] != null && $datas['note_date_to'] != '') {
                $sql = $sql->whereBetween('n.created_at', [$datas['note_date_to'].' 01:00:00', $datas['note_date_to'].' 23:59:59']);
            }
            elseif (isset($datas['note_date_from']) && $datas['note_date_from'] == '' && isset($datas['note_date_to']) && $datas['note_date_to'] == '') {
                $sql = $sql->whereBetween('n.created_at', [date('Y-m-d').' 01:00:00', date('Y-m-d').' 23:59:59']);
            }else{
                $sql = $sql->whereBetween('n.created_at', [date('Y-m-d').' 01:00:00', date('Y-m-d').' 23:59:59']);
            }
        }
        elseif(isset($datas['note_date']) && $datas['note_date'] != 'custom' && $datas['note_date'] != '' && $datas['note_date'] != null && $datas['note_date'] == 0) {
            $sql = $sql->whereDate('n.created_at', Carbon::now()->subDays($datas['note_date']));
        }
        elseif(isset($datas['note_date']) && $datas['note_date'] != 'custom' && $datas['note_date'] != '' && $datas['note_date'] != null && $datas['note_date'] == 1) {
            $sql = $sql->whereDate('n.created_at', Carbon::now()->subDays($datas['note_date']));
        }
        elseif(isset($datas['note_date']) && $datas['note_date'] != 'custom' && $datas['note_date'] != '' && $datas['note_date'] != null && $datas['note_date'] == 7) {
            $sql = $sql->whereBetween('n.created_at', [Carbon::now()->subDays($datas['note_date']), Carbon::now()]);
        }
        // elseif(isset($datas['note_date']) && $datas['note_date'] != 'custom' && $datas['note_date'] != '' && $datas['note_date'] != null && $datas['note_date'] == 30) {
        //     $sql = $sql->whereBetween('n.created_at', [Carbon::now()->subDays($datas['note_date']), Carbon::now()]);
        // }
        // elseif(isset($datas['note_date']) && $datas['note_date'] != 'custom' && $datas['note_date'] != '' && $datas['note_date'] != null && $datas['note_date'] == 91) {
        //     $sql = $sql->whereBetween('n.created_at', [Carbon::now()->subDays($datas['note_date']), Carbon::now()]);
        // }
        else{
            // $sql = $sql->whereDate('n.created_at', Carbon::now()->subDays(0));
            $sql = $sql->whereBetween('n.created_at', [Carbon::now()->subDays(7), Carbon::now()]);
            // $sql = $sql->whereDate('n.created_at', Carbon::now());
            // $sql = $sql->whereDate('n.created_at', '>=', Carbon::now()->subDays(-30));
            // $sql = $sql->whereBetween('n.created_at', [Carbon::now(), Carbon::now()->subDays(-30)]);
        }

        // if (in_array(Auth::user()->role_id, [1,2,6])) {

        // } elseif (in_array(Auth::user()->role_id, [3])) {
        //     $sql = $sql->where('n.created_by', Auth::user()->id);
        // } elseif (in_array(Auth::user()->role_id, [4])) {
        //     $sql = $sql->where('n.created_by', Auth::user()->id);
        // } elseif (in_array(Auth::user()->role_id, [5])) {
        //     $sql = $sql->where('n.created_by', Auth::user()->id);
        // } else {
        //     // $sql = $sql->where('n.created_by', Auth::user()->id);
        // }

        $sql = $sql->select(
            'n.id',
            'n.title',
            'n.status',
            'n.display_order',
            'n.created_date',
            'n.created_at',
            'n.created_by',
            'uc.name as add_by',
            'uc.image',
            'n.updated_at',
            'n.updated_by',
            'uu.name as updated_by');
        $sql = $sql->orderBy('id', 'desc');
        $sql = $sql->paginate($limit);
        return $sql;
    }
    // end of noteListing

    // start of noteSel
    public function noteSel($id)
    {
        $sql = DB::table('tbl_note')
            ->where('id', $id)
            ->first();
        return $sql;
    }
    // end of NoteSel

    // start of saveNote
    public function saveNote($datas)
    {
        $sql = DB::table('tbl_note')->insert([
            'title' => isset($datas['title'])?$datas['title']:'',
            'display_order' => isset($datas['display_order'])?$datas['display_order']:'',
            'status' => isset($datas['status'])?$datas['status']:'',
            'created_date' => date('Y-m-d'),
            'created_at' => date('Y-m-d H:i:s'),
            'created_by' => Auth::user()->id,
            'updated_at' => date('Y-m-d H:i:s'),
            'updated_by' => Auth::user()->id
        ]);
        return $sql;
    }
    // end of saveNote

    // start of editNote
    public function editNote($datas, $id)
    {
        $sql = DB::table('tbl_note')
            ->where('id', $id)
            ->update([
                'title' => isset($datas['title'])?$datas['title']:'',
                'display_order' => isset($datas['display_order'])?$datas['display_order']:'',
                'status' => isset($datas['status'])?$datas['status']:'',
                'updated_at' => date('Y-m-d H:i:s'),
                'updated_by' => Auth::user()->id
            ]);
        return $sql;
    }// end of editNote

    // start of updateStatus
    public function updateStatus($id, $status_val)
    {
        DB::table('tbl_note')
            ->where('id', $id)
            ->update([
                'status' => $status_val
            ]);
        return $status_val;
    }// end of updateStatus

    // start of noteDelete
    public function noteDelete($id)
    {
        $sql = DB::table('tbl_note')->where('id', $id)->delete();
        return $sql;
    }
    // end of noteDelete

    // start of delete_selected
    public function delete_selected($selected_row)
    {
        foreach ($selected_row as $key=>$val){
            DB::table('tbl_note')->where('id', $val)->delete();
            $selected_id[] = $val;
        }
        return $selected_id;
    }
    // end of delete_selected

}
