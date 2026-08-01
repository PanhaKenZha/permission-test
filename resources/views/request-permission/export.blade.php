
<table>
    <thead>
        <tr>
            <th>Nama</th>
            <th>Izin</th>
            <th>Waktu</th>
            <th>Status</th>
            <th>Waktu Izin</th>
            <th>Batas Waktu</th>
            <th>Hasil</th>
            <th>Status Izin</th>
            <th>Created at</th>
        </tr>
    </thead>
    <tbody>
        @foreach($temp as $row =>$temps)
        @php 
         $datelimit='';
         if($temps->time_permission != null){
            $datelimit = date('Y-m-d H:i:s', strtotime('+'.$temps->time.' MINUTES', strtotime($temps->time_permission))); 
         }else{
            $datelimit = '-'; 
         }
        @endphp
        <tr>
            <td>{{$temps->employee_name}}</td>
            <td>{{$temps->permission_type}}</td>
            <td>{{$temps->time}}</td>
            <td>{{$temps->status}}</td>
            <td>{{$temps->time_permission}}</td>
            <td>{{$datelimit}}</td>
            <td>{{$temps->time_result}}</td>
            <td>{{$temps->status_permission}}</td>
            <td>{{date('Y-m-d',strtotime($temps->created_at))}}</td>
        </tr>
        @endforeach
    </tbody>
</table>