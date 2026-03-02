<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Section extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'icon',
        'order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer',
    ];

    /**
     * Get all works for this section
     */
    public function works()
    {
        return $this->hasMany(Work::class)->orderBy('order');
    }

    /**
     * Get active works for this section
     */
    public function activeWorks()
    {
        return $this->works()->where('is_active', true);
    }

    /**
     * Get active sections ordered by order field
     */
    public static function getActive()
    {
        return self::where('is_active', true)
            ->orderBy('order')
            ->orderBy('id')
            ->get();
    }
}
