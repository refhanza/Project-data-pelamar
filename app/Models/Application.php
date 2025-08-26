<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'job_id',
        'cover_letter',
        'status',
        'experience_score',
        'admin_notes',
        'applied_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'applied_at' => 'datetime',
    ];

    /**
     * Get the user who submitted this application
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the job this application is for
     */
    public function job()
    {
        return $this->belongsTo(Job::class);
    }

    /**
     * Get status in Indonesian
     */
    public function getStatusInIndonesian(): string
    {
        $statusMap = [
            'pending' => 'Menunggu Review',
            'reviewing' => 'Sedang Direview',
            'accepted' => 'Diterima',
            'rejected' => 'Ditolak'
        ];

        return $statusMap[$this->status] ?? $this->status;
    }

    /**
     * Get status badge class for UI
     */
    public function getStatusBadgeClass(): string
    {
        $classMap = [
            'pending' => 'bg-yellow-100 text-yellow-800',
            'reviewing' => 'bg-blue-100 text-blue-800',
            'accepted' => 'bg-green-100 text-green-800',
            'rejected' => 'bg-red-100 text-red-800'
        ];

        return $classMap[$this->status] ?? 'bg-gray-100 text-gray-800';
    }
}