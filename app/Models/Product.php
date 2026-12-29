<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use HasFactory;
    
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
    public function category ():BelongsTo {
        return $this->belongsTo(Category::class);
    }
    
}
