<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class MapaController extends Controller
{
    public function index()
    {
        // Mercados de destino, con lat/lng extraídos del punto PostGIS
        $mercados = DB::table('market_points')
            ->select('id', 'name', 'type', DB::raw('ST_Y(location) as lat'), DB::raw('ST_X(location) as lng'))
            ->where('active', true)
            ->get();

        // Centros de producción (origen de la oferta)
        $centros = DB::table('production_centers')
            ->select('id', 'name', 'municipality', DB::raw('ST_Y(location) as lat'), DB::raw('ST_X(location) as lng'))
            ->get();

        // Bloqueos activos, con el nombre de ruta ya resuelto
        $bloqueosActivos = DB::table('road_blockages')
            ->join('access_routes', 'access_routes.id', '=', 'road_blockages.access_route_id')
            ->whereNull('road_blockages.resolved_at')
            ->select(
                'road_blockages.id',
                'road_blockages.segment_name',
                'road_blockages.cause',
                'road_blockages.severity',
                'road_blockages.reported_at',
                'road_blockages.access_route_id',
                'access_routes.name as route_name'
            )
            ->get();

        // Rutas de acceso, con sus coordenadas de línea extraídas como GeoJSON
        // y convertidas a un array simple de [lat, lng] (formato que Leaflet espera).
        $rutas = DB::table('access_routes')
            ->select('id', 'name', 'priority', DB::raw('ST_AsGeoJSON(path) as path_geojson'))
            ->get()
            ->map(function ($ruta) use ($bloqueosActivos) {
                $geo = json_decode($ruta->path_geojson, true);
                $rawCoords = $geo['coordinates'][0] ?? [];

                // GeoJSON usa [lng, lat]; Leaflet usa [lat, lng] — se invierte aquí
                // una sola vez para que la vista no tenga que preocuparse por esto.
                $ruta->coordinates = array_map(
                    fn ($point) => [$point[1], $point[0]],
                    $rawCoords
                );

                $ruta->has_active_blockage = $bloqueosActivos
                    ->contains('access_route_id', $ruta->id);

                unset($ruta->path_geojson);
                return $ruta;
            });

        return view('mapa', compact('mercados', 'centros', 'bloqueosActivos', 'rutas'));
    }
}