<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Message;

Route::post('/contact', function (Request $request) {
    $request->validate([
        'name' => 'required|string',
        'phone' => 'required|string',
        'message' => 'required|string',
        'service_interest' => 'nullable|string'
    ]);

    $message = Message::create([
        'name' => $request->name,
        'phone' => $request->phone,
        'message' => $request->message,
        'type' => 'contact',
        'dynamic_fields' => json_encode(['service_interest' => $request->service_interest])
    ]);

    return response()->json(['success' => true, 'message' => 'Mensagem salva com sucesso.']);
});
