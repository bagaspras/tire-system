@extends('layouts.sidebar')

@section('title', $pageTitle)
@section('header', $pageTitle)

@section('content')
<div class="space-y-4 sm:space-y-6">
    <div class="rounded-lg sm:rounded-2xl lg:rounded-3xl bg-white p-4 sm:p-6 lg:p-8 shadow-sm border border-slate-200">
        <div class="flex flex-col gap-3 sm:gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="text-xs sm:text-sm font-semibold text-slate-500 uppercase tracking-wider">{{ $pageTitle }}</p>
                <h1 class="mt-2 sm:mt-3 text-2xl sm:text-3xl font-semibold text-slate-900 line-clamp-2">{{ $pageTitle }}</h1>
                @if(!empty($pageDescription))
                    <p class="mt-1 sm:mt-2 text-xs sm:text-sm text-slate-500 max-w-2xl line-clamp-2">{{ $pageDescription }}</p>
                @endif
            </div>
            <div>
                <a href="#add-form" class="inline-flex items-center justify-center w-full sm:w-auto rounded-lg sm:rounded-full bg-blue-600 px-3 sm:px-4 py-2 text-xs sm:text-sm font-semibold text-white hover:bg-blue-700 transition whitespace-nowrap">Add New {{ explode(' ', $pageTitle)[0] }}</a>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="rounded-lg sm:rounded-2xl lg:rounded-3xl border border-emerald-200 bg-emerald-50 p-4 sm:p-6 text-emerald-700 text-xs sm:text-sm">
            {{ session('success') }}
        </div>
    @endif

    <div id="add-form" class="rounded-lg sm:rounded-2xl lg:rounded-3xl bg-white p-4 sm:p-6 lg:p-8 shadow-sm border border-slate-200">
        <h2 class="text-lg sm:text-xl font-semibold text-slate-900">Add New {{ $pageTitle }}</h2>
        <p class="mt-1 sm:mt-2 text-xs sm:text-sm text-slate-500">Fill the form below to add a new record for this section.</p>

        <form action="{{ route($page . '.store') }}" method="POST" class="mt-4 sm:mt-6 space-y-4 sm:space-y-6">
            @csrf
            <div class="grid gap-3 sm:gap-4 lg:grid-cols-2">
                @foreach($fields as $field)
                    <div>
                        <label class="block text-xs sm:text-sm font-medium text-slate-700">{{ $field['label'] }}</label>
                        @if($field['type'] === 'textarea')
                            <textarea
                                name="{{ $field['name'] }}"
                                class="mt-1 sm:mt-2 w-full rounded-lg sm:rounded-xl lg:rounded-2xl border border-slate-300 bg-slate-50 px-3 sm:px-4 py-2 sm:py-3 text-xs sm:text-sm text-slate-900 focus:border-slate-400 focus:outline-none"
                                placeholder="{{ $field['placeholder'] ?? '' }}">{{ old($field['name']) }}</textarea>
                        @else
                            <input
                                type="{{ $field['type'] }}"
                                name="{{ $field['name'] }}"
                                value="{{ old($field['name']) }}"
                                placeholder="{{ $field['placeholder'] ?? '' }}"
                                class="mt-1 sm:mt-2 w-full rounded-lg sm:rounded-xl lg:rounded-2xl border border-slate-300 bg-slate-50 px-3 sm:px-4 py-2 sm:py-3 text-xs sm:text-sm text-slate-900 focus:border-slate-400 focus:outline-none" />
                        @endif
                        @error($field['name'])
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                @endforeach
            </div>

            <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center rounded-lg sm:rounded-xl lg:rounded-2xl bg-blue-600 px-4 sm:px-5 py-2 sm:py-3 text-xs sm:text-sm font-semibold text-white hover:bg-blue-700 transition">Save {{ explode(' ', $pageTitle)[0] }}</button>
        </form>
    </div>

    <div class="rounded-lg sm:rounded-2xl lg:rounded-3xl bg-white p-4 sm:p-6 lg:p-8 shadow-sm border border-slate-200">
        <div class="flex flex-col gap-2 sm:gap-4">
            <div>
                <h2 class="text-lg sm:text-xl font-semibold text-slate-900">Recent {{ $pageTitle }} Entries</h2>
                <p class="mt-1 sm:mt-2 text-xs sm:text-sm text-slate-500">Records saved during this session are shown below.</p>
            </div>
        </div>

        @if($entries->isEmpty())
            <div class="mt-4 sm:mt-8 rounded-lg sm:rounded-2xl lg:rounded-3xl border border-slate-200 bg-slate-50 p-4 sm:p-6 text-xs sm:text-sm text-slate-600">No records have been added yet.</div>
        @else
            <div class="mt-4 sm:mt-8 overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-xs sm:text-sm text-left">
                    <thead class="bg-slate-50 text-slate-500 uppercase tracking-wide text-[10px] sm:text-[11px]">
                        <tr>
                            @foreach($fields as $field)
                                <th class="px-2 sm:px-4 py-2 sm:py-3 whitespace-nowrap">{{ $field['label'] }}</th>
                            @endforeach
                            <th class="px-2 sm:px-4 py-2 sm:py-3 whitespace-nowrap">Created</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 bg-white text-slate-700">
                        @foreach($entries as $entry)
                            <tr class="hover:bg-slate-50">
                                @foreach($fields as $field)
                                    <td class="px-2 sm:px-4 py-2 sm:py-4 text-xs sm:text-sm truncate">{{ $entry[$field['name']] ?? '-' }}</td>
                                @endforeach
                                <td class="px-2 sm:px-4 py-2 sm:py-4 text-xs sm:text-sm truncate">{{ $entry['created_at'] ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
