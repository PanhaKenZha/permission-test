<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::group(['middleware' => 'admin'], function () {
    Route::get('/', 'DashboardController@index')->name('dashboard');
    Route::post('/request-permission/ajax', 'DashboardController@requestPermissionAjax')->name('requestpermission.ajax');
    Route::post('/selected-decline', 'DashboardController@selectedDecline')->name('selected.decline');
    Route::post('/selected-approve', 'DashboardController@selectedApprove')->name('selected.approve');
    Route::get('/approved/{id}', 'DashboardController@approve')->name('dashboard.approved');
    Route::get('/declined/{id}', 'DashboardController@decline')->name('dashboard.declined');
    Route::get('/approval', 'DashboardController@approval')->name('approval');
    Route::post('/approval/bulk-approve', 'DashboardController@bulkApprovePending')->name('approval.bulk-approve');
    Route::get('/counnewrecord', 'DashboardController@countrecord')->name('dashboard.countrecord');
    Route::get('/updatecount', 'DashboardController@updatecount')->name('dashboard.updatecount');

    Route::get('/admin/notif/get', 'NotificationController@getnotif')->name('dasbhoard.notif.get');
    Route::get('/admin/notif/readat/{id}', 'NotificationController@readat')->name('dasbhoard.notif.readat');


    /* admin */
    Route::get('/admin/profil/{id}', 'AdminController@profil');
    Route::post('/admin/profil/update', 'AdminController@updateprofil')->name('admin.profil.update');


    /* Divisi */
    Route::get('/divisi', 'DivisionController@index')->name('divisi');
    Route::post('/divisi/ajax', 'DivisionController@divisiAjax')->name('divisi.ajax');
    Route::post('/divisi/store', 'DivisionController@store')->name('divisi.store');
    Route::get('/divisi/edit/{id}', 'DivisionController@edit');
    Route::post('/divisi/update/', 'DivisionController@update')->name('divisi.update');
    Route::get('/divisi/destroy/{id}', 'DivisionController@destroy')->name('divisi.destroy');

    /* Permission Type */
    Route::get('/permission-type', 'PermissionTypeController@index')->name('permission-type');
    Route::post('/permission-type/ajax', 'PermissionTypeController@permissionjax')->name('permissiontype.ajax');
    Route::post('/permission-type/store', 'PermissionTypeController@store')->name('permission-type.store');
    // Route::get('/permission-type/edit/{id}','PermissionTypeController@edit');
    Route::get('/permission-type/edit/{id}', 'PermissionTypeController@edit');
    Route::post('/permission-type/update/', 'PermissionTypeController@update')->name('permission-type.update');
    Route::get('/permission-type/destroy/{id}', 'PermissionTypeController@destroy')->name('permission-type.destroy');

    /* Permission Type */
    Route::get('/announcement', 'AnnouncementController@index')->name('announcement');
    Route::post('/announcement/ajax', 'AnnouncementController@announcementajax')->name('announcement.ajax');
    Route::post('/announcement/store', 'AnnouncementController@store')->name('announcement.store');
    Route::get('/announcement/edit/{id}', 'AnnouncementController@edit');
    Route::post('/announcement/update/', 'AnnouncementController@update')->name('announcement.update');
    Route::get('/announcement/destroy/{id}', 'AnnouncementController@destroy')->name('announcement.destroy');


    /* employee */
    Route::get('/employee', 'employeeController@index')->name('employee');
    Route::post('/employee/ajax', 'employeeController@employeeajax')->name('employee.ajax');
    Route::post('/employee/store', 'employeeController@store')->name('employee.store');
    Route::get('/employee/edit/{id}', 'employeeController@edit');
    Route::post('/employee/update/', 'employeeController@update')->name('employee.update');
    Route::get('/employee/destroy/{id}', 'employeeController@destroy')->name('employee.destroy');
    Route::post('employee/import-excel', 'employeeController@importExcel')->name('employeeimport-excel');

    /* head */
    Route::get('/head', 'HeadsController@index')->name('head');
    Route::post('/head/ajax', 'HeadsController@headAjax')->name('head.ajax');
    Route::post('/head/store', 'HeadsController@store')->name('head.store');
    Route::get('/head/edit/{id}', 'HeadsController@edit');
    Route::post('/head/update/', 'HeadsController@update')->name('head.update');
    Route::get('/head/destroy/{id}', 'HeadsController@destroy')->name('head.destroy');


    /* request ajax */
    Route::get('/log-history', 'RequestController@index')->name('request-permission');
    Route::get('/log-history/export-csv', 'RequestController@exportCsv')->name('log-history.export-csv');
    Route::post('/request-permission/log/ajax', 'RequestController@logpermissionajax')->name('logpermissionajax');
    Route::get('/export-excel', 'RequestController@export')->name('export-excel');
});


Route::get('/karyawan/login', 'employee\LoginController@index')->name('karyawan.login');
Route::post('/karyawan/login', 'employee\LoginController@login')->name('karyawan.login');

Route::group(['middleware' => 'karyawan'], function () {

    /* employee */
    Route::get('/karyawan/profil/{id}', 'employee\EmployeeController@profil');
    Route::post('/karyawan/profil/update', 'employee\EmployeeController@updateprofil')->name('employee.profil.update');
    Route::POST('/karyawan/dashboard/getTimeApprove', 'employee\DashboardController@getTimerApprove')->name('employee.getTimerApprove');

    Route::get('/karyawan/logout', 'employee\LoginController@logout')->name('employee.logout');

    /*notification*/
    Route::get('/karyawan/notif/get', 'employee\NotificationController@getnotifkaryawan')->name('karyawan.notif.get');
    Route::get('/karyawan/notif/readat/{id}', 'employee\NotificationController@readatkaryawan')->name('karyawan.notif.readat');


    Route::get('/karyawan/dashboard', 'employee\DashboardController@index')->name('employee.dashboard');
    Route::get('/karyawan/stop_permission/{id}', 'employee\DashboardController@stopPermission')->name('employee.stop-permission');
    Route::post('/karyawan/request-permission/ajax', 'employee\DashboardController@requestPermissionAjax')->name('employee.requestpermission.ajax');
    Route::post('/karyawan/dashboard/requestpermission', 'employee\DashboardController@requestpost')->name('employee.requestpostpermission');
    Route::post('/karyawan/dashboard/requestpermissionunlimited', 'employee\DashboardController@requestpostunlimited')->name('employee.requestpostpermissionunlimited');

    Route::get('/karyawan/confirmation/{id}', 'employee\DashboardController@confirmation')->name('employee.confirmation');
    Route::post('/karyawan/dashboard/overtime', 'employee\DashboardController@overtime')->name('employee.overtime');
    Route::get('/karyawan/runtimer', 'employee\DashboardController@runTimer')->name('employee.runtimer');
});
