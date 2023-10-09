<?php

namespace App\Console\Commands\AllotmentReleaseOrders;

use App\Enums\AroState;
use App\Models\AllotmentReleaseOrderItem;
use App\Traits\AllotmentReleaseOrders\AllotmentReleaseOrderItemable;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class RecalculateAroItem extends Command
{
    use AllotmentReleaseOrderItemable;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'aro-item:recalculate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Recalculate ARO item amounts.';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $allotmentReleaseOrderItems = AllotmentReleaseOrderItem::where('balance_appropriation', '<', 0)
            ->where('state', AroState::APPROVED)->get();

        $this->info('Searching for aro items with negative balance appropriation...');

        if ($allotmentReleaseOrderItems->count() === 0) {
            return $this->info('No aro item found.');
        }

        try {
            $progressBar = $this->output->createProgressBar($allotmentReleaseOrderItems->count());
            $progressBar->start();
            foreach ($allotmentReleaseOrderItems as $allotmentReleaseOrderItem) {
                $allotmentReleaseOrderItem->present_release = 0;
                $allotmentReleaseOrderItem->total_release = bcadd($allotmentReleaseOrderItem->prior_release, $allotmentReleaseOrderItem->present_release, 2);
                $allotmentReleaseOrderItem->balance_appropriation = bcsub(
                    bcadd($allotmentReleaseOrderItem->total_appropriation, $allotmentReleaseOrderItem->reserved, 2),
                    $allotmentReleaseOrderItem->total_release,
                    2
                );
                $allotmentReleaseOrderItem->save();
                $this->updateAroItemAmounts($allotmentReleaseOrderItem);
                $progressBar->advance();
            }
            $progressBar->finish();
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            throw ($th);
        }

        $this->newLine();
        $this->info('The aro items has been recalculated.');
    }
}
