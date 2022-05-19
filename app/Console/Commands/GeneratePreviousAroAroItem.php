<?php

namespace App\Console\Commands;

use App\Enums\AroState;
use App\Models\AllotmentReleaseOrder;
use App\Models\AllotmentReleaseOrderItem;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

class GeneratePreviousAroAroItem extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'aro-item:generate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate missing allotment release order items from previous allotment release order of responsibility center.';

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
        $this->info('Generating missing allotment release order items.');
        $this->withProgressBar(AllotmentReleaseOrder::all(), function ($allotmentReleaseOrder) {
            $this->genereteMissingAroItems($allotmentReleaseOrder);
        });
        $this->newLine();
        $this->info('Generated missing allotment release order items.');
    }

    protected function genereteMissingAroItems(AllotmentReleaseOrder $allotmentReleaseOrder)
    {
        $totalCountGenerated = 0;

        $allotmentReleaseOrderItemIds = $allotmentReleaseOrder->allotmentReleaseOrderItems()->pluck('chart_of_account_id');

        $previousAllotmentReleaseOrderDateOfIssue = Carbon::parse($allotmentReleaseOrder->date_of_issue);

        $previousAllotmentReleaseOrder = AllotmentReleaseOrder::where('responsibility_center_id', $allotmentReleaseOrder->responsibility_center_id)
            ->whereMonth('date_of_issue', $previousAllotmentReleaseOrderDateOfIssue->subMonth()->month)
            ->whereYear('date_of_issue',  $previousAllotmentReleaseOrderDateOfIssue->year)->first();

        if ($previousAllotmentReleaseOrder) {
            $previousAllotmentReleaseOrderItems = $previousAllotmentReleaseOrder->allotmentReleaseOrderItems()
                ->whereNotIn('chart_of_account_id', $allotmentReleaseOrderItemIds)->get();
            foreach ($previousAllotmentReleaseOrderItems as $previousAllotmentReleaseOrderItem) {
                $allotmentReleaseOrderItem = AllotmentReleaseOrderItem::firstOrNew([
                    'allotment_release_order_id' => $allotmentReleaseOrder->id,
                    'chart_of_account_id' => $previousAllotmentReleaseOrderItem->chart_of_account_id,
                    'total_appropriation' => $previousAllotmentReleaseOrderItem->total_appropriation,
                    'reserved' => 0,
                    'net_program' => $previousAllotmentReleaseOrderItem->total_appropriation,
                    'prior_release' => $previousAllotmentReleaseOrderItem->total_release,
                    'present_release' => 0,
                    'total_release' => $previousAllotmentReleaseOrderItem->total_release,
                    'balance_appropriation' => $previousAllotmentReleaseOrderItem->balance_appropriation,
                ]);

                $allotmentReleaseOrderItem->state = AroState::APPROVED;
                $allotmentReleaseOrderItem->save();
                $totalCountGenerated++;
            }
        }

        return $totalCountGenerated;
    }
}
