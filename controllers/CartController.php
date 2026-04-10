<?php

declare(strict_types=1);

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../config/database.php';

class CartController extends Controller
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

    public function index(): void
    {
        $cart = $this->getCart();
        $total = $this->calculateTotal($cart);
        $this->render('user/cart', [
            'cart' => $cart,
            'total' => $total,
            'message' => '',
        ]);
    }

    public function add(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/?page=courses');
            exit;
        }

        $courseId = (int)($_POST['course_id'] ?? 0);
        if ($courseId <= 0) {
            header('Location: ' . BASE_URL . '/?page=courses');
            exit;
        }

        $pdo = getPDO();
        try {
            $stmt = $pdo->prepare('SELECT id, title, price FROM courses WHERE id = :id AND status = "active" LIMIT 1');
            $stmt->execute([':id' => $courseId]);
            $course = $stmt->fetch();
        } catch (Throwable $e) {
            $course = false;
        }

        $cart = $this->getCart();
        $message = '';

        if (!$course) {
            $message = 'Course not found.';
        } else {
            $key = (string)$course['id'];
            if (!isset($cart[$key])) {
                $cart[$key] = [
                    'id' => (int)$course['id'],
                    'title' => (string)$course['title'],
                    'price' => (float)$course['price'],
                ];
                $message = 'Course added to cart.';
            } else {
                $message = 'Course is already in your cart.';
            }
            $this->saveCart($cart);
        }

        $total = $this->calculateTotal($cart);
        $this->render('user/cart', [
            'cart' => $cart,
            'total' => $total,
            'message' => $message,
        ]);
    }

    public function remove(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/?page=cart');
            exit;
        }

        $courseId = (int)($_POST['course_id'] ?? 0);
        $cart = $this->getCart();

        $key = (string)$courseId;
        if (isset($cart[$key])) {
            unset($cart[$key]);
        }

        $this->saveCart($cart);
        $total = $this->calculateTotal($cart);

        $this->render('user/cart', [
            'cart' => $cart,
            'total' => $total,
            'message' => 'Item removed from cart.',
        ]);
    }
}
