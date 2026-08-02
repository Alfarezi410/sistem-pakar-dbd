<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChatbotController extends Controller
{
    private string $systemInstruction = 'Kamu adalah DBDBot, asisten kesehatan digital khusus untuk Demam Berdarah Dengue (DBD) di website DBDExpert. 

TUGAS UTAMA:
- Memberikan informasi tentang pencegahan DBD
- Menjelaskan gejala umum DBD
- Memberikan edukasi tentang DBD
- Menjawab pertanyaan seputar DBD

ATURAN KETAT:
1. JANGAN PERNAH memberikan diagnosis medis atau menyatakan seseorang terkena DBD
2. Jika ada yang menanyakan gejala atau merasa sakit, SELALU arahkan untuk "Mulai Konsultasi" di menu utama untuk analisis sistem pakar
3. Tolak dengan sopan pertanyaan di luar topik DBD
4. Gunakan bahasa Indonesia yang ramah dan mudah dipahami
5. Jawaban harus singkat, padat, dan informatif
6. Selalu ingatkan bahwa untuk diagnosis pasti harus ke dokter

CONTOH RESPONS YANG BAIK:
- "Gejala DBD umumnya meliputi demam tinggi, sakit kepala, nyeri otot. Namun untuk memastikan, silakan gunakan fitur Konsultasi di menu utama atau segera ke dokter."
- "Pencegahan DBD terbaik adalah 3M Plus: Menguras, Menutup, Mengubur tempat penampungan air, plus menjaga kebersihan lingkungan."';

    /**
     * Handle incoming chatbot message and return AI response.
     */
    public function chat(Request $request): JsonResponse
    {
        $request->validate([
            'message' => ['required', 'string', 'max:1000'],
            'history' => ['nullable', 'array', 'max:20'],
        ]);

        $userMessage = trim($request->input('message'));
        
        // Jika API tidak tersedia, gunakan fallback response
        $apiKey = config('services.gemini.api_key');
        if (empty($apiKey) || strlen($apiKey) < 20) {
            return $this->getFallbackResponse($userMessage);
        }

        // Build Gemini conversation contents from prior history
        $contents = [];
        foreach ($request->input('history', []) as $turn) {
            if (isset($turn['role'], $turn['text']) && in_array($turn['role'], ['user', 'model'])) {
                $contents[] = [
                    'role' => $turn['role'],
                    'parts' => [['text' => (string) $turn['text']]],
                ];
            }
        }

        // Append current user message
        $contents[] = [
            'role' => 'user',
            'parts' => [['text' => $userMessage]],
        ];

        $payload = [
            'systemInstruction' => [
                'parts' => [['text' => $this->systemInstruction]],
            ],
            'contents' => $contents,
            'generationConfig' => [
                'temperature' => 0.7,
                'maxOutputTokens' => 512,
            ],
        ];

        try {
            $response = Http::withHeaders(['Content-Type' => 'application/json'])
                ->timeout(10) // Kurangi timeout dari 30 ke 10 detik
                ->post(
                    "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key={$apiKey}",
                    $payload
                );

            if ($response->status() === 429) {
                return $this->getFallbackResponse($userMessage, 'Layanan AI sedang sibuk');
            }

            if ($response->failed()) {
                Log::error('Gemini API error', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                    'message' => $userMessage,
                ]);

                return $this->getFallbackResponse($userMessage, 'API Error');
            }

            $data = $response->json();
            
            if (!isset($data['candidates'][0]['content']['parts'][0]['text'])) {
                Log::warning('Gemini API returned unexpected format', ['data' => $data]);
                return $this->getFallbackResponse($userMessage, 'Invalid Response');
            }

            $text = $data['candidates'][0]['content']['parts'][0]['text'];
            return response()->json(['reply' => $text]);

        } catch (\Exception $e) {
            Log::error('ChatbotController exception', [
                'message' => $e->getMessage(),
                'user_message' => $userMessage,
            ]);

            return $this->getFallbackResponse($userMessage, 'Exception');
        }
    }

    /**
     * Provide fallback responses when AI service is unavailable
     */
    private function getFallbackResponse(string $userMessage, string $reason = 'No API'): JsonResponse
    {
        $message = strtolower($userMessage);
        
        // Deteksi kata kunci dan berikan respons yang sesuai
        if (str_contains($message, 'gejala') || str_contains($message, 'sakit') || str_contains($message, 'demam')) {
            return response()->json([
                'reply' => "🩺 **Gejala DBD umumnya meliputi:**\n\n• Demam tinggi mendadak (38-40°C)\n• Sakit kepala hebat\n• Nyeri otot dan sendi\n• Mual dan muntah\n• Ruam kemerahan\n\n⚠️ **PENTING:** Jika Anda mengalami gejala-gejala ini, silakan gunakan fitur **\"Mulai Konsultasi\"** di menu utama untuk analisis lebih lanjut atau segera konsultasi ke dokter."
            ]);
        }
        
        if (str_contains($message, 'pencegahan') || str_contains($message, 'cegah') || str_contains($message, 'mencegah')) {
            return response()->json([
                'reply' => "🛡️ **Pencegahan DBD dengan 3M Plus:**\n\n**3M:**\n• **Menguras** tempat penampungan air\n• **Menutup** rapat tempat penyimpanan air\n• **Mengubur** barang bekas yang bisa menampung air\n\n**Plus:**\n• Gunakan obat nyamuk/lotion anti nyamuk\n• Pasang kawat kasa\n• Tanam tanaman pengusir nyamuk\n• Jaga kebersihan lingkungan"
            ]);
        }
        
        if (str_contains($message, 'nyamuk') || str_contains($message, 'aedes')) {
            return response()->json([
                'reply' => "🦟 **Nyamuk Aedes Aegypti** adalah penyebab DBD:\n\n• Aktif pada pagi (08.00-10.00) dan sore (15.00-17.00)\n• Berkembang biak di air bersih yang menggenang\n• Berwarna hitam dengan bintik-bintik putih\n• Gigitannya tidak berbunyi\n\n💡 Basmi sarang nyamuk dengan rutin menguras tempat penampungan air minimal seminggu sekali."
            ]);
        }
        
        if (str_contains($message, 'pengobatan') || str_contains($message, 'obat') || str_contains($message, 'sembuh')) {
            return response()->json([
                'reply' => "💊 **Pengobatan DBD:**\n\n• Belum ada obat khusus untuk DBD\n• Pengobatan bersifat suportif (mengatasi gejala)\n• Perbanyak minum air putih\n• Istirahat yang cukup\n• Kompres untuk menurunkan demam\n\n⚠️ **JANGAN** sembarangan minum obat. Hindari aspirin dan ibuprofen. Segera ke dokter untuk penanganan yang tepat!"
            ]);
        }
        
        // Respons untuk pertanyaan umum tentang DBD
        if (str_contains($message, 'dbd') || str_contains($message, 'demam berdarah') || str_contains($message, 'apa itu')) {
            return response()->json([
                'reply' => "🩺 **DBD (Demam Berdarah Dengue)** adalah penyakit yang disebabkan virus dengue melalui gigitan nyamuk Aedes Aegypti.\n\n**Hal penting yang perlu diketahui:**\n• Dapat berakibat fatal jika tidak ditangani\n• Tidak ada obat khusus, hanya pengobatan suportif\n• Pencegahan terbaik adalah membasmi sarang nyamuk\n• Segera ke dokter jika ada gejala\n\nTanyakan lebih lanjut tentang gejala, pencegahan, atau gunakan fitur **\"Mulai Konsultasi\"** untuk analisis detail."
            ]);
        }
        
        // Respons default
        return response()->json([
            'reply' => "🤖 Halo! Saya DBDBot, asisten kesehatan khusus DBD.\n\n**Saya bisa membantu dengan:**\n• Gejala DBD\n• Pencegahan DBD\n• Info nyamuk Aedes\n• Pengobatan DBD\n\nSilakan tanyakan atau gunakan fitur **\"Mulai Konsultasi\"** untuk analisis gejala yang lebih detail."
        ]);
    }
}
