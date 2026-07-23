<?php

namespace Eweaver\PaymentRouter\Routing;

use Eweaver\PaymentRouter\Contracts\FeeCalculatorInterface;
use Eweaver\PaymentRouter\DTO\PaymentRequest;

class EnvFeeCalculator implements FeeCalculatorInterface
{
    public function calculateFee(PaymentRequest $request): float
    {
        if (!$request->userRole) {
            return 0; // No fee if no role is defined
        }

        $key = 'FEE_PERCENT_' . strtoupper($request->userRole);
        $percent = $_ENV[$key] ?? 0;
        
        return $request->amount * ($percent / 100);
    }
}
