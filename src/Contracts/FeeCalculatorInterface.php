<?php

namespace Eweaver\PaymentRouter\Contracts;

use Eweaver\PaymentRouter\DTO\PaymentRequest;

interface FeeCalculatorInterface
{
    /**
     * Calculate the fee amount for a given request.
     */
    public function calculateFee(PaymentRequest $request): float;
}
