<?php
namespace App\Services;

use App\Core\BaseService;
use App\Models\Order;
use PayOS\PayOS;

final class PaymentService extends BaseService {
    private Order $orderModel;
    private PayOS $payOS;

    public function __construct() {
        parent::__construct();
        $this->orderModel = new Order($this->pdo);

        $clientId = $_ENV['PAYOS_CLIENT_ID'] ?? '';
        $apiKey = $_ENV['PAYOS_API_KEY'] ?? '';
        $checkSummary = $_ENV['PAYOS_CHECKSUM_KEY'] ?? '';
        $this->payOS = new PayOS($clientId, $apiKey, $checkSummary);
    }

    public function handlePayOSWebhook(array $payload): array {
        try {
            $verified = $this->payOS->webhooks->verify($payload);
        } catch (\Throwable $e) {
            $this->logException($e);

            return [
                'check' => false,
                'message' => 'Invalid webhook signature',
            ];
        }

        $orderCode = '';
        $amount = 0;
        $code = '';

        if (is_array($verified)) {
            $orderCode = (string)($verified['orderCode'] ?? '');
            $amount = (int)($verified['amount'] ?? 0);
            $code = (string)($verified['code'] ?? '');
        } elseif (is_object($verified)) {
            $orderCode = (string)($verified->orderCode ?? '');
            $amount = (int)($verified->amount ?? 0);
            $code = (string)($verified->code ?? '');
        }

        if ($orderCode === '') {
            return [
                'check' => false,
                'message' => 'Missing order code',
            ];
        }

        if ($code !== '00') {
            return [
                'check' => true,
                'message' => 'Webhook received, payment not completed',
            ];
        }

        $flowerOrderCode = 'OD' . preg_replace('/\D+/', '', $orderCode);

        return $this->markOrderPaidByCode($flowerOrderCode, $amount);
    }

    public function markOrderPaidByCode(string $orderCode, int $amount): array {
         file_put_contents(
        __DIR__ . '/../../storage/logs/app.log',
        date('Y-m-d H:i:s') . " START orderCode={$orderCode}, amount={$amount}\n",
        FILE_APPEND
    );
        $order = $this->orderModel->findByOrderCode($orderCode);

        if (!$order) {
            return [
                'check' => false,
                'message' => 'Order not found',
            ];
        }

        if ((string)($order['payment_status'] ?? '') === 'paid') {
            return [
                'check' => true,
                'message' => 'Order already paid',
            ];
        }

        $orderTotal = (int)($order['total_amount'] ?? 0);

        if ($orderTotal !== $amount) {
            return [
                'check' => false,
                'message' => 'Amount mismatch',
            ];
        }

        $updated = $this->orderModel->updatePaymentStatusByOrderCode($orderCode, 'paid');

        if (!$updated) {
            return [
                'check' => false,
                'message' => 'Cannot update payment status',
            ];
        }

        return [
            'check' => true,
            'message' => 'Payment confirmed',
        ];
    }

    public function getGatewayOrderCode(string $orderCode): int {
        return (int)preg_replace('/\D+/', '', $orderCode);
    }

    public function createPaymentLink(array $order): string {
        try {
            $gatewayOrderCode = $this->getGatewayOrderCode((string)$order['order_code']);

            $rawDescription = 'TT ' . (string)($order['order_code'] ?? '');
            $description = mb_substr($rawDescription, 0, 25);
            
            $paymentData = [
                'orderCode'   => $gatewayOrderCode,
                'amount'      => (int)($order['total_amount'] ?? 0),
                'description' => $description,
                'returnUrl'   => 'http://flower-store.com/order/my-orders',
                'cancelUrl'   => 'http://flower-store.com/order/my-orders',
            ];

            $result = $this->payOS->paymentRequests->create($paymentData, ['asArray' => true]);

            return (string)($result['checkoutUrl'] ?? '');
        } catch (\Throwable $e) {
            return '';
        }
    }
}