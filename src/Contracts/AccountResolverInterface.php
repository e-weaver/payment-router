<?php

namespace Eweaver\PaymentRouter\Contracts;

use Eweaver\PaymentRouter\DTO\PaymentRequest;

interface AccountResolverInterface
{
    /**
     * Determine the destination account ID for the payment based on the request.
     */
    public function resolve(PaymentRequest $request): string;
}
