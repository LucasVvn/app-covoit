<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Frequente extends Model
{
    protected $fillable = ['campus_id', 'employe_id'];

    public function campus()
    {
        return $this->belongsTo(Campus::class);
    }

    public function employe()
    {
        return $this->belongsTo(Employe::class);
    }
}
