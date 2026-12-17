<?php

namespace App\Console\Commands;

use App\Models\MedicineStock;
use Illuminate\Console\Command;

class CheckMedicineExpiry extends Command
{
    protected $signature = 'medicines:check-expiry';
    protected $description = 'Flag emergency medicines that are expiring within 7 days';

    public function handle(): int
    {
        $count = MedicineStock::whereDate('expiry_date', '<=', now()->addDays(7))
            ->where('is_expiring_soon', false)
            ->update(['is_expiring_soon' => true]);

        $this->info("Checked medicine stocks. Flagged {$count} medicine(s) as expiring soon.");

        return Command::SUCCESS;
    }
}