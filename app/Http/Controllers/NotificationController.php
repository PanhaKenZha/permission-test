<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use DB;
use App\Notification;

class NotificationController extends Controller
{

    public function getnotif(){
        
        $array = array_map('intval',explode(',',Auth::user()->divisi_id));
        $notif  = Notification::orderBy('id','DESC')->where('read_at',1)->where('created_today',date('Y-m-d'))->whereIN('divisi_id',$array)->get();
        $count  = $notif->count();
        return response()->json(['notif'=>$notif,'count'=>$count]);
    }

    public function readat($id){
        $notif = Notification::find($id);
        $notif->read_at = 0;
        $notif->save();
        return response()->json($notif);
    }

  
}
