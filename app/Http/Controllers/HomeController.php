<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class HomeController extends Controller
{
    /**
     * Muestra el formulario de búsqueda.
     */
    public function index()
    {
        return view('home');
    }

    /**
     * Procesa la búsqueda de la orden.
     */
    public function search(Request $request)
    {
        $request->validate([
            'invoice_number' => 'required',
            'customer_number' => 'required',
        ]);

        $order = Order::where('invoice_number', $request->invoice_number)
            ->where('customer_number', $request->customer_number)
            ->first();

        return view('home', compact('order'));
    }
}