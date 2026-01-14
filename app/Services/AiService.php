<?php

namespace App\Services;

use App\Models\Client;
use App\Models\AiLog;
use GuzzleHttp\Client as HttpClient;
use Exception;

class AiService
{
    protected $apiKey;
    protected $apiUrl = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent';

    public function __construct()
    {
        $this->apiKey = env('GEMINI_API_KEY');
    }

    /**
     * Generate personalized welcome message for a client
     * Currently using template-based messages (AI disabled)
     * To enable AI: uncomment the API call section below
     */
    public function generateWelcomeMessage(Client $client): ?string
    {
        $tone = $this->detectToneFromNotes($client->notes);
        
        // === AI DISABLED - Using Template Messages ===
        // Untuk mengaktifkan AI, uncomment kode di bawah dan comment return di bawahnya
        
        /*
        try {
            $prompt = $this->buildWelcomePrompt($client, $tone);
            $response = $this->callGeminiApi($prompt);
            
            if ($response) {
                AiLog::create([
                    'client_id' => $client->id,
                    'prompt_sent' => $prompt,
                    'generated_message' => $response,
                    'tokens_used' => $this->estimateTokens($prompt, $response),
                ]);
                return $response;
            }
        } catch (Exception $e) {
            \Log::error('AI Service Error: ' . $e->getMessage());
        }
        */
        
        // Using template-based messages
        return $this->generateFallbackMessage($client, $tone);
    }

    /**
     * Generate template-based message
     * Templates vary based on detected tone from client notes
     */
    protected function generateFallbackMessage(Client $client, string $tone): string
    {
        $name = $client->name;
        $business = $client->business_name ? " dari {$client->business_name}" : '';

        $templates = [
            'formal' => [
                "Assalamualaikum Bapak/Ibu {$name}{$business},\n\nTerima kasih atas kepercayaan Bapak/Ibu kepada layanan kami. Kami sangat senang bisa membantu mengembangkan bisnis Bapak/Ibu.\n\nMohon informasikan kebutuhan apa yang bisa kami bantu? 🙏",
                
                "Assalamualaikum Wr. Wb.\n\nDengan hormat,\nSalam kenal Bapak/Ibu {$name}{$business}. Terima kasih sudah menghubungi kami.\n\nApakah ada yang bisa kami bantu untuk kebutuhan digital bisnis Bapak/Ibu? 🙏",
                
                "Selamat pagi/siang/sore Bapak/Ibu {$name}{$business},\n\nTerima kasih sudah berkenan menghubungi kami. Kami siap membantu kebutuhan website dan digital bisnis Bapak/Ibu.\n\nSilakan sampaikan kebutuhan yang diperlukan. 🙏",
            ],
            'casual' => [
                "Halo Kak {$name}{$business}! 👋\n\nSeneng banget bisa kenalan sama kakak. Makasih udah tertarik sama layanan kami ya!\n\nBtw, ada yang bisa aku bantu kak? 😊",
                
                "Hi Kak {$name}! 🙌\n\nWah, makasih ya udah hubungi kami{$business}. Semoga kita bisa kerjasama ya!\n\nLangsung aja kak, ada project apa yang mau digarap? 🚀",
                
                "Haii Kak {$name}{$business}! ✨\n\nMakasih udah reach out ke kami. Excited banget nih bisa bantu kakak!\n\nCeritain dong kebutuhan kakak, biar kita bisa bantu sebaik mungkin 💪",
            ],
            'professional' => [
                "Halo Pak/Bu {$name}{$business},\n\nTerima kasih sudah tertarik dengan layanan kami. Kami siap membantu kebutuhan digital bisnis Anda.\n\nAda yang bisa kami bantu? 🙏",
                
                "Selamat datang Pak/Bu {$name}{$business}!\n\nSenang sekali bisa terhubung dengan Anda. Kami siap membantu mengembangkan presence digital bisnis Anda.\n\nBoleh diinformasikan kebutuhan apa yang sedang dicari? 🚀",
                
                "Halo Pak/Bu {$name}{$business},\n\nTerima kasih sudah menghubungi kami. Kami fokus membantu UMKM dan bisnis untuk go digital.\n\nApa yang bisa kami bantu untuk bisnis Anda? 💼",
            ],
        ];

        // Pick random template from the selected tone
        $selectedTemplates = $templates[$tone] ?? $templates['professional'];
        return $selectedTemplates[array_rand($selectedTemplates)];
    }

