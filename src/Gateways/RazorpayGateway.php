<?php

namespace Eweaver\PaymentRouter\Gateways;

use Eweaver\PaymentRouter\Contracts\GatewayInterface;
use Eweaver\PaymentRouter\DTO\PaymentRequest;
use Eweaver\PaymentRouter\DTO\PaymentResponse;

class RazorpayGateway implements GatewayInterface
{
    public function charge(PaymentRequest $request): string
    {
        return 'pay_rzp_' . uniqid();
    }

    public function refund(string $transactionId, float $amount): bool
    {
        return true;
    }

    public function getStatus(string $transactionId): string
    {
        return 'success';
    }

    public function waitForCompletion(string $transactionId, int $timeoutSeconds = 30): string
    {
        sleep(2);
        return 'success';
    }
}
