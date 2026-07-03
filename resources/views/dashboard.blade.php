<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - AgroRed-IA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            --color-deep: #3e1670;
            --color-mid: #7133c4;
            --color-bright: #8B2FE0;
        }
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, h4, .font-display { font-family: 'Poppins', sans-serif; }

        .sidebar { background: linear-gradient(160deg, var(--color-deep) 0%, var(--color-mid) 100%); }
        .module-btn {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 16px;
            border-radius: 8px;
            transition: all 0.2s;
            color: white;
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
        }
        .module-btn:hover { background: rgba(255,255,255,0.15); transform: translateX(4px); }
        .module-btn.active { background: var(--color-bright); }

        .feature-card {
            background: white;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 8px 20px -10px rgba(81,32,140,0.12);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .feature-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 16px 28px -12px rgba(81,32,140,0.22);
        }
        .feature-card img {
            width: 100%;
            height: 140px;
            object-fit: cover;
        }

        .hero {
            border-radius: 20px;
            overflow: hidden;
            position: relative;
        }
        .hero img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center 62%;
            position: absolute;
            inset: 0;
            z-index: 0;
        }
        .hero .overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(62,22,112,0.70) 0%, rgba(113,51,196,0.48) 55%, rgba(139,47,224,0.34) 100%);
            z-index: 1;
        }

        .badge-pulse {
            box-shadow: 0 0 0 0 rgba(255,255,255,0.6);
            animation: pulse-ring 2.2s infinite;
        }
        @keyframes pulse-ring {
            0%   { box-shadow: 0 0 0 0 rgba(255,255,255,0.45); }
            70%  { box-shadow: 0 0 0 10px rgba(255,255,255,0); }
            100% { box-shadow: 0 0 0 0 rgba(255,255,255,0); }
        }
    </style>
</head>
<body class="h-screen flex overflow-hidden bg-gray-50">

    <!-- Sidebar -->
   <div class="sidebar w-64 flex flex-col p-6 space-y-8">
    <div>
        <h1 class="text-2xl font-bold text-white font-display">
            AgroRed<span style="color:var(--color-bright);">-IA</span>
        </h1>
        <p class="text-xs text-gray-300 mt-1">Predicción de precios agrícolas</p>
    </div>

    <nav class="space-y-2">
        <p class="text-xs font-semibold text-gray-300 uppercase tracking-wide px-2">Módulos</p>
        <a href="{{ route('prediccion.index') }}" class="module-btn">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
            </svg>
            Hacer Predicción
        </a>
        <a href="{{ route('prediccion.historial') }}" class="module-btn">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            Historial
        </a>
        <a href="{{ url('/mapa') }}" class="module-btn">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
            </svg>
            Mapa
        </a>
    </nav>
    

    
