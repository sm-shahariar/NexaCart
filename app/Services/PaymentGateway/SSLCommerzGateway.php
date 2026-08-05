<?php

namespace App\Services\PaymentGateway;

use App\DTO\PaymentData;
use App\Services\PaymentGateway\PaymentGatewayInterface;
use Illuminate\Support\Facades\Http;

class SSLCommerzGateway implements PaymentGatewayInterface
{

    public function __construct() {}

    public function pay(PaymentData $paymentData, string $transactionId): array
    {

        try {
            $url = config('payment.sslcommerz.sandbox')
                ? 'https://sandbox.sslcommerz.com/gwprocess/v4/api.php'
                : 'https://securepay.sslcommerz.com/gwprocess/v4/api.php';

            $response = Http::retry(3, 500)->asForm()->post($url, [
                'store_id' => config('payment.sslcommerz.store_id'),
                'store_passwd' => config('payment.sslcommerz.store_password'),
                'total_amount' => $paymentData->amount,
                'currency' => $paymentData->currency,
                'tran_id' => $transactionId,
                'success_url' => $paymentData->successUrl,
                'fail_url' => $paymentData->failUrl,
                'cancel_url' => $paymentData->cancelUrl,
                'ipn_url' => $paymentData->ipnUrl,
                'cus_name' => $paymentData->customerName,
                'cus_email' => $paymentData->customerEmail,
                'cus_phone' => $paymentData->customerPhone,
            ]);

            if (!$response->successful()) {
                return [
                    'status' => false,
                    'message' => $response->json('failedreason')
                        ?? 'SSLCommerz Error'
                ];
            }

            $result = $response->json();

            if (empty($result['GatewayPageURL'])) {
                return [
                    'status' => false,
                    'message' => 'GatewayPageURL is empty',
                ];
            }

            return [
                'status' => true,
                'message' => 'Payment initiated successfully',
                'gateway' => 'sslcommerz',
                'redirect_url' => $result['GatewayPageURL'],
                'transaction_id' => $transactionId,
                'response' => $result,
            ];
        } catch (\Throwable $th) {
            return [
                'status' => false,
                'message' => $th->getMessage(),
            ];
        }
    }

    public function verify(string $validationId): array
    {
        try {
            $url = config('payment.sslcommerz.sandbox')
                ? 'https://sandbox.sslcommerz.com/validator/api/validationserverAPI.php'
                : 'https://securepay.sslcommerz.com/validator/api/validationserverAPI.php';

            $response = Http::get($url, [
                'val_id' => $validationId,
                'store_id' => config('payment.sslcommerz.store_id'),
                'store_passwd' => config('payment.sslcommerz.store_password'),
                'v' => '1',
                'format' => 'json',
            ]);

            if (! $response->successful()) {
                return [
                    'status' => false,
                    'message' => 'Unable to verify payment',
                ];
            }

            $result = $response->json();

            if ($result['status'] ?? '' !== 'VALID') {
                return [
                    'status' => false,
                    'message' => 'Payment not verified',
                    'data' => $result,
                ];
            }

            return [
                'status' => true,
                'message' => 'Payment verified',
                'validation_id' => $result['val_id'] ?? '',
                'amount' => $result['amount'] ?? 0,
                'currency' => $result['currency'] ?? '',
                'gateway_status' => $result['status'],
                'response' => $result,
            ];
        } catch (\Throwable $th) {
            return [
                'status' => false,
                'message' => $th->getMessage(),
            ];
        }
    }

    public function refund(string $transactionId, float $amount, string $reason): array
    {
        try {
            $url = config('payment.sslcommerz.sandbox')
                ? 'https://sandbox.sslcommerz.com/validator/api/merchantTransIDvalidationAPI.php'
                : 'https://securepay.sslcommerz.com/validator/api/merchantTransIDvalidationAPI.php';

            $response = Http::asForm()->post($url, [
                'store_id' => config('payment.sslcommerz.store_id'),
                'store_passwd' => config('payment.sslcommerz.store_password'),
                'tran_id' => $transactionId,
                'refund_amount' => $amount,
                'refund_remarks' => $reason,
            ]);

            if (! $response->successful()) {
                return [
                    'status' => false,
                    'message' => 'Refund failed',
                ];
            }

            $result = $response->json();

            if ($result['status'] ?? '' !== 'SUCCESS') {
                return [
                    'status' => false,
                    'message' => "Refund failed",
                    'response' => $result
                ];
            }

            return [
                'status' => true,
                'message' => 'Refund successful',
                'refund_reference' => $result['refund_ref_id'] ?? '',
                'response' => $result
            ];
        } catch (\Throwable $th) {
            return [
                'status' => false,
                'message' => $th->getMessage(),
            ];
        }
    }
}
