<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    use HasFactory;

    protected $table = 'testimonials';

    protected $fillable = [
        'customer_name',
        'role',
        'quote',
        'avatar_path',
        'is_featured',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
    ];

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function initials(): string
    {
        $parts = preg_split('/\s+/', trim($this->customer_name));

        if (empty($parts)) {
            return 'HF';
        }

        $initials = mb_substr($parts[0], 0, 1);

        if (isset($parts[1])) {
            $initials .= mb_substr($parts[1], 0, 1);
        }

        return mb_strtoupper($initials);
    }
}
