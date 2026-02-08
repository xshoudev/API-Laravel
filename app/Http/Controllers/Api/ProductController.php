<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function store(Request $request)
    {


        try {
            // Validamos la información recibida en el request 
            $validatedData = $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'required|string',
                'price' => 'required|numeric|min:0',
            ]);

            $product = Product::create($validatedData);

            return response()->json([
                'success' => true,
                'message' => 'Producto creado exitosamente.',
                'data' => $product,
            ], 201);

        } catch (\Throwable $exception) {

            // Atrapmos cualquier error que pueda ocurrir durante la creación del producto y devolvemos un mensaje de error genérico
            return response()->json([
                'success' => false,
                'message' => 'Falló al crear el producto.',
                'error' => config('app.debug') ? $exception->getMessage() : null,
            ], 500);
        }

    }

    public function index(Request $request)
    {
        // Aquí voy a definir que solamente me traíga los 50 productos más recientes
        // Para evitar traer los millones de productos que podrían haber en la base de datos y afectar el rendimiento

    try {
        $perPage = $request->query('per_page', 50);

        $products = Product::orderBy('id', 'desc')
            ->paginate($perPage);

        return response()->json([
            'success' => true,
            'data'    => $products,
        ]);

    } catch (\Throwable $exception) {

        return response()->json([
            'success' => false,
            'message' => 'Falló en encontrar los productos.',
            'error'   => config('app.debug') ? $exception->getMessage() : null,
            ], 500);
        }
    }

    public function show(int $id)
    {

        $product = Product::find($id);

        //  Aquí no agrego un try catach porque el método find no lanza una excepción si no encuentra el producto,
        //  simplemente devuelve null

        if (! $product) {
            return response()->json([
                'message' => 'Producto no encontrado.',
            ], 404);
        }

        return response()->json($product);
    }

    public function update(Request $request, int $id)
    {
        try {

            //Agregué la regla 'sometimes' para que valide los campos solo si están presentes en el request, y
            //  así permitir actualizaciones parciales del producto

            $validatedData = $request->validate([
                'name'        => 'sometimes|required|string|max:255',
                'description' => 'sometimes|required|string',
                'price'       => 'sometimes|required|numeric|min:0',
            ]);

            $product = Product::find($id);

            //Si el producto no existe, devolvemos un error 404
            if (!$product) {
                return response()->json([
                    'success' => false,
                    'message' => 'Producto no encontrado.',
                ], 404);
            }

            //Actualizamos el producto con la información validada del request
            $product->update($validatedData);

            return response()->json([
                'success' => true,
                'message' => 'Producto actualizado exitosamente.',
                'data'    => $product,
            ]);

        } catch (\Throwable $exception) {

            return response()->json([
                'success' => false,
                'message' => 'Falló al actualizar el producto.',
                'error'   => config('app.debug') ? $exception->getMessage() : null,
            ], 500);
        }
    }

     public function destroy(int $id)
    {
        try {
           
            $product = Product::find($id);

            // Si el producto no existe, devolvemos un error 404
            if (!$product) {
                return response()->json([
                    'success' => false,
                    'message' => 'Producto no encontrado.',
                ], 404);
            }

            // Eliminamos el producto encontrado
            $product->delete();

            return response()->json([
                'success' => true,
                'message' => 'Producto eliminado exitosamente.',
            ]);

        } catch (\Throwable $exception) {

            return response()->json([
                'success' => false,
                'message' => 'Falló al eliminar el producto.',
                'error'   => config('app.debug') ? $exception->getMessage() : null,
            ], 500);
        }
    }
}

