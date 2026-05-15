<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DentalCare CR | Gestión Inteligente</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background: radial-gradient(circle at top right, #0f172a, #020617);
            color: #f1f5f9;
            min-height: 100vh;
        }
        .glass {
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 24px;
        }
        .gradient-text {
            background: linear-gradient(135deg, #38bdf8, #818cf8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.5);
            transition: all 0.3s ease;
        }
    </style>
</head>
<body class="p-4 md:p-8">
    <div class="max-w-7xl mx-auto">
        <header class="flex justify-between items-center mb-12">
            <div>
                <h1 class="text-4xl font-bold gradient-text">DentalCare CR</h1>
                <p class="text-slate-400 mt-1">Laboratorio de Patrones de Diseño GoF - Universidad</p>
            </div>
            <div class="hidden md:block">
                <span class="px-4 py-2 glass text-sm font-semibold text-sky-400 uppercase tracking-widest">Laravel 12 + PHP 8.4</span>
            </div>
        </header>

        <main>
            <?php echo $__env->yieldContent('content'); ?>
        </main>

        <footer class="mt-20 pt-8 border-t border-slate-800 text-center text-slate-500 text-sm">
            &copy; 2026 DentalCare CR - Sistema de Gestión Clínica Inteligente
        </footer>
    </div>
</body>
</html>
<?php /**PATH C:\Users\calde\Desktop\Lab-10Multimedios\resources\views/layouts/app.blade.php ENDPATH**/ ?>