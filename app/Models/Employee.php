<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $table = 'Employees';
    protected $primaryKey = 'id_employee';
    //use HasFactory;

     // On autorise le remplissage de ces champs
    protected $fillable = [
        'family_name', 'first_name', 'middle_name', 
        'poste', 'email', 'telephone'
    ];

    // SQL Server n'a pas forcément les colonnes created_at/updated_at par défaut
    public $timestamps = false;

    public function user()
    {
        return $this->hasOne(User::class, 'id_employee', 'id_employee');
    }

    public function getFullNameAttribute()
    {
        return "{$this->first_name} {$this->middle_name} {$this->family_name}";
    }
}
