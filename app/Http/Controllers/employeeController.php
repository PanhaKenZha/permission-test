<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Employee;
use App\Imports\ImportEmployee;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use DB;
use Validator;
use Auth;
use App\Announcement;

class employeeController extends Controller
{
    public function index(){
        return view('employee.index');
    }

    public function employeeajax(request $request){
        $column = array('name','email','divisi','actions');
        $total  = null;
        $boot   = null;
        $limit  = $request->input('length');
        $start  = $request->input('start');
        $order  = $column[$request->input('order.0.column')];
        $dir  = $request->input('order.0.dir');
        
        $array = array_map('intval',explode(',',Auth::user()->divisi_id));
        $temp  = Employee::select('id','divisi_id','name','email','id as actions')->whereIn('divisi_id',$array);
        $total = $temp->count();
        $totalFiltered = $total;

        if (empty($request->input('search.value'))) {
            $boot  = $temp->offset($start)
              ->orderBy($order,$dir)
              ->limit($limit)
              ->get();
        }else{
            $search = $request->input('search.value');
            $boot   = $temp->whereRaw("( LOWER(name) LIKE '%".$search."%' OR LOWER(email) LIKE '%".$search."%')")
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
                $obj['name']            = $row->name;
                $obj['email']           = $row->email;
                $obj['divisi']          = $divisiname;
                $obj['actions']            = '<a href="'.url('/employee/edit/'.$row->id).'"  class="btn btn-sm btn-clean btn-icon btn-icon-md" title="Edit">
                                             <i class="la la-edit"></i>
                                          </a>
                                          <a href="'.url('/employee/destroy/'.$row->id).'" class="btn btn-sm btn-clean btn-icon btn-icon-md" title="Edit">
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
            'name' =>'required|string|max:255',
            'email' =>'required|email|max:255',
            'divisi_id' => 'required|integer|exists:divisi,id',
            'password' =>'required|string|min:6',
        ]);

        if($validator->fails()){
            return redirect()->back()->with(['error'=>'Required Field!']);
        }else{

            $cekmail = Employee::where('email', $request->email)->first();
            if($cekmail){
                return redirect()->back()->with(['error'=>'Email sudah digunakan!']);
            }
            else{
                $divisi_id = $request->input('divisi_id');
                $employee = new Employee;
                $employee->head_employee_id = Auth::user()->id;
                $employee->name = $request->name;
                $employee->role = 'employee';
                $employee->email = $request->email;
                $employee->password = Hash::make($request->password);
                $employee->divisi_id = $request->divisi_id;
                $employee->save();
                return redirect()->back()->with(['success'=>'employee Success Created !']);
            }
        }
    }

    public function edit($id){
        $employee = Employee::find($id);
        return view('employee.edit',compact('employee'));
    }


    
    public function update(request $request){
        $validator = Validator::make($request->all(),[
            'name' =>'required|string|max:255',
            'email' =>'required|email|max:255',
            'divisi_id' => 'required|integer|exists:divisi,id',
            'password' => 'nullable|string|min:6'
        ]);
        if($validator->fails()){
            return redirect()->back()->with(['error'=>'Required Field!']);
        }else{
            if($request->password != null){
                $id = $request->input('id');
                $employee = Employee::find($id);
                $employee->head_employee_id = Auth::user()->id;
                $employee->role = 'employee';
                $employee->name = $request->name;
                $employee->email = $request->email;
                $employee->divisi_id = $request->divisi_id;
                $employee->password = Hash::make($request->password);
                $employee->save();
                return redirect()->back()->with(['success'=>'employee Success Updated !']);
            }else{
                $id = $request->input('id');
                $employee = Employee::find($id);
                $employee->head_employee_id = Auth::user()->id;
                $employee->name = $request->name;
                $employee->role = 'employee';
                $employee->email = $request->email;
                $employee->divisi_id = $request->divisi_id;
                $employee->save();
                return redirect()->back()->with(['success'=>'employee Success Updated !']);
            }
          
           
        }
    }

    public function destroy($id){
        $employee = Employee::find($id);
        if (!$employee) {
            return redirect()->back()->with(['error'=>'Employee not found.']);
        }
        $employee->delete();
        return redirect()->back()->with(['success'=>'Employee Success Destroy !']);
    }


    
    public function importExcel(request $request){
        $validator = Validator::make($request->all(),[
            'import' => 'required|mimes:csv,xls,xlsx'
        ]);
        if($validator->fails()){
            return redirect()->back()->with(['error'=>'file  not yet import!']);
        }else{
            $file = $request->file('import');
            $nama_file = rand().$file->getClientOriginalName();
            $file->move(public_path('/import'),$nama_file);
            Excel::import(new ImportEmployee, public_path('/import/'.$nama_file));    
            return redirect()->back()->with(['success'=>'data employee success import !']);
        }
        
    }


    public function updateprofil(request $request){
        $id = $request->input('id');
        $users = User::find($id);
        if($request->password != null){
            $users = User::find($id);
            $users->name = $request->name;
            $users->email = $request->email;
            $users->password = hash::make($request->password);
            $users->save();
            return redirect()->back()->with(['success'=>'admin success updated!']);
        }else{
            $users = User::find($id);
            $users->name = $request->name;
            $users->email = $request->email;
            $users->save();
            return redirect()->back()->with(['success'=>'admin success updated!']);
        }
      
    }
}
