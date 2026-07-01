<?php

namespace App\Http\Controllers;

use App\Models\Tire;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Summary Stats
        $allTires = Tire::all();
        $activeTires = Tire::where('status', 'active')->get();
        $scrapTires = Tire::where('status', 'scrap')->get();
        
        $summary = [
            'total_tires' => $allTires->count(),
            'active_tires' => $activeTires->count(),
            'scrap_tires' => $scrapTires->count(),
            'total_asset_value' => $allTires->sum('total_cost'),
            'avg_lifetime' => round($allTires->avg('actual_lifetime_hours'), 0),
            'avg_cost_per_hour' => round($allTires->count() > 0 ? $allTires->sum('total_cost') / $allTires->sum('actual_lifetime_hours') : 0, 0),
        ];

        // Trend Data for Lifetime Tire Hours (last 6 months)
        $trendData = [];
        for ($i = 5; $i >= 0; $i--) {
            $startDate = Carbon::now()->subMonths($i)->startOfMonth();
            $endDate = Carbon::now()->subMonths($i)->endOfMonth();
            
            $monthTires = Tire::whereBetween('install_date', [$startDate, $endDate])->get();
            $planLifetime = 7200; // Plan lifetime is 7200 hours for all tires
            $actualLifetime = $monthTires->count() > 0 ? round($monthTires->avg('actual_lifetime_hours'), 0) : 0;
            
            $trendData[] = [
                'month' => $startDate->format('M'),
                'plan_lifetime' => $planLifetime,
                'actual_lifetime' => $actualLifetime,
            ];
        }
        $trendData = collect($trendData);

        // Tire Status Distribution
        $statusDistribution = [
            ['label' => 'Active', 'value' => $activeTires->count(), 'percent' => round(($activeTires->count() / max(1, $allTires->count())) * 100, 0)],
            ['label' => 'Repair', 'value' => Tire::where('status', 'repair')->count(), 'percent' => 0],
            ['label' => 'Scrap', 'value' => $scrapTires->count(), 'percent' => round(($scrapTires->count() / max(1, $allTires->count())) * 100, 0)],
        ];
        $statusDistribution[1]['percent'] = 100 - $statusDistribution[0]['percent'] - $statusDistribution[2]['percent'];
        $statusDistribution = collect($statusDistribution);

        // Top Brand Performance (Average Lifetime)
        $topBrands = $allTires->groupBy('brand')->map(function($group) {
            return [
                'brand' => $group->first()->brand,
                'avg_lifetime' => round($group->avg('actual_lifetime_hours'), 0),
                'count' => $group->count(),
            ];
        })->sortByDesc('avg_lifetime')->take(5)->values();

        // Recent Tire Data
        $recentTires = Tire::latest()->take(5)->get();

        return view('dashboard', compact(
            'summary',
            'trendData',
            'statusDistribution',
            'topBrands',
            'recentTires'
        ));
    }

    public function getApiSummary()
    {
        $allTires = Tire::all();
        $activeTires = Tire::where('status', 'active')->count();
        $scrapTires = Tire::where('status', 'scrap')->count();

        return response()->json([
            'total_tires' => $allTires->count(),
            'active_tires' => $activeTires,
            'scrap_tires' => $scrapTires,
            'total_asset_value' => $allTires->sum('total_cost'),
            'avg_lifetime' => round($allTires->avg('actual_lifetime_hours'), 0),
            'avg_cost_per_hour' => round($allTires->count() > 0 ? $allTires->sum('total_cost') / max(1, $allTires->sum('actual_lifetime_hours')) : 0, 0),
        ]);
    }

    public function getApiTrendData()
    {
        $trendData = [];
        for ($i = 5; $i >= 0; $i--) {
            $startDate = Carbon::now()->subMonths($i)->startOfMonth();
            $endDate = Carbon::now()->subMonths($i)->endOfMonth();
            
            $monthTires = Tire::whereBetween('install_date', [$startDate, $endDate])->get();
            $planLifetime = 7200;
            $actualLifetime = $monthTires->count() > 0 ? round($monthTires->avg('actual_lifetime_hours'), 0) : 0;
            
            $trendData[] = [
                'month' => $startDate->format('M'),
                'plan_lifetime' => $planLifetime,
                'actual_lifetime' => $actualLifetime,
            ];
        }

        return response()->json($trendData);
    }

    public function getApiStatusDistribution()
    {
        $allTires = Tire::all();
        $activeTires = Tire::where('status', 'active')->count();
        $repairTires = Tire::where('status', 'repair')->count();
        $scrapTires = Tire::where('status', 'scrap')->count();
        $total = $allTires->count();

        $statusDistribution = [
            ['label' => 'Active', 'value' => $activeTires, 'percent' => round(($activeTires / max(1, $total)) * 100, 0)],
            ['label' => 'Repair', 'value' => $repairTires, 'percent' => round(($repairTires / max(1, $total)) * 100, 0)],
            ['label' => 'Scrap', 'value' => $scrapTires, 'percent' => round(($scrapTires / max(1, $total)) * 100, 0)],
        ];

        return response()->json($statusDistribution);
    }

    public function getApiTopBrands()
    {
        $topBrands = Tire::all()->groupBy('brand')->map(function($group) {
            return [
                'brand' => $group->first()->brand,
                'avg_lifetime' => round($group->avg('actual_lifetime_hours'), 0),
                'count' => $group->count(),
            ];
        })->sortByDesc('avg_lifetime')->take(5)->values();

        return response()->json($topBrands);
    }

    public function getApiRecentTires()
    {
        $recentTires = Tire::latest()->take(10)->get()->map(function($tire) {
            return [
                'id' => $tire->id,
                'unit' => $tire->unit,
                'position' => $tire->position,
                'serial_number' => $tire->serial_number,
                'brand' => $tire->brand,
                'size' => $tire->size,
                'pattern' => $tire->pattern,
                'install_date' => $tire->install_date->format('d M Y'),
                'actual_lifetime_hours' => round($tire->actual_lifetime_hours, 0),
                'status' => ucfirst($tire->status),
                'condition' => ucfirst($tire->condition),
                'badge_status' => $tire->status === 'active' ? 'success' : ($tire->status === 'repair' ? 'warning' : 'danger'),
                'badge_condition' => $tire->condition === 'good' ? 'success' : ($tire->condition === 'fair' ? 'warning' : 'danger'),
            ];
        });

        return response()->json($recentTires);
    }
}
