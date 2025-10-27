<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;
use Throwable;

class CategoriaController extends Controller
{
    public function index()
    {
        try {
            $lst_categorias =   Categoria::where('estado', true)->get();
            return response()->json(['success' => true, 'data' => $lst_categorias]);
        } catch (Throwable $th) {
            return response()->json(['success'=>false,'message'=>$th->getMessage()]);
        }
    }
}
