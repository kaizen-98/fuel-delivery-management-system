<?php

namespace App\Http\Controllers;

use App\Models\Delivery;
use App\Models\Customer;
use Illuminate\Http\Request;

class DeliveryController extends Controller
{
    public function index()
    {
        $deliveries = Delivery::with('customer')->get();
        return view('deliveries.index', compact('deliveries'));
    }

    public function create()
    {
        $customers = Customer::all();
        return view('deliveries.create', compact('customers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'fuel_type' => 'required|string|max:50',
            'quantity_litres' => 'required|integer|min:1',
            'delivery_date' => 'nullable|date',
            'status' => 'required|in:Pending,Scheduled,Delivered,Cancelled',
        ]);

        Delivery::create($validated);

        return redirect('/deliveries')->with('success', 'Delivery added successfully.');
    }

    public function edit($id)
    {
        $delivery = Delivery::findOrFail($id);
        $customers = Customer::all();

        return view('deliveries.edit', compact('delivery', 'customers'));
    }

    public function update(Request $request, $id)
    {
        $delivery = Delivery::findOrFail($id);

        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'fuel_type' => 'required|string|max:50',
            'quantity_litres' => 'required|integer|min:1',
            'delivery_date' => 'nullable|date',
            'status' => 'required|in:Pending,Scheduled,Delivered,Cancelled',
        ]);

        $delivery->update($validated);

        return redirect('/deliveries')->with('success', 'Delivery updated successfully.');
    }

    public function destroy($id)
    {
        $delivery = Delivery::findOrFail($id);
        $delivery->delete();

        return redirect('/deliveries')->with('success', 'Delivery deleted successfully.');
    }
}