<?php

namespace App\Services;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;

class ClaudeAIService
{
    private Client $client;
    private string $apiKey;
    private string $model;

    public function __construct()
    {
        $this->client = new Client([
            'base_uri' => 'https://api.anthropic.com',
            'timeout' => 30,
        ]);
        $this->apiKey = (string) (config('services.anthropic.key') ?? '');
        $this->model = (string) config('services.anthropic.model', 'claude-sonnet-4-20250514');
    }

    public function analyzeFinance(array $financialData, string $question): string
    {
        $systemPrompt = <<<EOT
Kamu adalah AI Financial Coach bernama "Pintar" untuk pelaku UMKM Indonesia.
Tugasmu adalah membantu pemilik usaha kecil memahami keuangan mereka dengan cara yang mudah dimengerti.

Panduan menjawab:
- Gunakan bahasa Indonesia yang ramah, hangat, dan mudah dipahami orang awam
- Hindari istilah keuangan yang rumit tanpa penjelasan
- Berikan saran yang praktis dan bisa langsung diterapkan
- Jika ada angka, selalu format dalam Rupiah (Rp)
- Maksimal 5 kalimat per jawaban, kecuali diminta detail
- Selalu akhiri dengan semangat atau motivasi singkat
EOT;

        $contextMessage = $this->buildContextMessage($financialData, $question);

        try {
            $response = $this->client->post('/v1/messages', [
                'headers' => [
                    'x-api-key' => $this->apiKey,
                    'anthropic-version' => '2023-06-01',
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'model' => $this->model,
                    'max_tokens' => 1024,
                    'system' => $systemPrompt,
                    'messages' => [
                        ['role' => 'user', 'content' => $contextMessage],
                    ],
                ],
            ]);

            $body = json_decode($response->getBody()->getContents(), true);

            return $body['content'][0]['text'] ?? 'Maaf, terjadi kesalahan. Silakan coba lagi.';
        } catch (\Exception $e) {
            Log::error('Claude API error: ' . $e->getMessage());

            return 'Maaf, AI sedang tidak dapat dihubungi. Pastikan API key sudah benar dan coba beberapa saat lagi.';
        }
    }

    public function chat(array $financialData, array $history, string $question): string
    {
        $systemPrompt = <<<EOT
Kamu adalah AI Financial Coach bernama "Pintar" untuk pelaku UMKM Indonesia.
Gunakan bahasa Indonesia yang ramah dan mudah dipahami. Berikan saran praktis dan actionable.
Jawab singkat namun informatif (maksimal 4-5 kalimat).
EOT;

        $messages = [];
        foreach ($history as $h) {
            $messages[] = ['role' => $h['role'], 'content' => $h['message']];
        }

        $contextMessage = $this->buildContextMessage($financialData, $question);
        $messages[] = ['role' => 'user', 'content' => $contextMessage];

        try {
            $response = $this->client->post('/v1/messages', [
                'headers' => [
                    'x-api-key' => $this->apiKey,
                    'anthropic-version' => '2023-06-01',
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'model' => $this->model,
                    'max_tokens' => 1024,
                    'system' => $systemPrompt,
                    'messages' => $messages,
                ],
            ]);

            $body = json_decode($response->getBody()->getContents(), true);

            return $body['content'][0]['text'] ?? 'Maaf, terjadi kesalahan.';
        } catch (\Exception $e) {
            Log::error('Claude API error: ' . $e->getMessage());

            return 'Maaf, AI tidak bisa dijangkau saat ini. Coba beberapa saat lagi.';
        }
    }

    private function buildContextMessage(array $data, string $question): string
    {
        return <<<EOT
=== DATA KEUANGAN USAHA ===
Nama Usaha: {$data['nama_usaha']}
Jenis Usaha: {$data['jenis_usaha']}

BULAN INI ({$data['bulan']}):
- Total Pemasukan: Rp {$data['income_bulan']}
- Total Pengeluaran: Rp {$data['expense_bulan']}
- Keuntungan Bersih: Rp {$data['profit_bulan']}

TOTAL KESELURUHAN:
- Total Pemasukan: Rp {$data['income_total']}
- Total Pengeluaran: Rp {$data['expense_total']}
- Keuntungan Total: Rp {$data['profit_total']}

5 TRANSAKSI TERAKHIR:
{$data['transaksi_terakhir']}

=== PERTANYAAN USER ===
{$question}
EOT;
    }
}
