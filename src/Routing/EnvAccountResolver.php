<?php

namespace Eweaver\PaymentRouter\Routing;

use Eweaver\PaymentRouter\Contracts\AccountResolverInterface;
use Eweaver\PaymentRouter\DTO\PaymentRequest;

class EnvAccountResolver implements AccountResolverInterface
{
    public function resolve(PaymentRequest $request): string
    {
        if ($request->paymentType && $request->userRole) {
            $specificKey = 'PAYMENT_ACCOUNT_' . strtoupper($request->paymentType) . '_' . strtoupper($request->userRole);
            if (isset($_ENV[$specificKey])) {
                return $_ENV[$specificKey];
            }
        }

        if ($request->paymentType) {
            $typeKey = 'PAYMENT_ACCOUNT_' . strtoupper($request->paymentType);
            if (isset($_ENV[$typeKey])) {
                return $_ENV[$typeKey];
            }
        }

        return $_ENV['PAYMENT_ACCOUNT_DEFAULT'] ?? 'default_account';
    }
}
