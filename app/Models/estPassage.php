<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class estPassage extends Model
{
    protected $fillable = ['date_inscription', 'trajet_id', 'employe_id'];

    public function trajet()
    {
        return $this->belongsTo(Trajet::class);
    }

    public function employe()
    {
        return $this->belongsTo(Employe::class);
    }
}
