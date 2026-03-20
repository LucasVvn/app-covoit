<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employe extends Model
{
    protected $fillable = ['nom', 'prenom', 'email'];

    public function voitures()
    {
        return $this->hasMany(Voiture::class);
    }

    public function campuses()
    {
        return $this->belongsToMany(Campus::class, 'frequente');
    }

    public function trajets()
    {
        return $this->belongsToMany(Trajet::class, 'est_passage')->withPivot('date_inscription');
    }
}
