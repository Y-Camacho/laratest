<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function index() {
        $clientes = Cliente::all();
        return view('clientes.index', compact('clientes'));
    }

    public function buscar(Request $request) {

        $email = $request->input('email');

        $clientes = Cliente::where('email', 'like', '%'. $email. '%')->get();
        return view('clientes.index', compact('clientes'));
    }
}
