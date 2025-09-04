<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class categorie extends Model
{ 
    protected $filliable = ["type"];
    protected $primaryKey = 'id_cat';

    public function medicaments()
    {
        return $this->hasMany(Medicament::class, 'id_cat');
    }
}


