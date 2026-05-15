<?php $__env->startSection('content'); ?>
<!-- Encabezado de la Aplicación -->
<div class="flex flex-col md:flex-row justify-between items-center mb-10 gap-4">
    <div>
        <h1 class="text-4xl font-black bg-clip-text text-transparent bg-gradient-to-r from-sky-400 to-indigo-500">DentalCare CR</h1>
        <p class="text-slate-500 text-sm font-medium">Arquitectura Limpia & Patrones de Diseño GoF</p>
    </div>
    <div class="flex items-center gap-3">
        <span class="px-3 py-1 bg-emerald-500/10 text-emerald-400 text-[10px] font-bold border border-emerald-500/20 rounded-full">DB: SQLITE ONLINE</span>
        <span class="px-3 py-1 bg-sky-500/10 text-sky-400 text-[10px] font-bold border border-sky-500/20 rounded-full">PATRONES: 4/4 ACTIVOS</span>
    </div>
</div>

<?php if(session('status')): ?>
<div class="mb-8 p-4 bg-emerald-500/10 border-l-4 border-emerald-500 text-emerald-400 text-sm flex items-center shadow-2xl animate-bounce">
    <span class="mr-3 text-xl">✓</span> <?php echo e(session('status')); ?>

</div>
<?php endif; ?>

