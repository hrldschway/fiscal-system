<?php

namespace App\QueryBuilders;

use Illuminate\Database\Eloquent\Builder;

class ScbaaQueryBuilder extends Builder
{
    public function selectPath(int $id): self
    {
        return $this->selectRaw('getPath(`id`) as path_id')->where('id', $id);
    }

    public function selectChildren(int $id, string $path): self
    {
        return $this->select('*')->selectRaw('getPath(`id`) as path_id')
            ->havingRaw('SUBSTRING(path_id, 1, ' . strlen($path)
                . ') COLLATE utf8mb4_general_ci = \'' . $path . '\'')
            ->where('id', '!=', $id);
    }
}
