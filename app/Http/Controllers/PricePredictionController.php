<?php

namespace App\Http\Controllers;

use App\Services\GeminiPredictionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PricePredictionController extends Controller
{
    protected GeminiPredictionService $geminiService;

    public function __construct(GeminiPredictionService $geminiService)
    {
        $this->geminiService = $geminiService;
    }

    // Sirve para pintar el formulario de predicción.
    public function index()
    {
        // FIX: se incluye 'image_url' para poder mostrar la foto del producto
        // seleccionado de forma dinámica en el formulario.
        $productos = DB::table('products')
            ->orderBy('name')
            ->get(['id', 'name', 'image_url']);

        $mercados = DB::table('market_points')
            ->where('active', true)
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('predecir', compact('productos', 'mercados'));
    }

    // Procesa el cálculo de la predicción (llamado por AJAX desde predecir.blade.php).
    public function generate(Request $request)
    {
        try {
            $validated = $request->validate([
                'product_id' => ['required', 'integer', 'exists:products,id'],
                'market_point_id' => ['required', 'integer', 'exists:market_points,id'],
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Producto o mercado inválido: ' . $e->getMessage(),
            ], 422);
        }

        $productId = $validated['product_id'];
        $marketPointId = $validated['market_point_id'];

        try {
            $analysis = $this->geminiService->predictPrice($productId, $marketPointId);

            DB::table('price_predictions')->insertGetId([
                'product_id' => $productId,
                'market_point_id' => $marketPointId,
                'predicted_price' => $analysis['prediction']['predicted_price'],
                'confidence_score' => $analysis['prediction']['confidence_score'],
                'scenario_input' => json_encode($analysis['scenario_input']),
                'model_explanation' => json_encode($analysis['prediction']['explanation']),
                'valid_for_date' => now()->addDay()->format('Y-m-d'),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json($analysis['prediction']);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    // Historial de predicciones pasadas, con filtro opcional por producto/mercado.
    public function historial(Request $request)
    {
        $validated = $request->validate([
            'producto' => ['nullable', 'integer', 'exists:products,id'],
            'mercado' => ['nullable', 'integer', 'exists:market_points,id'],
        ]);

        // FIX: se agrega 'products.image_url' al select para mostrar
        // una miniatura del producto en cada fila del historial.
        $predictions = DB::table('price_predictions')
            ->join('products', 'products.id', '=', 'price_predictions.product_id')
            ->join('market_points', 'market_points.id', '=', 'price_predictions.market_point_id')
            ->select(
                'price_predictions.id',
                'products.name as product_name',
                'products.image_url as product_image',
                'market_points.name as market_name',
                'price_predictions.predicted_price',
                'price_predictions.confidence_score',
                'price_predictions.model_explanation',
                'price_predictions.valid_for_date',
                'price_predictions.created_at'
            )
            ->when($validated['producto'] ?? null, function ($query, $productoId) {
                $query->where('price_predictions.product_id', $productoId);
            })
            ->when($validated['mercado'] ?? null, function ($query, $mercadoId) {
                $query->where('price_predictions.market_point_id', $mercadoId);
            })
            ->orderByDesc('price_predictions.created_at')
            ->paginate(15)
            ->withQueryString();

        $productos = DB::table('products')->orderBy('name')->get(['id', 'name']);
        $mercados = DB::table('market_points')->orderBy('name')->get(['id', 'name']);

        return view('historial', compact('predictions', 'productos', 'mercados'));
    }
}