<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SopSection extends Model
{
    protected $table = 'sop_sections';

    protected $fillable = [
        'name',
        'sort_order',
    ];

    public function documents()
    {
        return $this->hasMany(SopDocument::class, 'sop_section_id')->orderBy('sort_order');
    }
}
