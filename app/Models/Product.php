<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'name', 'slug', 'description',
        'price', 'original_price', 'stock', 'image',
        'is_featured', 'is_active',
    ];

    protected $casts = ['is_featured' => 'boolean', 'is_active' => 'boolean'];

    public function category()   { return $this->belongsTo(Category::class); }
    public function cartItems()  { return $this->hasMany(Cart::class); }
    public function orderItems() { return $this->hasMany(OrderItem::class); }

    public function getImageUrlAttribute(): string
    {
        return $this->image
            ? asset('storage/' . $this->image)
            : asset('images/placeholder.png');
    }

    public function isOnSale(): bool
    {
        return $this->original_price && $this->original_price > $this->price;
    }

    public function discountPercent(): int
    {
        if (!$this->isOnSale()) return 0;
        return (int) round((($this->original_price - $this->price) / $this->original_price) * 100);
    }
}