<?php

namespace App\Http\Controllers;

use App\Models\LifetimeTire;
use Illuminate\Http\Request;

class LifetimeTireController extends Controller
{
    public function index(Request $request)
    {
        $query = LifetimeTire::query();

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('Unit', 'like', "%{$search}%")
                    ->orWhere('Posisi', 'like', "%{$search}%")
                    ->orWhere('Serial Number', 'like', "%{$search}%")
                    ->orWhere('Merk', 'like', "%{$search}%")
                    ->orWhere('Size', 'like', "%{$search}%")
                    ->orWhere('Pattern', 'like', "%{$search}%")
                    ->orWhere('KM Install', 'like', "%{$search}%")
                    ->orWhere('Plan Life Time', 'like', "%{$search}%")
                    ->orWhere('Actual Life Time', 'like', "%{$search}%")
                    ->orWhere('Remaining Value', 'like', "%{$search}%")
                    ->orWhere('TUR %', 'like', "%{$search}%");
            });
        }

        if ($request->filled('merk')) {
            $query->where('Merk', $request->input('merk'));
        }

        if ($request->filled('pattern')) {
            $query->where('Pattern', $request->input('pattern'));
        }

        if ($request->filled('size')) {
            $query->where('Size', $request->input('size'));
        }

        if ($request->filled('unit')) {
            $query->where('Unit', $request->input('unit'));
        }

        if ($request->filled('year')) {
            $query->whereYear('created_at', $request->input('year'));
        }

        if ($request->filled('actual_lifetime_range')) {
            $range = $request->input('actual_lifetime_range');
            $segments = explode('-', $range);
            $min = (float) $segments[0];
            $max = isset($segments[1]) ? (float) $segments[1] : null;

            if ($max === null) {
                $query->where('Actual Life Time', '>=', $min);
            } else {
                $query->whereBetween('Actual Life Time', [$min, $max]);
            }
        }

        $records = (clone $query)->orderBy('Unit')->get();
        $lifetimeTires = $query->orderBy('Unit')->paginate(10)->appends($request->query());

        $summary = [
            'total_tires' => $records->count(),
            'avg_actual_lifetime' => round($records->avg('Actual Life Time'), 1),
            'avg_cost_per_hour' => round($records->avg('Actual Cost/Hours'), 2),
            'total_asset_value' => round($records->sum('Remaining Value'), 2),
        ];

        $actualVsPlan = $records->map(function ($item) {
            return [
                'label' => $item->Unit,
                'actual' => (float) $item->{'Actual Life Time'},
                'plan' => (float) $item->{'Plan Life Time'},
            ];
        })->take(10);

        $costPerMerk = $records->groupBy('Merk')->map(function ($items) {
            return [
                'label' => $items->first()->Merk,
                'value' => round($items->avg('Actual Cost/Hours'), 2),
            ];
        })->values();

        $merkDistribution = $records->groupBy('Merk')->map(function ($items) {
            return [
                'label' => $items->first()->Merk,
                'value' => $items->count(),
            ];
        })->values();

        $topTires = $records->sortByDesc('Actual Life Time')->take(10)->map(function ($item) {
            return [
                'label' => $item->Unit . ' - ' . $item->{'Serial Number'},
                'value' => (float) $item->{'Actual Life Time'},
            ];
        })->values();

        $filterOptions = [
            'merks' => (clone $query)->select('Merk')->distinct()->orderBy('Merk')->pluck('Merk'),
            'patterns' => (clone $query)->select('Pattern')->distinct()->orderBy('Pattern')->pluck('Pattern'),
            'sizes' => (clone $query)->select('Size')->distinct()->orderBy('Size')->pluck('Size'),
            'units' => (clone $query)->select('Unit')->distinct()->orderBy('Unit')->pluck('Unit'),
            'years' => LifetimeTire::query()
                ->selectRaw('DISTINCT strftime("%Y", created_at) as year')
                ->pluck('year')
                ->filter()
                ->sortDesc(),
        ];

        return view('lifetime-tires.index', compact(
            'lifetimeTires',
            'summary',
            'actualVsPlan',
            'costPerMerk',
            'merkDistribution',
            'topTires',
            'filterOptions'
        ));
    }

    public function store(Request $request)
    {
        $validated = $this->validateLifetimeData($request);

        $planLifetime = $validated['plan_lifetime'] ?? 0;
        $actualLifetime = (float) $validated['actual_lifetime'];
        $turPercent = $validated['tur_percent'] ?? ($planLifetime > 0 ? round(($actualLifetime / $planLifetime) * 100, 2) : 0);

        LifetimeTire::create([
            'Unit' => $validated['unit'],
            'Posisi' => $validated['posisi'] ?? 'N/A',
            'KM Install' => $validated['km_install'] ?? 0,
            'Serial Number' => $validated['serial_number'] ?? 'N/A',
            'Merk' => $validated['merk'],
            'Size' => $validated['size'],
            'Pattern' => $validated['pattern'],
            'Plan Life Time' => $planLifetime,
            'Actual Life Time' => $actualLifetime,
            'Total Cost' => $validated['total_cost'] ?? 0,
            'Plan Cost/Hours' => $validated['plan_cost_hours'] ?? 0,
            'Actual Cost/Hours' => $validated['actual_cost_hours'] ?? 0,
            'Original Tread' => $validated['original_tread'] ?? 0,
            'Original Tread Cost' => $validated['original_tread_cost'] ?? 0,
            'Remaining Tread' => $validated['remaining_tread'] ?? 0,
            'Tread Used' => $validated['tread_used'] ?? 0,
            'Remaining Value' => $validated['remaining_value'] ?? 0,
            'TUR %' => $turPercent,
        ]);

        return redirect()
            ->route('lifetime-tires.index')
            ->with('success', 'Data lifetime ban berhasil ditambahkan.');
    }

    public function update(Request $request, LifetimeTire $lifetimeTire)
    {
        $validated = $this->validateLifetimeData($request);

        $planLifetime = $validated['plan_lifetime'] ?? 0;
        $actualLifetime = (float) $validated['actual_lifetime'];
        $turPercent = $validated['tur_percent'] ?? ($planLifetime > 0 ? round(($actualLifetime / $planLifetime) * 100, 2) : 0);

        $lifetimeTire->update([
            'Unit' => $validated['unit'],
            'Posisi' => $validated['posisi'] ?? 'N/A',
            'KM Install' => $validated['km_install'] ?? 0,
            'Serial Number' => $validated['serial_number'] ?? 'N/A',
            'Merk' => $validated['merk'],
            'Size' => $validated['size'],
            'Pattern' => $validated['pattern'],
            'Plan Life Time' => $planLifetime,
            'Actual Life Time' => $actualLifetime,
            'Total Cost' => $validated['total_cost'] ?? 0,
            'Plan Cost/Hours' => $validated['plan_cost_hours'] ?? 0,
            'Actual Cost/Hours' => $validated['actual_cost_hours'] ?? 0,
            'Original Tread' => $validated['original_tread'] ?? 0,
            'Original Tread Cost' => $validated['original_tread_cost'] ?? 0,
            'Remaining Tread' => $validated['remaining_tread'] ?? 0,
            'Tread Used' => $validated['tread_used'] ?? 0,
            'Remaining Value' => $validated['remaining_value'] ?? 0,
            'TUR %' => $turPercent,
        ]);

        return redirect()
            ->route('lifetime-tires.index')
            ->with('success', 'Data lifetime ban berhasil diperbarui.');
    }

    public function destroy(LifetimeTire $lifetimeTire)
    {
        $lifetimeTire->delete();

        return redirect()
            ->route('lifetime-tires.index')
            ->with('success', 'Data lifetime ban berhasil dihapus.');
    }

    protected function validateLifetimeData(Request $request): array
    {
        return $request->validate([
            'unit' => 'required|string|max:255',
            'merk' => 'required|string|max:255',
            'pattern' => 'required|string|max:255',
            'size' => 'required|string|max:255',
            'actual_lifetime' => 'required|numeric|min:0',
            'plan_lifetime' => 'nullable|numeric|min:0',
            'actual_cost_hours' => 'nullable|numeric|min:0',
            'plan_cost_hours' => 'nullable|numeric|min:0',
            'total_cost' => 'nullable|numeric|min:0',
            'original_tread' => 'nullable|numeric|min:0',
            'original_tread_cost' => 'nullable|numeric|min:0',
            'remaining_tread' => 'nullable|numeric|min:0',
            'tread_used' => 'nullable|numeric|min:0',
            'remaining_value' => 'nullable|numeric|min:0',
            'tur_percent' => 'nullable|numeric|min:0',
            'posisi' => 'nullable|string|max:255',
            'serial_number' => 'nullable|string|max:255',
            'km_install' => 'nullable|integer|min:0',
        ]);
    }
}
