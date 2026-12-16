<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Casts\Attribute;

#[Fillable(['first_name', 'last_name', 'email', 'password', 'phone', 'dni', 'role_id'])]
#[Guarded(['id'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'category_user')->withPivot('description', 'status', 'priority'); 
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Mutator para first_name (MAYÚSCULAS)
    protected function firstName(): Attribute
    {
        return Attribute::make(
            set: fn (string $value) => mb_strtoupper(trim($value), 'UTF-8'),
        );
    }

    // Mutator para last_name (MAYÚSCULAS)
    protected function lastName(): Attribute
    {
        return Attribute::make(
            set: fn (string $value) => mb_strtoupper(trim($value), 'UTF-8'),
        );
    }

    // Mutator para email (minúsculas)
    protected function email(): Attribute
    {
        return Attribute::make(
            set: fn (string $value) => mb_strtolower(trim($value), 'UTF-8'),
        );
    }
}
