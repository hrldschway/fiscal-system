<?php declare(strict_types = 1);

namespace App\Services;

use App\Enums\Department;
use App\Models\Board;

class BoardService
{
    public function fillRoles()
    {
        $departments = Department::getValues();

        Board::whereNotIn('name', $departments)->delete();

        foreach ($departments as $department) {
            Board::firstOrCreate([
                'name' => $department,
                'department' => $department,
            ]);
        }
    }
}
