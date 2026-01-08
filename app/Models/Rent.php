<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rent extends Model
{
    protected $table = 'Rents';
    protected $primaryKey = 'id_rent';
    //use HasFactory;
    public $timestamps = false;

    protected $fillable = [
        'id_property', 'id_client', 'id_employee', 
        'start_date', 'end_date', 'rent_amount', 'caution', 'statut_bail'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'rent_amount' => 'decimal:2',
        'caution' => 'decimal:2',
    ];

    // Relations
    public function property() { return $this->belongsTo(Property::class, 'id_property'); }
    public function client()   { return $this->belongsTo(Client::class, 'id_client'); }
    public function employee() { return $this->belongsTo(Employee::class, 'id_employee'); }
}
