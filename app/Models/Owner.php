<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Owner extends Model
{
    
    protected $table = 'Owners'; // Nom exact de la table dans SQL Server
    protected $primaryKey = 'id_owner'; // Clé primaire personnalisée
    public $timestamps = false; // Désactiver si les colonnes created_at/updated_at n'existent pas

    //use HasFactory;
    protected $fillable = [
        'id_owner',
        'family_name',
        'first_name',
        'middle_name',
        'email',
        'telephone',
        'addresse'
    ];

    // Accesseur pour le nom complet
    public function getFullNameAttribute()
    {
        return "{$this->id_owner} - {$this->first_name} {$this->middle_name} {$this->family_name}";
    }

}
