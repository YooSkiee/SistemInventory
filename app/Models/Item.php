<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = ['code', 'name', 'category_id', 'unit_id', 'min_stock', 'default_location_id'];

    public function category() { return $this->belongsTo(Category::class); }
    public function unit() { return $this->belongsTo(Unit::class); }
    public function defaultLocation() { return $this->belongsTo(Location::class, 'default_location_id'); }
    public function stocks() { return $this->hasMany(ItemStock::class); }
    public function movements() { return $this->hasMany(StockMovement::class); }

    public function getTotalStockAttribute(): int
    {
        return (int) $this->stocks()->sum('quantity');
    }
}