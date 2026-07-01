<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PageController extends Controller
{
    public function show(Request $request, string $page)
    {
        $pageConfig = $this->getPageConfig($page);

        if (!$pageConfig) {
            abort(404);
        }

        $entries = collect($request->session()->get("page_entries.$page", []));

        return view('pages.page', [
            'page' => $page,
            'pageTitle' => $pageConfig['title'],
            'pageDescription' => $pageConfig['description'],
            'fields' => $pageConfig['fields'],
            'entries' => $entries,
        ]);
    }

    public function store(Request $request, string $page)
    {
        $pageConfig = $this->getPageConfig($page);

        if (!$pageConfig) {
            abort(404);
        }

        $rules = [];
        foreach ($pageConfig['fields'] as $field) {
            $rules[$field['name']] = $field['validation'] ?? 'nullable|string|max:255';
        }

        $validated = $request->validate($rules);

        $request->session()->push("page_entries.$page", array_merge(
            $validated,
            ['created_at' => now()->format('Y-m-d H:i:s')]
        ));

        return redirect()->route($page)->with('success', $pageConfig['title'].' added successfully.');
    }

    private function getPageConfig(string $page): ?array
    {
        $pages = [
            'tire-data' => [
                'title' => 'Tire Data',
                'description' => 'Fleet tire inventory detail and asset usage overview.',
                'fields' => [
                    ['name' => 'unit', 'label' => 'Unit', 'type' => 'text', 'placeholder' => 'e.g. HD785-07', 'validation' => 'required|string'],
                    ['name' => 'serial_number', 'label' => 'Serial Number', 'type' => 'text', 'placeholder' => 'e.g. TR0001', 'validation' => 'required|string'],
                    ['name' => 'brand', 'label' => 'Brand', 'type' => 'text', 'placeholder' => 'e.g. Bridgestone', 'validation' => 'required|string'],
                    ['name' => 'size', 'label' => 'Size', 'type' => 'text', 'placeholder' => 'e.g. 24.00R35', 'validation' => 'nullable|string'],
                ],
            ],
            'tire-history' => [
                'title' => 'Tire History',
                'description' => 'Historical tire lifecycle events and replacement history.',
                'fields' => [
                    ['name' => 'unit', 'label' => 'Unit', 'type' => 'text', 'placeholder' => 'e.g. HD785-08', 'validation' => 'required|string'],
                    ['name' => 'event_date', 'label' => 'Event Date', 'type' => 'date', 'validation' => 'required|date'],
                    ['name' => 'event', 'label' => 'Event', 'type' => 'text', 'placeholder' => 'e.g. Replacement, Repair', 'validation' => 'required|string'],
                    ['name' => 'notes', 'label' => 'Notes', 'type' => 'textarea', 'placeholder' => 'Additional details', 'validation' => 'nullable|string'],
                ],
            ],
            'inventory' => [
                'title' => 'Inventory',
                'description' => 'Inventory management and stock tracking for tire assets.',
                'fields' => [
                    ['name' => 'item', 'label' => 'Item', 'type' => 'text', 'placeholder' => 'e.g. New tire stock', 'validation' => 'required|string'],
                    ['name' => 'quantity', 'label' => 'Quantity', 'type' => 'number', 'placeholder' => 'e.g. 10', 'validation' => 'required|integer|min:0'],
                    ['name' => 'location', 'label' => 'Location', 'type' => 'text', 'placeholder' => 'e.g. Warehouse A', 'validation' => 'nullable|string'],
                ],
            ],
            'vehicle' => [
                'title' => 'Vehicle',
                'description' => 'Vehicle fleet details and tire assignment records.',
                'fields' => [
                    ['name' => 'vehicle_number', 'label' => 'Vehicle Number', 'type' => 'text', 'placeholder' => 'e.g. TR-001', 'validation' => 'required|string'],
                    ['name' => 'model', 'label' => 'Model', 'type' => 'text', 'placeholder' => 'e.g. 6x4 Dump Truck', 'validation' => 'nullable|string'],
                    ['name' => 'assigned_tire', 'label' => 'Assigned Tire', 'type' => 'text', 'placeholder' => 'e.g. TR0001', 'validation' => 'nullable|string'],
                ],
            ],
            'maintenance' => [
                'title' => 'Maintenance',
                'description' => 'Maintenance work orders, schedules, and tire service tasks.',
                'fields' => [
                    ['name' => 'task', 'label' => 'Task', 'type' => 'text', 'placeholder' => 'e.g. Rotate tires', 'validation' => 'required|string'],
                    ['name' => 'scheduled_date', 'label' => 'Scheduled Date', 'type' => 'date', 'validation' => 'required|date'],
                    ['name' => 'assigned_to', 'label' => 'Assigned To', 'type' => 'text', 'placeholder' => 'e.g. Technician A', 'validation' => 'nullable|string'],
                ],
            ],
            'supplier' => [
                'title' => 'Supplier',
                'description' => 'Supplier contacts, purchase orders, and vendor performance.',
                'fields' => [
                    ['name' => 'name', 'label' => 'Supplier Name', 'type' => 'text', 'placeholder' => 'e.g. ABC Tires', 'validation' => 'required|string'],
                    ['name' => 'contact', 'label' => 'Contact', 'type' => 'text', 'placeholder' => 'e.g. 0812xxxxxxx', 'validation' => 'nullable|string'],
                    ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'placeholder' => 'e.g. supplier@example.com', 'validation' => 'nullable|email'],
                ],
            ],
            'reports' => [
                'title' => 'Reports',
                'description' => 'Report dashboard, metrics analysis, and export options.',
                'fields' => [
                    ['name' => 'report_name', 'label' => 'Report Name', 'type' => 'text', 'placeholder' => 'e.g. Monthly tire usage', 'validation' => 'required|string'],
                    ['name' => 'period', 'label' => 'Period', 'type' => 'text', 'placeholder' => 'e.g. Jun 2026', 'validation' => 'nullable|string'],
                    ['name' => 'notes', 'label' => 'Notes', 'type' => 'textarea', 'placeholder' => 'Report details', 'validation' => 'nullable|string'],
                ],
            ],
            'settings' => [
                'title' => 'Settings',
                'description' => 'Application settings, user preferences, and system configuration.',
                'fields' => [
                    ['name' => 'setting_key', 'label' => 'Setting Key', 'type' => 'text', 'placeholder' => 'e.g. default_currency', 'validation' => 'required|string'],
                    ['name' => 'setting_value', 'label' => 'Setting Value', 'type' => 'text', 'placeholder' => 'e.g. IDR', 'validation' => 'nullable|string'],
                ],
            ],
        ];

        return $pages[$page] ?? null;
    }
}
