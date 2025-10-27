<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TestDeploy extends Controller
{
    public function index(){
        $fakeData=[
            'id'=>1,
            'nom'=>'test',
        ];
        return response()->json($fakeData);
    }
}
