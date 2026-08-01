<?php

namespace App\Http\Controllers;

use App\Exports\exportPermission;
use Illuminate\Http\Request;
use App\RequestPermission;
use Auth;
use Maatwebsite\Excel\Facades\Excel;
class RequestController extends Controller
{
    public function index(){
        return view('request-permission.index');
    }

    public function logpermissionajax(request $request){
        $column = array('employee_name','permission_type','time','status','time_permission','time_limit','time_result','status_permission','created_at');
        $total  = null;
        $boot   = null;
        $limit  = $request->input('length');
        $start  = $request->input('start');
        $order  = $column[$request->input('order.0.column')];
        $dir  = $request->input('order.0.dir');
        
        $temp  = RequestPermission::join('employees','request_permissions.employee_id','=','employees.id')
                ->join('permission_types','request_permissions.permission_type_id','=','permission_types.id')
                ->select('request_permissions.id','employees.name as employee_name','permission_types.permission_type','permission_types.time','request_permissions.status','request_permissions.time_permission','request_permissions.time_result','request_permissions.status_permission','request_permissions.created_at')
                ->where('request_permissions.head_employee_id',Auth::user()->id);
                // ->where('request_permissions.created_at',date('Y-m-d'));
        $total = $temp->count();
        $totalFiltered = $total;

        if (empty($request->input('search.value'))) {
            $boot  = $temp->offset($start)
              ->orderBy($order,$dir)
              ->limit($limit)
              ->get();
        }else{
            $search = $request->input('search.value');
            $boot   = $temp->whereRaw("( LOWER(employees.name) LIKE '%".$search."%' OR LOWER(permission_types.permission_type) LIKE '%".$search."%' OR LOWER(permission_types.time) LIKE '%".$search."%' OR LOWER(request_permissions.status) LIKE '%".$search."%' OR LOWER(request_permissions.created_at) LIKE '%".$search."%')")
              ->offset($start)
              ->orderBy($order,$dir)
              ->limit($limit)
              ->get();
        }

        $data = array();
        if (!empty($boot)) {
            foreach ($boot as $key => $row) {
               $actions="";
                if($row->status === 'Request'){
                    $actions = '<a href="javascript:;" data-id="'.$row->id.'" onclick="diapproved(this)" class="btn btn-success btn-icon" title="Edit">
                                    <i class="fa fa-check"></i>
                                </a>
                                <a href="javascript:;" data-id="'.$row->id.'" onclick="declined(this)" class="btn btn-danger btn-icon" title="Edit">
                                    <i class="flaticon-close"></i>
                                </a>';

                }else{
                    $actions = '-';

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


                $obj['employee_name']     = $row->employee_name;
                $obj['permission_type']   = $row->permission_type;
                $obj['time_permission']   = $time_permission;
                $obj['time_limit']        = $datelimit;
                $obj['status']            = $status;
                $obj['time']              = $row->time." Menit ";
                $obj['time_limit']        = $datelimit;
                $obj['time_result']       = $timeresult;
                $obj['status_permission'] = $status_permission;
                $obj['created_at']        = date('Y-m-d',strtotime($row->created_at));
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


    public function export(request $request){
        $fromdate = date('Y-m-d',strtotime($request->input('fromdate')));
        $todate = date('Y-m-d',strtotime($request->input('todate')));
        return Excel::download(new exportPermission($fromdate,$todate),'data-izin.xlsx');
    }


  

}
