<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'company',
        'position',
        'start_date',
        'end_date',
        'years',
        'description',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    /**
     * Get the user that owns this experience
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Check if this is current job (end_date is null)
     */
    public function isCurrent(): bool
    {
        return is_null($this->end_date);
    }

    /**
     * Get formatted duration
     */
    public function getDuration(): string
    {
        $start = $this->start_date->format('M Y');
        $end = $this->isCurrent() ? 'Sekarang' : $this->end_date->format('M Y');
        
        return "{$start} - {$end}";
    }
}