{{--
    Variables esperadas desde el controlador (PricePredictionController@index):
    - $productos: Collection de objetos {id, name, image_url}
    - $mercados: Collection de objetos {id, name}
--}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Hacer Predicción · AgroRed-IA</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        display: ['Sora', 'sans-serif'],
                        body: ['Inter', 'sans-serif'],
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
                        glow: '0 10px 30px -8px rgba(124, 58, 237, 0.45)',
                    },
                },
            },
        };
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-display { font-family: 'Sora', sans-serif; }
        [x-cloak] { display: none !important; }

        @keyframes rise-in {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .rise-in { animation: rise-in 420ms cubic-bezier(0.16, 1, 0.3, 1) both; }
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
                   class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition bg-white/10 text-white">
                    <svg class="w-[18px] h-[18px] text-fuchsia-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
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
                   class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition text-violet-200 hover:bg-white/5 hover:text-white">
                    <svg class="w-[18px] h-[18px] text-violet-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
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
                    <h1 class="font-display font-extrabold text-2xl text-slate-900">Hacer Predicción</h1>
                    <p class="mt-1 text-sm text-slate-500">
                        Estima el precio de mañana considerando rutas, bloqueos y precios históricos.
                    </p>
                </div>
            </div>
        </header>

        <main class="flex-1 px-6 lg:px-10 py-8">
            <div class="max-w-2xl mx-auto" x-data="prediccionForm()">

                {{-- Tarjeta del formulario --}}
                <div class="bg-white rounded-2xl shadow-card border border-violet-100 p-6 md:p-8">
                    <form @submit.prevent="calcular">
                        <div class="grid gap-5 md:grid-cols-2">

                            {{-- Producto --}}
                            <div>
                                <label for="producto" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                    Producto agrícola
                                </label>
                                <div class="relative">
                                    <select id="producto" x-model="form.productoId" required
                                        class="appearance-none w-full rounded-xl border border-violet-100 bg-violet-50/50 text-slate-900 text-sm px-4 py-3 pr-10
                                               focus:outline-none focus:ring-4 focus:ring-violet-500/15 focus:border-violet-500 transition">
                                        <option value="" disabled selected>Selecciona un producto</option>
                                        @foreach ($productos as $producto)
                                            <option value="{{ $producto->id }}">{{ $producto->name }}</option>
                                        @endforeach
                                    </select>
                                    <svg class="w-4 h-4 text-violet-400 absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6"/>
                                    </svg>
                                </div>

                                {{-- Foto dinámica del producto seleccionado --}}
                                <div x-cloak x-show="productoSeleccionado?.image_url" x-transition class="mt-3">
                                    <div class="w-full h-28 rounded-xl overflow-hidden border border-violet-100 bg-violet-50">
                                        <img :src="productoSeleccionado?.image_url"
                                             :alt="productoSeleccionado?.name"
                                             class="w-full h-full object-cover"
                                             loading="lazy">
                                    </div>
                                </div>
                            </div>

                            {{-- Mercado destino --}}
                            <div>
                                <label for="mercado" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                    Mercado de destino (Sucre)
                                </label>
                                <div class="relative">
                                    <select id="mercado" x-model="form.mercadoId" required
                                        class="appearance-none w-full rounded-xl border border-violet-100 bg-violet-50/50 text-slate-900 text-sm px-4 py-3 pr-10
                                               focus:outline-none focus:ring-4 focus:ring-violet-500/15 focus:border-violet-500 transition">
                                        <option value="" disabled selected>Selecciona un mercado</option>
                                        @foreach ($mercados as $mercado)
                                            <option value="{{ $mercado->id }}">{{ $mercado->name }}</option>
                                        @endforeach
                                    </select>
                                    <svg class="w-4 h-4 text-violet-400 absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6"/>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <p x-cloak x-show="error" x-text="error" class="mt-4 text-sm text-alert-600 font-medium"></p>

                        <button type="submit" :disabled="cargando"
                            class="mt-6 w-full inline-flex items-center justify-center gap-2 rounded-xl
                                   bg-gradient-to-r from-violet-600 to-fuchsia-600 hover:brightness-105
                                   text-white font-semibold text-sm py-3.5 shadow-glow active:scale-[0.99]
                                   disabled:opacity-70 disabled:cursor-not-allowed transition">
                            <svg x-show="cargando" x-cloak class="animate-spin w-4 h-4" viewBox="0 0 24 24" fill="none">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                            </svg>
                            <span x-text="cargando ? 'Analizando rutas y bloqueos…' : 'Calcular Predicción con IA'"></span>
                        </button>
                    </form>
                </div>

                {{-- Panel de resultados --}}
                <div x-cloak x-show="resultado" x-transition class="mt-6">
                    <div class="rise-in bg-white rounded-2xl shadow-card border border-violet-100 overflow-hidden">

                        {{-- Franja con foto del producto + precio destacado --}}
                        <div class="relative bg-gradient-to-br from-violet-700 via-violet-600 to-fuchsia-600 px-6 md:px-8 py-8 text-center overflow-hidden">
                            <template x-if="productoSeleccionado?.image_url">
                                <img :src="productoSeleccionado.image_url"
                                     class="absolute inset-0 w-full h-full object-cover opacity-20"
                                     alt="">
                            </template>
                            <p class="relative text-violet-100 text-xs font-semibold uppercase tracking-widest mb-2">
                                Precio estimado en destino
                            </p>
                            <p class="relative font-display font-extrabold text-white text-5xl md:text-6xl tracking-tight">
                                <span x-text="resultado?.predicted_price ?? '—'"></span>
                                <span class="text-xl md:text-2xl font-body font-medium text-violet-100 align-top ml-1">Bs / Arroba</span>
                            </p>
                        </div>

                        <div class="p-6 md:p-8">

                            {{-- Medidor de confianza --}}
                            <div class="mb-6">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-sm font-semibold text-slate-700">Confianza del modelo</span>
                                    <span class="text-sm font-bold text-violet-600" x-text="confianzaPorcentaje + '%'"></span>
                                </div>
                                <div class="w-full h-2 rounded-full bg-violet-100 overflow-hidden">
                                    <div class="h-full rounded-full transition-all duration-700 ease-out"
                                         :class="confianzaColor"
                                         :style="`width: ${confianzaPorcentaje}%`"></div>
                                </div>
                                <p class="mt-1.5 text-xs text-slate-400" x-text="confianzaEtiqueta"></p>
                            </div>

                            {{-- Explicación de la IA --}}
                            <div class="relative rounded-2xl bg-violet-50/60 border border-violet-100 p-5 pl-6">
                                <span class="absolute -left-0.5 top-5 bottom-5 w-1 rounded-full bg-gradient-to-b from-violet-600 to-fuchsia-500"></span>
                                <div class="flex items-center gap-2 mb-2">
                                    <span class="flex items-center justify-center w-6 h-6 rounded-lg bg-gradient-to-br from-violet-600 to-fuchsia-500 shrink-0">
                                        <svg class="w-3.5 h-3.5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 2l2.5 5.5L20 9l-4 4 1 6-5-3-5 3 1-6-4-4 5.5-1.5L12 2z"/>
                                        </svg>
                                    </span>
                                    <span class="text-xs font-bold uppercase tracking-wide text-violet-700">Análisis de bloqueos y rutas</span>
                                </div>
                                <blockquote class="text-sm leading-relaxed text-slate-700" x-text="resultado?.explanation"></blockquote>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </main>
    </div>
</div>

<script>
    // Catálogo de productos con foto, generado desde la base de datos (no hardcodeado)
    const CATALOGO_PRODUCTOS = @json($productos);

    function prediccionForm() {
        return {
            form: {
                productoId: '',
                mercadoId: '',
            },
            cargando: false,
            error: null,
            resultado: null,

            get productoSeleccionado() {
                if (!this.form.productoId) return null;
                return CATALOGO_PRODUCTOS.find(p => p.id == this.form.productoId) ?? null;
            },

            get confianzaPorcentaje() {
                if (!this.resultado) return 0;
                return Math.round((this.resultado.confidence_score ?? 0) * 100);
            },
            get confianzaColor() {
                const p = this.confianzaPorcentaje;
                if (p >= 75) return 'bg-violet-600';
                if (p >= 45) return 'bg-fuchsia-500';
                return 'bg-alert-500';
            },
            get confianzaEtiqueta() {
                const p = this.confianzaPorcentaje;
                if (p >= 75) return 'Alta confianza: el modelo encontró señales claras en los datos de la ruta.';
                if (p >= 45) return 'Confianza media: hay variables de bloqueo con información parcial.';
                return 'Confianza baja: datos limitados sobre el estado actual de la vía.';
            },

            async calcular() {
                this.error = null;

                if (!this.form.productoId || !this.form.mercadoId) {
                    this.error = 'Selecciona un producto y un mercado de destino.';
                    return;
                }

                this.cargando = true;
                this.resultado = null;

                try {
                    const response = await fetch("{{ route('prediccion.calcular') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                        body: JSON.stringify({
                            product_id: Number(this.form.productoId),
                            market_point_id: Number(this.form.mercadoId),
                        }),
                    });

                    if (!response.ok) {
                        const errData = await response.json().catch(() => null);
                        throw new Error(errData?.error ?? errData?.message ?? 'No se pudo calcular la predicción. Intenta nuevamente.');
                    }

                    const data = await response.json();
                    this.resultado = data.resultado ?? data;
                } catch (e) {
                    this.error = e.message ?? 'Ocurrió un error al conectar con el servicio de predicción.';
                } finally {
                    this.cargando = false;
                }
            },
        }
    }
</script>

</body>
</html>
