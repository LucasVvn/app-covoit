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

    public function countVoitures()
    {
        return $this->voitures()->count();
    }

    public function hasModele($modele)
    {
        return $this->voitures()->where('modele', $modele)->exists();
    }

    public function getStatutAttribute()
    {
        $nb = $this->countVoitures();

        if ($nb === 0) {
            return "Pas conducteur";
        } elseif ($nb === 1) {
            return "Conducteur";
        } else {
            return "Conducteur très actif";
        }
    }
}
