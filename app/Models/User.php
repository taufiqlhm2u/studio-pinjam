<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $guarded = [];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        $initials = Str::initials($this->name, true);

        return Str::length($initials) > 1
            ? Str::substr($initials, 0, 1).Str::substr($initials, -1)
            : $initials;
    }

    public function roleColor()
    {
        return match ($this->role) {
            'admin' => 'blue',
            'petugas' => 'amber',
            'peminjam' => 'violet',
            default => 'zinc'
        };
    }

    public function activity()
    {
        return $this->hasMany(Activity::class);
    }

    public function peminjamLoan()
    {
        return $this->hasMany(Loan::class, 'peminjam_id');
    }

    public function petugasLoan()
    {
        return $this->hasMany(Loan::class, 'petugas_id');
    }

    public function returnLoan()
    {
        return $this->hasMany(ReturnLoan::class);
    }
}
