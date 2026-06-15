<?php

namespace Database\Seeders;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class DummyTicketSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();
        
        if ($users->isEmpty()) {
            echo "No users found. Please run UserSeeder first.\n";
            return;
        }

        $products = ['Mobile Banking', 'Internet Banking', 'ATM', 'Payment Gateway', 'Core Banking', 'E-Wallet'];
        $categories = ['Login Issue', 'Transaction Failed', 'System Error', 'Account Blocked', 'Transfer Error', 'Balance Inquiry'];
        $statuses = [Ticket::STATUS_OPEN, Ticket::STATUS_ASSIGNED, Ticket::STATUS_ON_PROGRESS, Ticket::STATUS_PENDING, Ticket::STATUS_RESOLVED];
        $priorities = [Ticket::PRIORITY_LOW, Ticket::PRIORITY_MEDIUM, Ticket::PRIORITY_HIGH, Ticket::PRIORITY_CRITICAL];
        $channels = ['WhatsApp', 'Email', 'Phone', 'Walk-in'];
        $transactionTypes = ['Transfer', 'Payment', 'Inquiry', 'Top-up'];
        $billers = ['PLN', 'PDAM', 'Telkom', 'BPJS', 'Pajak'];

        echo "Creating 50 dummy tickets...\n";

        for ($i = 0; $i < 50; $i++) {
            // Random date within last 60 days
            $daysAgo = rand(0, 60);
            $createdAt = Carbon::now()->subDays($daysAgo)->subHours(rand(0, 23))->subMinutes(rand(0, 59));
            
            // Random status with higher chance of resolved
            $statusWeights = [10, 10, 15, 15, 50]; // More resolved tickets
            $status = $this->weightedRandom($statuses, $statusWeights);
            
            // Random priority with higher chance of medium/low
            $priorityWeights = [10, 40, 35, 15];
            $priority = $this->weightedRandom($priorities, $priorityWeights);
            
            // Calculate resolved_at if status is resolved
            $resolvedAt = null;
            if ($status === Ticket::STATUS_RESOLVED) {
                $resolutionDays = rand(0, 5);
                $resolvedAt = $createdAt->copy()->addDays($resolutionDays)->addHours(rand(0, 23));
            }
            
            // Random assigned agent
            $assignedTo = $users->random()->id;
            $createdBy = $users->random()->id;
            
            Ticket::create([
                'ticket_number' => 'TKT-' . strtoupper(\Illuminate\Support\Str::random(8)),
                'channel' => $channels[array_rand($channels)],
                'product' => $products[array_rand($products)],
                'category' => $categories[array_rand($categories)],
                'biller' => $billers[array_rand($billers)],
                'transaction_type' => $transactionTypes[array_rand($transactionTypes)],
                'pemohon' => 'User ' . rand(1000, 9999),
                'lembaga' => 'Company ' . rand(1, 20),
                'permasalahan' => 'Issue with ' . strtolower($categories[array_rand($categories)]) . ' on ' . strtolower($products[array_rand($products)]),
                'priority' => $priority,
                'status' => $status,
                'assigned_to' => $assignedTo,
                'created_by' => $createdBy,
                'resolved_at' => $resolvedAt,
                'created_at' => $createdAt,
                'updated_at' => $status === Ticket::STATUS_RESOLVED ? $resolvedAt : Carbon::now(),
            ]);
        }

        echo "✅ 50 dummy tickets created successfully!\n";
        echo "📊 Distribution:\n";
        echo "   - Products: " . implode(', ', $products) . "\n";
        echo "   - Categories: " . implode(', ', $categories) . "\n";
        echo "   - Date range: Last 60 days\n";
        echo "   - Mix of all statuses and priorities\n";
    }

    /**
     * Get weighted random value.
     */
    private function weightedRandom(array $items, array $weights)
    {
        $totalWeight = array_sum($weights);
        $random = rand(1, $totalWeight);
        $currentWeight = 0;
        
        foreach ($weights as $index => $weight) {
            $currentWeight += $weight;
            if ($random <= $currentWeight) {
                return $items[$index];
            }
        }
        
        return $items[0];
    }
}
