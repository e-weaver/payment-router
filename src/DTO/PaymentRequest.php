<?php

namespace Eweaver\PaymentRouter\DTO;

class PaymentRequest
{
    public float $amount;
    public string $currency;
    public ?string $userRole;
    public ?string $paymentType;
    public string $gatewayName;
    
    public function __construct(
        float $amount,
        string $currency,
        ?string $userRole = null,
        ?string $paymentType = null,
        string $gatewayName = 'default'
    ) {
        $this->amount = $amount;
        $this->currency = $currency;
        $this->userRole = $userRole;
        $this->paymentType = $paymentType;
        $this->gatewayName = $gatewayName;
    }
}
