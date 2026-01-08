<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $table = 'Sales';
    protected $primaryKey = 'id_sale';
    //use HasFactory;
    public $timestamps = false;

    protected $fillable = [
        'id_property', 'id_client', 'id_employee', 
        'final_price', 'commission', 'sale_date', 'notary_fees'
    ];

    protected $casts = [
        'sale_date'   => 'date',
        'final_price' => 'decimal:2',
        'commission'  => 'decimal:2',
        'notary_fees' => 'decimal:2',
    ];

    // Relations
    public function property() { return $this->belongsTo(Property::class, 'id_property'); }
    public function client()   { return $this->belongsTo(Client::class, 'id_client'); }
    public function employee() { return $this->belongsTo(Employee::class, 'id_employee'); }

}
