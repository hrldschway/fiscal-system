<?php

namespace App\Console\Commands;

use App\Models\AllotmentReleaseOrder;
use Illuminate\Console\Command;

class GenerateAroNo extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'aro:generate-no';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate ARO Number';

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
        $this->info('Generating ARO numbers.');
        $allotmentReleaseOrders = AllotmentReleaseOrder::select('id', 'aro_no', 'year')->whereNull('aro_no')->get();
        $totalAroCount = count($allotmentReleaseOrders);
        $bar = $this->output->createProgressBar($totalAroCount);
        foreach ($allotmentReleaseOrders->groupBy('year') as $allotmentReleaseOrders) {
            foreach ($allotmentReleaseOrders as $iteration => $allotmentReleaseOrder) {
                $allotmentReleaseOrder->aro_no = $iteration + 1;
                $allotmentReleaseOrder->save();
                $bar->advance();
            }
        }
        $bar->finish();
        $this->newLine();
        $this->info('Generated ARO nos for ' . $totalAroCount . ' allotment release orders.');
    }
}
