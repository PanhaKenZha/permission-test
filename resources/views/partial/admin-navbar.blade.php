@php
    $pageTitle = 'Admin Dashboard';
    if (request()->routeIs('request-permission*')) $pageTitle = 'Log History';
    elseif (request()->routeIs('permission-type*')) $pageTitle = 'Permit Types';
    elseif (request()->routeIs('divisi*')) $pageTitle = 'Divisions';
    elseif (request()->routeIs('employee*')) $pageTitle = 'Employees';
    elseif (request()->routeIs('head*')) $pageTitle = 'Admin & Head';
    elseif (request()->routeIs('announcement*')) $pageTitle = 'Announcements';
@endphp
<header class="admin-topbar sticky top-0 z-30 flex h-20 items-center justify-between border-b border-gray-200 bg-white px-4 lg:px-7 dark:border-gray-700 dark:bg-gray-900">
    <div class="flex min-w-0 items-center gap-3">
        <button id="sidebarToggle" type="button" class="admin-icon-button lg:hidden" aria-label="Open menu"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-width="2" d="M4 7h16M4 12h16M4 17h16"/></svg></button>
        <div><h1 class="m-0 truncate text-xl font-semibold text-gray-700 dark:text-gray-100">{{ $pageTitle }}</h1><p class="m-0 hidden text-xs text-gray-500 sm:block">Welcome back, here's what's happening today.</p></div>
    </div>
    <div class="flex items-center gap-2">
        <label class="hidden h-10 items-center rounded-xl border border-gray-200 bg-gray-100 px-3 md:flex dark:border-gray-700 dark:bg-gray-800">
            <svg class="mr-2 h-4 w-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/></svg>
            <input id="adminGlobalSearch" type="search" placeholder="Search..." class="w-36 border-0 bg-transparent text-sm text-gray-700 outline-none dark:text-gray-200">
        </label>
        <div class="hidden h-10 items-center rounded-xl border border-gray-200 bg-gray-100 px-3 text-sm text-gray-600 sm:flex dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300">
            <svg class="mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M8 3v4M16 3v4M3 10h18"/></svg>{{ now()->format('M d, Y') }}
        </div>
        <button type="button" class="admin-icon-button" aria-label="Notifications"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M18 8a6 6 0 00-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4"/></svg><span class="absolute right-2 top-2 h-2 w-2 rounded-full bg-red-500"></span></button>
        <button id="themeToggle" type="button" class="admin-icon-button" aria-label="Toggle dark mode"><svg id="themeMoon" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M20 15.5A8.5 8.5 0 018.5 4 8.5 8.5 0 1020 15.5z"/></svg><svg id="themeSun" class="hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg></button>
    </div>
</header>
