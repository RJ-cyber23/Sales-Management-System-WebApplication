<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AIcontroller extends Controller // Siguraduhin na malaki ang 'C'
{
    public function chat(Request $request) 
    {
        $userInput = $request->input('message');

        try {
            // Tatawagan ang FastAPI/Uvicorn sa port 8001
            $response = Http::withHeaders([
                'Accept' => 'application/json',
            ])->timeout(30)->post('http://127.0.0.1:8001/chat', [
                'message' => $userInput,
            ]);

            if ($response->successful()) {
                return response()->json(['reply' => $response->json('reply')]);
            } else {
                return response()->json(['reply' => "Error Code: " . $response->status() . " - Check Uvicorn Logs!"]);
            }
        } catch (\Exception $e) {
            return response()->json([
                'reply' => "Error: Hindi ko makontak ang AI server. Check mo kung running ang Uvicorn!"
            ], 500);
        }
    }
}