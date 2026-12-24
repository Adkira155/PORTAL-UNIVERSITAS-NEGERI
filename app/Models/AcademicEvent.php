<?php

namespace App\Models;

use App\Models\Concerns\HasImageUrl;
use Database\Factories\AcademicEventFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AcademicEvent extends Model
{
    /** @use HasFactory<AcademicEventFactory> */
    use HasFactory, HasImageUrl;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'location',
        'image',
        'academic_year',
        'semester',
        'category',
        'start_date',
        'end_date',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'is_published' => 'boolean',
        ];
    }
}
