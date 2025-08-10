<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Test;
use Illuminate\Http\Response;


class TestController extends Controller
{
    /**
     * GET /api/tests
     */
    public function index(Request $request)
    {
        // Paginado simple; puedes cambiar a ->paginate(15)
        $tests = Test::query()->latest('id')->paginate($request->get('per_page', 15));
        return response()->json($tests);
    }

    /**
     * POST /api/tests
     * body: { "nombre": "Texto", "status": true|false }
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => ['required', 'string', 'max:150'],
            'status' => ['sometimes', 'boolean'],
        ]);

        // status por defecto = true si no se envía
        $data['status'] = $data['status'] ?? true;

        $test = Test::create($data);

        return response()->json([
            'message' => 'Creado correctamente',
            'data' => $test,
        ], Response::HTTP_CREATED); // 201
    }

    /**
     * GET /api/tests/{test}
     */
    public function show(Test $test)
    {
        return response()->json($test);
    }

    /**
     * PUT/PATCH /api/tests/{test}
     */
    public function update(Request $request, Test $test)
    {
        $data = $request->validate([
            'nombre' => ['sometimes', 'required', 'string', 'max:150'],
            'status' => ['sometimes', 'boolean'],
        ]);

        $test->update($data);

        return response()->json([
            'message' => 'Actualizado correctamente',
            'data' => $test,
        ]);
    }

    /**
     * DELETE /api/tests/{test}
     */
    public function destroy(Test $test)
    {
        $test->delete();

        return response()->json([
            'message' => 'Eliminado correctamente',
        ], Response::HTTP_NO_CONTENT);
    }
}
