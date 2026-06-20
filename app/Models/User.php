<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function loans()
    {
        return $this->hasMany(\App\Models\LoanModel::class, 'user_id')
                    ->where('status', 'A');
    }

    public function deposits()
    {
        return $this->hasMany(\App\Models\DepositModel::class, 'user_id')
                    ->where('status', 'A');
    }

    public function getPendingAmountAttribute()
    {
        $total_loan = $this->loans()->sum('amount');
        $total_deposit = $this->deposits()->sum('amount');

        return $total_loan - $total_deposit;
    }

}
