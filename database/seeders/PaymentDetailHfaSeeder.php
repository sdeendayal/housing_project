<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class PaymentDetailHfaSeeder extends Seeder
{
    public function run(): void
    {
        $this->command?->info('Delegating to CashReceiptDetailsSeeder, InstallmentDueSeeder, and LedgerSeeder (new Excel files)...');

        $this->call([
            CashReceiptDetailsSeeder::class,
            InstallmentDueSeeder::class,
            LedgerSeeder::class,
        ]);
    }
}
