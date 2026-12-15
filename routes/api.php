<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('mivovo')->group(function () {
    Route::post('/auth/request-otp', function (Request $request) {
        $request->validate(['phone' => 'required|string']);
        return response()->json([
            'message' => 'Code OTP généré (mode démo)',
            'phone' => $request->phone,
            'demo_otp' => '284615',
        ]);
    });

    Route::post('/auth/verify-otp', function (Request $request) {
        $request->validate([
            'phone' => 'required|string',
            'otp' => 'required|string',
        ]);
        return response()->json([
            'token' => 'mivovo-demo-token',
            'user' => [
                'name' => 'Boris',
                'phone' => $request->phone,
                'role' => 'Membre Premium',
                'balance' => 320000,
                'total_saved' => 1200000,
                'reliability' => 98,
            ],
        ]);
    });

    Route::get('/dashboard', function () {
        return response()->json([
            'app_name' => 'Tontine Mivovo',
            'slogan' => 'Sécurisé - Automatique - Transparent',
            'balance' => 320000,
            'total_saved' => 1200000,
            'active_tontines' => 3,
            'next_round' => [
                'days_left' => 12,
                'tontine' => 'Tontine Famille',
                'pot_amount' => 600000,
                'current_round' => 4,
                'total_rounds' => 12,
                'beneficiary' => 'Fatou',
            ],
        ]);
    });

    Route::post('/contributions', function (Request $request) {
        $request->validate([
            'amount' => 'required|integer|min:100',
            'method' => 'required|string',
            'current_balance' => 'required|integer',
        ]);

        $amount = (int) $request->amount;
        $balance = (int) $request->current_balance;
        $newBalance = $request->method === 'Portefeuille Tontine Mivovo'
            ? max(0, $balance - $amount)
            : $balance;

        return response()->json([
            'status' => 'success',
            'message' => 'Paiement réussi',
            'paid_amount' => $amount,
            'new_balance' => $newBalance,
        ]);
    });
});