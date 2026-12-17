
<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $table = 'user';
    protected $primaryKey = 'user_id';

    protected $fillable = ['name', 'username', 'password'];
    protected $hidden = ['password'];

    // Tabel user tidak punya kolom remember_token.
    // Fitur "ingat saya" dimatikan.
    public function getRememberTokenName()
    {
        return '';
    }

    public function getAuthPassword()
    {
        return $this->attributes['PASSWORD'];
    }
}
