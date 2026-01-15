<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tour extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'description',
        'category',
        'price',
        'duration',
        'location',
        'image_url',
        'max_participants',
        'available_dates',
        'is_active',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'available_dates' => 'array',
            'is_active' => 'boolean',
        ];
    }

    /**
     * 투어의 주문 목록
     */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    /**
     * 카테고리별 스코프
     */
    public function scopeByCategory($query, string $category)
    {
        return $query->where('category', $category);
    }

    /**
     * 활성화된 투어만
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
