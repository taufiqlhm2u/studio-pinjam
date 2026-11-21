<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $guarded = [];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function loan()
    {
        return $this->hasMany(Loan::class);
    }

    public function tersedia()
    {
        return $this->jumlah - $this->rusak - $this->loan?->whereIn('status', ['dipinjam', 'ajukan_kembali'])->sum('jumlah');
    }
}
