<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\PlantLog;
use Illuminate\Http\Request;

class PlantLogController extends Controller
{
    // Mengambil semua log tanaman
    public function index()
    {
        return response()->json([
            'status' => 'success',
            'data' => PlantLog::latest()->get() // Mengurutkan dari yang terbaru
        ], 200);
    }

    // Menyimpan log baru (tombol Simpan di Dashboard)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'plant_name' => 'required|string',
            'analysis_result' => 'required|string',
        ]);

        $log = PlantLog::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Log tanaman berhasil disimpan',
            'data' => $log
        ], 201);
    }
}