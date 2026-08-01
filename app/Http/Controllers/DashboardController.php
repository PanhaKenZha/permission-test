<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\RequestPermission;
use App\PermissionType;
use App\Events\IjinEmployeeEvent;
use App\Events\EmployeeEvent;
use App\Announcement;
use Auth;
use App\Notification;
use DB;
class DashboardController extends Controller
{
    public function index()
    {
        $array = array_map('intval',explode(',',Auth::user()->divisi_id));
        $announ = Announcement::forDivisions($array)->latest('id')->first();
        return view('dashboard.index', compact('announ'));
    }

    public function requestPermissionAjax(request $request){
        $column = array('employee_name','divisi','permission_type','time','status','time_permission','time_limit','time_result','status_permission','actions');
        $total  = null;
        $boot   = null;
        $limit  = $request->input('length');
        $start  = $request->input('start');
        $order  = $column[$request->input('order.0.column')];
        $dir  = $request->input('order.0.dir');
        
        if(Auth::user()->role !='head'){
            $array = array_map('intval',explode(',',Auth::user()->divisi_id));
            $temp  = RequestPermission::join('employees','request_permissions.employee_id','=','employees.id')
                ->join('permission_types','request_permissions.permission_type_id','=','permission_types.id')
                ->select('request_permissions.divisi_id','request_permissions.id','employees.name as employee_name','permission_types.permission_type','request_permissions.cek_employee','permission_types.time','request_permissions.time_permission','request_permissions.status','request_permissions.time_result','request_permissions.status_permission','request_permissions.id as actions')
                ->whereIN('request_permissions.divisi_id',$array)
                ->where('request_permissions.created_today',date('Y-m-d'))
                ->orderBy('request_permissions.created_at','DESC');
        }else{
            $array = array_map('intval',explode(',',Auth::user()->divisi_id));
            $temp  = RequestPermission::join('employees','request_permissions.employee_id','=','employees.id')
                ->join('permission_types','request_permissions.permission_type_id','=','permission_types.id')
                ->select('request_permissions.divisi_id','request_permissions.id','employees.name as employee_name','permission_types.permission_type','request_permissions.cek_employee','permission_types.time','request_permissions.time_permission','request_permissions.status','request_permissions.time_result','request_permissions.status_permission','request_permissions.id as actions')
                ->whereIN('request_permissions.divisi_id',$array)
                ->where('request_permissions.created_today',date('Y-m-d'))
                ->orderBy('request_permissions.created_at','DESC');
        }
  
        $total = $temp->count();
        $totalFiltered = $total;

        if (empty($request->input('search.value'))) {
            $boot  = $temp->offset($start)
              ->orderBy($order,$dir)
              ->limit($limit)
              ->get();
        }else{
            $search = $request->input('search.value');
            $boot   = $temp->whereRaw("( LOWER(employees.name) LIKE '%".$search."%' OR LOWER(permission_types.permission_type) LIKE '%".$search."%' OR LOWER(permission_types.time) LIKE '%".$search."%' OR LOWER(request_permissions.status) LIKE '%".$search."%')")
              ->offset($start)
              ->orderBy($order,$dir)
              ->limit($limit)
              ->get();
        }

        $data = array();
        if (!empty($boot)) {
            foreach ($boot as $key => $row) {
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

               $actions="";
                if($row->status == 'Request'){
                    $actions = '<a href="javascript:;" data-id="'.$row->id.'" onclick="diapproved(this)" class="btn btn-success btn-icon" title="Edit">
                                    <i class="fa fa-check"></i>
                                </a>
                                <a href="javascript:;" data-id="'.$row->id.'" onclick="declined(this)" class="btn btn-danger btn-icon" title="Edit">
                                    <i class="flaticon-close"></i>
                                </a>';

                    $ckb = '<input type="checkbox" class="delete_check" id="delcheck_'.$row->id.'"  value="'.$row->id.'">';

                }elseif($row->status == 'approve' && $row->cek_employee == 1){
                    $actions ='<span class="kt-badge  kt-badge--primary kt-badge--inline kt-badge--pill">Konfirmasi</span>';
                    $ckb = '-';
                }else{
                    $actions = '-';
                    $ckb = '-';

                }
                $time_permission = "";
                $datelimit='';
                if($row->time_permission != null){
                    $time_permission = $row->time_permission;
                    $datelimit = date('Y-m-d H:i:s', strtotime('+'.$row->time.' MINUTES', strtotime($row->time_permission))); 
                }else{
                    $time_permission = '-';
                    $datelimit = '-'; 
                }

                $status = "";
                if($row->status == 'approve'){
                    $status =  '<span class="kt-badge  kt-badge--success kt-badge--inline kt-badge--pill">'.$row->status.'</span>';
                }else if($row->status =='decline'){
                    $status =  '<span class="kt-badge  kt-badge--danger kt-badge--inline kt-badge--pill">'.$row->status.'</span>';
                }else if($row->status =='Request'){
                    $status =  '<span class="kt-badge  kt-badge--warning kt-badge--inline kt-badge--pill">'.$row->status.'</span>';
                }

                $time_permission = "";
                $datelimit='';
                if($row->time_permission != null){
                    $time_permission = $row->time_permission;
                    $datelimit = date('Y-m-d H:i:s', strtotime('+'.$row->time.' MINUTES', strtotime($row->time_permission))); 
                }else{
                    $time_permission = '-';
                    $datelimit = '-'; 
                }

                $timeresult = '';
                if($row->time_result != null){
                    $timeresult = date('Y-m-d H:i:s',strtotime($row->time_result));
                }else{
                    $timeresult = '-'; 
                }

                $status_permission = '';
                if($row->status_permission =='Over Time'){
                    $status_permission = '<span class="kt-badge  kt-badge--danger kt-badge--inline kt-badge--pill">'.$row->status_permission.'</span>';
                }else if($row->status_permission =='On Time'){
                    $status_permission = '<span class="kt-badge  kt-badge--success kt-badge--inline kt-badge--pill">'.$row->status_permission.'</span>';
                }else{
                    $status_permission = '<span class="kt-badge  kt-badge--dark kt-badge--inline kt-badge--pill">None</span>';
                }
                
                $obj['cb']               = $ckb;
                $obj['employee_name']    = $row->employee_name;
                $obj['divisi']           = $divisiname;
                $obj['permission_type']  = $row->permission_type;
                $obj['time_permission']  = $time_permission;
                $obj['time_limit']       = $datelimit;
                $obj['status']           = $status;
                $obj['time']             = $row->time." Menit ";
                $obj['time_limit']       = $datelimit;
                $obj['time_result']      = $timeresult;
                $obj['status_permission']= $status_permission;
                $obj['actions']          = $actions;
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

    public function approve($id){
        $permission =  RequestPermission::find($id);
        $permission->time_permission = date('Y-m-d H:i:s');
        $permission->status = "approve";
        $permission->cek_employee = 1;
        $permission->head_employee_id = Auth::user()->id;
        $permission->save();
        $permissionType = PermissionType::select('point','permission_type','time')->where('id',$permission->permission_type_id)->first(); 
        event(new IjinEmployeeEvent($name="izin", $description=Auth::user()->name." Menyetujui Pengajuan Izin ".$permissionType->permission_type." Anda", $read_at = 2, $employee_id = $permission->employee_id, $divisi_ida = $permission->divisi_id,  $created_todaya = date('Y-m-d')));
        event(new EmployeeEvent());
        
    }
    
    public function decline($id){
        $permission =  RequestPermission::find($id);
        $permission->time_permission = NUll;
        $permission->status = "decline";
        $permission->cek_employee = 1;
        $permission->time_current = 0;
        $permission->cek_employee = 1;
        $permission->head_employee_id = Auth::user()->id;
        $permission->save();
        
        $permissionType = PermissionType::select('point','permission_type','time')->where('id',$permission->permission_type_id)->first(); 
        event(new IjinEmployeeEvent($name="izin", $description=Auth::user()->name." Menolak Pengajuan Izin ".$permissionType->permission_type." Anda ", $read_at = 2, $employee_id = $permission->employee_id, $divisi_ida = $permission->divisi_id,  $created_todaya = date('Y-m-d')));
        event(new EmployeeEvent());
        
    }

    public function countrecord(){
        $newrecord = DB::table('request_permissions')->where('created_times','!=',Null)->count();
        return response()->json($newrecord);
    }

    public function updatecount(){
        $updatecount = DB::table('request_permissions')->update(['created_times'=>NULL]);
        return response()->json($updatecount);
    }

    public function selectedDecline(request $request){
        $adm = Auth::user()->id;
        $idd = $request->deleteids_arr;
        $permission = RequestPermission::whereIn('id',$idd)->update([
            'time_permission'=> null,
            'status'=>"decline",
            'cek_employee'=>1,
            'time_current'=>0,
            'head_employee_id'=>$adm,
        ]);
        
        
        $permission1 = RequestPermission::whereIn('id',$idd)->get();
        foreach($permission1 as $row)
        {
            $permissionType = PermissionType::select('point','permission_type','time')->where('id',$row->permission_type_id)->first(); 
            event(new IjinEmployeeEvent($name="izin", $description=Auth::user()->name." Menolak Pengajuan Izin ".$permissionType->permission_type." Anda", $read_at = 2, $employee_id = $row->employee_id, $divisi_ida = $row->divisi_id,  $created_todaya = date('Y-m-d')));
            event(new EmployeeEvent());
        }
        
    }

    public function selectedApprove(request $request){
        $adm = Auth::user()->id;
        $idd = $request->deleteids_arr;
        $permission = RequestPermission::whereIn('id',$idd)->update([
            'time_permission'=> date('Y-m-d H:i:s'),
            'status'=>"approve",
            'cek_employee'=>1,
            'head_employee_id'=>$adm,
        ]);
        
        
        $permission1 = RequestPermission::whereIn('id',$idd)->get();
        foreach($permission1 as $row)
        {
            $permissionType = PermissionType::select('point','permission_type','time')->where('id',$row->permission_type_id)->first(); 
            event(new IjinEmployeeEvent($name="izin", $description=Auth::user()->name." Menyetujui Pengajuan Izin ".$permissionType->permission_type." Anda", $read_at = 2, $employee_id = $row->employee_id, $divisi_ida = $row->divisi_id,  $created_todaya = date('Y-m-d')));
            event(new EmployeeEvent());
        }
        
    }
}
