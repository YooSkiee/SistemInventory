<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    protected $fillable = ['type', 'parent_id', 'code', 'name'];
    public function parent() { return $this->belongsTo(Location::class, 'parent_id'); }
    public function children() { return $this->hasMany(Location::class, 'parent_id'); }
    public function stocks() { return $this->hasMany(ItemStock::class); }
}