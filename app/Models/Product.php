<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'description',
        'price',
        'category_id',
        'quantity',
        'image'
    ];
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function ordersItems()
    {
        return $this->hasMany(OrderItems::class);
    }

    public function isInWishlist()
    {
        if (!auth()->check()) {
            return false;
        }

        return $this->wishlists()->where('user_id', auth()->user()->id )->exists();
    }

    public function wishList()
    {
        return $this->hasMany(WishList::class);
    }
}
