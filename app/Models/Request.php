<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Request extends Model
{
    use HasFactory;
    protected $fillable = [
        'client_id',
        'listing_id',
        'status',
        'request_date',
        'delivery_date',
        'counter_note',
        'price_offered',
    ];

    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function listing()
    {
        return $this->belongsTo(Listing::class);
    }

    public function reviews()
    {
        return $this->hasOne(Review::class);
    }
}
