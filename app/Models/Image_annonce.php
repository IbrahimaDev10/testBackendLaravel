<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Image_annonce extends Model
{
  public function annonces(){
    return $this->belongsTo(Annonce::class);
  }
      protected $fillable=[
        'url',
        'annonce_id',
    ];
}
