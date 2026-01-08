<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $table = 'Clients';
    protected $primaryKey = 'id_client';
    //use HasFactory;
    public $timestamps = false;

    protected $fillable = [
        'family_name', 'first_name', 'middle_name', 
        'telephone', 'email', 'type_client', 'budget_max'
    ];

    // Pour que Laravel traite budget_max comme un nombre décimal proprement
    protected $casts = [
        'budget_max' => 'decimal:2',
    ];

    public function getFullNameAttribute()
    {
        return "{$this->first_name} {$this->middle_name} {$this->family_name}";
    }
}
