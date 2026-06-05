<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\DailyNote;
use Illuminate\Http\Request;

class DailyNoteController extends Controller
{
    // GET: Mengambil semua catatan harian
    public function index()
    {
        $notes = DailyNote::all();
        return response()->json([
            'status' => 'success',
            'message' => 'Data catatan harian berhasil diambil',
            'data' => $notes
        ], 200);
    }

    // POST: Menambah catatan harian baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'plant_id' => 'required|exists:plants,id',
            'image_path' => 'nullable|string',
            'note_text' => 'required|string',
            'date_recorded' => 'required|date',
            'tags' => 'nullable|string',
        ]);

        $note = DailyNote::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Catatan harian berhasil ditambahkan',
            'data' => $note
        ], 201);
    }

    // GET: Mengambil satu catatan spesifik
    public function show(string $id)
    {
        $note = DailyNote::find($id);

        if (!$note) {
            return response()->json([
                'status' => 'error',
                'message' => 'Catatan tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $note
        ], 200);
    }

    // PUT/PATCH: Memperbarui catatan (misal merevisi notes kecil)
    public function update(Request $request, string $id)
    {
        $note = DailyNote::find($id);

        if (!$note) {
            return response()->json(['status' => 'error', 'message' => 'Catatan tidak ditemukan'], 404);
        }

        $validated = $request->validate([
            'image_path' => 'nullable|string',
            'note_text' => 'sometimes|required|string',
            'date_recorded' => 'sometimes|required|date'
        ]);

        $note->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Catatan berhasil diperbarui',
            'data' => $note
        ], 200);
    }

    // DELETE: Menghapus catatan harian
    public function destroy(string $id)
    {
        $note = DailyNote::find($id);

        if (!$note) {
            return response()->json(['status' => 'error', 'message' => 'Catatan tidak ditemukan'], 404);
        }

        $note->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Catatan berhasil dihapus'
        ], 200);
    }
}