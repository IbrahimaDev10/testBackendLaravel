<?php

namespace App\Http\Controllers\annonce;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Image_annonce;
use App\Models\User;
use App\Models\Annonce;
use App\Models\Marque;
use App\Models\Modele;


class AnnonceController extends Controller
{
    public function store(Request $request)
{
    try{
    $validated = $request->validate([
        
        'marque_id' => 'required|integer',
        'modele_id' => 'required|integer',
        'titre' => 'required|string',
        'annee' => 'required|integer',
        'carburant' => 'required|string',
        'transmission' => 'required|string',
        'kilometrage' => 'required|string',
        'ville' => 'required|string',
        'prix' => 'required|numeric',
        'description' => 'nullable|string',
        'disponible' => 'required|string',
        'type' => 'required|in:vente,location',
        'url.*' => 'image|max:20000'
    ]);



   // $vehicule = $request->user()->vehicules()->create($validated);
      $annonce = $request->user()->annonces()->create($validated);

    if ($request->hasFile('url')) {
        foreach ($request->file('url') as $image) {
            $path = $image->store('imagesAnnonce', 'public');
            $annonce->images()->create(['url' => $path]);
        }
    }

    return response()->json([
        ' message' => 'Annonce créée avec succès',
         'annonce' => $annonce,
         'success' =>true
          ]);
        } catch (\Exception $e) {
        return response()->json([
            'status' => false,
            'error' => $e->getMessage()
        ], 500);
    }      

}

public function annonceList(){
    $annonces=Annonce::with('modele','marque','images')->where('type','vente')->get();
    return response()->json([
        'success'=>true,
        'data'=> $annonces,
    ]);
}

public function annonceLocation(){
    $annonces=Annonce::with('modele','marque','images')->where('type','location')->get();
    return response()->json([
        'success'=>true,
        'data'=> $annonces,
    ]);
}

}
