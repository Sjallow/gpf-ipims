<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard') | GPF-IPIMS</title>

    <script>
        (() => {
            const themes = ['navy', 'royal', 'emerald', 'burgundy', 'slate'];
            const storedTheme = localStorage.getItem('gpf-ipims-theme');
            document.documentElement.dataset.theme = themes.includes(storedTheme) ? storedTheme : 'navy';
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-100 text-slate-800 antialiased">

<div class="min-h-screen">

    <!-- Mobile overlay -->
    <div id="sidebar-overlay"
         class="fixed inset-0 z-40 hidden bg-black/50 lg:hidden"
         onclick="toggleSidebar()"></div>

    <!-- Sidebar -->
    <aside id="sidebar"
        class="fixed inset-y-0 left-0 z-50 flex w-72 -translate-x-full flex-col text-white transition-transform duration-300 lg:translate-x-0">

        <!-- Branding -->
        <div class="flex h-20 items-center gap-3 border-b border-white/10 px-6">
            <img src="{{ asset('images/gpf-logo.webp') }}"
                 alt="Gambia Police Force"
                 class="h-12 w-12 rounded-full bg-white object-contain p-1">

            <div>
                <h1 class="text-lg font-bold tracking-wide">GPF-IPIMS</h1>
                <p class="text-xs text-slate-300">Police Information System</p>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 space-y-2 overflow-y-auto px-4 py-6">
            @if (auth()->user()->hasRole('hrm_officer'))
                <p class="mb-3 px-3 text-xs font-semibold uppercase tracking-widest text-slate-400">HRM</p>
                @if (auth()->user()->hasPermission('hrm.view'))
                    <a href="{{ route('admin.hrm.index') }}"
                       class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm transition hover:bg-white/10 hover:text-white
                       {{ request()->routeIs('admin.hrm.*') ? 'bg-[#C49A45] font-semibold text-[#10243A]' : 'text-slate-300' }}">
                        <span>♙</span> Personnel Records
                    </a>
                @endif
            @else

            <p class="mb-3 px-3 text-xs font-semibold uppercase tracking-widest text-slate-400">
                Main Menu
            </p>

            @if (auth()->user()->hasPermission('dashboard.view'))
                <a href="{{ route('dashboard') }}"
                   class="flex items-center gap-3 rounded-lg px-4 py-3 font-semibold transition
                   {{ request()->routeIs('dashboard') ? 'bg-[#C49A45] text-[#10243A]' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                    <span>▦</span>
                    Dashboard
                </a>
            @endif

            <p class="mb-2 mt-8 px-3 text-xs font-semibold uppercase tracking-widest text-slate-400">
                Police Operations
            </p>

            @php
                $navigation = [
                    ['name' => 'Traffic Management', 'permission' => 'traffic.view', 'icon' => '◈'],
                    ['name' => 'Evidence Management', 'permission' => 'evidence.view', 'icon' => '◇'],
                    ['name' => 'Operations', 'permission' => 'operations.view', 'icon' => '◎'],
                ];
            @endphp

            @if (auth()->user()->hasPermission('cases.view'))
                <a href="{{ route('cid.index') }}"
                   class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm transition hover:bg-white/10 hover:text-white
                   {{ request()->routeIs('cid.*') ? 'bg-[#C49A45] font-semibold text-[#10243A]' : 'text-slate-300' }}">
                    <span class="text-lg">⌕</span>
                    CID &amp; Investigations
                </a>
            @endif

            @foreach ($navigation as $item)
                @if (auth()->user()->hasPermission($item['permission']))
                    <a href="#"
                       class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm text-slate-300 transition hover:bg-white/10 hover:text-white">
                        <span class="text-lg">{{ $item['icon'] }}</span>
                        {{ $item['name'] }}
                    </a>
                @endif
            @endforeach

            @if (auth()->user()->hasPermission('piu.view'))
                <div class="space-y-1">
                    <a href="{{ route('piu.headquarters') }}"
                       class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm font-semibold transition hover:bg-white/10 hover:text-white
                       {{ request()->routeIs('piu.*') ? 'text-white' : 'text-slate-300' }}">
                        <span class="text-lg">◆</span>
                        Police Intervention Unit Headquarters
                    </a>
                    <div class="ml-7 space-y-1 border-l border-white/10 pl-3">
                        @if (auth()->user()->hasPermission('piu.dashboard.view'))
                            <a href="{{ route('piu.admin-dashboard') }}"
                               class="block rounded-lg px-3 py-2 text-sm transition hover:bg-white/10 hover:text-white
                               {{ request()->routeIs('piu.admin-dashboard') ? 'bg-[#C49A45] font-semibold text-[#10243A]' : 'text-slate-300' }}">
                                Admin Dashboard
                            </a>
                        @endif
                        @if (auth()->user()->hasPermission('piu.clerk.view'))
                            <a href="{{ route('piu.clerk-office') }}"
                               class="block rounded-lg px-3 py-2 text-sm transition hover:bg-white/10 hover:text-white
                               {{ request()->routeIs('piu.clerk-office') ? 'bg-[#C49A45] font-semibold text-[#10243A]' : 'text-slate-300' }}">
                                Clerk Office
                            </a>
                        @endif
                        @if (auth()->user()->hasPermission('piu.acu.view'))
                            <a href="{{ route('piu.acu') }}"
                               class="block rounded-lg px-3 py-2 text-sm transition hover:bg-white/10 hover:text-white
                               {{ request()->routeIs('piu.acu') ? 'bg-[#C49A45] font-semibold text-[#10243A]' : 'text-slate-300' }}">
                                AntiCrime Unit (ACU)
                            </a>
                        @endif
                        @if (auth()->user()->hasPermission('piu.tsu.view'))
                            <a href="{{ route('piu.tsu') }}"
                               class="block rounded-lg px-3 py-2 text-sm transition hover:bg-white/10 hover:text-white
                               {{ request()->routeIs('piu.tsu') ? 'bg-[#C49A45] font-semibold text-[#10243A]' : 'text-slate-300' }}">
                                Tourism Sector Unit (TSU)
                            </a>
                        @endif
                        @if (auth()->user()->hasPermission('piu.base.view'))
                            <a href="{{ route('piu.base') }}"
                               class="block rounded-lg px-3 py-2 text-sm transition hover:bg-white/10 hover:text-white
                               {{ request()->routeIs('piu.base') ? 'bg-[#C49A45] font-semibold text-[#10243A]' : 'text-slate-300' }}">
                                PIU Base
                            </a>
                        @endif
                    </div>
                </div>
            @endif

            <p class="mb-2 mt-8 px-3 text-xs font-semibold uppercase tracking-widest text-slate-400">
                Administration
            </p>
@if (auth()->user()->hasPermission('regions.view'))
    <a href="{{ route('admin.regions.index') }}"
       class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm transition hover:bg-white/10 hover:text-white
       {{ request()->routeIs('admin.regions.*') ? 'bg-[#C49A45] font-semibold text-[#10243A]' : 'text-slate-300' }}">
        <span>▤</span> Regions
    </a>
@endif
@if (auth()->user()->hasPermission('divisions.view'))
    <a href="{{ route('admin.divisions.index') }}"
       class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm transition hover:bg-white/10 hover:text-white
       {{ request()->routeIs('admin.divisions.*') ? 'bg-[#C49A45] font-semibold text-[#10243A]' : 'text-slate-300' }}">
        <span>▥</span> Divisions
    </a>
@endif
            @if (auth()->user()->hasPermission('departments.view'))
    <a href="{{ route('admin.departments.index') }}"
       class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm transition hover:bg-white/10 hover:text-white
       {{ request()->routeIs('admin.departments.*') ? 'bg-[#C49A45] font-semibold text-[#10243A]' : 'text-slate-300' }}">
        <span>▥</span> Departments
    </a>
@endif

            @if (auth()->user()->hasPermission('hrm.view'))
                <a href="{{ route('admin.hrm.index') }}"
                   class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm transition hover:bg-white/10 hover:text-white
                   {{ request()->routeIs('admin.hrm.*') ? 'bg-[#C49A45] font-semibold text-[#10243A]' : 'text-slate-300' }}">
                    <span>♙</span> HRM
                </a>
            @endif

@if (auth()->user()->hasPermission('stations.view'))
    <div class="space-y-1">
        <div class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm font-semibold text-slate-300">
            <span>⌂</span> Police Stations
        </div>
        <div class="ml-7 space-y-1 border-l border-white/10 pl-3">
            <a href="{{ route('admin.police-stations.index') }}"
               class="block rounded-lg px-3 py-2 text-sm transition hover:bg-white/10 hover:text-white
               {{ request()->routeIs('admin.police-stations.*') ? 'bg-[#C49A45] font-semibold text-[#10243A]' : 'text-slate-300' }}">
                Stations
            </a>
            @if (auth()->user()->hasPermission('charge_office.view'))
                <a href="{{ route('admin.charge-office.index') }}"
                   class="block rounded-lg px-3 py-2 text-sm transition hover:bg-white/10 hover:text-white
                   {{ request()->routeIs('admin.charge-office.*') ? 'bg-[#C49A45] font-semibold text-[#10243A]' : 'text-slate-300' }}">
                    Charge Office (All Stations)
                </a>
            @endif
        </div>
    </div>
@endif

@if (auth()->user()->hasPermission('police_posts.view'))
    <a href="{{ route('admin.police-posts.index') }}"
       class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm transition hover:bg-white/10 hover:text-white
       {{ request()->routeIs('admin.police-posts.*') ? 'bg-[#C49A45] font-semibold text-[#10243A]' : 'text-slate-300' }}">
        <span>⌂</span> Police Posts
    </a>
@endif

            @if (auth()->user()->hasRole('superadmin'))
                <a href="{{ route('admin.users.index') }}"
                   class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm text-slate-300 hover:bg-white/10 hover:text-white">
                    <span>♙</span> User Management
                </a>
            @endif

            @if (auth()->user()->hasPermission('reports.view'))
                <a href="#"
                   class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm text-slate-300 hover:bg-white/10 hover:text-white">
                    <span>▧</span> Reports & Analytics
                </a>
            @endif

            @if (auth()->user()->hasPermission('audit_logs.view'))
                <a href="{{ route('admin.audit-logs.index') }}"
                   class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm text-slate-300 hover:bg-white/10 hover:text-white">
                    <span>◷</span> Audit Logs
                </a>
            @endif
            @endif

        </nav>

        <!-- Sidebar footer -->
        <div class="border-t border-white/10 p-5">
            <p class="text-xs text-slate-400">Gambia Police Force</p>
            <p class="mt-1 text-xs text-slate-500">Secure Institutional Platform</p>
        </div>
    </aside>

    <!-- Main area -->
    <div class="min-h-screen min-w-0 lg:pl-72">

        <!-- Header -->
        <header class="sticky top-0 z-30 flex min-h-20 flex-wrap items-center justify-between gap-3 border-b border-white/10 px-4 py-3 text-white shadow-sm md:px-8">

            <div class="flex items-center gap-4">
                <button onclick="toggleSidebar()"
                    class="rounded-lg border border-white/20 p-2 text-xl text-white lg:hidden">
                    ☰
                </button>

                <div>
                    <h2 class="font-bold text-white">Gambia Police Force</h2>
                    <p class="text-xs text-slate-300">
                        Integrated Police Information Management System
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-4">
                <label class="flex items-center gap-2 rounded-lg border border-white/20 bg-white/10 px-2 py-1.5">
                    <span class="text-xs font-semibold text-slate-200">Theme</span>
                    <select data-theme-selector class="max-w-24 rounded border-0 bg-transparent pr-2 text-xs font-semibold text-white outline-none sm:max-w-none sm:pr-6">
                        <option value="navy">Navy</option>
                        <option value="royal">Royal Blue</option>
                        <option value="emerald">Emerald</option>
                        <option value="burgundy">Burgundy</option>
                        <option value="slate">Slate</option>
                    </select>
                </label>

                <div class="hidden text-right sm:block">
                    <p class="text-sm font-semibold text-white">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-slate-300">Authenticated User</p>
                </div>

                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-[#C49A45] font-bold text-[#10243A]">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="rounded-lg border border-white/20 px-3 py-2 text-sm font-medium text-white hover:bg-white/10">
                        Logout
                    </button>
                </form>

            </div>
        </header>

        <!-- Page content -->
        <main class="min-w-0 overflow-x-hidden p-5 md:p-8">

            <div class="mb-7">
                <p class="text-sm text-slate-500">
                    GPF-IPIMS / @yield('breadcrumb', 'Dashboard')
                </p>

                <h1 class="mt-2 text-2xl font-bold text-[#10243A]">
                    @yield('page-title', 'Dashboard')
                </h1>

                <p class="mt-1 text-sm text-slate-500">
                    @yield('page-description', 'Institutional information and management overview.')
                </p>
            </div>

            @yield('content')

        </main>

        <footer class="border-t border-slate-200 bg-white px-8 py-5 text-center text-xs text-slate-500">
            &copy; {{ date('Y') }} Gambia Police Force. All rights reserved.
            <span class="mx-2">|</span> GPF-IPIMS
        </footer>

    </div>
</div>

<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');

        sidebar.classList.toggle('-translate-x-full');
        overlay.classList.toggle('hidden');
    }
</script>
@stack('scripts')

</body>
</html>
