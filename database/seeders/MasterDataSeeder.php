<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MasterDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Products
        $products = [
            ['name' => 'Payment Gateway', 'code' => 'PG'],
            ['name' => 'E-Wallet', 'code' => 'EW'],
            ['name' => 'Virtual Account', 'code' => 'VA'],
            ['name' => 'QRIS', 'code' => 'QRIS'],
            ['name' => 'Direct Debit', 'code' => 'DD'],
            ['name' => 'Mobile Banking', 'code' => 'MB'],
            ['name' => 'Internet Banking', 'code' => 'IB'],
            ['name' => 'ATM Transfer', 'code' => 'ATM'],
        ];

        foreach ($products as $product) {
            DB::table('products')->insert([
                'name' => $product['name'],
                'code' => $product['code'],
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Categories
        $categories = [
            ['name' => 'Technical Issue', 'code' => 'TECH', 'description' => 'Technical problems and bugs'],
            ['name' => 'Transaction Failed', 'code' => 'FAIL', 'description' => 'Failed transactions'],
            ['name' => 'Settlement', 'code' => 'SETTLE', 'description' => 'Settlement related issues'],
            ['name' => 'Refund', 'code' => 'REFUND', 'description' => 'Refund requests'],
            ['name' => 'Integration', 'code' => 'INT', 'description' => 'Integration support'],
            ['name' => 'Account Issue', 'code' => 'ACC', 'description' => 'Account related problems'],
            ['name' => 'Payment Issue', 'code' => 'PAY', 'description' => 'Payment processing issues'],
            ['name' => 'Others', 'code' => 'OTH', 'description' => 'Other issues'],
        ];

        foreach ($categories as $category) {
            DB::table('categories')->insert([
                'name' => $category['name'],
                'code' => $category['code'],
                'description' => $category['description'],
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Billers
        $billers = [
            ['name' => 'PLN', 'code' => 'PLN', 'category' => 'Electricity'],
            ['name' => 'BPJS', 'code' => 'BPJS', 'category' => 'Insurance'],
            ['name' => 'Telkom', 'code' => 'TLKM', 'category' => 'Telecommunication'],
            ['name' => 'Indihome', 'code' => 'INDI', 'category' => 'Internet & TV'],
            ['name' => 'PDAM', 'code' => 'PDAM', 'category' => 'Water'],
            ['name' => 'Tri', 'code' => 'TRI', 'category' => 'Telecommunication'],
            ['name' => 'Telkomsel', 'code' => 'TSEL', 'category' => 'Telecommunication'],
            ['name' => 'XL', 'code' => 'XL', 'category' => 'Telecommunication'],
            ['name' => 'Indosat', 'code' => 'ISAT', 'category' => 'Telecommunication'],
            ['name' => 'Axis', 'code' => 'AXIS', 'category' => 'Telecommunication'],
        ];

        foreach ($billers as $biller) {
            DB::table('billers')->insert([
                'name' => $biller['name'],
                'code' => $biller['code'],
                'category' => $biller['category'],
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Transaction Types
        $transactionTypes = [
            ['name' => 'Inquiry', 'code' => 'INQ'],
            ['name' => 'Payment', 'code' => 'PAY'],
            ['name' => 'Transfer', 'code' => 'TRF'],
            ['name' => 'Top Up', 'code' => 'TOPUP'],
            ['name' => 'Withdrawal', 'code' => 'WD'],
            ['name' => 'Deposit', 'code' => 'DEP'],
            ['name' => 'Cancellation', 'code' => 'CANC'],
            ['name' => 'Reversal', 'code' => 'REV'],
        ];

        foreach ($transactionTypes as $type) {
            DB::table('transaction_types')->insert([
                'name' => $type['name'],
                'code' => $type['code'],
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
