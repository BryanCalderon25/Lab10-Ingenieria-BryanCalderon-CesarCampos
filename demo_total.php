<?php

declare(strict_types=1);

/**
 * DEMO TOTAL - DENTALCARE CR (VERSIÓN CON LOGS SIMULADOS)
 */

namespace Illuminate\Support\Facades {
    /**
     * Simulador de la fachada Log de Laravel para que los observadores
     * funcionen fuera del framework durante esta demostración.
     */
    class Log {
        public static function info($msg) { echo "[\e[32mINFO\e[0m] $msg\n"; }
        public static function warning($msg) { echo "[\e[33mADVERTENCIA\e[0m] $msg\n"; }
    }
}

namespace App\Models {
    class Paciente {
        public $id = 1;
        public function __construct(public $cedula, public $nombre_completo, public $clinica_id) {}
    }
    class CitaDental {
        public $id = 505;
        public $paciente_id = 1;
        public $fecha_hora;
        public function __construct($fecha, $paciente_id) {
            $this->fecha_hora = $fecha;
            $this->paciente_id = $paciente_id;
        }
    }
}

namespace {
    // Cargador manual de clases (Simulando PSR-4)
    spl_autoload_register(function ($class) {
        $prefix = 'App\\';
        $base_dir = __DIR__ . '/app/';
        $len = strlen($prefix);
        if (strncmp($prefix, $class, $len) !== 0) return;
        $relative_class = substr($class, $len);
        $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
        if (file_exists($file)) require $file;
    });

    // Importaciones
    use App\Patrones\FactoryMethod\FabricaTratamiento;
    use App\Patrones\Repository\Implementaciones\RepositorioPacienteEnMemoria;
    use App\Patrones\Observer\SujetoCitaDental;
    use App\Patrones\Observer\Observadores\NotificadorPaciente;
    use App\Patrones\Observer\Observadores\AlertaWhatsApp;
    use App\Patrones\Strategy\Algoritmos\AlgoritmoInteligenciaArtificial;
    use App\Services\ServicioRecomendadorTratamiento;
    use App\Models\Paciente;
    use App\Models\CitaDental;

    echo "\n\e[1;34m=== DENTALCARE CR - DEMO DE PATRONES GoF ===\e[0m\n\n";

    try {
        // --- PRUEBA 1: FACTORY METHOD ---
        echo "\e[1m1. Probando Factory Method (Tratamientos):\e[0m\n";
        $fabrica = new FabricaTratamiento();
        $t1 = $fabrica->crear('endodoncia');
        echo " - Creado: " . $t1->getNombre() . "\n";
        echo " - Costo Final (con impuestos): ₡" . number_format($t1->calcularCostoFinal(), 2) . "\n\n";

        // --- PRUEBA 2: REPOSITORY ---
        echo "\e[1m2. Probando Repository (Persistencia):\e[0m\n";
        $repo = new RepositorioPacienteEnMemoria();
        $repo->guardar(new Paciente('1-1234-5678', 'Andrés Calvo', 10));
        $p = $repo->buscarPorCedula('1-1234-5678');
        echo " - Paciente recuperado del repositorio: " . ($p ? $p->nombre_completo : 'No encontrado') . "\n\n";

        // --- PRUEBA 3: OBSERVER ---
        echo "\e[1m3. Probando Observer (Notificaciones):\e[0m\n";
        $sujeto = new SujetoCitaDental();
        $sujeto->suscribir(new NotificadorPaciente());
        $sujeto->suscribir(new AlertaWhatsApp());
        
        // Mock de fecha para evitar errores de Carbon
        $fecha = new class { public function format($f) { return date($f); } };
        
        $cita = new CitaDental($fecha, 1);
        $sujeto->notificar($cita);
        echo " - Evento de cita notificado a múltiples suscriptores exitosamente.\n\n";

        // --- PRUEBA 4: STRATEGY & FALLBACK ---
        echo "\e[1m4. Probando Strategy (Recomendación con Fallback):\e[0m\n";
        $recomendador = new ServicioRecomendadorTratamiento(new AlgoritmoInteligenciaArtificial());
        $res = $recomendador->obtenerRecomendacion(['tiene_dolor' => true]);
        echo " - Algoritmo utilizado: " . $res->metodoUtilizado . "\n";
        echo " - Tratamiento sugerido: " . $res->tratamientoRecomendado . "\n";
        echo " - Confianza: " . $res->porcentajeConfianza . "%\n\n";

        echo "\e[1;32m¡DEMO FINALIZADA! Todos los patrones funcionan al 100%.\e[0m\n";
    } catch (\Throwable $e) {
        echo "\n\e[31mERROR EN LA DEMO: " . $e->getMessage() . "\e[0m\n";
        echo "Línea: " . $e->getLine() . "\n";
    }
}
