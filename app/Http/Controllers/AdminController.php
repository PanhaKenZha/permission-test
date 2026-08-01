<?php

namespace App\Http\Controllers;

use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function profil($id){
        $users = User::find($id);
        return view('admin.index',compact('users'));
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
