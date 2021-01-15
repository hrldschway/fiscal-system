<?php

namespace App\Console\Commands;

use App\Models\Board;
use App\Services\BoardService;
use Illuminate\Console\Command;

class FillDepartment extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'department:fill';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fill the department enum to the database.';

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
    public function handle(BoardService $boardService)
    {
        $boardService->fillRoles();

        $this->table(['Board', 'Created at'], Board::all(['name', 'created_at'])->toArray());
    }
}
