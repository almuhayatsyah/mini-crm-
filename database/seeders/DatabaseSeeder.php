<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Service;
use App\Models\Subscription;
use App\Models\Invoice;
use App\Models\Expense;
use App\Models\Ticket;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Services first
        $service1 = Service::create([
            'name' => 'Website UMKM Premium',
            'price' => 500000,
            'type' => 'recurring',
            'category' => 'web_development',
        ]);

        $service2 = Service::create([
            'name' => 'Landing Page Custom',
            'price' => 2000000,
            'type' => 'one_time',
            'category' => 'web_development',
        ]);

        $service3 = Service::create([
            'name' => 'Maintenance & Hosting',
            'price' => 300000,
            'type' => 'recurring',
            'category' => 'web_development',
        ]);

        // Pre-Wedding Photography Packages - TWOPAD PHOTO SERIES
        $service4 = Service::create([
            'name' => 'Foto Pre-Wedding - Paket Meukanciah',
            'price' => 4600000,
            'type' => 'one_time',
            'category' => 'photography',
            'description' => "Paket Premium mencakup:\n- Akad\n- Post Wedding (PW)\n- Resepsi (Intal Linto)\n- Antar Dara Baroe\n- Album 80 Lembar\n- Manoe Pucok\n- Cetak 24 inch + Bingkai (2 lembar)\n- File Photo full edit (Google Drive)\n- Cetak 12 inch + Bingkai (2 lembar)\n- Flash Disk 16 GB (File Photo)\n- Bainai",
        ]);

        $service5 = Service::create([
            'name' => 'Foto Pre-Wedding - Paket Meukeutam',
            'price' => 3600000,
            'type' => 'one_time',
            'category' => 'photography',
            'description' => "Paket Lengkap mencakup:\n- Akad\n- Pre/Post Wedding (PW)\n- Resepsi (Intal Linto)\n- Album 80 Lembar\n- Manoe Pucok\n- Cetak 24 inch + Bingkai (2 lembar)\n- File Photo full edit (Google Drive)\n- Flashdisk 16GB (File Photo)\n- FREE STUDIO (OPSIONAL)",
        ]);

        $service6 = Service::create([
            'name' => 'Foto Pre-Wedding - Paket Meuhasee',
            'price' => 1700000,
            'type' => 'one_time',
            'category' => 'photography',
            'description' => "Paket Hemat mencakup:\n- Akad\n- Pre/Post Wedding (PW)\n- Album 40 Lembar\n- Cetak 12 inch + Bingkai (2 lembar)\n- File Photo full edit (Google Drive)\n- Flashdisk 16GB (File Photo)",
        ]);

        // Create Clients
        $client1 = Client::create([
            'name' => 'Budi Santoso',
            'business_name' => 'Toko Elektronik Jaya',
            'phone' => '628123456789',
            'address' => 'Jl. Sudirman No. 123, Jakarta',
            'status' => 'active',
            'notes' => 'Pak Budi, usia 50 tahun, formal dan sopan. Bisnis elektronik sudah 20 tahun.',
        ]);

        $client2 = Client::create([
            'name' => 'Sari Wijaya',
            'business_name' => 'Butik Modern Sari',
            'phone' => '628234567890',
            'address' => 'Jl. Gatot Subroto No. 45, Bandung',
            'status' => 'active',
            'notes' => 'Anak muda, casual, friendly. Suka fashion dan trend terkini.',
        ]);

        $client3 = Client::create([
            'name' => 'Ahmad Fauzi',
            'business_name' => 'Warung Makan Sederhana',
            'phone' => '628345678901',
            'address' => 'Jl. Diponegoro No. 78, Surabaya',
            'status' => 'lead',
            'notes' => 'Baru mulai bisnis kuliner, mencari solusi digital yang terjangkau.',
        ]);

        $client4 = Client::create([
            'name' => 'Rina Kusuma',
            'business_name' => 'Keripik Modern',
            'phone' => '628456789012',
            'address' => 'Jl. Ahmad Yani No. 90, Malang',
            'status' => 'churn',
            'notes' => 'Professional, business-minded. Pernah pakai layanan tapi berhenti 6 bulan lalu.',
        ]);

        // Create Subscriptions (Technical Assets)
        $sub1 = Subscription::create([
            'client_id' => $client1->id,
            'service_id' => $service1->id,
            'domain' => 'tokoelektronikjaya.com',
            'hosting_provider' => 'Niagahoster',
            'repo_link' => 'https://github.com/example/tokoelektronikjaya',
            'start_date' => Carbon::now()->subMonths(6),
            'expired_at' => Carbon::now()->addDays(25), // Expiring soon!
            'status' => 'active',
        ]);

        $sub2 = Subscription::create([
            'client_id' => $client2->id,
            'service_id' => $service1->id,
            'domain' => 'butikmodernsari.com',
            'hosting_provider' => 'Vercel',
            'repo_link' => 'https://github.com/example/butikmodernsari',
            'start_date' => Carbon::now()->subMonths(3),
            'expired_at' => Carbon::now()->addMonths(9),
            'status' => 'active',
        ]);

        // Create Invoices
        Invoice::create([
            'client_id' => $client1->id,
            'subscription_id' => $sub1->id,
            'amount' => 500000,
            'status' => 'paid',
            'due_date' => Carbon::now()->subDays(5),
            'paid_at' => Carbon::now()->subDays(3),
        ]);

        Invoice::create([
            'client_id' => $client2->id,
            'subscription_id' => $sub2->id,
            'amount' => 500000,
            'status' => 'unpaid',
            'due_date' => Carbon::now()->addDays(7),
        ]);

        Invoice::create([
            'client_id' => $client3->id,
            'subscription_id' => null,
            'amount' => 2000000,
            'status' => 'unpaid',
            'due_date' => Carbon::now()->subDays(3), // Overdue
        ]);

        // Create Expenses
        Expense::create([
            'description' => 'VPS DigitalOcean - Bulan Desember',
            'amount' => 120000,
            'category' => 'server',
            'expense_date' => Carbon::now()->subDays(10),
        ]);

        Expense::create([
            'description' => 'Domain .com - tokojaya',
            'amount' => 150000,
            'category' => 'domain',
            'expense_date' => Carbon::now()->subDays(5),
        ]);

        Expense::create([
            'description' => 'Canva Pro Subscription',
            'amount' => 75000,
            'category' => 'tools',
            'expense_date' => Carbon::now()->subDays(2),
        ]);

        Expense::create([
            'description' => 'Facebook Ads Campaign',
            'amount' => 300000,
            'category' => 'ads',
            'expense_date' => Carbon::now()->subDay(),
        ]);

        // Create Tickets
        Ticket::create([
            'client_id' => $client1->id,
            'subject' => 'Website Loading Lambat',
            'description' => 'Website toko saya jadi lambat sejak kemarin. Mohon dicek ya pak.',
            'status' => 'in_progress',
        ]);

        Ticket::create([
            'client_id' => $client2->id,
            'subject' => 'Update Katalog Produk',
            'description' => 'Mau update katalog produk baru, tolong dibantu ya!',
            'status' => 'open',
        ]);

        Ticket::create([
            'client_id' => $client1->id,
            'subject' => 'Form Kontak Error',
            'description' => 'Form kontak tidak bisa kirim email.',
            'status' => 'closed',
            'resolved_at' => Carbon::now()->subDays(3),
        ]);
    }
}
