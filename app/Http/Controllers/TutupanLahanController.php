<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\TutupanLahan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class TutupanLahanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = TutupanLahan::query();

        // Filter by year if provided
        if ($request->filled('year')) {
            $query->byYear($request->year);
        }

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_layer', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        $tutupanLahan = $query->latest()->paginate(10);
        $availableYears = TutupanLahan::availableYears()->pluck('tahun');

        return view('tutupan-lahan.index', compact('tutupanLahan', 'availableYears'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('tutupan-lahan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tahun' => 'required|integer|min:2000|max:' . (date('Y') + 10),
            'nama_layer' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'file_citra' => 'nullable|image|mimes:jpeg,png,jpg|max:10240', // 10MB max
            'file_geojson' => 'nullable|file|mimes:json|max:5120', // 5MB max
        ]);

        $tutupanLahan = new TutupanLahan($validated);

        // Handle file uploads
        if ($request->hasFile('file_citra')) {
            $citraPath = $request->file('file_citra')->store('citra', 'public');
            $tutupanLahan->file_citra = $citraPath;
        }

        if ($request->hasFile('file_geojson')) {
            $geojsonPath = $request->file('file_geojson')->store('geojson', 'public');
            $tutupanLahan->file_geojson = $geojsonPath;
        }

        $tutupanLahan->save();

        return redirect()->route('tutupan-lahan.index')
            ->with('success', 'Data tutupan lahan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(TutupanLahan $tutupanLahan)
    {
        return view('tutupan-lahan.show', compact('tutupanLahan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TutupanLahan $tutupanLahan)
    {
        return view('tutupan-lahan.edit', compact('tutupanLahan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, TutupanLahan $tutupanLahan)
    {
        $validated = $request->validate([
            'tahun' => 'required|integer|min:2000|max:' . (date('Y') + 10),
            'nama_layer' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'file_citra' => 'nullable|image|mimes:jpeg,png,jpg|max:10240',
            'file_geojson' => 'nullable|file|mimes:json|max:5120',
        ]);

        $tutupanLahan->fill($validated);

        // Handle file uploads
        if ($request->hasFile('file_citra')) {
            // Delete old file if exists
            if ($tutupanLahan->file_citra) {
                Storage::disk('public')->delete($tutupanLahan->file_citra);
            }
            $citraPath = $request->file('file_citra')->store('citra', 'public');
            $tutupanLahan->file_citra = $citraPath;
        }

        if ($request->hasFile('file_geojson')) {
            // Delete old file if exists
            if ($tutupanLahan->file_geojson) {
                Storage::disk('public')->delete($tutupanLahan->file_geojson);
            }
            $geojsonPath = $request->file('file_geojson')->store('geojson', 'public');
            $tutupanLahan->file_geojson = $geojsonPath;
        }

        $tutupanLahan->save();

        return redirect()->route('tutupan-lahan.index')
            ->with('success', 'Data tutupan lahan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TutupanLahan $tutupanLahan)
    {
        // Delete associated files
        if ($tutupanLahan->file_citra) {
            Storage::disk('public')->delete($tutupanLahan->file_citra);
        }

        if ($tutupanLahan->file_geojson) {
            Storage::disk('public')->delete($tutupanLahan->file_geojson);
        }

        $tutupanLahan->delete();

        return redirect()->route('tutupan-lahan.index')
            ->with('success', 'Data tutupan lahan berhasil dihapus.');
    }
}
