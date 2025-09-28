<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PremiumMembership extends Model
{
    use HasFactory;
    protected $fillable = [
        'client_id',
        'status',
        'start_date',
        'end_date',
        'benefits',
    ];

    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }
}
