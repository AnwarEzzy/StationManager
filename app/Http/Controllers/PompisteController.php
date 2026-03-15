<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pompiste;

class PompisteController extends Controller
{
    public function index(){
        $pompiste = Pompiste::all();

        if(count($pompiste) == 0){
            return response()->json([
                'error' => true,
                'message' => 'data is not available'
            ]);
            return response() -> json([
                'error' => false,
                'Pompiste' => $pompiste
            ]);
        }
    }
    public function show($id){
        $pompiste = Pompiste::where('cin',$id)->first();
        if(is_null($pompiste)){
            return response()->json([
                'error' => true,
                'message' => 'data is not available'
        ]);
        }
            return response()->json([
                'error' => false,
                'Pompiste' => $pompiste
            ]);

    }
    public function destroy($id){
        $pompiste=Pompiste::where('cin',$id)->first();
        if(is_null($pompiste)){
            return response()->json([
                'error' => true,
                'message' => 'data is not available'
            ]);
        }else{
            $pompiste->delete();
            return response()->json([
                'error' => false,
                'message' => 'Pompiste est supprimee',
                'Pompiste' => $pompiste
            ]);
        }
    }
    public function store(Request $request){
        $input = array(
            'cin' => $request->cin,
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'photo' => $request->photo,
            'email' => $request->email,
            'tel' => $request->tel,
            'adresse' => $request->adresse,
            'ville' => $request->ville
        );

        $pompiste = Pompiste::create($input);
        return response()->json([
            'error' => false,
            'message' => 'Pompiste has been inserted sucessfully',
            'Pompiste' => $pompiste
        ]);
    }
    public function update(Request $request,$id){
        $input = array(
            'cin' => $request->cin,
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'photo' => $request->photo,
            'email' => $request->email,
            'tel' => $request->tel,
            'adresse' => $request->adresse,
            'ville' => $request->ville
        );

        $pompiste=Pompiste::where('cin',$id)->first();
        $pompiste->update($input);
        return response()->json([
            'error' => false,
            'message' => 'Pompiste has been updates sucessfully',
            'Pompiste' => $pompiste
        ]);
    }
}
