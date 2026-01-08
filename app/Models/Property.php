<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    protected $table = 'Properties';
    protected $primaryKey = 'id_property';
    //use HasFactory;
    public $timestamps = false; // On utilise addind_date manuellement

    protected $fillable = [
        'id_owner', 'titl_property', 'type_property', 'surface',
        'number_rooms', 'number_salon', 'number_bathroom', 'number_kitchen',
        'price_demande', 'city', 'adresse', 'available', 'addind_date'
    ];

    protected $casts = [
        'available' => 'boolean',
        'addind_date' => 'date',
        'price_demande' => 'decimal:2',
        'surface' => 'float'
    ];

    // Relation vers le propriétaire (Table Owners)
    public function owner()
    {
        return $this->belongsTo(Owner::class, 'id_owner', 'id_owner');
    }

    public function getDescPropertyAttribute()
    {
        return "{$this->titl_property} ({$this->city}) ";
    }
}
