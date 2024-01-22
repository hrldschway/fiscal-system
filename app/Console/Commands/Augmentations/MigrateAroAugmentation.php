<?php

namespace App\Console\Commands\Augmentations;

use App\Enums\AroState;
use App\Models\AllotmentReleaseOrderItem;
use App\Models\Augmentation;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class MigrateAroAugmentation extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'augmentation:migrate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Migrate augmentations from allotment release order to be able to attach multiple AROs.';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**p
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $selectedAugmentation = Augmentation::where('id', $this->ask('Enter the augmentation ID: '))->first();
        if ($selectedAugmentation) {
            $allotedAugmentationAmount = (float) DB::table('allotment_release_order_item_augmentation')
                ->select('amount')->pluck('amount')->first();

            if ($allotedAugmentationAmount && ($allotedAugmentationAmount == $selectedAugmentation->amount)) {
                return $this->warn('The augmentation has allocated allotment amount.');
            }

            try {
                DB::beginTransaction();
                $augmentationAmount = (float) $selectedAugmentation->amount;
                $allotmentReleaseOrderItems = AllotmentReleaseOrderItem::select('allotment_release_order_items.*')
                    ->join('allotment_release_orders', 'allotment_release_orders.id', 'allotment_release_order_items.allotment_release_order_id')
                    ->where('allotment_release_orders.year', getSelectedYear())
                    ->where('allotment_release_orders.responsibility_center_id', $selectedAugmentation->source_responsibility_center_id)
                    ->where('allotment_release_order_items.chart_of_account_id', $selectedAugmentation->source_chart_of_account_id)
                    ->where('allotment_release_order_items.state', AroState::APPROVED)
                    ->where('allotment_release_order_items.present_release', '>', 0)
                    ->get();

                foreach ($allotmentReleaseOrderItems as $allotmentReleaseOrderItem) {
                    if ($allotmentReleaseOrderItem->present_release >= $augmentationAmount) {
                        $updatedAllotmentReleaseOrderItemAmount = $allotmentReleaseOrderItem->present_release - $augmentationAmount;
                        $allocatedAugmentationAmount = $augmentationAmount;
                        $augmentationAmount = 0;
                    } else {
                        $updatedAllotmentReleaseOrderItemAmount = 0;
                        $allocatedAugmentationAmount = $allotmentReleaseOrderItem->present_release;
                        $augmentationAmount -= $allotmentReleaseOrderItem->present_release;
                    }

                    if ($allocatedAugmentationAmount) {
                        $selectedAugmentation->allotmentReleaseOrderItems()->attach($allotmentReleaseOrderItem->id, ['amount' => $allocatedAugmentationAmount]);
                    }

                    $allotmentReleaseOrderItem->prior_release = (float) AllotmentReleaseOrderItem::selectRaw('SUM(allotment_release_order_items.present_release) AS prior_release')
                        ->join('allotment_release_orders as aro', 'aro.id', 'allotment_release_order_items.allotment_release_order_id')
                        ->where(
                            'aro.responsibility_center_id',
                            $allotmentReleaseOrderItem->allotmentReleaseOrder()
                                ->select('responsibility_center_id')
                                ->pluck('responsibility_center_id')->first()
                        )
                        ->where('aro.year', getSelectedYear())
                        ->where('allotment_release_order_items.chart_of_account_id', $allotmentReleaseOrderItem->chart_of_account_id)
                        ->where('allotment_release_order_items.state', AroState::APPROVED)
                        ->where('allotment_release_order_items.id', '<', $allotmentReleaseOrderItem->id)
                        ->pluck('prior_release')
                        ->first();
                    $allotmentReleaseOrderItem->present_release = $updatedAllotmentReleaseOrderItemAmount;
                    $allotmentReleaseOrderItem->total_release = bcadd($allotmentReleaseOrderItem->prior_release, $allotmentReleaseOrderItem->present_release, 2);
                    $allotmentReleaseOrderItem->balance_appropriation = bcsub(
                        bcadd($allotmentReleaseOrderItem->total_appropriation, $allotmentReleaseOrderItem->reserved, 2),
                        $allotmentReleaseOrderItem->total_release,
                        2
                    );

                    $allotmentReleaseOrderItem->save();

                    if ($augmentationAmount === 0) {
                        continue;
                    }
                }
                DB::commit();
            } catch (\Throwable $th) {
                DB::rollBack();
                throw ($th);
            }
        } else {
            $this->error('The selected augmentation doesn\'t exist.');
        }
    }
}
