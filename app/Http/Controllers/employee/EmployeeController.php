<?php

namespace App\Http\Controllers\employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Front\Employees;
use Illuminate\Support\Facades\Hash;


class EmployeeController extends Controller
{
    public function profil($id){
        $employee = Employees::find($id);
        return view('side-employee.employee.index',compact('employee'));
    }

    public function updateprofil(request $request){
        $id = $request->input('id');
        $users = Employees::find($id);
        if($request->password != null){
            $users = Employees::find($id);
            $users->name = $request->name;
            $users->email = $request->email;
            $users->password = hash::make($request->password);
            $users->save();
            return redirect()->back()->with(['success'=>'employee success updated!']);
        }else{
            $users = Employees::find($id);
            $users->name = $request->name;
            $users->email = $request->email;
            $users->save();
            return redirect()->back()->with(['success'=>'employee success updated!']);
        }
      
    }
}
