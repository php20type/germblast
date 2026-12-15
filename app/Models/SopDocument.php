<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SopDocument extends Model
{
    protected $table = 'sop_documents';

    protected $fillable = [
        'sop_section_id',
        'sop_number',
        'name',
        'revision',
        'revision_date',
        'file_path',
        'sort_order',
    ];

    public function section()
    {
        return $this->belongsTo(SopSection::class, 'sop_section_id');
    }
}
