<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Division;
use Validator;

class DivisionController extends Controller
{
    public function index(){
        return view('divisi.index');
    }

    public function divisiAjax (request $request){
        $column = array('name','actions');
        $total  = null;
        $boot   = null;
        $limit  = $request->input('length');
        $start  = $request->input('start');
        $order  = $column[$request->input('order.0.column')];
        $dir  = $request->input('order.0.dir');
        
        $temp  = Division::select('id','name','id as actions');
        $total = $temp->count();
        $totalFiltered = $total;

        if (empty($request->input('search.value'))) {
            $boot  = $temp->offset($start)
              ->orderBy($order,$dir)
              ->limit($limit)
              ->get();
        }else{
            $search = $request->input('search.value');
            $boot   = $temp->whereRaw("( LOWER(name) LIKE '%".$search."%')")
              ->offset($start)
              ->orderBy($order,$dir)
              ->limit($limit)
              ->get();
        }

        $data = array();
        if (!empty($boot)) {
            foreach ($boot as  $row) {
                $obj['name']            = $row->name;
                $obj['actions']            = '<a href="javascript:;" data-id="'.$row->id.'" onclick="editModal(this)" class="btn btn-sm btn-clean btn-icon btn-icon-md" title="Edit">
                                             <i class="la la-edit"></i>
                                          </a>
                                          <a href="'.url('/divisi/destroy/'.$row->id).'" class="btn btn-sm btn-clean btn-icon btn-icon-md" title="Edit">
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
            'name' =>'required',
        ]);

        if($validator->fails()){
            return redirect()->back()->with(['error'=>'Required Field!']);
        }else{
       
            $divisi = new Division;
            $divisi->name = $request->name;
            $divisi->save();
            return redirect()->back()->with(['success'=>'Divisi Success Created !']);
        }
    }

    public function edit($id){
        $divisi = Division::find($id);
        return response()->json($divisi);
    }

    public function update(request $request){
        $validator = Validator::make($request->all(),[
            'name' =>'required',
        ]);
        if($validator->fails()){
            return redirect()->back()->with(['error'=>'Required Field!']);
        }else{
            $id = $request->input('id');
            $divisi = Division::find($id);
            $divisi->name  = $request->name;
            $divisi->save();
            return redirect()->back()->with(['success'=>'Divisi Success Updated !']);
           
        }
    }

    public function destroy($id){
        $divisi = Division::find($id);
        $divisi->delete();
        return redirect()->back()->with(['success'=>'Divisi Success Destroy !']);
    }
}
