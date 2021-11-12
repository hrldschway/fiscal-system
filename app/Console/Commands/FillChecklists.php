<?php

namespace App\Console\Commands;

use App\Models\Checklist;
use App\Services\ChecklistService;
use Illuminate\Console\Command;

class FillChecklists extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'checklist:fill';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fill the checklists table with records.';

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
    public function handle(ChecklistService $checklistService)
    {
        $checklistService->fillChecklists();
        $this->table(['Code', 'Description'], Checklist::all(['code', 'description'])->toArray());
    }
}
