<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    protected $guarded = [];

    protected $casts = [
        'tgl_pengajuan' => 'date',
        'tgl_dipinjam' => 'date',
        'max_kembali' => 'date',
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function petugas()
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }
    public function peminjam()
    {
        return $this->belongsTo(User::class, 'peminjam_id');
    }

    public function returnLoan()
    {
        return $this->hasOne(ReturnLoan::class);
    }

    public function statusColor()
    {
        return match ($this->status) {
            'menunggu', 'ajukan_kembali' => 'amber',
            'dipinjam' => 'blue',
            'ditolak' => 'red',
            'dikembalikan' => 'green',
            default => 'zinc',
        };
    }
}
