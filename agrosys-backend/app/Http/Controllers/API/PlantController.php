<?php

namespace App\Http\Controllers\API;
use Illuminate\Support\Facades\Http;

use App\Http\Controllers\Controller;
use App\Models\Plant;
use Illuminate\Http\Request;

class PlantController extends Controller
{
    // GET: Mengambil semua data tanaman
    public function index()
    {
        $plants = Plant::all();
        return response()->json([
            'status' => 'success',
            'message' => 'Data tanaman berhasil diambil',
            'data' => $plants
        ], 200);
    }

    // POST: Menyimpan data tanaman baru
    public function store(Request $request)
    {
        // Validasi input (Penerapan Modul 06)
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'plant_name' => 'required|string|max:255',
            'ai_description' => 'nullable|string',
            'ai_tips' => 'nullable|string'
        ]);

        $plant = Plant::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Tanaman berhasil ditambahkan',
            'data' => $plant
        ], 201);
    }

    // GET: Mengambil satu data tanaman secara spesifik berdasarkan ID
    public function show(string $id)
    {
        $plant = Plant::find($id);

        if (!$plant) {
            return response()->json([
                'status' => 'error',
                'message' => 'Tanaman tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $plant
        ], 200);
    }

    // PUT/PATCH: Memperbarui data tanaman
    public function update(Request $request, string $id)
    {
        $plant = Plant::find($id);

        if (!$plant) {
            return response()->json(['status' => 'error', 'message' => 'Tanaman tidak ditemukan'], 404);
        }

        $validated = $request->validate([
            'plant_name' => 'sometimes|required|string|max:255',
            'ai_description' => 'nullable|string',
            'ai_tips' => 'nullable|string'
        ]);

        $plant->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Data tanaman berhasil diperbarui',
            'data' => $plant
        ], 200);
    }

    // DELETE: Menghapus data tanaman
    public function destroy(string $id)
    {
        $plant = Plant::find($id);

        if (!$plant) {
            return response()->json(['status' => 'error', 'message' => 'Tanaman tidak ditemukan'], 404);
        }

        $plant->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Tanaman berhasil dihapus'
        ], 200);
    }

    // POST: Chat dengan AI untuk tips tanaman menggunakan Groq (multi-turn conversation)
    public function chatWithAI(Request $request)
    {
        $request->validate([
            'messages' => 'required|array|min:1',
            'messages.*.role' => 'required|in:user,model',
            'messages.*.text' => 'required|string',
            'level' => 'nullable|in:detail,sedang,rendah,singkat',
        ]);

        $apiKey = env('GROQ_API_KEY');

        $levelInstructions = [
            'detail'  => 'Berikan jawaban yang sangat detail dan mendalam. Sertakan semua informasi relevan, langkah-langkah lengkap, contoh praktis, dan penjelasan ilmiah jika diperlukan.',
            'sedang'  => 'Berikan jawaban yang cukup lengkap dengan penjelasan yang memadai.',
            'rendah'  => 'Berikan jawaban ringkas. Hanya tuliskan poin-poin utama tanpa elaborasi panjang.',
            'singkat' => 'Berikan jawaban sangat singkat, maksimal 2 kalimat, langsung ke inti tanpa penjelasan tambahan.',
        ];
        $level = $request->input('level', 'sedang');
        $levelInstruction = $levelInstructions[$level] ?? $levelInstructions['sedang'];

        // Groq menggunakan format OpenAI: role 'assistant' bukan 'model'
        $messages = [
            [
                'role'    => 'system',
                'content' => 'Kamu adalah Agro, asisten ahli tanaman dari aplikasi Agrosys. Tugasmu hanya menjawab pertanyaan seputar tanaman: cara merawat, pupuk, penyakit, hama, penyiraman, dan tips berkebun. Jawab dalam Bahasa Indonesia yang ramah dan praktis. Jika pertanyaan di luar topik tanaman, tolak dengan sopan dan arahkan kembali ke topik tanaman. ' . $levelInstruction,
            ]
        ];

        foreach ($request->input('messages') as $msg) {
            $messages[] = [
                'role'    => $msg['role'] === 'model' ? 'assistant' : 'user',
                'content' => $msg['text'],
            ];
        }

        $response = Http::withHeaders([
            'Authorization' => "Bearer {$apiKey}",
            'Content-Type'  => 'application/json',
        ])->post('https://api.groq.com/openai/v1/chat/completions', [
            'model'       => 'llama-3.3-70b-versatile',
            'messages'    => $messages,
            'temperature' => 0.7,
            'max_tokens'  => 1024,
        ]);

        if ($response->failed()) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal terhubung ke layanan AI',
                'debug'   => $response->json() ?? $response->body(),
            ], 502);
        }

        $aiText = $response->json()['choices'][0]['message']['content'] ?? 'Maaf, saya tidak dapat menjawab saat ini.';

        return response()->json([
            'status' => 'success',
            'reply'  => $aiText,
        ], 200);
    }

    // POST: Analisis gambar tanaman via OpenRouter (Modul 11 - API Gateway)
    public function analyzeWithAI(Request $request)
    {
        $request->validate([
            'prompt' => 'required|string',
            'image'  => 'nullable|string',
            'level'  => 'nullable|in:detail,sedang,rendah,singkat',
        ]);

        $apiKey = env('OPENROUTER_API_KEY');

        $levelInstructions = [
            'detail'  => ' Berikan analisis yang sangat detail dan mendalam, sertakan semua informasi relevan dan langkah perawatan lengkap.',
            'sedang'  => ' Berikan analisis yang cukup lengkap dengan penjelasan yang memadai.',
            'rendah'  => ' Berikan analisis ringkas, hanya poin-poin utama tanpa elaborasi panjang.',
            'singkat' => ' Berikan analisis sangat singkat, maksimal 2-3 kalimat per bagian.',
        ];
        $level = $request->input('level', 'sedang');
        $levelSuffix = $levelInstructions[$level] ?? $levelInstructions['sedang'];

        // Susun content: teks + gambar jika ada (format OpenAI vision)
        $content = [['type' => 'text', 'text' => $request->input('prompt') . $levelSuffix]];

        if ($request->filled('image')) {
            $imageData = $request->input('image');
            // Pastikan ada prefix data URL
            if (!str_starts_with($imageData, 'data:')) {
                $imageData = 'data:image/jpeg;base64,' . $imageData;
            }
            $content[] = [
                'type'      => 'image_url',
                'image_url' => ['url' => $imageData],
            ];
        }

        $response = Http::withHeaders([
            'Authorization' => "Bearer {$apiKey}",
            'Content-Type'  => 'application/json',
            'HTTP-Referer'  => 'http://localhost:8000',
            'X-Title'       => 'Agrosys',
        ])->post('https://openrouter.ai/api/v1/chat/completions', [
            'model'    => 'nvidia/nemotron-nano-12b-v2-vl:free',
            'messages' => [
                ['role' => 'user', 'content' => $content]
            ],
        ]);

        if ($response->failed()) {
            return response()->json([
                'status'      => 'error',
                'message'     => 'Gagal terhubung ke layanan AI',
                'debug'       => $response->json() ?? $response->body(),
                'status_code' => $response->status(),
            ], 502);
        }

        $aiText = $response->json()['choices'][0]['message']['content'] ?? 'AI tidak memberikan jawaban.';

        return response()->json([
            'status'  => 'success',
            'message' => 'Analisis AI berhasil didapatkan',
            'result'  => $aiText,
        ], 200);
    }

}