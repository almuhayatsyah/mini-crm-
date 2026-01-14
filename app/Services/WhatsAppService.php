<?php

namespace App\Services;

use App\Models\Client;
use App\Models\Invoice;

class WhatsAppService
{
    /**
     * Generate WhatsApp link with pre-filled message
     */
    public function generateWaLink(string $phone, string $message): string
    {
        $formattedPhone = $this->formatPhoneNumber($phone);
        $encodedMessage = urlencode($message);
        
        return "https://wa.me/{$formattedPhone}?text={$encodedMessage}";
    }

    /**
     * Format phone number to ensure 62xxx format (no + or spaces)
     */
    public function formatPhoneNumber(string $phone): string
    {
        // Remove all non-numeric characters
        $phone = preg_replace('/[^0-9]/', '', $phone);
        
        // Convert to 62 format
        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        } elseif (str_starts_with($phone, '+62')) {
            $phone = substr($phone, 1);
        } elseif (!str_starts_with($phone, '62')) {
            $phone = '62' . $phone;
        }
        
        return $phone;
    }

    /**
     * Generate payment reminder WhatsApp link
     */
    public function generatePaymentReminderLink(Invoice $invoice): string
    {
        $client = $invoice->client;
        $aiService = new AiService();
        
        $message = $aiService->generatePaymentReminder($invoice, $client);
        
        return $this->generateWaLink($client->phone, $message);
    }

    /**
     * Generate welcome message WhatsApp link
     */
    public function generateWelcomeLink(Client $client, string $message): string
    {
        return $this->generateWaLink($client->phone, $message);
    }

    /**
     * Generate custom message link for a client
     */
    public function generateCustomLink(Client $client, string $message): string
    {
        return $this->generateWaLink($client->phone, $message);
    }

    /**
     * Get direct WhatsApp link (no message)
     */
    public function getDirectLink(string $phone): string
    {
        $formattedPhone = $this->formatPhoneNumber($phone);
        return "https://wa.me/{$formattedPhone}";
    }
}
