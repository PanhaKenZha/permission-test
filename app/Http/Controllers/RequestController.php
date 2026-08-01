<?php

namespace App\Http\Controllers;

use App\Exports\exportPermission;
use Illuminate\Http\Request;
use App\RequestPermission;
use Auth;
use DB;
use Maatwebsite\Excel\Facades\Excel;
class RequestController extends Controller
{
    protected function logBaseQuery(Request $request)
    {
        $query = RequestPermission::query()
            ->join('employees', 'request_permissions.employee_id', '=', 'employees.id')
            ->join('permission_types', 'request_permissions.permission_type_id', '=', 'permission_types.id')
            ->where('request_permissions.head_employee_id', Auth::id());

        $days = (int) $request->input('days', 30);
        if ($days > 0) {
            $query->where('request_permissions.created_at', '>=', now()->subDays($days));
        }
        if ($request->filled('division')) {
            $query->where('request_permissions.divisi_id', (int) $request->input('division'));
        }
        if ($request->filled('type')) {
            $query->where('request_permissions.permission_type_id', (int) $request->input('type'));
        }
        if ($request->filled('q')) {
            $search = '%' . $request->input('q') . '%';
            $query->where(function ($query) use ($search) {
                $query->where('employees.name', 'like', $search)
                    ->orWhere('permission_types.permission_type', 'like', $search);
            });
        }

        return $query;
    }

    public function index(Request $request)
    {
        $days = (int) $request->input('days', 30);

        $totalLogs24h = (clone $this->logBaseQuery($request))->where('request_permissions.created_at', '>=', now()->subDay())->count();
        $totalLogsPrev24h = (clone $this->logBaseQuery($request))->whereBetween('request_permissions.created_at', [now()->subDays(2), now()->subDay()])->count();
        $totalLogsChangePct = $totalLogsPrev24h ? round((($totalLogs24h - $totalLogsPrev24h) / $totalLogsPrev24h) * 100) : null;

        $totalRequests = (clone $this->logBaseQuery($request))->count();
        $approvals = (clone $this->logBaseQuery($request))->where('request_permissions.status', 'approve')->count();
        $approvalPct = $totalRequests ? round($approvals / $totalRequests * 100, 1) : 0;
        $denied = (clone $this->logBaseQuery($request))->where('request_permissions.status', 'decline')->count();

        $activeScope = (clone $this->logBaseQuery($request))->where('request_permissions.status', 'approve')->whereNull('request_permissions.status_permission');
        $activeUsers = (clone $activeScope)->distinct('request_permissions.employee_id')->count('request_permissions.employee_id');
        $activeDivisions = (clone $activeScope)->distinct('request_permissions.divisi_id')->count('request_permissions.divisi_id');

        $logs = (clone $this->logBaseQuery($request))
            ->select(
                'request_permissions.id', 'request_permissions.created_at', 'request_permissions.divisi_id',
                'request_permissions.status', 'request_permissions.status_permission',
                'employees.name as employee_name', 'employees.email as employee_email',
                'permission_types.permission_type'
            )
            ->orderByDesc('request_permissions.created_at')
            ->paginate(5)
            ->withQueryString();

        $divisions = DB::table('divisi')->orderBy('name')->get();
        $permissionTypes = DB::table('permission_types')->orderBy('permission_type')->get();
        $divisionNames = $divisions->pluck('name', 'id');

        return view('request-permission.index', compact(
            'days', 'logs', 'divisions', 'permissionTypes', 'divisionNames',
            'totalLogs24h', 'totalLogsChangePct', 'totalRequests', 'approvals', 'approvalPct', 'denied',
            'activeUsers', 'activeDivisions'
        ));
    }

    public function exportCsv(Request $request)
    {
        $rows = (clone $this->logBaseQuery($request))
            ->select(
                'request_permissions.created_at', 'request_permissions.divisi_id',
                'request_permissions.status', 'request_permissions.status_permission',
                'employees.name as employee_name', 'permission_types.permission_type'
            )
            ->orderByDesc('request_permissions.created_at')
            ->get();

        $divisionNames = DB::table('divisi')->pluck('name', 'id');

        $callback = function () use ($rows, $divisionNames) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Date/Time', 'Employee', 'Division', 'Permit Type', 'Status', 'Result']);
            foreach ($rows as $row) {
                fputcsv($handle, [
                    $row->created_at,
                    $row->employee_name,
                    $divisionNames[$row->divisi_id] ?? '-',
                    $row->permission_type,
                    $row->status,
                    $row->status_permission ?: 'None',
                ]);
            }
            fclose($handle);
        };

        return response()->streamDownload($callback, 'log-history-' . now()->format('Ymd-His') . '.csv', [
            'Content-Type' => 'text/csv',
        ]);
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
