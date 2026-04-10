<?php

declare(strict_types=1);

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../core/Auth.php';

class AdminController extends Controller
{
    private function requireAdmin(): array
    {
        if (!Auth::check() || !Auth::isAdmin()) {
            header('Location: ' . BASE_URL . '/?page=login');
            exit;
        }

        $user = Auth::user();
        return is_array($user) ? $user : [];
    }

    public function dashboard(): void
    {
        $admin = $this->requireAdmin();
        $pdo = getPDO();

        $stats = [
            'totalUsers' => 0,
            'activeStudents' => 0,
            'totalCourses' => 0,
            'activeCourses' => 0,
            'totalOrders' => 0,
            'paidOrders' => 0,
            'totalRevenue' => 0.0,
        ];
        $recentOrders = [];

        try {
            $stmt = $pdo->query('SELECT COUNT(*) AS total_users, SUM(CASE WHEN role = "student" AND status = "active" THEN 1 ELSE 0 END) AS active_students FROM users');
            $row = $stmt->fetch() ?: [];
            $stats['totalUsers'] = (int)($row['total_users'] ?? 0);
            $stats['activeStudents'] = (int)($row['active_students'] ?? 0);

            $stmt = $pdo->query('SELECT COUNT(*) AS total_courses, SUM(CASE WHEN status = "active" THEN 1 ELSE 0 END) AS active_courses FROM courses');
            $row = $stmt->fetch() ?: [];
            $stats['totalCourses'] = (int)($row['total_courses'] ?? 0);
            $stats['activeCourses'] = (int)($row['active_courses'] ?? 0);

            $stmt = $pdo->query('SELECT COUNT(*) AS total_orders, SUM(CASE WHEN status = "paid" THEN 1 ELSE 0 END) AS paid_orders, COALESCE(SUM(CASE WHEN status = "paid" THEN total_amount ELSE 0 END), 0) AS total_revenue FROM orders');
            $row = $stmt->fetch() ?: [];
            $stats['totalOrders'] = (int)($row['total_orders'] ?? 0);
            $stats['paidOrders'] = (int)($row['paid_orders'] ?? 0);
            $stats['totalRevenue'] = (float)($row['total_revenue'] ?? 0);

            $stmt = $pdo->query('SELECT o.id, o.order_number, o.total_amount, o.status, o.created_at, u.name AS user_name, u.email AS user_email FROM orders o INNER JOIN users u ON u.id = o.user_id ORDER BY o.created_at DESC LIMIT 10');
            $recentOrders = $stmt->fetchAll() ?: [];
        } catch (Throwable $e) {
            $recentOrders = [];
        }

        $this->render('admin/dashboard', [
            'admin' => $admin,
            'stats' => $stats,
            'recentOrders' => $recentOrders,
        ]);
    }

    public function courses(): void
    {
        $admin = $this->requireAdmin();
        $pdo = getPDO();
        $courses = [];
        $categories = [];

        try {
            $stmt = $pdo->query('SELECT c.*, cc.name AS category_name FROM courses c LEFT JOIN course_categories cc ON cc.id = c.category_id ORDER BY c.id DESC');
            $courses = $stmt->fetchAll() ?: [];

            $stmt = $pdo->query('SELECT id, name FROM course_categories ORDER BY name ASC');
            $categories = $stmt->fetchAll() ?: [];
        } catch (Throwable $e) {
            $courses = [];
            $categories = [];
        }

        $this->render('admin/courses', [
            'admin' => $admin,
            'courses' => $courses,
            'categories' => $categories,
        ]);
    }

    public function createCourse(): void
    {
        $admin = $this->requireAdmin();
        $pdo = getPDO();

        $error = '';
        $success = '';

        $title = '';
        $description = '';
        $price = '';
        $salePrice = '';
        $categoryId = 0;
        $status = 'draft';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = trim((string)($_POST['title'] ?? ''));
            $description = trim((string)($_POST['description'] ?? ''));
            $price = (string)($_POST['price'] ?? '');
            $salePrice = (string)($_POST['sale_price'] ?? '');
            $categoryId = (int)($_POST['category_id'] ?? 0);
            $status = (string)($_POST['status'] ?? 'draft');

            if ($title === '' || $description === '') {
                $error = 'Title and description are required.';
            } elseif (!is_numeric($price)) {
                $error = 'Price must be a number.';
            } elseif ($salePrice !== '' && !is_numeric($salePrice)) {
                $error = 'Sale price must be a number.';
            } else {
                $slugBase = strtolower(preg_replace('/[^a-z0-9]+/i', '-', $title));
                $slugBase = trim($slugBase, '-');
                $slug = $slugBase !== '' ? $slugBase : ('course-' . time());

                try {
                    $checkStmt = $pdo->prepare('SELECT id FROM courses WHERE slug = :slug LIMIT 1');
                    $candidate = $slug;
                    $i = 1;
                    while (true) {
                        $checkStmt->execute([':slug' => $candidate]);
                        $existing = $checkStmt->fetch();
                        if (!$existing) {
                            break;
                        }
                        $candidate = $slug . '-' . $i;
                        $i++;
                    }
                    $slug = $candidate;

                    $insert = $pdo->prepare('INSERT INTO courses (title, slug, description, price, sale_price, category_id, status) VALUES (:title, :slug, :description, :price, :sale_price, :category_id, :status)');
                    $insert->execute([
                        ':title' => $title,
                        ':slug' => $slug,
                        ':description' => $description,
                        ':price' => (float)$price,
                        ':sale_price' => $salePrice === '' ? null : (float)$salePrice,
                        ':category_id' => $categoryId > 0 ? $categoryId : null,
                        ':status' => in_array($status, ['draft', 'active', 'inactive'], true) ? $status : 'draft',
                    ]);

                    $success = 'Course created successfully.';
                    $title = '';
                    $description = '';
                    $price = '';
                    $salePrice = '';
                    $categoryId = 0;
                    $status = 'draft';
                } catch (Throwable $e) {
                    $error = 'Unable to create course right now.';
                }
            }
        }

