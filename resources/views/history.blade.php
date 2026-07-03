<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Historial - AgroRed-IA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">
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

        .history-row {
            background: white;
            border-radius: 12px;
            padding: 16px 18px;
            border-left: 4px solid var(--color-mid);
            box-shadow: 0 4px 12px -8px rgba(81,32,140,0.08);
            transition: all 0.2s ease;
        }
        .history-row:hover {
            box-shadow: 0 10px 22px -10px rgba(81,32,140,0.2);
            transform: translateY(-2px);
        }

        .stat-pill {
            background: white;
            border-radius: 12px;
            padding: 14px 18px;
            box-shadow: 0 8px 20px -10px rgba(81,32,140,0.1);
        }

        .conf-badge {
            font-size: 11px;
            font-weight: 700;
            padding: 3px 9px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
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
            <a href="{{ route('prediccion.historial') }}" class="module-btn active">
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

        <div class="pt-4 border-t border-white/20">
            <a href="{{ route('dashboard') }}" class="text-xs text-gray-300 hover:text-white transition">← Volver al Dashboard</a>
        </div>

    
    </div>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col overflow-auto">
        <!-- Header -->
        <div class="bg-white border-b border-gray-200 px-8 py-6">
            <h2 class="text-2xl font-bold text-gray-800">Historial de Predicciones</h2>
            <p class="text-sm text-gray-600 mt-1">Últimas 50 consultas realizadas al sistema</p>
        </div>

        <!-- Content -->
        <div class="flex-1 p-8">
            <div class="max-w-4xl mx-auto">

                @if(empty($historial) || $historial->isEmpty())

                    {{-- Estado vacío con ilustración --}}
                    <div class="text-center py-16">
                        <svg viewBox="0 0 220 160" class="w-56 mx-auto mb-6">
                            <ellipse cx="110" cy="146" rx="80" ry="10" fill="#efe9fa"/>
                            <rect x="45" y="40" width="130" height="90" rx="12" fill="#f7f5fc" stroke="#e0d4f5" stroke-width="2"/>
                            <rect x="60" y="58" width="100" height="10" rx="5" fill="#e0d4f5"/>
                            <rect x="60" y="76" width="70" height="8" rx="4" fill="#e0d4f5"/>
                            <rect x="60" y="92" width="80" height="8" rx="4" fill="#e0d4f5"/>
                            <circle cx="150" cy="42" r="26" fill="var(--color-bright)" opacity="0.15"/>
                            <path d="M150 30v12l8 6" stroke="var(--color-mid)" stroke-width="3" stroke-linecap="round" fill="none"/>
                            <circle cx="150" cy="42" r="14" stroke="var(--color-mid)" stroke-width="3" fill="none"/>
                        </svg>
                        <h3 class="text-lg font-semibold text-gray-700 font-display">No hay predicciones aún</h3>
                        <p class="text-sm text-gray-500 mt-1">Comienza realizando tu primera predicción</p>
                        <a href="{{ route('prediccion.index') }}"
                           class="inline-flex items-center gap-2 mt-5 px-5 py-2.5 rounded-lg font-semibold text-sm text-white transition hover:brightness-105"
                           style="background: linear-gradient(135deg, var(--color-mid), var(--color-bright));">
                            Hacer Predicción
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                            </svg>
                        </a>
                    </div>

                @else

                    {{-- Resumen rápido --}}
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-6">
                        <div class="stat-pill">
                            <p class="text-xs text-gray-500 font-medium">Total registros</p>
                            <p class="text-xl font-bold text-gray-800 font-display">{{ $historial->count() }}</p>
                        </div>
                        <div class="stat-pill">
                            <p class="text-xs text-gray-500 font-medium">Confianza promedio</p>
                            <p class="text-xl font-bold font-display" style="color: var(--color-mid);">
                                {{ round($historial->avg(fn($h) => ($h->confidence_score ?? 0) * 100)) }}%
                            </p>
                        </div>
                        <div class="stat-pill col-span-2 md:col-span-1">
                            <p class="text-xs text-gray-500 font-medium">Última consulta</p>
                            <p class="text-sm font-bold text-gray-800 mt-1">
                                {{ \Carbon\Carbon::parse($historial->first()->created_at)->diffForHumans() }}
                            </p>
                        </div>
                    </div>

                    <div class="space-y-3">
                        @foreach($historial as $h)
                            @php
                                $conf = round(($h->confidence_score ?? 0) * 100);
                                $confColor = $conf >= 75 ? '#5c23a3' : ($conf >= 45 ? '#8B2FE0' : '#e11d48');
                                $confBg = $conf >= 75 ? '#efe9fa' : ($conf >= 45 ? '#f4e8fd' : '#fee2e2');
                            @endphp
                            <a href="{{ route('prediccion.detalle', ['id' => $h->id]) }}" class="history-row flex items-start justify-between gap-4 hover:no-underline">
                                <div class="flex items-start gap-4 flex-1 min-w-0">
                                    <div class="w-11 h-11 rounded-lg flex items-center justify-center shrink-0" style="background: linear-gradient(135deg, var(--color-mid), var(--color-bright)); color: white;">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                        </svg>
                                    </div>
                                    <div class="min-w-0">
                                        <div class="text-xs text-gray-400">ID: <span class="font-mono text-gray-600">{{ $h->id }}</span></div>
                                        <h4 class="font-semibold text-gray-800 truncate">
                                            Producto {{ $h->product_id }} → Mercado {{ $h->market_point_id }}
                                        </h4>
                                        <div class="mt-2 flex flex-wrap items-center gap-3 text-sm">
                                            <span class="text-gray-600">
                                                Precio estimado:
                                                <span class="font-bold ml-1" style="color: var(--color-mid);">{{ $h->predicted_price }} Bs</span>
                                            </span>
                                            <span class="conf-badge" style="background: {{ $confBg }}; color: {{ $confColor }};">
                                                <span class="w-1.5 h-1.5 rounded-full" style="background: {{ $confColor }};"></span>
                                                {{ $conf }}% confianza
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="text-xs text-gray-500 text-right whitespace-nowrap shrink-0">
                                    {{ \Carbon\Carbon::parse($h->created_at)->format('d/m/Y H:i') }}
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 ml-auto mt-1.5 text-gray-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </div>
                            </a>
                        @endforeach
                    </div>

                @endif
            </div>
        </div>
    </div>
</body>
</html>
