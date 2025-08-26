<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'department',
        'location',
        'type',
        'min_experience',
        'description',
        'requirements',
        'status',
    ];

    /**
     * Get all applications for this job
     */
    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    /**
     * Get active applications for this job
     */
    public function activeApplications()
    {
        return $this->hasMany(Application::class)->whereIn('status', ['pending', 'reviewing']);
    }

    /**
     * Check if job is active
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }
}