<?php

declare(strict_types=1);

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../config/database.php';

class CourseController extends Controller
{
    public function index(): void
    {
        $pdo = getPDO();
        $q = trim((string)($_GET['q'] ?? ''));
        $categoryId = (int)($_GET['category'] ?? 0);
        $sort = (string)($_GET['sort'] ?? 'newest');

        $sql = 'SELECT c.id, c.title, c.description, c.price FROM courses c WHERE c.status = "active"';
        $params = [];

        if ($q !== '') {
            $sql .= ' AND (c.title LIKE :q OR c.description LIKE :q)';
            $params[':q'] = '%' . $q . '%';
        }

        if ($categoryId > 0) {
            $sql .= ' AND c.category_id = :category_id';
            $params[':category_id'] = $categoryId;
        }

        switch ($sort) {
            case 'price_low_high':
                $sql .= ' ORDER BY c.price ASC, c.id DESC';
                break;
            case 'price_high_low':
                $sql .= ' ORDER BY c.price DESC, c.id DESC';
                break;
            default:
                $sql .= ' ORDER BY c.id DESC';
                break;
        }

        $courses = [];
        $categories = [];

        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            $courses = $stmt->fetchAll() ?: [];

            $catStmt = $pdo->query('SELECT id, name FROM course_categories ORDER BY name ASC');
            $categories = $catStmt->fetchAll() ?: [];
        } catch (Throwable $e) {
            $courses = [];
            $categories = [];
        }

        $this->render('user/courses', [
            'courses' => $courses,
            'categories' => $categories,
            'q' => $q,
            'selectedCategory' => $categoryId,
            'sort' => $sort,
        ]);
    }

    public function detail(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) {
            http_response_code(404);
            echo 'Course not found.';
            return;
        }

        $pdo = getPDO();
        $course = null;
        $files = [];

        try {
            $stmt = $pdo->prepare('SELECT c.*, cc.name AS category_name FROM courses c LEFT JOIN course_categories cc ON cc.id = c.category_id WHERE c.id = :id AND c.status = "active" LIMIT 1');
            $stmt->execute([':id' => $id]);
            $course = $stmt->fetch();

            if (!$course) {
                http_response_code(404);
                echo 'Course not found.';
                return;
            }

            $fileStmt = $pdo->prepare('SELECT id, file_path, file_type, is_downloadable FROM course_files WHERE course_id = :course_id');
            $fileStmt->execute([':course_id' => $id]);
            $files = $fileStmt->fetchAll() ?: [];
        } catch (Throwable $e) {
            http_response_code(500);
            echo 'Unable to load course details right now.';
            return;
        }

        $this->render('user/course_detail', [
            'course' => $course,
            'files' => $files,
        ]);
    }
}
