<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Http\Requests\Order\OrderUpdateRequest;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
{
    $query = Order::latest();

    if ($request->filled('status')) {
        $query->where('order_status', $request->input('status'));
    }

    if ($request->filled('search')) {
        $search = $request->input('search');
        $query->where(function ($q) use ($search) {
            $q->where('order_id', 'like', "%{$search}%")
              ->orWhere('order_status', 'like', "%{$search}%");
        });
    }

    if ($request->input('archive') == 'true') {
        $orders = Order::onlyTrashed()->paginate(10)->onEachSide(1);
    } else {
        $orders = $query->latest()->paginate(10)->onEachSide(1)->withQueryString();
    }

    if ($request->expectsJson() || $request->is('api/*')) {
        return response()->json($orders);
    }

    return view('manager.orders.index', compact('orders'));
}

    public function show($order_id)
    {
        $order = Order::findOrFail($order_id);
        return view('manager.orders.show', compact('order'));
    }

    public function edit($order_id)
    {
        $order = Order::findOrFail($order_id);
        return view('manager.orders.edit', compact('order'));
    }

    public function update(OrderUpdateRequest $request, $order_id)
    {
        $order = Order::findOrFail($order_id);
        $order->update($request->validated());
        return redirect()->route('orders.index')->with('success', 'Order updated successfully.');
    }

    public function destroy($order_id)
    {
        $order = Order::findOrFail($order_id);
        $order->delete();
        return redirect()->route('orders.index')->with('success', 'Order deleted successfully.');
    }

    public function restore($order_id)
    {
        $order = Order::withTrashed()->findOrFail($order_id);
        $order->restore();
        return redirect()->route('orders.index')->with('success', 'Order restored successfully.');
    }

    public function store(Request $request)
{
    $validated = $request->validate([
        'order_status' => 'required|string',
        'total_price'  => 'required|numeric',
        'total_amount' => 'required|integer',
        'order_date'   => 'required|date',
        'user_id'      => 'required|integer',
    ]);

    $order = Order::create($validated);

    if ($request->expectsJson() || $request->is('api/*')) {
        return response()->json($order, 201);
    }

    return redirect()->route('orders.index')->with('success', 'Order created successfully.');
}
}
