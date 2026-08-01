<?php

namespace App\Http\Controllers\employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\PermissionType;
use App\RequestPermission;
use App\Employee;
use App\Events\IjinEvent;
use App\Events\DashboardEvent;
use App\Announcement;
use Auth;
use DB;
use App\Events\EmployeeEvent;


class DashboardController extends Controller
{
    public function index(){
        $currentEmployee = Auth::guard('karyawan')->user();
        $array = array_map('intval',explode(',',$currentEmployee->divisi_id));
        $announ = Announcement::forDivisions($array)->latest('id')->first();
        $permissionType = PermissionType::whereIn('divisi_id',$array)->get();
        $employeeQuery = RequestPermission::where('employee_id',$currentEmployee->id);
        $timer = (clone $employeeQuery)->where('created_today',date('Y-m-d'))->where('cek_employee',0)->max('time_current');
        $employee = (clone $employeeQuery)->where('created_today',date('Y-m-d'))->where('cek_employee',0)->latest()->first();
        $monthlyTotal = (clone $employeeQuery)->whereYear('created_at', now()->year)->whereMonth('created_at', now()->month)->count();
        $approvedTotal = (clone $employeeQuery)->where('status', 'approve')->count();
        $pendingTotal = (clone $employeeQuery)->where('status', 'Request')->count();
        $history = (clone $employeeQuery)
            ->join('permission_types', 'request_permissions.permission_type_id', '=', 'permission_types.id')
            ->select('request_permissions.*', 'permission_types.permission_type', 'permission_types.time')
            ->latest('request_permissions.created_at')->limit(5)->get();
        return view('side-employee.dashboard.index',compact(
            'permissionType','timer','employee','announ','monthlyTotal','approvedTotal','pendingTotal','history'
        ));
    }

    /*public function runTimer(){
        $timer = RequestPermission::select('id','time_current','status','cek_employee')->where('employee_id',Auth::guard('karyawan')->user()->id)->where('created_today',date('Y-m-d'))->where('cek_employee',1)->latest()->first();
        return response()->json($timer);
    }*/

    public function runTimer(){
        $timer = RequestPermission::select('id','time_current','status','cek_employee')->where('employee_id',Auth::guard('karyawan')->user()->id)->where('created_today',date('Y-m-d'))->where('cek_employee',1)->get();
        return response()->json($timer);
    }

    public function getTimerApprove(){
        $approve = "";
        $approved = RequestPermission::select('time_current')->where('request_permissions.employee_id',Auth::guard('karyawan')->user()->id)->where('status','approve')->where('status_permission',NULL)->max('time_current');
        if($approved != null){
            $approve = $approved;
        }else{
            $approve = 0;
        }
        return response()->json($approve);
    }

    public function pointstatus(){
        $permissionType = PermissionType::all();
        return response()->json($permissionType);
    }

