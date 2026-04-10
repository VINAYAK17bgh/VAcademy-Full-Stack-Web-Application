<?php

declare(strict_types=1);

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../core/Auth.php';

class UserController extends Controller
{
    private function requireAuth(): array
    {
        if (!Auth::check()) {
            header('Location: ' . BASE_URL . '/?page=login');
            exit;
        }

        $user = Auth::user();
        if (!is_array($user)) {
            header('Location: ' . BASE_URL . '/?page=login');
            exit;
        }

        return $user;
    }

    public function dashboard(): void
    {
        $user = $this->requireAuth();
        $userId = (int)$user['id'];

        $stats = [
            'totalOrders' => 0,
            'totalCourses' => 0,
            'totalSpent' => 0.0,
            'lastOrderAt' => null,
        ];
        $courses = [];

        try {
            $pdo = getPDO();

            $summaryStmt = $pdo->prepare('SELECT COUNT(*) AS total_orders, COALESCE(SUM(total_amount), 0) AS total_spent, MAX(created_at) AS last_order_at FROM orders WHERE user_id = :user_id AND status = "paid"');
            $summaryStmt->execute([':user_id' => $userId]);
            $summary = $summaryStmt->fetch() ?: [];

            $stats['totalOrders'] = (int)($summary['total_orders'] ?? 0);
            $stats['totalSpent'] = (float)($summary['total_spent'] ?? 0);
            $stats['lastOrderAt'] = $summary['last_order_at'] ?? null;

            $courseCountStmt = $pdo->prepare('SELECT COUNT(DISTINCT oi.course_id) AS total_courses FROM order_items oi INNER JOIN orders o ON o.id = oi.order_id WHERE o.user_id = :user_id AND o.status = "paid"');
            $courseCountStmt->execute([':user_id' => $userId]);
            $courseCount = $courseCountStmt->fetch() ?: [];
            $stats['totalCourses'] = (int)($courseCount['total_courses'] ?? 0);

            $coursesStmt = $pdo->prepare('SELECT c.id, c.title, c.description, c.price, MAX(o.created_at) AS purchased_at FROM orders o INNER JOIN order_items oi ON oi.order_id = o.id INNER JOIN courses c ON c.id = oi.course_id WHERE o.user_id = :user_id AND o.status = "paid" GROUP BY c.id, c.title, c.description, c.price ORDER BY purchased_at DESC LIMIT 12');
            $coursesStmt->execute([':user_id' => $userId]);
            $courses = $coursesStmt->fetchAll() ?: [];
        } catch (Throwable $e) {
            $stats = $stats;
            $courses = [];
        }

        $this->render('user/dashboard', [
            'user' => $user,
            'stats' => $stats,
            'courses' => $courses,
        ]);
    }

    public function myCourse(): void
    {
        $user = $this->requireAuth();
        $userId = (int)$user['id'];
        $courseId = (int)($_GET['id'] ?? 0);

        if ($courseId <= 0) {
            http_response_code(404);
            echo 'Course not found.';
            return;
        }

        $pdo = getPDO();

        try {
            $courseStmt = $pdo->prepare('SELECT c.*, MAX(o.created_at) AS purchased_at FROM orders o INNER JOIN order_items oi ON oi.order_id = o.id INNER JOIN courses c ON c.id = oi.course_id WHERE o.user_id = :user_id AND o.status = "paid" AND c.id = :course_id GROUP BY c.id LIMIT 1');
            $courseStmt->execute([
                ':user_id' => $userId,
                ':course_id' => $courseId,
            ]);
            $course = $courseStmt->fetch();

            if (!$course) {
                http_response_code(403);
                echo 'You do not have access to this course.';
                return;
            }

            $filesStmt = $pdo->prepare('SELECT id, file_path, file_type, is_downloadable, access_expires_at, created_at FROM course_files WHERE course_id = :course_id ORDER BY id ASC');
            $filesStmt->execute([':course_id' => $courseId]);
            $files = $filesStmt->fetchAll() ?: [];
        } catch (Throwable $e) {
            http_response_code(500);
            echo 'Unable to load course content right now.';
            return;
        }

        $this->render('user/my_course', [
            'user' => $user,
            'course' => $course,
            'files' => $files,
        ]);
    }

    public function downloadFile(): void
    {
        $user = $this->requireAuth();
        $userId = (int)$user['id'];
        $fileId = (int)($_GET['id'] ?? 0);

        if ($fileId <= 0) {
            http_response_code(404);
            echo 'File not found.';
            return;
        }

        $pdo = getPDO();

        try {
            $fileStmt = $pdo->prepare('SELECT cf.*, c.title AS course_title FROM course_files cf INNER JOIN courses c ON c.id = cf.course_id WHERE cf.id = :id LIMIT 1');
            $fileStmt->execute([':id' => $fileId]);
            $file = $fileStmt->fetch();

            if (!$file) {
                http_response_code(404);
                echo 'File not found.';
                return;
            }

            $courseId = (int)$file['course_id'];

            $accessStmt = $pdo->prepare('SELECT 1 FROM orders o INNER JOIN order_items oi ON oi.order_id = o.id WHERE o.user_id = :user_id AND o.status = "paid" AND oi.course_id = :course_id LIMIT 1');
            $accessStmt->execute([
                ':user_id' => $userId,
                ':course_id' => $courseId,
            ]);
            $hasAccess = (bool)$accessStmt->fetchColumn();

            if (!$hasAccess) {
                http_response_code(403);
                echo 'You do not have access to this file.';
                return;
            }

            if (!empty($file['access_expires_at']) && $file['access_expires_at'] !== '0000-00-00 00:00:00') {
                $expiresAt = strtotime((string)$file['access_expires_at']);
                if ($expiresAt !== false && $expiresAt < time()) {
                    http_response_code(403);
                    echo 'Download access has expired.';
                    return;
                }
            }

            $relativePath = (string)$file['file_path'];
            $basePath = dirname(__DIR__);
            $absolutePath = $basePath . '/' . ltrim($relativePath, '/\\');

            if (!is_file($absolutePath) || !is_readable($absolutePath)) {
                http_response_code(404);
                echo 'File is not available.';
                return;
            }

            $filename = basename($absolutePath);
            header('Content-Description: File Transfer');
            header('Content-Type: application/octet-stream');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            header('Content-Length: ' . (string)filesize($absolutePath));
            header('Cache-Control: private');

            readfile($absolutePath);
        } catch (Throwable $e) {
            http_response_code(500);
            echo 'Unable to download file right now.';
        }
    }
}
