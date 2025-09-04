<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payement extends Model
{
    protected $fillable =["montant,date,type_payement"];
    protected $primaryKey = 'id_fact';

    public function client()
    {
        return $this->belongsTo(Client::class, 'id_client');
    }
}

