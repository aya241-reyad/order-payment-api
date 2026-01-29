<?php
namespace App\Http\Controllers\Api\Payment;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Services\Payments\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    protected $paymentService;

    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }

    public function process(Request $request, $orderId)
    {
        $request->validate([
            'payment_method' => 'required|in:credit_card,paypal'
        ]);

        $order = Auth::user()->orders()->findOrFail($orderId);

        try {
            $payment = $this->paymentService->processPayment($order, $request->payment_method);
            return response()->json([
                'message' => 'Payment processed successfully',
                'data' => $payment
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Payment failed',
                'error' => $e->getMessage()
            ], 400);
        }
    }

    public function index(Request $request)
    {
        $query = Payment::query()->with('order');

        if ($request->has('order_id')) {
            $query->where('order_id', $request->order_id);
        }

        $payments = $query->paginate(10);

        return response()->json($payments);
    }
}
