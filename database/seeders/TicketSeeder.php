<?php

namespace Database\Seeders;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Seeder;

class TicketSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::where('is_active', true)->get();
        $admin = User::where('is_admin', true)->first();

        $channels = ['telegram', 'whatsapp', 'email', 'phone', 'web'];
        $products = ['Payment Gateway', 'E-Wallet', 'Virtual Account', 'QRIS', 'Direct Debit'];
        $categories = ['Technical Issue', 'Transaction Failed', 'Settlement', 'Refund', 'Integration'];
        $billers = ['PLN', 'BPJS', 'Telkom', 'Indihome', 'PDAM'];
        $transactionTypes = ['payment', 'topup', 'transfer', 'inquiry', 'other'];
        $priorities = ['low', 'medium', 'high', 'critical'];
        $statuses = ['open', 'assigned', 'on_progress', 'pending', 'resolved'];

        $organizations = [
            'PT. Teknologi Indonesia',
            'CV. Digital Solutions',
            'PT. Finansial Tech',
            'UD. Maju Jaya',
            'PT. E-Commerce Nusantara',
            'CV. Startup Hub',
            'PT. Retail Indonesia',
            'UD. Sumber Rejeki',
        ];

        $problems = [
            'Transaksi gagal dilakukan meskipun saldo sudah terpotong',
            'Tidak dapat login ke dashboard merchant',
            'Settlement belum masuk ke rekening hingga saat ini',
            'Refund belum diterima customer meskipun sudah diproses',
            'Integrasi API mengembalikan error 500',
            'Status transaksi tidak update hingga sekarang',
            'Customer komplain tentang duplikasi transaksi',
            'Webhook tidak diterima oleh sistem merchant',
            'Discrepancy antara laporan sistem dengan bank',
            'Timeout saat proses pembayaran',
        ];

        // Create 30 sample tickets
        for ($i = 0; $i < 30; $i++) {
            $status = $statuses[array_rand($statuses)];
            $createdAt = now()->subDays(rand(0, 30));

            $ticket = Ticket::create([
                'channel' => $channels[array_rand($channels)],
                'product' => $products[array_rand($products)],
                'category' => $categories[array_rand($categories)],
                'biller' => $billers[array_rand($billers)],
                'transaction_type' => $transactionTypes[array_rand($transactionTypes)],
                'pemohon' => 'Requester ' . ($i + 1),
                'lembaga' => $organizations[array_rand($organizations)],
                'permasalahan' => $problems[array_rand($problems)] . '. Ticket #' . ($i + 1),
                'priority' => $priorities[array_rand($priorities)],
                'status' => $status,
                'assigned_to' => $status !== 'open' ? $users->random()->id : null,
                'created_by' => $admin->id,
                'created_at' => $createdAt,
                'updated_at' => $createdAt->addHours(rand(1, 100)),
            ]);

            // Add resolved_at for resolved tickets
            if ($status === 'resolved') {
                $ticket->update(['resolved_at' => $ticket->updated_at]);
            }
        }
    }
}
