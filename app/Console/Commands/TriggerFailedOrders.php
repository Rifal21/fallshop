<?php

namespace App\Console\Commands;

use App\Jobs\OrderFailedJob;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Console\Command;

class TriggerFailedOrders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'orders:failed-orders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Trigger job to fail orders pending more than 1 hour';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $orders = Order::where('status', 'pending')
            ->where('created_at', '<=', Carbon::now()->subHour())
            ->get();

        if ($orders->isEmpty()) {
            $this->info('No pending orders older than 1 hour.');
            return 0;
        }

        foreach ($orders as $order) {
            OrderFailedJob::dispatch($order->id);
            $this->info("Dispatched OrderFailedJob for order ID: {$order->id}");
        }

        return 0;
    }
}
