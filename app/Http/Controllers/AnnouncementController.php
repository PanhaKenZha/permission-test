<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Validator;
use DB;
use App\Announcement;

class AnnouncementController extends Controller
{
    public function index(){
        return view('announcement.index');
    }


    public function announcementajax (request $request){
        $column = array('pengumuman', 'divisi_id','actions');
        $total  = null;
        $boot   = null;
        $limit  = $request->input('length');
        $start  = $request->input('start');
        $order  = $column[$request->input('order.0.column')];
        $dir  = $request->input('order.0.dir');
        
        $temp  = Announcement::select('id','pengumuman','divisi_id','id as actions');
        $total = $temp->count();
        $totalFiltered = $total;

        if (empty($request->input('search.value'))) {
            $boot  = $temp->offset($start)
              ->orderBy($order,$dir)
              ->limit($limit)
              ->get();
        }else{
            $search = $request->input('search.value');
            $boot   = $temp->whereRaw("( LOWER(pengumuman) LIKE '%".$search."%')")
              ->offset($start)
              ->orderBy($order,$dir)
              ->limit($limit)
              ->get();
        }

        $data = array();
        if (!empty($boot)) {
            foreach ($boot as  $row) {
                $array = array_map('intval',explode(',',$row->divisi_id));
                $divisi = DB::table('divisi')->whereIn('id',$array)->get();
                $divisiname = array();
                if(isset($divisi)){
                    
                    foreach($divisi as $die){
                       $divisiname[] = [
                            $die->name
                       ];
                    }
                  
                }else{
                    $divisiname = "-";
                }
                
                $obj['divisi']          = $divisiname;
                $obj['pengumuman']            = $row->pengumuman;
                $obj['actions']            = '<a href="'.url('/announcement/edit/'.$row->id).'"  class="btn btn-sm btn-clean btn-icon btn-icon-md" title="Edit">
                                             <i class="la la-edit"></i>
                                          </a>
                                          <a href="'.url('/announcement/destroy/'.$row->id).'" class="btn btn-sm btn-clean btn-icon btn-icon-md" title="Edit">
                                             <i class="la flaticon-delete"></i>
                                           </a>';
                $data[] = $obj;
            }
        }
        $json_data = array(
            "draw" => intval($request->input('draw')),
            "recordsTottal" => intval($total),
            "recordsFiltered" => intval($totalFiltered),
            "data" => $data
        );
        echo json_encode($json_data);
    }

    public function store(request $request){
        $validator = Validator::make($request->all(),[
            'pengumuman' =>'required',
            'divisi_id' => 'required|array|min:1',
        ]);

        if($validator->fails()){
            return redirect()->back()->with(['error'=>'Required Field!']);
        }else{
       
            $announcement = new Announcement;
            $announcement->divisi_id = implode(',',$request->divisi_id);
            $announcement->pengumuman = $request->pengumuman;
            $announcement->save();
            return redirect()->back()->with(['success'=>'Announcement Success Created !']);
        }
    }

    public function edit($id){
        $announcement = Announcement::find($id);
        return view('announcement.edit-new',compact('announcement'));
    }

    public function update(request $request){
        $validator = Validator::make($request->all(),[
            'pengumuman' =>'required',
            'divisi_id' => 'required|array|min:1',
        ]);
        if($validator->fails()){
            return redirect()->back()->with(['error'=>'Required Field!']);
        }else{
            $id = $request->input('id');
            $announcement = Announcement::find($id);
            $announcement->divisi_id = implode(',',$request->divisi_id);
            $announcement->pengumuman  = $request->pengumuman;
            $announcement->save();
            return redirect()->route('announcement')->with(['success'=>'Announcement Success Updated !']);
           
        }
    }

    public function destroy($id){
        $announcement = Announcement::find($id);
        $announcement->delete();
        return redirect()->back()->with(['success'=>'Announcement Success Destroy !']);
    }
}
