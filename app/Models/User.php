<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'Users';
    protected $primaryKey = 'id_user';
    public $timestamps = false;

    protected $fillable = [
        'id_employee', 'login', 'psw', 'role'
    ];

    protected $hidden = ['psw']; // Masquer le mot de passe lors des exports

    // Indiquer à Laravel que le mot de passe s'appelle 'psw'
    public function getAuthPassword()
    {
        return $this->psw;
    }

    // La relation : Un utilisateur appartient à un employé
    public function employee()
    {
        return $this->belongsTo(Employee::class, 'id_employee', 'id_employee');
    }

}
