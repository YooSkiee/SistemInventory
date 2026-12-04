<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $fillable = ['code', 'name', 'contact_person', 'phone', 'email', 'city', 'address'];
    public function incomingTransactions() { return $this->hasMany(IncomingTransaction::class); }
}