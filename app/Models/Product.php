<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name', 'description', 'price', 'stock'];

    
    public function favoritedUsers()
    {
        return $this->belongsToMany(User::class, 'favorites', 'product_id', 'user_id')->withTimestamps();
    }

    
    public function isFavoritedBy($user)
    {
        if (!$user) {
            return false;
        }

        return $this->favoritedUsers()->where('user_id', $user->id)->exists();
    }

    public function scopeBestsellers($query)
    {
        return $query->where('is_bestseller', true);
    }
}