<?php

declare(strict_types=1);

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../core/Auth.php';

class CheckoutController extends Controller
{
    private function getCart(): array
    {
        return isset($_SESSION['cart']) && is_array($_SESSION['cart']) ? $_SESSION['cart'] : [];
    }

    private function saveCart(array $cart): void
    {
        $_SESSION['cart'] = $cart;
    }

    private function calculateTotal(array $cart): float
    {
        $total = 0.0;
        foreach ($cart as $item) {
            $total += (float)($item['price'] ?? 0);
        }
        return $total;
    }

    private function createOrder(array $cart, int $userId, float $total): array
    {
        $pdo = getPDO();

        $orderId = $_SESSION['checkout_order_id'] ?? null;
        if ($orderId) {
            $stmt = $pdo->prepare('SELECT * FROM orders WHERE id = :id AND user_id = :user_id AND status = "pending" LIMIT 1');
            $stmt->execute([
                ':id' => (int)$orderId,
                ':user_id' => $userId,
            ]);
            $existing = $stmt->fetch();
            if ($existing) {
                return $existing;
            }
        }

        $orderNumber = 'VA' . date('YmdHis') . random_int(1000, 9999);

        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare('INSERT INTO orders (user_id, order_number, total_amount, tax_amount, discount_amount, currency, status, payment_method) VALUES (:user_id, :order_number, :total_amount, 0, 0, :currency, "pending", "razorpay")');
            $stmt->execute([
                ':user_id' => $userId,
                ':order_number' => $orderNumber,
                ':total_amount' => $total,
                ':currency' => RAZORPAY_CURRENCY,
            ]);

            $orderId = (int)$pdo->lastInsertId();

            $itemStmt = $pdo->prepare('INSERT INTO order_items (order_id, course_id, price) VALUES (:order_id, :course_id, :price)');
            foreach ($cart as $item) {
                $itemStmt->execute([
                    ':order_id' => $orderId,
                    ':course_id' => (int)$item['id'],
                    ':price' => (float)$item['price'],
                ]);
            }

            $pdo->commit();

            $stmt = $pdo->prepare('SELECT * FROM orders WHERE id = :id LIMIT 1');
            $stmt->execute([':id' => $orderId]);
            $order = $stmt->fetch();

            $_SESSION['checkout_order_id'] = $orderId;

            return $order ?: [];
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    private function createRazorpayOrder(float $total, string $receipt): array
    {
        if (RAZORPAY_KEY_ID === '' || RAZORPAY_KEY_SECRET === '') {
            throw new RuntimeException('Razorpay keys are not configured.');
        }

        $amountPaise = (int)round($total * 100);
        if ($amountPaise <= 0) {
            throw new RuntimeException('Order amount must be greater than zero.');
        }

        $data = [
            'amount' => $amountPaise,
            'currency' => RAZORPAY_CURRENCY,
            'receipt' => $receipt,
            'payment_capture' => 1,
        ];

        $ch = curl_init('https://api.razorpay.com/v1/orders');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
        curl_setopt($ch, CURLOPT_USERPWD, RAZORPAY_KEY_ID . ':' . RAZORPAY_KEY_SECRET);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

        $response = curl_exec($ch);
        if ($response === false) {
            $error = curl_error($ch);
            curl_close($ch);
            throw new RuntimeException('Unable to create payment order: ' . $error);
        }

        $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $decoded = json_decode($response, true);
        if ($httpCode >= 400 || !is_array($decoded) || empty($decoded['id'])) {
            throw new RuntimeException('Unable to create payment order.');
        }

        return $decoded;
    }

    public function checkout(): void
    {
        if (!Auth::check()) {
            header('Location: ' . BASE_URL . '/?page=login');
            exit;
        }

        $cart = $this->getCart();
        if (empty($cart)) {
            header('Location: ' . BASE_URL . '/?page=cart');
            exit;
        }

        $user = Auth::user();
        $userId = (int)$user['id'];
        $total = $this->calculateTotal($cart);

        try {
            $order = $this->createOrder($cart, $userId, $total);
            if (empty($order)) {
                throw new RuntimeException('Unable to create order.');
            }

            $rzOrder = $this->createRazorpayOrder($total, (string)$order['order_number']);

            $pdo = getPDO();
            $meta = ['razorpay_order_id' => $rzOrder['id']];
            $stmt = $pdo->prepare('UPDATE orders SET payment_meta = :meta WHERE id = :id');
            $stmt->execute([
                ':meta' => json_encode($meta),
                ':id' => (int)$order['id'],
            ]);
        } catch (Throwable $e) {
            $this->render('user/checkout_error', [
                'message' => 'Unable to start checkout. Please contact support or try again later.',
            ]);
            return;
        }

        $this->render('user/checkout', [
            'order' => $order,
            'razorpayOrder' => $rzOrder,
            'cart' => $cart,
            'total' => $total,
            'amountPaise' => (int)$rzOrder['amount'],
            'user' => $user,
        ]);
    }

    public function callback(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/?page=home');
            exit;
        }

        if (!Auth::check()) {
            header('Location: ' . BASE_URL . '/?page=login');
            exit;
        }

        $user = Auth::user();
        $userId = (int)$user['id'];

        $orderId = (int)($_POST['order_id'] ?? 0);
        $orderNumber = trim((string)($_POST['order_number'] ?? ''));
        $razorpayPaymentId = trim((string)($_POST['razorpay_payment_id'] ?? ''));
        $razorpayOrderId = trim((string)($_POST['razorpay_order_id'] ?? ''));
        $razorpaySignature = trim((string)($_POST['razorpay_signature'] ?? ''));

        $pdo = getPDO();
        $stmt = $pdo->prepare('SELECT * FROM orders WHERE id = :id AND user_id = :user_id AND order_number = :order_number LIMIT 1');
        $stmt->execute([
            ':id' => $orderId,
            ':user_id' => $userId,
            ':order_number' => $orderNumber,
        ]);
        $order = $stmt->fetch();

        if (!$order || $order['status'] !== 'pending' || $order['payment_method'] !== 'razorpay') {
            $this->render('user/payment_result', [
                'success' => false,
                'order' => $order ?: null,
                'message' => 'Invalid or expired order.',
            ]);
            return;
        }

        $success = false;
        $message = '';

        if ($razorpayPaymentId === '' || $razorpayOrderId === '' || $razorpaySignature === '') {
            $message = 'Payment details are missing.';
        } else {
            $payload = $razorpayOrderId . '|' . $razorpayPaymentId;
            $expectedSignature = hash_hmac('sha256', $payload, RAZORPAY_KEY_SECRET);

            if (hash_equals($expectedSignature, $razorpaySignature)) {
                $success = true;
            } else {
                $message = 'Payment verification failed.';
            }
        }

        if ($success) {
            $meta = ['razorpay_order_id' => $razorpayOrderId, 'razorpay_payment_id' => $razorpayPaymentId];
            $update = $pdo->prepare('UPDATE orders SET status = "paid", payment_txn_id = :payment_txn_id, payment_meta = :payment_meta WHERE id = :id');
            $update->execute([
                ':payment_txn_id' => $razorpayPaymentId,
                ':payment_meta' => json_encode($meta),
                ':id' => (int)$order['id'],
            ]);

            unset($_SESSION['cart'], $_SESSION['checkout_order_id']);

            $message = 'Payment successful. Your courses are now available in your account.';
        } else {
            $update = $pdo->prepare('UPDATE orders SET status = "failed" WHERE id = :id');
            $update->execute([':id' => (int)$order['id']]);
        }

        $this->render('user/payment_result', [
            'success' => $success,
            'order' => $order,
            'message' => $message,
        ]);
    }
}
