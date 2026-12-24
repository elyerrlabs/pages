<?php

namespace Pages\App\Models;

use App\Contracts\Translatable;
use App\Support\HasTranslation;
use Pages\App\Models\Master;

class Page extends Master implements Translatable
{
    use HasTranslation;
    
    public $table = 'pages_blade_templates';

    protected $fillable = [
        'name',
        'slug',
        'path',
        'is_published',
        'is_draft',
        'index',
        'user_id'
    ];

    /**
     * Apply Translation for path
     * @return string[]
     */
    public function getTranslatableAttributes(): array
    {
        return [
            'path',
            'name',
            'slug'
        ];
    }
}
