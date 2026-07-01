@extends('layouts.sidebar')

@section('title', 'Dashboard')
@section('header', 'Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Metric Cards Row 1 -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-3 sm:gap-4">
        <!-- Total Tire -->
        <div class="rounded-lg bg-white p-3 sm:p-4 shadow-sm border border-slate-200">
            <div class="flex items-start justify-between gap-2">
                <div>
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-widest line-clamp-2">Total Tire</p>
                    <p class="mt-2 text-xl sm:text-2xl font-bold text-slate-900">1,245</p>
                    <p class="text-xs text-slate-500">All Unit</p>
                </div>
                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM17 17a2 2 0 11-4 0 2 2 0 014 0zM3 5h2l2 10h8l2-6H7" />
                    </svg>
                </div>
            </div>
            <div class="mt-4 h-12">
                <canvas id="trendTotal"></canvas>
            </div>
            <div class="mt-2 flex items-center gap-1 text-xs">
                <span class="text-blue-600 font-semibold">↑ 12.5%</span>
                <span class="text-slate-500">vs last month</span>
            </div>
        </div>

        <!-- Active Tire -->
        <div class="rounded-lg bg-white p-3 sm:p-4 shadow-sm border border-slate-200">
            <div class="flex items-start justify-between gap-2">
                <div>
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-widest line-clamp-2">Active Tire</p>
                    <p class="mt-2 text-xl sm:text-2xl font-bold text-slate-900">1,103</p>
                    <p class="text-xs text-slate-500">In Operation</p>
                </div>
                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-green-100 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <div class="mt-4 h-12">
                <canvas id="trendActive"></canvas>
            </div>
            <div class="mt-2 flex items-center gap-1 text-xs">
                <span class="text-green-600 font-semibold">↑ 8.7%</span>
                <span class="text-slate-500">vs last month</span>
            </div>
        </div>

        <!-- Scrap Tire -->
        <div class="rounded-lg bg-white p-3 sm:p-4 shadow-sm border border-slate-200">
            <div class="flex items-start justify-between gap-2">
                <div>
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-widest line-clamp-2">Scrap Tire</p>
                    <p class="mt-2 text-xl sm:text-2xl font-bold text-slate-900">42</p>
                    <p class="text-xs text-slate-500">Not Usable</p>
                </div>
                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-orange-100 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4v2m0 4v2M6 9a6 6 0 1112 0 6 6 0 01-12 0z" />
                    </svg>
                </div>
            </div>
            <div class="mt-4 h-12">
                <canvas id="trendScrap"></canvas>
            </div>
            <div class="mt-2 flex items-center gap-1 text-xs">
                <span class="text-orange-600 font-semibold">↓ 4.3%</span>
                <span class="text-slate-500">vs last month</span>
            </div>
        </div>

        <!-- Total Asset Value -->
        <div class="rounded-lg bg-white p-3 sm:p-4 shadow-sm border border-slate-200">
            <div class="flex items-start justify-between gap-2">
                <div>
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-widest line-clamp-3">Total Asset Value</p>
                    <p class="mt-2 text-xl sm:text-2xl font-bold text-slate-900">Rp 2.34 M</p>
                    <p class="text-xs text-slate-500">Total Value</p>
                </div>
                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-purple-100 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <div class="mt-4 h-12">
                <canvas id="trendAsset"></canvas>
            </div>
            <div class="mt-2 flex items-center gap-1 text-xs">
                <span class="text-purple-600 font-semibold">↑ 15.2%</span>
                <span class="text-slate-500">vs last month</span>
            </div>
        </div>

        <!-- Avg Lifetime -->
        <div class="rounded-lg bg-white p-3 sm:p-4 shadow-sm border border-slate-200">
            <div class="flex items-start justify-between gap-2">
                <div>
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-widest line-clamp-2">Avg Lifetime</p>
                    <p class="mt-2 text-xl sm:text-2xl font-bold text-slate-900">6,250</p>
                    <p class="text-xs text-slate-500">Hours</p>
                </div>
                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-cyan-100 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <div class="mt-4 h-12">
                <canvas id="trendLifetime"></canvas>
            </div>
            <div class="mt-2 flex items-center gap-1 text-xs">
                <span class="text-cyan-600 font-semibold">↑ 6.1%</span>
                <span class="text-slate-500">vs last month</span>
            </div>
        </div>

        <!-- Avg Cost / Hour -->
        <div class="rounded-lg bg-white p-3 sm:p-4 shadow-sm border border-slate-200">
            <div class="flex items-start justify-between gap-2">
                <div>
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-widest line-clamp-3">Avg Cost / Hour</p>
                    <p class="mt-2 text-xl sm:text-2xl font-bold text-slate-900">Rp 185</p>
                    <p class="text-xs text-slate-500">Cost Efficiency</p>
                </div>
                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>
            </div>
            <div class="mt-4 h-12">
                <canvas id="trendCost"></canvas>
            </div>
            <div class="mt-2 flex items-center gap-1 text-xs">
                <span class="text-blue-600 font-semibold">↑ 2.8%</span>
                <span class="text-slate-500">vs last month</span>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="grid grid-cols-1 gap-3 sm:gap-4 lg:grid-cols-2">
        <!-- Lifetime Tire Trend Chart -->
        <div class="rounded-lg bg-white p-4 sm:p-6 shadow-sm border border-slate-200">
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 mb-4">
                <h3 class="text-xs sm:text-sm font-semibold text-slate-900 line-clamp-2">LIFETIME TIRE TREND (HOURS)</h3>
                <select class="text-xs text-slate-600 border border-slate-200 rounded px-2 py-1">
                    <option>Monthly</option>
                    <option>Quarterly</option>
                    <option>Yearly</option>
                </select>
            </div>
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-2 sm:gap-4 mb-4 text-xs">
                <div class="flex items-center gap-1">
                    <div class="w-3 h-3 rounded-full bg-blue-500"></div>
                    <span class="text-slate-600">Plan Lifetime</span>
                </div>
                <div class="flex items-center gap-1">
                    <div class="w-3 h-3 rounded-full bg-green-500"></div>
                    <span class="text-slate-600">Actual Lifetime</span>
                </div>
            </div>
            <div class="w-full h-48 sm:h-64">
                <canvas id="lifetimeTrendChart" class="w-full h-full"></canvas>
            </div>
        </div>

        <!-- Tire Status Distribution + Top Brand Performance -->
        <div class="space-y-3 sm:space-y-4">
            <!-- Tire Status Distribution -->
            <div class="rounded-lg bg-white p-4 sm:p-6 shadow-sm border border-slate-200">
                <h3 class="text-xs sm:text-sm font-semibold text-slate-900 mb-4">TIRE STATUS DISTRIBUTION</h3>
                <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div class="w-20 h-20 sm:w-24 sm:h-24">
                        <canvas id="tireStatusChart"></canvas>
                    </div>
                    <div class="space-y-2 text-xs">
                        <div class="flex items-center gap-2">
                            <div class="w-3 h-3 rounded-full bg-green-500"></div>
                            <span class="text-slate-600">Active</span>
                            <span class="font-semibold text-slate-900">82% (1,103)</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="w-3 h-3 rounded-full bg-yellow-400"></div>
                            <span class="text-slate-600">Repair</span>
                            <span class="font-semibold text-slate-900">10% (120)</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="w-3 h-3 rounded-full bg-red-500"></div>
                            <span class="text-slate-600">Scrap</span>
                            <span class="font-semibold text-slate-900">8% (42)</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Brand Performance Chart -->
    <div class="rounded-lg bg-white p-4 sm:p-6 shadow-sm border border-slate-200">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 mb-4">
            <h3 class="text-xs sm:text-sm font-semibold text-slate-900 line-clamp-2">TOP BRAND PERFORMANCE (AVG LIFETIME)</h3>
            <a href="#" class="text-xs text-blue-600 hover:text-blue-700 font-semibold whitespace-nowrap">View All</a>
        </div>
        <div class="w-full h-40 sm:h-48">
            <canvas id="brandPerformanceChart" class="w-full h-full"></canvas>
        </div>
    </div>

    <!-- Recent Tire Data Table -->
    <div class="rounded-lg bg-white shadow-sm border border-slate-200 overflow-hidden">
        <div class="p-4 sm:p-6 border-b border-slate-200">
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
                <h3 class="text-xs sm:text-sm font-semibold text-slate-900">RECENT TIRE DATA</h3>
                <button class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-3 sm:px-4 py-2 text-xs font-semibold text-white hover:bg-blue-700 w-full sm:w-auto justify-center sm:justify-start">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span>Export</span>
                </button>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-xs text-left">
                <thead class="bg-slate-50 text-slate-600 font-semibold uppercase tracking-wide text-xs">
                    <tr>
                        <th class="px-4 sm:px-6 py-3 whitespace-nowrap">Unit</th>
                        <th class="px-4 sm:px-6 py-3 whitespace-nowrap">Position</th>
                        <th class="px-4 sm:px-6 py-3 whitespace-nowrap hidden sm:table-cell">Serial Number</th>
                        <th class="px-4 sm:px-6 py-3 whitespace-nowrap hidden md:table-cell">Brand</th>
                        <th class="px-4 sm:px-6 py-3 whitespace-nowrap hidden lg:table-cell">Size</th>
                        <th class="px-4 sm:px-6 py-3 whitespace-nowrap hidden xl:table-cell">Pattern</th>
                        <th class="px-4 sm:px-6 py-3 whitespace-nowrap hidden lg:table-cell">Install Date</th>
                        <th class="px-4 sm:px-6 py-3 whitespace-nowrap">Actual Lifetime (Hrs)</th>
                        <th class="px-4 sm:px-6 py-3 whitespace-nowrap">Status</th>
                        <th class="px-4 sm:px-6 py-3 whitespace-nowrap hidden sm:table-cell">Condition</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white text-slate-700">
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 sm:px-6 py-4 font-semibold whitespace-nowrap text-xs sm:text-sm">HD78-07</td>
                        <td class="px-4 sm:px-6 py-4 whitespace-nowrap text-xs sm:text-sm">FL</td>
                        <td class="px-4 sm:px-6 py-4 whitespace-nowrap hidden sm:table-cell text-xs">TR0001</td>
                        <td class="px-4 sm:px-6 py-4 whitespace-nowrap hidden md:table-cell text-xs">Bridgestone</td>
                        <td class="px-4 sm:px-6 py-4 whitespace-nowrap hidden lg:table-cell text-xs">24.00R35</td>
                        <td class="px-4 sm:px-6 py-4 whitespace-nowrap hidden xl:table-cell text-xs">V/JT</td>
                        <td class="px-4 sm:px-6 py-4 whitespace-nowrap hidden lg:table-cell text-xs">15 Jan 2025</td>
                        <td class="px-4 sm:px-6 py-4 whitespace-nowrap text-xs sm:text-sm">7,120</td>
                        <td class="px-4 sm:px-6 py-4 whitespace-nowrap"><span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">● Active</span></td>
                        <td class="px-4 sm:px-6 py-4 whitespace-nowrap hidden sm:table-cell"><span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">● Good</span></td>
                    </tr>
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 sm:px-6 py-4 font-semibold whitespace-nowrap text-xs sm:text-sm">HD78-07</td>
                        <td class="px-4 sm:px-6 py-4 whitespace-nowrap text-xs sm:text-sm">FR</td>
                        <td class="px-4 sm:px-6 py-4 whitespace-nowrap hidden sm:table-cell text-xs">TR0002</td>
                        <td class="px-4 sm:px-6 py-4 whitespace-nowrap hidden md:table-cell text-xs">Michelin</td>
                        <td class="px-4 sm:px-6 py-4 whitespace-nowrap hidden lg:table-cell text-xs">24.00R35</td>
                        <td class="px-4 sm:px-6 py-4 whitespace-nowrap hidden xl:table-cell text-xs">XHA2</td>
                        <td class="px-4 sm:px-6 py-4 whitespace-nowrap hidden lg:table-cell text-xs">15 Jan 2025</td>
                        <td class="px-4 sm:px-6 py-4 whitespace-nowrap text-xs sm:text-sm">6,890</td>
                        <td class="px-4 sm:px-6 py-4 whitespace-nowrap"><span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">● Active</span></td>
                        <td class="px-4 sm:px-6 py-4 whitespace-nowrap hidden sm:table-cell"><span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">● Good</span></td>
                    </tr>
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 sm:px-6 py-4 font-semibold whitespace-nowrap text-xs sm:text-sm">HD78-08</td>
                        <td class="px-4 sm:px-6 py-4 whitespace-nowrap text-xs sm:text-sm">RL</td>
                        <td class="px-4 sm:px-6 py-4 whitespace-nowrap hidden sm:table-cell text-xs">TR0003</td>
                        <td class="px-4 sm:px-6 py-4 whitespace-nowrap hidden md:table-cell text-xs">Goodyear</td>
                        <td class="px-4 sm:px-6 py-4 whitespace-nowrap hidden lg:table-cell text-xs">24.00R35</td>
                        <td class="px-4 sm:px-6 py-4 whitespace-nowrap hidden xl:table-cell text-xs">RT-3D</td>
                        <td class="px-4 sm:px-6 py-4 whitespace-nowrap hidden lg:table-cell text-xs">10 Feb 2025</td>
                        <td class="px-4 sm:px-6 py-4 whitespace-nowrap text-xs sm:text-sm">5,540</td>
                        <td class="px-4 sm:px-6 py-4 whitespace-nowrap"><span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700">● Repair</span></td>
                        <td class="px-4 sm:px-6 py-4 whitespace-nowrap hidden sm:table-cell"><span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700">● Fair</span></td>
                    </tr>
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 sm:px-6 py-4 font-semibold whitespace-nowrap text-xs sm:text-sm">HD78-08</td>
                        <td class="px-4 sm:px-6 py-4 whitespace-nowrap text-xs sm:text-sm">RR</td>
                        <td class="px-4 sm:px-6 py-4 whitespace-nowrap hidden sm:table-cell text-xs">TR0004</td>
                        <td class="px-4 sm:px-6 py-4 whitespace-nowrap hidden md:table-cell text-xs">Triangle</td>
                        <td class="px-4 sm:px-6 py-4 whitespace-nowrap hidden lg:table-cell text-xs">24.00R35</td>
                        <td class="px-4 sm:px-6 py-4 whitespace-nowrap hidden xl:table-cell text-xs">TR598S</td>
                        <td class="px-4 sm:px-6 py-4 whitespace-nowrap hidden lg:table-cell text-xs">10 Feb 2025</td>
                        <td class="px-4 sm:px-6 py-4 whitespace-nowrap text-xs sm:text-sm">4,980</td>
                        <td class="px-4 sm:px-6 py-4 whitespace-nowrap"><span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">● Scrap</span></td>
                        <td class="px-4 sm:px-6 py-4 whitespace-nowrap hidden sm:table-cell"><span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">● Bad</span></td>
                    </tr>
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 sm:px-6 py-4 font-semibold whitespace-nowrap text-xs sm:text-sm">HD78-09</td>
                        <td class="px-4 sm:px-6 py-4 whitespace-nowrap text-xs sm:text-sm">FL</td>
                        <td class="px-4 sm:px-6 py-4 whitespace-nowrap hidden sm:table-cell text-xs">TR0005</td>
                        <td class="px-4 sm:px-6 py-4 whitespace-nowrap hidden md:table-cell text-xs">Yokohama</td>
                        <td class="px-4 sm:px-6 py-4 whitespace-nowrap hidden lg:table-cell text-xs">24.00R35</td>
                        <td class="px-4 sm:px-6 py-4 whitespace-nowrap hidden xl:table-cell text-xs">RB31</td>
                        <td class="px-4 sm:px-6 py-4 whitespace-nowrap hidden lg:table-cell text-xs">12 Mar 2025</td>
                        <td class="px-4 sm:px-6 py-4 whitespace-nowrap text-xs sm:text-sm">6,250</td>
                        <td class="px-4 sm:px-6 py-4 whitespace-nowrap"><span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">● Active</span></td>
                        <td class="px-4 sm:px-6 py-4 whitespace-nowrap hidden sm:table-cell"><span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">● Good</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 bg-slate-50 px-4 sm:px-6 py-3 sm:py-4 text-xs text-slate-600">
            <span class="order-2 sm:order-1">Showing 1 to 5 of 1,245 entries</span>
            <div class="flex gap-1 order-1 sm:order-2">
                <button class="px-2 py-1 rounded border border-slate-300 hover:bg-slate-100">←</button>
                <button class="px-2 py-1 rounded bg-blue-600 text-white font-semibold">1</button>
                <button class="px-2 py-1 rounded border border-slate-300 hover:bg-slate-100">2</button>
                <button class="px-2 py-1 rounded border border-slate-300 hover:bg-slate-100">3</button>
                <button class="px-2 py-1 rounded border border-slate-300 hover:bg-slate-100 hidden sm:block">249</button>
                <button class="px-2 py-1 rounded border border-slate-300 hover:bg-slate-100">→</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Trend mini charts
    const trendCtx = (id) => document.getElementById(id).getContext('2d');
    
    // Simple trend charts
    [
        { id: 'trendTotal', color: 'rgb(59, 130, 246)' },
        { id: 'trendActive', color: 'rgb(34, 197, 94)' },
        { id: 'trendScrap', color: 'rgb(234, 88, 12)' },
        { id: 'trendAsset', color: 'rgb(147, 51, 234)' },
        { id: 'trendLifetime', color: 'rgb(6, 182, 212)' },
        { id: 'trendCost', color: 'rgb(59, 130, 246)' },
    ].forEach(item => {
        new Chart(trendCtx(item.id), {
            type: 'line',
            data: {
                labels: ['', '', '', ''],
                datasets: [{
                    data: [100, 120, 110, 130],
                    borderColor: item.color,
                    backgroundColor: item.color + '15',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 0,
                    pointHoverRadius: 0,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { display: false },
                    y: { display: false }
                }
            }
        });
    });

    // Lifetime Tire Trend Chart
    new Chart(trendCtx('lifetimeTrendChart'), {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            datasets: [
                {
                    label: 'Plan Lifetime',
                    data: [4500, 5000, 5200, 5500, 5800, 6000],
                    borderColor: 'rgb(59, 130, 246)',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    borderWidth: 2,
                    tension: 0.4,
                    fill: true,
                },
                {
                    label: 'Actual Lifetime',
                    data: [3200, 4000, 4500, 4800, 5500, 6200],
                    borderColor: 'rgb(34, 197, 94)',
                    backgroundColor: 'rgba(34, 197, 94, 0.1)',
                    borderWidth: 2,
                    tension: 0.4,
                    fill: true,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    max: 7000,
                    ticks: {
                        callback: function(value) {
                            return value + 'K';
                        }
                    }
                }
            }
        }
    });

    // Tire Status Distribution Pie Chart
    new Chart(trendCtx('tireStatusChart'), {
        type: 'doughnut',
        data: {
            labels: ['Active', 'Repair', 'Scrap'],
            datasets: [{
                data: [1103, 120, 42],
                backgroundColor: [
                    'rgb(34, 197, 94)',
                    'rgb(250, 204, 21)',
                    'rgb(239, 68, 68)'
                ],
                borderColor: '#fff',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            }
        }
    });

    // Top Brand Performance Chart
    new Chart(trendCtx('brandPerformanceChart'), {
        type: 'bar',
        data: {
            labels: ['Bridgestone', 'Michelin', 'Goodyear', 'Yokohama', 'Triangle'],
            datasets: [{
                label: 'Average Lifetime (Hours)',
                data: [7200, 6900, 6400, 6100, 5700],
                backgroundColor: [
                    'rgb(59, 130, 246)',
                    'rgb(99, 102, 241)',
                    'rgb(139, 92, 246)',
                    'rgb(168, 85, 247)',
                    'rgb(192, 88, 243)',
                ],
                borderRadius: 4,
                borderSkipped: false,
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                x: {
                    beginAtZero: true,
                    max: 8000,
                    ticks: {
                        callback: function(value) {
                            return value + ' Hrs';
                        }
                    }
                }
            }
        }
    });
});
</script>
@endsection
