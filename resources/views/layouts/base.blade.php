<!doctype html>
<html lang="en">
<head>
    <base href="">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Permission System | Admin</title>
    <script>if(localStorage.getItem('admin-theme')==='dark'||(!localStorage.getItem('admin-theme')&&window.matchMedia('(prefers-color-scheme: dark)').matches)){document.documentElement.classList.add('dark')}</script>
    @include('partial.css')
    <style>
        html,body{margin:0;min-height:100%;background:#f4f6f9;font-family:Poppins,Arial,sans-serif}body{background-image:none!important}
        .admin-shell{min-height:100vh;color:#475569}.admin-main{min-width:0;min-height:100vh;margin-left:0;background:#f4f6f9;transition:background .2s}.admin-page{padding:22px;min-height:calc(100vh - 80px)}.admin-topbar,.admin-topbar>div:last-child{flex-wrap:nowrap!important}.admin-topbar .whitespace-nowrap{white-space:nowrap}.admin-topbar label,.admin-topbar button{margin-bottom:0!important}
        .admin-sidebar svg,.admin-topbar svg{width:18px;height:18px;flex:none}.admin-nav-item{display:flex;min-height:42px;align-items:center;gap:12px;margin:3px 0;padding:0 12px;border:0;border-radius:11px;background:transparent;color:#475569;text-decoration:none!important}.admin-nav-item:hover{background:#f1f5f9;color:#0ea5e9}.admin-nav-item.active{background:#0ea5e9;color:#fff;box-shadow:0 5px 12px rgba(14,165,233,.2)}
        .admin-sub-item{display:block;padding:8px 10px;color:#64748b;font-size:12px;text-decoration:none!important}.admin-sub-item:hover,.admin-sub-item.active{color:#0ea5e9;font-weight:600}.admin-icon-button{position:relative;display:flex;width:40px;height:40px;align-items:center;justify-content:center;border:1px solid #dbe2ea;border-radius:50%;background:#eef2f7;color:#64748b}.admin-icon-button:hover{border-color:#0ea5e9;color:#0ea5e9}
        .admin-logout-button{display:flex;width:34px;height:34px;align-items:center;justify-content:center;border:1px solid #fecaca;border-radius:9px;background:#fef2f2;color:#ef4444;transition:.15s}.admin-logout-button:hover{border-color:#ef4444;background:#ef4444;color:#fff}.admin-logout-button svg{width:17px;height:17px}
        .admin-page>.kt-subheader,.admin-page .kt-subheader{display:none!important}.admin-page .kt-container{max-width:none!important;padding-left:0!important;padding-right:0!important}.admin-page #kt_content,.admin-page.kt-content{display:block!important;padding:0!important}.admin-page .kt-portlet{border:1px solid #dbe2ea;border-radius:14px;box-shadow:0 1px 3px rgba(15,23,42,.04)}
        .admin-footer{padding:16px 24px;border-top:1px solid #e2e8f0;background:#fff;color:#94a3b8;font-size:12px;text-align:center}
        html.dark body,html.dark .admin-main{background:#0f172a;color:#cbd5e1}html.dark .admin-page{background:#0f172a}html.dark .admin-sidebar,html.dark .admin-topbar,html.dark .admin-footer{background:#111827!important;border-color:#334155!important}html.dark .admin-nav-item{color:#cbd5e1}html.dark .admin-nav-item:hover{background:#1e293b;color:#38bdf8}html.dark .admin-nav-item.active{background:#0284c7;color:#fff}
        html.dark .admin-logout-button{border-color:#7f1d1d;background:#3f1d25;color:#fca5a5}html.dark .admin-logout-button:hover{background:#dc2626;color:#fff}
        html.dark .admin-page .kt-portlet,html.dark .admin-page .modal-content,html.dark .admin-page .card{border-color:#334155!important;background:#1e293b!important;color:#e2e8f0!important}html.dark .admin-page .kt-portlet__head,html.dark .admin-page .modal-header,html.dark .admin-page .modal-footer{border-color:#334155!important}html.dark .admin-page h1,html.dark .admin-page h2,html.dark .admin-page h3,html.dark .admin-page h4,html.dark .admin-page h5,html.dark .admin-page label,html.dark .admin-page .kt-portlet__head-title{color:#f1f5f9!important}
        html.dark .admin-page .form-control,html.dark .admin-page .select2-selection,html.dark .admin-page table,html.dark .admin-page .dataTables_wrapper{border-color:#475569!important;background:#1e293b!important;color:#cbd5e1!important}html.dark .admin-page table td,html.dark .admin-page table th{border-color:#334155!important;color:#cbd5e1!important}html.dark .admin-icon-button{border-color:#475569;background:#1e293b;color:#cbd5e1}
        @media(min-width:1024px){.admin-main{margin-left:256px}.admin-page{padding:24px}.admin-sidebar{transform:translateX(0)!important}}
        @media(max-width:1023px){.admin-sidebar.sidebar-open{transform:translateX(0)!important}}
    </style>
    @yield('css-stack')
</head>
<body>
<div class="admin-shell">
    @include('partial.admin-sidebar')
    <div class="admin-main">
        @include('partial.admin-navbar')
        <main class="admin-page" id="kt_content">
            @yield('modal')
            @yield('content')
        </main>
        <footer class="admin-footer">{{ now()->year }} &copy; CALTECH PERMISSION STAFF&middot; Permission Staff Application</footer>
    </div>
</div>
@include('layouts.script')
<script>
(function(){
    var root=document.documentElement,sidebar=document.getElementById('adminSidebar'),backdrop=document.getElementById('sidebarBackdrop');
    var toggle=document.getElementById('sidebarToggle'),theme=document.getElementById('themeToggle');
    function closeSidebar(){sidebar.classList.remove('sidebar-open');backdrop.classList.add('hidden')}
    if(toggle)toggle.addEventListener('click',function(){sidebar.classList.toggle('sidebar-open');backdrop.classList.toggle('hidden')});
    if(backdrop)backdrop.addEventListener('click',closeSidebar);
    var master=document.getElementById('masterMenuButton'),submenu=document.getElementById('masterSubmenu'),chevron=document.getElementById('masterChevron');
    if(master)master.addEventListener('click',function(){var closed=submenu.classList.toggle('hidden');master.setAttribute('aria-expanded',String(!closed));chevron.classList.toggle('rotate-180',!closed)});
    function syncTheme(){var dark=root.classList.contains('dark');document.getElementById('themeMoon').classList.toggle('hidden',dark);document.getElementById('themeSun').classList.toggle('hidden',!dark)}
    syncTheme();if(theme)theme.addEventListener('click',function(){root.classList.toggle('dark');localStorage.setItem('admin-theme',root.classList.contains('dark')?'dark':'light');syncTheme()});
}());
</script>
</body>
</html>
