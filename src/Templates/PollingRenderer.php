<?php

namespace Eweaver\PaymentRouter\Templates;

class PollingRenderer
{
    /**
     * Renders a "Please wait" page that automatically polls the checkUrl.
     */
    public static function renderWaitPage(string $transactionId, string $checkUrl): string
    {
        return <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Processing Payment...</title>
    <!-- Auto-refresh every 3 seconds to the checkUrl -->
    <meta http-equiv="refresh" content="3;url={$checkUrl}?tx={$transactionId}">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; text-align: center; padding: 100px; background-color: #f9fafb; color: #374151; }
        .loader { border: 6px solid #e5e7eb; border-top: 6px solid #3b82f6; border-radius: 50%; width: 60px; height: 60px; animation: spin 1s linear infinite; margin: 30px auto; }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
        h2 { font-size: 24px; font-weight: 600; margin-bottom: 10px; }
        p { font-size: 15px; color: #6b7280; }
    </style>
</head>
<body>
    <h2>Please wait...</h2>
    <div class="loader"></div>
    <p>We are confirming your payment status with the gateway.</p>
    <p>Please do not refresh or close this window.</p>
</body>
</html>
HTML;
    }
}
