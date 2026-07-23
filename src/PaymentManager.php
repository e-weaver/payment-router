<?php

namespace Eweaver\PaymentRouter;

use Eweaver\PaymentRouter\Contracts\AccountResolverInterface;
use Eweaver\PaymentRouter\Contracts\FeeCalculatorInterface;
use Eweaver\PaymentRouter\Contracts\FeePayerResolverInterface;
use Eweaver\PaymentRouter\Contracts\GatewayInterface;
use Eweaver\PaymentRouter\DTO\PaymentRequest;
use Eweaver\PaymentRouter\DTO\PaymentResponse;
use InvalidArgumentException;

class PaymentManager
{
    private array $gateways = [];
    private AccountResolverInterface $accountResolver;
    private FeeCalculatorInterface $feeCalculator;
    private FeePayerResolverInterface $feePayerResolver;

    public function __construct(
        AccountResolverInterface $accountResolver,
        FeeCalculatorInterface $feeCalculator,
        FeePayerResolverInterface $feePayerResolver
    ) {
        $this->accountResolver = $accountResolver;
        $this->feeCalculator = $feeCalculator;
        $this->feePayerResolver = $feePayerResolver;
    }

    public function registerGateway(string $name, GatewayInterface $gateway): void
    {
        $this->gateways[$name] = $gateway;
    }

    public function process(PaymentRequest $request): PaymentResponse
    {
        if (!isset($this->gateways[$request->gatewayName])) {
            throw new InvalidArgumentException("Gateway '{$request->gatewayName}' not registered.");
        }

        $gateway = $this->gateways[$request->gatewayName];

        $feeAmount = $this->feeCalculator->calculateFee($request);
        $feePayer = $this->feePayerResolver->resolve($request);
        $destinationAccount = $this->accountResolver->resolve($request);

        $transactionId = $gateway->charge($request);
        $status = $gateway->getStatus($transactionId);

        $netAmount = $request->amount;
        if ($feePayer === FeePayerResolverInterface::PAYEE_BEARS_FEE) {
            $netAmount -= $feeAmount;
        }

        return new PaymentResponse(
            $transactionId,
            $status,
            $netAmount,
            $feeAmount,
            $feePayer,
            $destinationAccount
        );
    }
}
