<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    // Protection des colonnes 
    protected $fillable = [
        'category_id',
        'name',
        'description',
        'picture',
        'miniature',
        'price',
        'discount',
        'stock'
    ];

    //  Relation entre Product et Category
    public function categories ():BelongsTo {
        return $this->belongsTo(Category::class);
    }
    
}
