<?php

namespace Eweaver\PaymentRouter\Gateways;

use Eweaver\PaymentRouter\Contracts\GatewayInterface;
use Eweaver\PaymentRouter\DTO\PaymentRequest;
use Eweaver\PaymentRouter\DTO\PaymentResponse;

class StripeGateway implements GatewayInterface
{
    public function charge(PaymentRequest $request): string
    {
        return 'ch_stripe_' . uniqid();
    }

    public function refund(string $transactionId, float $amount): bool
    {
        return true; // Mock success
    }

    public function getStatus(string $transactionId): string
    {
        return 'success'; // Mock status
    }

    public function waitForCompletion(string $transactionId, int $timeoutSeconds = 30): string
    {
        // Polling mock
        sleep(2);
        return 'success';
    }
}
