<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'first_name',
        'last_name',
        'email',
        'phone',
        'date_of_birth',
        'gender',
        'course',
        'department',
        'year_level',
        'section',
        'gpa',
        'status',
        'address',
        'guardian_name',
        'guardian_phone',
        'photo',
        'enrollment_date',
    ];

    protected $casts = [
        'date_of_birth'   => 'date',
        'enrollment_date' => 'date',
        'gpa'             => 'decimal:2',
        'year_level'      => 'integer',
    ];

    public function getFullNameAttribute(): string
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    public function getPhotoUrlAttribute(): string
    {
        if ($this->photo && Storage::disk('public')->exists($this->photo)) {
            return asset('storage/' . $this->photo);
        }
        $initials = strtoupper(substr($this->first_name, 0, 1) . substr($this->last_name, 0, 1));
        $colors   = ['6366f1', '8b5cf6', '06b6d4', '10b981', 'f59e0b', 'ef4444', 'ec4899'];
        $color    = $colors[crc32($this->email) % count($colors)];
        return 'https://ui-avatars.com/api/?name=' . urlencode($initials) . '&size=200&background=' . $color . '&color=fff&bold=true';
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'active'    => 'bg-green-100 text-green-700',
            'inactive'  => 'bg-gray-100 text-gray-600',
            'graduated' => 'bg-blue-100 text-blue-700',
            'suspended' => 'bg-red-100 text-red-700',
            default     => 'bg-gray-100 text-gray-600',
        };
    }

    public function getYearLevelLabelAttribute(): string
    {
        return match($this->year_level) {
            1 => '1st Year',
            2 => '2nd Year',
            3 => '3rd Year',
            4 => '4th Year',
            5 => '5th Year',
            default => $this->year_level . 'th Year',
        };
    }

    public function getAgeAttribute(): ?int
    {
        return $this->date_of_birth ? $this->date_of_birth->age : null;
    }

    public static function generateStudentId(): string
    {
        $year = date('Y');
        $last = static::whereYear('created_at', $year)->count() + 1;
        return 'STU-' . $year . '-' . str_pad($last, 4, '0', STR_PAD_LEFT);
    }
}