        $categories = [];
        try {
            $stmt = $pdo->query('SELECT id, name FROM course_categories ORDER BY name ASC');
            $categories = $stmt->fetchAll() ?: [];
        } catch (Throwable $e) {
            $categories = [];
        }

        $this->render('admin/course_form', [
            'admin' => $admin,
            'mode' => 'create',
            'error' => $error,
            'success' => $success,
            'categories' => $categories,
            'course' => [
                'title' => $title,
                'description' => $description,
                'price' => $price,
                'sale_price' => $salePrice,
                'category_id' => $categoryId,
                'status' => $status,
            ],
        ]);
    }

    public function editCourse(): void
    {
        $admin = $this->requireAdmin();
        $pdo = getPDO();

        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) {
            http_response_code(404);
            echo 'Course not found.';
            return;
        }

        $course = null;
        try {
            $stmt = $pdo->prepare('SELECT * FROM courses WHERE id = :id LIMIT 1');
            $stmt->execute([':id' => $id]);
            $course = $stmt->fetch();
        } catch (Throwable $e) {
            $course = null;
        }

        if (!$course) {
            http_response_code(404);
            echo 'Course not found.';
            return;
        }

        $error = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = trim((string)($_POST['title'] ?? ''));
            $description = trim((string)($_POST['description'] ?? ''));
            $price = (string)($_POST['price'] ?? '');
            $salePrice = (string)($_POST['sale_price'] ?? '');
            $categoryId = (int)($_POST['category_id'] ?? 0);
            $status = (string)($_POST['status'] ?? 'draft');

            if ($title === '' || $description === '') {
                $error = 'Title and description are required.';
            } elseif (!is_numeric($price)) {
                $error = 'Price must be a number.';
            } elseif ($salePrice !== '' && !is_numeric($salePrice)) {
                $error = 'Sale price must be a number.';
            } else {
                try {
                    $update = $pdo->prepare('UPDATE courses SET title = :title, description = :description, price = :price, sale_price = :sale_price, category_id = :category_id, status = :status WHERE id = :id');
                    $update->execute([
                        ':title' => $title,
                        ':description' => $description,
                        ':price' => (float)$price,
                        ':sale_price' => $salePrice === '' ? null : (float)$salePrice,
                        ':category_id' => $categoryId > 0 ? $categoryId : null,
                        ':status' => in_array($status, ['draft', 'active', 'inactive'], true) ? $status : 'draft',
                        ':id' => $id,
                    ]);

                    $success = 'Course updated successfully.';
                    $course = array_merge($course, [
                        'title' => $title,
                        'description' => $description,
                        'price' => $price,
                        'sale_price' => $salePrice,
                        'category_id' => $categoryId,
                        'status' => $status,
                    ]);
                } catch (Throwable $e) {
                    $error = 'Unable to update course right now.';
                }
            }
        }

        $categories = [];
        try {
            $stmt = $pdo->query('SELECT id, name FROM course_categories ORDER BY name ASC');
            $categories = $stmt->fetchAll() ?: [];
        } catch (Throwable $e) {
            $categories = [];
        }

        $this->render('admin/course_form', [
            'admin' => $admin,
            'mode' => 'edit',
            'error' => $error,
            'success' => $success,
            'categories' => $categories,
            'course' => $course,
        ]);
    }

    public function deleteCourse(): void
    {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/?page=admin_courses');
            exit;
        }

        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            try {
                $pdo = getPDO();
                $stmt = $pdo->prepare('DELETE FROM courses WHERE id = :id');
                $stmt->execute([':id' => $id]);
            } catch (Throwable $e) {
            }
        }

        header('Location: ' . BASE_URL . '/?page=admin_courses');
        exit;
    }

    public function activity(): void
    {
        $admin = $this->requireAdmin();
        $pdo = getPDO();

        $recentOrders = [];
        $recentTickets = [];

        try {
            $stmt = $pdo->query('SELECT o.id, o.order_number, o.total_amount, o.status, o.created_at, u.name AS user_name, u.email AS user_email FROM orders o INNER JOIN users u ON u.id = o.user_id ORDER BY o.created_at DESC LIMIT 20');
            $recentOrders = $stmt->fetchAll() ?: [];

            $stmt = $pdo->query('SELECT t.id, t.subject, t.status, t.priority, t.created_at, u.name AS user_name, u.email AS user_email FROM support_tickets t INNER JOIN users u ON u.id = t.user_id ORDER BY t.created_at DESC LIMIT 20');
            $recentTickets = $stmt->fetchAll() ?: [];
        } catch (Throwable $e) {
            $recentOrders = [];
            $recentTickets = [];
        }

        $this->render('admin/activity', [
            'admin' => $admin,
            'recentOrders' => $recentOrders,
            'recentTickets' => $recentTickets,
        ]);
    }

    public function payments(): void
    {
        $admin = $this->requireAdmin();

        $this->render('admin/payments', [
            'admin' => $admin,
        ]);
    }
}
