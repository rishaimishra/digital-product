<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display a listing of orders.
     */
    public function index()
    {
        $orders = Order::orderBy('id', 'desc')->get();
        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Display the specified order details.
     */
    public function view($id)
    {
        $order = Order::findOrFail($id);
        
        // Parse items data safely - check if it's already an array
        $items = [];
        if ($order->items) {
            if (is_array($order->items)) {
                $items = $order->items;
            } else {
                $items = json_decode($order->items, true);
            }
        }
        
        return view('admin.orders.view', compact('order', 'items'));
    }

    /**
     * Delete the specified order.
     */
    public function delete($id)
    {
        $order = Order::findOrFail($id);
        $order->delete();
        
        return redirect()->back()->with('message', 'Order deleted successfully!');
    }

    /**
     * Update order status.
     */
    public function statusUpdate($id, $status)
    {
        $order = Order::findOrFail($id);
        
        $validStatuses = ['pending', 'processing', 'completed', 'cancelled'];
        if (!in_array($status, $validStatuses)) {
            return redirect()->back()->with('error', 'Invalid status!');
        }
        
        $order->status = $status;
        $order->save();
        
        return redirect()->back()->with('message', 'Order status updated successfully!');
    }
}