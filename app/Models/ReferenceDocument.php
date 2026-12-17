<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReferenceDocument extends Model
{
    protected $table = 'reference_documents';

    protected $fillable = [
        'title',
        'file_path',
        'sort_order',
    ];
}
