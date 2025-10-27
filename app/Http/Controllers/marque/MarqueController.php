<?php

namespace App\Http\Controllers\marque;

use App\Http\Controllers\Controller;
use App\Models\Marque;
use Illuminate\Http\Request;

class MarqueController extends Controller
{
    public function marqueList(){
        $marque=Marque::all();
        return response()->json([
            "success"=>true,
            "data"=>$marque
        ]);
    }
}
