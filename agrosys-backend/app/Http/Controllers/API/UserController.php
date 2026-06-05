<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // POST: Perbarui folder penyimpanan pengguna
    public function updateFolder(Request $request)
    {
        $request->validate([
            'storage_folder' => 'required|string|max:255',
        ]);

        $user = $request->user();
        $user->storage_folder = $request->input('storage_folder');
        $user->save();

        return response()->json([
            'status'  => 'success',
            'message' => 'Folder penyimpanan berhasil diperbarui',
            'data'    => ['storage_folder' => $user->storage_folder],
        ], 200);
    }
}
