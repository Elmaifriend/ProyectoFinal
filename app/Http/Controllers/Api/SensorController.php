<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Reading;
use App\Models\Command;

class SensorController extends Controller
{
    // 1. Endpoint para subir datos (POST)
    public function store(Request $request)
    {
        $request->validate([
            'temperature' => 'required|numeric',
            'humidity' => 'required|numeric',
        ]);

        Reading::create($request->all());

        return response()->json(['status' => 'saved'], 201);
    }

    // 2. Endpoint que consulta la Raspberry (GET - Polling)
    public function getCommand()
    {
        // PASO A: Verificar si hay comandos manuales (botón de la web)
        // Buscamos el comando más viejo que no se haya ejecutado (FIFO)
        $manualCommand = Command::where('executed', false)->first();

        if ($manualCommand) {
            $instruction = $manualCommand->instruction;
            
            // ELIMINAMOS el comando inmediatamente para que no se cicle
            $manualCommand->delete(); 
            
            return response()->json(['command' => $instruction, 'source' => 'manual']);
        }

        // PASO B: Lógica automática (Promedios)
        // Obtenemos los últimos 10 registros
        $lastReadings = Reading::latest()->take(10)->get();

        if ($lastReadings->count() >= 3) { // Al menos 3 para promediar
            $avgTemp = $lastReadings->avg('temperature');

            // Umbrales: Mayor a 30 grados o Menor a 10 grados
            if ($avgTemp > 30 || $avgTemp < 10) {
                return response()->json(['command' => 'activate_buzzer', 'source' => 'auto_threshold']);
            }
        }

        // Si no hay nada, mandamos comando nulo
        return response()->json(['command' => null]);
    }

    // 3. Endpoint para activar alarma manualmente desde el Frontend (POST)
    public function triggerManualAlarm()
    {
        Command::create([
            'instruction' => 'activate_buzzer'
        ]);

        return response()->json(['status' => 'command_queued']);
    }
}