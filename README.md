# Payment Router

A robust, SOLID-compliant PHP package that abstracts payment gateway interactions. It handles multi-gateway routing, dynamic account destination resolution, and role-based fee calculations configured via `.env`.

## Installation
```bash
composer require e-weaver/payment-router
```

## Setup your `.env`
Define your business logic dynamically. The router automatically uses these rules!
```env
PAYMENT_ACCOUNT_DEFAULT=acct_default

# Send donations to a specific account
PAYMENT_ACCOUNT_DONATION=acct_charity_999

# Set fees based on user roles
FEE_PERCENT_GUEST=3.0
FEE_PERCENT_SUBSCRIBER=1.5

# Define who pays the fee (payer or payee)
FEE_PAYER_GUEST=payer
FEE_PAYER_SUBSCRIBER=payee
```

## Usage

```php
use Eweaver\PaymentRouter\PaymentManager;
use Eweaver\PaymentRouter\DTO\PaymentRequest;

// Initialize the router with Env-based logic
$manager = new PaymentManager(
    new EnvAccountResolver(),
    new EnvFeeCalculator(),
    new EnvFeePayerResolver()
);

// Register any gateway that implements GatewayInterface
$manager->registerGateway('stripe', new StripeGateway());
$manager->registerGateway('razorpay', new RazorpayGateway());

// Process a payment
$request = new PaymentRequest(
    amount: 100.00,
    currency: 'USD',
    userRole: 'guest',
    paymentType: 'donation',
    gatewayName: 'stripe'
);

$response = $manager->process($request);

echo $response->transactionId;
echo $response->destinationAccount; // Automatically routed to acct_charity_999!
echo $response->feeAmount; // Automatically calculated as 3.00!
```

## Pending Payments & Polling
Sometimes payments take a few seconds to process (e.g., bank redirects, UPI). You can use our built-in `PollingRenderer` to generate a beautiful "Please Wait" HTML page that automatically refreshes to check the status.

```php
use Eweaver\PaymentRouter\Templates\PollingRenderer;

if ($response->status === 'pending') {
    echo PollingRenderer::renderWaitPage($response->transactionId, '/check-status.php');
    exit;
}
```
