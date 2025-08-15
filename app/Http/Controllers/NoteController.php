<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Http\Requests;
use Auth;
use DB;
use File;
use Response;
use App\Libraries\Globallibrary;
use App\Models\Note;
use App\Models\Page_limit;
use Input;
use Image;
use Mandrill;


class NoteController extends Controller
{
    private $note;
    private $page_limit;
    public function __construct()
    {
//        $this->middleware('auth');
        $this->title = "Note";
        $this->note = new Note();
        $this->page_limit = new Page_limit();
        $this->page_limit_default = Globallibrary::pageLimitDefault(1);
        $this->table_name = 'tbl_note';
    }

    ////// START FOR BACKEND SENCTION PART /////////////

    // start of dateList
    public function dateList(Request $request){
        // start of heading title dispaly configuration
        $datas = $request->all();
        $limit = isset($datas['limit'])?$datas['limit']:$this->page_limit_default;
        $data['datas'] = $datas;
        $data['limit'] = $limit;
        $data['title'] = $this->title;
        $data['n'] = "1";
        // end of heading title dispaly configuration
        if(isset(Auth::user()->id)?in_array(Auth::user()->role_id,[1,2,6,7,8]):''){
            $data['dateLists'] = $this->note->noteDateListing($limit);
        }else{
            return redirect(ADMIN.'/error/401');
        }
        
        $data['page_limit'] = $this->page_limit->page_limitListing();
        return view('backend.note.date_list', $data);
    }
    // end of dateList

    // start of index
    public function index(Request $request){
        // start of heading title dispaly configuration
        $datas = $request->all();
        $limit = isset($datas['limit'])?$datas['limit']:$this->page_limit_default;
        $data['datas'] = $datas;
        $data['limit'] = $limit;
        $data['title'] = $this->title;
        $data['n'] = "1";
        // end of heading title dispaly configuration
        if(isset(Auth::user()->id)?in_array(Auth::user()->role_id,[1,2,6,7,8]):''){
            $data['note'] = $this->note->noteListing($limit,$datas);
        }else{
            return redirect(ADMIN.'/error/401');
        }
        
        $data['page_limit'] = $this->page_limit->page_limitListing();
        return view('backend.note.index', $data);
    }
    // end of index

    // start of Form
    public function Form(Request $request,$id=false)
    {
        if(isset(Auth::user()->id)?in_array(Auth::user()->role_id,[1,2,6,7,8]):''){
            // start of heading title dispaly configuration
        if($id==false) {
            $data['max_order_no'] = Globallibrary::maxShortingNo($this->table_name);
            $data['title'] = $this->title . ' - Add';
            $data['btn'] = 'Add';
        }else{
            $data['title'] = $this->title . ' - Update';
            $data['btn'] = 'Update';
            $data['noteSel'] = $this->note->noteSel($id);
            $data['uri_id'] = $id;
        }
        if ($request->isMethod('post')) {
            $datas = $request->all();
            $validator = Validator::make($request->all(), [
                // 'title' => 'required|unique:tbl_note,title,'.$id,
                'title' => 'required',
                'display_order' => 'required',
                'status' => 'required',
            ]);
            if($id==false) {
                if ($validator->fails()) {
                    return redirect(ADMIN.'/note/add')
                        ->withErrors($validator)
                        ->withInput();
                }
                $this->note->saveNote($datas);
                Globallibrary::getFlashSessionMessage('success','','Added "'.$datas['title'].'" successfully');
            }
            else{
                if ($validator->fails()) {
                    return redirect(ADMIN.'/note/edit/'.$id)
                        ->withErrors($validator)
                        ->withInput();
                }
                $this->note->editNote($datas,$id);
                Globallibrary::getFlashSessionMessage('success','','Updated "'.$datas['title'].'" successfully');
            }
            return redirect(ADMIN.'/note?note_date=0');
        }
        }else{
            return redirect(ADMIN.'/error/401');
        }
        
        // end of heading title dispaly configuration
        return view('backend.note.form', $data);
    }
    // end of form

    // start of updateStatus
    public function updateStatus(Request $request)
    {
        return $this->note->updateStatus($request->id, $request->act);
    }
    // end of updateStatus

    // start of delete
    public function delete(Request $request)
    {
        return $this->note->noteDelete($request->id);
    }
    // end of delete

    // start of delete_selected
    public function delete_selected(Request $request)
    {
        $selected_id = $this->note->delete_selected($request->selected_row);
        return \GuzzleHttp\json_encode($selected_id);
    }
    // end of delete_selected

    ////// END FOR BACKEND SENCTION PART /////////////
}
