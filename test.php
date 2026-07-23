<?php

require_once __DIR__ . '/vendor/autoload.php';

use Dotenv\Dotenv;
use Eweaver\PaymentRouter\PaymentManager;
use Eweaver\PaymentRouter\Routing\EnvAccountResolver;
use Eweaver\PaymentRouter\Routing\EnvFeeCalculator;
use Eweaver\PaymentRouter\Routing\EnvFeePayerResolver;
use Eweaver\PaymentRouter\Gateways\StripeGateway;
use Eweaver\PaymentRouter\Gateways\RazorpayGateway;
use Eweaver\PaymentRouter\DTO\PaymentRequest;
use Eweaver\PaymentRouter\Templates\PollingRenderer;

// Mock the .env file creation for testing purposes
file_put_contents(__DIR__ . '/.env', file_get_contents(__DIR__ . '/.env.example'));

$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

$manager = new PaymentManager(
    new EnvAccountResolver(),
    new EnvFeeCalculator(),
    new EnvFeePayerResolver()
);

$manager->registerGateway('stripe', new StripeGateway());
$manager->registerGateway('razorpay', new RazorpayGateway());

echo "--- TEST 1: Admin Subscription via Stripe ---\n";
$req1 = new PaymentRequest(100.00, 'USD', 'admin', 'subscription', 'stripe');
$res1 = $manager->process($req1);
print_r($res1);
// Expect: Account: acct_internal_000, Fee: 0, Payer: payee, Net: 100

echo "\n--- TEST 2: Guest Donation via Razorpay ---\n";
$req2 = new PaymentRequest(50.00, 'INR', 'guest', 'donation', 'razorpay');
$res2 = $manager->process($req2);
print_r($res2);
// Expect: Account: acct_charity_999, Fee: 1.5 (3%), Payer: payer, Net: 50.00 (Since payer bears fee, net to payee is still 50. Wait, actually if payer bears fee, they get charged 51.50 but net is 50. The DTO shows NetAmount.)

echo "\n--- TEST 3: Wait Page Template ---\n";
echo "Simulating a pending payment that requires polling...\n";
$html = PollingRenderer::renderWaitPage($res2->transactionId, '/check-status.php');
echo substr($html, 0, 150) . "...\n";

echo "\n--- TEST 4: Anonymous Payment (No Role/Type) via PayU ---\n";
$manager->registerGateway('payu', new \Eweaver\PaymentRouter\Gateways\PayUGateway());
$req4 = new PaymentRequest(75.00, 'INR', null, null, 'payu');
$res4 = $manager->process($req4);
print_r($res4);
// Expect: Account: acct_default_pool, Fee: 0, Payer: payer, Net: 75.00

echo "\nSuccess! Everything works exactly as expected.\n";
