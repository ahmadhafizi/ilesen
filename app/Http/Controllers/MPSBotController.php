<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * MPS Bot Controller
 * Handles chat interactions and AI responses for license-related queries
 */
class MPSBotController extends Controller
{
    /**
     * Display the MPS Bot chat interface
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        return view('chatbot.index');
    }

    /**
     * Handle incoming chat messages and return AI responses
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function ask(Request $request)
    {
        // Validate incoming request
        $validated = $request->validate([
            'message'    => 'required|string|max:1000',
            'session_id' => 'nullable|string|max:100',
        ]);

        $message   = $validated['message'];
        $sessionId = $validated['session_id'] ?? 'default';

        // Log the query for analytics
        Log::info('MPS Bot query', [
            'session_id' => $sessionId,
            'message'    => $message,
            'ip'         => $request->ip(),
            'timestamp'  => now(),
        ]);

        try {
            // Generate response based on the message
            $response = $this->generateResponse($message);

            return response()->json($response);

        } catch (\Exception $e) {
            Log::error('MPS Bot error', [
                'session_id' => $sessionId,
                'message'    => $message,
                'error'      => $e->getMessage(),
            ]);

            return response()->json([
                'reply'       => 'Maaf, sistem sedang mengalami gangguan. Sila cuba sebentar lagi.',
                'suggestions' => [],
            ], 500);
        }
    }

    /**
     * Generate intelligent response based on user query
     *
     * @param string $message
     * @return array
     */
    private function generateResponse(string $message): array
    {
        $lowerMessage = strtolower($message);

        $responses = [
            'Boleh batal lesen?'        => [
                'reply'       => 'Ya, jika memberi maklumat palsu, melanggar syarat lesen, atau gagal menjaga kebersihan.',
                'suggestions' => ['Boleh batal lesen?', 'Ada deposit?', 'Perlukah pamer lesen?'],
            ],

            'Ada deposit?'              => [
                'reply'       => 'Ya, MPS boleh menetapkan deposit untuk kategori tertentu.',
                'suggestions' => ['Boleh batal lesen?', 'Ada deposit?', 'Perlukah pamer lesen?'],
            ],

            'Perlukah pamer lesen?'     => [
                'reply'       => 'Ya, semua lesen mesti dipamerkan di tempat yang jelas kelihatan.',
                'suggestions' => ['Boleh batal lesen?', 'Ada deposit?', 'Perlukah pamer lesen?'],
            ],

            'Tempoh proses & kelulusan' => [
                'reply'       => 'Biasanya dalam tempoh 7–14 hari bekerja, bergantung kepada jenis lesen dan syarat teknikal.',
                'suggestions' => ['Boleh batal lesen?', 'Ada deposit?', 'Perlukah pamer lesen?'],
            ],

            'Pembaharuan & pembatalan'  => [
                'reply'       => 'Semua lesen sah sehingga 31 Disember tahun semasa dan perlu diperbaharui setiap tahun.',
                'suggestions' => ['Boleh batal lesen?', 'Ada deposit?', 'Perlukah pamer lesen?'],
            ],

            'Maklumat lanjut'           => [
                'reply'       => 'Untuk maklumat lanjut, sila hubungi Bahagian Khidmat Pelanggan MPS di talian 03-6126 5800 atau email ke aduanmps@mps.gov.my. Kami sedia membantu!',
                'suggestions' => ['Boleh batal lesen?', 'Ada deposit?', 'Perlukah pamer lesen?'],
            ],
        ];

        // Find matching response
        foreach ($responses as $keyword => $response) {
            if (stripos($lowerMessage, $keyword) !== false) {
                return $response;
            }
        }

        $data = array(
            'questionInput' => $message,
        );
        $url      = 'https://chatbot.sancy101.com/api/mpselayang';
        $postdata = json_encode($data);
        $ch       = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $postdata);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
        $result   = curl_exec($ch);
        $error    = curl_error($ch);
        $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $result = json_decode($result, true);

        if ($httpcode == '200') {
            return [
                'reply'       => $result['message'],
                'suggestions' => ['Boleh batal lesen?', 'Ada deposit?', 'Perlukah pamer lesen?'],
            ];
        } else {
            return [
                'reply'       => 'Maaf saya kurang faham, boleh beri penjelasan yang lebih?',
                'suggestions' => ['Boleh batal lesen?', 'Ada deposit?', 'Perlukah pamer lesen?'],
            ];
        }
    }

    /**
     * Get analytics data (optional - for admin dashboard)
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function analytics()
    {
        // This would return chat analytics
        // For now, return placeholder
        return response()->json([
            'total_queries'     => 0,
            'popular_topics'    => [],
            'satisfaction_rate' => 0,
        ]);
    }
}
