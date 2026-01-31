<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'type',
        'item_name',
        'description',
        'location',
        'date',
        'image_path',
        'status',
    ];

    // Item belongs to a User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
