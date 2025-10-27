<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Modele extends Model
{
  public function annonce(){
    return $this->hasMany(Annonce::class);
  }
  public function marque(){
    return $this->belongsTo(Marque::class);
  }
}
