<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PageSection extends Model
{
    use HasFactory;

    protected $fillable = [
        'page_slug',
        'component_id',
        'settings',
        'content',
        'sort_order',
        'is_visible',
        'section_id'
    ];

    protected $casts = [
        'settings' => 'array',
        'content' => 'array',
        'is_visible' => 'boolean'
    ];

    /**
     * Get the component library this section uses
     */
    public function component()
    {
        return $this->belongsTo(ComponentLibrary::class, 'component_id');
    }

    /**
     * Get the style for this section
     */
    public function style()
    {
        return $this->hasOne(SectionStyle::class);
    }
}
