<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AgroRedSeeder extends Seeder
{
    public function run(): void
    {
        // ==========================================
        // 1. USUARIOS (Productores y Administradores)
        // ==========================================

        $password = Hash::make('agrored2026');

        DB::table('users')->updateOrInsert(
            ['email' => 'asencio@agro.com'],
            [
                'name' => 'Don Asencio Choque',
                'password' => $password,
                'role' => 'productor',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        $productorId = DB::table('users')->where('email', 'asencio@agro.com')->value('id');

        DB::table('users')->updateOrInsert(
            ['email' => 'admin@agrored.com'],
            [
                'name' => 'Ceci Hoss Admin',
                'password' => $password,
                'role' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        DB::table('users')->updateOrInsert(
            ['email' => 'comerciante@agro.com'],
            [
                'name' => 'Comerciante AgroRed',
                'password' => $password,
                'role' => 'mayorista',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        // ==========================================
        // 2. PRODUCTOS (Catálogo Maestro Chuquisaqueño)
        // ==========================================
        //
        // FIX: se agrega 'image_url' con fotos reales de licencia libre
        // (Wikimedia Commons, CC-BY-SA / CC0), usando Special:FilePath para
        // obtener siempre la versión vigente del archivo con un ancho fijo
        // (?width=500), sin necesidad de subir binarios al repositorio.
        // Si el archivo alguna vez se renombra en Commons, solo hay que
        // actualizar esta URL aquí, en un único lugar.

        $productos = [
            [
                'name' => 'Tomate Perita',
                'category' => 'Verduras',
                'unit_of_measure' => 'Arroba',
                'image_url' => 'https://commons.wikimedia.org/wiki/Special:FilePath/Tomato_je.jpg?width=500',
            ],
            [
                'name' => 'Maní Colorado',
                'category' => 'Legumbres',
                'unit_of_measure' => 'Quintal',
                'image_url' => 'https://commons.wikimedia.org/wiki/Special:FilePath/Peanuts.JPG?width=500',
            ],
            [
                'name' => 'Cebolla Cabeza',
                'category' => 'Verduras',
                'unit_of_measure' => 'Arroba',
                'image_url' => 'https://commons.wikimedia.org/wiki/Special:FilePath/Red_Onion_on_White.JPG?width=500',
            ],
            [
                'name' => 'Maíz Choclo',
                'category' => 'Cereales',
                'unit_of_measure' => '100 Unidades',
                'image_url' => 'https://commons.wikimedia.org/wiki/Special:FilePath/Corncobs.jpg?width=500',
            ],
        ];

        $productIds = [];
        foreach ($productos as $prod) {
            $productIds[$prod['name']] = DB::table('products')->insertGetId(array_merge($prod, [
                'created_at' => now(), 'updated_at' => now(),
            ]));
        }

        // ==========================================
        // 3. CENTROS DE PRODUCCIÓN (Puntos GPS Reales)
        // ==========================================

        $centroTarabuco = DB::table('production_centers')->insertGetId([
            'name' => 'Asociación de Productores Jatun Yampara',
            'producer_id' => $productorId,
            'municipality' => 'Tarabuco',
            'location' => DB::raw("ST_GeomFromText('POINT(-64.9152 -19.1672)', 4326)"),
            'created_at' => now(), 'updated_at' => now(),
        ]);

        $centroZudanez = DB::table('production_centers')->insertGetId([
            'name' => 'Huertas Comunitarias Zudáñez Centro',
            'producer_id' => $productorId,
            'municipality' => 'Zudáñez',
            'location' => DB::raw("ST_GeomFromText('POINT(-64.7001 -19.1235)', 4326)"),
            'created_at' => now(), 'updated_at' => now(),
        ]);

        // ==========================================
        // 4. PUNTOS DE MERCADO EN SUCRE (Destinos)
        // ==========================================

        $mercadoMorro = DB::table('market_points')->insertGetId([
            'name' => 'Mercado Mayorista El Morro',
            'type' => 'mayorista',
            'location' => DB::raw("ST_GeomFromText('POINT(-65.2442 -19.0494)', 4326)"),
            'active' => true,
            'created_at' => now(), 'updated_at' => now(),
        ]);

        $mercadoCentral = DB::table('market_points')->insertGetId([
            'name' => 'Mercado Central',
            'type' => 'minorista',
            'location' => DB::raw("ST_GeomFromText('POINT(-65.2594 -19.0481)', 4326)"),
            'active' => true,
            'created_at' => now(), 'updated_at' => now(),
        ]);

        $mercadoCampesino = DB::table('market_points')->insertGetId([
            'name' => 'Mercado Campesino',
            'type' => 'minorista',
            'location' => DB::raw("ST_GeomFromText('POINT(-65.2490 -19.0350)', 4326)"),
            'active' => true,
            'created_at' => now(), 'updated_at' => now(),
        ]);

        $mercadoSanPedro = DB::table('market_points')->insertGetId([
            'name' => 'Mercado San Pedro',
            'type' => 'minorista',
            'location' => DB::raw("ST_GeomFromText('POINT(-65.2620 -19.0525)', 4326)"),
            'active' => true,
            'created_at' => now(), 'updated_at' => now(),
        ]);

        // ==========================================
        // 5. RUTAS DE ACCESO (Carreteras Reales ABC)
        // ==========================================

        DB::table('access_routes')->insert([
            'name' => 'Ruta Diagonal Jaime Mendoza (Sucre - Tarabuco - Zudáñez)',
            'path' => DB::raw("ST_GeomFromText('MULTILINESTRING((-65.2442 -19.0494, -65.1325 -19.1021, -64.9152 -19.1672, -64.7001 -19.1235))', 4326)"),
            'priority' => 'critica',
            'created_at' => now(), 'updated_at' => now(),
        ]);

        DB::table('access_routes')->insert([
            'name' => 'Ruta F7 (Sucre - Puente Arce - Cochabamba)',
            'path' => DB::raw("ST_GeomFromText('MULTILINESTRING((-65.2442 -19.0494, -65.1412 -18.8231, -65.2015 -18.3312))', 4326)"),
            'priority' => 'critica',
            'created_at' => now(), 'updated_at' => now(),
        ]);

        $rutaPotosiId = DB::table('access_routes')->insertGetId([
            'name' => 'Ruta F5 (Sucre - Yotala - Potosí)',
            'path' => DB::raw("ST_GeomFromText('MULTILINESTRING((-65.2594 -19.0481, -65.2662 -19.1511, -65.5121 -19.4120))', 4326)"),
            'priority' => 'critica',
            'created_at' => now(), 'updated_at' => now(),
        ]);

        // ==========================================
        // 6. BLOQUEOS DE CARRETERAS (Datos Similares a la Realidad)
        // ==========================================

        DB::table('road_blockages')->insert([
            'access_route_id' => $rutaPotosiId,
            'segment_name' => 'Tranca de Yotala - Km 15',
            'cause' => 'bloqueo_social',
            'severity' => 'total',
            'reported_at' => now()->subHours(5),
            'resolved_at' => null,
            'created_at' => now(), 'updated_at' => now(),
        ]);

        // ==========================================
        // 7. STOCK ACTUAL (Oferta Real en Finca)
        // ==========================================

        DB::table('product_listings')->insert([
            'product_id' => $productIds['Tomate Perita'],
            'production_center_id' => $centroTarabuco,
            'available_stock' => 150.00,
            'current_price' => 60.00,
            'created_at' => now(), 'updated_at' => now(),
        ]);

        DB::table('product_listings')->insert([
            'product_id' => $productIds['Maní Colorado'],
            'production_center_id' => $centroZudanez,
            'available_stock' => 80.00,
            'current_price' => 520.00,
            'created_at' => now(), 'updated_at' => now(),
        ]);

        // ==========================================
        // 8. HISTORIAL DE PRECIOS (Para alimentar la IA)
        // ==========================================

        DB::table('price_history')->insert([
            [
                'product_id' => $productIds['Tomate Perita'],
                'market_point_id' => $mercadoMorro,
                'price' => 50.00,
                'recorded_date' => now()->subDays(2)->format('Y-m-d'),
                'had_active_blockage' => false,
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'product_id' => $productIds['Tomate Perita'],
                'market_point_id' => $mercadoMorro,
                'price' => 65.00,
                'recorded_date' => now()->subDay()->format('Y-m-d'),
                'had_active_blockage' => true,
                'created_at' => now(), 'updated_at' => now(),
            ]
        ]);
    }
}
