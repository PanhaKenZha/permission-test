<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\PermissionType;
use Validator;
use DB;
class PermissionTypeController extends Controller
{

    public function index(){
        return view('permission-type.index');
    }


    public function permissionjax(request $request){
        $column = array('permission_type','time','divisi','actions');
        $total  = null;
        $boot   = null;
        $limit  = $request->input('length');
        $start  = $request->input('start');
        $order  = $column[$request->input('order.0.column')];
        $dir  = $request->input('order.0.dir');
        
        $temp  = PermissionType::select('id','permission_type','time','point','divisi_id','id as actions');
        $total = $temp->count();
        $totalFiltered = $total;

        if (empty($request->input('search.value'))) {
            $boot  = $temp->offset($start)
              ->orderBy($order,$dir)
              ->limit($limit)
              ->get();
        }else{
            $search = $request->input('search.value');
            $boot   = $temp->whereRaw("( LOWER(permission_type) LIKE '%".$search."%' OR LOWER(time) LIKE '%".$search."%')")
              ->offset($start)
              ->orderBy($order,$dir)
              ->limit($limit)
              ->get();
        }

        $data = array();
        if (!empty($boot)) {
            foreach ($boot as $key => $row) {
                $point = "";
                if($row->point != null){
                    $point = $row->point;
                }else{
                    $point =0;
                }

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

                $obj['permission_type'] = $row->permission_type;
                $obj['time']            = $row->time;
                $obj['divisi']          = $divisiname;
                $obj['point']           = $point;
                $obj['actions']            = '<a href="'.url('/permission-type/edit/'.$row->id).'"   class="btn btn-sm btn-clean btn-icon btn-icon-md" title="Edit">
                                             <i class="la la-edit"></i>
                                          </a>
                                          <a href="'.url('/permission-type/destroy/'.$row->id).'" class="btn btn-sm btn-clean btn-icon btn-icon-md" title="Delete">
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
            'permission_type' => 'required|string|max:255',
            'time' => 'required|integer|min:1',
            'point' => 'nullable|integer|min:0',
            'divisi_id' => 'required|array|min:1',
            'divisi_id.*' => 'distinct'
        ]);

        if($validator->fails()){
            return redirect()->back()->with(['error'=>'fiel required']);
        }else{
       
            $divisionIds = array_values(array_unique(array_filter($request->divisi_id)));

            DB::transaction(function () use ($divisionIds, $request) {
                foreach ($divisionIds as $divisionId) {
                    $permissionType = new PermissionType;
                    $permissionType->permission_type = $request->permission_type;
                    $permissionType->time = $request->time;
                    $permissionType->divisi_id = $divisionId;
                    $permissionType->point = (int) $request->input('point', 0);
                    $permissionType->save();
                }
            });

            return redirect()->back()->with(['success' => 'Permission Type Success Created !']);
        }
    }


    public function edit($id){
        $permissionType = PermissionType::find($id);
        // return response()->json($PermissionType);
        return view('permission-type.edit-new',compact('permissionType'));
    }

    public function update(request $request){
        $validator = Validator::make($request->all(),[
            'permission_type' => 'required|string|max:255',
            'time' => 'required|integer|min:1',
            'point' => 'nullable|integer|min:0',
            'divisi_id' => 'required|integer|exists:divisi,id',
        ]);

        if($validator->fails()){
            return redirect()->back()->with(['error'=>'fiel required']);
        }else{
            $id = $request->input('id');
            $divisionId = (int) $request->input('divisi_id');

            $permissionType = PermissionType::find($id);

            if (!$permissionType) {
                return redirect()->back()->with(['error' => 'Permission Type not found.']);
            }

            $duplicate = PermissionType::where('permission_type', $request->permission_type)
                ->where('divisi_id', $divisionId)
                ->where('id', '!=', $id)
                ->exists();

            if ($duplicate) {
                return redirect()->back()->with(['error' => 'Division already exists for this permission type.']);
            }

            $permissionType->permission_type = $request->permission_type;
            $permissionType->time = $request->time;
            $permissionType->point = (int) $request->input('point', 0);
            $permissionType->divisi_id = $divisionId;
            $permissionType->save();
            return redirect()->back()->with(['success' => 'Permission Type Success Updated !']);
        }
    }


    public function destroy($id){
        $PermissionType = PermissionType::find($id);
        if (!$PermissionType) {
            return redirect()->back()->with(['error' => 'Permission Type not found.']);
        }
        $PermissionType->delete();
        return redirect()->back()->with(['success'=>'Permission Type Success Destroy !']);
    }


}
