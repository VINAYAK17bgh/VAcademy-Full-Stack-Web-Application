<?php

declare(strict_types=1);

session_start();

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/core/Auth.php';

$page = $_GET['page'] ?? 'home';

switch ($page) {
    case 'home':
        require_once __DIR__ . '/controllers/HomeController.php';
        $controller = new HomeController();
        $controller->index();
        break;

    case 'login':
        require_once __DIR__ . '/controllers/AuthController.php';
        $controller = new AuthController();
        $controller->login();
        break;

    case 'register':
        require_once __DIR__ . '/controllers/AuthController.php';
        $controller = new AuthController();
        $controller->register();
        break;

    case 'logout':
        require_once __DIR__ . '/controllers/AuthController.php';
        $controller = new AuthController();
        $controller->logout();
        break;

    case 'profile':
        require_once __DIR__ . '/controllers/AuthController.php';
        $controller = new AuthController();
        $controller->profile();
        break;

    case 'courses':
        require_once __DIR__ . '/controllers/CourseController.php';
        $controller = new CourseController();
        $controller->index();
        break;

    case 'course_detail':
        require_once __DIR__ . '/controllers/CourseController.php';
        $controller = new CourseController();
        $controller->detail();
        break;

    case 'cart':
        require_once __DIR__ . '/controllers/CartController.php';
        $controller = new CartController();
        $controller->index();
        break;

    case 'add_to_cart':
        require_once __DIR__ . '/controllers/CartController.php';
        $controller = new CartController();
        $controller->add();
        break;

    case 'remove_from_cart':
        require_once __DIR__ . '/controllers/CartController.php';
        $controller = new CartController();
        $controller->remove();
        break;

    case 'checkout':
        require_once __DIR__ . '/controllers/CheckoutController.php';
        $controller = new CheckoutController();
        $controller->checkout();
        break;

    case 'payment_callback':
        require_once __DIR__ . '/controllers/CheckoutController.php';
        $controller = new CheckoutController();
        $controller->callback();
        break;

    case 'dashboard':
        require_once __DIR__ . '/controllers/UserController.php';
        $controller = new UserController();
        $controller->dashboard();
        break;

    case 'my_course':
        require_once __DIR__ . '/controllers/UserController.php';
        $controller = new UserController();
        $controller->myCourse();
        break;

    case 'download_file':
        require_once __DIR__ . '/controllers/UserController.php';
        $controller = new UserController();
        $controller->downloadFile();
        break;

    case 'admin':
        require_once __DIR__ . '/controllers/AdminController.php';
        $controller = new AdminController();
        $controller->dashboard();
        break;
     case 'admin_courses':
        require_once __DIR__ . '/controllers/AdminController.php';
        $controller = new AdminController();
        $controller->courses();
        break;

    case 'admin_course_create':
        require_once __DIR__ . '/controllers/AdminController.php';
        $controller = new AdminController();
        $controller->createCourse();
        break;

    case 'admin_course_edit':
        require_once __DIR__ . '/controllers/AdminController.php';
        $controller = new AdminController();
        $controller->editCourse();
        break;
    
    case 'admin_activity':
        require_once __DIR__ . '/controllers/AdminController.php';
        $controller = new AdminController();
        $controller->activity();
        break;
    
    case 'admin_payments':
        require_once __DIR__ . '/controllers/AdminController.php';
        $controller = new AdminController();
        $controller->payments();
        break;
    default:
        http_response_code(404);
        echo 'Page not found';
}
