<?php
namespace App\Controllers;

use App\Services\PaymentService;

final class PaymentController {
    private PaymentService $paymentService;

    public function __construct() {
        $this->paymentService = new PaymentService();
    }

    public function webhook(): void {
        header('Content-Type: application/json; charset=utf-8');

        $raw = file_get_contents('php://input');
        $payload = json_decode($raw, true);

        if (!is_array($payload)) {
            http_response_code(200);
            echo json_encode(['check' => false, 'message' => 'Empty payload']);
            exit;
        }

        $result = $this->paymentService->handlePayOSWebhook($payload);

        http_response_code(200); 
        echo json_encode($result, JSON_UNESCAPED_UNICODE);
        exit;
    }

    public function webhookPing(): void {
    header('Content-Type: application/json; charset=utf-8');

    echo json_encode([
        'check' => true,
        'message' => 'Webhook endpoint is reachable',
    ], JSON_UNESCAPED_UNICODE);
    exit;
}
}