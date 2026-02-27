<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public const ROLE_ADMIN = 1;
    public const ROLE_USER = 2;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'username',
        'status',
        'contact',
        'tax_id',
        'gender',
        'country',
        'use_as_billing',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Cek apakah user adalah admin
     */
    /**
 * Cek apakah user adalah admin
 */
public function isAdmin(): bool
{
    // Gunakan == untuk menghindari masalah tipe data (string vs integer)
    return $this->role == self::ROLE_ADMIN; 
}
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    // app/Models/User.php

    // app/Models/User.php

    public function cartItems()
    {
        // Merujuk ke CartItem, bukan Cart
        return $this->hasMany(CartItem::class, 'user_id');
    }
}
