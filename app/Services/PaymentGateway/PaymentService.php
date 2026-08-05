<?php

namespace App\Services\PaymentGateway;

use App\DTO\PaymentData;
use Illuminate\Support\Facades\DB;
use App\Models\Payment;
use App\Models\Transaction;
use Illuminate\Support\Str;
use App\Services\PaymentGateway\PaymentManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentService
{
    public function __construct(private readonly PaymentManager $paymentManager) {}

    public function pay(PaymentData $paymentData)
    {

        try {
            DB::beginTransaction();

            // Create a new payment
            $payment = Payment::create([
                'order_id' => $paymentData->orderId,
                'amount' => $paymentData->amount,
                'currency' => $paymentData->currency,
                'payment_method' => $paymentData->paymentMethod->value,
                'status' => 'pending',
            ]);


            $transactionId = 'TXN_' . Str::upper(Str::random(12));


            // Process the payment and get the payment response
            $transaction = Transaction::create([
                'payment_id' => $payment->id,
                'transaction_id' => $transactionId,
                'status' => 'pending',
                'amount' => $paymentData->amount,
                'currency' => $paymentData->currency,
                'gateway' => $paymentData->paymentMethod->value,
            ]);

            // Update the payment status
            $gateway = $this->paymentManager->gateway($paymentData->paymentMethod);

            // Process the payment and get the payment response
            $result = $gateway->pay($paymentData, $transactionId);

            // If the payment was not successful, roll back the transaction
            if (! $result['status']) {
                DB::rollBack();
                return $result;
            }

            // Update the transaction with the payment response
            $transaction->update([
                'status' => 'pending',
                'response' => $result['response']
            ]);

            DB::commit();

            return $result;
        } catch (\Throwable $th) {
            DB::rollBack();
            Log::error(
                'Payment Failed',
                [
                    'message' => $th->getMessage(),
                    'trace' => $th->getTraceAsString()
                ]
            );

            return [
                'status' => false,
                'message' => 'Payment Failed'
            ];
        }
    }

    // Handle the payment success
    public function handleSuccess(Request $request)
    {
        $request->validate([
            'val_id' => 'required',
            'status' => 'required',
            'amount' => 'required',
            'currency' => 'required',
            'tran_id' => 'required',
        ]);

        $transaction = Transaction::where('transaction_id', $request->tran_id)->first();

        if (! $transaction) {
            abort(404, 'Transaction not found');
        }

        // check if transaction is already completed
        if ($transaction->status === 'success') {
            //This redirection make loop so comment it and set redirect in blade file
            return redirect()->route('payment.success')->with('message', 'Payment already completed');
        }

        // check if payment is success
        $gateway = $this->paymentManager->gateway($transaction->payment->payment_method);

        // verify payment
        $result = $gateway->verify($request->val_id);

        if (! $result['status']) {
            return redirect()->route('payment.failed');
        }

        try {
            // update transaction
            DB::transaction(function () use ($transaction, $result) {
                $transaction->payment->update([
                    'status' => 'paid',
                    'payment_date' => now(),
                ]);

                $transaction->update([
                    'status' => 'success',
                    'processed_at' => now(),
                    'response' => $result,
                ]);
            });

            //For this redirection make loop infinity so when it going production mode redirect to your home page
            return redirect()->route('payment.success')->with('message', 'Payment completed successfully');
        } catch (\Throwable $th) {
            return redirect()->route('payment.failed')->with('message', 'Payment failed');
        }
    }


    // handle ipn
    public function handleIpn(Request $request)
    {
        return $this->handleSuccess($request);
    }


    // handle fail
    public function handleFail(Request $request)
    {
        $transaction = Transaction::where('transaction_id', $request->tran_id)->first();

        if (!$transaction) {
            abort(404, 'Transaction not found');
        }

        $transaction->payment->update([
            'status' => 'failed',
        ]);

        $transaction->update(['status' => 'failed']);

        return redirect()->route('payment.failed')->with('message', 'Payment failed');
    }


    // handle cancel
    public function handleCancel(Request $request)
    {
        $transaction = Transaction::where('transaction_id', $request->tran_id)->first();

        if (!$transaction) {
            abort(404, 'Transaction not found');
        }

        $transaction->payment->update([
            'status' => 'cancelled',
        ]);

        $transaction->update(['status' => 'cancelled']);

        return redirect()->route('payment.cancelled')->with('message', 'Payment cancelled');
    }
}
