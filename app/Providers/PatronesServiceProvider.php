<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

// Factory Method
use App\Patrones\FactoryMethod\IFabricaTratamiento;
use App\Patrones\FactoryMethod\FabricaTratamiento;

// Repository
use App\Patrones\Repository\IRepositorioPaciente;
use App\Patrones\Repository\Implementaciones\RepositorioPacienteEloquent;

// Observer
use App\Patrones\Observer\SujetoCitaDental;
use App\Patrones\Observer\Observadores\NotificadorPaciente;
use App\Patrones\Observer\Observadores\ActualizadorPanelAdministrativo;
use App\Patrones\Observer\Observadores\GeneradorExpedienteClinico;
use App\Patrones\Observer\Observadores\WebhookMinisterioSalud;
use App\Patrones\Observer\Observadores\AlertaWhatsApp;

// Strategy
use App\Services\ServicioRecomendadorTratamiento;
use App\Patrones\Strategy\Algoritmos\AlgoritmoInteligenciaArtificial;
use App\Patrones\Strategy\IAlgoritmoTratamiento;

class PatronesServiceProvider extends ServiceProvider
{
    /**
     * Registra los servicios en el contenedor.
     */
    public function register(): void
    {
        // 1. Factory Method como Singleton
        $this->app->singleton(IFabricaTratamiento::class, FabricaTratamiento::class);

        // 2. Repository Binding (Aquí se decide si usar Eloquent o EnMemoria)
        $this->app->bind(IRepositorioPaciente::class, RepositorioPacienteEloquent::class);

        // 3. Observer: Configuramos el Sujeto con sus observadores
        $this->app->singleton(SujetoCitaDental::class, function ($app) {
            $sujeto = new SujetoCitaDental();
            
            // Suscribimos los observadores requeridos
            $sujeto->suscribir(new NotificadorPaciente());
            $sujeto->suscribir(new ActualizadorPanelAdministrativo());
            $sujeto->suscribir(new GeneradorExpedienteClinico());
            $sujeto->suscribir(new WebhookMinisterioSalud());
            
            // Demostración de extensión (WhatsApp)
            $sujeto->suscribir(new AlertaWhatsApp());

            return $sujeto;
        });

        // 4. Strategy: Configuramos el servicio recomendador con una estrategia inicial
        $this->app->bind(ServicioRecomendadorTratamiento::class, function ($app) {
            // Iniciamos con Inteligencia Artificial como predeterminado
            return new ServicioRecomendadorTratamiento(new AlgoritmoInteligenciaArtificial());
        });
    }

    /**
     * Arranca los servicios.
     */
    public function boot(): void
    {
        //
    }
}
