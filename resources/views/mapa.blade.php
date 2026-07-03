{{--
    Variables esperadas desde el controlador (MapaController@index):
    - $mercados: Collection {id, name, type, lat, lng}
    - $centros: Collection {id, name, municipality, lat, lng}
    - $bloqueosActivos: Collection {id, segment_name, cause, severity, reported_at, route_name, access_route_id}
    - $rutas: Collection {id, name, priority, coordinates: [[lat,lng], ...], has_active_blockage}
--}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Mapa de Rutas · AgroRed-IA</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@500;600;700;800&family=Inter:wght@400;500;600;700&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        display: ['Sora', 'sans-serif'],
                        body: ['Inter', 'sans-serif'],
                        mono: ['"IBM Plex Mono"', 'monospace'],
                    },
                    colors: {
                        violet: {
                            50:  '#F5F3FF', 100: '#EDE9FE', 200: '#DDD6FE', 300: '#C4B5FD',
                            400: '#A78BFA', 500: '#8B5CF6', 600: '#7C3AED', 700: '#6D28D9',
                            800: '#5B21B6', 900: '#4C1D95', 950: '#2E1065',
                        },
                        fuchsia: { 400: '#E879F9', 500: '#D946EF', 600: '#C026D3' },
                        alert: { 100: '#FCE7E3', 300: '#F0A48F', 500: '#DC5B3E', 600: '#B8462E' },
                    },
                    boxShadow: {
                        card: '0 1px 2px rgba(46, 16, 101, 0.06), 0 10px 30px -14px rgba(76, 29, 149, 0.18)',
                    },
                },
            },
        };
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-display { font-family: 'Sora', sans-serif; }
        .font-mono-data { font-family: '"IBM Plex Mono"', monospace; }
        [x-cloak] { display: none !important; }

        #mapa-rutas {
            width: 100%;
            height: 100%;
            border-radius: 1rem;
            z-index: 0;
        }
        .leaflet-popup-content-wrapper { border-radius: 0.75rem; }
    </style>
</head>
<body class="bg-[#F7F7FB] text-slate-900 antialiased" x-data="{ sidebarOpen: false }">

