<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class StockOpname extends Model
{
    protected $guarded = [];
    public function warehouse() { return $this->belongsTo(Location::class, 'warehouse_id'); }
    public function user() { return $this->belongsTo(User::class); }
    public function items() { return $this->hasMany(StockOpnameItem::class); }
}