    public function requestPermissionAjax(request $request){
        $column = array('permission_type','time','status','time_permission','time_limit','time_result','status_permission','approve_by','actions');
        $total  = null;
        $boot   = null;
        $limit  = $request->input('length');
        $start  = $request->input('start');
        $order  = $column[$request->input('order.0.column')];
        $dir  = $request->input('order.0.dir');
       
        $temp  = RequestPermission::join('employees','request_permissions.employee_id','=','employees.id')
                ->join('permission_types','request_permissions.permission_type_id','=','permission_types.id')
                ->select('request_permissions.head_employee_id','request_permissions.id','request_permissions.cek_employee','employees.name as employee_name','permission_types.permission_type','permission_types.time','request_permissions.status','request_permissions.time_permission','request_permissions.time_result','request_permissions.status_permission','request_permissions.id as actions')
                ->where('request_permissions.created_today',date('Y-m-d'))
                ->where('request_permissions.employee_id',Auth::guard('karyawan')->user()->id)
                ->orderBy('request_permissions.created_at','DESC');
        $total = $temp->count();
        $totalFiltered = $total;

        if (empty($request->input('search.value'))) {
            $boot  = $temp->offset($start)
              ->orderBy($order,$dir)
              ->limit($limit)
              ->get();
        }else{
            $search = $request->input('search.value');
            $boot   = $temp->whereRaw("(LOWER(permission_types.permission_type) LIKE '%".$search."%' OR LOWER(request_permissions.status) LIKE '%".$search."%' OR LOWER(employees.name) LIKE '%".$search."%')")
              ->offset($start)
              ->orderBy($order,$dir)
              ->limit($limit)
              ->get();
        }

        $data = array();
        if (!empty($boot)) {
            foreach ($boot as  $row) {
                $actions = "";
                if($row->status_permission == null && $row->status == null){
                    $actions = "-"; 
                     
                }else if($row->status == 'approve' && $row->status_permission == null && $row->cek_employee == 0){
                     $actions = '<a href="'.url('/karyawan/stop_permission/'.$row->id).'" id="stopbuttonstorage" onclick="stopPermission()" class="btn btn-outline-danger btn-elevate btn-icon"><i class="flaticon-stopwatch" title="Stop"></i></a>';
                }else{
                    $actions = "-";
                }
                $status = "";
                if($row->status == 'approve' && $row->cek_employee ==1){
                    $status =  '<span class="kt-badge  kt-badge--primary kt-badge--inline kt-badge--pill">check</span>';
                }else if($row->status == 'approve' && $row->cek_employee ==0){
                    $status =  '<span class="kt-badge  kt-badge--success kt-badge--inline kt-badge--pill">'.$row->status.'</span>';
                }else if($row->status == 'approve'){
                    $status =  '<span class="kt-badge  kt-badge--success kt-badge--inline kt-badge--pill">'.$row->status.'</span>';
                }else if($row->status == 'decline' && $row->cek_employee ==1){
                         $status =  '<span class="kt-badge  kt-badge--danger kt-badge--inline kt-badge--pill">Decline</span>';
                }else if($row->status == 'decline'){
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

                $approve_by = "";
                $head = DB::table('users')->select('name')->where('id',$row->head_employee_id)->first();
                if($row->status == 'approve'){
                    if(isset($head->name)){
                        $approve_by =  $head->name;
                    }else{
                        $approve_by =  "-";
                    }
                  
                }else{
                    $approve_by =  "-";
                }
          
                $obj['permission_type']   = $row->permission_type;
                $obj['time']              = $row->time.' Menit';
                $obj['status']            = $status;
                $obj['time_permission']   = $time_permission;
                $obj['time_limit']        = $datelimit;
                $obj['time_result']       = $timeresult;
                $obj['status_permission'] = $status_permission;
                $obj['approve_by']        = $approve_by;
                $obj['actions']           = $actions;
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

    public function requestpost(request $request){
      
        $id = $request->input('id');
        $ceks = RequestPermission::where('permission_type_id',$id)->where('employee_id',Auth::guard('karyawan')->user()->id)->where('status','=','approve')->where('created_today',date('Y-m-d'))->count();
        $active = RequestPermission::where('cek_employee',0)->where('employee_id',Auth::guard('karyawan')->user()->id)->where('created_today',date('Y-m-d'))->max('cek_employee');
        $permissionType = PermissionType::select('point','permission_type','time')->where('id',$id)->first(); 
        if($ceks == $permissionType->point){
            return response()->json([
                'status'=>true,
                'message'=>'Izin '.$permissionType->permission_type.' sudah melebihi batas gunakan di hari selanjutnya'
            ]);
        }else if($active === 0 || $active === "0"){
            return response()->json([
                'active'=>true,
                'message'=>'sedang berjalan'
            ]);
      
        }else{
            $permission = new RequestPermission;
            $permission->permission_type_id = $id;
            $permission->employee_id = Auth::guard('karyawan')->user()->id;
            $permission->head_employee_id	 = Auth::guard('karyawan')->user()->head_employee_id;
            $permission->time_permission = date('Y-m-d H:i:s');
            $permission->status = "approve";
            $permission->cek_employee = 0;
            $permission->time_current = $permissionType->time;
            $permission->divisi_id =Auth::guard('karyawan')->user()->divisi_id;
            $permission->created_times = date('Y-m-d h:i:s');
            $permission->created_today = date('Y-m-d');
            $permission->save(); 
            event(new IjinEvent($name="izin", $description=Auth::guard('karyawan')->user()->name." Mengajukan Izin ".$permissionType->permission_type,  $read_at = 1, $divisi_ids = Auth::guard('karyawan')->user()->divisi_id, $created_todays = date('Y-m-d')));
            event(new DashboardEvent());
            event(new EmployeeEvent());

            
        }
       
    }

    public function requestpostunlimited(request $request){
        $id = $request->input('id');
        $permissionType = PermissionType::select('point','permission_type','time')->where('id',$id)->first(); 
        $active = RequestPermission::where('cek_employee',0)->where('employee_id',Auth::guard('karyawan')->user()->id)->where('created_today',date('Y-m-d'))->max('cek_employee');
        // dd($active,$active === "0");
        if($active === 0 || $active === "0"){
            return response()->json([
                'active'=>true,
                'message'=>'sedang berjalan'
            ]);
    
        }else{
            $permission = new RequestPermission;
            $permission->permission_type_id = $id;
            $permission->employee_id = Auth::guard('karyawan')->user()->id;
            $permission->head_employee_id	 = Auth::guard('karyawan')->user()->head_employee_id;
            // $permission->status = "Request";
            $permission->time_permission = date('Y-m-d H:i:s');
            $permission->status = "approve";
            $permission->cek_employee = 0;
            $permission->time_current = $permissionType->time;
            $permission->divisi_id =Auth::guard('karyawan')->user()->divisi_id;
            $permission->created_times = date('Y-m-d h:i:s');
            $permission->created_today = date('Y-m-d');
            $permission->save();
            event(new IjinEvent($name="izin", $description=Auth::guard('karyawan')->user()->name." Mengajukan Izin ".$permissionType->permission_type,  $read_at = 1, $divisi_id = Auth::guard('karyawan')->user()->divisi_id, $created_today = date('Y-m-d')));
            event(new DashboardEvent());
            event(new EmployeeEvent());
            return response()->json($permission);
        }
    }

    public function stopPermission($id){
        $permision = RequestPermission::find($id);
        $permissionType = PermissionType::find($permision->permission_type_id);
        $limitdate = date('Y-m-d H:i:s', strtotime('+'.$permissionType->time.' MINUTES', strtotime($permision->time_permission))); 
        $current = date('Y-m-d H:i:s');
        if($current > $limitdate){
            $time_result = date('Y-m-d H:i:s');
            $status_permission = 'Over Time';
        }else{
            $time_result = date('Y-m-d H:i:s');
            $status_permission = 'On Time';
        }
        $permision->time_result = $time_result;
        $permision->status_permission = $status_permission;
        $permision->cek_employee = 2;
        $permision->time_current = 0;
        $permision->save();
        event(new DashboardEvent());
        return redirect()->back();
    }

    public function confirmation($id){
        $permission = RequestPermission::find($id);
        if($permission->status == 'approve'){
            $permission->cek_employee = 0;
        }else{
            $permission->cek_employee = 2;
        }
        
        $permission->save();
        return redirect()->back();
    }

    public function overtime(request $request){
        $id = $request->input('overtimerid');
        $permision = RequestPermission::find($id);
        $permision->time_result = date('Y-m-d H:i:s');
        $permision->cek_employee = 2;
        $permision->time_current = 0;
        $permision->status_permission = 'Over Time';
        $permision->save();
        return redirect()->back();
    }

    public function runpermission(){
        
    }

  
}
