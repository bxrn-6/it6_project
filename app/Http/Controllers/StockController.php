<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Stocks;
class StockController extends Controller
{
    public function index()
    {
        $stocks = Stocks::all();
        return view('stocks.index', compact('stocks'));
    }

    public function create()
    {
        return view('stocks.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'ProductName' => 'required',
            'SupplierName' => 'required',
            'Date' => 'required|date',
            'Quantity' => 'required|integer',
        ]);

        Stocks::create($request->except('_token'));
        return redirect()->route('stocks.index')->with('success', 'Stock created successfully.');
    }
    public function edit($id)
    {
        $stock = Stocks::findOrFail($id);
        return view('stocks.edit', compact('stock'));
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'ProductName' => 'required',
            'SupplierName' => 'required',
            'Date' => 'required|date',
            'Quantity' => 'required|integer',
        ]);

        $stock = Stocks::findOrFail($id);
        $stock->update($request->all());
        return redirect()->route('stocks.index')->with('success', 'Stock updated successfully.');
    }

    public function destroy($id)
    {
        $stock = Stocks::findOrFail($id);
        $stock->delete();
        return redirect()->route('stocks.index')->with('success', 'Stock deleted successfully.');
    }
    
}
