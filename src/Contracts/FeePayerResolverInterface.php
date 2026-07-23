<?php

namespace Eweaver\PaymentRouter\Contracts;

use Eweaver\PaymentRouter\DTO\PaymentRequest;

interface FeePayerResolverInterface
{
    public const PAYER_BEARS_FEE = 'payer';
    public const PAYEE_BEARS_FEE = 'payee';

    /**
     * Determines who pays the fee based on the request (usually role-based).
     */
    public function resolve(PaymentRequest $request): string;
}
