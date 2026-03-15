<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservoir;

class ReservoirController extends Controller
{
    public function index(){
        $reservoir = Reservoir::all();

        if(count($reservoir) == 0){
            return response()->json([
                'error' => true,
                'message' => 'data is not available'
            ]);
            return response() -> json([
                'error' => false,
                'Reservoir' => $reservoir
            ]);
        }
    }
    public function show($id){
        $reservoir = Reservoir::find($id);
        if(is_null($reservoir)){
            return response()->json([
                'error' => true,
                'message' => 'data is not available'
        ]);
        }
            return response()->json([
                'error' => false,
                'Reservoir' => $reservoir
            ]);

    }
    public function destroy($id){
        $reservoir=Reservoir::find($id);
        if(is_null($reservoir)){
            return response()->json([
                'error' => true,
                'message' => 'data is not available'
            ]);
        }else{
            $reservoir->delete();
            return response()->json([
                'error' => false,
                'message' => 'Reservoir est supprimee',
                'Reservoir' => $reservoir
            ]);
        }
    }
    public function store(Request $request){
        $input = array(
            'typeProduit' => $request->cin,
            'qteStock' => $request->nom
        );

        $reservoir = Reservoir::create($input);
        return response()->json([
            'error' => false,
            'message' => 'Reservoir has been inserted sucessfully',
            'Reservoir' => $reservoir
        ]);
    }
    public function update(Request $request,$id){
        $input = array(
            'typeProduit' => $request->cin,
            'qteStock' => $request->nom
        );

        $reservoir=Reservoir::find($id);
        $reservoir->update($input);
        return response()->json([
            'error' => false,
            'message' => 'Reservoir has been updates sucessfully',
            'Reservoir' => $reservoir
        ]);
    }
}
