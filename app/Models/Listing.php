<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;

class Listing extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'category',
        'price',
        'description',
        'image',
        'status',
        'location',
        'contact_email',
        'contact_phone',
        'created_by',
    ];

    protected $casts = [
        'price' => 'decimal:2',
    ];

    public function getImageUrlAttribute(): string
    {
        if ($this->image && Storage::disk('public')->exists($this->image)) {
            return asset('storage/' . $this->image);
        }
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->title) . '&size=200&background=6366f1&color=fff&bold=true';
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'featured' => 'bg-yellow-100 text-yellow-800',
            'inactive' => 'bg-red-100 text-red-800',
            default    => 'bg-green-100 text-green-800',
        };
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}