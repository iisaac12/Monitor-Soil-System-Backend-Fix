<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use Illuminate\Http\Request;

class TagController extends Controller
{
    public function index(Request $request)
    {
        $tags = Tag::where('user_id', $request->user()->id)->orderBy('name')->get();
        return response()->json(['data' => $tags]);
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required|string|max:50']);
        $tag = Tag::create([
            'user_id' => $request->user()->id,
            'name'    => trim($request->name),
        ]);
        return response()->json(['data' => $tag], 201);
    }

    public function destroy(Request $request, $id)
    {
        Tag::where('id', $id)->where('user_id', $request->user()->id)->delete();
        return response()->json(['message' => 'Tag dihapus']);
    }
}
