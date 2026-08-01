<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Auth;
use App\User;
use Validator;
use Illuminate\Support\Facades\Hash;


class HeadsController extends Controller
{
    public function index(){
        return view('head.index');
    }

    public function headAjax(request $request){
        $column = array('name','divisi','role','email','actions');
        $total  = null;
        $boot   = null;
        $limit  = $request->input('length');
        $start  = $request->input('start');
        $order  = $column[$request->input('order.0.column')];
        $dir  = $request->input('order.0.dir');
        
        $temp  = User::select('id','divisi_id','name','role','email','id as actions');
        $total = $temp->count();
        $totalFiltered = $total;

        if (empty($request->input('search.value'))) {
            $boot  = $temp->offset($start)
              ->orderBy($order,$dir)
              ->limit($limit)
              ->get();
        }else{
            $search = $request->input('search.value');
            $boot   = $temp->whereRaw("( LOWER(name) LIKE '%".$search."%' OR LOWER(role) LIKE '%".$search."%' OR LOWER(email) LIKE '%".$search."%')")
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
                $obj['role']            = $row->role;
                $obj['divisi']          = $divisiname;
                $obj['email']           = $row->email;
                $obj['actions']         = '<a href="'.url('/head/edit/'.$row->id).'" class="btn btn-sm btn-clean btn-icon btn-icon-md" title="Edit">
                                             <i class="la la-edit"></i>
                                          </a>
                                          <a href="'.url('/head/destroy/'.$row->id).'" class="btn btn-sm btn-clean btn-icon btn-icon-md" title="Edit">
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
            'role' =>'required|in:admin,head',
            'email' =>'required|email|max:255|unique:users,email',
            'divisi_id' => 'required|array|min:1',
            'divisi_id.*' => 'integer|exists:divisi,id',
            'password' =>'required|string|min:6',
        ]);

        if($validator->fails()){
            return redirect()->back()->with(['error'=>'Required Field!']);
        }else{
            $divisi_id = $request->input('divisi_id');
            $user = new User;
            $user->name = $request->name;
            $user->role = $request->role;
            $user->email = $request->email;
            $user->divisi_id = implode(',',$divisi_id);
            $user->password = Hash::make($request->password);
            $user->save();
            return redirect()->back()->with(['success'=>'Admin Success Created !']);
        }
    }

    public function edit($id){
        $user = User::find($id);
        return view('head.edit',compact('user'));
    }


    
    public function update(request $request){
        $validator = Validator::make($request->all(),[
            'name' =>'required|string|max:255',
            'role' =>'required|in:admin,head',
            'email' =>'required|email|max:255',
            'divisi_id' => 'required|array|min:1',
            'password' => 'nullable|string|min:6'
        ]);
        if($validator->fails()){
            return redirect()->back()->with(['error'=>'Required Field!']);
        }else{
            if($request->password != null){
                $id = $request->input('id');
                $user = User::find($id);
                $user->role = $request->role;
                $user->name = $request->name;
                $user->email = $request->email;
                $user->divisi_id = implode(',',$request->divisi_id);
                $user->password = Hash::make($request->password);
                $user->save();
                return redirect()->back()->with(['success'=>'admin Success Updated !']);
            }else{
                $id = $request->input('id');
                $user = User::find($id);
                $user->name  = $request->name;
                $user->role  = $request->role;
                $user->email = $request->email;
                $user->divisi_id = implode(',',$request->divisi_id);
                $user->save();
                return redirect()->back()->with(['success'=>'admin Success Updated !']);
            }
          
           
        }
    }

    public function destroy($id){
        if ((int) $id === (int) Auth::id()) {
            return redirect()->back()->with(['error'=>'You cannot delete your own account.']);
        }
        $user = User::find($id);
        if (!$user) {
            return redirect()->back()->with(['error'=>'User not found.']);
        }
        $user->delete();
        return redirect()->back()->with(['success'=>'admin Success Destroy !']);
    }
}
