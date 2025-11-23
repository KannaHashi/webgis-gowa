<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\DataBps;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DataBpsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = DataBps::query();

        // Filter by year if provided
        if ($request->filled('year')) {
            $query->byYear($request->year);
        }

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('tahun', 'like', "%{$search}%");
        }

        $dataBps = $query->latest()->paginate(10);
        $availableYears = DataBps::availableYears()->pluck('tahun');

        return view('data-bps.index', compact('dataBps', 'availableYears'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('data-bps.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tahun' => [
                'required',
                'integer',
                'min:2000',
                'max:' . (date('Y') + 10),
                Rule::unique('data_bps', 'tahun')
            ],
            'jumlah_penduduk' => 'required|integer|min:0',
            'luas_wilayah' => 'required|numeric|min:0',
            'laju_pertumbuhan' => 'nullable|numeric|between:-100,100',
        ]);

        DataBps::create($validated);

        return redirect()->route('data-bps.index')
            ->with('success', 'Data BPS berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(DataBps $dataBps)
    {
        return view('data-bps.show', compact('dataBps'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(DataBps $dataBps)
    {
        return view('data-bps.edit', compact('dataBps'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, DataBps $dataBps)
    {
        $validated = $request->validate([
            'tahun' => [
                'required',
                'integer',
                'min:2000',
                'max:' . (date('Y') + 10),
                Rule::unique('data_bps', 'tahun')->ignore($dataBps->id)
            ],
            'jumlah_penduduk' => 'required|integer|min:0',
            'luas_wilayah' => 'required|numeric|min:0',
            'laju_pertumbuhan' => 'nullable|numeric|between:-100,100',
        ]);

        $dataBps->update($validated);

        return redirect()->route('data-bps.index')
            ->with('success', 'Data BPS berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DataBps $dataBps)
    {
        $dataBps->delete();

        return redirect()->route('data-bps.index')
            ->with('success', 'Data BPS berhasil dihapus.');
    }

    /**
     * Get BPS data for a specific year (API endpoint).
     */
    public function getByYear($year)
    {
        $data = DataBps::byYear($year)->first();

        if (!$data) {
            return response()->json(['error' => 'Data not found'], 404);
        }

        return response()->json($data);
    }

    /**
     * Get all available years with data.
     */
    public function getAvailableYears()
    {
        $years = DataBps::availableYears()->pluck('tahun');
        return response()->json($years);
    }
}
