<div align="center">
  <h1>💸 PHP Payment Router</h1>
  <p><strong>A robust, SOLID-compliant PHP package that abstracts payment gateway interactions.</strong></p>
  <p>Handle multi-gateway routing, dynamic account destination resolution, and role-based fee calculations effortlessly using `.env` configurations.</p>
</div>

---

## 🌟 Why use Payment Router?

When managing payments across platforms, developers often face complex `if/else` hell determining **who** pays the fee, **which** bank account the money routes to, and **which** gateway to use. 

This package solves that problem. By adhering to strict **SOLID principles**, it allows you to dynamically configure business logic from your `.env` file without touching a single line of core code.

### Features
- **Multi-Gateway Support:** Out-of-the-box support for `Stripe`, `PayPal`, `Razorpay`, and `PayU` (easily extensible!).
- **Smart Account Routing:** Automatically route funds to specific bank accounts based on the user's role or the type of payment.
- **Dynamic Fee Calculation:** Decide exactly what percentage fee applies to what user role.
- **Fee Bearer Resolution:** Configure whether the *Payer* or the *Payee* absorbs the transaction fee.
- **Anonymous Payments:** Full support for guest/anonymous checkouts with safe fallbacks.
- **HTML Polling:** Built-in templates for "Please Wait" loading screens for asynchronous payments.

---

## 📦 Installation

```bash
composer require e-weaver/payment-router
```

---

## ⚙️ Configuration (`.env`)

Define your business logic dynamically. The router automatically reads these rules!

```env
# Default Fallback Account
PAYMENT_ACCOUNT_DEFAULT=acct_default_pool

# Route specific types of payments
PAYMENT_ACCOUNT_SUBSCRIPTION=acct_subs_888
PAYMENT_ACCOUNT_DONATION=acct_charity_999

# Highly specific: Type + Role
PAYMENT_ACCOUNT_SUBSCRIPTION_ADMIN=acct_internal_000

# Fee percentages by User Role
FEE_PERCENT_ADMIN=0
FEE_PERCENT_SUBSCRIBER=1.5
FEE_PERCENT_GUEST=3.0

# Who bears the fee? (payer or payee)
FEE_PAYER_ADMIN=payee
FEE_PAYER_SUBSCRIBER=payee
FEE_PAYER_GUEST=payer
```

---

## 🚀 Quick Start Usage

```php
use Eweaver\PaymentRouter\PaymentManager;
use Eweaver\PaymentRouter\DTO\PaymentRequest;
use Eweaver\PaymentRouter\Routing\EnvAccountResolver;
use Eweaver\PaymentRouter\Routing\EnvFeeCalculator;
use Eweaver\PaymentRouter\Routing\EnvFeePayerResolver;
use Eweaver\PaymentRouter\Gateways\StripeGateway;

// 1. Initialize the router with Env-based logic
$manager = new PaymentManager(
    new EnvAccountResolver(),
    new EnvFeeCalculator(),
    new EnvFeePayerResolver()
);

// 2. Register any gateway that implements GatewayInterface
$manager->registerGateway('stripe', new StripeGateway());

// 3. Process a payment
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
echo $response->feeAmount;          // Automatically calculated as 3.00!
```

---

## ⏳ Pending Payments & Polling

Sometimes payments take a few seconds to process (e.g., bank redirects, UPI). You can use our built-in `PollingRenderer` to generate a beautiful "Please Wait" HTML page that automatically refreshes to check the status.

```php
use Eweaver\PaymentRouter\Templates\PollingRenderer;

if ($response->status === 'pending') {
    // Outputs a spinning loader page that auto-refreshes every 3 seconds
    echo PollingRenderer::renderWaitPage($response->transactionId, '/check-status.php');
    exit;
}
```

---

## 🛠️ Extending the Package (Custom Logic)

While we provide `.env` based resolvers out of the box (`EnvAccountResolver`, `EnvFeeCalculator`, etc.), this package is built on strict **SOLID principles**. 

You are not locked into `.env`! If you need to route payments based on database lookups, geographical locations, or complex user attributes, simply implement the contract and inject your own class:

```php
use Eweaver\PaymentRouter\Contracts\FeeCalculatorInterface;
use Eweaver\PaymentRouter\DTO\PaymentRequest;

class DatabaseLocationFeeCalculator implements FeeCalculatorInterface
{
    public function calculateFee(PaymentRequest $request): float
    {
        // Example: Fetch fees from a database based on the user's location
        $userLocation = DB::query("SELECT country FROM users WHERE role = ?", [$request->userRole]);
        
        if ($userLocation === 'IN') {
            return $request->amount * 0.02; // 2% for India
        }
        
        return $request->amount * 0.05; // 5% International
    }
}

// Inject YOUR custom logic instead of the Env classes!
$manager = new PaymentManager(
    new EnvAccountResolver(),
    new DatabaseLocationFeeCalculator(), // <-- Injected Custom Logic
    new EnvFeePayerResolver()
);
```

---

## 🔌 Adding a Custom Gateway

We've provided 4 examples (`StripeGateway`, `PayPalGateway`, `RazorpayGateway`, `PayUGateway`), but integrating **any** new payment provider is incredibly easy. 

Just create a class that implements `GatewayInterface` and map the provider's API to the 4 required methods.

```php
use Eweaver\PaymentRouter\Contracts\GatewayInterface;
use Eweaver\PaymentRouter\DTO\PaymentRequest;

class CryptoGateway implements GatewayInterface
{
    public function charge(PaymentRequest $request): string
    {
        // 1. Send API request to your crypto provider...
        // 2. Return the transaction ID
        return 'crypto_tx_987654321';
    }

    public function refund(string $transactionId, float $amount): bool
    {
        // Hit refund endpoint
        return true; 
    }

    public function getStatus(string $transactionId): string
    {
        // Fetch status from API
        return 'success'; 
    }

    public function waitForCompletion(string $transactionId, int $timeoutSeconds = 30): string
    {
        // Implementation for webhook polling or sleeping
        return 'success';
    }
}

// Register it with the manager!
$manager->registerGateway('crypto', new CryptoGateway());

// Now you can use 'crypto' as your gatewayName in any PaymentRequest!
```
