<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'description',
        'price',
        'image',
    ];

    // Relation : produit appartient à un user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relation : produit appartient à une catégorie
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Relation : produit a plusieurs avis
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    // Relation : produit a plusieurs order_items
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}