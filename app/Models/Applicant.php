<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Applicant extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'phone',
        'address',
        'date_of_birth',
        'gender',
        'nationality',
        'marital_status',
        'religion',
        'education',
        'skills',
        'summary',
        'linkedin_url',
        'portfolio_url',
        'photo_path',
        'cv_path',
        'emergency_contact_name',
        'emergency_contact_phone',
        'emergency_contact_relation',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'date_of_birth' => 'date',
    ];

    /**
     * Get the user that owns the applicant profile
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get age from date of birth
     */
    public function getAgeAttribute()
    {
        if (!$this->date_of_birth) {
            return null;
        }
        return $this->date_of_birth->age;
    }

    /**
     * Check if basic profile is complete
     */
    public function isBasicProfileComplete()
    {
        return !empty($this->phone) && 
               !empty($this->address) && 
               !empty($this->education) && 
               !empty($this->skills);
    }

    /**
     * Check if full profile is complete (including biodata)
     */
    public function isFullProfileComplete()
    {
        return $this->isBasicProfileComplete() &&
               !empty($this->summary) &&
               !empty($this->gender) &&
               !empty($this->nationality) &&
               $this->date_of_birth !== null;
    }

    /**
     * Get photo URL
     */
    public function getPhotoUrlAttribute()
    {
        if ($this->photo_path) {
            return asset('storage/' . $this->photo_path);
        }
        
        return asset('images/default-avatar.png');
    }

    /**
     * Get CV URL
     */
    public function getCvUrlAttribute()
    {
        if ($this->cv_path) {
            return asset('storage/' . $this->cv_path);
        }
        
        return null;
    }

    /**
     * Get CV filename
     */
    public function getCvFilenameAttribute()
    {
        if ($this->cv_path) {
            return basename($this->cv_path);
        }
        
        return null;
    }

    /**
     * Get profile completion percentage
     */
    public function getProfileCompletionAttribute()
    {
        $basicFields = ['phone', 'address', 'education', 'skills', 'summary'];
        $biodataFields = ['gender', 'nationality', 'date_of_birth'];
        $fileFields = ['photo_path', 'cv_path'];
        
        $completed = 0;
        
        // Basic fields (50%)
        foreach ($basicFields as $field) {
            if (!empty($this->{$field})) {
                $completed += 10; // Each field worth 10%
            }
        }
        
        // Biodata fields (30%)
        foreach ($biodataFields as $field) {
            if (!empty($this->{$field})) {
                $completed += 10; // Each field worth 10%
            }
        }
        
        // File fields (20%)
        foreach ($fileFields as $field) {
            if (!empty($this->{$field})) {
                $completed += 10; // Each field worth 10%
            }
        }
        
        return min($completed, 100);
    }

    /**
     * Get gender label
     */
    public function getGenderLabelAttribute()
    {
        $labels = [
            'male' => 'Laki-laki',
            'female' => 'Perempuan',
            'other' => 'Lainnya'
        ];
        
        return $labels[$this->gender] ?? '-';
    }

    /**
     * Get marital status label
     */
    public function getMaritalStatusLabelAttribute()
    {
        $labels = [
            'single' => 'Belum Menikah',
            'married' => 'Menikah',
            'divorced' => 'Cerai',
            'widowed' => 'Janda/Duda'
        ];
        
        return $labels[$this->marital_status] ?? '-';
    }

    /**
     * Get emergency contact formatted
     */
    public function getEmergencyContactAttribute()
    {
        if (!$this->emergency_contact_name) {
            return null;
        }
        
        return [
            'name' => $this->emergency_contact_name,
            'phone' => $this->emergency_contact_phone,
            'relation' => $this->emergency_contact_relation
        ];
    }

    /**
     * Scope for complete profiles
     */
    public function scopeCompleteProfile($query)
    {
        return $query->whereNotNull('phone')
                    ->whereNotNull('address')
                    ->whereNotNull('education')
                    ->whereNotNull('skills')
                    ->whereNotNull('summary');
    }

    /**
     * Scope for profiles with CV
     */
    public function scopeHasCv($query)
    {
        return $query->whereNotNull('cv_path');
    }
}