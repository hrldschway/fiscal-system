<?php

namespace App\Jobs\Report;

use App\Exports\SaaobLumpSumExport;
use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class LumpSumJob implements ShouldQueue
{
    use Batchable, Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private $responsibilityCenterTypeId, $fundAccountId, $startDate, $endDate;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(string $responsibilityCenterTypeId, string $fundAccountId, string $startDate, string $endDate)
    {
        $this->responsibilityCenterTypeId = $responsibilityCenterTypeId;
        $this->fundAccountId = $fundAccountId;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        return (new SaaobLumpSumExport)
            ->forResponsibilityCenterType($this->responsibilityCenterTypeId)
            ->forFundAccount($this->fundAccountId)
            ->forStartDate($this->startDate)
            ->forEndDate($this->endDate)
            ->queue('saaob-lump-sum.xlsx', 'public');
    }
}
