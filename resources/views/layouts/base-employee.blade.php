<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Permission Staff | Employee</title>
    <script>if(localStorage.getItem('employee-theme')==='dark')document.documentElement.classList.add('dark')</script>
    @include('partial-employee.css')
    <style>
        html,body{margin:0;min-height:100%;background:#f5f7fa;font-family:Poppins,Arial,sans-serif}.employee-shell{min-height:100vh;color:#475569}.employee-topbar{position:sticky;top:0;z-index:30;display:flex;height:68px;align-items:center;border-bottom:1px solid #e2e8f0;background:#fff;padding:0 20px 0 76px}.employee-logo{width:145px;height:42px;object-fit:contain}.employee-tabs{display:flex;height:100%;align-items:center;margin-left:22px;gap:24px}.employee-tab{display:flex;height:100%;align-items:center;border-bottom:2px solid transparent;color:#64748b;font-size:11px;text-decoration:none!important}.employee-tab.active,.employee-tab:hover{border-color:#0ea5e9;color:#0ea5e9}.employee-top-actions{display:flex;align-items:center;gap:9px;margin-left:auto}.employee-search{display:flex;width:250px;height:38px;align-items:center;border:1px solid #d8e0ea;border-radius:9px;background:#e9eef5;padding:0 12px}.employee-search svg{width:15px;margin-right:8px}.employee-search input{width:100%;border:0;background:transparent;color:#475569;font-size:11px;outline:0}.employee-icon{display:flex;width:34px;height:34px;align-items:center;justify-content:center;border:0;border-radius:9px;background:transparent;color:#64748b}.employee-icon svg{width:17px;height:17px}.employee-icon:hover{background:#eef2f7;color:#0ea5e9}.employee-avatar{display:flex;width:35px;height:35px;align-items:center;justify-content:center;border-radius:50%;background:#0ea5e9;color:#fff;font-size:12px;font-weight:700}.employee-rail{position:fixed;inset:0 auto 0 0;z-index:40;display:flex;width:54px;flex-direction:column;align-items:center;border-right:1px solid #e2e8f0;background:#fff;padding:11px 0}.rail-button{display:flex;width:32px;height:32px;align-items:center;justify-content:center;margin-bottom:11px;border:0;border-radius:7px;background:#e9eef5;color:#64748b;text-decoration:none!important}.rail-button.active{background:#dff4fd;color:#0284c7}.rail-button svg{width:16px;height:16px}.rail-bottom{margin-top:auto}.employee-main{min-height:calc(100vh - 68px);margin-left:54px;padding:28px}.employee-content{width:100%;max-width:1120px;margin:0 auto}.employee-footer{margin-left:54px;padding:15px;color:#94a3b8;font-size:10px;text-align:center}
        html.dark body,html.dark .employee-main{background:#0f172a;color:#cbd5e1}html.dark .employee-topbar,html.dark .employee-rail{border-color:#334155;background:#111827}html.dark .employee-search{border-color:#475569;background:#1e293b}html.dark .employee-search input{color:#e2e8f0}html.dark .employee-tab{color:#94a3b8}html.dark .employee-tab.active{color:#38bdf8}
        @media(max-width:850px){.employee-tabs{display:none}.employee-search{width:190px}.employee-main{padding:20px}}
        @media(max-width:560px){.employee-topbar{padding-left:65px;padding-right:10px}.employee-logo{width:105px}.employee-search{display:none}.employee-main{padding:16px 12px}.employee-rail{width:48px}.employee-main,.employee-footer{margin-left:48px}}
    </style>
    @yield('css-stack')
</head>
<body>
<div class="employee-shell">
    <aside class="employee-rail">
        <a class="rail-button active" href="{{ route('employee.dashboard') }}" title="Dashboard"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h6v6h-6z"/></svg></a>
        <a class="rail-button" href="{{ route('employee.dashboard') }}#request-form" title="Request Permission"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M6 3h9l3 3v15H6zM9 11h6M9 15h6M9 7h3"/></svg></a>
        <a class="rail-button" href="{{ route('employee.dashboard') }}#permission-history" title="Permission History"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M4 12a8 8 0 108-8M4 4v5h5M12 7v5l3 2"/></svg></a>
        <div class="rail-bottom"><button id="employeeThemeToggleRail" class="rail-button" type="button" title="Toggle theme"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M20 15.5A8.5 8.5 0 018.5 4 8.5 8.5 0 1020 15.5z"/></svg></button><a class="rail-button" href="{{ route('employee.logout') }}" title="Logout" style="color:#ef4444"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M10 17l5-5-5-5M15 12H3M14 4h5a2 2 0 012 2v12a2 2 0 01-2 2h-5"/></svg></a></div>
    </aside>
    <header class="employee-topbar">
        <img class="employee-logo" src="{{ asset('images/click-logo.webp') }}" alt="ClickGroup Gaming">
        <nav class="employee-tabs"><a class="employee-tab active" href="{{ route('employee.dashboard') }}">Dashboard</a><a class="employee-tab" href="#request-form">Request Permission</a><a class="employee-tab" href="#permission-history">Permission History</a></nav>
        <div class="employee-top-actions"><form id="employeeNavSearchForm" class="employee-search"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/></svg><input id="employeeNavSearch" type="search" placeholder="Search my data..."></form><button class="employee-icon" title="Notifications"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M18 8a6 6 0 00-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4"/></svg></button><button id="employeeThemeToggle" class="employee-icon" title="Toggle theme"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M20 15.5A8.5 8.5 0 018.5 4 8.5 8.5 0 1020 15.5z"/></svg></button><a href="{{ url('karyawan/profil/'.Auth::guard('karyawan')->id()) }}" class="employee-avatar" title="Profile">{{ strtoupper(substr(Auth::guard('karyawan')->user()->name,0,1)) }}</a></div>
    </header>
    <main class="employee-main"><div class="employee-content">@yield('modal')@yield('content')</div></main>
    <footer class="employee-footer">{{ now()->year }} &copy; ClickGroup Gaming &middot; Employee Portal</footer>
</div>
@include('layouts.script')
@yield('script')
<script>
(function(){var root=document.documentElement;function theme(){root.classList.toggle('dark');localStorage.setItem('employee-theme',root.classList.contains('dark')?'dark':'light')}document.getElementById('employeeThemeToggle').addEventListener('click',theme);document.getElementById('employeeThemeToggleRail').addEventListener('click',theme);var form=document.getElementById('employeeNavSearchForm'),input=document.getElementById('employeeNavSearch');form.addEventListener('submit',function(e){e.preventDefault();var table=$.fn.dataTable.tables({visible:true})[0];if(table)$(table).DataTable().search(input.value).draw();else location.href='{{ route('employee.dashboard') }}?q='+encodeURIComponent(input.value)});}());
</script>
</body></html>