    /**
     * Detect appropriate tone from client notes
     */
    public function detectToneFromNotes(?string $notes): string
    {
        if (!$notes) {
            return 'professional';
        }

        $notes = strtolower($notes);
        
        // Keywords for formal/professional tone
        $formalKeywords = ['pak', 'bu', 'bapak', 'ibu', 'formal', 'professional', 'corporate', 'perusahaan', 'direktur', 'manager'];
        
        // Keywords for casual tone
        $casualKeywords = ['anak muda', 'santai', 'casual', 'friendly', 'teman', 'sahabat', 'kawan'];

        foreach ($formalKeywords as $keyword) {
            if (str_contains($notes, $keyword)) {
                return 'formal';
            }
        }

        foreach ($casualKeywords as $keyword) {
            if (str_contains($notes, $keyword)) {
                return 'casual';
            }
        }

        return 'professional';
    }

    /**
     * Build the prompt for welcome message generation
     */
    protected function buildWelcomePrompt(Client $client, string $tone): string
    {
        $toneInstructions = match($tone) {
            'formal' => 'gunakan bahasa yang sangat formal dan sopan, gunakan kata "Bapak/Ibu"',
            'casual' => 'gunakan bahasa yang santai dan friendly, seperti berbicara dengan teman',
            default => 'gunakan bahasa yang professional namun tetap ramah',
        };

        $businessInfo = $client->business_name ? " dengan bisnis {$client->business_name}" : '';
        $notesInfo = $client->notes ? "\n\nInformasi tambahan tentang klien: {$client->notes}" : '';

        return <<<PROMPT
Buatkan pesan WhatsApp pembuka untuk klien baru dengan detail berikut:
- Nama: {$client->name}{$businessInfo}
- Industri: Bisnis yang menggunakan jasa web development/digital services{$notesInfo}

Instruksi:
1. {$toneInstructions}
2. Jangan terlalu panjang, maksimal 3-4 kalimat
3. Sertakan ucapan terima kasih sudah tertarik dengan layanan
4. Tanyakan kebutuhan mereka dengan natural
5. JANGAN sertakan tanda tangan atau nama pengirim di akhir
6. Fokus pada membangun hubungan awal yang baik
7. Langsung berikan pesan saja, tanpa keterangan tambahan

Contoh tone {$tone}:
PROMPT;

        if ($tone === 'formal') {
            $prompt .= "\nContoh: Assalamualaikum Bapak/Ibu [Nama], terima kasih atas kepercayaan Bapak/Ibu kepada kami...";
        } elseif ($tone === 'casual') {
            $prompt .= "\nContoh: Halo kak [Nama]! Seneng banget bisa kenalan sama kakak...";
        } else {
            $prompt .= "\nContoh: Halo Pak/Bu [Nama], terima kasih sudah tertarik dengan layanan kami...";
        }

        return $prompt;
    }

    /**
     * Call Gemini API
     */
    protected function callGeminiApi(string $prompt): ?string
    {
        try {
            $client = new HttpClient();
            
            $response = $client->post($this->apiUrl . '?key=' . $this->apiKey, [
                'json' => [
                    'contents' => [
                        [
                            'parts' => [
                                ['text' => $prompt]
                            ]
                        ]
                    ],
                    'generationConfig' => [
                        'temperature' => 0.7,
                        'maxOutputTokens' => 300,
                    ]
                ],
                'headers' => [
                    'Content-Type' => 'application/json',
                ]
            ]);

            $body = json_decode($response->getBody()->getContents(), true);
            
            if (isset($body['candidates'][0]['content']['parts'][0]['text'])) {
                return trim($body['candidates'][0]['content']['parts'][0]['text']);
            }

            return null;
        } catch (Exception $e) {
            \Log::error('Gemini API Error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Estimate tokens used (rough estimation)
     */
    protected function estimateTokens(string $prompt, string $response): int
    {
        // Rough estimation: 1 token ≈ 4 characters for Indonesian
        $promptTokens = ceil(strlen($prompt) / 4);
        $responseTokens = ceil(strlen($response) / 4);
        
        return $promptTokens + $responseTokens;
    }

    /**
     * Generate payment reminder message
     */
    public function generatePaymentReminder($invoice, $client): string
    {
        $tone = $this->detectToneFromNotes($client->notes);
        
        if ($tone === 'formal') {
            $greeting = "Assalamualaikum Bapak/Ibu {$client->name}";
            $reminder = "kami ingin mengingatkan";
            $closing = "Terima kasih atas perhatian Bapak/Ibu";
        } elseif ($tone === 'casual') {
            $greeting = "Halo Kak {$client->name}";
            $reminder = "mau ngingetin nih";
            $closing = "Makasih ya kak";
        } else {
            $greeting = "Halo Pak/Bu {$client->name}";
            $reminder = "kami ingin mengingatkan";
            $closing = "Terima kasih";
        }

        $dueDate = $invoice->due_date->format('d F Y');
        $amount = $invoice->formatted_amount;

        return "{$greeting},\n\n{$reminder} untuk pembayaran invoice {$invoice->invoice_number} sebesar {$amount} yang jatuh tempo pada {$dueDate}.\n\n{$closing}! 🙏";
    }
}
