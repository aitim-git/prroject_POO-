<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medicament extends Model
{
    protected $fillable =["nom,price1,qualitie,price2"];

    protected $primaryKey = 'id_med';

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function categorie()
    {
        return $this->belongsTo(Categorie::class, 'id_cat');
    }

    public function localisations()
    {
        return $this->hasMany(location::class, 'id_med');
    }

    public function clients()
    {
        return $this->belongsToMany(Client::class, 'acheter', 'id_med', 'id_client');
    }
}

