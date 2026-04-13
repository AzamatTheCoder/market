<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /* =======================
        FRONTEND → ORDER SAQLASH
    ======================== */
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'surname'     => 'required|string|max:255',
            'phone'       => 'required|string|max:50',
            'products'    => 'required',
            'total_price' => 'required|numeric',
        ]);

        $order = Order::create([
            'name'        => $request->name,
            'surname'     => $request->surname,
            'phone'       => $request->phone,
            'products'    => $request->products, // JSON holatda saqlanadi
            'total_price' => $request->total_price,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Buyurtma muvaffaqiyatli saqlandi!',
            'order_id' => $order->id
        ]);
    }

    /* =======================
        ADMIN → ORDERS LIST
    ======================== */
    public function indexAdmin()
    {
        $orders = Order::latest()->get();

        return view('admin.orders.index', compact('orders'));
    }

    /* =======================
        ADMIN → ORDER SHOW
    ======================== */
    public function showAdmin($id)
    {
        $order = Order::findOrFail($id);
        $products = json_decode($order->products, true);

        return view('admin.orders.show', compact('order', 'products'));
    }

    /* =======================
        ADMIN → DELETE ORDER
    ======================== */
    public function deleteAdmin($id)
    {
        Order::findOrFail($id)->delete();

        return redirect()
            ->route('admin.orders.index')
            ->with('success', 'Buyurtma o‘chirildi');
    }
}
