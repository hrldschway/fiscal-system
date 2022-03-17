<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DocumentHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'batch',
        'data',
        'document_type',
        'file_path',
        'html',
        'is_done',
        'is_merge_file'
    ];
}
