<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Division;
use App\User;
use Validator;
use DB;

class DivisionController extends Controller
{
    public function index(Request $request)
    {
        $statusFilter = in_array($request->input('status'), ['active', 'inactive'], true) ? $request->input('status') : 'all';

        $query = Division::query()->with('head');
        if ($statusFilter === 'active') {
            $query->where('is_active', true);
        } elseif ($statusFilter === 'inactive') {
            $query->where('is_active', false);
        }

        $divisions = (clone $query)->orderBy('name')->paginate(4)->withQueryString();

        $totalDivisions = Division::count();
        $activeUnits = Division::where('is_active', true)->count();

        $employeeCounts = DB::table('employees')->select('divisi_id', DB::raw('count(*) as total'))->groupBy('divisi_id')->pluck('total', 'divisi_id');
        $totalWorkforce = array_sum($employeeCounts->toArray());
        $largestDivisionId = $employeeCounts->sortDesc()->keys()->first();
        $largestDivision = $largestDivisionId ? Division::find($largestDivisionId) : null;
        $largestDivisionPct = ($largestDivision && $totalWorkforce) ? round(($employeeCounts[$largestDivisionId] / $totalWorkforce) * 100) : 0;

        $heads = User::where('role', 'head')->orderBy('name')->get();

        return view('divisi.index', compact(
            'divisions', 'statusFilter', 'totalDivisions', 'activeUnits',
            'largestDivision', 'largestDivisionPct', 'employeeCounts', 'heads'
        ));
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

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:divisi,name',
            'head_user_id' => 'nullable|exists:users,id',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withInput()->with(['error' => $validator->errors()->first()]);
        }

        $divisi = new Division;
        $divisi->name = $request->name;
        $divisi->head_user_id = $request->head_user_id ?: null;
        $divisi->description = $request->description;
        $divisi->is_active = $request->boolean('is_active');
        $divisi->save();

        return redirect()->back()->with(['success' => 'Division created successfully.']);
    }

    public function edit($id)
    {
        $divisi = Division::find($id);
        $totalEmployees = DB::table('employees')->where('divisi_id', $id)->count();
        $activePermits = DB::table('request_permissions')->where('divisi_id', $id)->where('status', 'approve')->whereNull('status_permission')->count();

        return response()->json([
            'id' => $divisi->id,
            'name' => $divisi->name,
            'is_active' => (bool) $divisi->is_active,
            'head_user_id' => $divisi->head_user_id,
            'description' => $divisi->description,
            'total_employees' => $totalEmployees,
            'active_permits' => $activePermits,
        ]);
    }

    public function update(Request $request)
    {
        $id = $request->input('id');
        $validator = Validator::make($request->all(), [
            'id' => 'required|exists:divisi,id',
            'name' => 'required|string|max:255|unique:divisi,name,' . $id,
            'head_user_id' => 'nullable|exists:users,id',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->with(['error' => $validator->errors()->first()]);
        }

        $divisi = Division::find($id);
        $divisi->name = $request->name;
        $divisi->head_user_id = $request->head_user_id ?: null;
        $divisi->description = $request->description;
        $divisi->is_active = (bool) $request->input('is_active');
        $divisi->save();

        return redirect()->back()->with(['success' => 'Division updated successfully.']);
    }

    public function destroy($id)
    {
        $employeeCount = DB::table('employees')->where('divisi_id', $id)->count();
        if ($employeeCount > 0) {
            return redirect()->back()->with(['error' => 'Cannot delete a division that still has employees assigned to it.']);
        }

        $divisi = Division::find($id);
        $divisi->delete();

        return redirect()->back()->with(['success' => 'Division deleted successfully.']);
    }
}
