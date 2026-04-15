<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Rice;
use App\Models\Payment;



class OrderController extends Controller

{
    // Display all orders
    public function index() {
    // 1. Get all orders to show in the table
    $orders = Order::with('rice')->get();

    // 2. Get all rice varieties for the dropdown selection
    $rice = Rice::all();

    // 3. Pass BOTH variables to the view
    return view('orders.index', [
        'all_orders' => $orders,
        'rice_options' => $rice
    ]);
    }

    // Save order records into the database
   public function store(Request $request) {
    $rice = Rice::find($request->rice_id);

    $order = new Order();
    $order->rice_id = $rice->id;
    $order->quantity_kg = $request->quantity_kg;
    $order->price_at_purchase = $rice->price_per_kg;

    // Manual Calculation
    $order->total_amount = $request->quantity_kg * $rice->price_per_kg; 

    $order->save();
    return redirect('/orders');
}

public function create() 
{
    $rice_items = Rice::all(); // Fetches rice varieties for the dropdown
    return view('orders.create', ['rice_options' => $rice_items]);
}
}
