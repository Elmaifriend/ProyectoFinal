<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reading;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard');
    }

    // Endpoint para polling del frontend (JSON)
    public function stats()
    {
        // Obtenemos las últimas 20 lecturas para la gráfica
        $readings = Reading::latest()->take(20)->get()->reverse()->values();
        
        $latest = $readings->last();

        return response()->json([
            'current_temp' => $latest ? $latest->temperature : 0,
            'current_hum' => $latest ? $latest->humidity : 0,
            'labels' => $readings->pluck('created_at')->map(fn($d) => $d->format('H:i:s')),
            'temp_data' => $readings->pluck('temperature'),
            'hum_data' => $readings->pluck('humidity'),
        ]);
    }
}