<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SectionStyle extends Model
{
    use HasFactory;

    protected $fillable = [
        'page_section_id',
        'colors',
        'fonts',
        'spacing',
        'layout',
        'background_image',
        'background_type',
        'custom_css'
    ];

    protected $casts = [
        'colors' => 'array',
        'fonts' => 'array',
        'spacing' => 'array',
        'layout' => 'array',
        'custom_css' => 'array'
    ];

    /**
     * Get the page section this style belongs to
     */
    public function pageSection()
    {
        return $this->belongsTo(PageSection::class);
    }
}
