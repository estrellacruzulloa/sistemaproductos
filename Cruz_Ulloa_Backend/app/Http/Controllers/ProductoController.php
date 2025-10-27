<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class ProductoController extends Controller
{
    public function index()
    {
        try {
            $lst_productos = Producto::with(['categoria'])->where('estado', true)->get();
            return response()->json(['success' => true, 'data' => $lst_productos]);
        } catch (Throwable $th) {
            return response()->json(['success' => false, 'message' => $th->getMessage()]);
        }
    }

    public function store(Request $request)
    {
        DB::beginTransaction();
        try {


            $producto = new Producto();
            $producto->descripcion = $request->descripcion;
            $producto->categoria_id = $request->idcategoria;
            $producto->precio = $request->precio;
            $producto->cantidad = $request->cantidad;
            $producto->estado = 1;
            $producto->save();

            DB::commit();
            return response()->json(['success' => true, 'message' => 'PRODUCTO REGISTRADO CON ÉXITO']);
        } catch (Throwable $th) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $th->getMessage()]);
        }
    }

    public function update(Request $request, int $id)
    {
        DB::beginTransaction();
        try {

            $producto = Producto::findOrFail($id);
            $producto->descripcion = $request->descripcion;
            $producto->categoria_id = $request->idcategoria;
            $producto->precio = $request->precio;
            $producto->cantidad = $request->cantidad;
            $producto->update();

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'PRODUCTO ACTUALIZADO CON ÉXITO'
            ]);
        } catch (Throwable $th) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ]);
        }
    }

    public function destroy(int $id)
    {
        DB::beginTransaction();
        try {

            $producto = Producto::findOrFail($id);
            $producto->estado = false;
            $producto->update();

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Producto eliminado con éxito']);
        } catch (Throwable $th) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $th->getMessage()]);
        }
    }
}
