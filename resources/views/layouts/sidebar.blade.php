<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', 'Tire Management System')</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    </head>
    <body class="min-h-screen bg-slate-50 text-slate-900">
        <div class="flex min-h-screen">
            <!-- Sidebar -->
            <aside id="sidebar" class="fixed left-0 top-0 h-screen w-64 flex-shrink-0 bg-gradient-to-b from-slate-900 to-slate-800 border-r border-slate-700 overflow-y-auto z-30 transition-transform duration-300 -translate-x-full lg:translate-x-0">
                <div class="flex flex-col h-full">
                    <!-- Logo -->
                    <div class="flex items-center justify-center p-6 border-b border-slate-700">
                        <div class="flex flex-col items-center gap-2">
                            <div class="w-12 h-12 bg-gradient-to-br from-blue-400 to-blue-600 rounded-lg flex items-center justify-center text-white font-bold text-xl">
                                T
                            </div>
                            <div class="text-center">
                                <div class="text-xs font-bold text-white tracking-widest">TIRE</div>
                                <div class="text-xs font-semibold text-slate-300">MANAGEMENT</div>
                                <div class="text-xs font-semibold text-slate-300">SYSTEM</div>
                            </div>
                        </div>
                    </div>

                    <!-- Menu -->
                    <nav class="flex-1 px-4 py-6 space-y-1">
                        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-700' }} transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-3m0 0l7-4 7 4M5 9v10a1 1 0 001 1h12a1 1 0 001-1V9m-9 11l4-4m0 0l4 4m-4-4v4" />
                            </svg>
                            <span class="font-medium">Dashboard</span>
                        </a>

                        <a href="{{ route('tire-data') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('tire-data') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-700' }} transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM17 17a2 2 0 11-4 0 2 2 0 014 0zM3 5h2l2 10h8l2-6H7" />
                            </svg>
                            <span class="font-medium">Tire Data</span>
                        </a>

                        <a href="{{ route('lifetime-tires.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('lifetime-tires.index') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-700' }} transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span class="font-medium">Lifetime Tire</span>
                        </a>

                        <a href="/tire-history" class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-300 hover:bg-slate-700 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span class="font-medium">Tire History</span>
                        </a>

                        <a href="/inventory" class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-300 hover:bg-slate-700 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                            </svg>
                            <span class="font-medium">Inventory</span>
                        </a>

                        <a href="/vehicle" class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-300 hover:bg-slate-700 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM17 17a2 2 0 11-4 0 2 2 0 014 0zM3 5h2l2 10h8l2-6H7" />
                            </svg>
                            <span class="font-medium">Vehicle</span>
                        </a>

                        <a href="/maintenance" class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-300 hover:bg-slate-700 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span class="font-medium">Maintenance</span>
                        </a>


                        <a href="/reports" class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-300 hover:bg-slate-700 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                            <span class="font-medium">Reports</span>
                        </a>

                        <!-- Supplier and Settings menu removed -->

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-left flex items-center gap-3 px-4 py-3 rounded-lg text-slate-300 hover:bg-slate-700 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8v8a2 2 0 002 2h6" />
                                </svg>
                                <span class="font-medium">Logout</span>
                            </button>
                        </form>
                    </nav>

                    <!-- Total Unit -->
                    <div class="px-4 py-6 border-t border-slate-700">
                        <p class="text-xs font-semibold text-slate-400 uppercase tracking-widest mb-3">Total Unit</p>
                        <div class="bg-slate-700/50 rounded-lg p-4">
                            <p class="text-2xl font-bold text-white mb-2">18</p>
                            <p class="text-xs text-slate-300">Active Unit</p>
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="px-4 py-3 border-t border-slate-700">
                        <p class="text-xs text-slate-400">© 2025 Tire Management System</p>
                        <p class="text-xs text-slate-500">v1.0.0</p>
                    </div>
                </div>
            </aside>

            <!-- Main Content -->
            <main id="main-content" class="flex-1 transition-all duration-300 w-full lg:ml-64">
                <!-- Header -->
                <header class="bg-white border-b border-slate-200 sticky top-0 z-40">
                    <div class="flex items-center justify-between px-4 sm:px-6 lg:px-8 py-3 sm:py-4">
                        <div class="flex items-center gap-2 sm:gap-4">
                            <button id="sidebar-toggle" type="button" class="lg:hidden text-slate-600 transition hover:text-slate-900 flex-shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                </svg>
                            </button>
                            <h1 class="text-lg sm:text-2xl font-bold text-slate-900 truncate">@yield('header', 'Dashboard')</h1>
                        </div>

                        <div class="hidden sm:flex items-center gap-2 sm:gap-4">
                            <a href="{{ route('dashboard') }}" class="hidden sm:inline-flex items-center gap-2 rounded-full border border-slate-200 bg-slate-50 px-3 sm:px-4 py-2 text-xs sm:text-sm font-semibold text-slate-700 transition hover:bg-slate-100 hover:text-slate-900">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M13 5v6h6" />
                                </svg>
                                <span class="hidden md:inline">Dashboard</span>
                            </a>

                            <!-- Date Range - Hidden on mobile -->
                            <div class="hidden md:flex items-center gap-2 text-xs md:text-sm text-slate-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <span class="hidden lg:inline">01 Jun 2025 - 30 Jun 2025</span>
                            </div>

                            <!-- Profile - Simplified on mobile -->
                            <div class="flex items-center gap-2 sm:gap-3 pl-2 sm:pl-4 md:pl-6 border-l border-slate-200">
                                <div class="hidden sm:block text-right">
                                    <p class="text-xs sm:text-sm font-semibold text-slate-900">Admin</p>
                                    <p class="text-xs text-slate-500 hidden md:block">Administrator</p>
                                </div>
                                <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center text-white font-bold text-sm">
                                    A
                                </div>
                            </div>
                        </div>
                    </div>
                </header>

                <!-- Page Content -->
                <div class="px-4 sm:px-6 lg:px-8 py-4 sm:py-6 lg:py-8">
                    @yield('content')
                </div>
            </main>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const sidebar = document.getElementById('sidebar');
                const mainContent = document.getElementById('main-content');
                const toggleButton = document.getElementById('sidebar-toggle');

                if (!sidebar || !mainContent || !toggleButton) {
                    return;
                }

                const toggleSidebar = () => {
                    sidebar.classList.toggle('-translate-x-full');
                };

                // Auto-hide sidebar when window is resized to lg or larger
                const handleResize = () => {
                    if (window.innerWidth >= 1024) {
                        sidebar.classList.remove('-translate-x-full');
                    }
                };
                window.addEventListener('resize', handleResize);

                toggleButton.addEventListener('click', toggleSidebar);

                const sidebarLinks = sidebar.querySelectorAll('a, button');
                sidebarLinks.forEach((link) => {
                    link.addEventListener('click', () => {
                        if (window.innerWidth < 1024) {
                            sidebar.classList.add('-translate-x-full');
                        }
                    });
                });
            });
        </script>
    </body>
</html>
