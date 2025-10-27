<?php

namespace App\Http\Controllers\modele;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Modele;

class ModeleController extends Controller
{
        public function modeleList(){
        $modele=Modele::all();
        return response()->json([
            "success"=>true,
            "data"=>$modele
        ]);
    }

    public function modeleByCar($id){
        
        $modele = Modele::where('marque_id', $id)->get();
        return response()->json([
            'success'=>true,
            'data'=>$modele
        ]);
    }
}
