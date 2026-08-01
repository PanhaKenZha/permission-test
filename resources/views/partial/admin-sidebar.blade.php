@php
    $masterOpen = request()->routeIs('permission-type*', 'divisi*', 'employee*', 'head*');
@endphp
<aside id="adminSidebar" class="admin-sidebar fixed inset-y-0 left-0 z-50 flex w-64 -translate-x-full flex-col border-r border-gray-200 bg-white transition-transform duration-200 lg:translate-x-0 dark:border-gray-700 dark:bg-gray-900">
    <div class="flex h-20 items-center px-7">
        <img src="{{ asset('images/caltechlogo.png') }}" alt="Caltech Permission Staff" class="h-12 w-44 object-contain">
    </div>
    <nav class="flex-1 overflow-y-auto px-3 py-3 text-sm">
        <a href="{{ route('dashboard') }}" class="admin-nav-item {{ request()->routeIs('dashboard*') ? 'active' : '' }}">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h6v6h-6z" stroke-width="1.7"/></svg><span>Dashboard</span>
        </a>
        <a href="{{ route('approval') }}" class="admin-nav-item {{ request()->routeIs('approval*') ? 'active' : '' }}">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M12 3l7 3v5c0 4.5-2.8 8-7 10-4.2-2-7-5.5-7-10V6zM9 12l2 2 4-4"/></svg><span>Approval</span>
        </a>
        <a href="{{ route('request-permission') }}" class="admin-nav-item {{ request()->routeIs('request-permission', 'logpermissionajax') ? 'active' : '' }}">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M4 12a8 8 0 108-8M4 4v5h5M12 7v5l3 2"/></svg><span>Log History</span>
        </a>

        <button id="masterMenuButton" type="button" class="admin-nav-item w-full {{ $masterOpen ? 'active' : '' }}" aria-expanded="{{ $masterOpen ? 'true' : 'false' }}">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><ellipse cx="12" cy="6" rx="7" ry="3" stroke-width="1.7"/><path d="M5 6v6c0 1.7 3.1 3 7 3s7-1.3 7-3V6M5 12v6c0 1.7 3.1 3 7 3s7-1.3 7-3v-6" stroke-width="1.7"/></svg>
            <span class="flex-1 text-left">Master Data</span><svg id="masterChevron" class="h-3 w-3 transition-transform {{ $masterOpen ? 'rotate-180' : '' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 9l6 6 6-6"/></svg>
        </button>
        <div id="masterSubmenu" class="ml-9 border-l border-gray-300 pl-3 dark:border-gray-700 {{ $masterOpen ? '' : 'hidden' }}">
            <a class="admin-sub-item {{ request()->routeIs('permission-type*') ? 'active' : '' }}" href="{{ route('permission-type') }}">Permit Type</a>
            <a class="admin-sub-item {{ request()->routeIs('divisi*') ? 'active' : '' }}" href="{{ route('divisi') }}">Divisions</a>
            <a class="admin-sub-item {{ request()->routeIs('employee*') ? 'active' : '' }}" href="{{ route('employee') }}">Employees</a>
            <a class="admin-sub-item {{ request()->routeIs('head*') ? 'active' : '' }}" href="{{ route('head') }}">Admin &amp; Head</a>
        </div>
        <a href="{{ route('announcement') }}" class="admin-nav-item mt-2 {{ request()->routeIs('announcement*') ? 'active' : '' }}">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M4 13h3l9 5V6l-9 5H4zM7 13v5M19 9a4 4 0 010 6"/></svg><span>Announcement</span>
        </a>
    </nav>
    <div class="border-t border-gray-200 p-4 dark:border-gray-700">
        <div class="flex items-center gap-3">
            <span class="flex h-9 w-9 items-center justify-center rounded-full bg-blue-100 font-semibold text-blue-600">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
            <div class="min-w-0 flex-1"><p class="m-0 truncate text-sm font-semibold text-gray-800 dark:text-gray-100">{{ Auth::user()->name }}</p><p class="m-0 text-xs capitalize text-gray-500">{{ Auth::user()->role }}</p></div>
            <form method="POST" action="{{ route('logout') }}" class="m-0">
                @csrf
                <button type="submit" class="admin-logout-button" title="Logout" aria-label="Logout">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10 17l5-5-5-5M15 12H3M14 4h5a2 2 0 012 2v12a2 2 0 01-2 2h-5"/></svg>
                </button>
            </form>
        </div>
    </div>
</aside>
<div id="sidebarBackdrop" class="fixed inset-0 z-40 hidden bg-gray-900 bg-opacity-50 lg:hidden"></div>
