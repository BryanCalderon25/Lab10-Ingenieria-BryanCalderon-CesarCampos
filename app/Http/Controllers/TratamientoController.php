<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Patrones\FactoryMethod\IFabricaTratamiento;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Exception;

class TratamientoController extends Controller
{
    /**
     * Inyección de Dependencias: La fábrica se inyecta automáticamente desde el contenedor.
     */
    public function __construct(
        private readonly IFabricaTratamiento $fabrica
    ) {}

    public function crearTratamiento(Request $request): JsonResponse
    {
        try {
            $tipo = $request->input('tipo'); // e.g., 'limpieza', 'endodoncia'
            
            // Usamos la fábrica para crear el objeto sin conocer su clase concreta
            $tratamiento = $this->fabrica->crear($tipo);

            return response()->json([
                'mensaje' => 'Tratamiento creado exitosamente',
                'datos' => [
                    'nombre' => $tratamiento->getNombre(),
                    'descripcion' => $tratamiento->obtenerDescripcion(),
                    'costo_final' => $tratamiento->calcularCostoFinal(),
                ]
            ]);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 404);
        }
    }
}
