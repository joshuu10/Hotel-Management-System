<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Branding extends Model
{
    use HasFactory;

    protected $table = 'branding';

    protected $fillable = [
        'property_id',
        'logo_path',
        'primary_color',
        'theme_settings',
    ];

    protected function casts(): array
    {
        return [
            'theme_settings' => 'array',
        ];
    }

    public function property()
    {
        return $this->belongsTo(Property::class);
    }
}
