<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemMatch extends Model
{
    use HasFactory;

    protected $fillable = [
        'lost_item_id',
        'found_item_id',
        'status',
    ];

    // Relation: Lost Item
    public function lostItem()
    {
        return $this->belongsTo(Item::class, 'lost_item_id');
    }

    // Relation: Found Item
    public function foundItem()
    {
        return $this->belongsTo(Item::class, 'found_item_id');
    }
}