</div>


    <!-- Main Content -->
    <div class="flex-1 flex flex-col overflow-auto">
        <!-- Header -->
        <div class="bg-white border-b border-gray-200 px-8 py-6">
            <h2 class="text-2xl font-bold text-gray-800">Panel de Control</h2>
            <p class="text-sm text-gray-600 mt-1">Sistema de análisis y predicción de precios agrícolas en Sucre</p>
        </div>

        <!-- Content -->
        <div class="flex-1 p-8">
            <div class="max-w-5xl mx-auto">

                <!-- HERO con imagen de fondo -->
                <div class="hero px-6 md:px-10 py-10 md:py-14 mb-8">
                    <img src="{{ asset('images/dashboard/logo.png') }}" alt="Campos de cultivo en los Andes">
                    <div class="overlay"></div>
                    <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                        <div class="max-w-lg">
                            <span class="badge-pulse inline-flex items-center gap-1.5 bg-white/15 text-white text-xs font-semibold px-3 py-1 rounded-full mb-3">
                                <span class="w-1.5 h-1.5 rounded-full bg-white"></span>
                                Modelo activo
                            </span>
                            <h3 class="text-white text-2xl md:text-3xl font-bold font-display leading-tight">
                                Bienvenido a AgroRed-IA
                            </h3>
                            <p class="text-purple-100 text-sm mt-2">
                                Anticipa el precio de tus productos según el estado real de las rutas hacia Sucre, antes de vender.
                            </p>
                        </div>
                        <a href="{{ route('prediccion.index') }}" class="shrink-0 inline-flex items-center justify-center gap-2 bg-white text-sm font-semibold px-6 py-3 rounded-xl hover:brightness-95 transition" style="color: var(--color-mid);">
                            Nueva Predicción
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                            </svg>
                        </a>
                    </div>
                </div>
                

                <!-- Título de funcionalidades -->
                <div class="mb-6">
                    <h3 class="text-xl font-bold text-gray-800 font-display">Funcionalidades del Sistema</h3>
                    <p class="text-sm text-gray-600 mt-1">Descubre qué puede hacer AgroRed-IA para tu negocio agrícola</p>
                </div>

                <!-- Grid de funcionalidades con imágenes -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Card 1 -->
                    <div class="feature-card">
                        <img src="{{ asset('images/dashboard/hero-campo.png') }}" alt="Predicción de precios agrícolas">
                        <div class="p-5 border-l-4" style="border-color: var(--color-mid);">
                            <div class="flex items-center gap-3 mb-2">
                                <div class="w-9 h-9 rounded-lg flex items-center justify-center shrink-0" style="background: linear-gradient(135deg, var(--color-mid), var(--color-bright)); color: white;">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                    </svg>
                                </div>
                                <h4 class="font-semibold text-gray-800">Predicción de Precios</h4>
                            </div>
                            <p class="text-sm text-gray-600">Estima precios futuros según condiciones de rutas y bloqueos actuales. Utiliza IA avanzada para análisis en tiempo real.</p>
                        </div>
                    </div>

                    <!-- Card 2 -->
                    <div class="feature-card">
                        <img src="{{ asset('images/dashboard/rediccion-precios.png') }}" alt="Historial de predicciones">
                        <div class="p-5 border-l-4" style="border-color: var(--color-bright);">
                            <div class="flex items-center gap-3 mb-2">
                                <div class="w-9 h-9 rounded-lg flex items-center justify-center shrink-0" style="background: linear-gradient(135deg, var(--color-bright), var(--color-mid)); color: white;">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                    </svg>
                                </div>
                                <h4 class="font-semibold text-gray-800">Historial Completo</h4>
                            </div>
                            <p class="text-sm text-gray-600">Accede a todas las predicciones realizadas. Revisa análisis previos y tendencias de precios para tomar decisiones informadas.</p>
                        </div>
                    </div>

                    <!-- Card 3 -->
                    <div class="feature-card">
                        <img src="{{ asset('images/dashboard/confianza.png') }}" alt="Puntuación de confianza del modelo">
                        <div class="p-5 border-l-4" style="border-color: var(--color-mid);">
                            <div class="flex items-center gap-3 mb-2">
                                <div class="w-9 h-9 rounded-lg flex items-center justify-center shrink-0" style="background: linear-gradient(135deg, var(--color-mid), var(--color-bright)); color: white;">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m7 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <h4 class="font-semibold text-gray-800">Puntuación de Confianza</h4>
                            </div>
                            <p class="text-sm text-gray-600">Cada predicción incluye un indicador de confianza que refleja la calidad del análisis basado en datos disponibles.</p>
                        </div>
                    </div>

                    <!-- Card 4 -->
                    <div class="feature-card">
                        <img src="{{ asset('images/dashboard/analisis.png') }}" alt="Análisis detallado con IA">
                        <div class="p-5 border-l-4" style="border-color: var(--color-bright);">
                            <div class="flex items-center gap-3 mb-2">
                                <div class="w-9 h-9 rounded-lg flex items-center justify-center shrink-0" style="background: linear-gradient(135deg, var(--color-bright), var(--color-mid)); color: white;">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <h4 class="font-semibold text-gray-800">Análisis Detallado</h4>
                            </div>
                            <p class="text-sm text-gray-600">Obtén explicaciones de IA sobre los factores que influyeron en cada predicción de precio.</p>
                        </div>
                    </div>
                </div>

                <!-- CTA Section con ilustración de ruta -->
                

            </div>
        </div>
    </div>
</body>
</html>
