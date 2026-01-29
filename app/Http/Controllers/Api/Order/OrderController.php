<?php

namespace App\Http\Controllers\Api\Order;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderRequest;
use App\Services\Orders\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    protected $orderService;

    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
    }

    public function index(Request $request)
    {
        $query = auth()->user()->orders()->with('items');

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $orders = $query->paginate(10);

        return response()->json($orders);
    }

    public function store(StoreOrderRequest $request)
    {
        $user = Auth::user();
        $order = $this->orderService->createOrder($user, $request->items);

        return response()->json([
            'message' => 'Order created successfully',
            'data' => $order->load('items')
        ], 201);
    }

    public function update(UpdateOrderRequest $request, $id)
    {
        $order = auth()->user()->orders()->findOrFail($id);

        $order = $this->orderService->updateOrder($order, $request->all());

        return response()->json([
            'message' => 'Order updated successfully',
            'data' => $order
        ]);
    }

    public function destroy($id)
    {
        $order = auth()->user()->orders()->with('payments')->findOrFail($id);

        if ($order->payments()->count() > 0) {
            return response()->json([
                'message' => 'Cannot delete order with payments'
            ], 400);
        }

        $order->delete();

        return response()->json([
            'message' => 'Order deleted successfully'
        ]);
    }
}
