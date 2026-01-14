<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ComponentLibrary extends Model
{
    use HasFactory;

    protected $table = 'component_library';

    protected $fillable = [
        'name',
        'slug',
        'category',
        'component_path',
        'description',
        'default_settings',
        'editable_fields',
        'preview_image',
        'is_active',
        'sort_order'
    ];

    protected $casts = [
        'default_settings' => 'array',
        'editable_fields' => 'array',
        'is_active' => 'boolean'
    ];

    /**
     * Get all page sections using this component
     */
    public function pageSections()
    {
        return $this->hasMany(PageSection::class, 'component_id');
    }
}
