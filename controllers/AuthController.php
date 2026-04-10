<?php

declare(strict_types=1);

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../core/Auth.php';

class AuthController extends Controller
{
    public function login(): void
    {
        $error = '';
        $email = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim((string)($_POST['email'] ?? ''));
            $password = (string)($_POST['password'] ?? '');

            if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Please enter a valid email address.';
            } elseif ($password === '') {
                $error = 'Please enter your password.';
            } else {
                try {
                    $pdo = getPDO();
                    $stmt = $pdo->prepare('SELECT id, name, email, password_hash, role, status FROM users WHERE email = :email LIMIT 1');
                    $stmt->execute([':email' => $email]);
                    $user = $stmt->fetch();

                    if (!$user || !password_verify($password, (string)$user['password_hash'])) {
                        $error = 'Invalid email or password.';
                    } elseif (($user['status'] ?? '') !== 'active') {
                        $error = 'Your account is not active. Please contact support.';
                    } else {
                        $role = (string)$user['role'];
                        $_SESSION['user'] = [
                            'id' => (int)$user['id'],
                            'name' => (string)$user['name'],
                            'email' => (string)$user['email'],
                            'role' => $role,
                        ];
                        session_regenerate_id(true);
                        if ($role === 'admin' || $role === 'super_admin') {
                            header('Location: ' . BASE_URL . '/?page=admin');
                        } else {
                            header('Location: ' . BASE_URL . '/?page=dashboard');
                        }
                        exit;
                    }
                } catch (Throwable $e) {
                    $error = 'Unable to sign in right now. Please try again later.';
                }
            }
        }

        $this->render('auth/login', [
            'error' => $error,
            'email' => $email,
        ]);
    }

    public function register(): void
    {
        $error = '';
        $success = '';
        $name = '';
        $email = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim((string)($_POST['name'] ?? ''));
            $email = trim((string)($_POST['email'] ?? ''));
            $password = (string)($_POST['password'] ?? '');
            $passwordConfirm = (string)($_POST['password_confirm'] ?? '');

            if ($name === '') {
                $error = 'Please enter your name.';
            } elseif ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Please enter a valid email address.';
            } elseif (strlen($password) < 6) {
                $error = 'Password must be at least 6 characters.';
            } elseif ($password !== $passwordConfirm) {
                $error = 'Passwords do not match.';
            } else {
                try {
                    $pdo = getPDO();

                    $checkStmt = $pdo->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
                    $checkStmt->execute([':email' => $email]);
                    if ($checkStmt->fetch()) {
                        $error = 'An account with this email already exists.';
                    } else {
                        $hash = password_hash($password, PASSWORD_DEFAULT);
                        $stmt = $pdo->prepare('INSERT INTO users (name, email, password_hash, role, status) VALUES (:name, :email, :password_hash, "student", "active")');
                        $stmt->execute([
                            ':name' => $name,
                            ':email' => $email,
                            ':password_hash' => $hash,
                        ]);

                        $userId = (int)$pdo->lastInsertId();
                        $_SESSION['user'] = [
                            'id' => $userId,
                            'name' => $name,
                            'email' => $email,
                            'role' => 'student',
                        ];
                        session_regenerate_id(true);
                        header('Location: ' . BASE_URL . '/?page=dashboard');
                        exit;
                    }
                } catch (Throwable $e) {
                    $error = 'Unable to sign up right now. Please try again later.';
                }
            }
        }

        $this->render('auth/register', [
            'error' => $error,
            'success' => $success,
            'name' => $name,
            'email' => $email,
        ]);
    }

    public function logout(): void
    {
        unset($_SESSION['user']);
        session_regenerate_id(true);
        header('Location: ' . BASE_URL . '/?page=home');
        exit;
    }

    public function profile(): void
    {
        if (!Auth::check()) {
            header('Location: ' . BASE_URL . '/?page=login');
            exit;
        }

        $user = Auth::user();
        $error = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim((string)($_POST['name'] ?? ''));
            $email = trim((string)($_POST['email'] ?? ''));
            $currentPassword = (string)($_POST['current_password'] ?? '');
            $newPassword = (string)($_POST['new_password'] ?? '');
            $newPasswordConfirm = (string)($_POST['new_password_confirm'] ?? '');

            if ($name === '') {
                $error = 'Name is required.';
            } elseif ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Please enter a valid email address.';
            } else {
                try {
                    $pdo = getPDO();
                    $stmt = $pdo->prepare('SELECT id, password_hash FROM users WHERE id = :id LIMIT 1');
                    $stmt->execute([':id' => (int)$user['id']]);
                    $dbUser = $stmt->fetch();

                    if (!$dbUser) {
                        $error = 'User not found.';
                    } elseif ($currentPassword !== '' && !password_verify($currentPassword, (string)$dbUser['password_hash'])) {
                        $error = 'Current password is incorrect.';
                    } elseif ($newPassword !== '' && strlen($newPassword) < 6) {
                        $error = 'New password must be at least 6 characters.';
                    } elseif ($newPassword !== '' && $newPassword !== $newPasswordConfirm) {
                        $error = 'New passwords do not match.';
                    } else {
                        $updateFields = ['name' => $name, 'email' => $email];
                        $sql = 'UPDATE users SET name = :name, email = :email';

                        if ($newPassword !== '') {
                            $sql .= ', password_hash = :password_hash';
                            $updateFields['password_hash'] = password_hash($newPassword, PASSWORD_DEFAULT);
                        }

                        $sql .= ' WHERE id = :id';
                        $updateFields['id'] = (int)$user['id'];

                        $updateStmt = $pdo->prepare($sql);
                        $updateStmt->execute($updateFields);

                        $_SESSION['user']['name'] = $name;
                        $_SESSION['user']['email'] = $email;
                        $user['name'] = $name;
                        $user['email'] = $email;
                        $success = 'Profile updated successfully.';
                    }
                } catch (Throwable $e) {
                    $error = 'Unable to update profile right now. Please try again later.';
                }
            }
        }

        $this->render('auth/profile', [
            'user' => $user,
            'error' => $error,
            'success' => $success,
        ]);
    }
}
