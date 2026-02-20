<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'description', 'short_description',
        'price', 'sale_price', 'stock', 'sku',
        'category_id', 'brand_id', 'is_active', 'is_featured',
        'is_new_arrival', 'sizes', 'colors', 'thumbnail', 'views',
    ];

    protected $casts = [
        'sizes'  => 'array',
        'colors' => 'array',
        'is_active'      => 'boolean',
        'is_featured'    => 'boolean',
        'is_new_arrival' => 'boolean',
    ];

    // Auto-generate slug
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($product) {
            $product->slug = Str::slug($product->name);
        });
    }

    // Relationships
    public function category()   { return $this->belongsTo(Category::class); }
    public function brand()      { return $this->belongsTo(Brand::class); }
    public function images()     { return $this->hasMany(ProductImage::class)->orderBy('sort_order'); }
    public function orderItems() { return $this->hasMany(OrderItem::class); }
    public function wishlistedBy(){ return $this->hasMany(Wishlist::class); }
    public function reviews()    { return $this->hasMany(Review::class)->where('is_approved', true); }

    // Accessors
    public function getCurrentPriceAttribute()
    {
        return $this->sale_price ?? $this->price;
    }

    public function getDiscountPercentageAttribute()
    {
        if (!$this->sale_price) return 0;
        return round((($this->price - $this->sale_price) / $this->price) * 100);
    }

    // Scopes
    public function scopeActive($query)   { return $query->where('is_active', true); }
    public function scopeFeatured($query) { return $query->where('is_featured', true); }
    public function scopeInStock($query)  { return $query->where('stock', '>', 0); }
}
