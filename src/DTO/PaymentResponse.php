<?php

namespace Eweaver\PaymentRouter\DTO;

class PaymentResponse
{
    public string $transactionId;
    public string $status;
    public float $netAmount;
    public float $feeAmount;
    public string $feePayer;
    public string $destinationAccount;
    
    public function __construct(
        string $transactionId,
        string $status,
        float $netAmount,
        float $feeAmount,
        string $feePayer,
        string $destinationAccount
    ) {
        $this->transactionId = $transactionId;
        $this->status = $status;
        $this->netAmount = $netAmount;
        $this->feeAmount = $feeAmount;
        $this->feePayer = $feePayer;
        $this->destinationAccount = $destinationAccount;
    }

    public function isSuccessful(): bool
    {
        return $this->status === 'success';
    }
}
