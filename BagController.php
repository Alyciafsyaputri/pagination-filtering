<?php

namespace App\Http\Controllers;

use App\Models\Bag;
use Illuminate\Http\Request;

class BagController extends Controller
{
    public function  submit( Request $request){
        $bag = new Bag();

        $bag->brand = $request->brand;
        $bag->bahan = $request->bahan;

        $bag->save();

        return redirect()->route('bag');
    }
}
