<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    protected $guarded = [];

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'buku_id'); 
    }

    public function genre()
    {
        return $this->belongsTo(Genre::class);
    }

    public function penulis()
    {
        return $this->belongsTo(Penulis::class);
    }
}
