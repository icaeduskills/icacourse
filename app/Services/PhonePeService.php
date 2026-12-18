<?php

namespace App\Services;

use PhonePe\payments\v2\standardCheckout\StandardCheckoutClient;
use PhonePe\payments\v2\models\request\builders\StandardCheckoutPayRequestBuilder;
use PhonePe\Env;
use Illuminate\Support\Facades\Log;

class PhonePeService
{
    protected $client = null;
    protected string $clientId;
    protected string $clientSecret;
    protected string $clientVersion;

    public function __construct()
    {
        $this->clientId = get_theme_setting('phonepe_client_id');
        $this->clientSecret = (string) get_theme_setting('phonepe_client_secret');
        $this->clientVersion = '1';
        $env = Env::PRODUCTION;
        try {
            $this->client = StandardCheckoutClient::getInstance(
                $this->clientId,
                $this->clientVersion,
                $this->clientSecret,
                $env
            );
        } catch (\Throwable $e) {
            Log::error('PhonePe SDK Client Initialization Error: ' . $e->getMessage());
        }
    }

    public function createPayment($order)
    {
        $amount = $order->amount*100; // Amount in paisa (e.g., 1000 = ₹10.00)
        $redirectUrl = route('payment-success', ['merchantOrderId' => $order->order_id]); 
        $message = "Your order details";
        try {
            $payRequest = StandardCheckoutPayRequestBuilder::builder()
                ->merchantOrderId($order->order_id)
                ->amount($amount)
                ->redirectUrl($redirectUrl)
                ->message($message)
                ->udf1('udf1')
                ->udf2('udf2')
                ->udf3('udf3')
                ->udf4('udf4')
                ->udf5('udf5')
                ->build();
            $payResponse = $this->client->pay($payRequest);
            if (!$payResponse->getState() === "PENDING") {
                return redirect()->route('payment-failed');
            }
            
            //return redirect()->to($payResponse->getRedirectUrl());
            return $payResponse->getRedirectUrl();
        } catch (\PhonePe\common\exceptions\PhonePeException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Check Order Status using PhonePe SDK
     */
    public function checkStatus($merchantOrderId)
    {
        try {
            if (!$this->client) {
                return false;
            }
            $statusResponse = $this->client->getOrderStatus($merchantOrderId);
            $paymentMode = null;
            $paymentDetails = $statusResponse->getPaymentDetails();
           
            if(empty($paymentDetails)){
                return false;
            }
            $firstDetail = is_array($paymentDetails) ? reset($paymentDetails) : $paymentDetails;
            if (is_object($firstDetail)) {
                if (method_exists($firstDetail, 'getPaymentMode') && $firstDetail->getPaymentMode()) {
                    $paymentMode = $firstDetail->getPaymentMode();
                } elseif (isset($firstDetail->paymentMode)) {
                    $paymentMode = $firstDetail->paymentMode;
                } elseif (method_exists($firstDetail, 'getInstrument') && $firstDetail->getInstrument()) {
                    $instrument = $firstDetail->getInstrument();
                    if (is_object($instrument) && method_exists($instrument, 'getType')) {
                        $paymentMode = $instrument->getType();
                    }
                }
            } elseif (is_array($firstDetail)) {
                $paymentMode = $firstDetail['paymentMode'] ?? $firstDetail['payment_mode'] ?? null;
            }
            return [
                'state' => ($statusResponse->getState() === 'COMPLETED') ? 'success' : 'failed',
                'payment_id' => $firstDetail->transactionId,
                'amount' => $statusResponse->getAmount(),
                'payment_mode' => $paymentMode,
                'payment_details' => $paymentDetails,
                'response' => $statusResponse,
            ];
        } catch (\Throwable $e) {
                
        }
    }
}