<div class="min-h-screen lg:flex">

    <div x-cloak x-show="sidebarOpen" x-transition.opacity @click="sidebarOpen = false"
         class="fixed inset-0 z-30 bg-violet-950/50 lg:hidden"></div>

    {{-- Sidebar --}}
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
           class="fixed z-40 inset-y-0 left-0 w-64 flex flex-col shrink-0 transition-transform duration-300 lg:static lg:translate-x-0
                  bg-gradient-to-br from-violet-950 via-violet-900 to-violet-800">

        <div class="px-6 pt-8 pb-6">
            <p class="font-display font-extrabold text-white text-xl tracking-tight">
                AgroRed<span class="bg-gradient-to-r from-fuchsia-400 to-violet-300 bg-clip-text text-transparent">-IA</span>
            </p>
            <p class="mt-1 text-xs text-violet-300">Predicción de precios agrícolas</p>
        </div>

        <nav class="flex-1 px-4 pt-2">
            <p class="px-2.5 mb-2 text-[11px] font-bold uppercase tracking-widest text-violet-400">Módulos</p>

            <div class="space-y-1">
                <a href="{{ url('/predecir') }}"
                   class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition text-violet-200 hover:bg-white/5 hover:text-white">
                    <svg class="w-[18px] h-[18px] text-violet-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 2L4.5 13.5H12L11 22l8.5-11.5H12L13 2z"/>
                    </svg>
                    Hacer Predicción
                </a>

                <a href="{{ url('/historial') }}"
                   class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition text-violet-200 hover:bg-white/5 hover:text-white">
                    <svg class="w-[18px] h-[18px] text-violet-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Historial
                </a>

                <a href="{{ url('/mapa') }}"
                   class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition bg-white/10 text-white">
                    <svg class="w-[18px] h-[18px] text-fuchsia-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                    </svg>
                    Mapa de Rutas
                </a>
            </div>
            <div class="pt-4 border-t border-white/20">
                <a href="{{ route('dashboard') }}" class="text-xs text-gray-300 hover:text-white transition">← Volver al Dashboard</a>
            </div>
        </nav>

        
    </aside>

    {{-- Contenido --}}
    <div class="flex-1 min-w-0 flex flex-col">

        <header class="px-6 lg:px-10 pt-8 pb-6 bg-white border-b border-violet-100">
            <div class="flex items-center gap-3">
                <button @click="sidebarOpen = true" class="lg:hidden text-slate-600 shrink-0">
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <div>
                    <h1 class="font-display font-extrabold text-2xl text-slate-900">Mapa de Rutas</h1>
                    <p class="mt-1 text-sm text-slate-500">
                        Estado actual de las rutas de acceso a Sucre, mercados y bloqueos reportados.
                    </p>
                </div>
            </div>
        </header>

        <main class="flex-1 px-6 lg:px-10 py-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                {{-- Mapa --}}
                <div class="lg:col-span-2 bg-white rounded-2xl shadow-card border border-violet-100 p-3 h-[520px]">
                    <div id="mapa-rutas"></div>
                </div>

                {{-- Panel lateral: bloqueos activos + leyenda --}}
                <div class="flex flex-col gap-6">

                    {{-- Resumen --}}
                    <div class="bg-white rounded-2xl shadow-card border border-violet-100 p-5">
                        <div class="flex items-center gap-3">
                            <span class="relative flex h-2.5 w-2.5 shrink-0">
                                @if ($bloqueosActivos->isNotEmpty())
                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-alert-500 opacity-60"></span>
                                    <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-alert-500 ring-4 ring-alert-100"></span>
                                @else
                                    <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-violet-500 ring-4 ring-violet-100"></span>
                                @endif
                            </span>
                            <p class="text-sm font-semibold text-slate-800">
                                {{ $bloqueosActivos->isNotEmpty()
                                    ? $bloqueosActivos->count() . ' bloqueo(s) activo(s)'
                                    : 'Sin bloqueos reportados' }}
                            </p>
                        </div>
                        <p class="mt-1.5 text-xs text-slate-400 font-mono-data">
                            Actualizado: {{ now()->format('d/m/Y H:i') }}
                        </p>
                    </div>

                    {{-- Lista de bloqueos activos --}}
                    <div class="bg-white rounded-2xl shadow-card border border-violet-100 p-5">
                        <h2 class="font-display font-bold text-slate-900 text-sm mb-4">Bloqueos reportados</h2>

                        <div class="space-y-3">
                            @forelse ($bloqueosActivos as $bloqueo)
                                <div class="relative rounded-xl bg-alert-100/60 border border-alert-300 p-3.5 pl-4">
                                    <span class="absolute left-0 top-3 bottom-3 w-1 rounded-full bg-alert-500"></span>
                                    <p class="text-sm font-semibold text-alert-600">{{ $bloqueo->segment_name }}</p>
                                    <p class="text-xs text-slate-600 mt-0.5">{{ $bloqueo->route_name }}</p>
                                    <div class="flex items-center gap-2 mt-2 text-[11px] text-slate-500">
                                        <span class="font-mono-data">{{ ucfirst(str_replace('_', ' ', $bloqueo->cause)) }}</span>
                                        <span>·</span>
                                        <span class="font-mono-data">
                                            desde {{ \Illuminate\Support\Carbon::parse($bloqueo->reported_at)->diffForHumans() }}
                                        </span>
                                    </div>
                                </div>
                            @empty
                                <p class="text-sm text-slate-400">No hay bloqueos activos registrados en este momento.</p>
                            @endforelse
                        </div>
                    </div>

                    {{-- Leyenda --}}
                    <div class="bg-white rounded-2xl shadow-card border border-violet-100 p-5">
                        <h2 class="font-display font-bold text-slate-900 text-sm mb-3">Leyenda</h2>
                        <div class="space-y-2.5 text-xs text-slate-600">
                            <div class="flex items-center gap-2.5">
                                <span class="w-3 h-3 rounded-full bg-violet-600 shrink-0"></span> Mercado de destino
                            </div>
                            <div class="flex items-center gap-2.5">
                                <span class="w-3 h-3 rounded-full bg-fuchsia-500 shrink-0"></span> Centro de producción
                            </div>
                            <div class="flex items-center gap-2.5">
                                <span class="w-4 h-1 rounded-full bg-violet-400 shrink-0"></span> Ruta despejada
                            </div>
                            <div class="flex items-center gap-2.5">
                                <span class="w-4 h-1 rounded-full bg-alert-500 shrink-0"></span> Ruta con bloqueo activo
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<script>
    const MERCADOS = @json($mercados);
    const CENTROS = @json($centros);
    const RUTAS = @json($rutas);

    document.addEventListener('DOMContentLoaded', () => {
        // Centro aproximado: Sucre, Chuquisaca
        const map = L.map('mapa-rutas', { scrollWheelZoom: false }).setView([-19.05, -65.26], 10);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors',
            maxZoom: 18,
        }).addTo(map);

        // Rutas: violeta si despejada, terracota si tiene bloqueo activo
        RUTAS.forEach(ruta => {
            if (!ruta.coordinates || ruta.coordinates.length === 0) return;

            L.polyline(ruta.coordinates, {
                color: ruta.has_active_blockage ? '#DC5B3E' : '#A78BFA',
                weight: ruta.has_active_blockage ? 5 : 4,
                opacity: 0.85,
                dashArray: ruta.has_active_blockage ? null : '2 10',
            }).addTo(map).bindPopup(`<strong>${ruta.name}</strong><br>${ruta.has_active_blockage ? '⚠️ Bloqueo activo' : '✅ Despejada'}`);
        });

        // Mercados: círculo violeta sólido
        MERCADOS.forEach(mercado => {
            if (!mercado.lat || !mercado.lng) return;

            L.circleMarker([mercado.lat, mercado.lng], {
                radius: 8,
                fillColor: '#7C3AED',
                fillOpacity: 1,
                color: '#fff',
                weight: 2,
            }).addTo(map).bindPopup(`<strong>${mercado.name}</strong><br>Mercado (${mercado.type})`);
        });

        // Centros de producción: círculo magenta
        CENTROS.forEach(centro => {
            if (!centro.lat || !centro.lng) return;

            L.circleMarker([centro.lat, centro.lng], {
                radius: 7,
                fillColor: '#D946EF',
                fillOpacity: 1,
                color: '#fff',
                weight: 2,
            }).addTo(map).bindPopup(`<strong>${centro.name}</strong><br>${centro.municipality}`);
        });
    });
</script>

</body>
</html>
