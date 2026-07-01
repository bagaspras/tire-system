@extends('layouts.sidebar')

@section('title', 'Lifetime Tire')
@section('header', 'Lifetime Tire')

@section('content')
    <div class="space-y-6">
        <header class="rounded-3xl border border-slate-200/80 bg-white/80 p-6 shadow-[0_20px_60px_-30px_rgba(37,99,235,0.35)] backdrop-blur">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                <div class="space-y-3">
                    <div class="inline-flex items-center gap-2 rounded-full border border-blue-500/20 bg-blue-50 px-3 py-1 text-sm font-medium text-blue-700">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3M4 11h16M6 7h12a2 2 0 012 2v8a2 2 0 01-2 2H6a2 2 0 01-2-2V9a2 2 0 012-2z" />
                        </svg>
                        Mine Fleet Management System
                    </div>
                    <div>
                        <h1 class="text-3xl font-semibold tracking-tight text-slate-900">Lifetime Tire</h1>
                        <p class="mt-2 max-w-2xl text-sm text-slate-600">Fleet tire health, remaining value, and retirement performance for every haul unit.</p>
                    </div>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-slate-950 px-5 py-4 text-white shadow-lg">
                    <p class="text-xs uppercase tracking-[0.35em] text-slate-400">Live Overview</p>
                    <p class="mt-2 text-2xl font-semibold">{{ number_format($summary['total_tires']) }} Tires</p>
                </div>
            </div>
        </header>

        @if(session('success'))
            <section class="rounded-3xl border border-emerald-200 bg-emerald-50 p-4 shadow-sm">
                <p class="text-sm font-medium text-emerald-800">{{ session('success') }}</p>
            </section>
        @endif

        @if($errors->any())
            <section class="rounded-3xl border border-rose-200 bg-rose-50 p-4 shadow-sm">
                <p class="mb-2 text-sm font-semibold text-rose-700">Periksa kembali data form berikut:</p>
                <ul class="list-disc space-y-1 pl-5 text-sm text-rose-700">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </section>
        @endif

        <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-slate-900">Submit Data Lifetime Tire</h2>
                    <p class="text-sm text-slate-500">Masukkan data ban baru dengan merek, ukuran, pattern, unit, dan actual lifetime.</p>
                </div>
                <span class="inline-flex items-center rounded-full bg-blue-50 px-3 py-1 text-sm font-semibold text-blue-700">Add New</span>
            </div>

            <form method="POST" action="{{ route('lifetime-tires.store') }}" class="grid gap-4 lg:grid-cols-6">
                @csrf

                <label class="block lg:col-span-2">
                    <span class="mb-1 block text-sm font-medium text-slate-600">Unit</span>
                    <input type="text" name="unit" value="{{ old('unit') }}" placeholder="Unit" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:bg-white">
                </label>

                <label class="block lg:col-span-2">
                    <span class="mb-1 block text-sm font-medium text-slate-600">Merk</span>
                    <input type="text" name="merk" value="{{ old('merk') }}" placeholder="Merk" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:bg-white">
                </label>

                <label class="block lg:col-span-2">
                    <span class="mb-1 block text-sm font-medium text-slate-600">Serial Number</span>
                    <input type="text" name="serial_number" value="{{ old('serial_number') }}" placeholder="Serial Number" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:bg-white">
                </label>

                <label class="block lg:col-span-2">
                    <span class="mb-1 block text-sm font-medium text-slate-600">Pattern</span>
                    <input type="text" name="pattern" value="{{ old('pattern') }}" placeholder="Pattern" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:bg-white">
                </label>

                <label class="block lg:col-span-2">
                    <span class="mb-1 block text-sm font-medium text-slate-600">Size</span>
                    <input type="text" name="size" value="{{ old('size') }}" placeholder="Size" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:bg-white">
                </label>

                <label class="block lg:col-span-2">
                    <span class="mb-1 block text-sm font-medium text-slate-600">Actual Lifetime</span>
                    <input type="number" step="0.1" name="actual_lifetime" value="{{ old('actual_lifetime') }}" placeholder="Actual Lifetime" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:bg-white">
                </label>

                <label class="block lg:col-span-2">
                    <span class="mb-1 block text-sm font-medium text-slate-600">Plan Lifetime (Optional)</span>
                    <input type="number" step="0.1" name="plan_lifetime" value="{{ old('plan_lifetime') }}" placeholder="Plan Lifetime" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:bg-white">
                </label>

                <label class="block lg:col-span-2">
                    <span class="mb-1 block text-sm font-medium text-slate-600">Actual Cost/Hours</span>
                    <input type="number" step="0.01" name="actual_cost_hours" value="{{ old('actual_cost_hours') }}" placeholder="Actual Cost/Hours" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:bg-white">
                </label>

                <label class="block lg:col-span-2">
                    <span class="mb-1 block text-sm font-medium text-slate-600">Plan Cost/Hours</span>
                    <input type="number" step="0.01" name="plan_cost_hours" value="{{ old('plan_cost_hours') }}" placeholder="Plan Cost/Hours" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:bg-white">
                </label>

                <label class="block lg:col-span-2">
                    <span class="mb-1 block text-sm font-medium text-slate-600">Total Cost</span>
                    <input type="number" step="0.01" name="total_cost" value="{{ old('total_cost') }}" placeholder="Total Cost" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:bg-white">
                </label>

                <label class="block lg:col-span-2">
                    <span class="mb-1 block text-sm font-medium text-slate-600">Original Tread</span>
                    <input type="number" step="0.1" name="original_tread" value="{{ old('original_tread') }}" placeholder="Original Tread" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:bg-white">
                </label>

                <label class="block lg:col-span-2">
                    <span class="mb-1 block text-sm font-medium text-slate-600">Original Tread Cost</span>
                    <input type="number" step="0.01" name="original_tread_cost" value="{{ old('original_tread_cost') }}" placeholder="Original Tread Cost" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:bg-white">
                </label>

                <label class="block lg:col-span-2">
                    <span class="mb-1 block text-sm font-medium text-slate-600">Remaining Tread</span>
                    <input type="number" step="0.1" name="remaining_tread" value="{{ old('remaining_tread') }}" placeholder="Remaining Tread" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:bg-white">
                </label>

                <label class="block lg:col-span-2">
                    <span class="mb-1 block text-sm font-medium text-slate-600">Tread Used</span>
                    <input type="number" step="0.1" name="tread_used" value="{{ old('tread_used') }}" placeholder="Tread Used" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:bg-white">
                </label>

                <label class="block lg:col-span-2">
                    <span class="mb-1 block text-sm font-medium text-slate-600">Remaining Value</span>
                    <input type="number" step="0.01" name="remaining_value" value="{{ old('remaining_value') }}" placeholder="Remaining Value" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:bg-white">
                </label>

                <label class="block lg:col-span-2">
                    <span class="mb-1 block text-sm font-medium text-slate-600">TUR %</span>
                    <input type="number" step="0.1" name="tur_percent" value="{{ old('tur_percent') }}" placeholder="TUR %" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:bg-white">
                </label>

                <input type="hidden" name="posisi" value="{{ old('posisi', 'N/A') }}">
                <input type="hidden" name="serial_number" value="{{ old('serial_number', 'N/A') }}">
                <input type="hidden" name="km_install" value="{{ old('km_install', 0) }}">

                <div class="flex items-center gap-3 lg:col-span-6">
                    <button type="submit" class="inline-flex items-center justify-center rounded-2xl bg-[#2563eb] px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700">
                        Submit Data
                    </button>
                    <p class="text-sm text-slate-500">Hanya field unit, merk, pattern, size, dan actual lifetime yang dibutuhkan.</p>
                </div>
            </form>
        </section>

        <section class="grid gap-4 md:grid-cols-2 2xl:grid-cols-4">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Total Tire</p>
                        <p class="mt-2 text-3xl font-semibold text-slate-900">{{ number_format($summary['total_tires']) }}</p>
                    </div>
                    <div class="rounded-xl bg-blue-50 p-3 text-[#2563eb]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM17 17a2 2 0 11-4 0 2 2 0 014 0zM3 5h2l2 10h8l2-6H7" />
                        </svg>
                    </div>
                </div>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Average Actual Lifetime</p>
                        <p class="mt-2 text-3xl font-semibold text-slate-900">{{ number_format($summary['avg_actual_lifetime'], 1) }}%</p>
                    </div>
                    <div class="rounded-xl bg-emerald-50 p-3 text-[#22c55e]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                </div>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Average Cost/Hour</p>
                        <p class="mt-2 text-3xl font-semibold text-slate-900">{{ number_format($summary['avg_cost_per_hour'], 2) }}</p>
                    </div>
                    <div class="rounded-xl bg-amber-50 p-3 text-[#f59e0b]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-10v2m0 12v2m8-10a8 8 0 11-16 0 8 8 0 0116 0z" />
                        </svg>
                    </div>
                </div>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Total Asset Value</p>
                        <p class="mt-2 text-3xl font-semibold text-slate-900">Rp {{ number_format($summary['total_asset_value'], 0, ',', '.') }}</p>
                    </div>
                    <div class="rounded-xl bg-rose-50 p-3 text-[#ef4444]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </div>
        </section>

        <section class="grid gap-6 2xl:grid-cols-2">
            <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="mb-4 flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-semibold text-slate-900">Actual Lifetime vs Plan Lifetime</h2>
                        <p class="text-sm text-slate-500">Performance trend for selected fleet units.</p>
                    </div>
                </div>
                <canvas id="actualVsPlanChart" class="h-80 w-full"></canvas>
            </div>
            <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="mb-4 flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-semibold text-slate-900">Cost per Hour per Merk</h2>
                        <p class="text-sm text-slate-500">Average cost efficiency by tire brand.</p>
                    </div>
                </div>
                <canvas id="costPerMerkChart" class="h-80 w-full"></canvas>
            </div>
            <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="mb-4 flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-semibold text-slate-900">Distribution Merk Ban</h2>
                        <p class="text-sm text-slate-500">Fleet composition by tire brand.</p>
                    </div>
                </div>
                <canvas id="merkDistributionChart" class="h-80 w-full"></canvas>
            </div>
            <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="mb-4 flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-semibold text-slate-900">Top 10 Tire Highest Actual Lifetime</h2>
                        <p class="text-sm text-slate-500">Longest surviving tire units in the current view.</p>
                    </div>
                </div>
                <canvas id="topTiresChart" class="h-80 w-full"></canvas>
            </div>
        </section>

        <section class="rounded-3xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
            <form method="GET" action="{{ route('lifetime-tires.index') }}" class="grid gap-4 lg:grid-cols-6">
                <label class="block lg:col-span-2">
                    <span class="mb-1 block text-sm font-medium text-slate-600">Search</span>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search unit, serial, merk..." class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:bg-white">
                </label>
                <label class="block">
                    <span class="mb-1 block text-sm font-medium text-slate-600">Merk</span>
                    <select name="merk" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:bg-white">
                        <option value="">All</option>
                        @foreach($filterOptions['merks'] as $merk)
                            <option value="{{ $merk }}" @selected(request('merk') === $merk)>{{ $merk }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="block">
                    <span class="mb-1 block text-sm font-medium text-slate-600">Pattern</span>
                    <select name="pattern" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:bg-white">
                        <option value="">All</option>
                        @foreach($filterOptions['patterns'] as $pattern)
                            <option value="{{ $pattern }}" @selected(request('pattern') === $pattern)>{{ $pattern }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="block">
                    <span class="mb-1 block text-sm font-medium text-slate-600">Size</span>
                    <select name="size" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:bg-white">
                        <option value="">All</option>
                        @foreach($filterOptions['sizes'] as $size)
                            <option value="{{ $size }}" @selected(request('size') === $size)>{{ $size }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="block">
                    <span class="mb-1 block text-sm font-medium text-slate-600">Unit</span>
                    <select name="unit" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:bg-white">
                        <option value="">All</option>
                        @foreach($filterOptions['units'] as $unit)
                            <option value="{{ $unit }}" @selected(request('unit') === $unit)>{{ $unit }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="block">
                    <span class="mb-1 block text-sm font-medium text-slate-600">Year</span>
                    <select name="year" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:bg-white">
                        <option value="">All</option>
                        @foreach($filterOptions['years'] as $year)
                            <option value="{{ $year }}" @selected(request('year') === $year)>{{ $year }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="block">
                    <span class="mb-1 block text-sm font-medium text-slate-600">Actual Lifetime</span>
                    <select name="actual_lifetime_range" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:bg-white">
                        <option value="">All</option>
                        <option value="0-50" @selected(request('actual_lifetime_range') === '0-50')>0 - 50%</option>
                        <option value="51-80" @selected(request('actual_lifetime_range') === '51-80')>51 - 80%</option>
                        <option value="81-100" @selected(request('actual_lifetime_range') === '81-100')>81 - 100%</option>
                        <option value="101-999" @selected(request('actual_lifetime_range') === '101-999')>101%+</option>
                    </select>
                </label>
                <div class="flex items-end gap-3 lg:col-span-6">
                    <button type="submit" class="inline-flex items-center justify-center rounded-2xl bg-[#2563eb] px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700">
                        Apply Filter
                    </button>
                    <a href="{{ route('lifetime-tires.index') }}" class="inline-flex items-center justify-center rounded-2xl border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                        Reset
                    </a>
                </div>
            </form>
        </section>

        <section class="rounded-3xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
            <div class="mb-4 flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-slate-900">Tire Performance Table</h2>
                    <p class="text-sm text-slate-500">Professional fleet maintenance inventory with actionable lifecycle insights.</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <span class="rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-xs font-medium text-slate-600">DataTables</span>
                    <span class="rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-xs font-medium text-slate-600">Sticky Header</span>
                    <span class="rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-xs font-medium text-slate-600">Responsive</span>
                </div>
            </div>

            <div id="table-skeleton" class="space-y-3">
                <div class="grid grid-cols-6 gap-3">
                    @for ($i = 0; $i < 6; $i++)
                        <div class="h-4 animate-pulse rounded-full bg-slate-200"></div>
                    @endfor
                </div>
                @for ($i = 0; $i < 6; $i++)
                    <div class="grid grid-cols-6 gap-3">
                        @for ($j = 0; $j < 6; $j++)
                            <div class="h-10 animate-pulse rounded-2xl bg-slate-100"></div>
                        @endfor
                    </div>
                @endfor
            </div>

            <div class="overflow-hidden rounded-2xl border border-slate-200">
                <table id="lifetime-table" class="display min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-950 text-left text-sm font-semibold text-white">
                        <tr>
                            <th class="px-4 py-3">Unit</th>
                            <th class="px-4 py-3">Posisi</th>
                            <th class="px-4 py-3">KM Install</th>
                            <th class="px-4 py-3">Serial Number</th>
                            <th class="px-4 py-3">Merk</th>
                            <th class="px-4 py-3">Size</th>
                            <th class="px-4 py-3">Pattern</th>
                            <th class="px-4 py-3">Plan Life Time</th>
                            <th class="px-4 py-3">Actual Life Time</th>
                            <th class="px-4 py-3">Total Cost</th>
                            <th class="px-4 py-3">Plan Cost/Hours</th>
                            <th class="px-4 py-3">Actual Cost/Hours</th>
                            <th class="px-4 py-3">Original Tread</th>
                            <th class="px-4 py-3">Original Tread Cost</th>
                            <th class="px-4 py-3">Remaining Tread</th>
                            <th class="px-4 py-3">Tread Used</th>
                            <th class="px-4 py-3">Remaining Value</th>
                            <th class="px-4 py-3">TUR %</th>
                            <th class="px-4 py-3">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 bg-white text-sm text-slate-700">
                        @foreach($lifetimeTires as $tire)
                            @php
                                $planLifetime = (float) $tire->{'Plan Life Time'};
                                $actualLifetime = (float) $tire->{'Actual Life Time'};
                                $lifetimePercent = $planLifetime > 0 ? ($actualLifetime / $planLifetime) * 100 : 0;
                                $turPercent = (float) $tire->{'TUR %'};

                                $actualBadge = 'bg-red-100 text-red-700';
                                if ($actualLifetime >= $planLifetime) {
                                    $actualBadge = 'bg-emerald-100 text-emerald-700';
                                } elseif ($lifetimePercent >= 80) {
                                    $actualBadge = 'bg-amber-100 text-amber-700';
                                }

                                $turBadge = 'bg-red-100 text-red-700';
                                if ($turPercent >= 90) {
                                    $turBadge = 'bg-emerald-100 text-emerald-700';
                                } elseif ($turPercent >= 70) {
                                    $turBadge = 'bg-amber-100 text-amber-700';
                                }
                            @endphp
                            <tr class="odd:bg-white even:bg-slate-50 hover:bg-slate-100">
                                <td class="px-4 py-3 font-medium text-slate-900">{{ $tire->Unit }}</td>
                                <td class="px-4 py-3">{{ $tire->Posisi }}</td>
                                <td class="px-4 py-3">{{ number_format((int) $tire->{'KM Install'}, 0, ',', '.') }}</td>
                                <td class="px-4 py-3">{{ $tire->{'Serial Number'} }}</td>
                                <td class="px-4 py-3">{{ $tire->Merk }}</td>
                                <td class="px-4 py-3">{{ $tire->Size }}</td>
                                <td class="px-4 py-3">{{ $tire->Pattern }}</td>
                                <td class="px-4 py-3">{{ number_format((float) $tire->{'Plan Life Time'}, 0, ',', '.') }}</td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $actualBadge }}">
                                        {{ number_format($actualLifetime, 1) }}%
                                    </span>
                                </td>
                                <td class="px-4 py-3">Rp {{ number_format((float) $tire->{'Total Cost'}, 0, ',', '.') }}</td>
                                <td class="px-4 py-3">{{ number_format((float) $tire->{'Plan Cost/Hours'}, 0, ',', '.') }}</td>
                                <td class="px-4 py-3">{{ number_format((float) $tire->{'Actual Cost/Hours'}, 0, ',', '.') }}</td>
                                <td class="px-4 py-3">{{ number_format((float) $tire->{'Original Tread'}, 1, ',', '.') }}</td>
                                <td class="px-4 py-3">Rp {{ number_format((float) $tire->{'Original Tread Cost'}, 0, ',', '.') }}</td>
                                <td class="px-4 py-3">{{ number_format((float) $tire->{'Remaining Tread'}, 1, ',', '.') }}</td>
                                <td class="px-4 py-3">{{ number_format((float) $tire->{'Tread Used'}, 1, ',', '.') }}</td>
                                <td class="px-4 py-3">Rp {{ number_format((float) $tire->{'Remaining Value'}, 0, ',', '.') }}</td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $turBadge }}">
                                        {{ number_format($turPercent, 1) }}%
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <button type="button"
                                            class="inline-flex items-center rounded-lg border border-blue-200 bg-blue-50 px-2.5 py-1.5 text-xs font-semibold text-blue-700 transition hover:bg-blue-100"
                                            data-action="edit"
                                            data-id="{{ $tire->id }}"
                                            data-unit="{{ $tire->Unit }}"
                                            data-merk="{{ $tire->Merk }}"
                                            data-pattern="{{ $tire->Pattern }}"
                                            data-size="{{ $tire->Size }}"
                                            data-actual_lifetime="{{ $tire->{'Actual Life Time'} }}"
                                            data-plan_lifetime="{{ $tire->{'Plan Life Time'} }}"
                                            data-actual_cost_hours="{{ $tire->{'Actual Cost/Hours'} }}"
                                            data-plan_cost_hours="{{ $tire->{'Plan Cost/Hours'} }}"
                                            data-total_cost="{{ $tire->{'Total Cost'} }}"
                                            data-original_tread="{{ $tire->{'Original Tread'} }}"
                                            data-original_tread_cost="{{ $tire->{'Original Tread Cost'} }}"
                                            data-remaining_tread="{{ $tire->{'Remaining Tread'} }}"
                                            data-tread_used="{{ $tire->{'Tread Used'} }}"
                                            data-remaining_value="{{ $tire->{'Remaining Value'} }}"
                                            data-tur_percent="{{ $tire->{'TUR %'} }}"
                                            data-posisi="{{ $tire->Posisi }}"
                                            data-serial_number="{{ $tire->{'Serial Number'} }}"
                                            data-km_install="{{ $tire->{'KM Install'} }}">
                                            Edit
                                        </button>
                                        <form method="POST" action="{{ route('lifetime-tires.destroy', $tire) }}" onsubmit="return confirm('Hapus data ban ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center rounded-lg border border-rose-200 bg-rose-50 px-2.5 py-1.5 text-xs font-semibold text-rose-700 transition hover:bg-rose-100">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-sm text-slate-500">Showing {{ $lifetimeTires->firstItem() ?? 0 }} to {{ $lifetimeTires->lastItem() ?? 0 }} of {{ $lifetimeTires->total() }} records.</p>
                <div class="flex items-center justify-end">
                    {{ $lifetimeTires->links() }}
                </div>
            </div>
        </section>
    </div>

    <div id="edit-lifetime-modal" class="fixed inset-0 z-[60] hidden items-center justify-center bg-slate-900/70 px-4 py-6">
        <div class="w-full max-w-5xl overflow-y-auto rounded-3xl bg-white p-6 shadow-2xl">
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-slate-900">Edit Lifetime Tire</h3>
                    <p class="text-sm text-slate-500">Perbarui data ban yang salah input.</p>
                </div>
                <button type="button" id="close-edit-modal" class="rounded-full border border-slate-200 p-2 text-slate-600 transition hover:bg-slate-100">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form id="edit-lifetime-form" method="POST" class="grid gap-4 lg:grid-cols-6">
                @csrf
                @method('PUT')

                <label class="block lg:col-span-2">
                    <span class="mb-1 block text-sm font-medium text-slate-600">Unit</span>
                    <input type="text" name="unit" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:bg-white">
                </label>
                <label class="block lg:col-span-2">
                    <span class="mb-1 block text-sm font-medium text-slate-600">Merk</span>
                    <input type="text" name="merk" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:bg-white">
                </label>
                <label class="block lg:col-span-2">
                    <span class="mb-1 block text-sm font-medium text-slate-600">Serial Number</span>
                    <input type="text" name="serial_number" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:bg-white">
                </label>
                <label class="block lg:col-span-2">
                    <span class="mb-1 block text-sm font-medium text-slate-600">Pattern</span>
                    <input type="text" name="pattern" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:bg-white">
                </label>
                <label class="block lg:col-span-2">
                    <span class="mb-1 block text-sm font-medium text-slate-600">Size</span>
                    <input type="text" name="size" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:bg-white">
                </label>
                <label class="block lg:col-span-2">
                    <span class="mb-1 block text-sm font-medium text-slate-600">Posisi</span>
                    <input type="text" name="posisi" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:bg-white">
                </label>
                <label class="block lg:col-span-2">
                    <span class="mb-1 block text-sm font-medium text-slate-600">KM Install</span>
                    <input type="number" name="km_install" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:bg-white">
                </label>
                <label class="block lg:col-span-2">
                    <span class="mb-1 block text-sm font-medium text-slate-600">Actual Lifetime</span>
                    <input type="number" step="0.1" name="actual_lifetime" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:bg-white">
                </label>
                <label class="block lg:col-span-2">
                    <span class="mb-1 block text-sm font-medium text-slate-600">Plan Lifetime</span>
                    <input type="number" step="0.1" name="plan_lifetime" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:bg-white">
                </label>
                <label class="block lg:col-span-2">
                    <span class="mb-1 block text-sm font-medium text-slate-600">Actual Cost/Hours</span>
                    <input type="number" step="0.01" name="actual_cost_hours" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:bg-white">
                </label>
                <label class="block lg:col-span-2">
                    <span class="mb-1 block text-sm font-medium text-slate-600">Plan Cost/Hours</span>
                    <input type="number" step="0.01" name="plan_cost_hours" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:bg-white">
                </label>
                <label class="block lg:col-span-2">
                    <span class="mb-1 block text-sm font-medium text-slate-600">Total Cost</span>
                    <input type="number" step="0.01" name="total_cost" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:bg-white">
                </label>
                <label class="block lg:col-span-2">
                    <span class="mb-1 block text-sm font-medium text-slate-600">Original Tread</span>
                    <input type="number" step="0.1" name="original_tread" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:bg-white">
                </label>
                <label class="block lg:col-span-2">
                    <span class="mb-1 block text-sm font-medium text-slate-600">Original Tread Cost</span>
                    <input type="number" step="0.01" name="original_tread_cost" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:bg-white">
                </label>
                <label class="block lg:col-span-2">
                    <span class="mb-1 block text-sm font-medium text-slate-600">Remaining Tread</span>
                    <input type="number" step="0.1" name="remaining_tread" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:bg-white">
                </label>
                <label class="block lg:col-span-2">
                    <span class="mb-1 block text-sm font-medium text-slate-600">Tread Used</span>
                    <input type="number" step="0.1" name="tread_used" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:bg-white">
                </label>
                <label class="block lg:col-span-2">
                    <span class="mb-1 block text-sm font-medium text-slate-600">Remaining Value</span>
                    <input type="number" step="0.01" name="remaining_value" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:bg-white">
                </label>
                <label class="block lg:col-span-2">
                    <span class="mb-1 block text-sm font-medium text-slate-600">TUR %</span>
                    <input type="number" step="0.1" name="tur_percent" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:bg-white">
                </label>

                <div class="flex items-center gap-3 lg:col-span-6">
                    <button type="submit" class="inline-flex items-center justify-center rounded-2xl bg-[#2563eb] px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700">
                        Save Changes
                    </button>
                    <button type="button" id="cancel-edit-modal" class="inline-flex items-center justify-center rounded-2xl border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>

    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/3.2.1/css/buttons.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/fixedheader/4.0.1/css/fixedHeader.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.2.0/css/responsive.dataTables.min.css">

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/2.1.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/3.2.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/3.2.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/3.2.1/js/buttons.print.min.js"></script>
    <script src="https://cdn.datatables.net/fixedheader/4.0.1/js/dataTables.fixedHeader.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/3.2.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const skeleton = document.getElementById('table-skeleton');
            if (skeleton) {
                skeleton.classList.add('hidden');
            }

            const editModal = document.getElementById('edit-lifetime-modal');
            const editForm = document.getElementById('edit-lifetime-form');
            const editFields = ['unit', 'merk', 'pattern', 'size', 'actual_lifetime', 'plan_lifetime', 'actual_cost_hours', 'plan_cost_hours', 'total_cost', 'original_tread', 'original_tread_cost', 'remaining_tread', 'tread_used', 'remaining_value', 'tur_percent', 'posisi', 'serial_number', 'km_install'];

            function closeEditModal() {
                editModal.classList.add('hidden');
                editModal.classList.remove('flex');
            }

            document.querySelectorAll('[data-action="edit"]').forEach((button) => {
                button.addEventListener('click', () => {
                    editForm.action = `/lifetime-tires/${button.dataset.id}`;

                    editFields.forEach((field) => {
                        const input = editForm.querySelector(`[name="${field}"]`);
                        if (input) {
                            input.value = button.dataset[field] || '';
                        }
                    });

                    editModal.classList.remove('hidden');
                    editModal.classList.add('flex');
                });
            });

            document.getElementById('close-edit-modal').addEventListener('click', closeEditModal);
            document.getElementById('cancel-edit-modal').addEventListener('click', closeEditModal);
            editModal.addEventListener('click', (event) => {
                if (event.target === editModal) {
                    closeEditModal();
                }
            });

            const table = $('#lifetime-table').DataTable({
                responsive: true,
                fixedHeader: true,
                pageLength: 10,
                order: [[0, 'asc']],
                dom: '<"flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between"<"flex items-center gap-2"l><"flex items-center gap-2"Bf>>rt<"mt-4 flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between"ip>',
                buttons: [
                    { extend: 'excelHtml5', text: 'Export Excel', className: 'rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50' },
                    { extend: 'pdfHtml5', text: 'Export PDF', className: 'rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50' },
                    { extend: 'print', text: 'Print', className: 'rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50' }
                ],
                language: {
                    search: 'Search:',
                    lengthMenu: 'Show _MENU_ entries',
                    info: 'Showing _START_ to _END_ of _TOTAL_ entries',
                    paginate: {
                        previous: 'Prev',
                        next: 'Next'
                    }
                }
            });

            const actualVsPlanCtx = document.getElementById('actualVsPlanChart');
            if (actualVsPlanCtx) {
                new Chart(actualVsPlanCtx, {
                    type: 'bar',
                    data: {
                        labels: @json($actualVsPlan->pluck('label')),
                        datasets: [
                            { label: 'Actual Lifetime', data: @json($actualVsPlan->pluck('actual')), backgroundColor: '#2563eb' },
                            { label: 'Plan Lifetime', data: @json($actualVsPlan->pluck('plan')), backgroundColor: '#f59e0b' }
                        ]
                    },
                    options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true } } }
                });
            }

            const costPerMerkCtx = document.getElementById('costPerMerkChart');
            if (costPerMerkCtx) {
                new Chart(costPerMerkCtx, {
                    type: 'bar',
                    data: {
                        labels: @json($costPerMerk->pluck('label')),
                        datasets: [{ label: 'Cost/Hour', data: @json($costPerMerk->pluck('value')), backgroundColor: '#22c55e' }]
                    },
                    options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true } } }
                });
            }

            const merkDistributionCtx = document.getElementById('merkDistributionChart');
            if (merkDistributionCtx) {
                new Chart(merkDistributionCtx, {
                    type: 'doughnut',
                    data: {
                        labels: @json($merkDistribution->pluck('label')),
                        datasets: [{ data: @json($merkDistribution->pluck('value')), backgroundColor: ['#2563eb', '#22c55e', '#f59e0b', '#ef4444', '#8b5cf6', '#14b8a6'] }]
                    },
                    options: { responsive: true, maintainAspectRatio: false }
                });
            }

            const topTiresCtx = document.getElementById('topTiresChart');
            if (topTiresCtx) {
                new Chart(topTiresCtx, {
                    type: 'line',
                    data: {
                        labels: @json($topTires->pluck('label')),
                        datasets: [{ label: 'Actual Lifetime', data: @json($topTires->pluck('value')), borderColor: '#ef4444', backgroundColor: 'rgba(239, 68, 68, 0.2)', fill: true, tension: 0.35 }]
                    },
                    options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true } } }
                });
            }
        });
    </script>
@endsection
