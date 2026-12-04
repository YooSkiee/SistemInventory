<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class StockOpnameItem extends Model
{
    protected $guarded = [];
    public function opname() { return $this->belongsTo(StockOpname::class, 'stock_opname_id'); }
    public function item() { return $this->belongsTo(Item::class); }
    public function location() { return $this->belongsTo(Location::class); }
}