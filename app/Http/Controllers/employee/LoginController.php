<?php

namespace App\Http\Controllers\employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Front\Employees;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;


class LoginController extends Controller
{
    public function index()
    {
        return view('auth.employee.login');
    }

    public function login(request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required',
            'password' => 'required'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->with('error', 'field required');
        }
        $credential = [
            'email' => $request->email,
            'password' => $request->password,
        ];
        if (Auth::guard('karyawan')->attempt($credential, $request->filled('remember'))) {
            return redirect()->route('employee.dashboard');
        } else {
            return redirect('/karyawan/login')
                ->withInput($request->only('email', 'remember'))
                ->with('error', 'The email or password is incorrect.');
        }
    }

    public function logout(Request $request)
    {
        Auth::guard('karyawan')->logout();
        return $request->wantsJson()
            ? new JsonResponse([], 204)
            : redirect('/karyawan/login');
    }
}
