<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Annonce extends Model
{
    public function marque(){
        return $this->belongsTo(Marque::class);
    }
    public function modele(){
        return $this->belongsTo(Modele::class);
    }
    public function users(){
        return $this->belongsTo(User::class);
    }
    public function images(){
        return $this->hasMany(Image_annonce::class);
    } 

      protected $fillable = [
        
        'marque_id' ,
        'modele_id' ,
        'titre' ,
        'annee' ,
        'carburant',
        'transmission',
        'kilometrage',
        'ville' ,
        'prix' ,
        'description',
        'disponible' ,
        'type' ,
        'user_id',
       
  ];
   
}
