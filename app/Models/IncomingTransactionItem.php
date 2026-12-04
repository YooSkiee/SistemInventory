<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class IncomingTransactionItem extends Model
{
    protected $guarded = [];
    public function transaction() { return $this->belongsTo(IncomingTransaction::class, 'incoming_transaction_id'); }
    public function item() { return $this->belongsTo(Item::class); }
    public function location() { return $this->belongsTo(Location::class); }
}