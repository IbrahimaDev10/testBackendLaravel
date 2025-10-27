<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Marque extends Model
{
  public function annonce(){
    return $this->hasMany(Annonce::class);
  }
  public function modele(){
    return $this->hasMany(Modele::class);
  }
}
