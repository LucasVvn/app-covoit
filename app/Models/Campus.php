<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Campus extends Model
{
    protected $fillable = ['description', 'adresse', 'type'];

    public function frequente()
    {
        return $this->belongsToMany(Employe::class, 'frequente');
    }

    public function estPassage()
    {
        return $this->belongsToMany(Employe::class, 'est_passage')->withPivot('date_inscription');
    }
}
