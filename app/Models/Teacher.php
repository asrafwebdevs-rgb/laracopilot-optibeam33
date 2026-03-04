<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;

class Teacher extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'first_name',
        'last_name',
        'email',
        'phone',
        'date_of_birth',
        'gender',
        'department',
        'designation',
        'specialization',
        'qualification',
        'experience_years',
        'salary',
        'status',
        'address',
        'emergency_contact_name',
        'emergency_contact_phone',
        'photo',
        'joining_date',
        'bio',
    ];

    protected $casts = [
        'date_of_birth'   => 'date',
        'joining_date'    => 'date',
        'salary'          => 'decimal:2',
        'experience_years'=> 'integer',
    ];

    // ── Accessors ────────────────────────────────────────────────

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
        $colors   = ['7c3aed', '2563eb', '0891b2', '059669', 'd97706', 'dc2626', 'db2777'];
        $color    = $colors[crc32($this->email) % count($colors)];
        return 'https://ui-avatars.com/api/?name=' . urlencode($initials) . '&size=200&background=' . $color . '&color=fff&bold=true';
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'active'   => 'bg-green-100 text-green-700',
            'inactive' => 'bg-gray-100 text-gray-600',
            'on_leave' => 'bg-yellow-100 text-yellow-700',
            'retired'  => 'bg-blue-100 text-blue-700',
            default    => 'bg-gray-100 text-gray-600',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'active'   => 'Active',
            'inactive' => 'Inactive',
            'on_leave' => 'On Leave',
            'retired'  => 'Retired',
            default    => ucfirst($this->status),
        };
    }

    public function getAgeAttribute(): ?int
    {
        return $this->date_of_birth ? $this->date_of_birth->age : null;
    }

    public function getExperienceLabelAttribute(): string
    {
        $y = $this->experience_years;
        return $y === 0 ? 'Less than 1 year' : ($y === 1 ? '1 year' : "{$y} years");
    }

    public static function generateEmployeeId(): string
    {
        $year = date('Y');
        $last = static::count() + 1;
        return 'TCH-' . $year . '-' . str_pad($last, 4, '0', STR_PAD_LEFT);
    }
}