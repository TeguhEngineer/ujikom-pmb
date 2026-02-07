<?php

use Illuminate\Support\Facades\Route;
use App\Models\Fakultas;

Route::get('/test-fakultas', function () {
    try {
        $fakultas = Fakultas::all();
        return response()->json([
            'success' => true,
            'count' => $fakultas->count(),
            'data' => $fakultas
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ], 500);
    }
});
