<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Listing extends Model
{
    use HasFactory;

    protected $table = 'listings';

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'category',
        'type',
        'condition_or_level',
        'image_path',
        'status',
    ];

    // Listing belongs to the user who created it
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Listing can have multiple swap requests
    public function swapRequests()
    {
        return $this->hasMany(SwapRequest::class, 'listing_id');
    }
}