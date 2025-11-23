<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\TutupanLahan;
use App\Models\DataBps;
use Illuminate\Http\Request;

class MapController extends Controller
{
    /**
     * Display the interactive map page.
     */
    public function index(Request $request)
    {
        $selectedYear = $request->get('year', date('Y'));

        // Get available years for the year selector
        $availableYears = TutupanLahan::availableYears()->pluck('tahun');

        // Get layers for the selected year
        $layers = TutupanLahan::byYear($selectedYear)->get();

        // Get BPS data for the selected year
        $bpsData = DataBps::byYear($selectedYear)->first();

        return view('map', compact(
            'selectedYear',
            'availableYears',
            'layers',
            'bpsData'
        ));
    }

    /**
     * Get GeoJSON data for a specific layer.
     */
    public function getLayerData($id)
    {
        $layer = TutupanLahan::findOrFail($id);

        if (!$layer->file_geojson) {
            return response()->json(['error' => 'No GeoJSON data available'], 404);
        }

        $geojsonData = $layer->geojson_data;

        if (!$geojsonData) {
            return response()->json(['error' => 'Invalid GeoJSON data'], 400);
        }

        return response()->json($geojsonData);
    }

    /**
     * Get all layers for a specific year as GeoJSON.
     */
    public function getYearLayers($year)
    {
        $layers = TutupanLahan::byYear($year)->get();

        $features = [];
        foreach ($layers as $layer) {
            if ($layer->geojson_data) {
                $geojson = $layer->geojson_data;
                if (isset($geojson['features'])) {
                    foreach ($geojson['features'] as $feature) {
                        // Add layer metadata to each feature
                        $feature['properties']['layer_id'] = $layer->id;
                        $feature['properties']['layer_name'] = $layer->nama_layer;
                        $feature['properties']['tahun'] = $layer->tahun;
                        $feature['properties']['deskripsi'] = $layer->deskripsi;
                        $features[] = $feature;
                    }
                }
            }
        }

        return response()->json([
            'type' => 'FeatureCollection',
            'features' => $features
        ]);
    }

    /**
     * Get available years with layer counts.
     */
    public function getAvailableYears()
    {
        $years = TutupanLahan::selectRaw('tahun, COUNT(*) as layer_count')
            ->groupBy('tahun')
            ->orderBy('tahun', 'desc')
            ->get();

        return response()->json($years);
    }

    /**
     * Get map statistics for a specific year.
     */
    public function getYearStats($year)
    {
        $layerCount = TutupanLahan::byYear($year)->count();
        $bpsData = DataBps::byYear($year)->first();

        $stats = [
            'year' => $year,
            'layer_count' => $layerCount,
            'bps_data' => $bpsData
        ];

        return response()->json($stats);
    }
}
