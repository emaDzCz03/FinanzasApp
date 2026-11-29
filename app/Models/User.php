<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'moneda', 'zona_horaria'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{

public function categorias() { return $this->hasMany(Categoria::class); }
public function transacciones() { return $this->hasMany(Transaccion::class); }
public function presupuestos() { return $this->hasMany(Presupuesto::class); }
public function metasAhorro() { return $this->hasMany(MetaAhorro::class); }
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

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
}
