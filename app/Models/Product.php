<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name', 'description', 'price', 'stock'];

    /**
     * Bu məhsulu favorilərinə əlavə edən istifadəçilər (Əlaqə)
     */
    public function favoritedUsers()
    {
        // 'favorites' - verilənlər bazasındakı pivot cədvəlinizin adıdır
        return $this->belongsToMany(User::class, 'favorites', 'product_id', 'user_id')->withTimestamps();
    }

    /**
     * Məhsulun müəyyən bir istifadəçi tərəfindən bəyənilib-bəyənilmədiyini yoxlayır
     */
    public function isFavoritedBy($user)
    {
        if (!$user) {
            return false;
        }

        // İstifadəçinin bu məhsulu bəyənib-bəyənmədiyini bazadan yoxlayır (true/false qaytarır)
        return $this->favoritedUsers()->where('user_id', $user->id)->exists();
    }

    public function scopeBestsellers($query)
    {
        return $query->where('is_bestseller', true);
    }
}