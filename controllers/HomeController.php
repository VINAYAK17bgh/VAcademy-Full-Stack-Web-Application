<?php

declare(strict_types=1);

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../config/database.php';

class HomeController extends Controller
{
    public function index(): void
    {
        $courses = [];

        try {
            $pdo = getPDO();
            $stmt = $pdo->query('SELECT id, title, description, price, status FROM courses WHERE status = "active" ORDER BY id DESC LIMIT 8');
            $courses = $stmt->fetchAll() ?: [];
        } catch (Throwable $e) {
            $courses = [];
        }

        $this->render('user/home', ['courses' => $courses]);
    }
}
