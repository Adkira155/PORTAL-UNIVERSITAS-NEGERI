<?php

namespace App\Models;

use App\Models\Concerns\HasImageUrl;
use Database\Factories\AcademicEventFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AcademicEvent extends Model
{
    /** @use HasFactory<AcademicEventFactory> */
    use HasFactory, HasImageUrl;

    public const SEMESTERS = [
        'ganjil' => 'Ganjil',
        'genap' => 'Genap',
    ];

    public const CATEGORIES = [
        'krs' => ['label' => 'KRS', 'color' => 'primary'],
        'kuliah' => ['label' => 'Kuliah', 'color' => 'secondary'],
        'uts' => ['label' => 'UTS', 'color' => 'warning'],
        'uas' => ['label' => 'UAS', 'color' => 'error'],
        'libur' => ['label' => 'Libur', 'color' => 'success'],
        'lainnya' => ['label' => 'Lainnya', 'color' => 'secondary'],
    ];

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

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeForAcademicYear(Builder $query, string $academicYear): Builder
    {
        return $query->where('academic_year', $academicYear);
    }

    public function scopeForSemester(Builder $query, string $semester): Builder
    {
        return $query->where('semester', $semester);
    }

    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category]['label'] ?? ucfirst((string) $this->category);
    }

    public function categoryColor(): string
    {
        return self::CATEGORIES[$this->category]['color'] ?? 'primary';
    }

    public function semesterLabel(): string
    {
        return self::SEMESTERS[$this->semester] ?? ucfirst((string) $this->semester);
    }
}
