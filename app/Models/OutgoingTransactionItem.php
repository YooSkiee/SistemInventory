<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class OutgoingTransactionItem extends Model
{
    protected $guarded = [];
    public function transaction() { return $this->belongsTo(OutgoingTransaction::class, 'outgoing_transaction_id'); }
    public function item() { return $this->belongsTo(Item::class); }
    public function location() { return $this->belongsTo(Location::class); }
}