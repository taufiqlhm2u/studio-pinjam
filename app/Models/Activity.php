<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function jenisColor()
    {
        return match ($this->jenis){
            'ajukan', 'ajukan_kembali' => 'amber',
            'tambah' => 'blue',
            'edit' => 'yellow',
            'hapus', 'tolak' => 'red',
            'setuju', 'kembali' => 'green',
            default => 'zinc',
        };
    }
}
