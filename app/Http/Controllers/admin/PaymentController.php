<?php

namespace App\Http\Controllers\admin;

use App\DTO\PaymentData;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\PaymentGateway\PaymentService;
use Illuminate\Http\Request;
use App\Enums\PaymentMethod;

class PaymentController extends Controller
{
    public function __construct(private readonly PaymentService $paymentService) {}

    public function pay(Request $request)
    {
        $request->validate([
            'order_id' => 'required|integer|exists:orders,id',
            'payment_method' => 'required',
        ]);

        $order = Order::findOrFail($request->order_id);

        $paymentData = new PaymentData(
            orderId: $order->id,
            amount: $request->subtotal,
            currency: 'BDT',
            paymentMethod: PaymentMethod::from($request->payment_method),
            customerName: $order->customer_name,
            customerEmail: $order->customer_email,
            customerPhone: $order->customer_phone,
            successUrl: route('payment.success'),
            cancelUrl: route('payment.cancel'),
            failUrl: route('payment.failed'),
            ipnUrl: route('payment.ipn')
        );

        $result = $this->paymentService->pay($paymentData);

        if (! $result['status']) {
            return back()->with('error', $result['message']);
        }

        return redirect(
            $result['redirect_url']
        );
    }

    public function success(Request $request)
    {
        return $this->paymentService->handleSuccess($request);
    }

    public function cancel(Request $request)
    {
        return $this->paymentService->handleCancel($request);
    }

    public function fail(Request $request)
    {
        return $this->paymentService->handleFail($request);
    }

    public function ipn(Request $request)
    {
        return $this->paymentService->handleIpn($request);
    }
}
