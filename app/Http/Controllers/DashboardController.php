<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Paciente;
use App\Models\CitaDental;
use App\Patrones\FactoryMethod\IFabricaTratamiento;
use App\Services\ServicioReporteClinico;
use App\Services\ServicioRecomendadorTratamiento;
use App\Patrones\Observer\SujetoCitaDental;
use App\Patrones\Repository\IRepositorioPaciente;
use App\Patrones\Strategy\Algoritmos\AlgoritmoInteligenciaArtificial;
use App\Patrones\Strategy\Algoritmos\AlgoritmoReglasClinicas;
use App\Patrones\Strategy\Algoritmos\AlgoritmoEstadistico;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly IFabricaTratamiento $fabricaTratamiento,
        private readonly ServicioReporteClinico $reporteClinico,
        private readonly ServicioRecomendadorTratamiento $recomendador,
        private readonly SujetoCitaDental $sujetoCita,
        private readonly IRepositorioPaciente $repositorioPaciente
    ) {}

    public function index(Request $request): View
    {
        // Auto-Seed
        if (Paciente::count() === 0) {
            Paciente::create([
                'cedula' => '1-1234-5678',
                'nombre_completo' => 'Andrés Calvo (Admin)',
                'correo_electronico' => 'andres@dentalcare.cr',
                'telefono' => '8888-0000',
                'clinica_id' => 1
            ]);
        }

        $pacientes = Paciente::latest()->take(5)->get();
        
        // Historial de la Fábrica (Simulado con sesión para esta demo interactiva)
        $historialTratamientos = session('historial_fabrica', []);

        $cedulaBusqueda = $request->query('cedula', '1-1234-5678');
        $pacienteReporte = $this->reporteClinico->generarResumenPorCedula($cedulaBusqueda);

        $algoritmoTipo = $request->query('algoritmo', 'ia');
        $estrategia = match($algoritmoTipo) {
            'reglas' => new AlgoritmoReglasClinicas(),
            'estadistico' => new AlgoritmoEstadistico(),
            default => new AlgoritmoInteligenciaArtificial(),
        };
        
        $this->recomendador->cambiarEstrategia($estrategia);
        $recomendacion = $this->recomendador->obtenerRecomendacion(['tiene_dolor' => true]);

        return view('dashboard', compact('historialTratamientos', 'pacienteReporte', 'recomendacion', 'algoritmoTipo', 'pacientes'));
    }

    /**
     * Punto de interacción para el Factory Method.
     */
    public function generarTratamiento(Request $request): RedirectResponse
    {
        $tipo = $request->input('tipo_tratamiento');
        
        // El patrón Factory Method crea el objeto concreto
        $tratamiento = $this->fabricaTratamiento->crear($tipo);

        // Guardamos en sesión para mostrarlo en el historial de la vista
        $historial = session('historial_fabrica', []);
        $historial[] = [
            'nombre' => $tratamiento->getNombre(),
            'descripcion' => $tratamiento->obtenerDescripcion(),
            'costo' => $tratamiento->calcularCostoFinal(),
            'fecha' => now()->format('H:i:s')
        ];
        session(['historial_fabrica' => $historial]);

        return redirect('/')->with('status', "¡Fábrica creó exitosamente: {$tratamiento->getNombre()}!");
    }

    public function guardarPaciente(Request $request): RedirectResponse
    {
        $nuevoPaciente = new Paciente([
            'cedula' => $request->input('cedula'),
            'nombre_completo' => $request->input('nombre'),
            'correo_electronico' => $request->input('email'),
            'telefono' => $request->input('telefono') ?? '0000-0000',
            'clinica_id' => 1
        ]);
        $this->repositorioPaciente->guardar($nuevoPaciente);
        return redirect('/?cedula=' . $nuevoPaciente->cedula)->with('status', 'Paciente registrado!');
    }

    public function guardarCita(Request $request): RedirectResponse
    {
        $cita = CitaDental::create(['paciente_id' => $request->input('paciente_id'), 'odontologo_id' => 1, 'fecha_hora' => $request->input('fecha'), 'motivo' => $request->input('motivo'), 'estado' => 'programada']);
        $this->sujetoCita->notificar($cita);
        return redirect('/')->with('status', 'Cita agendada!');
    }
}