<div class="grid grid-cols-1 xl:grid-cols-12 gap-8">
    
    <!-- BLOQUE 1: RECEPCIÓN (CAPTURA DE DATOS) - 3 COLS -->
    <div class="xl:col-span-3 space-y-8">
        <div class="glass p-6 border-b-4 border-emerald-500/50">
            <div class="flex items-center mb-6">
                <div class="w-10 h-10 bg-emerald-500/20 rounded-lg flex items-center justify-center mr-3">
                    <span class="text-xl">👤</span>
                </div>
                <div>
                    <h2 class="font-bold text-slate-100">Nueva Admisión</h2>
                    <p class="text-[9px] text-emerald-500 uppercase font-bold tracking-widest">Patrón Repository</p>
                </div>
            </div>
            
            <form action="/pacientes" method="POST" class="space-y-4">
                <?php echo csrf_field(); ?>
                <div class="space-y-1">
                    <label class="text-[10px] text-slate-500 ml-1">NOMBRE COMPLETO</label>
                    <input type="text" name="nombre" required class="w-full bg-slate-900/80 border border-slate-700 rounded-xl p-3 text-sm focus:ring-2 focus:ring-emerald-500/50 outline-none transition-all">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div class="space-y-1">
                        <label class="text-[10px] text-slate-500 ml-1">CÉDULA</label>
                        <input type="text" name="cedula" required class="w-full bg-slate-900/80 border border-slate-700 rounded-xl p-3 text-sm focus:ring-2 focus:ring-emerald-500/50 outline-none">
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] text-slate-500 ml-1">TELÉFONO</label>
                        <input type="text" name="telefono" required class="w-full bg-slate-900/80 border border-slate-700 rounded-xl p-3 text-sm focus:ring-2 focus:ring-emerald-500/50 outline-none">
                    </div>
                </div>
                <div class="space-y-1">
                    <label class="text-[10px] text-slate-500 ml-1">CORREO ELECTRÓNICO</label>
                    <input type="email" name="email" required class="w-full bg-slate-900/80 border border-slate-700 rounded-xl p-3 text-sm focus:ring-2 focus:ring-emerald-500/50 outline-none">
                </div>
                <button type="submit" class="w-full bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 py-3 rounded-xl text-xs font-black uppercase tracking-widest shadow-lg shadow-emerald-900/20 transition-all">Registrar Paciente</button>
            </form>
        </div>

        <div class="glass p-6 border-b-4 border-rose-500/50">
            <div class="flex items-center mb-6">
                <div class="w-10 h-10 bg-rose-500/20 rounded-lg flex items-center justify-center mr-3">
                    <span class="text-xl">📅</span>
                </div>
                <div>
                    <h2 class="font-bold text-slate-100">Agendar Cita</h2>
                    <p class="text-[9px] text-rose-500 uppercase font-bold tracking-widest">Patrón Observer</p>
                </div>
            </div>
            
            <form action="/citas" method="POST" class="space-y-4">
                <?php echo csrf_field(); ?>
                <select name="paciente_id" class="w-full bg-slate-900/80 border border-slate-700 rounded-xl p-3 text-sm outline-none">
                    <?php $__currentLoopData = $pacientes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($p->id); ?>"><?php echo e($p->nombre_completo); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <input type="datetime-local" name="fecha" required class="w-full bg-slate-900/80 border border-slate-700 rounded-xl p-3 text-sm outline-none">
                <button type="submit" class="w-full bg-gradient-to-r from-rose-600 to-pink-600 hover:from-rose-500 hover:to-pink-500 py-3 rounded-xl text-xs font-black uppercase tracking-widest transition-all">Programar & Notificar</button>
            </form>
        </div>
    </div>

    <!-- BLOQUE 2: CLÍNICA (PROCESAMIENTO INTELIGENTE) - 5 COLS -->
    <div class="xl:col-span-5 space-y-8">
        <!-- FACTORY METHOD: PRESUPUESTO -->
        <div class="glass p-8 border-t-4 border-sky-500 shadow-2xl relative overflow-hidden">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-sky-500/5 rounded-full blur-3xl"></div>
            <div class="flex justify-between items-start mb-8">
                <div>
                    <h2 class="text-2xl font-black text-white">Generador de Tratamientos</h2>
                    <p class="text-xs text-sky-400 font-bold uppercase tracking-widest">Factory Method Pattern</p>
                </div>
                <form action="/tratamientos/generar" method="POST" class="flex gap-2">
                    <?php echo csrf_field(); ?>
                    <select name="tipo_tratamiento" class="bg-slate-800 border border-slate-700 rounded-lg px-3 py-2 text-xs outline-none">
                        <option value="limpieza">Limpieza</option>
                        <option value="endodoncia">Endodoncia</option>
                        <option value="ortodoncia">Ortodoncia</option>
                        <option value="blanqueamiento">Blanqueamiento</option>
                    </select>
                    <button type="submit" class="bg-sky-600 hover:bg-sky-500 px-4 py-2 rounded-lg text-xs font-bold transition-all">CREAR</button>
                </form>
            </div>

            <div class="grid grid-cols-1 gap-4 max-h-[400px] overflow-y-auto pr-2 custom-scrollbar">
                <?php $__empty_1 = true; $__currentLoopData = $historialTratamientos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $h): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="group p-5 bg-slate-800/30 hover:bg-slate-800/60 rounded-2xl border border-slate-700/50 flex justify-between items-center transition-all">
                    <div class="flex items-center">
                        <div class="w-2 h-10 bg-sky-500 rounded-full mr-4 group-hover:h-12 transition-all"></div>
                        <div>
                            <h3 class="font-bold text-slate-100"><?php echo e($h['nombre']); ?></h3>
                            <p class="text-[10px] text-slate-500 italic"><?php echo e($h['descripcion']); ?></p>
                        </div>
                    </div>
                    <div class="text-right">
                        <span class="block text-2xl font-black text-white">₡<?php echo e(number_format($h['costo'], 0)); ?></span>
                        <span class="text-[9px] text-sky-500 font-bold">IVA INCLUIDO</span>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="text-center py-20 border-2 border-dashed border-slate-800 rounded-3xl">
                    <p class="text-slate-600 text-sm italic">Utiliza el selector superior para fabricar un tratamiento</p>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- STRATEGY: RECOMENDACIÓN IA -->
        <div class="glass p-8 border-t-4 border-indigo-500">
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h2 class="text-2xl font-black text-white">Diagnóstico Inteligente</h2>
                    <p class="text-xs text-indigo-400 font-bold uppercase tracking-widest">Strategy Pattern</p>
                </div>
                <div class="flex bg-slate-900/50 p-1 rounded-xl border border-slate-700">
                    <a href="?algoritmo=ia" class="px-4 py-1.5 rounded-lg text-[10px] font-bold transition-all <?php echo e($algoritmoTipo == 'ia' ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-900/50' : 'text-slate-500 hover:text-slate-300'); ?>">RED NEURONAL</a>
                    <a href="?algoritmo=reglas" class="px-4 py-1.5 rounded-lg text-[10px] font-bold transition-all <?php echo e($algoritmoTipo == 'reglas' ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-900/50' : 'text-slate-500 hover:text-slate-300'); ?>">REGLAS CLÍNICAS</a>
                </div>
            </div>

            <div class="relative p-6 bg-gradient-to-br from-indigo-600/10 to-transparent border border-indigo-500/20 rounded-3xl overflow-hidden">
                <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-indigo-500/5 rounded-full blur-2xl"></div>
                <div class="flex justify-between items-center mb-4">
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 bg-indigo-500 rounded-full animate-ping"></div>
                        <span class="text-[10px] font-black text-indigo-400 tracking-widest uppercase">Motor: <?php echo e($recomendacion->metodoUtilizado); ?></span>
                    </div>
                    <span class="text-4xl font-black text-white opacity-20"><?php echo e($recomendacion->porcentajeConfianza); ?>%</span>
                </div>
                <h3 class="text-xs text-slate-500 mb-2 font-bold uppercase">Tratamiento Recomendado:</h3>
                <p class="text-2xl font-light text-indigo-100 tracking-tight"><?php echo e($recomendacion->tratamientoRecomendado); ?></p>
            </div>
        </div>
    </div>

    <!-- BLOQUE 3: EXPEDIENTE (CONSULTA RÁPIDA) - 4 COLS -->
    <div class="xl:col-span-4 space-y-8">
        <!-- REPOSITORY: DETALLE PACIENTE -->
        <div class="glass p-8 border-t-4 border-emerald-500 h-fit">
            <h2 class="text-xl font-bold mb-6">Expediente Clínico</h2>
            <div class="space-y-6">
                <div class="flex items-center gap-4 p-4 bg-slate-800/20 rounded-2xl border border-slate-700/50">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-700 flex items-center justify-center text-2xl font-black shadow-xl">
                        <?php echo e(substr($pacienteReporte['paciente'] ?? '?', 0, 1)); ?>

                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-white leading-none"><?php echo e($pacienteReporte['paciente'] ?? 'Invitado'); ?></h3>
                        <p class="text-emerald-500 text-xs font-mono mt-1"><?php echo e($pacienteReporte['identificacion'] ?? 'Sin Cédula'); ?></p>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="p-3 bg-slate-900/50 rounded-xl border border-slate-800">
                        <span class="block text-[8px] text-slate-500 uppercase font-bold">Estado Civil</span>
                        <span class="text-xs text-slate-300">No especificado</span>
                    </div>
                    <div class="p-3 bg-slate-900/50 rounded-xl border border-slate-800">
                        <span class="block text-[8px] text-slate-500 uppercase font-bold">Última Visita</span>
                        <span class="text-xs text-slate-300"><?php echo e(now()->format('d/m/Y')); ?></span>
                    </div>
                </div>

                <div class="p-4 bg-emerald-500/5 rounded-xl border border-emerald-500/20">
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-[10px] font-bold text-emerald-400 uppercase tracking-tighter">Capa de Persistencia</span>
                        <span class="px-2 py-0.5 bg-emerald-500/20 text-emerald-300 text-[8px] rounded uppercase font-bold italic">Activa</span>
                    </div>
                    <p class="text-[10px] text-slate-500 font-mono break-all"><?php echo e($pacienteReporte['fuente_datos'] ?? 'N/A'); ?></p>
                </div>
            </div>
        </div>

        <!-- LISTA RÁPIDA -->
        <div class="glass p-8 border-t-4 border-slate-600">
            <h2 class="text-xl font-bold mb-6">Lista de Pacientes</h2>
            <div class="space-y-3">
                <?php $__currentLoopData = $pacientes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pac): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="?cedula=<?php echo e($pac->cedula); ?>" class="flex items-center justify-between p-3 rounded-xl border border-transparent hover:border-slate-700 hover:bg-slate-800/50 transition-all group">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-slate-700 flex items-center justify-center text-[10px] font-bold group-hover:bg-emerald-500 transition-all">
                            <?php echo e(substr($pac->nombre_completo, 0, 1)); ?>

                        </div>
                        <span class="text-sm font-medium text-slate-300 group-hover:text-white"><?php echo e($pac->nombre_completo); ?></span>
                    </div>
                    <span class="text-[10px] text-slate-600 font-mono"><?php echo e($pac->cedula); ?></span>
                </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>

</div>

<style>
    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: rgba(0,0,0,0.1); }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #334155; border-radius: 10px; }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #475569; }
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\calde\Desktop\Lab-10Multimedios\resources\views/dashboard.blade.php ENDPATH**/ ?>