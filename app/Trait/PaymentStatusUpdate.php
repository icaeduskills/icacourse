<?php

namespace App\Trait;

use App\Services\PhonePeService;

trait PaymentStatusUpdate
{
    public function responseFromCcavenue($postContent){
        $workingKey = get_theme_setting('ccavenue_working_key');
        $rcvdString = decryption($postContent["encResp"], $workingKey);
        $order_status = "";
        $decryptValues = explode('&', $rcvdString);
        $dataSize = sizeof($decryptValues);
        $responseData = array();
        for ($i = 0; $i < $dataSize; $i++) {
            $payment = explode('=', $decryptValues[$i]);
            $responseData[$payment[0]] = $payment[1];
            if ($i == 3)
                $order_status = $payment[1];
        }
        return $orderData = [
            'order_id' => $responseData['order_id'],
            'payment_gateway' => 'ccavenue',
            'payment_id' => $responseData['tracking_id'],
            'payment_mode' => $responseData['payment_mode'],
            'status' => strtolower($responseData['order_status']),
            'gateway_response' => json_encode($responseData)
        ];
    }

    public function responseFromPhonepe($postContent){
        if(!$postContent['merchantOrderId']){
            return Http::post(route('payment-failed'), ['status' => 'failure']);
        }
        $phonePe = new PhonePeService();
        $responseData = $phonePe->checkStatus($postContent['merchantOrderId']);

        return $orderData = [
            'order_id' => $postContent['merchantOrderId'],
            'payment_gateway' => 'phonepe',
            'payment_id' => $responseData['payment_id'],
            'payment_mode' => $responseData['payment_mode'],
            'status' => strtolower($responseData['state']),
            'gateway_response' => json_encode($responseData['response'])
        ];
    }
}
