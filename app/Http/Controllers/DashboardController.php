<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\TutupanLahan;
use App\Models\DataBps;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display the dashboard with statistics.
     */
    public function index()
    {
        // Get statistics
        $totalLayers = TutupanLahan::count();
        $availableYears = TutupanLahan::availableYears()->pluck('tahun');
        $latestYear = $availableYears->first();
        $oldestYear = $availableYears->last();

        // Get latest BPS data
        $latestBpsData = DataBps::latest()->first();

        // Get data by year for chart
        $yearlyData = TutupanLahan::selectRaw('tahun, COUNT(*) as total_layers')
            ->groupBy('tahun')
            ->orderBy('tahun')
            ->get();

        // Get recent uploads
        $recentUploads = TutupanLahan::latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalLayers',
            'availableYears',
            'latestYear',
            'oldestYear',
            'latestBpsData',
            'yearlyData',
            'recentUploads'
        ));
    }

    /**
     * Get dashboard statistics as JSON for AJAX requests.
     */
    public function getStats()
    {
        $stats = [
            'total_layers' => TutupanLahan::count(),
            'available_years' => TutupanLahan::availableYears()->pluck('tahun'),
            'total_bps_records' => DataBps::count(),
            'latest_bps_data' => DataBps::latest()->first(),
            'yearly_distribution' => TutupanLahan::selectRaw('tahun, COUNT(*) as total_layers')
                ->groupBy('tahun')
                ->orderBy('tahun')
                ->get()
        ];

        return response()->json($stats);
    }
}
