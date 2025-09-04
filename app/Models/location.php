<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class location extends Model
{ 
    protected $filliable = ["etagere"];
    protected $primaryKey = 'id_loc';

    public function medicament()
    {
        return $this->belongsTo(Medicament::class, 'id_med');
    }
}
