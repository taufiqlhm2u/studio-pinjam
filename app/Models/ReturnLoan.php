<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReturnLoan extends Model
{
    protected $guarded = [];

    protected $casts = [
        'tgl_kembali' => 'date'
    ];

    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
