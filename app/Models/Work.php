<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Work extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'image',
        'icon',
        'order',
        'is_active',
        'section_id',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer',
    ];

    /**
     * Get active works ordered by order field
     */
    public static function getActive()
    {
        return self::where('is_active', true)
            ->orderBy('order')
            ->orderBy('id')
            ->get();
    }

    public function getImagePathAttribute()
    {
        return asset('storage/' . $this->image);
    }

    /**
     * Get the section that owns the work
     */
    public function section()
    {
        return $this->belongsTo(Section::class);
    }
}
