<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = ["nom","contact","adresse"];
    
    protected $primaryKey = 'id_client';

    public function paiements()
    {
        return $this->hasMany(Payement::class, 'id_client');
    }

    public function medicaments()
    {
        return $this->belongsToMany(Medicament::class, 'acheter', 'id_client', 'id_med');
    }
}
