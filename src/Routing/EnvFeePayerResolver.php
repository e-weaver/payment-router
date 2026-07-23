<?php

namespace Eweaver\PaymentRouter\Routing;

use Eweaver\PaymentRouter\Contracts\FeePayerResolverInterface;
use Eweaver\PaymentRouter\DTO\PaymentRequest;

class EnvFeePayerResolver implements FeePayerResolverInterface
{
    public function resolve(PaymentRequest $request): string
    {
        if (!$request->userRole) {
            return self::PAYER_BEARS_FEE;
        }

        $key = 'FEE_PAYER_' . strtoupper($request->userRole);
        $payer = $_ENV[$key] ?? self::PAYER_BEARS_FEE;

        return strtolower($payer) === 'payee' ? self::PAYEE_BEARS_FEE : self::PAYER_BEARS_FEE;
    }
}
