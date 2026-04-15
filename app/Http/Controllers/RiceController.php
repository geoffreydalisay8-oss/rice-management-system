<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\models\Rice;

class RiceController extends Controller
{
    
  // 1. List all rice (Read)
    public function index() {
        $all_rice = Rice::all();
        return view('rices.index', ['rice_list' => $all_rice]);
    }

    // 2. Store new rice (Create)
    public function store(Request $request) {
        $rice = new Rice();
        $rice->rice_name = $request->input('rice_name');
        $rice->price_per_kg = $request->input('price_per_kg');
        $rice->stock_quantity = $request->input('stock_quantity');
        $rice->description = $request->input('description');
        $rice->save();
        return redirect('/rices');
    }

    // 3. Show edit form (Read Single)
    public function edit($id) {
        $rice = Rice::find($id);
        return view('rices.edit', ['item' => $rice]);
    }

    // 4. Update existing rice (Update)
    public function update(Request $request, $id) {
        $rice = Rice::find($id);
        $rice->rice_name = $request->input('rice_name');
        $rice->price_per_kg = $request->input('price_per_kg');
        $rice->stock_quantity = $request->input('stock_quantity');
        $rice->description = $request->input('description');
        $rice->save();
        return redirect('/rices');
    }

    // 5. Remove rice (Delete)
    public function destroy($id) {
        $rice = Rice::find($id);
        $rice->delete();
        return redirect('/rices');
    }
}



