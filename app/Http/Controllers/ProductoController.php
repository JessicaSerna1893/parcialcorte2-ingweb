<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    // CUS 1, 4, 5: Listar productos (paginados)
    public function index(Request $request)
    {
        $cantidad = $request->input('cantidad', 10);
        $pagina = $request->input('pagina', 1);

        $productos = Producto::with('categoria')->paginate($cantidad, ['*'], 'page', $pagina);
        return response()->json($productos);
    }

    // CUS 3: Crear producto
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string',
            'categoria_id' => 'required|exists:categorias,id',
            'stock' => 'required|integer',
            'precio' => 'required|numeric',
            'estado' => 'required|in:Activo,Inactivo'
        ]);

        $producto = Producto::create($request->all());
        return response()->json($producto, 201);
    }

    // CUS 3: Mostrar un producto
    public function show($id)
    {
        $producto = Producto::with('categoria')->findOrFail($id);
        return response()->json($producto);
    }

    // CUS 6: Actualizar producto (sumar/restar stock)
    public function update(Request $request, $id)
    {
        $producto = Producto::findOrFail($id);

        if ($request->has('cantidad')) {
            $nueva = (int) $request->input('cantidad');
            $producto->stock = $nueva < $producto->stock
                ? $producto->stock - $nueva
                : $producto->stock + $nueva;
        }

        $producto->update($request->except('cantidad'));
        return response()->json($producto);
    }
    public function restaurar($id)
{
    $producto = \App\Models\Producto::withTrashed()->find($id);

    if (!$producto) {
        return response()->json(['mensaje' => 'Producto no encontrado'], 404);
    }

    if (!$producto->trashed()) {
        return response()->json(['mensaje' => 'El producto no está eliminado'], 400);
    }

    $producto->restore();

    return response()->json([
        'mensaje' => 'Producto restaurado correctamente',
        'producto' => $producto
    ]);
}

    // CUS 3: Eliminar producto
    public function destroy($id)
{
    $producto = Producto::findOrFail($id);
    $producto->delete(); // Soft delete
    return response()->json(['mensaje' => 'Producto marcado como eliminado']);
}
}
