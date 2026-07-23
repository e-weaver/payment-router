<?php

namespace Eweaver\PaymentRouter\Contracts;

use Eweaver\PaymentRouter\DTO\PaymentRequest;
use Eweaver\PaymentRouter\DTO\PaymentResponse;

interface GatewayInterface
{
    /**
     * Charge a payment and return the transaction ID.
     */
    public function charge(PaymentRequest $request): string;

    /**
     * Refund a payment.
     */
    public function refund(string $transactionId, float $amount): bool;

    /**
     * Get the status of an existing transaction.
     */
    public function getStatus(string $transactionId): string;

    /**
     * Block execution and poll the status until it resolves or times out.
     */
    public function waitForCompletion(string $transactionId, int $timeoutSeconds = 30): string;
}
