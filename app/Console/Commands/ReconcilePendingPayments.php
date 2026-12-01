<?php

namespace App\Console\Commands;

use App\Http\Controllers\PaymentController;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ReconcilePendingPayments extends Command
{
    protected $signature = 'app:reconcile-pending-payments {--limit=100 : Maximum pending transactions per run}';

    protected $description = 'Reconcile stale PENDING PhiCommerce payment transactions via Status Check API.';

    public function handle(): int
    {
        $isUatOrStaging = app()->environment('local', 'staging')
            || str_contains((string) config('services.phicommerce.url', ''), 'uat')
            || str_contains((string) config('services.phicommerce.url', ''), 'stage');

        $cutoff = $isUatOrStaging ? now()->subMinutes(5) : now()->subHours(24);
        $limit = max(1, (int) $this->option('limit'));

        $pending = DB::table('payment_transactions')
            ->where('status', 'PENDING')
            ->where('created_at', '<=', $cutoff)
            ->orderBy('id')
            ->limit($limit)
            ->get();

        if ($pending->isEmpty()) {
            $this->info('No stale PENDING transactions found.');
            return self::SUCCESS;
        }

        /** @var PaymentController $controller */
        $controller = app(PaymentController::class);
        $resolved = 0;

        foreach ($pending as $tx) {
            $outcome = $controller->reconcilePendingTransaction($tx, $isUatOrStaging);
            if ($outcome['status'] !== 'PENDING') {
                $resolved++;
            }
        }

        $this->info("Checked {$pending->count()} pending transactions; resolved {$resolved}.");

        return self::SUCCESS;
    }
}
