<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ContactController extends Controller
{
    public function guardar(Request $request)
    {
        $data = [
            'nombre' => $request->input('nombre'),
            'email' => $request->input('email'),
            'mensaje' => $request->input('mensaje'),
            'fecha' => now()->toDateTimeString()
        ];

        $file = 'mensajes.json';

        $mensajes = [];
        if (Storage::exists($file)) {
            $mensajes = json_decode(Storage::get($file), true);
        }

        $mensajes[] = $data;
        Storage::put($file, json_encode($mensajes, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        return response()->json(['success' => true, 'data' => $data]);
    }
}
